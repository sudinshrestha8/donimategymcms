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
        return 'Colours, fonts and shapes applied across the public website.';
    }

    public function fields(): array
    {
        return [
            Field::color('primary')->label('Primary')->default('#1F4E9E')->required()->half(),
            Field::color('primary_dark')->label('Primary (dark)')->default('#12306B')->required()->half(),
            Field::color('accent')->label('Accent')->default('#F58220')->required()->half(),
            Field::color('secondary')->label('Secondary')->default('#6B3FA0')->required()->half(),
            Field::color('success')->label('Green')->default('#2E9E4F')->required()->half(),
            Field::color('teal')->label('Teal')->default('#1496A6')->required()->half(),
            Field::color('text')->label('Text')->default('#1A2233')->required()->half(),
            Field::color('text_muted')->label('Muted text')->default('#5B6577')->required()->half(),
            Field::color('background_soft')->label('Soft background')->default('#F3F7FC')->required()->half(),
            Field::color('border')->label('Borders')->default('#DDE5F0')->required()->half(),
            Field::color('dark')->label('Dark sections')->default('#0B1B3F')->required()->half(),
            Field::select('heading_font', self::FONTS)->default('Poppins')->required()->half(),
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
