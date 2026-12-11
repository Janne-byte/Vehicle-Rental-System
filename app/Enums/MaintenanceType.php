<?php

namespace App\Enums;

enum MaintenanceType: string
{
    case Service = 'service';
    case Repair = 'repair';
    case Inspection = 'inspection';
    case Tyres = 'tyres';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Service => 'Service',
            self::Repair => 'Repair',
            self::Inspection => 'Inspection',
            self::Tyres => 'Tyres',
            self::Other => 'Other',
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
