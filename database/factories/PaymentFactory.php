<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Default: a pending mobile money payment for a booking's rental.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'booking_extension_id' => null,
            'penalty_id' => null,
            'payment_type' => PaymentType::Rental,
            'amount' => '120000.00',
            'currency' => config('rental.currency'),
            'method' => PaymentMethod::AirtelMoney,
            'phone_number' => fake()->numerify('+26599#######'),
            'gateway' => 'fake',
            'gateway_reference' => fake()->unique()->uuid(),
            'status' => PaymentStatus::Pending,
            'paid_at' => null,
            'gateway_response' => null,
        ];
    }

    public function successful(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PaymentStatus::Successful,
            'paid_at' => now(),
        ]);
    }

    public function cash(): static
    {
        return $this->state(fn (array $attributes) => [
            'method' => PaymentMethod::Cash,
            'phone_number' => null,
            'gateway' => 'cash',
            'gateway_reference' => null,
        ]);
    }
}
