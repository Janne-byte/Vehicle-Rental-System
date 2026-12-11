<?php

use App\Enums\VehicleStatus;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use App\Models\VehicleType;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->branch = Branch::factory()->create();
    $this->otherBranch = Branch::factory()->create();
    $this->staff = User::factory()->staff($this->branch)->create();
    $this->admin = User::factory()->admin()->create();
    $this->type = VehicleType::factory()->create();
});

function vehiclePayload(array $overrides = []): array
{
    return [
        'vehicle_type_id' => VehicleType::first()->id,
        'branch_id' => Branch::first()->id,
        'registration_number' => 'bt  4321',
        'make' => 'Toyota',
        'model' => 'Vitz',
        'year' => 2020,
        'colour' => 'Red',
        'seats' => 5,
        'fuel_type' => 'petrol',
        'transmission' => 'automatic',
        'mileage' => 45000,
        'status' => 'available',
        ...$overrides,
    ];
}

// ---- Listing and branch scoping ------------------------------------------

it('shows staff only the vehicles at their branch', function () {
    Vehicle::factory()->count(2)->for($this->branch)->create();
    Vehicle::factory()->count(3)->for($this->otherBranch)->create();

    $this->actingAs($this->staff)
        ->get(route('vehicles.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('vehicles/Index')
            ->has('vehicles.data', 2));
});

it('shows admins every branch and lets them filter', function () {
    Vehicle::factory()->count(2)->for($this->branch)->create();
    Vehicle::factory()->count(3)->for($this->otherBranch)->create();

    $this->actingAs($this->admin)
        ->get(route('vehicles.index'))
        ->assertInertia(fn (Assert $page) => $page->has('vehicles.data', 5));

    $this->actingAs($this->admin)
        ->get(route('vehicles.index', ['branch_id' => $this->otherBranch->id]))
        ->assertInertia(fn (Assert $page) => $page->has('vehicles.data', 3));
});

it('keeps customers out of fleet management', function () {
    $this->actingAs(User::factory()->customer()->create())
        ->get(route('vehicles.index'))
        ->assertForbidden();
});

// ---- Create and update -----------------------------------------------------

it('puts vehicles that staff add on their own branch, whatever the form says', function () {
    $this->actingAs($this->staff)
        ->post(route('vehicles.store'), vehiclePayload(['branch_id' => $this->otherBranch->id]))
        ->assertSessionHasNoErrors();

    $vehicle = Vehicle::firstOrFail();

    expect($vehicle->branch_id)->toBe($this->branch->id)
        ->and($vehicle->registration_number)->toBe('BT 4321');
});

it('stops staff editing vehicles at other branches', function () {
    $vehicle = Vehicle::factory()->for($this->otherBranch)->create();

    $this->actingAs($this->staff)
        ->put(route('vehicles.update', $vehicle), vehiclePayload())
        ->assertForbidden();
});

it('requires a unique registration number', function () {
    Vehicle::factory()->create(['registration_number' => 'BT 4321']);

    $this->actingAs($this->admin)
        ->post(route('vehicles.store'), vehiclePayload())
        ->assertSessionHasErrors('registration_number');
});

it('does not let anyone set reserved or rented by hand', function () {
    $this->actingAs($this->admin)
        ->post(route('vehicles.store'), vehiclePayload(['status' => 'rented']))
        ->assertSessionHasErrors('status');
});

it('lets staff move a vehicle into maintenance or retire it', function () {
    $vehicle = Vehicle::factory()->for($this->branch)->create();

    $this->actingAs($this->staff)
        ->put(route('vehicles.update', $vehicle), vehiclePayload([
            'registration_number' => $vehicle->registration_number,
            'status' => 'maintenance',
        ]))
        ->assertSessionHasNoErrors();

    expect($vehicle->fresh()->status)->toBe(VehicleStatus::Maintenance);
});

it('keeps the status of a vehicle held by a booking', function () {
    $vehicle = Vehicle::factory()->for($this->branch)->status(VehicleStatus::Reserved)->create();

    $this->actingAs($this->staff)
        ->put(route('vehicles.update', $vehicle), vehiclePayload([
            'registration_number' => $vehicle->registration_number,
            'status' => 'available',
        ]))
        ->assertSessionHasErrors('status');

    expect($vehicle->fresh()->status)->toBe(VehicleStatus::Reserved);
});

// ---- Delete --------------------------------------------------------------

it('refuses to delete a vehicle with bookings', function () {
    $booking = Booking::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('vehicles.destroy', $booking->vehicle));

    expect(Vehicle::find($booking->vehicle_id))->not->toBeNull();
});

