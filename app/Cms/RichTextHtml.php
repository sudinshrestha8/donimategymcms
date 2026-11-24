<?php

namespace App\Cms;

use App\Rules\SafeUrl;
use Dom\Comment;
use Dom\Element;
use Dom\HTMLDocument;
use Dom\Node;
use Dom\Text;
use UnexpectedValueException;

final class RichTextHtml
{
    public const string FORMAT = 'html';

    public const int VERSION = 1;

    private const array TAGS = [
        'a', 'article', 'aside', 'b', 'blockquote', 'br', 'caption', 'code', 'div', 'em',
        'figcaption', 'figure', 'footer', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'header',
        'hr', 'i', 'img', 'li', 'mark', 'ol', 'p', 'pre', 's', 'section', 'small', 'span',
        'strong', 'sub', 'sup', 'table', 'tbody', 'td', 'tfoot', 'th', 'thead', 'tr', 'u', 'ul',
    ];

    private const array INLINE_TAGS = [
        'a', 'b', 'code', 'em', 'i', 'mark', 's', 'small', 'span', 'strong', 'sub', 'sup', 'u',
    ];

    private const array VOID_TAGS = ['br', 'hr', 'img'];

    private const string HTML_NAMESPACE = 'http://www.w3.org/1999/xhtml';

    public static function source(mixed $envelope): ?string
    {
        return is_array($envelope)
            && count($envelope) === 3
            && ($envelope['format'] ?? null) === self::FORMAT
            && ($envelope['version'] ?? null) === self::VERSION
            && is_string($envelope['html'] ?? null)
            ? $envelope['html']
            : null;
    }

    /**
     * Prepare only validated markup for public rendering. Legacy and Tiptap values stay strings.
     *
     * @return string|array<string, string|array{html: string}|null>|null
     */
    public static function forDisplay(mixed $value): string|array|null
    {
        return is_array($value) ? array_map(self::displayValue(...), $value) : self::displayValue($value);
    }

    /**
     * @return array{html: string}|string|null
     */
    private static function displayValue(mixed $value): string|array|null
    {
        if (! is_string($value) || ! str_starts_with(ltrim($value), '{')) {
            return is_string($value) ? $value : null;
        }

        $source = self::source(json_decode($value, true, 4));

        if ($source === null) {
            return $value;
        }

        try {
            return ['html' => self::parse($source)['html']];
        } catch (UnexpectedValueException) {
            return null;
        }
    }

    /**
     * @return array{html: string, text: string, hasImage: bool}
     */
    public static function parse(string $source): array
    {
        if (strlen($source) > 250000) {
            throw new UnexpectedValueException('The :attribute HTML source is too long.');
        }

        $document = HTMLDocument::createFromString('<!doctype html><html><head></head><body>'.$source, LIBXML_NOERROR, 'UTF-8');
        $body = $document->getElementsByTagName('body')->item(0);
        $head = $document->getElementsByTagName('head')->item(0);

        if (! $body instanceof Element || ! $head instanceof Element
            || $head->hasAttributes() || $body->hasAttributes()
            || $document->documentElement?->hasAttributes()) {
            throw new UnexpectedValueException('The :attribute must contain HTML for this section only.');
        }

        foreach ($head->childNodes as $node) {
            if ($node instanceof Element && $node->localName !== 'style') {
                throw new UnexpectedValueException('The :attribute must contain HTML for this section only.');
            }
        }

        $html = '';
        $text = '';
        $hasImage = false;

        foreach ($body->childNodes as $node) {
            $html .= self::render($node, $text, $hasImage, 0);
        }

        $stylesheet = '';
        foreach ($document->getElementsByTagName('style') as $style) {
            if ($style->namespaceURI !== self::HTML_NAMESPACE
                || ($style->hasAttributes() && ($style->attributes->length !== 1 || $style->getAttribute('type') !== 'text/css'))) {
                throw new UnexpectedValueException('The :attribute contains an unsupported style element.');
            }

            $stylesheet .= $style->textContent."\n";
        }

        if (trim($stylesheet) !== '') {
            $scope = substr(hash('sha256', $stylesheet), 0, 24);
            $css = RichTextCss::scoped($stylesheet, '[data-cms-style="'.$scope.'"]');

            if ($css !== '') {
                $html = '<style>'.$css.'</style><div data-cms-style="'.$scope.'">'.$html.'</div>';
            }
        }

        return ['html' => $html, 'text' => trim(preg_replace('/\s+/u', ' ', $text) ?? ''), 'hasImage' => $hasImage];
    }

