<?php

namespace App\Http\Controllers\Site;

use App\Cms\BlockRegistry;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function __construct(private BlockRegistry $blocks) {}

    public function home(): Response
    {
        return $this->render(Page::HOME_SLUG);
    }

    public function show(string $slug): Response
    {
        abort_if($slug === Page::HOME_SLUG, 404);

        return $this->render($slug);
    }

    private function render(string $slug): Response
    {
        $page = Page::query()->published()->where('slug', $slug)->firstOrFail();

        return Inertia::render('site/Page', [
            'page' => [
                'id' => $page->id,
                'title' => $page->title,
                'slug' => $page->slug,
                'seo' => $page->seo ?? [],
                'is_home' => $page->isHome(),
            ],
            'blocks' => $this->blocks->render($page->blocks),
        ]);
    }
}
