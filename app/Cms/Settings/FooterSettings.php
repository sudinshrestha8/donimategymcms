<?php

namespace App\Cms\Settings;

use App\Cms\Fields\Field;

class FooterSettings extends SettingsGroup
{
    public function key(): string
    {
        return 'footer';
    }

    public function label(): string
    {
        return 'Footer';
    }

    public function description(): string
    {
        return 'Footer text, link columns and copyright line.';
    }

    public function fields(): array
    {
        return [
            Field::textarea('about', 3)->label('About text')->translatable(),
            Field::repeater('columns', [
                Field::text('title')->translatable()->required(),
                Field::repeater('links', [
                    Field::text('label')->translatable()->required()->half(),
                    Field::url('url')->required()->half(),
                ])->max(10),
            ])->label('Link columns')->max(4),
            Field::text('contact_title')->label('Contact column title')->translatable(),
            Field::toggle('show_brands')->label('Show brand logos')->default(true),
            Field::text('copyright')
                ->translatable()
                ->help('Use {year} for the current year.'),
            Field::text('legal_text')
                ->label('Registration line')
                ->translatable()
                ->help('E.g. company registration and VAT numbers.'),
            Field::repeater('legal_links', [
                Field::text('label')->translatable()->required()->half(),
                Field::url('url')->required()->half(),
            ])->max(4),
        ];
    }
}
