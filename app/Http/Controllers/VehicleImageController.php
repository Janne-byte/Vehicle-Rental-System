<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehicleImageRequest;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use App\Services\VehicleImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

/**
 * Routes use scoped bindings, so {image} must belong to {vehicle}.
 */
class VehicleImageController extends Controller
{
    public function store(StoreVehicleImageRequest $request, Vehicle $vehicle, VehicleImageService $images): RedirectResponse
    {
        $files = $request->file('images');
        $images->store($vehicle, $files);

        $this->toast(count($files) === 1 ? 'Photo uploaded.' : count($files).' photos uploaded.');

        return back();
    }

    public function makePrimary(Vehicle $vehicle, VehicleImage $image, VehicleImageService $images): RedirectResponse
    {
        Gate::authorize('update', $vehicle);

        $images->makePrimary($image);

        $this->toast('Main photo changed.');

        return back();
    }

    public function destroy(Vehicle $vehicle, VehicleImage $image, VehicleImageService $images): RedirectResponse
    {
        Gate::authorize('update', $vehicle);

        $images->delete($image);

        $this->toast('Photo deleted.');

        return back();
    }
}
