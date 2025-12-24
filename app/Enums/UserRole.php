<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Operator = 'operator';

    public function label(): string
    {
        return match($this) {
            self::Admin => 'Administrator',
            self::Operator => 'Operator',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Admin => 'bg-emerald-500/20 text-emerald-400',
            self::Operator => 'bg-blue-500/20 text-blue-400',
        };
    }
}
