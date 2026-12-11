<?php

namespace App\Enums;

enum GpsDeviceStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Faulty = 'faulty';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Inactive => 'Inactive',
            self::Faulty => 'Faulty',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
