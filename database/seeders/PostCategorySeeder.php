<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $timestamp = now();

        DB::table('post_categories')->insertOrIgnore([
            ['slug' => 'announcement', 'name' => 'Announcement', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['slug' => 'offer', 'name' => 'Offer', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['slug' => 'event', 'name' => 'Event', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['slug' => 'fitness-tips', 'name' => 'Fitness tips', 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ]);
    }
}
