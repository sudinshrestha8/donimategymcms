<?php

use App\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('editors can upload images to the media library', function () {
    Storage::fake('public');
    $editor = User::factory()->editor()->create();

    $response = $this->actingAs($editor)->post(route('admin.media.store'), [
        'file' => UploadedFile::fake()->image('team.jpg', 800, 600),
    ], [
        'Accept' => 'application/json',
        'Content-Type' => 'multipart/form-data',
    ]);

    $response->assertCreated();
    $media = Media::query()->sole();

    $response->assertJsonPath('path', $media->path)
        ->assertJsonPath('width', 800);
    Storage::disk('public')->assertExists($media->path);
    expect($media->uploaded_by)->toBe($editor->id);
});

test('uploads from the media page redirect back to the library', function () {
    Storage::fake('public');
    $editor = User::factory()->editor()->create();
    $library = route('admin.media.index');

    $this->actingAs($editor)->from($library)->post(route('admin.media.store'), [
        'file' => UploadedFile::fake()->image('team.jpg'),
    ], [
        'Accept' => 'text/html, application/xhtml+xml',
        'Content-Type' => 'multipart/form-data',
        'X-Inertia' => 'true',
    ])->assertRedirect($library);

    Storage::disk('public')->assertExists(Media::query()->sole()->path);
});

test('the media picker receives a file error for images larger than 5 MB', function () {
    Storage::fake('public');
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)->post(route('admin.media.store'), [
        'file' => UploadedFile::fake()->image('large.jpg')->size(5121),
    ], [
        'Accept' => 'application/json',
        'Content-Type' => 'multipart/form-data',
    ])->assertUnprocessable()->assertJsonValidationErrors('file');

    expect(Media::query()->count())->toBe(0);
    expect(Storage::disk('public')->allFiles())->toBeEmpty();
});

test('svg uploads are rejected', function () {
    Storage::fake('public');
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->postJson(route('admin.media.store'), [
            'file' => UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('file');

    expect(Media::query()->count())->toBe(0);
});

test('deleting media removes the stored file', function () {
    Storage::fake('public');
    $editor = User::factory()->editor()->create();
    $path = UploadedFile::fake()->image('old.png')->store('media', 'public');
    $media = Media::factory()->create(['path' => $path]);

    $this->actingAs($editor)->delete(route('admin.media.destroy', $media))->assertRedirect();

    Storage::disk('public')->assertMissing($path);
    $this->assertModelMissing($media);
});
