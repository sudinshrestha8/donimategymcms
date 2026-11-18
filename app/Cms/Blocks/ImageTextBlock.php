<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class ImageTextBlock extends Block
{
    public function type(): string
    {
        return 'image_text';
    }

    public function label(): string
    {
        return 'Image + text';
    }

    public function description(): string
    {
        return 'Story section with text on one side and an image or key-facts card on the other.';
    }

    public function icon(): string
    {
        return 'columns-2';
    }

    public function fields(): array
    {
        return [
            Field::text('eyebrow')->translatable(),
            Field::text('title')->translatable()->required(),
            Field::textarea('text', 6)->translatable()->help('Separate paragraphs with a blank line.'),
            Field::textarea('bullets', 4)->translatable()->help('One bullet point per line.'),
            ...$this->ctaFields('cta', 'Button'),
            Field::image('image'),
            Field::select('media_side', ['right' => 'Right', 'left' => 'Left'])->default('right')->required(),
            Field::text('card_title')->label('Facts card title')->translatable(),
            Field::text('card_subtitle')->label('Facts card subtitle')->translatable(),
            Field::repeater('facts', [
                Field::icon()->half(),
                Field::text('label')->translatable()->required()->half(),
                Field::text('value')->translatable()->required(),
            ])->label('Key facts')->max(6),
        ];
    }
}
