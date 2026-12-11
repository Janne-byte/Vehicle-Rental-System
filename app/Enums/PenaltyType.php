<?php

namespace App\Enums;

enum PenaltyType: string
{
    case LateReturn = 'late_return';
    case Damage = 'damage';
    case Fuel = 'fuel';
    case TrafficFine = 'traffic_fine';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::LateReturn => 'Late return',
            self::Damage => 'Damage',
            self::Fuel => 'Fuel',
            self::TrafficFine => 'Traffic fine',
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
