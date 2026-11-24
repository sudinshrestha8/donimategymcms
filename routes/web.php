<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PostCategoryController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\PostController;
use App\Http\Controllers\Site\ProjectController;
use App\Http\Middleware\ShareSiteData;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::redirect('admin', '/dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('pages', [AdminPageController::class, 'index'])->name('pages.index');
        Route::get('pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');

        Route::get('collections/{collection}', [ResourceController::class, 'index'])->name('collections.index');
        Route::get('collections/{collection}/{record}/edit', [ResourceController::class, 'edit'])
            ->whereNumber('record')
            ->name('collections.edit');

        Route::get('media', [MediaController::class, 'index'])->name('media.index');
        Route::get('media/library', [MediaController::class, 'library'])->name('media.library');

        Route::middleware('can:manage-content')->group(function () {
            Route::get('pages/create', [AdminPageController::class, 'create'])->name('pages.create');
            Route::post('pages', [AdminPageController::class, 'store'])->name('pages.store');
            Route::put('pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');
            Route::post('pages/{page}/duplicate', [AdminPageController::class, 'duplicate'])->name('pages.duplicate');
            Route::delete('pages/{page}', [AdminPageController::class, 'destroy'])->name('pages.destroy');

            Route::get('collections/{collection}/create', [ResourceController::class, 'create'])->name('collections.create');
            Route::post('collections/{collection}', [ResourceController::class, 'store'])->name('collections.store');
            Route::put('collections/{collection}/{record}', [ResourceController::class, 'update'])
                ->whereNumber('record')
                ->name('collections.update');
            Route::delete('collections/{collection}/{record}', [ResourceController::class, 'destroy'])
                ->whereNumber('record')
                ->name('collections.destroy');
            Route::post('post-categories', [PostCategoryController::class, 'store'])->name('post-categories.store');

            Route::post('media', [MediaController::class, 'store'])->name('media.store');
            Route::patch('media/{media}', [MediaController::class, 'update'])->name('media.update');
            Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
        });

        Route::middleware('can:manage-settings')->group(function () {
            Route::get('settings/{group}', [SettingsController::class, 'edit'])->name('settings.edit');
            Route::put('settings/{group}', [SettingsController::class, 'update'])->name('settings.update');
        });
    });
});

require __DIR__.'/settings.php';

Route::middleware(ShareSiteData::class)->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('news/{post:slug}', [PostController::class, 'show'])->name('posts.show');

    Route::get('{slug}', [PageController::class, 'show'])
        ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
        ->name('pages.show');
});
