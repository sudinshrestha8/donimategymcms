<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class HeroBlock extends Block
{
    public function type(): string
    {
        return 'hero';
    }

    public function label(): string
    {
        return 'Hero';
    }

    public function description(): string
    {
        return 'Large opening banner with headline, call-to-action buttons and highlight cards.';
    }

    public function icon(): string
    {
        return 'dumbbell';
    }

    public function fields(): array
    {
        return [
            Field::text('eyebrow')->translatable(),
            Field::text('headline')->translatable()->required(),
            Field::text('highlight')
                ->label('Highlighted words')
                ->translatable()
                ->help('Shown after the headline in the accent colour.'),
            Field::text('tagline')->translatable()->help('Short line, e.g. "Strength | Cardio | Community". Use | to separate words.'),
            Field::textarea('description', 3)->translatable(),
            ...$this->ctaFields('primary_cta', 'Primary button'),
            ...$this->ctaFields('secondary_cta', 'Secondary button'),
            Field::text('phone')->label('Contact number')->max(40)->help('Shown as a tap-to-call line under the buttons.'),
            Field::image('image')->label('Background image')->help('Use a large, real photo of the gym. Leave empty for the branded artwork.'),
            Field::select('variant', [
                'split' => 'Text left, image right',
                'full_width' => 'Text left, full-width background',
                'centered' => 'Centered over image',
            ])->default('split')->required(),
            Field::repeater('highlights', [
                Field::icon(),
                Field::text('title')->translatable()->required(),
                Field::text('text')->translatable(),
            ])->label('Highlight cards')->max(3),
        ];
    }
}
