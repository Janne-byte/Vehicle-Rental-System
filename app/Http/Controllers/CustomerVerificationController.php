<?php

namespace App\Http\Controllers;

use App\Actions\Customers\VerifyCustomer;
use App\Enums\VerificationStatus;
use App\Http\Requests\VerifyCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Staff screen for checking customers' ID and licence documents.
 */
class CustomerVerificationController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Customer::class);

        // Default to the queue of customers waiting for a decision.
        $status = $request->string('status', VerificationStatus::Pending->value)->value();
        $status = $status === 'all' ? 'all' : (VerificationStatus::tryFrom($status)?->value ?? VerificationStatus::Pending->value);
        $search = $request->string('search')->trim()->value();

        $customers = Customer::query()
            ->with('user:id,name,email,phone')
            ->when($status !== 'all', fn ($query) => $query->where('verification_status', $status))
            ->when($search, fn ($query) => $query->where(fn ($q) => $q
                ->where('national_id_number', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($u) => $u
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%"))))
            // Oldest submissions first so nobody waits too long.
            ->orderBy('updated_at')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('customers/Index', [
            'customers' => $customers,
            'filters' => ['status' => $status, 'search' => $search],
            'counts' => Customer::query()
                ->selectRaw('verification_status, count(*) as total')
                ->groupBy('verification_status')
                ->pluck('total', 'verification_status'),
        ]);
    }

    public function show(Request $request, Customer $customer): Response
    {
        Gate::authorize('view', $customer);

        $customer->load(['user:id,name,email,phone,created_at', 'verifier:id,name']);

        return Inertia::render('customers/Show', [
            'customer' => $customer->makeHidden(['id_image', 'licence_image']),
            'documents' => [
                'id' => $customer->id_image ? $this->document($customer, 'id', $customer->id_image) : null,
                'licence' => $customer->licence_image ? $this->document($customer, 'licence', $customer->licence_image) : null,
            ],
            'licence' => [
                'classLabel' => config('rental.licence_classes')[$customer->licence_class] ?? $customer->licence_class,
                'isValid' => $customer->hasValidLicence(),
            ],
            'can' => ['verify' => $request->user()->can('verify', $customer)],
        ]);
    }

    public function update(VerifyCustomerRequest $request, Customer $customer, VerifyCustomer $verify): RedirectResponse
    {
        $decision = $request->decision();

        $verify->handle($customer, $request->user(), $decision, $request->validated('rejection_reason'));

        $this->toast($decision === VerificationStatus::Verified
            ? "{$customer->user->name} is now verified."
            : "{$customer->user->name}'s documents were rejected. They have been told why.");

        return to_route('customers.index');
    }

    /**
     * @return array{url: string, isPdf: bool}
     */
    private function document(Customer $customer, string $type, string $path): array
    {
        return [
            'url' => route('customers.documents.show', [$customer, $type]),
            'isPdf' => str_ends_with(strtolower($path), '.pdf'),
        ];
    }
}
