<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class GalleryBlock extends Block
{
    public function type(): string
    {
        return 'gallery';
    }

    public function label(): string
    {
        return 'Gallery';
    }

    public function description(): string
    {
        return 'A photo grid. Add photos and upload each image directly here.';
    }

    public function icon(): string
    {
        return 'grid-3x3';
    }

    public function fields(): array
    {
        return [
            ...$this->headingFields(),
            Field::repeater('photos', [
                Field::image('image')->required(),
                Field::text('alt_text')->label('Alternative text')->translatable()->required()
                    ->help('Describe the image for visitors who use a screen reader.'),
                Field::text('caption')->translatable(),
            ])->max(24),
        ];
    }
}
