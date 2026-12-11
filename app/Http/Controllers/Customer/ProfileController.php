<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Customers\SubmitCustomerProfile;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Step two of customer registration: identity and licence details plus document uploads.
 */
class ProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        $customer = $request->user()->customer;

        return Inertia::render('customer/Profile', [
            'customer' => $customer?->makeHidden(['id_image', 'licence_image']),
            'documents' => [
                'id' => $customer?->id_image ? route('customers.documents.show', [$customer, 'id']) : null,
                'licence' => $customer?->licence_image ? route('customers.documents.show', [$customer, 'licence']) : null,
            ],
            'licenceClasses' => $this->licenceClassOptions(),
            'minimumAge' => config('rental.minimum_customer_age'),
            'latestBirthDate' => now()->subYears(config('rental.minimum_customer_age'))->toDateString(),
        ]);
    }

    public function update(CustomerProfileRequest $request, SubmitCustomerProfile $submit): RedirectResponse
    {
        $customer = $submit->handle(
            $request->user(),
            $request->safe()->except(['id_image', 'licence_image']),
            $request->file('id_image'),
            $request->file('licence_image'),
        );

        $this->toast($customer->isVerified()
            ? 'Profile updated.'
            : 'Profile submitted. Our staff will check your documents shortly.');

        return to_route('customer.profile.edit');
    }
}
