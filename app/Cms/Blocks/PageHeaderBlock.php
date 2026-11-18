<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class PageHeaderBlock extends Block
{
    public function type(): string
    {
        return 'page_header';
    }

    public function label(): string
    {
        return 'Page header';
    }

    public function description(): string
    {
        return 'Compact title banner for inner pages.';
    }

    public function icon(): string
    {
        return 'panel-top';
    }

    public function fields(): array
    {
        return [
            Field::text('eyebrow')->translatable(),
            Field::text('title')->translatable()->required(),
            Field::textarea('subtitle', 2)->translatable(),
            Field::image('image')->label('Background image'),
        ];
    }
}
