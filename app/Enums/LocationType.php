<?php

namespace App\Enums;

enum LocationType: string
{
    case Building = 'building';
    case Floor = 'floor';
    case Room = 'room';
    case Area = 'area';

    public function label(): string
    {
        return match($this) {
            self::Building => 'Gedung',
            self::Floor => 'Lantai',
            self::Room => 'Ruangan',
            self::Area => 'Area',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::Building => 'building-office-2',
            self::Floor => 'squares-2x2',
            self::Room => 'home',
            self::Area => 'map-pin',
        };
    }
}
