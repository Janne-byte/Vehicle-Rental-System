<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\ModelInUseException;
use App\Http\Controllers\Controller;
use App\Http\Requests\VehicleTypeRequest;
use App\Models\VehicleType;
use App\Services\VehicleTypeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class VehicleTypeController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', VehicleType::class);

        return Inertia::render('admin/vehicle-types/Index', [
            'vehicleTypes' => VehicleType::withCount('vehicles')->orderBy('name')->get(),
            'licenceClasses' => config('rental.licence_classes'),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', VehicleType::class);

        return Inertia::render('admin/vehicle-types/Form', [
            'vehicleType' => null,
            'licenceClasses' => $this->licenceClassOptions(),
        ]);
    }

    public function store(VehicleTypeRequest $request): RedirectResponse
    {
        $vehicleType = VehicleType::create($request->validated());

        $this->toast("Vehicle type {$vehicleType->name} created.");

        return to_route('admin.vehicle-types.index');
    }

    public function edit(VehicleType $vehicleType): Response
    {
        Gate::authorize('update', $vehicleType);

        return Inertia::render('admin/vehicle-types/Form', [
            'vehicleType' => $vehicleType,
            'licenceClasses' => $this->licenceClassOptions(),
        ]);
    }

    public function update(VehicleTypeRequest $request, VehicleType $vehicleType): RedirectResponse
    {
        $vehicleType->update($request->validated());

        $this->toast("Vehicle type {$vehicleType->name} updated.");

        return to_route('admin.vehicle-types.index');
    }

    public function destroy(VehicleType $vehicleType, VehicleTypeService $vehicleTypes): RedirectResponse
    {
        Gate::authorize('delete', $vehicleType);

        try {
            $vehicleTypes->delete($vehicleType);
        } catch (ModelInUseException $e) {
            $this->toast($e->getMessage(), 'error');

            return back();
        }

        $this->toast("Vehicle type {$vehicleType->name} deleted.");

        return to_route('admin.vehicle-types.index');
    }
}
