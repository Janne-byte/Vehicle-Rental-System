<?php

use App\Enums\RatePeriod;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\RentalRate;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local'); // the customer seeder writes sample documents
    $this->seed();
});

it('seeds one admin, two branches with staff and five customers', function () {
    expect(Branch::count())->toBe(2)
        ->and(User::where('role', UserRole::Admin)->count())->toBe(1)
        ->and(User::where('role', UserRole::Customer)->count())->toBe(5)
        ->and(Customer::count())->toBe(5);

    Branch::all()->each(function (Branch $branch) {
        expect($branch->users()->where('role', UserRole::Staff)->count())->toBe(2);
    });
});

it('seeds customers covering verified, pending and expired-licence cases', function () {
    expect(Customer::where('verification_status', VerificationStatus::Verified)->count())->toBe(4)
        ->and(Customer::where('verification_status', VerificationStatus::Pending)->count())->toBe(1)
        ->and(Customer::whereDate('licence_expiry', '<', now())->count())->toBe(1);
});

it('seeds the five vehicle types with their licence classes', function () {
    expect(VehicleType::pluck('required_licence_class', 'name')->all())->toEqual([
        'Motorbike' => 'A',
        'Car' => 'B',
        'Van' => 'B',
        'Bus' => 'D',
        'Truck' => 'C',
    ]);
});

it('seeds fifteen vehicles each with an hourly, daily and weekly rate', function () {
    expect(Vehicle::count())->toBe(15)
        ->and(RentalRate::count())->toBe(45);

    Vehicle::with('rentalRates')->get()->each(function (Vehicle $vehicle) {
        expect($vehicle->rentalRates->pluck('rate_period')->all())
            ->toEqualCanonicalizing([RatePeriod::Hourly, RatePeriod::Daily, RatePeriod::Weekly]);
    });

    VehicleType::all()->each(function (VehicleType $type) {
        expect($type->vehicles()->count())->toBeGreaterThan(0);
    });
});

it('stores money as exact decimals', function () {
    $rate = RentalRate::where('rate_period', RatePeriod::Daily)
        ->whereHas('vehicle', fn ($q) => $q->where('registration_number', 'BT 3301'))
        ->firstOrFail();

    expect($rate->amount)->toBe('60000.00')
        ->and($rate->deposit_amount)->toBe('150000.00');
});
