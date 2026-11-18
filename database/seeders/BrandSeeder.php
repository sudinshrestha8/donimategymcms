<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            [
                'slug' => 'ahdu',
                'short_name' => 'AHDU',
                'name' => ['en' => 'Asian Himalaya Digital University'],
                'tagline' => ['en' => 'Digital Trainings & Digital Education'],
                'description' => ['en' => 'Short-term trainings, continuing education and I.T. sector academic education delivered under the AHITV umbrella.'],
                'logo' => null,
                'icon' => 'graduation-cap',
                'accent_color' => '#1F4E9E',
                'url' => '/ahdu',
            ],
            [
                'slug' => 'ahcs',
                'short_name' => 'AHCS',
                'name' => ['en' => 'Asian Himalayan Coding School'],
                'tagline' => ['en' => 'Fun Coding for Young Minds'],
                'description' => ['en' => 'Child education based on fun coding and programming, building problem-solving skills from an early age.'],
                'logo' => MediaSeeder::CODING_SCHOOL_LOGO,
                'icon' => 'code',
                'accent_color' => '#F58220',
                'url' => '/coding-school',
            ],
            [
                'slug' => 'ah-digi',
                'short_name' => 'AH-Digi',
                'name' => ['en' => 'Asian Himalaya Digi'],
                'tagline' => ['en' => 'Creative Media & Technology'],
                'description' => ['en' => 'Graphic design, digital marketing, printing, video production and documentary preparation that turn brand concepts into digital realities.'],
                'logo' => null,
                'icon' => 'clapperboard',
                'accent_color' => '#6B3FA0',
                'url' => '/digi',
            ],
        ];

        foreach ($brands as $order => $brand) {
            Brand::query()->updateOrCreate(['slug' => $brand['slug']], [...$brand, 'sort_order' => $order, 'is_active' => true]);
        }
    }
}
