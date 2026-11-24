<?php

namespace App\Rules;

use App\Cms\RichTextHtml;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use UnexpectedValueException;

/**
 * Validates versioned Tiptap documents, HTML fragments and legacy plain text.
 */
class RichTextContent implements ValidationRule
{
    public const string FORMAT = 'tiptap';

    public const int VERSION = 1;

    private const int MAX_NODES = 5000;

    private const int MAX_LIST_DEPTH = 3;

    /**
     * JSON nesting needed by the deepest allowed document, with headroom.
     */
    private const int MAX_JSON_DEPTH = 40;

    /**
     * @var list<string>
     */
    private const array ALIGNMENTS = ['left', 'center', 'right', 'justify'];

    /**
     * @var list<string>
     */
    private const array ORDERED_LIST_TYPES = ['1', 'a', 'A', 'i', 'I'];

    private int $nodeCount = 0;

    private string $text = '';

    private int $textLength = 0;

    public function __construct(
        private int $maxLength,
        private bool $required = false,
    ) {}

    /**
     * Whether a stored value is a formatted document rather than legacy plain text.
     */
    public static function isDocument(string $value): bool
    {
        if (! str_starts_with(ltrim($value), '{')) {
            return false;
        }

        $decoded = json_decode($value, true, self::MAX_JSON_DEPTH);

        return json_last_error() === JSON_ERROR_DEPTH
            || (is_array($decoded) && array_key_exists('format', $decoded));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('The :attribute must be text.');

            return;
        }

        if (! self::isDocument($value)) {
            if (mb_strlen($value) > $this->maxLength) {
                $fail("The :attribute may not be greater than {$this->maxLength} characters.");
            }

            return;
        }

        $this->nodeCount = 0;
        $this->text = '';
        $this->textLength = 0;

        $envelope = json_decode($value, true, self::MAX_JSON_DEPTH);
        $source = RichTextHtml::source($envelope);
        $hasImage = false;

        try {
            if ($source === null) {
                $this->validateEnvelope($envelope);
            } else {
                $fragment = RichTextHtml::parse($source);
                $this->text = $fragment['text'];
                $this->textLength = mb_strlen($this->text);
                $hasImage = $fragment['hasImage'];
            }
        } catch (UnexpectedValueException $exception) {
            $fail($exception->getMessage());

            return;
        }

