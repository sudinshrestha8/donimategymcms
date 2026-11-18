<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;
use App\Models\Brand;

class BrandCardsBlock extends Block
{
    public function type(): string
    {
        return 'brand_cards';
    }

    public function label(): string
    {
        return 'Brand cards';
    }

    public function description(): string
    {
        return 'Shows the active brands from the Brands collection.';
    }

    public function icon(): string
    {
        return 'boxes';
    }

    public function fields(): array
    {
        return [
            ...$this->headingFields(),
            Field::text('link_label')->label('Card link label')->translatable(),
        ];
    }

    public function resolve(array $data): array
    {
        return [
            'brands' => Brand::query()->active()->get()->map(fn (Brand $brand): array => [
                'id' => $brand->id,
                'name' => $brand->name,
                'short_name' => $brand->short_name,
                'tagline' => $brand->tagline,
                'description' => $brand->description,
                'logo' => $brand->logo,
                'icon' => $brand->icon,
                'accent_color' => $brand->accent_color,
                'url' => $brand->url,
            ])->all(),
        ];
    }
}
