<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case AirtelMoney = 'airtel_money';
    case TnmMpamba = 'tnm_mpamba';
    case Card = 'card';
    case Cash = 'cash';

    public function label(): string
    {
        return match ($this) {
            self::AirtelMoney => 'Airtel Money',
            self::TnmMpamba => 'TNM Mpamba',
            self::Card => 'Card',
            self::Cash => 'Cash',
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
