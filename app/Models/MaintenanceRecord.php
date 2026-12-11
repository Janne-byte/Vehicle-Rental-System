<?php

namespace App\Models;

use App\Enums\MaintenanceStatus;
use App\Enums\MaintenanceType;
use Database\Factories\MaintenanceRecordFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRecord extends Model
{
    /** @use HasFactory<MaintenanceRecordFactory> */
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'type',
        'description',
        'cost',
        'mileage',
        'service_date',
        'next_service_date',
        'next_service_mileage',
        'status',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => MaintenanceType::class,
            'cost' => 'decimal:2',
            'mileage' => 'integer',
            'service_date' => 'date:Y-m-d',
            'next_service_date' => 'date:Y-m-d',
            'next_service_mileage' => 'integer',
            'status' => MaintenanceStatus::class,
        ];
    }

    /**
     * Records that keep the vehicle in maintenance status (business rule 4).
     *
     * @param  Builder<MaintenanceRecord>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', [MaintenanceStatus::Scheduled, MaintenanceStatus::InProgress]);
    }

    /** @return BelongsTo<Vehicle, $this> */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** @return BelongsTo<User, $this> */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
