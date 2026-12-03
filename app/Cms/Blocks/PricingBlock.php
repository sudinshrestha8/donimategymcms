<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class PricingBlock extends Block
{
    public function type(): string
    {
        return 'pricing';
    }

    public function label(): string
    {
        return 'Membership pricing';
    }

    public function description(): string
    {
        return 'Package cards with a price for each duration, plus the admission fee.';
    }

    public function icon(): string
    {
        return 'ticket';
    }

    public function fields(): array
    {
        return [
            ...$this->headingFields(),
            Field::text('currency')->default('NPR')->max(10)->required()->half(),
            Field::select('columns', ['2' => '2 columns', '3' => '3 columns', '4' => '4 columns'])
                ->default('4')
                ->required()
                ->half(),
            Field::repeater('groups', [
                Field::text('title')->label('Package name')->translatable()->required()->half(),
                Field::icon()->half(),
                Field::text('description')->translatable(),
                Field::text('badge')->translatable()->half()->help('Optional ribbon, e.g. "Full access".'),
                Field::toggle('featured')->label('Highlight this package')->half(),
                Field::repeater('plans', [
                    Field::text('duration')->translatable()->required()->half()->placeholder('Monthly'),
                    Field::text('price')->required()->max(20)->half()->placeholder('4,500'),
                ])->label('Durations & prices')->max(8),
            ])->label('Packages')->max(8)->reorderable(),
            Field::text('admission_label')->label('Admission fee label')->translatable()->half(),
            Field::text('admission_price')->label('Admission fee')->max(20)->half()->placeholder('1,000'),
            Field::text('footnote')->translatable(),
            ...$this->ctaFields('cta', 'Button'),
        ];
    }
}
