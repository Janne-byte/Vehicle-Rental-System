<?php

namespace App\Policies;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;

/**
 * Admins pass every check through Gate::before (AppServiceProvider).
 * Staff act on bookings at their branch: the pickup or return branch.
 */
class BookingPolicy
{
    /** Customers see their own list; staff see their branch's list. */
    public function viewAny(User $user): bool
    {
        return $user->isStaff() || $user->isCustomer();
    }

    public function view(User $user, Booking $booking): bool
    {
        return $this->ownsBooking($user, $booking) || $this->staffForBooking($user, $booking);
    }

    public function create(User $user): bool
    {
        return $user->isCustomer() || $user->isStaff();
    }

    public function update(User $user, Booking $booking): bool
    {
        return $this->staffForBooking($user, $booking);
    }

    /** Customers may cancel only while unpaid; staff may cancel any open booking at their branch. */
    public function cancel(User $user, Booking $booking): bool
    {
        if ($this->ownsBooking($user, $booking)) {
            return $booking->status === BookingStatus::PendingPayment;
        }

        return $this->staffForBooking($user, $booking)
            && in_array($booking->status, [BookingStatus::PendingPayment, BookingStatus::Confirmed], true);
    }

    /** Pickup and return inspections. */
    public function inspect(User $user, Booking $booking): bool
    {
        return $this->staffForBooking($user, $booking);
    }

    public function extend(User $user, Booking $booking): bool
    {
        return $this->ownsBooking($user, $booking)
            && in_array($booking->status, [BookingStatus::Confirmed, BookingStatus::Active], true);
    }

    public function addPenalty(User $user, Booking $booking): bool
    {
        return $this->staffForBooking($user, $booking);
    }

    private function ownsBooking(User $user, Booking $booking): bool
    {
        return $user->isCustomer()
            && $user->customer !== null
            && $booking->customer_id === $user->customer->id;
    }

    private function staffForBooking(User $user, Booking $booking): bool
    {
        return $user->worksAtBranch($booking->pickup_branch_id)
            || $user->worksAtBranch($booking->return_branch_id);
    }
}
