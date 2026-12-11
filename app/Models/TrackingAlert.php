<?php

namespace App\Models;

use App\Enums\TrackingAlertType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackingAlert extends Model
{
    /** The table has no timestamps; triggered_at records when it fired. */
    public $timestamps = false;

    protected $fillable = [
        'vehicle_id',
        'booking_id',
        'geofence_id',
        'type',
        'message',
        'triggered_at',
        'acknowledged_by',
        'acknowledged_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => TrackingAlertType::class,
            'triggered_at' => 'datetime',
            'acknowledged_at' => 'datetime',
        ];
    }

    /** @param  Builder<TrackingAlert>  $query */
    public function scopeUnacknowledged(Builder $query): void
    {
        $query->whereNull('acknowledged_at');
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

    /** @return BelongsTo<Geofence, $this> */
    public function geofence(): BelongsTo
    {
        return $this->belongsTo(Geofence::class);
    }

    /** @return BelongsTo<User, $this> */
    public function acknowledger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }
}
