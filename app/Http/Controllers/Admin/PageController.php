<?php

namespace App\Http\Controllers\Admin;

use App\Cms\BlockRegistry;
use App\Cms\Blocks\Block;
use App\Cms\Fields\Schema;
use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SavePageRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function __construct(private BlockRegistry $blocks) {}

    public function index(): Response
    {
        return Inertia::render('admin/pages/Index', [
            'pages' => Page::query()
                ->orderByRaw('slug = ? desc', [Page::HOME_SLUG])
                ->orderBy('slug')
                ->get()
                ->map(fn (Page $page): array => [
                    'id' => $page->id,
                    'title' => $page->translate('title', 'en'),
                    'slug' => $page->slug,
                    'status' => $page->status->value,
                    'is_home' => $page->isHome(),
                    'blocks_count' => count($page->blocks),
                    'url' => $page->publicUrl(),
                    'updated_at' => $page->updated_at?->diffForHumans(),
                ]),
        ]);
    }

    public function create(): Response
    {
        return $this->editor(null);
    }

    public function store(SavePageRequest $request): RedirectResponse
    {
        $page = Page::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Page created.')]);

        return to_route('admin.pages.edit', $page);
    }

    public function edit(Page $page): Response
    {
        return $this->editor($page);
    }

    public function update(SavePageRequest $request, Page $page): RedirectResponse
    {
        $page->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Page saved.')]);

        return to_route('admin.pages.edit', $page);
    }

    public function duplicate(Page $page): RedirectResponse
    {
        Gate::authorize('manage-content');

        $copy = $page->replicate();
        $copy->slug = $this->availableSlug("{$page->slug}-copy");
        $copy->title = [...$page->title, 'en' => $page->translate('title', 'en').' (copy)'];
        $copy->status = PublishStatus::Draft;
        $copy->blocks = array_map(fn (array $block): array => [...$block, 'id' => (string) Str::uuid()], $page->blocks);
        $copy->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Page duplicated as a draft.')]);

        return to_route('admin.pages.edit', $copy);
    }

    public function destroy(Page $page): RedirectResponse
    {
        Gate::authorize('manage-content');

        abort_if($page->isHome(), 422, 'The home page cannot be deleted.');

        $page->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Page deleted.')]);

        return to_route('admin.pages.index');
    }

    private function editor(?Page $page): Response
    {
        return Inertia::render('admin/pages/Edit', [
            'page' => $page === null ? null : [
                'id' => $page->id,
                'title' => [...['en' => '', 'np' => ''], ...$page->title],
                'slug' => $page->slug,
                'status' => $page->status->value,
                'seo' => $page->seo ?? [],
                'blocks' => $page->blocks,
                'is_home' => $page->isHome(),
                'url' => $page->publicUrl(),
            ],
            'blockTypes' => $this->blocks->definitions(),
            'settingsFields' => Schema::toArray(Block::settingsFields()),
            'statuses' => collect(PublishStatus::cases())->map(fn (PublishStatus $status): array => [
                'value' => $status->value,
                'label' => $status->label(),
            ]),
        ]);
    }

    private function availableSlug(string $base): string
    {
        $slug = $base;
        $suffix = 2;

        while (Page::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
