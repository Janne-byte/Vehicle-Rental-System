<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    /**
     * Statuses that hold a vehicle and block overlapping bookings (business rule 2).
     */
    public const BLOCKING_STATUSES = [
        BookingStatus::Confirmed,
        BookingStatus::Active,
        BookingStatus::Overdue,
    ];

    protected $fillable = [
        'booking_number',
        'customer_id',
        'vehicle_id',
        'rental_rate_id',
        'pickup_branch_id',
        'return_branch_id',
        'start_at',
        'end_at',
        'picked_up_at',
        'returned_at',
        'rental_amount',
        'deposit_amount',
        'total_amount',
        'status',
        'cancellation_reason',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'picked_up_at' => 'datetime',
            'returned_at' => 'datetime',
            'rental_amount' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'status' => BookingStatus::class,
        ];
    }

    // ---- Scopes -------------------------------------------------------

    /**
     * Bookings that hold their vehicle (confirmed, active or overdue).
     *
     * @param  Builder<Booking>  $query
     */
    public function scopeBlocking(Builder $query): void
    {
        $query->whereIn('status', self::BLOCKING_STATUSES);
    }

    /**
     * Bookings whose period overlaps [$start, $end).
     *
     * @param  Builder<Booking>  $query
     */
    public function scopeOverlapping(Builder $query, \DateTimeInterface $start, \DateTimeInterface $end): void
    {
        $query->where('start_at', '<', $end)->where('end_at', '>', $start);
    }

    // ---- Relationships ------------------------------------------------

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** @return BelongsTo<Vehicle, $this> */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** @return BelongsTo<RentalRate, $this> */
    public function rentalRate(): BelongsTo
    {
        return $this->belongsTo(RentalRate::class);
    }

    /** @return BelongsTo<Branch, $this> */
    public function pickupBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'pickup_branch_id');
    }

    /** @return BelongsTo<Branch, $this> */
    public function returnBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'return_branch_id');
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<VehicleInspection, $this> */
    public function inspections(): HasMany
    {
        return $this->hasMany(VehicleInspection::class);
    }

    /** @return HasOne<VehicleInspection, $this> */
    public function pickupInspection(): HasOne
    {
        return $this->hasOne(VehicleInspection::class)->where('type', 'pickup');
    }

    /** @return HasOne<VehicleInspection, $this> */
    public function returnInspection(): HasOne
    {
        return $this->hasOne(VehicleInspection::class)->where('type', 'return');
    }

    /** @return HasMany<BookingExtension, $this> */
    public function extensions(): HasMany
    {
        return $this->hasMany(BookingExtension::class);
    }

    /** @return HasMany<Penalty, $this> */
    public function penalties(): HasMany
    {
        return $this->hasMany(Penalty::class);
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** @return HasMany<VehicleLocation, $this> */
    public function locations(): HasMany
    {
        return $this->hasMany(VehicleLocation::class);
    }

    /** @return HasMany<TrackingAlert, $this> */
    public function trackingAlerts(): HasMany
    {
        return $this->hasMany(TrackingAlert::class);
    }
}
