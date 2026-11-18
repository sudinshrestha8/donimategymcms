<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class FeatureCardsBlock extends Block
{
    public function type(): string
    {
        return 'feature_cards';
    }

    public function label(): string
    {
        return 'Feature cards';
    }

    public function description(): string
    {
        return 'Coloured icon cards with bullet points, e.g. the company sectors.';
    }

    public function icon(): string
    {
        return 'layout-grid';
    }

    public function fields(): array
    {
        return [
            ...$this->headingFields(),
            Field::select('columns', ['2' => '2 columns', '3' => '3 columns', '4' => '4 columns'])
                ->default('4')
                ->required(),
            Field::repeater('cards', [
                Field::icon()->half(),
                Field::select('color', self::accentOptions())->default('primary')->required()->half(),
                Field::text('title')->translatable()->required(),
                Field::textarea('text', 2)->translatable(),
                Field::textarea('bullets', 4)->translatable()->help('One bullet point per line.'),
                Field::text('link_label')->translatable()->half(),
                Field::url('link_url')->half(),
            ])->max(8),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function accentOptions(): array
    {
        return [
            'primary' => 'Primary blue',
            'accent' => 'Accent orange',
            'secondary' => 'Purple',
            'success' => 'Green',
            'teal' => 'Teal',
        ];
    }
}
