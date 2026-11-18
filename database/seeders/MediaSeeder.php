<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Imports the official logos from the projectassests folder into the media library.
 */
class MediaSeeder extends Seeder
{
    public const string COMPANY_LOGO = 'media/ahitv-logo.png';

    public const string CODING_SCHOOL_LOGO = 'media/ahcs-logo.png';

    /**
     * @var array<string, array{source: string, alt: string}>
     */
    private const array FILES = [
        self::COMPANY_LOGO => [
            'source' => 'asiamhimalayaitvillagelogo.png',
            'alt' => 'Asian Himalaya I.T. Village logo',
        ],
        self::CODING_SCHOOL_LOGO => [
            'source' => 'AHCSlogo.png',
            'alt' => 'Asian Himalayan Coding School logo',
        ],
    ];

    private const int MAX_WIDTH = 480;

    public function run(): void
    {
        foreach (self::FILES as $path => $file) {
            $source = base_path('projectassests/'.$file['source']);

            if (! is_file($source)) {
                $this->command?->warn("Skipping missing logo: {$file['source']}");

                continue;
            }

            $contents = $this->resized($source);
            Storage::disk('public')->put($path, $contents);
            [$width, $height] = getimagesizefromstring($contents) ?: [null, null];

            Media::query()->updateOrCreate(['disk' => 'public', 'path' => $path], [
                'filename' => basename($path),
                'mime_type' => 'image/png',
                'size' => strlen($contents),
                'width' => $width,
                'height' => $height,
                'alt' => $file['alt'],
            ]);
        }
    }

    /**
     * Downscale large source logos so they are light enough to load on every page.
     */
    private function resized(string $source): string
    {
        $original = file_get_contents($source);
        [$width, $height] = getimagesize($source) ?: [0, 0];

        if (! function_exists('imagecreatefromstring') || $width <= self::MAX_WIDTH) {
            return $original;
        }

        $image = imagecreatefromstring($original);
        $scaled = imagescale($image, self::MAX_WIDTH, (int) round($height * self::MAX_WIDTH / $width), IMG_BICUBIC);
        imagesavealpha($scaled, true);

        ob_start();
        imagepng($scaled, null, 9);

        return (string) ob_get_clean();
    }
}
