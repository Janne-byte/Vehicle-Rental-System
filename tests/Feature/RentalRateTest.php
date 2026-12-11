<?php

use App\Enums\RatePeriod;
use App\Models\Booking;
use App\Models\RentalRate;
use App\Models\User;
use App\Models\Vehicle;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->vehicle = Vehicle::factory()->create();
});

function ratePayload(array $overrides = []): array
{
    return [
        'rate_period' => 'daily',
        'amount' => '65000.00',
        'deposit_amount' => '150000',
        'late_fee_per_hour' => '8000.50',
        'is_active' => '1',
        ...$overrides,
    ];
}

it('lets admins add a rate with exact money amounts', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.vehicles.rates.store', $this->vehicle), ratePayload())
        ->assertRedirect(route('vehicles.show', $this->vehicle));

    $rate = $this->vehicle->rentalRates()->firstOrFail();

    expect($rate->amount)->toBe('65000.00')
        ->and($rate->deposit_amount)->toBe('150000.00')
        ->and($rate->late_fee_per_hour)->toBe('8000.50')
        ->and($rate->is_active)->toBeTrue();
});

it('keeps only one active rate per period', function () {
    $oldDaily = RentalRate::factory()->for($this->vehicle)->create();
    $hourly = RentalRate::factory()->for($this->vehicle)->hourly()->create();

    $this->actingAs($this->admin)
        ->post(route('admin.vehicles.rates.store', $this->vehicle), ratePayload());

    expect($oldDaily->fresh()->is_active)->toBeFalse()
        ->and($hourly->fresh()->is_active)->toBeTrue()
        ->and($this->vehicle->rentalRates()->where('rate_period', RatePeriod::Daily)->where('is_active', true)->count())->toBe(1);
});

it('saves an unticked active box as inactive', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.vehicles.rates.store', $this->vehicle), ratePayload(['is_active' => null]));

    expect($this->vehicle->rentalRates()->firstOrFail()->is_active)->toBeFalse();
});

it('rejects amounts with more than two decimal places or zero prices', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.vehicles.rates.store', $this->vehicle), ratePayload([
            'amount' => '0',
            'deposit_amount' => '100.123',
        ]))
        ->assertSessionHasErrors(['amount', 'deposit_amount']);
});

it('keeps staff out of rate management', function () {
    $staff = User::factory()->staff($this->vehicle->branch)->create();

    $this->actingAs($staff)
        ->post(route('admin.vehicles.rates.store', $this->vehicle), ratePayload())
        ->assertForbidden();
});

it('refuses to delete a rate that bookings use', function () {
    $booking = Booking::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.rates.destroy', $booking->rental_rate_id));

    expect(RentalRate::find($booking->rental_rate_id))->not->toBeNull();
});

it('deletes an unused rate', function () {
    $rate = RentalRate::factory()->for($this->vehicle)->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.rates.destroy', $rate))
        ->assertRedirect(route('vehicles.show', $this->vehicle));

    expect(RentalRate::find($rate->id))->toBeNull();
});
