<?php

use App\Models\Brand;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use Inertia\Testing\AssertableInertia as Assert;

test('the home page renders only enabled blocks of known types', function () {
    Page::factory()->home()->withBlocks([
        ['type' => 'hero', 'data' => ['headline' => ['en' => 'Building Digital Solutions']]],
        ['type' => 'rich_text', 'enabled' => false, 'data' => ['body' => ['en' => 'Hidden']]],
        ['type' => 'retired_block', 'data' => []],
    ])->create();

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('site/Page')
            ->has('blocks', 1)
            ->where('blocks.0.type', 'hero')
            ->where('blocks.0.data.headline.en', 'Building Digital Solutions')
            ->where('blocks.0.settings.spacing', 'md'));
});

test('blocks resolve their collection data', function () {
    Brand::factory()->create(['short_name' => 'AHDU']);
    Brand::factory()->inactive()->create(['short_name' => 'OLD']);
    Page::factory()->home()->withBlocks([['type' => 'brand_cards', 'data' => ['title' => ['en' => 'Brands']]]])->create();

    $this->get(route('home'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('blocks.0.resolved.brands', 1)
            ->where('blocks.0.resolved.brands.0.short_name', 'AHDU'));
});

test('published pages are reachable by slug', function () {
    Page::factory()->create(['slug' => 'about', 'title' => ['en' => 'About Us']]);

    $this->get(route('pages.show', 'about'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('page.title.en', 'About Us'));
});

test('draft, missing and home slug pages are not found', function (string $slug) {
    Page::factory()->home()->create();
    Page::factory()->draft()->create(['slug' => 'coming-soon']);

    $this->get("/{$slug}")->assertNotFound();
})->with(['coming-soon', 'does-not-exist', 'home']);

test('project pages hide the contract amount unless it is enabled', function (bool $showAmount, ?string $expected) {
    $project = Project::factory()->create(['amount' => 715855, 'show_amount' => $showAmount]);

    $this->get(route('projects.show', $project->slug))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('project.amount', $expected));
})->with([
    'hidden' => [false, null],
    'shown' => [true, '715855.00'],
]);

test('draft projects are not found', function () {
    $project = Project::factory()->draft()->create();

    $this->get(route('projects.show', $project->slug))->assertNotFound();
});

test('posts are only visible once published', function () {
    $live = Post::factory()->create();
    $scheduled = Post::factory()->scheduled()->create();
    $draft = Post::factory()->draft()->create();

    $this->get(route('posts.show', $live->slug))->assertOk();
    $this->get(route('posts.show', $scheduled->slug))->assertNotFound();
    $this->get(route('posts.show', $draft->slug))->assertNotFound();
});
