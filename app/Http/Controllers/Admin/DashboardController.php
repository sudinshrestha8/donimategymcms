<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Page;
use App\Models\Post;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'counts' => [
                'pages' => Page::query()->count(),
                'posts' => Post::query()->count(),
                'media' => Media::query()->count(),
            ],
            'recentPages' => Page::query()
                ->latest('updated_at')
                ->limit(5)
                ->get()
                ->map(fn (Page $page): array => [
                    'id' => $page->id,
                    'title' => $page->translate('title', 'en'),
                    'status' => $page->status->value,
                    'updated_at' => $page->updated_at?->diffForHumans(),
                ]),
        ]);
    }
}
