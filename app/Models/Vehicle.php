<?php

namespace App\Models;

use App\Enums\FuelType;
use App\Enums\Transmission;
use App\Enums\VehicleStatus;
use Database\Factories\VehicleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Vehicle extends Model
{
    /** @use HasFactory<VehicleFactory> */
    use HasFactory;

    protected $fillable = [
        'vehicle_type_id',
        'branch_id',
        'registration_number',
        'make',
        'model',
        'year',
        'colour',
        'seats',
        'fuel_type',
        'transmission',
        'mileage',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'seats' => 'integer',
            'mileage' => 'integer',
            'fuel_type' => FuelType::class,
            'transmission' => Transmission::class,
            'status' => VehicleStatus::class,
        ];
    }

    /** @return BelongsTo<VehicleType, $this> */
    public function vehicleType(): BelongsTo
    {
        return $this->belongsTo(VehicleType::class);
    }

    /** @return BelongsTo<Branch, $this> */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /** @return HasMany<RentalRate, $this> */
    public function rentalRates(): HasMany
    {
        return $this->hasMany(RentalRate::class);
    }

    /** @return HasMany<VehicleImage, $this> */
    public function images(): HasMany
    {
        return $this->hasMany(VehicleImage::class);
    }

    /** @return HasOne<VehicleImage, $this> */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(VehicleImage::class)->where('is_primary', true);
    }

    /** @return HasMany<Booking, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** @return HasOne<GpsDevice, $this> */
    public function gpsDevice(): HasOne
    {
        return $this->hasOne(GpsDevice::class);
    }

    /** @return HasMany<VehicleLocation, $this> */
    public function locations(): HasMany
    {
        return $this->hasMany(VehicleLocation::class);
    }

    /** @return HasOne<VehicleLocation, $this> */
    public function latestLocation(): HasOne
    {
        return $this->hasOne(VehicleLocation::class)->latestOfMany('recorded_at');
    }

    /** @return HasMany<EngineCommand, $this> */
    public function engineCommands(): HasMany
    {
        return $this->hasMany(EngineCommand::class);
    }

    /** @return HasMany<TrackingAlert, $this> */
    public function trackingAlerts(): HasMany
    {
        return $this->hasMany(TrackingAlert::class);
    }

    /** @return HasMany<MaintenanceRecord, $this> */
    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }
}
