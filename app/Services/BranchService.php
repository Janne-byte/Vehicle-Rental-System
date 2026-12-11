<?php

namespace App\Services;

use App\Exceptions\ModelInUseException;
use App\Models\Branch;

class BranchService
{
    /**
     * Delete a branch that has no staff, vehicles or bookings.
     * (users.branch_id is nullOnDelete, so without this check staff would silently lose their branch.)
     *
     * @throws ModelInUseException
     */
    public function delete(Branch $branch): void
    {
        if ($branch->users()->exists()) {
            throw new ModelInUseException('This branch still has staff. Move them to another branch first.');
        }

        if ($branch->vehicles()->exists()) {
            throw new ModelInUseException('This branch still has vehicles. Move or delete them first.');
        }

        if ($branch->pickupBookings()->exists() || $branch->returnBookings()->exists()) {
            throw new ModelInUseException('This branch has bookings on record and cannot be deleted.');
        }

        $branch->delete();
    }
}
