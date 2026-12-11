<?php

namespace App\Enums;

enum VehicleStatus: string
{
    case Available = 'available';
    case Reserved = 'reserved';
    case Rented = 'rented';
    case Maintenance = 'maintenance';
    case Retired = 'retired';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::Reserved => 'Reserved',
            self::Rented => 'Rented',
            self::Maintenance => 'Maintenance',
            self::Retired => 'Retired',
        };
    }

    /**
     * Statuses staff and admins may set by hand. Reserved and rented are set only by
     * the booking flow (business rule 4).
     *
     * @return list<self>
     */
    public static function manual(): array
    {
        return [self::Available, self::Maintenance, self::Retired];
    }

    /** True while a booking holds the vehicle, so its status cannot be changed by hand. */
    public function isHeldByBooking(): bool
    {
        return $this === self::Reserved || $this === self::Rented;
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
