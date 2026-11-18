<?php

namespace Database\Factories;

use App\Enums\ClientType;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company(),
            'short_name' => null,
            'logo' => null,
            'type' => ClientType::Private,
            'website' => null,
            'is_visible' => true,
            'permission_confirmed' => true,
            'sort_order' => 0,
        ];
    }

    public function withoutPermission(): static
    {
        return $this->state(fn (array $attributes) => [
            'permission_confirmed' => false,
        ]);
    }
}
