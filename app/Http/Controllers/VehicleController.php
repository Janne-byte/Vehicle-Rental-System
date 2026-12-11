<?php

namespace App\Http\Controllers;

use App\Enums\FuelType;
use App\Enums\Transmission;
use App\Enums\VehicleStatus;
use App\Exceptions\ModelInUseException;
use App\Http\Requests\VehicleRequest;
use App\Models\Branch;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleType;
use App\Services\VehicleImageService;
use App\Services\VehicleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Back-office fleet management. Admins see every branch; staff see and manage only their own.
 */
class VehicleController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Vehicle::class);

        $user = $request->user();
        $filters = [
            'search' => $request->string('search')->trim()->value(),
            'vehicle_type_id' => $request->integer('vehicle_type_id') ?: null,
            'branch_id' => $user->isAdmin() ? ($request->integer('branch_id') ?: null) : $user->branch_id,
            'status' => VehicleStatus::tryFrom($request->string('status')->value())?->value,
        ];

        $vehicles = Vehicle::query()
            ->with(['vehicleType:id,name', 'branch:id,name', 'primaryImage'])
            // Staff are always limited to their own branch (none if they have no branch).
            ->when(! $user->isAdmin(), fn ($query) => $query->where('branch_id', $user->branch_id ?? 0))
            ->when($user->isAdmin() && $filters['branch_id'], fn ($query) => $query->where('branch_id', $filters['branch_id']))
            ->when($filters['vehicle_type_id'], fn ($query, $id) => $query->where('vehicle_type_id', $id))
            ->when($filters['status'], fn ($query, $status) => $query->where('status', $status))
            ->when($filters['search'], fn ($query, $search) => $query->where(fn ($q) => $q
                ->where('registration_number', 'like', "%{$search}%")
                ->orWhere('make', 'like', "%{$search}%")
                ->orWhere('model', 'like', "%{$search}%")))
            ->orderBy('registration_number')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('vehicles/Index', [
            'vehicles' => $vehicles,
            'filters' => $filters,
            'vehicleTypes' => VehicleType::orderBy('name')->get(['id', 'name']),
            'branches' => $user->isAdmin() ? Branch::orderBy('name')->get(['id', 'name']) : [],
            'statuses' => $this->vehicleStatusOptions(),
            'can' => ['create' => $user->can('create', Vehicle::class)],
        ]);
    }

    public function create(Request $request): Response
    {
        Gate::authorize('create', Vehicle::class);

        return Inertia::render('vehicles/Form', [
            'vehicle' => null,
            ...$this->formOptions($request->user(), null),
        ]);
    }

    public function store(VehicleRequest $request, VehicleService $vehicles): RedirectResponse
    {
        $vehicle = $vehicles->create($request->validated());

        $this->toast("Vehicle {$vehicle->registration_number} added. Now add photos and rates.");

        return to_route('vehicles.show', $vehicle);
    }

    public function show(Request $request, Vehicle $vehicle): Response
    {
        Gate::authorize('view', $vehicle);

        $vehicle->load([
            'vehicleType:id,name,required_licence_class',
            'branch:id,name,city',
            'images' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('id'),
            'rentalRates' => fn ($query) => $query
                ->orderByDesc('is_active')
                ->orderByRaw("FIELD(rate_period, 'hourly', 'daily', 'weekly')"),
        ]);

        $user = $request->user();

        return Inertia::render('vehicles/Show', [
            'vehicle' => $vehicle,
            'maxImages' => VehicleImageService::MAX_IMAGES_PER_VEHICLE,
            'currency' => config('rental.currency'),
            'can' => [
                'update' => $user->can('update', $vehicle),
                'delete' => $user->can('delete', $vehicle),
                'manageRates' => $user->can('manageRates', $vehicle),
            ],
        ]);
    }

    public function edit(Request $request, Vehicle $vehicle): Response
    {
        Gate::authorize('update', $vehicle);

        return Inertia::render('vehicles/Form', [
            'vehicle' => $vehicle,
            ...$this->formOptions($request->user(), $vehicle),
        ]);
    }

    public function update(VehicleRequest $request, Vehicle $vehicle, VehicleService $vehicles): RedirectResponse
    {
        $vehicles->update($vehicle, $request->validated());

        $this->toast("Vehicle {$vehicle->registration_number} updated.");

        return to_route('vehicles.show', $vehicle);
    }

    public function destroy(Vehicle $vehicle, VehicleService $vehicles): RedirectResponse
    {
        Gate::authorize('delete', $vehicle);

        try {
            $vehicles->delete($vehicle);
        } catch (ModelInUseException $e) {
            $this->toast($e->getMessage(), 'error');

            return back();
        }

        $this->toast("Vehicle {$vehicle->registration_number} deleted.");

        return to_route('vehicles.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(User $user, ?Vehicle $vehicle): array
    {
        $statusLocked = $vehicle?->status->isHeldByBooking() ?? false;

        return [
            'vehicleTypes' => VehicleType::orderBy('name')->get(['id', 'name']),
            // Staff can only use their own branch, so they don't get a choice.
            'branches' => $user->isAdmin() ? Branch::orderBy('name')->get(['id', 'name']) : [],
            'fuelTypes' => $this->enumOptions(FuelType::class),
            'transmissions' => $this->enumOptions(Transmission::class),
            'statuses' => $statusLocked
                ? $this->enumOptions([$vehicle->status])
                : $this->enumOptions(VehicleStatus::manual()),
            'statusLocked' => $statusLocked,
        ];
    }
}
