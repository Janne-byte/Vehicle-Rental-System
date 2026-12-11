<?php

namespace App\Enums;

enum TrackingAlertType: string
{
    case GeofenceExit = 'geofence_exit';
    case Overspeed = 'overspeed';
    case Overdue = 'overdue';
    case DeviceOffline = 'device_offline';
    case UnauthorisedMovement = 'unauthorised_movement';

    public function label(): string
    {
        return match ($this) {
            self::GeofenceExit => 'Geofence exit',
            self::Overspeed => 'Overspeed',
            self::Overdue => 'Overdue',
            self::DeviceOffline => 'Device offline',
            self::UnauthorisedMovement => 'Unauthorised movement',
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
