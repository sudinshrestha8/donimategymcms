<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;
use App\Rules\VideoUrl;

class VideoBlock extends Block
{
    public function type(): string
    {
        return 'video';
    }

    public function label(): string
    {
        return 'Video';
    }

    public function description(): string
    {
        return 'YouTube or Vimeo videos that visitors can play on the website.';
    }

    public function icon(): string
    {
        return 'video';
    }

    public function fields(): array
    {
        return [
            ...$this->headingFields(),
            Field::repeater('videos', [
                Field::text('title')->translatable()->required(),
                Field::url('video_url', new VideoUrl)->label('Video link')->required()
                    ->placeholder('https://www.youtube.com/watch?v=…')
                    ->help('Paste an HTTPS YouTube or public Vimeo video link with embedding enabled.'),
                Field::textarea('description', 2)->translatable()->max(1000),
            ])->max(12),
        ];
    }

    public function resolve(array $data): array
    {
        $videos = [];

        foreach ($data['videos'] ?? [] as $video) {
            $embedUrl = VideoUrl::embedUrl($video['video_url'] ?? null);

            if ($embedUrl !== null) {
                $videos[] = [
                    'title' => $video['title'] ?? null,
                    'description' => $video['description'] ?? null,
                    'embed_url' => $embedUrl,
                ];
            }
        }

        return ['videos' => $videos];
    }
}
