<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class FeatureGridBlock extends Block
{
    public function type(): string
    {
        return 'feature_grid';
    }

    public function label(): string
    {
        return 'Feature grid';
    }

    public function description(): string
    {
        return 'Icon + title + text grid, e.g. "Why work with us".';
    }

    public function icon(): string
    {
        return 'grid-3x3';
    }

    public function fields(): array
    {
        return [
            ...$this->headingFields(),
            Field::select('columns', ['2' => '2 columns', '3' => '3 columns', '4' => '4 columns'])
                ->default('3')
                ->required(),
            Field::repeater('items', [
                Field::icon()->half(),
                Field::select('color', FeatureCardsBlock::accentOptions())->default('primary')->required()->half(),
                Field::text('title')->translatable()->required(),
                Field::textarea('text', 2)->translatable(),
            ])->max(12),
        ];
    }
}
