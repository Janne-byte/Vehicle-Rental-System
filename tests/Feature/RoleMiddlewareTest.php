<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    Route::middleware(['web', 'auth', 'role:admin'])->get('/_test/admin-only', fn () => 'ok');
    Route::middleware(['web', 'auth', 'role:admin,staff'])->get('/_test/back-office', fn () => 'ok');
});

it('lets admins into admin-only routes', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get('/_test/admin-only')
        ->assertOk();
});

it('blocks staff and customers from admin-only routes', function (string $state) {
    $this->actingAs(User::factory()->{$state}()->create())
        ->get('/_test/admin-only')
        ->assertForbidden();
})->with(['staff', 'customer']);

it('accepts any of several listed roles', function (string $state) {
    $this->actingAs(User::factory()->{$state}()->create())
        ->get('/_test/back-office')
        ->assertOk();
})->with(['admin', 'staff']);

it('blocks customers from back-office routes', function () {
    $this->actingAs(User::factory()->customer()->create())
        ->get('/_test/back-office')
        ->assertForbidden();
});

it('redirects guests to the login page', function () {
    $this->get('/_test/admin-only')->assertRedirect(route('login'));
});

it('logs out suspended users', function () {
    $this->actingAs(User::factory()->admin()->suspended()->create())
        ->get('/_test/admin-only')
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
