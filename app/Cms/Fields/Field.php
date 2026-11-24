<?php

namespace App\Cms\Fields;

use App\Rules\RichTextContent;
use App\Rules\SafeUrl;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * A schema definition for one editable value. The same definition renders the admin form
 * (via toArray) and validates the submitted data (via rules), so the two never drift apart.
 */
final class Field
{
    private string $label;

    private bool $translatable = false;

    private bool $required = false;

    private ?string $help = null;

    private ?string $placeholder = null;

    /** @var array<int|string, string> */
    private array $options = [];

    private ?Closure $optionsResolver = null;

    /** @var list<Field> */
    private array $children = [];

    private int $maxLength = 255;

    private ?int $maxItems = null;

    private bool $reorderable = false;

    private int $rows = 3;

    private mixed $default = null;

    private string $width = 'full';

    private ?string $source = null;

    private ?string $alignmentSource = null;

    private ?ValidationRule $urlRule = null;

    private function __construct(
        public readonly string $name,
        public readonly FieldType $type,
    ) {
        $this->label = Str::headline($name);
    }

    public static function text(string $name): self
    {
        return new self($name, FieldType::Text);
    }

    public static function textarea(string $name, int $rows = 3): self
    {
        $field = new self($name, FieldType::Textarea);
        $field->rows = $rows;
        $field->maxLength = 5000;

        return $field;
    }

    public static function richText(string $name, int $rows = 10): self
    {
        $field = new self($name, FieldType::RichText);
        $field->rows = $rows;
        $field->maxLength = 50000;

        return $field;
    }

    public static function slug(string $name = 'slug', string $source = 'title'): self
    {
        $field = new self($name, FieldType::Slug);
        $field->source = $source;

        return $field;
    }

    public static function number(string $name): self
    {
        return new self($name, FieldType::Number);
    }

    public static function toggle(string $name): self
    {
        $field = new self($name, FieldType::Toggle);
        $field->default = false;

        return $field;
    }

    /**
     * @param  array<int|string, string>|Closure(): array<int|string, string>  $options
     */
    public static function select(string $name, array|Closure $options): self
    {
        $field = new self($name, FieldType::Select);

        if ($options instanceof Closure) {
            $field->optionsResolver = $options;
        } else {
            $field->options = $options;
        }

        return $field;
    }

    public static function color(string $name): self
    {
        return new self($name, FieldType::Color);
    }

    public static function image(string $name): self
    {
        return new self($name, FieldType::Image);
    }

    public static function url(string $name, ?ValidationRule $rule = null): self
    {
        $field = new self($name, FieldType::Url);
        $field->urlRule = $rule;

        return $field;
    }

    public static function icon(string $name = 'icon'): self
    {
        return new self($name, FieldType::Icon);
    }

    public static function datetime(string $name): self
    {
        return new self($name, FieldType::Datetime);
    }

    /**
     * @param  list<Field>  $fields
     */
    public static function repeater(string $name, array $fields): self
    {
        $field = new self($name, FieldType::Repeater);
        $field->children = $fields;
        $field->default = [];

        return $field;
    }

    public function label(string $label): self
    {
        $this->label = $label;

        return $this;
    }

    public function translatable(bool $translatable = true): self
    {
        $this->translatable = $translatable;

        return $this;
    }

    public function required(bool $required = true): self
    {
        $this->required = $required;

        return $this;
    }

    public function help(string $help): self
    {
        $this->help = $help;

        return $this;
    }

    public function placeholder(string $placeholder): self
    {
        $this->placeholder = $placeholder;

        return $this;
    }

    public function max(int $max): self
    {
        if ($this->type === FieldType::Repeater) {
            $this->maxItems = $max;
        } else {
            $this->maxLength = $max;
        }

        return $this;
    }

    public function default(mixed $default): self
    {
        $this->default = $default;

        return $this;
    }

    public function reorderable(): self
    {
        $this->reorderable = true;

        return $this;
    }

    /**
     * Rich text paragraphs without their own alignment follow the value of this sibling field.
     */
    public function inheritAlignmentFrom(string $field): self
    {
        $this->alignmentSource = $field;

        return $this;
    }

    public function half(): self
    {
        $this->width = 'half';

        return $this;
    }

    public function isTranslatable(): bool
    {
        return $this->translatable;
    }

