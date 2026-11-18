<?php

namespace App\Cms\Resources;

use App\Cms\Fields\Field;
use App\Enums\ClientType;
use App\Models\Client;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends resource<Client>
 */
class ClientResource extends Resource
{
    public function key(): string
    {
        return 'clients';
    }

    public function label(): string
    {
        return 'Clients';
    }

    public function singularLabel(): string
    {
        return 'Client';
    }

    public function icon(): string
    {
        return 'handshake';
    }

    public function model(): string
    {
        return Client::class;
    }

    public function titleAttribute(): string
    {
        return 'name';
    }

    public function fields(): array
    {
        return [
            Field::text('name')->required(),
            Field::text('short_name')->help('Shown in place of a logo, e.g. "PLGSP".')->half(),
            Field::select('type', collect(ClientType::cases())->mapWithKeys(fn (ClientType $type): array => [$type->value => $type->label()])->all())
                ->default(ClientType::Private->value)
                ->required()
                ->half(),
            Field::image('logo')->half(),
            Field::url('website')->half(),
            Field::toggle('is_visible')->label('Show on website')->half(),
            Field::toggle('permission_confirmed')
                ->label('Permission to display confirmed')
                ->help('Clients are only shown publicly once permission is confirmed.')
                ->half(),
            Field::number('sort_order')->default(0)->required()->half(),
        ];
    }

    public function columns(): array
    {
        return [
            ['name' => 'logo', 'label' => '', 'type' => 'image'],
            ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
            ['name' => 'type', 'label' => 'Type', 'type' => 'badge'],
            ['name' => 'is_visible', 'label' => 'Visible', 'type' => 'boolean'],
            ['name' => 'permission_confirmed', 'label' => 'Permission', 'type' => 'boolean'],
        ];
    }

    public function query(): Builder
    {
        return Client::query()->orderBy('sort_order')->orderBy('name');
    }
}
