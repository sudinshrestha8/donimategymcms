<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;
use App\Models\Project;

class ProjectShowcaseBlock extends Block
{
    public function type(): string
    {
        return 'project_showcase';
    }

    public function label(): string
    {
        return 'Project showcase';
    }

    public function description(): string
    {
        return 'Cards for featured or latest projects from the Projects collection.';
    }

    public function icon(): string
    {
        return 'briefcase';
    }

    public function fields(): array
    {
        return [
            ...$this->headingFields(),
            Field::select('source', ['featured' => 'Featured projects', 'latest' => 'Latest projects'])
                ->default('featured')
                ->required()
                ->half(),
            Field::number('limit')->default(3)->required()->half(),
            Field::text('card_link_label')->label('Card link label')->translatable(),
            ...$this->ctaFields('cta', 'Bottom button'),
        ];
    }

    public function resolve(array $data): array
    {
        $limit = max(1, min(12, (int) ($data['limit'] ?? 3)));

        $projects = Project::query()
            ->published()
            ->with('client:id,name')
            ->when(($data['source'] ?? 'featured') === 'featured', fn ($query) => $query->where('is_featured', true))
            ->orderBy('sort_order')
            ->latest('year')
            ->limit($limit)
            ->get();

        return [
            'projects' => $projects->map(fn (Project $project): array => [
                'id' => $project->id,
                'title' => $project->title,
                'summary' => $project->summary,
                'category' => $project->categoryLabel(),
                'year' => $project->year,
                'client' => $project->client?->name,
                'cover_image' => $project->cover_image,
                'url' => route('projects.show', $project->slug, false),
            ])->all(),
        ];
    }
}
