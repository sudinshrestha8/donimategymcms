<?php

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * @param  array<string, mixed>  $body
 * @return array<string, mixed>
 */
function textBlockPagePayload(array $body): array
{
    return [
        'title' => ['en' => 'About us', 'np' => null],
        'slug' => 'about',
        'status' => 'published',
        'seo' => [],
        'blocks' => [[
            'id' => (string) Str::uuid(),
            'type' => 'rich_text',
            'enabled' => true,
            'settings' => ['background' => 'white', 'spacing' => 'md'],
            'data' => ['body' => $body, 'width' => 'narrow', 'align' => 'center'],
        ]],
    ];
}

/**
 * @param  array<string, mixed>  $body
 * @return array<string, mixed>
 */
function collectionPayload(string $collection, Post|Project $record, array $body): array
{
    return [
        'title' => $record->title,
        'slug' => $record->slug,
        'category' => $record->category,
        'status' => 'published',
        'body' => $body,
        ...($collection === 'projects' ? ['sort_order' => 0] : []),
    ];
}

test('the Text block saves formatted English and Nepali bodies independently', function () {
    $editor = User::factory()->editor()->create();
    $page = Page::factory()->create(['slug' => 'about']);
    $english = richTextDocument([[
        'type' => 'paragraph',
        'attrs' => ['textAlign' => 'justify'],
        'content' => [['type' => 'text', 'text' => 'We build software', 'marks' => [['type' => 'bold']]]],
    ]]);
    $nepali = richTextDocument([[
        'type' => 'paragraph',
        'attrs' => ['textAlign' => null],
        'content' => [['type' => 'text', 'text' => 'हामी सफ्टवेयर बनाउँछौं', 'marks' => [['type' => 'italic']]]],
    ]]);

    $this->actingAs($editor)
        ->put(route('admin.pages.update', $page), textBlockPagePayload(['en' => $english, 'np' => $nepali]))
        ->assertSessionHasNoErrors();

    expect($page->refresh()->blocks[0]['data']['body'])->toBe(['en' => $english, 'np' => $nepali]);

    $this->actingAs($editor)
        ->put(route('admin.pages.update', $page), textBlockPagePayload(['en' => $english, 'np' => '']))
        ->assertSessionHasNoErrors();

    expect($page->refresh()->blocks[0]['data']['body'])->toBe(['en' => $english, 'np' => null]);

    $this->get(route('pages.show', 'about'))
        ->assertOk()
        ->assertInertia(fn (Assert $inertia) => $inertia
            ->where('blocks.0.data.body.en', $english)
            ->where('blocks.0.data.body.np', null));
});

test('the Text block body is required even when the editor document is visually empty', function (string $body) {
    $editor = User::factory()->editor()->create();
    $page = Page::factory()->create(['slug' => 'about']);

    $this->actingAs($editor)
        ->put(route('admin.pages.update', $page), textBlockPagePayload(['en' => $body, 'np' => '']))
        ->assertSessionHasErrors(['blocks.0.data.body.en' => 'The body field is required.']);
})->with([
    'blank' => '',
    'empty paragraphs' => fn () => richTextDocument([
        ['type' => 'paragraph', 'attrs' => ['textAlign' => null]],
        ['type' => 'paragraph', 'content' => [['type' => 'hardBreak']]],
    ]),
]);

test('legacy plain text bodies open, save and render unchanged', function (string $collection, string $factory) {
    $editor = User::factory()->editor()->create();
    $legacy = "First paragraph\nwith a single line break.\n\n- First point\n- Second point\n\nClosing <b>paragraph</b>.";
    $record = $factory::factory()->create(['body' => ['en' => $legacy, 'np' => null]]);

    $this->actingAs($editor)
        ->get(route('admin.collections.edit', [$collection, $record->id]))
        ->assertInertia(fn (Assert $inertia) => $inertia
            ->where('values.body.en', $legacy)
            ->where('fields', fn ($fields) => collect($fields)->firstWhere('name', 'body')['type'] === 'rich_text'));

    $this->actingAs($editor)
        ->put(route('admin.collections.update', [$collection, $record->id]), collectionPayload($collection, $record, ['en' => $legacy, 'np' => '']))
        ->assertSessionHasNoErrors();

    expect($record->refresh()->body['en'])->toBe($legacy);

    $this->get(route("{$collection}.show", $record->slug))
        ->assertOk()
        ->assertInertia(fn (Assert $inertia) => $inertia->where(Str::singular($collection).'.body.en', $legacy));
})->with([
    'news' => ['posts', Post::class],
    'projects' => ['projects', Project::class],
]);

test('rich text bodies reject unsafe links and unsupported formatting in either language', function (string $collection, string $factory, string $label) {
    $editor = User::factory()->editor()->create();
    $record = $factory::factory()->create();
    $unsafeLink = richTextDocument([[
        'type' => 'paragraph',
        'content' => [['type' => 'text', 'text' => 'Click', 'marks' => [['type' => 'link', 'attrs' => ['href' => 'javascript:alert(1)']]]]],
    ]]);
    $heading = richTextDocument([['type' => 'heading', 'attrs' => ['level' => 1], 'content' => [['type' => 'text', 'text' => 'शीर्षक']]]]);

    $this->actingAs($editor)
        ->put(route('admin.collections.update', [$collection, $record->id]), collectionPayload($collection, $record, ['en' => $unsafeLink, 'np' => $heading]))
        ->assertSessionHasErrors([
            'body.en' => "The {$label} contains an unsafe link. Links must be a relative path or an http, https, mailto or tel link.",
            'body.np' => "The {$label} (Nepali) contains unsupported formatting.",
        ]);

    expect($record->refresh()->body['en'] ?? null)->not->toBe($unsafeLink);
})->with([
    'news' => ['posts', Post::class, 'body'],
    'projects' => ['projects', Project::class, 'case study'],
]);
