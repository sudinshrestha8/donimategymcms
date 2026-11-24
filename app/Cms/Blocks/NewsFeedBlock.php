<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;
use App\Models\Post;
use App\Models\PostCategory;
use App\Rules\RichTextContent;

class NewsFeedBlock extends Block
{
    public function type(): string
    {
        return 'news_feed';
    }

    public function label(): string
    {
        return 'News feed';
    }

    public function description(): string
    {
        return 'Latest published posts from the News collection.';
    }

    public function icon(): string
    {
        return 'newspaper';
    }

    public function fields(): array
    {
        return [
            ...$this->headingFields(),
            Field::select('category', fn (): array => ['all' => 'All categories'] + PostCategory::options())
                ->default('all')
                ->required()
                ->half(),
            Field::number('limit')->default(3)->required()->half(),
            Field::text('read_more_label')->translatable(),
            ...$this->ctaFields('cta', 'Bottom button'),
        ];
    }

    public function resolve(array $data): array
    {
        $limit = max(1, min(12, (int) ($data['limit'] ?? 3)));
        $category = $data['category'] ?? 'all';

        $posts = Post::query()
            ->with('postCategory')
            ->live()
            ->when($category !== 'all', fn ($query) => $query->where('category', $category))
            ->limit($limit)
            ->get();

        return [
            'posts' => $posts->map(fn (Post $post): array => [
                'id' => $post->id,
                'title' => $post->title,
                'excerpt' => RichTextContent::summaries($post->excerpt),
                'category' => $post->categoryLabel(),
                'cover_image' => $post->cover_image,
                'published_at' => $post->published_at?->toIso8601String(),
                'url' => route('posts.show', $post->slug, false),
            ])->all(),
        ];
    }
}
