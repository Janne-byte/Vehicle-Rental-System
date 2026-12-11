<?php

use App\Enums\VerificationStatus;
use App\Models\Customer;
use App\Models\User;
use App\Notifications\CustomerVerificationDecided;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Notification::fake();
    $this->staff = User::factory()->staff()->create();
});

it('shows staff the queue of customers waiting for verification', function () {
    Customer::factory()->count(2)->create();
    Customer::factory()->verified()->create();

    $this->actingAs($this->staff)
        ->get(route('customers.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('customers/Index')
            ->has('customers.data', 2)
            ->where('filters.status', 'pending')
            ->where('counts.pending', 2)
            ->where('counts.verified', 1));
});

it('shows staff a customer with links to their documents', function () {
    $customer = Customer::factory()->create();

    $this->actingAs($this->staff)
        ->get(route('customers.show', $customer))
        ->assertInertia(fn (Assert $page) => $page
            ->component('customers/Show')
            ->where('documents.id.url', route('customers.documents.show', [$customer, 'id']))
            ->missing('customer.id_image'));
});

it('lets staff verify a customer and tells the customer', function () {
    $customer = Customer::factory()->create();

    $this->actingAs($this->staff)
        ->put(route('customers.verification.update', $customer), ['decision' => 'verified'])
        ->assertRedirect(route('customers.index'));

    expect($customer->fresh())
        ->verification_status->toBe(VerificationStatus::Verified)
        ->verified_by->toBe($this->staff->id)
        ->verified_at->not->toBeNull();

    Notification::assertSentTo($customer->user, CustomerVerificationDecided::class);
});

it('requires a reason to reject a customer and stores it', function () {
    $customer = Customer::factory()->create();

    $this->actingAs($this->staff)
        ->put(route('customers.verification.update', $customer), ['decision' => 'rejected'])
        ->assertSessionHasErrors('rejection_reason');

    $this->actingAs($this->staff)
        ->put(route('customers.verification.update', $customer), [
            'decision' => 'rejected',
            'rejection_reason' => 'The licence has expired.',
        ])
        ->assertSessionHasNoErrors();

    expect($customer->fresh())
        ->verification_status->toBe(VerificationStatus::Rejected)
        ->rejection_reason->toBe('The licence has expired.');

    Notification::assertSentTo($customer->user, CustomerVerificationDecided::class);
});

it('clears an old rejection reason when the customer is verified', function () {
    $customer = Customer::factory()->rejected()->create();

    $this->actingAs($this->staff)
        ->put(route('customers.verification.update', $customer), ['decision' => 'verified']);

    expect($customer->fresh()->rejection_reason)->toBeNull();
});

it('does not accept pending as a decision', function () {
    $customer = Customer::factory()->create();

    $this->actingAs($this->staff)
        ->put(route('customers.verification.update', $customer), ['decision' => 'pending'])
        ->assertSessionHasErrors('decision');
});

it('stops customers verifying anyone', function () {
    $customer = Customer::factory()->create();
    $other = Customer::factory()->create();

    $this->actingAs($other->user)
        ->put(route('customers.verification.update', $customer), ['decision' => 'verified'])
        ->assertForbidden();

    $this->actingAs($customer->user)
        ->put(route('customers.verification.update', $customer), ['decision' => 'verified'])
        ->assertForbidden();

    expect($customer->fresh()->verification_status)->toBe(VerificationStatus::Pending);
});
