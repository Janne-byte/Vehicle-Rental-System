<?php

namespace Database\Factories;

use App\Enums\FuelType;
use App\Enums\Transmission;
use App\Enums\VehicleStatus;
use App\Models\Branch;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Default: an available saloon car.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        [$make, $model] = fake()->randomElement([
            ['Toyota', 'Corolla'],
            ['Toyota', 'Axio'],
            ['Nissan', 'Note'],
            ['Honda', 'Fit'],
            ['Mazda', 'Demio'],
        ]);

        return [
            'vehicle_type_id' => VehicleType::factory(),
            'branch_id' => Branch::factory(),
            // Malawian plates look like "BT 1234" or "LL 5678".
            'registration_number' => fake()->unique()->bothify(fake()->randomElement(['BT', 'LL', 'MZ', 'ZA']).' ####'),
            'make' => $make,
            'model' => $model,
            'year' => fake()->numberBetween(2012, (int) now()->format('Y')),
            'colour' => fake()->randomElement(['White', 'Silver', 'Black', 'Blue', 'Red', 'Grey']),
            'seats' => 5,
            'fuel_type' => FuelType::Petrol,
            'transmission' => Transmission::Automatic,
            'mileage' => fake()->numberBetween(10_000, 180_000),
            'status' => VehicleStatus::Available,
        ];
    }

    public function status(VehicleStatus $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
        ]);
    }
}
