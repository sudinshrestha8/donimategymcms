<?php

namespace App\Cms\Resources;

use App\Cms\Fields\Field;
use App\Models\Brand;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends resource<Brand>
 */
class BrandResource extends Resource
{
    public function key(): string
    {
        return 'brands';
    }

    public function label(): string
    {
        return 'Brands';
    }

    public function singularLabel(): string
    {
        return 'Brand';
    }

    public function icon(): string
    {
        return 'boxes';
    }

    public function model(): string
    {
        return Brand::class;
    }

    public function titleAttribute(): string
    {
        return 'name';
    }

    public function fields(): array
    {
        return [
            Field::text('name')->translatable()->required(),
            Field::text('short_name')->max(20)->required()->half(),
            Field::slug('slug', 'name')->half(),
            Field::text('tagline')->translatable(),
            Field::textarea('description', 3)->translatable(),
            Field::image('logo')->half(),
            Field::icon()->help('Shown when no logo is uploaded.')->half(),
            Field::color('accent_color')->half(),
            Field::url('url')->label('Brand page link')->half(),
            Field::number('sort_order')->default(0)->required()->half(),
            Field::toggle('is_active')->label('Active')->default(true)->half(),
        ];
    }

    public function columns(): array
    {
        return [
            ['name' => 'logo', 'label' => '', 'type' => 'image'],
            ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
            ['name' => 'short_name', 'label' => 'Short name', 'type' => 'text'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    public function query(): Builder
    {
        return Brand::query()->orderBy('sort_order');
    }
}
