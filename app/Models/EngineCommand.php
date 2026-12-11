<?php

namespace App\Models;

use App\Enums\EngineCommandStatus;
use App\Enums\EngineCommandType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EngineCommand extends Model
{
    /** The table has created_at only. */
    public const UPDATED_AT = null;

    protected $fillable = [
        'vehicle_id',
        'gps_device_id',
        'command',
        'reason',
        'issued_by',
        'status',
        'sent_at',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'command' => EngineCommandType::class,
            'status' => EngineCommandStatus::class,
            'sent_at' => 'datetime',
            'confirmed_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Vehicle, $this> */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** @return BelongsTo<GpsDevice, $this> */
    public function gpsDevice(): BelongsTo
    {
        return $this->belongsTo(GpsDevice::class);
    }

    /** @return BelongsTo<User, $this> */
    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
