<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Editor = 'editor';
    case Viewer = 'viewer';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Admin',
            self::Editor => 'Editor',
            self::Viewer => 'Viewer',
        };
    }

    /**
     * Whether the role may create, edit and delete website content.
     */
    public function canManageContent(): bool
    {
        return in_array($this, [self::SuperAdmin, self::Admin, self::Editor], true);
    }

    /**
     * Whether the role may change global settings such as theme, navigation and company details.
     */
    public function canManageSettings(): bool
    {
        return in_array($this, [self::SuperAdmin, self::Admin], true);
    }
}