it('deletes a vehicle with no history, along with its photos', function () {
    Storage::fake('public');
    $vehicle = Vehicle::factory()->for($this->branch)->create();

    $this->actingAs($this->staff)
        ->post(route('vehicles.images.store', $vehicle), [
            'images' => [UploadedFile::fake()->image('front.jpg')],
        ]);
    $path = $vehicle->images()->value('path');

    $this->actingAs($this->staff)
        ->delete(route('vehicles.destroy', $vehicle))
        ->assertRedirect(route('vehicles.index'));

    expect(Vehicle::find($vehicle->id))->toBeNull();
    Storage::disk('public')->assertMissing($path);
});

// ---- Photos ----------------------------------------------------------------

it('stores uploaded photos and makes the first one the main photo', function () {
    Storage::fake('public');
    $vehicle = Vehicle::factory()->for($this->branch)->create();

    $this->actingAs($this->staff)
        ->post(route('vehicles.images.store', $vehicle), [
            'images' => [
                UploadedFile::fake()->image('front.jpg'),
                UploadedFile::fake()->image('side.png'),
            ],
        ])
        ->assertSessionHasNoErrors();

    $images = $vehicle->images()->orderBy('id')->get();

    expect($images)->toHaveCount(2)
        ->and($images[0]->is_primary)->toBeTrue()
        ->and($images[1]->is_primary)->toBeFalse();

    $images->each(fn (VehicleImage $image) => Storage::disk('public')->assertExists($image->path));
});

it('switches the main photo and promotes another when the main one is deleted', function () {
    Storage::fake('public');
    $vehicle = Vehicle::factory()->for($this->branch)->create();
    $first = VehicleImage::factory()->for($vehicle)->primary()->create();
    $second = VehicleImage::factory()->for($vehicle)->create();

    $this->actingAs($this->staff)
        ->patch(route('vehicles.images.primary', [$vehicle, $second]));

    expect($first->fresh()->is_primary)->toBeFalse()
        ->and($second->fresh()->is_primary)->toBeTrue();

    $this->actingAs($this->staff)
        ->delete(route('vehicles.images.destroy', [$vehicle, $second]));

    expect($first->fresh()->is_primary)->toBeTrue();
});

it('rejects photos that are not images or are too big', function () {
    Storage::fake('public');
    $vehicle = Vehicle::factory()->for($this->branch)->create();

    $this->actingAs($this->staff)
        ->post(route('vehicles.images.store', $vehicle), [
            'images' => [
                UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
                UploadedFile::fake()->image('huge.jpg')->size(6000),
            ],
        ])
        ->assertSessionHasErrors(['images.0', 'images.1']);

    expect($vehicle->images()->count())->toBe(0);
});

it('only accepts a photo id that belongs to the vehicle in the URL', function () {
    $vehicle = Vehicle::factory()->for($this->branch)->create();
    $otherImage = VehicleImage::factory()->create();

    $this->actingAs($this->staff)
        ->delete(route('vehicles.images.destroy', [$vehicle, $otherImage]))
        ->assertNotFound();
});

it('stops staff uploading photos for other branches', function () {
    Storage::fake('public');
    $vehicle = Vehicle::factory()->for($this->otherBranch)->create();

    $this->actingAs($this->staff)
        ->post(route('vehicles.images.store', $vehicle), [
            'images' => [UploadedFile::fake()->image('front.jpg')],
        ])
        ->assertForbidden();
});
