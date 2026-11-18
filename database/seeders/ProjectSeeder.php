<?php

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * The 34 entries of the "General Experiences" table in the company profile.
 * Contract amounts are stored but hidden by default; periods are Bikram Sambat dates as printed.
 */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $clientIds = collect(ClientSeeder::CLIENTS)
            ->map(fn (array $client): ?int => Client::query()->where('name', $client['name'])->value('id'));

        foreach ($this->projects() as $order => $project) {
            [$title, $client, $category, $year, $period, $amount, $featured, $summary] = $project;

            Project::query()->updateOrCreate(['slug' => Str::slug($title)], [
                'title' => ['en' => $title],
                'client_id' => $client === null ? null : $clientIds[$client],
                'category' => $category,
                'year' => $year,
                'period' => $period,
                'summary' => ['en' => $summary],
                'body' => ['en' => ''],
                'amount' => $amount,
                'show_amount' => false,
                'is_featured' => $featured,
                'status' => PublishStatus::Published,
                'sort_order' => $order,
            ]);
        }
    }

    /**
     * @return list<array{0: string, 1: string|null, 2: string, 3: int, 4: string|null, 5: float|null, 6: bool, 7: string}>
     */
    private function projects(): array
    {
        $website = fn (string $client): string => "Design and development of the official website of {$client}.";

        return [
            ['Development of Web Portal for PLGSP & Support on Servers Administration', 'plgsp', 'web-portal', 2023, null, 248600, true, 'Web portal development for the Provincial and Local Government Support Program, together with server administration support.'],
            ['LG Portal – An Integrated Information Portal for Local Governments', 'plgsp', 'web-portal', 2023, null, 333350, true, 'An integrated information portal that brings local government information together in one place for PLGSP under MoFAGA.'],
            ['Development of Web Application for PLGSP & Support on Servers Administration', 'plgsp', 'web-portal', 2023, null, 333350, false, 'Web application development for PLGSP with ongoing server administration support.'],
            ['Documentary of Road and Bridge Projects in Lumbini Province', 'lumbini-tid', 'documentary', 2025, '2082-02-13 – 2082-03-20', 715855, true, 'Documentary covering construction-stage and completed provincial roads, motorable bridges and trail bridges inside Lumbini Province.'],
            ['Three Year Capacity Development Plan of Mohanyal Rural Municipality', 'mohanyal', 'research-planning', 2024, '2081-02-01 – 2081-03-20', 452000, true, 'Preparation of a three-year capacity development plan for Mohanyal Rural Municipality, Kailali.'],
            ['DPR Preparation of 4 Trail Bridges', 'sbd', 'dpr', 2022, '2079-09-08 – 2082-03-24', 212440, true, 'Detailed project reports (DPR) for four different trail bridges.'],
            ['Website of Api Point ECC Nepal', 'api-point-ecc', 'website', 2023, '2079.04.20 – 2079.12.20', 50000, false, $website('Api Point ECC Nepal (P.) Ltd.')],
            ['Website of Chameliya Point Consult Nepal', 'chameliya', 'website', 2023, '2079.04.20 – 2079.12.20', 50000, false, $website('Chameliya Point Consult Nepal (P.) Ltd.')],
            ['Website of Limpiya Point Consult Nepal', 'limpiya', 'website', 2023, '2079.04.20 – 2079.12.20', 50000, false, $website('Limpiya Point Consult Nepal (P.) Ltd.')],
            ['Website of Suklphanta Environment and Natural Resources Management Consultant', 'suklaphanta', 'website', 2023, '2079.04.20 – 2079.12.20', 50000, false, $website('Suklphanta Environment and Natural Resources Management Consultant (P.) Ltd.')],
            ['Website of Api Point Consult International Nepal', 'api-point-international', 'website', 2023, '2079.04.20 – 2079.12.20', 50000, false, $website('Api Point Consult International Nepal (P.) Ltd.')],
            ['Website of Api Point Agro Forestry Associates', 'api-agro-forestry', 'website', 2023, '2079.04.20 – 2079.12.20', 50000, false, $website('Api Point Agro Forestry Associates (P.) Ltd.')],
            ['Website of Api Saipal Techno Trading', 'api-saipal-techno', 'website', 2023, '2079.04.20 – 2079.12.20', 50000, false, $website('Api Saipal Techno Trading (P.) Ltd.')],
            ['Website of Kalapani Consult and Research Center', 'kalapani', 'website', 2023, '2080.04.20 – 2080.06.20', 50000, false, $website('Kalapani Consult and Research Center (P.) Ltd.')],
            ['Website of Karnali West Point Consult Nepal', 'karnali-west', 'website', 2023, '2080.04.20 – 2080.06.20', 50000, false, $website('Karnali West Point Consult Nepal (P.) Ltd.')],
            ['Website of Asian Himalaya I.T. Village', null, 'website', 2023, '2080.04.20 – 2080.06.20', 50000, false, $website('Asian Himalaya I.T. Village (P.) Ltd.')],
            ['Website of Api Smart Techno Trading', 'api-smart-techno', 'website', 2023, '2079.04.20 – 2079.12.20', 50000, false, $website('Api Smart Techno Trading (P.) Ltd.')],
            ['Website of Asian Himalaya Detection Technology', 'ah-detection', 'website', 2023, '2080.04.20 – 2080.06.20', 50000, false, $website('Asian Himalaya Detection Technology (P.) Ltd.')],
            ['Website of Api Point eStore', 'api-estore', 'website', 2023, '2080.04.20 – 2080.06.20', 50000, false, $website('Api Point eStore (P.) Ltd.')],
            ['Website of Siwalik Design and Build', 'siwalik-design', 'website', 2023, '2080.05.20 – 2080.07.20', 50000, false, $website('Siwalik Design and Build (P.) Ltd.')],
            ['Website of Siwalik Panaroma Technical College', 'siwalik-college', 'website', 2023, '2080.06.20 – 2080.08.20', 50000, false, $website('Siwalik Panaroma Technical College (P.) Ltd.')],
            ['Website of Siwalik Educational and Migration Consult', 'siwalik-education', 'website', 2023, null, 50000, false, $website('Siwalik Educational and Migration Consult (P.) Ltd.')],
            ['Website of Api Point Group', 'api-point-group', 'website', 2023, '2080.04.20 – 2080.06.20', 50000, false, $website('Api Point Group (P.) Ltd.')],
            ['Website of Api Saipal Petroleum', 'api-saipal-petroleum', 'website', 2023, '2079.04.20 – 2079.12.20', 50000, false, $website('Api Saipal Petroleum (P.) Ltd.')],
            ['Website of Api Alpine Academy', 'api-alpine', 'website', 2023, '2079.04.20 – 2079.12.20', 50000, false, $website('Api Alpine Academy (P.) Ltd.')],
            ['Mobile Application of Api Smart Techno Trading', 'api-smart-techno', 'mobile-app', 2023, '2080.04.20 – 2080.06.20', 300000, false, 'Mobile application developed for Api Smart Techno Trading (P.) Ltd.'],
            ['Mobile Application of Api Saipal Techno Trading', 'api-saipal-techno', 'mobile-app', 2023, '2080.04.20 – 2080.08.20', 300000, false, 'Mobile application developed for Api Saipal Techno Trading (P.) Ltd.'],
            ['MIS of Api Point Group', 'api-point-group', 'mis', 2023, null, 500000, true, 'Management information system (MIS) built for Api Point Group (P.) Ltd.'],
            ['Website of Api Ghar Jagga', 'api-point-ecc', 'website', 2026, '2083-01-10 – 2083-06-10', 50000, false, 'Real estate website for Api Ghar Jagga, prepared for Api Point ECC Nepal (P.) Ltd.'],
            ['MIS of Api Ghar Jagga', 'api-point-ecc', 'mis', 2026, null, 250000, false, 'Management information system for the Api Ghar Jagga real estate platform.'],
            ['Mobile App of Api Ghar Jagga', 'api-point-ecc', 'mobile-app', 2026, null, 200000, false, 'Mobile application for the Api Ghar Jagga real estate platform.'],
            ['Website of BEST', 'best', 'website', 2026, '2083-01-01 – 2083-03-01', 50000, false, $website('BEST (P.) Ltd.')],
            ['Digital Marketing Training', null, 'training', 2026, '2083-04-01 – 2083-05-10', null, false, 'Online Digital Marketing training programme run by AHITV.'],
            ['AI – Artificial Intelligence Training', null, 'training', 2026, '2083-04-01 – 2083-05-10', null, false, 'Online Artificial Intelligence (AI) training programme run by AHITV.'],
        ];
    }
}
