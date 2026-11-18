<?php

namespace App\Cms\Blocks;

use App\Models\Client;

class ClientLogosBlock extends Block
{
    public function type(): string
    {
        return 'client_logos';
    }

    public function label(): string
    {
        return 'Client logos';
    }

    public function description(): string
    {
        return 'Clients marked visible with confirmed permission in the Clients collection.';
    }

    public function icon(): string
    {
        return 'handshake';
    }

    public function fields(): array
    {
        return $this->headingFields(false);
    }

    public function resolve(array $data): array
    {
        return [
            'clients' => Client::query()->showcased()->get(['id', 'name', 'short_name', 'logo', 'website'])->toArray(),
        ];
    }
}
