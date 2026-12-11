<?php

namespace App\Actions\Customers;

use App\Enums\VerificationStatus;
use App\Models\Customer;
use App\Models\User;
use App\Notifications\CustomerVerificationDecided;
use InvalidArgumentException;

/**
 * Records a staff member's verification decision and tells the customer.
 */
class VerifyCustomer
{
    public function handle(Customer $customer, User $staff, VerificationStatus $decision, ?string $reason = null): Customer
    {
        if ($decision === VerificationStatus::Pending) {
            throw new InvalidArgumentException('A verification decision must be verified or rejected.');
        }

        $customer->forceFill([
            'verification_status' => $decision,
            'verified_by' => $staff->id,
            'verified_at' => now(),
            'rejection_reason' => $decision === VerificationStatus::Rejected ? $reason : null,
        ])->save();

        $customer->user->notify(new CustomerVerificationDecided($customer));

        return $customer;
    }
}
