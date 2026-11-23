<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class StaffBlock extends Block
{
    public function type(): string
    {
        return 'staff';
    }

    public function label(): string
    {
        return 'Staff';
    }

    public function description(): string
    {
        return 'Staff profiles with names, roles, bios and photos you can upload here.';
    }

    public function icon(): string
    {
        return 'users';
    }

    public function fields(): array
    {
        return [
            ...$this->headingFields(),
            Field::repeater('staff_members', [
                Field::text('name')->translatable()->required()->half(),
                Field::text('role')->translatable()->required()->half(),
                Field::image('photo'),
                Field::textarea('bio')->translatable()->max(1000),
            ])->label('Staff members')->max(24),
        ];
    }
}
