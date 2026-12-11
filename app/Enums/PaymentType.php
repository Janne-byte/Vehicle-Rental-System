<?php

namespace App\Enums;

enum PaymentType: string
{
    case Rental = 'rental';
    case Deposit = 'deposit';
    case Extension = 'extension';
    case Penalty = 'penalty';

    public function label(): string
    {
        return match ($this) {
            self::Rental => 'Rental',
            self::Deposit => 'Deposit',
            self::Extension => 'Extension',
            self::Penalty => 'Penalty',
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
