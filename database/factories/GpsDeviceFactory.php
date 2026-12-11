<?php

namespace Database\Factories;

use App\Enums\GpsDeviceStatus;
use App\Models\GpsDevice;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GpsDevice>
 */
class GpsDeviceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vehicle_id' => Vehicle::factory(),
            'imei' => fake()->unique()->numerify('35########'.'#####'),
            'model' => fake()->randomElement(['Teltonika FMB920', 'Teltonika FMC130', 'Concox GT06N']),
            'sim_number' => fake()->unique()->numerify('+26599#######'),
            'traccar_device_id' => null,
            'status' => GpsDeviceStatus::Active,
            'last_seen_at' => null,
            'installed_at' => now()->subMonths(3)->toDateString(),
        ];
    }

    public function unassigned(): static
    {
        return $this->state(fn (array $attributes) => [
            'vehicle_id' => null,
        ]);
    }
}
