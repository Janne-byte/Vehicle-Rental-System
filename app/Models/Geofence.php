<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Geofence extends Model
{
    protected $fillable = [
        'branch_id',
        'name',
        'boundary',
        'max_speed',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            // A list of [latitude, longitude] points forming a polygon.
            'boundary' => 'array',
            'max_speed' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Branch, $this> */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /** @return HasMany<TrackingAlert, $this> */
    public function trackingAlerts(): HasMany
    {
        return $this->hasMany(TrackingAlert::class);
    }
}
