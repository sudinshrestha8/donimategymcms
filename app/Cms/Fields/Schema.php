<?php

namespace App\Cms\Fields;

/**
 * Helpers for working with a list of fields as a whole.
 */
final class Schema
{
    /**
     * @param  list<Field>  $fields
     * @return array<string, list<mixed>>
     */
    public static function rules(array $fields, string $prefix = ''): array
    {
        $rules = [];

        foreach ($fields as $field) {
            $rules = [...$rules, ...$field->rules($prefix)];
        }

        return $rules;
    }

    /**
     * @param  list<Field>  $fields
     * @return array<string, string>
     */
    public static function attributes(array $fields, string $prefix = ''): array
    {
        $attributes = [];

        foreach ($fields as $field) {
            $attributes = [...$attributes, ...$field->attributes($prefix)];
        }

        return $attributes;
    }

    /**
     * @param  list<Field>  $fields
     * @return array<string, mixed>
     */
    public static function defaults(array $fields): array
    {
        $defaults = [];

        foreach ($fields as $field) {
            $defaults[$field->name] = $field->defaultValue();
        }

        return $defaults;
    }

    /**
     * @param  list<Field>  $fields
     * @return list<array<string, mixed>>
     */
    public static function toArray(array $fields): array
    {
        return array_map(fn (Field $field): array => $field->toArray(), $fields);
    }
}
