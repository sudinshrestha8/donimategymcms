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
        'Oswald' => 'Oswald',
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
        return 'Black-and-red colours, fonts and shapes applied across the public website.';
    }

    public function fields(): array
    {
        return [
            Field::color('primary')->label('Brand red')->default('#D50511')->required()->half(),
            Field::color('primary_dark')->label('Brand red (dark / hover)')->default('#9E030C')->required()->half(),
            Field::color('accent')->label('Bright red (highlights)')->default('#FF3B47')->required()->half(),
            Field::color('secondary')->label('Light neutral')->default('#E5E5E5')->required()->half(),
            Field::color('success')->label('Orange')->default('#F97316')->required()->half(),
            Field::color('teal')->label('Steel grey')->default('#9CA3AF')->required()->half(),
            Field::color('text')->label('Text')->default('#F2F2F2')->required()->half(),
            Field::color('text_muted')->label('Muted text')->default('#A3A3A3')->required()->half(),
            Field::color('background_soft')->label('Charcoal background')->default('#111111')->required()->half(),
            Field::color('border')->label('Borders')->default('#2A2A2A')->required()->half(),
            Field::color('background')->label('Page background')->default('#0A0A0A')->required()->half(),
            Field::color('surface')->label('Cards & panels')->default('#151515')->required()->half(),
            Field::color('heading')->label('Headings')->default('#FFFFFF')->required()->half(),
            Field::color('dark')->label('Pure black sections')->default('#050505')->required()->half(),
            Field::select('heading_font', self::FONTS)->default('Barlow Condensed')->required()->half(),
            Field::select('body_font', self::FONTS)->default('Inter')->required()->half(),
            Field::select('radius', ['sm' => 'Subtle (8px)', 'md' => 'Rounded (16px)', 'lg' => 'Soft (24px)'])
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
