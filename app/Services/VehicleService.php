<?php

namespace App\Services;

use App\Exceptions\ModelInUseException;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VehicleService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Vehicle
    {
        return Vehicle::create($data);
    }

    /**
     * Update a vehicle. While a booking holds it (reserved or rented) its status is
     * left alone: only the booking flow may change it (business rule 4).
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Vehicle $vehicle, array $data): Vehicle
    {
        if ($vehicle->status->isHeldByBooking()) {
            unset($data['status']);
        }

        $vehicle->update($data);

        return $vehicle;
    }

    /**
     * Delete a vehicle with no history. Vehicles that have been rented, serviced or
     * tracked must be retired instead so their records stay intact.
     *
     * @throws ModelInUseException
     */
    public function delete(Vehicle $vehicle): void
    {
        $hasHistory = $vehicle->bookings()->exists()
            || $vehicle->maintenanceRecords()->exists()
            || $vehicle->locations()->exists()
            || $vehicle->engineCommands()->exists()
            || $vehicle->trackingAlerts()->exists();

        if ($hasHistory) {
            throw new ModelInUseException('This vehicle has bookings or other history. Set its status to retired instead.');
        }

        $paths = $vehicle->images()->pluck('path')->all();

        // Images and rates are removed by cascading foreign keys.
        DB::transaction(fn () => $vehicle->delete());

        Storage::disk(VehicleImage::DISK)->delete($paths);
    }
}
