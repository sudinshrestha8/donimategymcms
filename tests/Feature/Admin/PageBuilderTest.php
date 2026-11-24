<?php

use App\Enums\PublishStatus;
use App\Models\Page;
use App\Models\User;
use Database\Seeders\HomeMediaSectionsSeeder;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function pagePayload(array $overrides = []): array
{
    return [
        'title' => ['en' => 'Our Services', 'np' => null],
        'slug' => 'our-services',
        'status' => 'published',
        'seo' => ['title' => ['en' => ''], 'description' => ['en' => '']],
        'blocks' => [
            [
                'id' => (string) Str::uuid(),
                'type' => 'hero',
                'enabled' => true,
                'settings' => ['background' => 'white', 'spacing' => 'md'],
                'data' => [
                    'headline' => ['en' => 'Digital solutions'],
                    'primary_cta_url' => '/contact',
                    'variant' => 'split',
                    'highlights' => [],
                ],
            ],
        ],
        ...$overrides,
    ];
}

test('guests are redirected to login from the page builder', function () {
    $this->get(route('admin.pages.index'))->assertRedirect(route('login'));
});

test('viewers can browse pages but cannot change them', function () {
    $viewer = User::factory()->create();
    $page = Page::factory()->create();

    $this->actingAs($viewer)->get(route('admin.pages.index'))->assertOk();
    $this->actingAs($viewer)->put(route('admin.pages.update', $page), pagePayload())->assertForbidden();
});

test('editors can create a page from blocks', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->post(route('admin.pages.store'), pagePayload())
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $page = Page::query()->where('slug', 'our-services')->sole();

    expect($page->status)->toBe(PublishStatus::Published)
        ->and($page->blocks)->toHaveCount(1)
        ->and($page->blocks[0]['data']['headline']['en'])->toBe('Digital solutions');
});

test('pages reject unknown block types', function () {
    $editor = User::factory()->editor()->create();
    $payload = pagePayload();
    $payload['blocks'][0]['type'] = 'custom_html';

    $this->actingAs($editor)
        ->post(route('admin.pages.store'), $payload)
        ->assertSessionHasErrors('blocks.0.type');
});

test('editors can publish a full-width hero background on the home page', function () {
    $editor = User::factory()->editor()->create();
    $home = Page::factory()->home()->create();
    $payload = pagePayload(['slug' => Page::HOME_SLUG]);
    $payload['blocks'][0]['data']['variant'] = 'full_width';
    $payload['blocks'][0]['data']['image'] = 'media/hero-background.webp';

    $this->actingAs($editor)
        ->put(route('admin.pages.update', $home), $payload)
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.pages.edit', $home));

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('blocks.0.data.variant', 'full_width')
            ->where('blocks.0.data.image', 'media/hero-background.webp'));
});

test('block data is validated against the block schema', function () {
    $editor = User::factory()->editor()->create();
    $payload = pagePayload();
    $payload['blocks'][0]['data']['headline'] = ['en' => ''];
    $payload['blocks'][0]['data']['primary_cta_url'] = 'javascript:alert(1)';

    $this->actingAs($editor)
        ->post(route('admin.pages.store'), $payload)
        ->assertSessionHasErrors([
            'blocks.0.data.headline.en',
            'blocks.0.data.primary_cta_url' => 'The primary button link must be a relative path or an http, https, mailto or tel link.',
        ]);
});

