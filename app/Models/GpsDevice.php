<?php

namespace App\Models;

use App\Enums\GpsDeviceStatus;
use Database\Factories\GpsDeviceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GpsDevice extends Model
{
    /** @use HasFactory<GpsDeviceFactory> */
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'imei',
        'model',
        'sim_number',
        'traccar_device_id',
        'status',
        'last_seen_at',
        'installed_at',
    ];

    protected function casts(): array
    {
        return [
            'traccar_device_id' => 'integer',
            'status' => GpsDeviceStatus::class,
            'last_seen_at' => 'datetime',
            'installed_at' => 'date:Y-m-d',
        ];
    }

    /** @return BelongsTo<Vehicle, $this> */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** @return HasMany<VehicleLocation, $this> */
    public function locations(): HasMany
    {
        return $this->hasMany(VehicleLocation::class);
    }

    /** @return HasMany<EngineCommand, $this> */
    public function engineCommands(): HasMany
    {
        return $this->hasMany(EngineCommand::class);
    }
}
