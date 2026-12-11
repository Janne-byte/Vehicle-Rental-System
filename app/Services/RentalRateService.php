<?php

namespace App\Services;

use App\Exceptions\ModelInUseException;
use App\Models\RentalRate;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;

/**
 * Rental rates. A vehicle has at most one active rate per period (hourly, daily, weekly),
 * so the booking flow always knows which price applies.
 */
class RentalRateService
{
    /**
     * Create a rate, or update $rate when given. Activating a rate deactivates the
     * vehicle's other active rate for the same period.
     *
     * @param  array<string, mixed>  $data
     */
    public function save(Vehicle $vehicle, array $data, ?RentalRate $rate = null): RentalRate
    {
        return DB::transaction(function () use ($vehicle, $data, $rate) {
            // Serialise concurrent rate changes for the same vehicle.
            Vehicle::whereKey($vehicle->id)->lockForUpdate()->first();

            if ($data['is_active'] ?? false) {
                $vehicle->rentalRates()
                    ->where('rate_period', $data['rate_period'])
                    ->where('is_active', true)
                    ->when($rate, fn ($query) => $query->whereKeyNot($rate->id))
                    ->update(['is_active' => false]);
            }

            if ($rate === null) {
                return $vehicle->rentalRates()->create($data);
            }

            $rate->update($data);

            return $rate;
        });
    }

    /**
     * Rates used by bookings are kept for the record; deactivate them instead.
     *
     * @throws ModelInUseException
     */
    public function delete(RentalRate $rate): void
    {
        if ($rate->bookings()->exists()) {
            throw new ModelInUseException('Bookings use this rate. Deactivate it instead of deleting it.');
        }

        $rate->delete();
    }
}
