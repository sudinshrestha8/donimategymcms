<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class RichTextBlock extends Block
{
    public function type(): string
    {
        return 'rich_text';
    }

    public function label(): string
    {
        return 'Text';
    }

    public function description(): string
    {
        return 'Heading with paragraphs of text.';
    }

    public function icon(): string
    {
        return 'type';
    }

    public function fields(): array
    {
        return [
            Field::text('eyebrow')->translatable(),
            Field::text('title')->translatable(),
            Field::richText('body')->translatable()->required()->help('Separate paragraphs with a blank line. Lines starting with "- " become bullet points.'),
            Field::select('width', ['narrow' => 'Narrow', 'wide' => 'Wide'])->default('narrow')->required(),
            Field::select('align', ['left' => 'Left', 'center' => 'Center'])->default('left')->required(),
        ];
    }
}
