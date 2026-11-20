<?php

use App\Enums\PublishStatus;
use App\Models\Page;
use App\Models\User;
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
