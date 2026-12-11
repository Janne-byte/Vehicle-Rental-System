<?php

namespace Database\Factories;

use App\Enums\PenaltyStatus;
use App\Enums\PenaltyType;
use App\Models\Booking;
use App\Models\Penalty;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Penalty>
 */
class PenaltyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'type' => PenaltyType::Damage,
            'amount' => '25000.00',
            'description' => fake()->sentence(6),
            'status' => PenaltyStatus::Unpaid,
            'created_by' => User::factory()->staff(),
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PenaltyStatus::Paid,
        ]);
    }

    public function waived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PenaltyStatus::Waived,
        ]);
    }
}
