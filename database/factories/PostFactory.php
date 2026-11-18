<?php

namespace Database\Factories;

use App\Enums\PublishStatus;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'title' => ['en' => $title, 'np' => null],
            'slug' => Str::slug($title),
            'category' => fake()->randomElement(array_keys(Post::CATEGORIES)),
            'excerpt' => ['en' => fake()->sentence(18), 'np' => null],
            'body' => ['en' => fake()->paragraphs(3, true), 'np' => null],
            'cover_image' => null,
            'is_featured' => false,
            'status' => PublishStatus::Published,
            'published_at' => now()->subDay(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PublishStatus::Draft,
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn (array $attributes) => [
            'published_at' => now()->addWeek(),
        ]);
    }
}
