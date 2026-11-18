<?php

namespace App\Enums;

enum ClientType: string
{
    case Government = 'government';
    case Private = 'private';
    case Donor = 'donor';

    public function label(): string
    {
        return match ($this) {
            self::Government => 'Government',
            self::Private => 'Private',
            self::Donor => 'Donor',
        };
    }
}
