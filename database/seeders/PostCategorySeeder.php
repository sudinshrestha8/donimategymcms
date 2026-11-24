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
            ['slug' => 'training', 'name' => 'Training', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['slug' => 'project', 'name' => 'Project', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['slug' => 'admission', 'name' => 'Admission', 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ]);
    }
}
