<?php

namespace App\Policies;

use App\Models\Branch;
use App\Models\User;

/**
 * Admins pass every check through Gate::before (AppServiceProvider),
 * so these methods only describe what staff and customers may do.
 */
class BranchPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Branch $branch): bool
    {
        return $user->worksAtBranch($branch->id);
    }

    /** Only admins manage branches. */
    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Branch $branch): bool
    {
        return false;
    }

    public function delete(User $user, Branch $branch): bool
    {
        return false;
    }
}
