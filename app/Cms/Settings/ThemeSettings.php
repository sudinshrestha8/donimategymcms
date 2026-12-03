<?php

namespace App\Cms\Settings;

use App\Cms\Fields\Field;

class ThemeSettings extends SettingsGroup
{
    /**
     * Google Fonts families editors may choose from.
     *
     * @var array<string, string>
     */
    public const array FONTS = [
        'Barlow Condensed' => 'Barlow Condensed',
        'Saira Condensed' => 'Saira Condensed',
        'Big Shoulders Display' => 'Big Shoulders Display',
        'Oswald' => 'Oswald',
        'Archivo' => 'Archivo',
        'Barlow' => 'Barlow',
        'Poppins' => 'Poppins',
        'Inter' => 'Inter',
        'Open Sans' => 'Open Sans',
        'Montserrat' => 'Montserrat',
        'Nunito Sans' => 'Nunito Sans',
        'Plus Jakarta Sans' => 'Plus Jakarta Sans',
        'DM Sans' => 'DM Sans',
        'Roboto' => 'Roboto',
        'Lato' => 'Lato',
    ];

    public function key(): string
    {
        return 'theme';
    }

    public function label(): string
    {
        return 'Theme & branding';
    }

    public function description(): string
    {
        return 'Red, white and charcoal colours, fonts and shapes applied across the public website.';
    }

    public function fields(): array
    {
        return [
            Field::color('primary')->label('Brand red')->default('#D50511')->required()->half(),
            Field::color('primary_dark')->label('Brand red (dark / hover)')->default('#9E030C')->required()->half(),
            Field::color('accent')->label('Bright red (highlights)')->default('#E11D2A')->required()->half(),
            Field::color('secondary')->label('Light neutral')->default('#E4E4E7')->required()->half(),
            Field::color('success')->label('Orange')->default('#F97316')->required()->half(),
            Field::color('teal')->label('Steel grey')->default('#71717A')->required()->half(),
            Field::color('text')->label('Text')->default('#3F3F46')->required()->half(),
            Field::color('text_muted')->label('Muted text')->default('#71717A')->required()->half(),
            Field::color('background_soft')->label('Soft background (alternate sections)')->default('#F5F5F6')->required()->half(),
            Field::color('border')->label('Borders')->default('#E4E4E7')->required()->half(),
            Field::color('background')->label('Page background')->default('#FFFFFF')->required()->half(),
            Field::color('surface')->label('Cards & panels')->default('#FFFFFF')->required()->half(),
            Field::color('heading')->label('Headings')->default('#18181B')->required()->half(),
            Field::color('dark')->label('Charcoal sections (footer, banners)')->default('#1F1F23')->required()->half(),
            Field::select('heading_font', self::FONTS)->default('Barlow Condensed')->required()->half(),
            Field::select('body_font', self::FONTS)->default('Archivo')->required()->half(),
            Field::select('radius', ['sm' => 'Sharp (4px)', 'md' => 'Subtle (8px)', 'lg' => 'Soft (16px)'])
                ->label('Card corners')
                ->default('md')
                ->required()
                ->half(),
            Field::select('button_style', ['pill' => 'Pill', 'rounded' => 'Rounded', 'square' => 'Square'])
                ->default('rounded')
                ->required()
                ->half(),
            Field::toggle('sticky_header')->default(true),
        ];
    }
}
