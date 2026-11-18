<?php

namespace App\Cms\Resources;

use App\Cms\Fields\Field;
use App\Enums\PublishStatus;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @extends resource<Project>
 */
class ProjectResource extends Resource
{
    public function key(): string
    {
        return 'projects';
    }

    public function label(): string
    {
        return 'Projects';
    }

    public function singularLabel(): string
    {
        return 'Project';
    }

    public function icon(): string
    {
        return 'briefcase';
    }

    public function model(): string
    {
        return Project::class;
    }

    public function fields(): array
    {
        return [
            Field::text('title')->translatable()->required(),
            Field::slug(),
            Field::select('client_id', fn (): array => Client::query()->orderBy('name')->pluck('name', 'id')->all())
                ->label('Client')
                ->half(),
            Field::select('category', Project::CATEGORIES)->required()->half(),
            Field::number('year')->half(),
            Field::text('period')->help('Project dates as they should be displayed, e.g. 2079.04.20 – 2079.12.20 BS.')->half(),
            Field::textarea('summary', 3)->translatable(),
            Field::richText('body')->label('Case study')->translatable(),
            Field::image('cover_image'),
            Field::number('amount')->label('Contract amount (NPR)')->half(),
            Field::toggle('show_amount')->label('Show amount publicly')->half(),
            Field::toggle('is_featured')->label('Featured on home page')->half(),
            Field::select('status', $this->statusOptions())->default(PublishStatus::Published->value)->required()->half(),
            Field::number('sort_order')->default(0)->required()->half(),
        ];
    }

    public function columns(): array
    {
        return [
            ['name' => 'cover_image', 'label' => '', 'type' => 'image'],
            ['name' => 'title', 'label' => 'Title', 'type' => 'text'],
            ['name' => 'client.name', 'label' => 'Client', 'type' => 'text'],
            ['name' => 'year', 'label' => 'Year', 'type' => 'text'],
            ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'badge'],
        ];
    }

    public function query(): Builder
    {
        return Project::query()->with('client:id,name')->orderBy('sort_order')->latest('year');
    }

    public function publicUrl(Model $record): ?string
    {
        return route('projects.show', $record->slug, false);
    }

    /**
     * @return array<string, string>
     */
    private function statusOptions(): array
    {
        return collect(PublishStatus::cases())->mapWithKeys(fn (PublishStatus $status): array => [$status->value => $status->label()])->all();
    }
}
