<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vehicle;

/**
 * Admins pass every check through Gate::before (AppServiceProvider).
 */
class VehiclePolicy
{
    /** Everyone signed in can browse the fleet. */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Vehicle $vehicle): bool
    {
        return true;
    }

    /** Staff add vehicles to their own branch (checked again on the request). */
    public function create(User $user): bool
    {
        return $user->isStaff() && $user->branch_id !== null;
    }

    public function update(User $user, Vehicle $vehicle): bool
    {
        return $user->worksAtBranch($vehicle->branch_id);
    }

    public function delete(User $user, Vehicle $vehicle): bool
    {
        return $user->worksAtBranch($vehicle->branch_id);
    }

    /** Rental rates are priced centrally by admins. */
    public function manageRates(User $user, Vehicle $vehicle): bool
    {
        return false;
    }
}
