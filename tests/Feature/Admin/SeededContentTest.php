<?php

use App\Models\Page;
use App\Models\User;
use Database\Seeders\PageSeeder;

test('every seeded page passes the page builder validation', function () {
    $this->seed(PageSeeder::class);
    $editor = User::factory()->editor()->create();

    expect(Page::query()->count())->toBeGreaterThan(0);

    Page::query()->each(function (Page $page) use ($editor): void {
        $this->actingAs($editor)
            ->put(route('admin.pages.update', $page), [
                'title' => $page->title,
                'slug' => $page->slug,
                'status' => $page->status->value,
                'seo' => $page->seo,
                'blocks' => $page->blocks,
            ])
            ->assertSessionHasNoErrors();
    });
});
