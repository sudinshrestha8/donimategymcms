<?php

namespace Database\Seeders;

use App\Cms\Fields\Schema;
use App\Cms\SettingsRegistry;
use Illuminate\Database\Seeder;

/**
 * Seeds the global site, theme, navigation and footer settings from the company profile.
 */
class SettingsSeeder extends Seeder
{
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
                'company_name' => ['en' => 'Asian Himalaya I.T. Village'],
                'short_name' => 'AHITV',
                'tagline' => ['en' => 'Technology | Innovation | Growth'],
                'description' => ['en' => 'Planning, research, media, I.T. technology, hardware support, software development and trainings for government, donor-funded and private clients across Nepal since 2020.'],
                'logo' => MediaSeeder::COMPANY_LOGO,
                'logo_light' => null,
                'favicon' => MediaSeeder::COMPANY_LOGO,
                'registration_no' => '2412726/077/078',
                'vat_no' => '609804834',
                'registration_date' => '22 Sept 2020',
                'phones' => [
                    ['label' => ['en' => 'Office'], 'number' => '01-5916981'],
                    ['label' => ['en' => 'Mobile'], 'number' => '9851247261'],
                    ['label' => ['en' => 'Mobile'], 'number' => '9851247262'],
                ],
                'emails' => [
                    ['label' => ['en' => 'General'], 'address' => 'it.village.asian.himalaya@gmail.com'],
                    ['label' => ['en' => 'Trainings'], 'address' => 'training.it.asian.hitvillage@gmail.com'],
                ],
                'addresses' => [
                    ['label' => ['en' => 'Head office'], 'address' => ['en' => 'Babarmahal, Kathmandu, Nepal']],
                ],
                'map_url' => 'https://maps.google.com/?q=Babarmahal,+Kathmandu',
                'working_hours' => ['en' => ''],
                'socials' => [],
                'show_topbar' => true,
                'topbar_text' => ['en' => 'Admissions open: Digital Marketing & AI online trainings'],
                'seo_title' => ['en' => 'Asian Himalaya I.T. Village | IT Consulting, Software & Trainings in Nepal'],
                'seo_description' => ['en' => 'Asian Himalaya I.T. Village (P.) Ltd. delivers web portals, MIS, mobile apps, research, documentaries and capacity development trainings for government and private clients in Nepal.'],
            ],
            'theme' => [],
            'navigation' => [
                'items' => [
                    ['label' => ['en' => 'Home'], 'url' => '/', 'children' => []],
                    ['label' => ['en' => 'About'], 'url' => '/about', 'children' => []],
                    ['label' => ['en' => 'Services'], 'url' => '/services', 'children' => []],
                    ['label' => ['en' => 'Projects'], 'url' => '/projects', 'children' => []],
                    ['label' => ['en' => 'Trainings'], 'url' => '/trainings', 'children' => []],
                    ['label' => ['en' => 'Our Brands'], 'url' => null, 'children' => [
                        ['label' => ['en' => 'Asian Himalaya Digital University'], 'url' => '/ahdu', 'description' => ['en' => 'Short-term trainings and IT education']],
                        ['label' => ['en' => 'Asian Himalayan Coding School'], 'url' => '/coding-school', 'description' => ['en' => 'Fun coding and programming for children']],
                        ['label' => ['en' => 'Asian Himalaya Digi'], 'url' => '/digi', 'description' => ['en' => 'Design, marketing, video and documentary']],
                    ]],
                    ['label' => ['en' => 'News'], 'url' => '/news', 'children' => []],
                    ['label' => ['en' => 'Contact'], 'url' => '/contact', 'children' => []],
                ],
                'cta_label' => ['en' => 'Get a Quote'],
                'cta_url' => '/contact',
            ],
            'footer' => [
                'about' => ['en' => 'Asian Himalaya I.T. Village (P.) Ltd. brings together multidisciplinary professionals to deliver quality I.T. services, from conceptual planning to design, implementation and operation.'],
                'columns' => [
                    ['title' => ['en' => 'Company'], 'links' => [
                        ['label' => ['en' => 'About us'], 'url' => '/about'],
                        ['label' => ['en' => 'Services'], 'url' => '/services'],
                        ['label' => ['en' => 'Projects'], 'url' => '/projects'],
                        ['label' => ['en' => 'News'], 'url' => '/news'],
                    ]],
                    ['title' => ['en' => 'Our Brands'], 'links' => [
                        ['label' => ['en' => 'Digital University (AHDU)'], 'url' => '/ahdu'],
                        ['label' => ['en' => 'Coding School (AHCS)'], 'url' => '/coding-school'],
                        ['label' => ['en' => 'AH-Digi'], 'url' => '/digi'],
                        ['label' => ['en' => 'Trainings'], 'url' => '/trainings'],
                    ]],
                ],
                'contact_title' => ['en' => 'Get in touch'],
                'show_brands' => true,
                'copyright' => ['en' => '© {year} Asian Himalaya I.T. Village (P.) Ltd. All rights reserved.'],
                'legal_text' => ['en' => 'Company Reg. No. 2412726/077/078 · VAT No. 609804834'],
                'legal_links' => [
                    ['label' => ['en' => 'Contact'], 'url' => '/contact'],
                ],
            ],
        ];
    }
}
