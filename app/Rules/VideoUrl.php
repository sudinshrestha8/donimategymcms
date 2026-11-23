<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class VideoUrl implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (self::embedUrl($value) === null) {
            $fail('The :attribute must be an HTTPS YouTube or Vimeo video link.');
        }
    }

    public static function embedUrl(mixed $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $parts = parse_url($url);

        if ($parts === false || strtolower($parts['scheme'] ?? '') !== 'https'
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        $vimeoPath = match ($host) {
            'vimeo.com', 'www.vimeo.com' => '~^/([1-9][0-9]*)/?$~D',
            'player.vimeo.com' => '~^/video/([1-9][0-9]*)/?$~D',
            default => null,
        };

        if ($vimeoPath !== null) {
            return preg_match($vimeoPath, $path, $matches) === 1
                ? "https://player.vimeo.com/video/{$matches[1]}?dnt=1"
                : null;
        }

        $id = match ($host) {
            'youtu.be' => trim($path, '/'),
            'youtube.com', 'www.youtube.com', 'm.youtube.com' => self::youtubeId($path, $parts['query'] ?? ''),
            'www.youtube-nocookie.com' => preg_match('~^/embed/([^/]+)/?$~D', $path, $matches) === 1 ? $matches[1] : null,
            default => null,
        };

        return is_string($id) && preg_match('/^[A-Za-z0-9_-]{11}$/D', $id) === 1
            ? "https://www.youtube-nocookie.com/embed/{$id}"
            : null;
    }

    private static function youtubeId(string $path, string $query): ?string
    {
        if ($path === '/watch') {
            return preg_match('~(?:^|&)v=([A-Za-z0-9_-]{11})(?:&|$)~D', $query, $matches) === 1
                ? $matches[1]
                : null;
        }

        return preg_match('~^/(?:embed|shorts|live)/([^/]+)/?$~D', $path, $matches) === 1
            ? $matches[1]
            : null;
    }
}
