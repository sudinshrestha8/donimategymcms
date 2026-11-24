<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Accepts relative paths, anchors and http(s), mailto and tel links while rejecting
 * executable schemes such as `javascript:` or `data:` that would be unsafe in an href or src.
 */
class SafeUrl implements ValidationRule
{
    /**
     * @var list<string>
     */
    private const array ALLOWED_SCHEMES = ['http', 'https', 'mailto', 'tel'];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('The :attribute must be a valid link.');

            return;
        }

        if (! self::isSafe($value)) {
            $fail('The :attribute must be a relative path or an http, https, mailto or tel link.');
        }
    }

    public static function isSafe(string $url): bool
    {
        $normalized = preg_replace('/[\x00-\x20]+/', '', $url) ?? '';

        return preg_match('/^([a-z][a-z0-9+.\-]*):/i', $normalized, $matches) !== 1
            || in_array(strtolower($matches[1]), self::ALLOWED_SCHEMES, true);
    }
}
