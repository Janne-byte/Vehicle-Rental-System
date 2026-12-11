<?php

namespace Database\Factories;

use App\Enums\MaintenanceStatus;
use App\Enums\MaintenanceType;
use App\Models\MaintenanceRecord;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaintenanceRecord>
 */
class MaintenanceRecordFactory extends Factory
{
    /**
     * Default: a completed routine service.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $mileage = fake()->numberBetween(10_000, 150_000);

        return [
            'vehicle_id' => Vehicle::factory(),
            'type' => MaintenanceType::Service,
            'description' => 'Routine service: oil, filters and brake check.',
            'cost' => '85000.00',
            'mileage' => $mileage,
            'service_date' => now()->subMonth()->toDateString(),
            'next_service_date' => now()->addMonths(5)->toDateString(),
            'next_service_mileage' => $mileage + 10_000,
            'status' => MaintenanceStatus::Completed,
            'recorded_by' => User::factory()->staff(),
        ];
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MaintenanceStatus::InProgress,
            'service_date' => now()->toDateString(),
        ]);
    }
}
