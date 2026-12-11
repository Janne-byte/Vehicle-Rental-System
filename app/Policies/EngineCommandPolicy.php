<?php

namespace App\Policies;

use App\Models\User;

/**
 * Business rule 8: only admins may immobilise or restore a vehicle.
 * Admins are allowed through Gate::before, so every method here returns false.
 */
class EngineCommandPolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }
}
