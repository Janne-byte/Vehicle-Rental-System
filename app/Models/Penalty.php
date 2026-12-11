<?php

namespace App\Models;

use App\Enums\PenaltyStatus;
use App\Enums\PenaltyType;
use Database\Factories\PenaltyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penalty extends Model
{
    /** @use HasFactory<PenaltyFactory> */
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'type',
        'amount',
        'description',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => PenaltyType::class,
            'amount' => 'decimal:2',
            'status' => PenaltyStatus::class,
        ];
    }

    /** @return BelongsTo<Booking, $this> */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
