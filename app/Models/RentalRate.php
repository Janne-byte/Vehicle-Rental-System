<?php

namespace App\Models;

use App\Enums\RatePeriod;
use Database\Factories\RentalRateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RentalRate extends Model
{
    /** @use HasFactory<RentalRateFactory> */
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'rate_period',
        'amount',
        'deposit_amount',
        'late_fee_per_hour',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rate_period' => RatePeriod::class,
            'amount' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'late_fee_per_hour' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Vehicle, $this> */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** @return HasMany<Booking, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
