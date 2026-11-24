<?php

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('editors can add a reusable category and publish a post with it', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->postJson(route('admin.post-categories.store'), ['name' => '  Community   Events  '])
        ->assertCreated()
        ->assertExactJson(['value' => 'community-events', 'label' => 'Community Events']);

    $this->assertDatabaseHas('post_categories', ['slug' => 'community-events', 'name' => 'Community Events']);
    $this->get(route('admin.collections.create', 'posts'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('fields.2.options', [
                ['value' => 'announcement', 'label' => 'Announcement'],
                ['value' => 'training', 'label' => 'Training'],
                ['value' => 'project', 'label' => 'Project'],
                ['value' => 'admission', 'label' => 'Admission'],
                ['value' => 'community-events', 'label' => 'Community Events'],
            ]));

    $this->post(route('admin.collections.store', 'posts'), [
        'title' => ['en' => 'Community open day'],
        'category' => 'community-events',
        'status' => 'published',
        'published_at' => now()->subDay()->toDateTimeString(),
    ])->assertSessionHasNoErrors()->assertRedirect();

    $post = Post::query()->sole();
    expect($post->category)->toBe('community-events');

    $this->get(route('admin.collections.edit', ['posts', $post->id]))
        ->assertInertia(fn (Assert $page) => $page->where('values.category', 'community-events'));
    $this->get(route('posts.show', $post->slug))
        ->assertInertia(fn (Assert $page) => $page->where('post.category', 'Community Events'));
});

test('the news feed can be configured to show a custom category', function () {
    $editor = User::factory()->editor()->create();
    $category = PostCategory::factory()->create();
    $matchingPost = Post::factory()->create(['category' => $category->slug]);
    Post::factory()->create(['category' => 'training']);
    Post::factory()->draft()->create(['category' => $category->slug]);

    $this->actingAs($editor)->post(route('admin.pages.store'), [
        'title' => ['en' => 'Category news'],
        'slug' => 'category-news',
        'status' => 'published',
        'blocks' => [[
            'id' => 'category-feed',
            'type' => 'news_feed',
            'enabled' => true,
            'settings' => ['background' => 'white', 'spacing' => 'md'],
            'data' => [
                'title' => ['en' => 'Category news'],
                'category' => $category->slug,
                'limit' => 3,
            ],
        ]],
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->get(route('pages.show', 'category-news'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('blocks.0.resolved.posts', 1)
            ->where('blocks.0.resolved.posts.0.id', $matchingPost->id)
            ->where('blocks.0.resolved.posts.0.category', $category->name));
});

test('only authorized users can add post categories', function () {
    $url = route('admin.post-categories.store');
    $name = ['name' => 'Community Events'];

    $this->postJson($url, $name)->assertUnauthorized();
    $this->actingAs(User::factory()->create())->postJson($url, $name)->assertForbidden();

    $this->assertDatabaseMissing('post_categories', ['slug' => 'community-events']);
});

test('invalid and duplicate names return 422 without creating a category', function (mixed $name, string $message) {
    $this->actingAs(User::factory()->editor()->create())
        ->postJson(route('admin.post-categories.store'), ['name' => $name])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name' => $message]);

    $this->assertDatabaseCount('post_categories', 4);
})->with([
    'blank' => [' ', 'The name field is required.'],
    'too long' => [str_repeat('a', 81), 'The name field must not be greater than 80 characters.'],
    'duplicate' => [' TRAINING ', 'A category with a similar name already exists.'],
    'reserved filter' => ['All', 'Choose a category name other than “All” that can form a URL-friendly label.'],
]);

test('posts reject category values that have not been added', function () {
    $this->actingAs(User::factory()->editor()->create())
        ->post(route('admin.collections.store', 'posts'), [
            'title' => ['en' => 'Untitled notice'],
            'category' => 'unknown-category',
            'status' => 'draft',
        ])
        ->assertSessionHasErrors('category');

    $this->assertDatabaseEmpty('posts');
});
