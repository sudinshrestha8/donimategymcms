<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Imports the official DOMIN8 FIT CLUB logos and the gallery placeholder graphics
 * from database/seeders/assets into the media library.
 *
 * The gallery images are branded placeholders, not real photos: replace them from
 * Admin > Media library once genuine gym photos are available.
 */
class MediaSeeder extends Seeder
{
    public const string COMPANY_LOGO = 'media/domin8-logo.png';

    public const string LOGO_MARK = 'media/domin8-mark.png';

    /**
     * @var array<string, array{source: string, alt: string}>
     */
    private const array FILES = [
        self::COMPANY_LOGO => [
            'source' => 'domin8-logo.png',
            'alt' => 'DOMIN8 FIT CLUB logo',
        ],
        self::LOGO_MARK => [
            'source' => 'domin8-mark.png',
            'alt' => 'DOMIN8 D8 monogram',
        ],
        'media/gallery-1.jpg' => ['source' => 'gallery/placeholder-1.jpg', 'alt' => 'Gym photo placeholder 1'],
        'media/gallery-2.jpg' => ['source' => 'gallery/placeholder-2.jpg', 'alt' => 'Gym photo placeholder 2'],
        'media/gallery-3.jpg' => ['source' => 'gallery/placeholder-3.jpg', 'alt' => 'Gym photo placeholder 3'],
        'media/gallery-4.jpg' => ['source' => 'gallery/placeholder-4.jpg', 'alt' => 'Gym photo placeholder 4'],
        'media/gallery-5.jpg' => ['source' => 'gallery/placeholder-5.jpg', 'alt' => 'Gym photo placeholder 5'],
        'media/gallery-6.jpg' => ['source' => 'gallery/placeholder-6.jpg', 'alt' => 'Gym photo placeholder 6'],
    ];

    private const int MAX_LOGO_WIDTH = 640;

    public function run(): void
    {
        foreach (self::FILES as $path => $file) {
            $source = database_path('seeders/assets/'.$file['source']);

            if (! is_file($source)) {
                $this->command?->warn("Skipping missing asset: {$file['source']}");

                continue;
            }

            $isPng = str_ends_with($path, '.png');
            $contents = $isPng ? $this->resized($source) : (string) file_get_contents($source);
            Storage::disk('public')->put($path, $contents);
            [$width, $height] = getimagesizefromstring($contents) ?: [null, null];

            Media::query()->updateOrCreate(['disk' => 'public', 'path' => $path], [
                'filename' => basename($path),
                'mime_type' => $isPng ? 'image/png' : 'image/jpeg',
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
        $original = (string) file_get_contents($source);
        [$width, $height] = getimagesize($source) ?: [0, 0];

        if (! function_exists('imagecreatefromstring') || $width <= self::MAX_LOGO_WIDTH) {
            return $original;
        }

        $image = imagecreatefromstring($original);
        $scaled = imagescale($image, self::MAX_LOGO_WIDTH, (int) round($height * self::MAX_LOGO_WIDTH / $width), IMG_BICUBIC);
        imagesavealpha($scaled, true);

        ob_start();
        imagepng($scaled, null, 9);

        return (string) ob_get_clean();
    }
}
