<?php

use App\Models\Page;
use App\Models\Post;
use Database\Seeders\MediaSeeder;
use Database\Seeders\PageSeeder;
use Database\Seeders\SettingsSeeder;
use Inertia\Testing\AssertableInertia as Assert;

test('the home page renders only enabled blocks of known types', function () {
    Page::factory()->home()->withBlocks([
        ['type' => 'hero', 'data' => ['headline' => ['en' => 'Build your strongest']]],
        ['type' => 'rich_text', 'enabled' => false, 'data' => ['body' => ['en' => 'Hidden']]],
        ['type' => 'retired_block', 'data' => []],
    ])->create();

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('site/Page')
            ->has('blocks', 1)
            ->where('blocks.0.type', 'hero')
            ->where('blocks.0.data.headline.en', 'Build your strongest')
            ->where('blocks.0.settings.spacing', 'md'));
});

test('removed corporate blocks are skipped instead of breaking a page', function () {
    Page::factory()->home()->withBlocks([
        ['type' => 'brand_cards', 'data' => ['title' => ['en' => 'Brands']]],
        ['type' => 'project_showcase', 'data' => []],
        ['type' => 'client_logos', 'data' => []],
    ])->create();

    $this->get(route('home'))->assertOk()->assertInertia(fn (Assert $page) => $page->has('blocks', 0));
});

test('the seeded gym site publishes the pricing, facilities and contact details from the requirements', function () {
    $this->seed([MediaSeeder::class, SettingsSeeder::class, PageSeeder::class]);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('site.company_name.en', 'DOMIN8 FIT CLUB')
            ->where('site.phones.0.number', '9861059492')
            ->where('site.whatsapp_number', '9779861059492')
            ->where('theme.primary', '#D50511')
            ->where('blocks.0.type', 'hero')
            ->where('blocks.0.data.headline.en', 'Build your strongest')
            ->where('blocks.0.data.highlight.en', 'self.')
            ->where('blocks', fn ($blocks) => collect($blocks)->pluck('type')->contains('pricing')
                && collect($blocks)->pluck('type')->contains('contact')
                && collect($blocks)->pluck('type')->contains('testimonials')));
});

test('the membership page lists every package price in NPR', function () {
    $this->seed([MediaSeeder::class, SettingsSeeder::class, PageSeeder::class]);

    $expected = [
        'Daily Pass' => ['400'],
        'Gym + Cardio' => ['4,500', '10,500', '20,000', '35,000'],
        'Gym Only' => ['3,500', '8,500', '15,000', '27,000'],
        'Locker' => ['500', '1,050', '2,400'],
    ];

    $this->get(route('pages.show', 'membership'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('blocks', function ($blocks) use ($expected): bool {
                $pricing = collect($blocks)->firstWhere('type', 'pricing');
                $groups = collect($pricing['data']['groups'])->mapWithKeys(fn (array $group): array => [
                    $group['title']['en'] => collect($group['plans'])->pluck('price')->all(),
                ])->all();

                return $pricing['data']['currency'] === 'NPR'
                    && $pricing['data']['admission_price'] === '1,000'
                    && $groups === $expected;
            }));
});

test('every page in the gym site map is published', function (string $slug) {
    $this->seed([MediaSeeder::class, SettingsSeeder::class, PageSeeder::class]);

    $this->get($slug === 'home' ? route('home') : route('pages.show', $slug))->assertOk();
})->with(['home', 'about', 'facilities', 'membership', 'gallery', 'contact']);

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

test('posts are only visible once published', function () {
    $live = Post::factory()->create();
    $scheduled = Post::factory()->scheduled()->create();
    $draft = Post::factory()->draft()->create();

    $this->get(route('posts.show', $live->slug))->assertOk();
    $this->get(route('posts.show', $scheduled->slug))->assertNotFound();
    $this->get(route('posts.show', $draft->slug))->assertNotFound();
});
