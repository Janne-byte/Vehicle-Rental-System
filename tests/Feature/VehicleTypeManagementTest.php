<?php

use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleType;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

it('lets admins create a vehicle type with a licence class', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.vehicle-types.store'), [
            'name' => 'Pickup',
            'required_licence_class' => 'B',
            'description' => 'Double-cab pickups',
        ])
        ->assertRedirect(route('admin.vehicle-types.index'));

    expect(VehicleType::where('name', 'Pickup')->value('required_licence_class'))->toBe('B');
});

it('rejects unknown licence classes and duplicate names', function () {
    VehicleType::factory()->create(['name' => 'Car']);

    $this->actingAs($this->admin)
        ->post(route('admin.vehicle-types.store'), [
            'name' => 'Car',
            'required_licence_class' => 'Z',
        ])
        ->assertSessionHasErrors(['name', 'required_licence_class']);
});

it('allows a type to keep its own name when updated', function () {
    $type = VehicleType::factory()->create(['name' => 'Van']);

    $this->actingAs($this->admin)
        ->put(route('admin.vehicle-types.update', $type), [
            'name' => 'Van',
            'required_licence_class' => 'C',
        ])
        ->assertSessionHasNoErrors();

    expect($type->fresh()->required_licence_class)->toBe('C');
});

it('refuses to delete a type that vehicles use', function () {
    $type = VehicleType::factory()->create();
    Vehicle::factory()->for($type)->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.vehicle-types.destroy', $type));

    expect(VehicleType::find($type->id))->not->toBeNull();
});

it('deletes an unused type', function () {
    $type = VehicleType::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.vehicle-types.destroy', $type))
        ->assertRedirect(route('admin.vehicle-types.index'));

    expect(VehicleType::find($type->id))->toBeNull();
});

it('keeps staff out of vehicle type management', function () {
    $this->actingAs(User::factory()->staff()->create())
        ->get(route('admin.vehicle-types.index'))
        ->assertForbidden();
});
