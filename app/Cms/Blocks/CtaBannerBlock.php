<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class CtaBannerBlock extends Block
{
    public function type(): string
    {
        return 'cta_banner';
    }

    public function label(): string
    {
        return 'Call-to-action banner';
    }

    public function description(): string
    {
        return 'Highlighted banner inviting visitors to get in touch.';
    }

    public function icon(): string
    {
        return 'megaphone';
    }

    public function fields(): array
    {
        return [
            Field::text('eyebrow')->translatable(),
            Field::text('title')->translatable()->required(),
            Field::textarea('text', 2)->translatable(),
            ...$this->ctaFields('primary_cta', 'Primary button'),
            ...$this->ctaFields('secondary_cta', 'Secondary button'),
            Field::select('style', [
                'gradient' => 'Red gradient',
                'accent' => 'Bright red',
                'dark' => 'Dark',
            ])->default('gradient')->required(),
            Field::image('image')->label('Decorative image'),
        ];
    }
}
