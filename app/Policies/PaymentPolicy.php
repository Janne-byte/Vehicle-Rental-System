<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

/**
 * Admins pass every check through Gate::before (AppServiceProvider).
 */
class PaymentPolicy
{
    public function view(User $user, Payment $payment): bool
    {
        return $user->can('view', $payment->booking);
    }

    /** Staff record cash taken at their branch's counter. */
    public function recordCash(User $user): bool
    {
        return $user->isStaff();
    }

    /** Only admins issue refunds. */
    public function refund(User $user, Payment $payment): bool
    {
        return false;
    }
}
