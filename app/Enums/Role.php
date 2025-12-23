<?php

namespace App\Enums;

enum Role: string
{
    case SUPERUSER = 'superuser';
    case ADMIN = 'admin';
    case USER = 'user';

    public function label(): string
    {
        return match ($this) {
            self::SUPERUSER => 'Super Admin',
            self::ADMIN => 'Admin',
            self::USER => 'User',
        };
    }
}
