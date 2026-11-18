<?php

namespace App\Concerns;

trait HasTranslations
{
    /**
     * Resolve a translatable JSON attribute for the given locale, falling back to the default locale.
     */
    public function translate(string $attribute, ?string $locale = null): string
    {
        $value = $this->getAttribute($attribute);

        if (! is_array($value)) {
            return (string) $value;
        }

        $locale ??= app()->getLocale();

        return (string) ($value[$locale] ?? null ?: $value[config('app.fallback_locale')] ?? '');
    }
}
