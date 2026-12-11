<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VehicleType;

/**
 * Only admins manage vehicle types; they pass through Gate::before.
 */
class VehicleTypePolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, VehicleType $vehicleType): bool
    {
        return false;
    }

    public function delete(User $user, VehicleType $vehicleType): bool
    {
        return false;
    }
}
