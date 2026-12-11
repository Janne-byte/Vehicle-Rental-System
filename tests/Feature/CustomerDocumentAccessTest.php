<?php

use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
    Storage::disk('local')->put('customers/1/id.jpg', 'fake image bytes');

    $this->customer = Customer::factory()->create(['id_image' => 'customers/1/id.jpg']);
    $this->url = route('customers.documents.show', [$this->customer, 'id']);
});

it('lets the customer view their own document', function () {
    $this->actingAs($this->customer->user)
        ->get($this->url)
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff');
});

it('lets staff and admins view a customer document', function (string $role) {
    $this->actingAs(User::factory()->{$role}()->create())
        ->get($this->url)
        ->assertOk();
})->with(['staff', 'admin']);

it('hides documents from other customers', function () {
    $this->actingAs(Customer::factory()->create()->user)
        ->get($this->url)
        ->assertForbidden();
});

it('sends guests to the login page', function () {
    $this->get($this->url)->assertRedirect(route('login'));
});

it('returns not found for a missing document', function () {
    $this->actingAs(User::factory()->staff()->create())
        ->get(route('customers.documents.show', [$this->customer, 'licence']))
        ->assertNotFound();
});

it('keeps documents off the public disk', function () {
    expect(Customer::DOCUMENT_DISK)->toBe('local')
        ->and(config('filesystems.disks.local.serve'))->not->toBeTrue();
});
