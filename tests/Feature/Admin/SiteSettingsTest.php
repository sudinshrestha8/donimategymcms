<?php

use App\Cms\Fields\Schema;
use App\Cms\Settings\ThemeSettings;
use App\Enums\UserRole;
use App\Models\Page;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Inertia\Testing\AssertableInertia as Assert;

test('only admins can manage settings while editors can manage content', function (UserRole $role, bool $content, bool $settings) {
    $user = User::factory()->role($role)->create();

    expect(Gate::forUser($user)->allows('manage-content'))->toBe($content)
        ->and(Gate::forUser($user)->allows('manage-settings'))->toBe($settings);
})->with([
    'super admin' => [UserRole::SuperAdmin, true, true],
    'admin' => [UserRole::Admin, true, true],
    'editor' => [UserRole::Editor, true, false],
    'viewer' => [UserRole::Viewer, false, false],
]);

test('editors cannot open settings', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)->get(route('admin.settings.edit', 'theme'))->assertForbidden();
});

test('unknown settings groups are not found', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('admin.settings.edit', 'secrets'))->assertNotFound();
});

test('saving the theme updates the public site immediately', function () {
    $admin = User::factory()->admin()->create();
    Page::factory()->home()->create();
    $theme = Schema::defaults((new ThemeSettings)->fields());

    $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->where('theme.primary', '#1F4E9E'));

    $this->actingAs($admin)
        ->put(route('admin.settings.update', 'theme'), [...$theme, 'primary' => '#0A7A55'])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.settings.edit', 'theme'));

    $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->where('theme.primary', '#0A7A55'));
});

test('theme colours must be hex values', function () {
    $admin = User::factory()->admin()->create();
    $theme = Schema::defaults((new ThemeSettings)->fields());

    $this->actingAs($admin)
        ->put(route('admin.settings.update', 'theme'), [...$theme, 'primary' => 'red; background:url(x)'])
        ->assertSessionHasErrors('primary');
});

test('saving header navigation keeps the submitted menu and dropdown order on the public site', function () {
    $admin = User::factory()->admin()->create();
    Page::factory()->home()->create();
    $items = [
        [
            'label' => ['en' => 'Services'],
            'children' => [
                ['label' => ['en' => 'Training'], 'url' => '/training'],
                ['label' => ['en' => 'Software'], 'url' => '/software'],
            ],
        ],
        ['label' => ['en' => 'Home'], 'url' => '/'],
        ['label' => ['en' => 'About'], 'url' => '/about'],
    ];

    $this->actingAs($admin)
        ->put(route('admin.settings.update', 'navigation'), ['items' => $items])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.settings.edit', 'navigation'));

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('navigation.items', $items));
});
