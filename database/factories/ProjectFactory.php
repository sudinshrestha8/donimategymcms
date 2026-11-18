<?php

namespace Database\Factories;

use App\Enums\PublishStatus;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'title' => ['en' => $title, 'np' => null],
            'slug' => Str::slug($title),
            'client_id' => null,
            'category' => fake()->randomElement(array_keys(Project::CATEGORIES)),
            'year' => fake()->numberBetween(2020, 2026),
            'period' => null,
            'summary' => ['en' => fake()->sentence(15), 'np' => null],
            'body' => null,
            'cover_image' => null,
            'amount' => fake()->numberBetween(50_000, 750_000),
            'show_amount' => false,
            'is_featured' => false,
            'status' => PublishStatus::Published,
            'sort_order' => 0,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PublishStatus::Draft,
        ]);
    }
}