        if ($this->textLength > $this->maxLength) {
            $fail("The :attribute may not be greater than {$this->maxLength} characters.");
        } elseif (trim($this->text) === '' && ! $hasImage) {
            $fail($this->required ? 'The :attribute field is required.' : 'The :attribute must contain text or be left empty.');
        }
    }

    /**
     * @param  array<string, string|null>|null  $values
     * @return array<string, string|null>|null
     */
    public static function summaries(?array $values): ?array
    {
        return $values === null ? null : array_map(self::summary(...), $values);
    }

    private static function summary(?string $value): ?string
    {
        if ($value === null || ! self::isDocument($value)) {
            return $value;
        }

        $envelope = json_decode($value, true, self::MAX_JSON_DEPTH);
        $source = RichTextHtml::source($envelope);

        try {
            if ($source !== null) {
                return RichTextHtml::parse($source)['text'];
            }

            $content = new self(0);
            $content->validateEnvelope($envelope);

            return trim(preg_replace('/\s+/u', ' ', $content->text) ?? '');
        } catch (UnexpectedValueException) {
            return null;
        }
    }

    private function validateEnvelope(mixed $envelope): void
    {
        if (! is_array($envelope)) {
            throw new UnexpectedValueException('The :attribute is too deeply nested.');
        }

        $this->assertKeys($envelope, ['format', 'version', 'doc'], ['format', 'version', 'doc']);

        if ($envelope['format'] !== self::FORMAT || $envelope['version'] !== self::VERSION) {
            throw new UnexpectedValueException('The :attribute uses an unsupported content format.');
        }

        $doc = $envelope['doc'];

        if (! is_array($doc) || ($doc['type'] ?? null) !== 'doc') {
            throw new UnexpectedValueException('The :attribute contains unsupported formatting.');
        }

        $this->assertKeys($doc, ['type', 'content']);

        foreach ($this->children($doc) as $node) {
            $this->validateBlock($node, 0);
        }
    }

    private function validateBlock(mixed $node, int $listDepth): void
    {
        $type = $this->nodeType($node);

        match ($type) {
            'paragraph' => $this->validateParagraph($node),
            'bulletList', 'orderedList' => $this->validateList($node, $listDepth + 1),
            default => throw new UnexpectedValueException('The :attribute contains unsupported formatting.'),
        };
    }

    /**
     * @param  array<string, mixed>  $node
     */
    private function validateParagraph(array $node): void
    {
        $this->assertKeys($node, ['type', 'attrs', 'content']);
        $attributes = $this->attributes($node, ['textAlign']);

        if (($attributes['textAlign'] ?? null) !== null && ! in_array($attributes['textAlign'], self::ALIGNMENTS, true)) {
            throw new UnexpectedValueException('The :attribute contains an unsupported text alignment.');
        }

        foreach ($this->children($node) as $child) {
            $this->validateInline($child);
        }

        $this->text .= "\n";
    }

    /**
     * @param  array<string, mixed>  $node
     */
    private function validateList(array $node, int $listDepth): void
    {
        if ($listDepth > self::MAX_LIST_DEPTH) {
            throw new UnexpectedValueException('The :attribute may not nest lists more than '.self::MAX_LIST_DEPTH.' levels deep.');
        }

        $this->assertKeys($node, ['type', 'attrs', 'content']);

        if ($node['type'] === 'orderedList') {
            $attributes = $this->attributes($node, ['start', 'type']);
            $start = $attributes['start'] ?? 1;
            $listType = $attributes['type'] ?? null;

            if (! is_int($start) || $start < 1 || $start > 100000
                || ($listType !== null && ! in_array($listType, self::ORDERED_LIST_TYPES, true))) {
                throw new UnexpectedValueException('The :attribute contains an invalid numbered list.');
            }
        } else {
            $this->attributes($node, []);
        }

        $items = $this->children($node);

        if ($items === []) {
            throw new UnexpectedValueException('The :attribute contains an empty list.');
        }

        foreach ($items as $item) {
            if ($this->nodeType($item) !== 'listItem') {
                throw new UnexpectedValueException('The :attribute contains unsupported formatting.');
            }

            $this->assertKeys($item, ['type', 'attrs', 'content']);
            $this->attributes($item, []);
            $content = $this->children($item);

            if ($content === [] || $this->nodeType($content[0]) !== 'paragraph') {
                throw new UnexpectedValueException('The :attribute contains an invalid list item.');
            }

            foreach ($content as $child) {
                $this->validateBlock($child, $listDepth);
            }
        }
    }

    private function validateInline(mixed $node): void
    {
        $type = $this->nodeType($node);

        if ($type === 'hardBreak') {
            $this->assertKeys($node, ['type', 'marks']);
            $this->validateMarks($node['marks'] ?? []);
            $this->text .= "\n";

            return;
        }

        if ($type !== 'text') {
            throw new UnexpectedValueException('The :attribute contains unsupported formatting.');
        }

        $this->assertKeys($node, ['type', 'text', 'marks'], ['type', 'text']);

        if (! is_string($node['text']) || $node['text'] === '') {
            throw new UnexpectedValueException('The :attribute contains invalid text.');
        }

        $this->validateMarks($node['marks'] ?? []);
        $this->text .= $node['text'];
        $this->textLength += mb_strlen($node['text']);
    }

    private function validateMarks(mixed $marks): void
    {
        if (! is_array($marks) || ! array_is_list($marks)) {
            throw new UnexpectedValueException('The :attribute contains unsupported formatting.');
        }

        $seen = [];

        foreach ($marks as $mark) {
            $type = $this->nodeType($mark);

            if (in_array($type, $seen, true)) {
                throw new UnexpectedValueException('The :attribute contains unsupported formatting.');
            }

            $seen[] = $type;
            $this->assertKeys($mark, ['type', 'attrs']);

            match ($type) {
                'bold', 'italic' => $this->attributes($mark, []),
                'link' => $this->validateLink($this->attributes($mark, ['href', 'target', 'rel', 'class', 'title'])),
                default => throw new UnexpectedValueException('The :attribute contains unsupported formatting.'),
            };
        }
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function validateLink(array $attributes): void
    {
        $href = $attributes['href'] ?? null;

        if (! is_string($href) || trim($href) === '' || mb_strlen($href) > 2048 || ! SafeUrl::isSafe($href)) {
            throw new UnexpectedValueException('The :attribute contains an unsafe link. Links must be a relative path or an http, https, mailto or tel link.');
        }

        $target = $attributes['target'] ?? null;
        $rel = $attributes['rel'] ?? null;
        $title = $attributes['title'] ?? null;

        if (($target !== null && $target !== '_blank')
            || ($rel !== null && (! is_string($rel) || preg_match('/^[a-z ]{0,100}$/', $rel) !== 1))
            || ($attributes['class'] ?? null) !== null
            || ($title !== null && (! is_string($title) || mb_strlen($title) > 255))) {
            throw new UnexpectedValueException('The :attribute contains an invalid link.');
        }
    }

    /**
     * @param  list<string>  $allowed
     * @return array<string, mixed>
     */
    private function attributes(mixed $node, array $allowed): array
    {
        $attributes = $node['attrs'] ?? [];

        if (! is_array($attributes) || array_diff(array_keys($attributes), $allowed) !== []) {
            throw new UnexpectedValueException('The :attribute contains unsupported formatting.');
        }

        return $attributes;
    }

    /**
     * @return list<mixed>
     */
    private function children(mixed $node): array
    {
        $children = $node['content'] ?? [];

        if (! is_array($children) || ! array_is_list($children)) {
            throw new UnexpectedValueException('The :attribute contains unsupported formatting.');
        }

        return $children;
    }

    private function nodeType(mixed $node): string
    {
        if (++$this->nodeCount > self::MAX_NODES) {
            throw new UnexpectedValueException('The :attribute contains too much formatting. Split it into smaller sections.');
        }

        if (! is_array($node) || ! is_string($node['type'] ?? null)) {
            throw new UnexpectedValueException('The :attribute contains unsupported formatting.');
        }

        return $node['type'];
    }

    /**
     * @param  list<string>  $allowed
     * @param  list<string>  $required
     */
    private function assertKeys(mixed $node, array $allowed, array $required = ['type']): void
    {
        if (! is_array($node)
            || array_diff(array_keys($node), $allowed) !== []
            || array_diff($required, array_keys($node)) !== []) {
            throw new UnexpectedValueException('The :attribute contains unsupported formatting.');
        }
    }
}
