<?php

namespace Database\Factories;

use App\Enums\RatePeriod;
use App\Models\RentalRate;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Money values are produced as strings so no floats are involved.
 *
 * @extends Factory<RentalRate>
 */
class RentalRateFactory extends Factory
{
    /**
     * Default: an active daily rate.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vehicle_id' => Vehicle::factory(),
            'rate_period' => RatePeriod::Daily,
            'amount' => '60000.00',
            'deposit_amount' => '100000.00',
            'late_fee_per_hour' => '5000.00',
            'is_active' => true,
        ];
    }

    public function hourly(): static
    {
        return $this->state(fn (array $attributes) => [
            'rate_period' => RatePeriod::Hourly,
            'amount' => '8000.00',
        ]);
    }

    public function weekly(): static
    {
        return $this->state(fn (array $attributes) => [
            'rate_period' => RatePeriod::Weekly,
            'amount' => '360000.00',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
