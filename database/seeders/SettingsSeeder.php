<?php

namespace Database\Seeders;

use App\Cms\Fields\Schema;
use App\Cms\SettingsRegistry;
use Illuminate\Database\Seeder;

/**
 * Seeds the global site, theme, navigation and footer settings for DOMIN8 FIT CLUB.
 *
 * Details that were not in the requirements document (street address, e-mail, opening hours,
 * the exact Instagram handle) are intentionally left for the club to fill in from
 * Admin > Settings > Club info.
 */
class SettingsSeeder extends Seeder
{
    public const string PHONE = '9861059492';

    /** Click-to-chat number: Nepal country code + the club mobile number. */
    public const string WHATSAPP = '9779861059492';

    public function run(SettingsRegistry $settings): void
    {
        foreach ($this->groups() as $key => $values) {
            $group = $settings->find($key);
            $settings->save($key, [...Schema::defaults($group->fields()), ...$values]);
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function groups(): array
    {
        return [
            'site' => [
                'company_name' => ['en' => 'DOMIN8 FIT CLUB'],
                'short_name' => 'DOMIN8',
                'tagline' => ['en' => 'Build your strongest self'],
                'description' => ['en' => 'DOMIN8 FIT CLUB is a premium, modern fitness club for strength training and cardio, with showers, free Wi-Fi, free parking, free drinking water and a general trainer on the floor.'],
                'logo' => MediaSeeder::COMPANY_LOGO,
                'logo_light' => null,
                'favicon' => MediaSeeder::LOGO_MARK,
                'show_logo_name' => false,
                'registration_no' => '',
                'vat_no' => '',
                'registration_date' => '',
                'phones' => [
                    ['label' => ['en' => 'Call / WhatsApp'], 'number' => self::PHONE],
                ],
                'emails' => [],
                'addresses' => [],
                'map_url' => 'https://maps.google.com/?q=DOMIN8+Fit+Club',
                'whatsapp_number' => self::WHATSAPP,
                'whatsapp_message' => ['en' => 'Hi DOMIN8 FIT CLUB, I would like to know more about memberships.'],
                'show_whatsapp_button' => true,
                'working_hours' => ['en' => ''],
                'socials' => [
                    // Placeholder handle: confirm the real Instagram page in Settings > Club info.
                    ['platform' => 'instagram', 'url' => 'https://www.instagram.com/domin8fitclub'],
                ],
                'show_topbar' => true,
                'topbar_text' => ['en' => 'Build your strongest self'],
                'seo_title' => ['en' => 'DOMIN8 FIT CLUB | Premium Gym & Fitness Club'],
                'seo_description' => ['en' => 'Join DOMIN8 FIT CLUB for strength training, cardio, showers, free Wi-Fi, free parking and a general trainer. Daily pass from NPR 400. Call 9861059492.'],
            ],
            'theme' => [],
            'navigation' => [
                'items' => [
                    ['label' => ['en' => 'Home'], 'url' => '/', 'children' => []],
                    ['label' => ['en' => 'About'], 'url' => '/about', 'children' => []],
                    ['label' => ['en' => 'Facilities'], 'url' => '/facilities', 'children' => []],
                    ['label' => ['en' => 'Membership'], 'url' => '/membership', 'children' => []],
                    ['label' => ['en' => 'Gallery'], 'url' => '/gallery', 'children' => []],
                    ['label' => ['en' => 'Reviews'], 'url' => '/#reviews', 'children' => []],
                    ['label' => ['en' => 'Contact'], 'url' => '/contact', 'children' => []],
                ],
                'cta_label' => ['en' => 'Join Now'],
                'cta_url' => '/membership',
            ],
            'footer' => [
                'about' => ['en' => 'DOMIN8 FIT CLUB is a premium, modern fitness club built for people who want to build their strongest selves.'],
                'columns' => [
                    ['title' => ['en' => 'Explore'], 'links' => [
                        ['label' => ['en' => 'Home'], 'url' => '/'],
                        ['label' => ['en' => 'About us'], 'url' => '/about'],
                        ['label' => ['en' => 'Facilities'], 'url' => '/facilities'],
                        ['label' => ['en' => 'Membership plans'], 'url' => '/membership'],
                        ['label' => ['en' => 'Gallery'], 'url' => '/gallery'],
                        ['label' => ['en' => 'Contact us'], 'url' => '/contact'],
                    ]],
                    ['title' => ['en' => 'Memberships'], 'links' => [
                        ['label' => ['en' => 'Daily pass'], 'url' => '/membership'],
                        ['label' => ['en' => 'Gym + Cardio'], 'url' => '/membership'],
                        ['label' => ['en' => 'Gym only'], 'url' => '/membership'],
                        ['label' => ['en' => 'Locker'], 'url' => '/membership'],
                    ]],
                ],
                'contact_title' => ['en' => 'Visit & contact'],
                'copyright' => ['en' => '© {year} DOMIN8 FIT CLUB. All rights reserved.'],
                'legal_text' => ['en' => 'Build your strongest self.'],
                'legal_links' => [],
            ],
        ];
    }
}
