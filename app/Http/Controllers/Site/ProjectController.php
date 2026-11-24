<?php

namespace App\Http\Controllers\Site;

use App\Cms\RichTextHtml;
use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function show(Project $project): Response
    {
        abort_unless($project->status === PublishStatus::Published, 404);

        $project->load('client:id,name,type,website');

        $related = Project::query()
            ->published()
            ->whereKeyNot($project->id)
            ->where('category', $project->category)
            ->latest('year')
            ->limit(3)
            ->get(['id', 'title', 'slug', 'category', 'year', 'cover_image']);

        return Inertia::render('site/projects/Show', [
            'project' => [
                'title' => $project->title,
                'summary' => $project->summary,
                'body' => RichTextHtml::forDisplay($project->body),
                'category' => $project->categoryLabel(),
                'year' => $project->year,
                'period' => $project->period,
                'cover_image' => $project->cover_image,
                'amount' => $project->show_amount ? $project->amount : null,
                'client' => $project->client?->only(['name', 'website']),
            ],
            'related' => $related->map(fn (Project $item): array => [
                'id' => $item->id,
                'title' => $item->title,
                'category' => $item->categoryLabel(),
                'year' => $item->year,
                'cover_image' => $item->cover_image,
                'url' => route('projects.show', $item->slug, false),
            ])->all(),
        ]);
    }
}
