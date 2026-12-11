<?php

namespace App\Models;

use App\Enums\ExtensionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookingExtension extends Model
{
    protected $fillable = [
        'booking_id',
        'previous_end_at',
        'new_end_at',
        'extra_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'previous_end_at' => 'datetime',
            'new_end_at' => 'datetime',
            'extra_amount' => 'decimal:2',
            'status' => ExtensionStatus::class,
        ];
    }

    /** @return BelongsTo<Booking, $this> */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
