<?php

use App\Models\Post;
use App\Models\User;

test('editors can create a news post and the slug is generated from the title', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->post(route('admin.collections.store', 'posts'), [
            'title' => ['en' => 'New Year Offer'],
            'slug' => '',
            'category' => 'offer',
            'status' => 'published',
            'published_at' => now()->subDay()->toDateTimeString(),
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $post = Post::query()->sole();

    expect($post->slug)->toBe('new-year-offer')
        ->and($post->category)->toBe('offer')
        ->and($post->is_featured)->toBeFalse();
});

test('post slugs must be unique', function () {
    $editor = User::factory()->editor()->create();
    Post::factory()->create(['slug' => 'new-year-offer']);

    $this->actingAs($editor)
        ->post(route('admin.collections.store', 'posts'), [
            'title' => ['en' => 'New Year Offer'],
            'slug' => 'new-year-offer',
            'category' => 'offer',
            'status' => 'published',
        ])
        ->assertSessionHasErrors('slug');
});

test('posts require a title and a known category', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->post(route('admin.collections.store', 'posts'), ['category' => 'gaming', 'status' => 'published'])
        ->assertSessionHasErrors(['title.en', 'category']);
});

test('viewers cannot delete collection records', function () {
    $viewer = User::factory()->create();
    $post = Post::factory()->create();

    $this->actingAs($viewer)
        ->delete(route('admin.collections.destroy', ['collection' => 'posts', 'record' => $post->id]))
        ->assertForbidden();

    $this->assertModelExists($post);
});

test('unknown collections are not found', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)->get(route('admin.collections.index', 'users'))->assertNotFound();
    $this->actingAs($editor)->get(route('admin.collections.index', 'projects'))->assertNotFound();
});