    /**
     * @return array<int|string, string>
     */
    public function options(): array
    {
        if ($this->optionsResolver !== null) {
            $this->options = ($this->optionsResolver)();
            $this->optionsResolver = null;
        }

        return $this->options;
    }

    /**
     * Serialize the definition for the admin form renderer.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'type' => $this->type->value,
            'label' => $this->label,
            'translatable' => $this->translatable,
            'required' => $this->required,
            'help' => $this->help,
            'placeholder' => $this->placeholder,
            'width' => $this->width,
            'rows' => in_array($this->type, [FieldType::Textarea, FieldType::RichText], true) ? $this->rows : null,
            'source' => $this->source,
            'alignmentSource' => $this->alignmentSource,
            'maxItems' => $this->maxItems,
            'reorderable' => $this->reorderable ? true : null,
            'options' => $this->type === FieldType::Select
                ? collect($this->options())->map(fn (string $label, int|string $value): array => ['value' => $value, 'label' => $label])->values()->all()
                : null,
            'fields' => $this->type === FieldType::Repeater
                ? array_map(fn (Field $field): array => $field->toArray(), $this->children)
                : null,
            'default' => $this->defaultValue(),
        ], fn (mixed $value): bool => $value !== null);
    }

    public function defaultValue(): mixed
    {
        if ($this->translatable) {
            return ['en' => $this->default ?? '', 'np' => ''];
        }

        return match ($this->type) {
            FieldType::Repeater => $this->default ?? [],
            FieldType::Toggle => (bool) $this->default,
            FieldType::Number, FieldType::Select, FieldType::Datetime => $this->default,
            default => $this->default ?? '',
        };
    }

    /**
     * Build validation rules for this field, keyed by its dot-notation path.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(string $prefix = ''): array
    {
        $path = $this->path($prefix);
        $presence = $this->required ? 'required' : 'nullable';

        if ($this->translatable) {
            return [
                $path => [$presence, 'array'],
                "{$path}.en" => [$presence, ...$this->textRules($this->required)],
                "{$path}.np" => ['nullable', ...$this->textRules(false)],
            ];
        }

        $rules = match ($this->type) {
            FieldType::Text, FieldType::Textarea, FieldType::RichText => [$presence, ...$this->textRules($this->required)],
            FieldType::Slug => [$presence, 'string', 'max:255', 'alpha_dash:ascii'],
            FieldType::Url, FieldType::Image => [$presence, 'string', 'max:2048', new SafeUrl, ...($this->urlRule === null ? [] : [$this->urlRule])],
            FieldType::Number => [$presence, 'numeric'],
            FieldType::Toggle => ['boolean'],
            FieldType::Select => [$presence, Rule::in(array_map('strval', array_keys($this->options())))],
            FieldType::Color => [$presence, 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            FieldType::Icon => [$presence, 'string', 'max:50', 'regex:/^[a-z0-9-]+$/'],
            FieldType::Datetime => [$presence, 'date'],
            FieldType::Repeater => array_values(array_filter([
                $presence,
                'array',
                $this->maxItems !== null ? "max:{$this->maxItems}" : null,
            ])),
        };

        $result = [$path => $rules];

        if ($this->type === FieldType::Repeater) {
            foreach ($this->children as $child) {
                $result = [...$result, ...$child->rules("{$path}.*")];
            }
        }

        return $result;
    }

    /**
     * Human readable attribute names for validation messages.
     *
     * @return array<string, string>
     */
    public function attributes(string $prefix = ''): array
    {
        $path = $this->path($prefix);
        $label = Str::lower($this->label);

        $attributes = [$path => $label];

        if ($this->translatable) {
            $attributes["{$path}.en"] = $label;
            $attributes["{$path}.np"] = "{$label} (Nepali)";
        }

        foreach ($this->children as $child) {
            $attributes = [...$attributes, ...$child->attributes("{$path}.*")];
        }

        return $attributes;
    }

    /**
     * @return list<mixed>
     */
    private function textRules(bool $required): array
    {
        if ($this->type === FieldType::RichText) {
            return ['string', new RichTextContent($this->maxLength, $required)];
        }

        return ['string', "max:{$this->maxLength}"];
    }

    private function path(string $prefix): string
    {
        return $prefix === '' ? $this->name : "{$prefix}.{$this->name}";
    }
}
