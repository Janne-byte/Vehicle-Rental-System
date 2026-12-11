<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleLocation extends Model
{
    /** The table has no timestamps; recorded_at is the device time. */
    public $timestamps = false;

    protected $fillable = [
        'gps_device_id',
        'vehicle_id',
        'booking_id',
        'latitude',
        'longitude',
        'speed',
        'heading',
        'ignition',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'speed' => 'decimal:2',
            'heading' => 'integer',
            'ignition' => 'boolean',
            'recorded_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<GpsDevice, $this> */
    public function gpsDevice(): BelongsTo
    {
        return $this->belongsTo(GpsDevice::class);
    }

    /** @return BelongsTo<Vehicle, $this> */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** @return BelongsTo<Booking, $this> */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
