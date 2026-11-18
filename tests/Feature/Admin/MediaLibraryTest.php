<?php

use App\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('editors can upload images to the media library', function () {
    Storage::fake('public');
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->postJson(route('admin.media.store'), ['file' => UploadedFile::fake()->image('team.jpg', 800, 600)])
        ->assertCreated()
        ->assertJsonPath('width', 800);

    $media = Media::query()->sole();

    Storage::disk('public')->assertExists($media->path);
    expect($media->uploaded_by)->toBe($editor->id);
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
