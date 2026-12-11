<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Streams a customer's private ID or licence document to the customer themself or to staff.
 */
class CustomerDocumentController extends Controller
{
    public function __invoke(Customer $customer, string $document): StreamedResponse
    {
        Gate::authorize('view', $customer);

        $path = match ($document) {
            'id' => $customer->id_image,
            'licence' => $customer->licence_image,
            default => null,
        };

        $disk = Storage::disk(Customer::DOCUMENT_DISK);

        abort_if($path === null || ! $disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
