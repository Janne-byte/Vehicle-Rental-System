<?php

namespace App\Enums;

enum EngineCommandType: string
{
    case Immobilise = 'immobilise';
    case Restore = 'restore';

    public function label(): string
    {
        return match ($this) {
            self::Immobilise => 'Immobilise',
            self::Restore => 'Restore',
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
