<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Brand>
 */
class BrandFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'name' => ['en' => $name, 'np' => null],
            'short_name' => Str::upper(Str::substr(Str::slug($name, ''), 0, 4)),
            'slug' => Str::slug($name),
            'tagline' => ['en' => fake()->sentence(4), 'np' => null],
            'description' => ['en' => fake()->sentence(12), 'np' => null],
            'logo' => null,
            'icon' => 'graduation-cap',
            'accent_color' => fake()->hexColor(),
            'url' => null,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
