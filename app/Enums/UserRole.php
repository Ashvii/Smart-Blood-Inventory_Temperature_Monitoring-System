<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Staff = 'staff';
    case Monitoring = 'monitoring';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Staff => 'Blood Bank Staff',
            self::Monitoring => 'Monitoring User',
        };
    }

    public function canManageInventory(): bool
    {
        return in_array($this, [self::Admin, self::Staff], true);
    }

    public function isAdmin(): bool
    {
        return $this === self::Admin;
    }
}
