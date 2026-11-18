<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class StatsBlock extends Block
{
    public function type(): string
    {
        return 'stats';
    }

    public function label(): string
    {
        return 'Stats counter';
    }

    public function description(): string
    {
        return 'Animated numbers such as projects delivered or training programs.';
    }

    public function icon(): string
    {
        return 'chart-no-axes-column';
    }

    public function fields(): array
    {
        return [
            Field::text('title')->translatable(),
            Field::repeater('items', [
                Field::number('value')->required()->half(),
                Field::text('suffix')->max(10)->placeholder('+')->half(),
                Field::text('label')->translatable()->required(),
                Field::text('description')->translatable(),
            ])->max(6),
        ];
    }
}
