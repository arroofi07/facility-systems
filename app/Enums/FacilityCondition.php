<?php

namespace App\Enums;

enum FacilityCondition: string
{
    case Excellent = 'excellent';
    case Good = 'good';
    case Fair = 'fair';
    case Poor = 'poor';
    case Damaged = 'damaged';
    case Disposed = 'disposed';

    public function label(): string
    {
        return match($this) {
            self::Excellent => 'Sangat Baik',
            self::Good => 'Baik',
            self::Fair => 'Cukup',
            self::Poor => 'Kurang Baik',
            self::Damaged => 'Rusak',
            self::Disposed => 'Dihapuskan',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Excellent => 'green',
            self::Good => 'blue',
            self::Fair => 'yellow',
            self::Poor => 'orange',
            self::Damaged => 'red',
            self::Disposed => 'gray',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Excellent => 'bg-green-500/20 text-green-400 border-green-500/30',
            self::Good => 'bg-blue-500/20 text-blue-400 border-blue-500/30',
            self::Fair => 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30',
            self::Poor => 'bg-orange-500/20 text-orange-400 border-orange-500/30',
            self::Damaged => 'bg-red-500/20 text-red-400 border-red-500/30',
            self::Disposed => 'bg-gray-500/20 text-gray-400 border-gray-500/30',
        };
    }

    public static function activeConditions(): array
    {
        return [
            self::Excellent,
            self::Good,
            self::Fair,
            self::Poor,
            self::Damaged,
        ];
    }
}
