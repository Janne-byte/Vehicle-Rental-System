<?php

use App\Enums\VerificationStatus;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
    $this->user = User::factory()->customer()->create();
});

function profilePayload(array $overrides = []): array
{
    return [
        'national_id_number' => 'ab12cd34',
        'date_of_birth' => now()->subYears(30)->toDateString(),
        'address' => 'Area 47, Lilongwe',
        'id_image' => UploadedFile::fake()->image('id.jpg'),
        'licence_number' => 'dl123456',
        'licence_class' => 'B',
        'licence_expiry' => now()->addYear()->toDateString(),
        'licence_image' => UploadedFile::fake()->create('licence.pdf', 200, 'application/pdf'),
        ...$overrides,
    ];
}

it('sends customers without a profile from the dashboard to the profile page', function () {
    $this->actingAs($this->user)
        ->get(route('dashboard'))
        ->assertRedirect(route('customer.profile.edit'));
});

it('lets customers with a profile see the dashboard', function () {
    Customer::factory()->for($this->user)->create();

    $this->actingAs($this->user)->get(route('dashboard'))->assertOk();
});

it('stores the profile and documents privately, pending verification', function () {
    $this->actingAs($this->user)
        ->post(route('customer.profile.update'), profilePayload())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('customer.profile.edit'));

    $customer = $this->user->customer()->firstOrFail();

    expect($customer->verification_status)->toBe(VerificationStatus::Pending)
        ->and($customer->national_id_number)->toBe('AB12CD34')
        ->and($customer->licence_number)->toBe('DL123456')
        ->and($customer->id_image)->toStartWith("customers/{$this->user->id}/");

    Storage::disk('local')->assertExists([$customer->id_image, $customer->licence_image]);
});

it('requires customers to be at least 21', function () {
    $this->actingAs($this->user)
        ->post(route('customer.profile.update'), profilePayload([
            'date_of_birth' => now()->subYears(21)->addDay()->toDateString(),
        ]))
        ->assertSessionHasErrors('date_of_birth');

    $this->actingAs($this->user)
        ->post(route('customer.profile.update'), profilePayload([
            'date_of_birth' => now()->subYears(21)->toDateString(),
        ]))
        ->assertSessionHasNoErrors();
});

it('accepts a profile without a licence', function () {
    $this->actingAs($this->user)
        ->post(route('customer.profile.update'), profilePayload([
            'licence_number' => '',
            'licence_class' => '',
            'licence_expiry' => '',
            'licence_image' => null,
        ]))
        ->assertSessionHasNoErrors();

    expect($this->user->customer->hasLicence())->toBeFalse();
});

it('requires all licence details together', function () {
    $this->actingAs($this->user)
        ->post(route('customer.profile.update'), profilePayload([
            'licence_class' => '',
            'licence_expiry' => '',
            'licence_image' => null,
        ]))
        ->assertSessionHasErrors(['licence_class', 'licence_expiry', 'licence_image']);
});

it('rejects an expired licence and an unknown class', function () {
    $this->actingAs($this->user)
        ->post(route('customer.profile.update'), profilePayload([
            'licence_expiry' => now()->subDay()->toDateString(),
            'licence_class' => 'X',
        ]))
        ->assertSessionHasErrors(['licence_expiry', 'licence_class']);
});

it('requires a unique national ID number', function () {
    Customer::factory()->create(['national_id_number' => 'AB12CD34']);

    $this->actingAs($this->user)
        ->post(route('customer.profile.update'), profilePayload())
        ->assertSessionHasErrors('national_id_number');
});

it('sends a rejected profile back to pending when it is resubmitted', function () {
    $customer = Customer::factory()->for($this->user)->rejected()->create();

    $this->actingAs($this->user)
        ->post(route('customer.profile.update'), profilePayload([
            'national_id_number' => $customer->national_id_number,
        ]))
        ->assertSessionHasNoErrors();

    expect($customer->fresh())
        ->verification_status->toBe(VerificationStatus::Pending)
        ->rejection_reason->toBeNull()
        ->verified_by->toBeNull();
});

it('keeps a verified customer verified when only the address changes', function () {
    $customer = Customer::factory()->for($this->user)->verified()->create();

    $this->actingAs($this->user)
        ->post(route('customer.profile.update'), [
            'national_id_number' => $customer->national_id_number,
            'date_of_birth' => $customer->date_of_birth->toDateString(),
            'address' => 'New address, Blantyre',
            'licence_number' => $customer->licence_number,
            'licence_class' => $customer->licence_class,
            'licence_expiry' => $customer->licence_expiry->toDateString(),
        ])
        ->assertSessionHasNoErrors();

    expect($customer->fresh())
        ->address->toBe('New address, Blantyre')
        ->verification_status->toBe(VerificationStatus::Verified);
});

it('asks for re-verification when a verified customer changes their licence', function () {
    $customer = Customer::factory()->for($this->user)->verified()->create();

    $this->actingAs($this->user)
        ->post(route('customer.profile.update'), [
            'national_id_number' => $customer->national_id_number,
            'date_of_birth' => $customer->date_of_birth->toDateString(),
            'address' => $customer->address,
            'licence_number' => 'NEW99999',
            'licence_class' => 'C',
            'licence_expiry' => now()->addYears(3)->toDateString(),
        ])
        ->assertSessionHasNoErrors();

    expect($customer->fresh()->verification_status)->toBe(VerificationStatus::Pending);
});

it('deletes the old ID document when a new one is uploaded', function () {
    $this->actingAs($this->user)->post(route('customer.profile.update'), profilePayload());
    $oldPath = $this->user->customer()->value('id_image');

    // A real second request loads a fresh user; do the same here.
    $this->actingAs($this->user->refresh())->post(route('customer.profile.update'), profilePayload([
        'id_image' => UploadedFile::fake()->image('new-id.jpg'),
        'licence_image' => null,
    ]))->assertSessionHasNoErrors()->assertRedirect(route('customer.profile.edit'));

    $newPath = $this->user->customer()->value('id_image');

    expect($newPath)->not->toBe($oldPath);
    Storage::disk('local')->assertMissing($oldPath);
    Storage::disk('local')->assertExists($newPath);
});

it('is only for customers', function () {
    $this->actingAs(User::factory()->staff()->create())
        ->get(route('customer.profile.edit'))
        ->assertForbidden();
});
