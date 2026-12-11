<?php

use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\RentalRateController;
use App\Http\Controllers\Admin\VehicleTypeController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\CustomerDocumentController;
use App\Http\Controllers\CustomerVerificationController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleImageController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')
        ->middleware('customer.profile')
        ->name('dashboard');

    // ---- Customers: their own rental profile ---------------------------
    Route::middleware('role:customer')->prefix('my')->name('customer.')->group(function () {
        Route::get('profile', [CustomerProfileController::class, 'edit'])->name('profile.edit');
        // POST rather than PUT: the form uploads files.
        Route::post('profile', [CustomerProfileController::class, 'update'])->name('profile.update');
    });

    // ID and licence documents: the customer themself or staff (checked by CustomerPolicy).
    Route::get('customers/{customer}/documents/{document}', CustomerDocumentController::class)
        ->whereIn('document', ['id', 'licence'])
        ->name('customers.documents.show');

    // ---- Back office: admin and staff ------------------------------------
    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('vehicles', VehicleController::class);

        Route::scopeBindings()->group(function () {
            Route::post('vehicles/{vehicle}/images', [VehicleImageController::class, 'store'])
                ->name('vehicles.images.store');
            Route::patch('vehicles/{vehicle}/images/{image}/primary', [VehicleImageController::class, 'makePrimary'])
                ->name('vehicles.images.primary');
            Route::delete('vehicles/{vehicle}/images/{image}', [VehicleImageController::class, 'destroy'])
                ->name('vehicles.images.destroy');
        });

        Route::get('customers', [CustomerVerificationController::class, 'index'])->name('customers.index');
        Route::get('customers/{customer}', [CustomerVerificationController::class, 'show'])->name('customers.show');
        Route::put('customers/{customer}/verification', [CustomerVerificationController::class, 'update'])
            ->name('customers.verification.update');
    });

    // ---- Admin only --------------------------------------------------------
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('branches', BranchController::class)->except('show');
        Route::resource('vehicle-types', VehicleTypeController::class)->except('show');
        Route::resource('vehicles.rates', RentalRateController::class)
            ->except(['index', 'show'])
            ->shallow();
    });
});

require __DIR__.'/settings.php';
