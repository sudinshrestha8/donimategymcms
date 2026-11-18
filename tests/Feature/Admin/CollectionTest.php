<?php

use App\Models\Client;
use App\Models\Project;
use App\Models\User;

test('editors can create a project and the slug is generated from the title', function () {
    $editor = User::factory()->editor()->create();
    $client = Client::factory()->create();

    $this->actingAs($editor)
        ->post(route('admin.collections.store', 'projects'), [
            'title' => ['en' => 'LG Portal'],
            'slug' => '',
            'client_id' => $client->id,
            'category' => 'web-portal',
            'year' => 2023,
            'status' => 'published',
            'sort_order' => 0,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $project = Project::query()->sole();

    expect($project->slug)->toBe('lg-portal')
        ->and($project->client_id)->toBe($client->id)
        ->and($project->show_amount)->toBeFalse();
});

test('project slugs must be unique', function () {
    $editor = User::factory()->editor()->create();
    Project::factory()->create(['slug' => 'lg-portal']);

    $this->actingAs($editor)
        ->post(route('admin.collections.store', 'projects'), [
            'title' => ['en' => 'LG Portal'],
            'slug' => 'lg-portal',
            'category' => 'web-portal',
            'status' => 'published',
        ])
        ->assertSessionHasErrors('slug');
});

test('projects require a title and a known category', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->post(route('admin.collections.store', 'projects'), ['category' => 'gaming', 'status' => 'published'])
        ->assertSessionHasErrors(['title.en', 'category']);
});

test('viewers cannot delete collection records', function () {
    $viewer = User::factory()->create();
    $project = Project::factory()->create();

    $this->actingAs($viewer)
        ->delete(route('admin.collections.destroy', ['collection' => 'projects', 'record' => $project->id]))
        ->assertForbidden();

    $this->assertModelExists($project);
});

test('unknown collections are not found', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)->get(route('admin.collections.index', 'users'))->assertNotFound();
});