test('editors can publish gallery photos, staff profiles and video players on the home page', function () {
    $editor = User::factory()->editor()->create();
    $home = Page::factory()->home()->create();
    $blocks = [
        [
            'type' => 'gallery',
            'data' => [
                'title' => ['en' => 'Gallery'],
                'photos' => [[
                    'image' => 'media/workshop.webp',
                    'alt_text' => ['en' => 'Participants seated at the workshop'],
                    'caption' => ['en' => 'Training workshop'],
                ]],
            ],
        ],
        [
            'type' => 'staff',
            'data' => [
                'title' => ['en' => 'Staff'],
                'staff_members' => [[
                    'name' => ['en' => 'Asha'],
                    'role' => ['en' => 'Trainer'],
                    'photo' => 'media/asha.webp',
                    'bio' => ['en' => 'Leads staff training.'],
                ]],
            ],
        ],
        [
            'type' => 'video',
            'data' => [
                'title' => ['en' => 'Video'],
                'videos' => [
                    ['title' => ['en' => 'Training overview'], 'video_url' => 'https://www.youtube.com/watch?feature=shared&v=7cjVj1ZyzyE'],
                    ['title' => ['en' => 'Workshop highlights'], 'video_url' => 'https://vimeo.com/76979871'],
                ],
            ],
        ],
    ];
    $payload = pagePayload([
        'slug' => Page::HOME_SLUG,
        'blocks' => array_map(fn (array $block): array => [
            'id' => (string) Str::uuid(),
            'enabled' => true,
            'settings' => ['background' => 'white', 'spacing' => 'md'],
            ...$block,
        ], $blocks),
    ]);

    $this->actingAs($editor)
        ->put(route('admin.pages.update', $home), $payload)
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.pages.edit', $home));

    expect(array_column($home->refresh()->blocks, 'data'))->toBe(array_column($blocks, 'data'));

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('blocks', 3)
            ->where('blocks.0.data.photos.0', $blocks[0]['data']['photos'][0])
            ->where('blocks.1.data.staff_members.0', $blocks[1]['data']['staff_members'][0])
            ->where('blocks.2.resolved.videos.0.embed_url', 'https://www.youtube-nocookie.com/embed/7cjVj1ZyzyE')
            ->where('blocks.2.resolved.videos.1.embed_url', 'https://player.vimeo.com/video/76979871?dnt=1'));
});

test('pages reject unsupported video links', function (string $url) {
    $editor = User::factory()->editor()->create();
    $payload = pagePayload();
    $payload['blocks'][0]['type'] = 'video';
    $payload['blocks'][0]['data'] = [
        'title' => ['en' => 'Video'],
        'videos' => [['title' => ['en' => 'Training'], 'video_url' => $url]],
    ];

    $this->actingAs($editor)
        ->post(route('admin.pages.store'), $payload)
        ->assertSessionHasErrors([
            'blocks.0.data.videos.0.video_url' => 'The video link must be an HTTPS YouTube or Vimeo video link.',
        ]);

    $this->assertDatabaseMissing('pages', ['slug' => 'our-services']);
})->with([
    'untrusted host' => 'https://www.youtube.com.example.test/embed/7cjVj1ZyzyE',
    'missing video ID' => 'https://www.youtube.com/watch',
    'non-HTTPS link' => 'http://youtu.be/7cjVj1ZyzyE',
]);

test('the home media seeder adds missing sections once and preserves edited sections', function () {
    $home = Page::factory()->home()->withBlocks([
        ['type' => 'hero', 'data' => ['headline' => ['en' => 'Existing headline']]],
        ['type' => 'gallery', 'data' => ['title' => ['en' => 'Our photo collection']]],
        ['type' => 'cta_banner', 'data' => ['title' => ['en' => 'Get in touch']]],
    ])->create();
    $originalBlocks = $home->blocks;

    $this->seed(HomeMediaSectionsSeeder::class);
    $blocks = $home->refresh()->blocks;
    $this->seed(HomeMediaSectionsSeeder::class);

    expect(array_column($blocks, 'type'))->toBe(['hero', 'gallery', 'staff', 'video', 'cta_banner']);
    expect([$blocks[0], $blocks[1], $blocks[4]])->toBe($originalBlocks);
    expect($home->refresh()->blocks)->toBe($blocks);
});

test('reserved slugs cannot be used for pages', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->post(route('admin.pages.store'), pagePayload(['slug' => 'dashboard']))
        ->assertSessionHasErrors(['slug' => 'This slug is reserved by the website. Please choose another.']);
});

test('the home page cannot be deleted', function () {
    $editor = User::factory()->editor()->create();
    $home = Page::factory()->home()->create();

    $this->actingAs($editor)->delete(route('admin.pages.destroy', $home))->assertStatus(422);

    $this->assertModelExists($home);
});

test('duplicating a page creates a draft copy with new block ids', function () {
    $editor = User::factory()->editor()->create();
    $page = Page::factory()->withBlocks([['type' => 'hero', 'data' => ['headline' => ['en' => 'Hi']]]])->create(['slug' => 'about']);

    $this->actingAs($editor)->post(route('admin.pages.duplicate', $page))->assertRedirect();

    $copy = Page::query()->where('slug', 'about-copy')->sole();

    expect($copy->status)->toBe(PublishStatus::Draft)
        ->and($copy->blocks[0]['id'])->not->toBe($page->blocks[0]['id']);
});
