<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RatePeriod;
use App\Exceptions\ModelInUseException;
use App\Http\Controllers\Controller;
use App\Http\Requests\RentalRateRequest;
use App\Models\RentalRate;
use App\Models\Vehicle;
use App\Services\RentalRateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Rates are managed from a vehicle's page (shallow nested resource).
 */
class RentalRateController extends Controller
{
    public function create(Vehicle $vehicle): Response
    {
        Gate::authorize('manageRates', $vehicle);

        return $this->form($vehicle, null);
    }

    public function store(RentalRateRequest $request, Vehicle $vehicle, RentalRateService $rates): RedirectResponse
    {
        $rates->save($vehicle, $request->validated());

        $this->toast('Rate added.');

        return to_route('vehicles.show', $vehicle);
    }

    public function edit(RentalRate $rate): Response
    {
        Gate::authorize('manageRates', $rate->vehicle);

        return $this->form($rate->vehicle, $rate);
    }

    public function update(RentalRateRequest $request, RentalRate $rate, RentalRateService $rates): RedirectResponse
    {
        $rates->save($rate->vehicle, $request->validated(), $rate);

        $this->toast('Rate updated.');

        return to_route('vehicles.show', $rate->vehicle_id);
    }

    public function destroy(RentalRate $rate, RentalRateService $rates): RedirectResponse
    {
        Gate::authorize('manageRates', $rate->vehicle);

        try {
            $rates->delete($rate);
        } catch (ModelInUseException $e) {
            $this->toast($e->getMessage(), 'error');

            return back();
        }

        $this->toast('Rate deleted.');

        return to_route('vehicles.show', $rate->vehicle_id);
    }

    private function form(Vehicle $vehicle, ?RentalRate $rate): Response
    {
        return Inertia::render('admin/rates/Form', [
            'vehicle' => $vehicle->only(['id', 'registration_number', 'make', 'model']),
            'rate' => $rate,
            'periods' => $this->enumOptions(RatePeriod::class),
            'currency' => config('rental.currency'),
        ]);
    }
}
