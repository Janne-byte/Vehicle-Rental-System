<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

/**
 * Admins pass every check through Gate::before (AppServiceProvider).
 */
class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Customer $customer): bool
    {
        return $user->isStaff() || $customer->user_id === $user->id;
    }

    /** A customer creates their own profile once. */
    public function create(User $user): bool
    {
        return $user->isCustomer() && $user->customer()->doesntExist();
    }

    public function update(User $user, Customer $customer): bool
    {
        return $customer->user_id === $user->id;
    }

    /** Staff verify or reject a customer's documents. */
    public function verify(User $user, Customer $customer): bool
    {
        return $user->isStaff();
    }
}
