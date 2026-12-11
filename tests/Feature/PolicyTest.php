<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\EngineCommand;
use App\Models\User;
use App\Models\Vehicle;

it('lets admins do everything', function () {
    $admin = User::factory()->admin()->create();
    $vehicle = Vehicle::factory()->create();

    expect($admin->can('update', $vehicle))->toBeTrue()
        ->and($admin->can('create', Branch::class))->toBeTrue()
        ->and($admin->can('create', EngineCommand::class))->toBeTrue();
});

it('limits staff to vehicles at their own branch', function () {
    $branch = Branch::factory()->create();
    $staff = User::factory()->staff($branch)->create();

    $own = Vehicle::factory()->for($branch)->create();
    $other = Vehicle::factory()->create();

    expect($staff->can('update', $own))->toBeTrue()
        ->and($staff->can('update', $other))->toBeFalse()
        ->and($staff->can('create', Branch::class))->toBeFalse();
});

it('only lets admins send engine commands', function () {
    expect(User::factory()->staff()->create()->can('create', EngineCommand::class))->toBeFalse()
        ->and(User::factory()->customer()->create()->can('create', EngineCommand::class))->toBeFalse();
});

it('lets customers see only their own bookings', function () {
    $booking = Booking::factory()->create();
    $owner = $booking->customer->user;
    $stranger = Booking::factory()->create()->customer->user;

    expect($owner->can('view', $booking))->toBeTrue()
        ->and($stranger->can('view', $booking))->toBeFalse();
});

it('lets customers cancel only unpaid bookings', function () {
    $booking = Booking::factory()->create();
    $owner = $booking->customer->user;

    expect($owner->can('cancel', $booking))->toBeTrue();

    $booking->update(['status' => BookingStatus::Confirmed]);

    expect($owner->can('cancel', $booking->fresh()))->toBeFalse();
});

it('lets staff inspect bookings at their branch only', function () {
    $booking = Booking::factory()->create();
    $branchStaff = User::factory()->staff($booking->pickupBranch)->create();
    $otherStaff = User::factory()->staff()->create();

    expect($branchStaff->can('inspect', $booking))->toBeTrue()
        ->and($otherStaff->can('inspect', $booking))->toBeFalse();
});
