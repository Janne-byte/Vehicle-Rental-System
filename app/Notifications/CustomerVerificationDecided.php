<?php

namespace App\Notifications;

use App\Enums\VerificationStatus;
use App\Models\Customer;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomerVerificationDecided extends Notification
{
    use Queueable;

    public function __construct(public Customer $customer) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)->greeting("Hello {$notifiable->name},");

        if ($this->customer->verification_status === VerificationStatus::Verified) {
            return $message
                ->subject('Your account is verified')
                ->line('Your ID and licence have been checked and your account is now verified.')
                ->line('You can now book vehicles.')
                ->action('Go to your dashboard', route('dashboard'));
        }

        return $message
            ->subject('We could not verify your documents')
            ->line('We could not verify your rental profile for the following reason:')
            ->line($this->customer->rejection_reason ?? 'No reason was given.')
            ->line('Please update your details or upload clearer documents.')
            ->action('Update your profile', route('customer.profile.edit'));
    }
}
