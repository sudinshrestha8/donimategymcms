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

test('HTML and CSS source survive saving and reopening a Page Text block', function () {
    $editor = User::factory()->editor()->create();
    $page = Page::factory()->create(['slug' => 'about']);
    $source = richTextHtmlDocument('<style>.intro { padding: 1rem; }</style><section class="intro"><h2>About the team</h2></section>');

    $this->actingAs($editor)
        ->put(route('admin.pages.update', $page), textBlockPagePayload(['en' => $source, 'np' => 'हाम्रो बारेमा']))
        ->assertSessionHasNoErrors();

    expect($page->refresh()->blocks[0]['data']['body']['en'])->toBe($source);

    $this->get(route('pages.show', 'about'))->assertInertia(fn (Assert $inertia) => $inertia
        ->where('blocks.0.resolved.body.en.html', fn (string $html): bool => str_contains($html, '[data-cms-class~="intro"] {padding: 1rem;}')
            && str_contains($html, '<section data-cms-class="intro"><h2>About the team</h2></section>'))
        ->where('blocks.0.resolved.body.np', 'हाम्रो बारेमा'));
});

test('HTML and CSS source are rendered in post bodies and case studies', function (string $collection, string $factory) {
    $editor = User::factory()->editor()->create();
    $record = $factory::factory()->create();
    $html = '<style>.details { display: flex; gap: 1rem; }</style><div class="details"><strong>Details</strong></div>';
    $source = richTextHtmlDocument($html);

    $this->actingAs($editor)
        ->put(route('admin.collections.update', [$collection, $record->id]), collectionPayload($collection, $record, ['en' => $source]))
        ->assertSessionHasNoErrors();

    $this->get(route('admin.collections.edit', [$collection, $record->id]))
        ->assertInertia(fn (Assert $inertia) => $inertia->where('values.body.en', $source));
    $this->get(route("{$collection}.show", $record->slug))
        ->assertInertia(fn (Assert $inertia) => $inertia
            ->where(Str::singular($collection).'.body.en.html', fn (string $html): bool => str_contains($html, '[data-cms-class~="details"] {display: flex; gap: 1rem;}')
                && str_contains($html, '<div data-cms-class="details"><strong>Details</strong></div>')));
})->with([
    'news' => ['posts', Post::class],
    'projects' => ['projects', Project::class],
]);

test('post excerpts render HTML on the post and stay plain in feeds and metadata', function () {
    $editor = User::factory()->editor()->create();
    $post = Post::factory()->create();
    $page = Page::factory()->withBlocks([['type' => 'news_feed']])->create();
    $html = '<style>p { color: teal; }</style><p><strong>Open day</strong> on Saturday</p><p>Bring a friend.</p>';
    $source = richTextHtmlDocument($html);

    $this->actingAs($editor)->put(route('admin.collections.update', ['posts', $post->id]), [
        ...collectionPayload('posts', $post, $post->body),
        'excerpt' => ['en' => $source],
    ])->assertSessionHasNoErrors();

    expect($post->refresh()->excerpt['en'])->toBe($source);
    $this->get(route('posts.show', $post->slug))->assertInertia(fn (Assert $inertia) => $inertia
        ->where('post.excerpt.en.html', fn (string $html): bool => str_contains($html, ' p {color: teal;}')
            && str_contains($html, '<p><strong>Open day</strong> on Saturday</p>'))
        ->where('post.excerpt_summary.en', 'Open day on Saturday Bring a friend.'));
    $this->get(route('pages.show', $page->slug))->assertInertia(fn (Assert $inertia) => $inertia
        ->where('blocks.0.resolved.posts.0.excerpt.en', 'Open day on Saturday Bring a friend.'));
});

test('post excerpt validation rejects unsafe HTML without replacing its previous value', function () {
    $editor = User::factory()->editor()->create();
    $post = Post::factory()->create(['excerpt' => ['en' => 'Original summary']]);
    $source = richTextHtmlDocument('<p onclick="alert(1)">Unsafe</p>');

    $this->actingAs($editor)->put(route('admin.collections.update', ['posts', $post->id]), [
        ...collectionPayload('posts', $post, $post->body),
        'excerpt' => ['en' => $source],
    ])->assertSessionHasErrors(['excerpt.en' => 'The excerpt contains an unsupported HTML attribute, link or inline style.']);

    expect($post->refresh()->excerpt['en'])->toBe('Original summary');
});
