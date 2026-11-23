<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->superAdmin()->create([
            'name' => 'Site Administrator',
            'email' => 'admin@asianhitvillage.com.np',
        ]);

        $this->call([
            MediaSeeder::class,
            SettingsSeeder::class,
            BrandSeeder::class,
            ClientSeeder::class,
            ProjectSeeder::class,
            PostSeeder::class,
            PageSeeder::class,
            HomeMediaSectionsSeeder::class,
        ]);
    }
}
