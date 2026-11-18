<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Client;
use App\Models\Media;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'counts' => [
                'pages' => Page::query()->count(),
                'projects' => Project::query()->count(),
                'posts' => Post::query()->count(),
                'brands' => Brand::query()->count(),
                'clients' => Client::query()->count(),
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
