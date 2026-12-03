<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class ContactBlock extends Block
{
    public function type(): string
    {
        return 'contact';
    }

    public function label(): string
    {
        return 'Contact & map';
    }

    public function description(): string
    {
        return 'Phone, WhatsApp, Instagram, opening hours and a Google Map. Details come from Settings > Company & contact.';
    }

    public function icon(): string
    {
        return 'map-pin';
    }

    public function fields(): array
    {
        return [
            ...$this->headingFields(),
            Field::toggle('show_map')->label('Show Google Map')->default(true)->half(),
            Field::text('map_query')
                ->label('Map search text')
                ->half()
                ->help('Address or place name to show on the map. Defaults to the first address in Settings.'),
            Field::text('whatsapp_label')->label('WhatsApp button label')->translatable()->half(),
            Field::text('call_label')->label('Call button label')->translatable()->half(),
        ];
    }
}
