<?php

namespace App\Cms\Resources;

use App\Cms\Fields\Field;
use App\Enums\PublishStatus;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @extends \App\Cms\Resources\Resource<Post>
 */
class PostResource extends Resource
{
    public function key(): string
    {
        return 'posts';
    }

    public function label(): string
    {
        return 'News & updates';
    }

    public function singularLabel(): string
    {
        return 'Post';
    }

    public function icon(): string
    {
        return 'newspaper';
    }

    public function model(): string
    {
        return Post::class;
    }

    public function fields(): array
    {
        return [
            Field::text('title')->translatable()->required(),
            Field::slug(),
            Field::select('category', PostCategory::options(...))
                ->placeholder('Select a category')->required()->half(),
            Field::datetime('published_at')->label('Publish date')->help('Posts appear on the site from this date.')->half(),
            Field::richText('excerpt', 3)->max(5000)->translatable(),
            Field::richText('body')->translatable(),
            Field::image('cover_image'),
            Field::toggle('is_featured')->half(),
            Field::select('status', collect(PublishStatus::cases())->mapWithKeys(fn (PublishStatus $status): array => [$status->value => $status->label()])->all())
                ->default(PublishStatus::Draft->value)
                ->required()
                ->half(),
        ];
    }

    public function columns(): array
    {
        return [
            ['name' => 'cover_image', 'label' => '', 'type' => 'image'],
            ['name' => 'title', 'label' => 'Title', 'type' => 'text'],
            ['name' => 'category', 'label' => 'Category', 'type' => 'text'],
            ['name' => 'published_at', 'label' => 'Published', 'type' => 'date'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'badge'],
        ];
    }

    public function query(): Builder
    {
        return Post::query()->with('postCategory')->latest('published_at');
    }

    public function row(Model $record): array
    {
        return [...parent::row($record), 'category' => $record->categoryLabel()];
    }

    public function publicUrl(Model $record): ?string
    {
        return route('posts.show', $record->slug, false);
    }
}
