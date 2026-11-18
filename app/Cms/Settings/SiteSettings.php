<?php

namespace App\Cms\Settings;

use App\Cms\Fields\Field;

class SiteSettings extends SettingsGroup
{
    public function key(): string
    {
        return 'site';
    }

    public function label(): string
    {
        return 'Company & contact';
    }

    public function description(): string
    {
        return 'Company name, logos, registration details, contact information and default SEO.';
    }

    public function fields(): array
    {
        return [
            Field::text('company_name')->translatable()->required(),
            Field::text('short_name')->max(30)->required()->half(),
            Field::text('tagline')->translatable()->half(),
            Field::textarea('description', 3)->label('Short description')->translatable(),
            Field::image('logo')->half(),
            Field::image('logo_light')->label('Logo for dark backgrounds')->half(),
            Field::image('favicon')->half(),
            Field::text('registration_no')->label('Company registration no.')->half(),
            Field::text('vat_no')->label('VAT / PAN no.')->half(),
            Field::text('registration_date')->half(),
            Field::repeater('phones', [
                Field::text('label')->translatable()->half(),
                Field::text('number')->required()->max(40)->half(),
            ])->max(6),
            Field::repeater('emails', [
                Field::text('label')->translatable()->half(),
                Field::text('address')->required()->half(),
            ])->max(6),
            Field::repeater('addresses', [
                Field::text('label')->translatable()->half(),
                Field::text('address')->translatable()->required()->half(),
            ])->max(6),
            Field::url('map_url')->label('Google Maps link'),
            Field::text('working_hours')->translatable(),
            Field::repeater('socials', [
                Field::select('platform', [
                    'facebook' => 'Facebook',
                    'instagram' => 'Instagram',
                    'linkedin' => 'LinkedIn',
                    'youtube' => 'YouTube',
                    'twitter' => 'X / Twitter',
                    'tiktok' => 'TikTok',
                    'whatsapp' => 'WhatsApp',
                ])->required()->half(),
                Field::url('url')->required()->half(),
            ])->label('Social links')->max(8),
            Field::toggle('show_topbar')->label('Show contact bar above the header')->default(true),
            Field::text('topbar_text')->label('Contact bar message')->translatable(),
            Field::text('seo_title')->label('Default SEO title')->translatable(),
            Field::textarea('seo_description', 2)->label('Default SEO description')->translatable(),
        ];
    }
}
