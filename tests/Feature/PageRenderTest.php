<?php

use App\Models\Branch;
use App\Models\Customer;
use App\Models\RentalRate;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use App\Models\VehicleType;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * Smoke test: every Phase 2 screen renders for the role that uses it.
 */

it('renders the admin screens', function (string $routeName, Closure $params, string $component) {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route($routeName, $params()))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component($component));
})->with([
    'branch list' => ['admin.branches.index', fn () => [], 'admin/branches/Index'],
    'new branch' => ['admin.branches.create', fn () => [], 'admin/branches/Form'],
    'edit branch' => ['admin.branches.edit', fn () => [Branch::factory()->create()], 'admin/branches/Form'],
    'type list' => ['admin.vehicle-types.index', fn () => [], 'admin/vehicle-types/Index'],
    'new type' => ['admin.vehicle-types.create', fn () => [], 'admin/vehicle-types/Form'],
    'edit type' => ['admin.vehicle-types.edit', fn () => [VehicleType::factory()->create()], 'admin/vehicle-types/Form'],
    'new rate' => ['admin.vehicles.rates.create', fn () => [Vehicle::factory()->create()], 'admin/rates/Form'],
    'edit rate' => ['admin.rates.edit', fn () => [RentalRate::factory()->create()], 'admin/rates/Form'],
    'vehicle list' => ['vehicles.index', fn () => [], 'vehicles/Index'],
    'new vehicle' => ['vehicles.create', fn () => [], 'vehicles/Form'],
]);

it('renders the vehicle screens for staff at the branch', function () {
    $branch = Branch::factory()->create();
    $staff = User::factory()->staff($branch)->create();
    $vehicle = Vehicle::factory()->for($branch)->create();
    RentalRate::factory()->for($vehicle)->create();
    VehicleImage::factory()->for($vehicle)->primary()->create();

    $this->actingAs($staff)
        ->get(route('vehicles.show', $vehicle))
        ->assertInertia(fn (Assert $page) => $page
            ->component('vehicles/Show')
            ->has('vehicle.images', 1)
            ->has('vehicle.rental_rates', 1)
            ->where('can.update', true)
            ->where('can.manageRates', false));

    $this->actingAs($staff)
        ->get(route('vehicles.edit', $vehicle))
        ->assertInertia(fn (Assert $page) => $page
            ->component('vehicles/Form')
            ->where('branches', []));
});

it('renders the customer profile page before and after it is completed', function () {
    $user = User::factory()->customer()->create();

    $this->actingAs($user)
        ->get(route('customer.profile.edit'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('customer/Profile')
            ->where('customer', null)
            ->where('minimumAge', 21));

    $customer = Customer::factory()->for($user)->create();

    $this->actingAs($user->refresh())
        ->get(route('customer.profile.edit'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('customer.id', $customer->id)
            ->where('customer.date_of_birth', $customer->date_of_birth->toDateString())
            ->missing('customer.id_image'));
});
