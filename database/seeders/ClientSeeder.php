<?php

namespace Database\Seeders;

use App\Enums\ClientType;
use App\Models\Client;
use Illuminate\Database\Seeder;

/**
 * Clients from the "General Experiences" table. Logos stay hidden until permission is confirmed in the CMS.
 */
class ClientSeeder extends Seeder
{
    /**
     * @var array<string, array{name: string, short_name: string|null, type: ClientType}>
     */
    public const array CLIENTS = [
        'plgsp' => ['name' => 'Provincial and Local Government Support Program (PLGSP), MoFAGA', 'short_name' => 'MoFAGA / PLGSP', 'type' => ClientType::Government],
        'lumbini-tid' => ['name' => 'Transport Infrastructure Directorate (TID), Lumbini Province, Butwal', 'short_name' => 'TID Butwal', 'type' => ClientType::Government],
        'mohanyal' => ['name' => 'Mohanyal Rural Municipality, Kailali', 'short_name' => 'Mohanyal RM', 'type' => ClientType::Government],
        'sbd' => ['name' => 'SBD, Pulchowk, Lalitpur', 'short_name' => 'SBD Pulchowk', 'type' => ClientType::Government],
        'api-point-ecc' => ['name' => 'Api Point ECC Nepal (P.) Ltd.', 'short_name' => 'Api Point ECC', 'type' => ClientType::Private],
        'chameliya' => ['name' => 'Chameliya Point Consult Nepal (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'limpiya' => ['name' => 'Limpiya Point Consult Nepal (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'suklaphanta' => ['name' => 'Suklphanta Environment and Natural Resources Management Consultant (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'api-point-international' => ['name' => 'Api Point Consult International Nepal (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'api-agro-forestry' => ['name' => 'Api Point Agro Forestry Associates (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'api-saipal-techno' => ['name' => 'Api Saipal Techno Trading (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'kalapani' => ['name' => 'Kalapani Consult and Research Center (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'karnali-west' => ['name' => 'Karnali West Point Consult Nepal (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'api-smart-techno' => ['name' => 'Api Smart Techno Trading (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'ah-detection' => ['name' => 'Asian Himalaya Detection Technology (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'api-estore' => ['name' => 'Api Point eStore (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'siwalik-design' => ['name' => 'Siwalik Design and Build (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'siwalik-college' => ['name' => 'Siwalik Panaroma Technical College (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'siwalik-education' => ['name' => 'Siwalik Educational and Migration Consult (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'api-point-group' => ['name' => 'Api Point Group (P.) Ltd.', 'short_name' => 'Api Point Group', 'type' => ClientType::Private],
        'api-saipal-petroleum' => ['name' => 'Api Saipal Petroleum (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'api-alpine' => ['name' => 'Api Alpine Academy (P.) Ltd.', 'short_name' => null, 'type' => ClientType::Private],
        'best' => ['name' => 'BEST (P.) Ltd.', 'short_name' => 'BEST', 'type' => ClientType::Private],
    ];

    public function run(): void
    {
        $order = 0;

        foreach (self::CLIENTS as $client) {
            Client::query()->updateOrCreate(['name' => $client['name']], [
                ...$client,
                'is_visible' => true,
                'permission_confirmed' => false,
                'sort_order' => $order++,
            ]);
        }
    }
}
