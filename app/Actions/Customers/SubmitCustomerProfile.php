<?php

namespace App\Actions\Customers;

use App\Enums\VerificationStatus;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Creates or updates a customer's rental profile and stores their ID and licence
 * documents on the private disk.
 *
 * The profile goes (back) to "pending" verification when it is new, was rejected,
 * or when any identity or licence detail changes. Changing only the address keeps
 * the current verification.
 */
class SubmitCustomerProfile
{
    /** Fields whose change requires staff to verify the customer again. */
    private const REVIEWED_FIELDS = [
        'national_id_number',
        'date_of_birth',
        'licence_number',
        'licence_class',
        'licence_expiry',
        'licence_image',
        'id_image',
    ];

    /**
     * @param  array{national_id_number: string, date_of_birth: string, address: string, licence_number?: ?string, licence_class?: ?string, licence_expiry?: ?string}  $data
     */
    public function handle(User $user, array $data, ?UploadedFile $idImage, ?UploadedFile $licenceImage): Customer
    {
        $customer = $user->customer ?? new Customer(['user_id' => $user->id]);
        $oldFiles = array_filter([$customer->id_image, $customer->licence_image]);
        $newFiles = [];

        $customer->fill([
            'national_id_number' => $data['national_id_number'],
            'date_of_birth' => $data['date_of_birth'],
            'address' => $data['address'],
            'licence_number' => $data['licence_number'] ?? null,
            'licence_class' => $data['licence_class'] ?? null,
            'licence_expiry' => $data['licence_expiry'] ?? null,
        ]);

        $directory = "customers/{$user->id}";

        if ($idImage !== null) {
            $customer->id_image = $newFiles[] = $idImage->store($directory, Customer::DOCUMENT_DISK);
        }

        if ($customer->licence_number === null) {
            // No licence given: clear any old licence photo too.
            $customer->licence_image = null;
        } elseif ($licenceImage !== null) {
            $customer->licence_image = $newFiles[] = $licenceImage->store($directory, Customer::DOCUMENT_DISK);
        }

        $needsReview = ! $customer->exists
            || $customer->verification_status === VerificationStatus::Rejected
            || $customer->isDirty(self::REVIEWED_FIELDS);

        if ($needsReview) {
            $customer->forceFill([
                'verification_status' => VerificationStatus::Pending,
                'verified_by' => null,
                'verified_at' => null,
                'rejection_reason' => null,
            ]);
        }

        try {
            DB::transaction(fn () => $customer->save());
        } catch (\Throwable $e) {
            Storage::disk(Customer::DOCUMENT_DISK)->delete($newFiles);

            throw $e;
        }

        // Remove documents that were replaced or cleared.
        $stillUsed = [$customer->id_image, $customer->licence_image];
        Storage::disk(Customer::DOCUMENT_DISK)->delete(array_values(array_diff($oldFiles, $stillUsed)));

        return $customer;
    }
}
