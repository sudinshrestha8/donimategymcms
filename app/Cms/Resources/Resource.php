<?php

namespace App\Cms\Resources;

use App\Cms\Fields\Field;
use App\Cms\Fields\FieldType;
use App\Cms\Fields\Schema;
use BackedEnum;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Describes how a content collection is listed, edited and validated in the CMS.
 *
 * @template TModel of Model
 */
abstract class Resource
{
    abstract public function key(): string;

    abstract public function label(): string;

    abstract public function singularLabel(): string;

    abstract public function icon(): string;

    /**
     * @return class-string<TModel>
     */
    abstract public function model(): string;

    /**
     * @return list<Field>
     */
    abstract public function fields(): array;

    /**
     * Columns shown on the index table. Types: text, image, badge, boolean, date.
     *
     * @return list<array{name: string, label: string, type: string}>
     */
    abstract public function columns(): array;

    public function titleAttribute(): string
    {
        return 'title';
    }

    /**
     * @return Builder<TModel>
     */
    public function query(): Builder
    {
        return $this->model()::query()->latest('id');
    }

    /**
     * @param  TModel  $record
     */
    public function publicUrl(Model $record): ?string
    {
        return null;
    }

    /**
     * @param  Builder<TModel>  $query
     */
    public function search(Builder $query, string $term): void
    {
        $query->where($this->titleAttribute(), 'like', '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%');
    }

    /**
     * @param  TModel|null  $record
     * @return array<string, list<mixed>>
     */
    public function rules(?Model $record = null): array
    {
        $rules = Schema::rules($this->fields());

        if (isset($rules['slug'])) {
            $rules['slug'][] = Rule::unique((new ($this->model()))->getTable(), 'slug')->ignore($record?->getKey());
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return Schema::attributes($this->fields());
    }

    /**
     * Copy validated form data onto the record.
     *
     * @param  TModel  $record
     * @param  array<string, mixed>  $data
     */
    public function fill(Model $record, array $data): void
    {
        foreach ($this->fields() as $field) {
            if ($field->type === FieldType::Toggle) {
                $record->setAttribute($field->name, (bool) ($data[$field->name] ?? false));

                continue;
            }

            if (array_key_exists($field->name, $data)) {
                $record->setAttribute($field->name, $data[$field->name]);
            }
        }

        if ($this->hasSlug() && blank($record->getAttribute('slug'))) {
            $record->setAttribute('slug', $this->uniqueSlug($record));
        }
    }

    /**
     * Values for the edit form, shaped the way the field renderer expects them.
     *
     * @param  TModel|null  $record
     * @return array<string, mixed>
     */
    public function formData(?Model $record): array
    {
        $values = Schema::defaults($this->fields());

        if ($record === null) {
            return $values;
        }

        foreach ($this->fields() as $field) {
            $value = $record->getAttribute($field->name);

            $values[$field->name] = match (true) {
                $value instanceof BackedEnum => $value->value,
                $value instanceof DateTimeInterface => $value->format('Y-m-d\TH:i'),
                $field->isTranslatable() => [...$field->defaultValue(), ...($value ?? [])],
                $value === null => $field->defaultValue(),
                default => $value,
            };
        }

        return $values;
    }

    /**
     * One row of the index table.
     *
     * @param  TModel  $record
     * @return array<string, mixed>
     */
    public function row(Model $record): array
    {
        $row = ['id' => $record->getKey(), 'public_url' => $this->publicUrl($record)];

        foreach ($this->columns() as $column) {
            $value = data_get($record, $column['name']);

            $row[$column['name']] = match (true) {
                is_array($value) => $value['en'] ?? null,
                $value instanceof BackedEnum => method_exists($value, 'label') ? $value->label() : $value->value,
                $value instanceof DateTimeInterface => $value->format('Y-m-d'),
                default => $value,
            };
        }

        return $row;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'key' => $this->key(),
            'label' => $this->label(),
            'singularLabel' => $this->singularLabel(),
            'icon' => $this->icon(),
        ];
    }

    private function hasSlug(): bool
    {
        return collect($this->fields())->contains(fn (Field $field): bool => $field->type === FieldType::Slug);
    }

    /**
     * @param  TModel  $record
     */
    private function uniqueSlug(Model $record): string
    {
        $title = $record->getAttribute($this->titleAttribute());
        $base = Str::slug(is_array($title) ? (string) ($title['en'] ?? '') : (string) $title) ?: Str::lower(Str::random(8));
        $slug = $base;
        $suffix = 2;

        while ($this->model()::query()->where('slug', $slug)->whereKeyNot($record->getKey())->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