    private static function render(Node $node, string &$text, bool &$hasImage, int $depth): string
    {
        if ($node instanceof Text) {
            $text .= $node->data;

            return self::escape($node->data);
        }

        if ($node instanceof Comment) {
            return '';
        }

        if ($depth >= 40) {
            throw new UnexpectedValueException('The :attribute HTML is too deeply nested.');
        }

        if (! $node instanceof Element || $node->namespaceURI !== self::HTML_NAMESPACE) {
            throw new UnexpectedValueException('The :attribute contains an unsupported HTML element.');
        }

        if ($node->localName === 'style') {
            return '';
        }

        if (! in_array($node->localName, self::TAGS, true)) {
            throw new UnexpectedValueException('The :attribute contains an unsupported HTML element.');
        }

        $tag = $node->localName;
        $html = '<'.$tag;

        foreach ($node->attributes as $attribute) {
            if ($attribute->namespaceURI !== null || ! self::allowsAttribute($tag, $attribute->name, $attribute->value)) {
                throw new UnexpectedValueException('The :attribute contains an unsupported HTML attribute, link or inline style.');
            }

            $name = match ($attribute->name) {
                'class' => 'data-cms-class',
                'id' => 'data-cms-id',
                default => $attribute->name,
            };
            $html .= ' '.$name.'="'.self::escape($attribute->value).'"';
        }

        if ($tag === 'a' && $node->getAttribute('target') === '_blank' && ! $node->hasAttribute('rel')) {
            $html .= ' rel="noopener noreferrer"';
        }

        $html .= '>';
        $inline = in_array($tag, self::INLINE_TAGS, true);
        $text .= $inline ? '' : ' ';

        if (in_array($tag, self::VOID_TAGS, true)) {
            if ($tag === 'img' && $node->hasAttribute('src')) {
                $hasImage = true;
                $text .= ($node->getAttribute('alt') ?? '').' ';
            }

            return $html;
        }

        foreach ($node->childNodes as $child) {
            $html .= self::render($child, $text, $hasImage, $depth + 1);
        }

        $text .= $inline ? '' : ' ';

        return $html.'</'.$tag.'>';
    }

    private static function allowsAttribute(string $tag, string $name, string $value): bool
    {
        return match ($name) {
            'style' => RichTextCss::allowsDeclarations($value),
            'class' => preg_match('/^\s*(?:'.RichTextCss::IDENTIFIER.'(?:\s+'.RichTextCss::IDENTIFIER.')*)?\s*$/D', $value) === 1,
            'id' => preg_match('/^'.RichTextCss::IDENTIFIER.'$/D', $value) === 1,
            'title' => true,
            'alt' => $tag === 'img',
            'href' => $tag === 'a' && trim($value) !== '' && SafeUrl::isSafe($value),
            'src' => $tag === 'img' && preg_match('~^(?:https?://|/(?!/|\\\\))\S+$~iD', $value) === 1,
            'target' => $tag === 'a' && in_array($value, ['_self', '_blank'], true),
            'rel' => $tag === 'a' && preg_match('/^(?:noopener|noreferrer)(?: (?:noopener|noreferrer))*$/D', $value) === 1,
            'width', 'height' => $tag === 'img' && preg_match('/^[1-9][0-9]{0,3}$/D', $value) === 1,
            'colspan', 'rowspan' => in_array($tag, ['td', 'th'], true) && preg_match('/^[1-9][0-9]?$/D', $value) === 1,
            'start' => $tag === 'ol' && preg_match('/^[1-9][0-9]{0,5}$/D', $value) === 1,
            'type' => $tag === 'ol' && in_array($value, ['1', 'a', 'A', 'i', 'I'], true),
            default => false,
        };
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }
}
