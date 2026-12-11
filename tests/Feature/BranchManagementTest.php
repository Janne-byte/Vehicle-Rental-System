<?php

use App\Models\Branch;
use App\Models\User;
use App\Models\Vehicle;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

it('lets admins list branches', function () {
    Branch::factory()->count(3)->create();

    $this->actingAs($this->admin)
        ->get(route('admin.branches.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/branches/Index')
            ->has('branches.data', 3));
});

it('lets admins create and update a branch', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.branches.store'), [
            'name' => 'Mzuzu Depot',
            'address' => 'M1 Road',
            'city' => 'Mzuzu',
            'phone' => '+265 1 310 000',
            'latitude' => '-11.4656',
            'longitude' => '34.0207',
        ])
        ->assertRedirect(route('admin.branches.index'));

    $branch = Branch::where('name', 'Mzuzu Depot')->firstOrFail();
    expect($branch->latitude)->toBe('-11.4656000');

    $this->actingAs($this->admin)
        ->put(route('admin.branches.update', $branch), [
            'name' => 'Mzuzu City',
            'address' => 'M1 Road',
            'city' => 'Mzuzu',
            'phone' => '+265 1 310 000',
            // The form always sends these; empty means "clear".
            'latitude' => '',
            'longitude' => '',
        ])
        ->assertRedirect(route('admin.branches.index'));

    expect($branch->fresh())
        ->name->toBe('Mzuzu City')
        ->latitude->toBeNull();
});

it('validates branch details', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.branches.store'), ['name' => '', 'latitude' => '200'])
        ->assertSessionHasErrors(['name', 'address', 'city', 'phone', 'latitude']);
});

it('keeps staff and customers out of branch management', function (string $role) {
    $this->actingAs(User::factory()->{$role}()->create())
        ->get(route('admin.branches.index'))
        ->assertForbidden();

    $this->actingAs(User::factory()->{$role}()->create())
        ->post(route('admin.branches.store'), [])
        ->assertForbidden();
})->with(['staff', 'customer']);

it('deletes an empty branch', function () {
    $branch = Branch::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.branches.destroy', $branch))
        ->assertRedirect(route('admin.branches.index'));

    expect(Branch::find($branch->id))->toBeNull();
});

it('refuses to delete a branch that still has staff or vehicles', function (string $what) {
    $branch = Branch::factory()->create();

    $what === 'staff'
        ? User::factory()->staff($branch)->create()
        : Vehicle::factory()->for($branch)->create();

    $this->actingAs($this->admin)
        ->from(route('admin.branches.index'))
        ->delete(route('admin.branches.destroy', $branch))
        ->assertRedirect(route('admin.branches.index'));

    expect(Branch::find($branch->id))->not->toBeNull();
})->with(['staff', 'vehicles']);
