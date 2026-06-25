<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin    = 'admin';
    case Manager  = 'manager';
    case Staff    = 'staff';
    case Customer = 'customer';

    public function color(): string
    {
        return match($this) {
            self::Admin    => 'danger',
            self::Manager  => 'warning',
            self::Staff    => 'info',
            self::Customer => 'secondary',
        };
    }

    public function level(): int
    {
        return match($this) {
            self::Admin    => 4,
            self::Manager  => 3,
            self::Staff    => 2,
            self::Customer => 1,
        };
    }

    public function canManageProducts(): bool { return $this->level() >= 2; }
    public function canManageUsers(): bool    { return $this === self::Admin; }
    public function canViewReports(): bool    { return $this->level() >= 3; }
}
