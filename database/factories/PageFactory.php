<?php

namespace Database\Factories;

use App\Enums\PublishStatus;
use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'title' => ['en' => Str::title($title), 'np' => null],
            'slug' => Str::slug($title),
            'blocks' => [],
            'seo' => null,
            'status' => PublishStatus::Published,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PublishStatus::Draft,
        ]);
    }

    public function home(): static
    {
        return $this->state(fn (array $attributes) => [
            'slug' => Page::HOME_SLUG,
        ]);
    }

    /**
     * @param  list<array<string, mixed>>  $blocks
     */
    public function withBlocks(array $blocks): static
    {
        return $this->state(fn (array $attributes) => [
            'blocks' => array_map(fn (array $block): array => [
                'id' => (string) Str::uuid(),
                'enabled' => true,
                'settings' => [],
                'data' => [],
                ...$block,
            ], $blocks),
        ]);
    }
}
