<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\RentalRate;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Builds a consistent booking: the rate belongs to the vehicle, and both
 * branches default to the vehicle's branch. Amounts assume a 2-day daily rate.
 *
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = now()->addDay()->startOfHour();

        return [
            'booking_number' => 'BK-'.strtoupper(Str::random(10)),
            'customer_id' => Customer::factory()->verified(),
            'vehicle_id' => Vehicle::factory(),
            'rental_rate_id' => fn (array $attributes) => RentalRate::factory()->create([
                'vehicle_id' => $attributes['vehicle_id'],
            ])->id,
            'pickup_branch_id' => fn (array $attributes) => Vehicle::find($attributes['vehicle_id'])->branch_id,
            'return_branch_id' => fn (array $attributes) => $attributes['pickup_branch_id'],
            'start_at' => $start,
            'end_at' => $start->addDays(2),
            'picked_up_at' => null,
            'returned_at' => null,
            'rental_amount' => '120000.00',
            'deposit_amount' => '100000.00',
            'total_amount' => '220000.00',
            'status' => BookingStatus::PendingPayment,
            'cancellation_reason' => null,
            'created_by' => null,
        ];
    }

    public function status(BookingStatus $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
        ]);
    }

    public function confirmed(): static
    {
        return $this->status(BookingStatus::Confirmed);
    }

    /**
     * Book the given period.
     */
    public function between(\DateTimeInterface $start, \DateTimeInterface $end): static
    {
        return $this->state(fn (array $attributes) => [
            'start_at' => $start,
            'end_at' => $end,
        ]);
    }
}
