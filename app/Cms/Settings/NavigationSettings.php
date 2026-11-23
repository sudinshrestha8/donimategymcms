<?php

namespace App\Cms\Settings;

use App\Cms\Fields\Field;

class NavigationSettings extends SettingsGroup
{
    public function key(): string
    {
        return 'navigation';
    }

    public function label(): string
    {
        return 'Header navigation';
    }

    public function description(): string
    {
        return 'Drag menu and dropdown items by their handles to reorder them, then save your changes.';
    }

    public function fields(): array
    {
        return [
            Field::repeater('items', [
                Field::text('label')->translatable()->required()->half(),
                Field::url('url')->half(),
                Field::repeater('children', [
                    Field::text('label')->translatable()->required()->half(),
                    Field::url('url')->required()->half(),
                    Field::text('description')->translatable(),
                ])->label('Dropdown items')->max(10)->reorderable(),
            ])->label('Menu items')->max(10)->reorderable(),
            Field::text('cta_label')->label('Button label')->translatable()->half(),
            Field::url('cta_url')->label('Button link')->half(),
        ];
    }
}
