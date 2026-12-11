<?php

namespace App\Http\Requests;

use App\Models\Customer;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        $customer = $this->user()->customer;

        return $customer === null
            ? $this->user()->can('create', Customer::class)
            : $this->user()->can('update', $customer);
    }

    protected function prepareForValidation(): void
    {
        $upper = fn (?string $value) => $value === null || trim($value) === '' ? null : strtoupper(trim($value));

        $this->merge([
            'national_id_number' => $upper($this->input('national_id_number')),
            'licence_number' => $upper($this->input('licence_number')),
            'licence_class' => $upper($this->input('licence_class')),
        ]);
    }

    /**
     * The licence is optional (a customer may add it later), but if any licence field
     * is given, all of them are required.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $customer = $this->user()->customer;
        $minimumAge = config('rental.minimum_customer_age');
        $document = ['file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:'.config('rental.uploads.max_document_kb')];
        $licenceFields = 'licence_number,licence_class,licence_expiry';

        return [
            'national_id_number' => ['required', 'string', 'alpha_num', 'max:30', Rule::unique(Customer::class)->ignore($customer)],
            'date_of_birth' => ['required', 'date', 'before_or_equal:'.now()->subYears($minimumAge)->toDateString(), 'after:1900-01-01'],
            'address' => ['required', 'string', 'max:255'],
            'id_image' => [$customer?->id_image ? 'nullable' : 'required', ...$document],

            'licence_number' => ['nullable', "required_with:{$licenceFields}", 'string', 'max:30'],
            'licence_class' => ['nullable', "required_with:{$licenceFields}", Rule::in(array_keys(config('rental.licence_classes')))],
            'licence_expiry' => ['nullable', "required_with:{$licenceFields}", 'date', 'after:today'],
            'licence_image' => [
                'nullable',
                // A licence photo is needed whenever a licence is given and none is on file yet.
                Rule::requiredIf(fn () => $this->filled('licence_number') && ! $customer?->licence_image),
                ...$document,
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_of_birth.before_or_equal' => 'You must be at least '.config('rental.minimum_customer_age').' years old to rent a vehicle.',
            'licence_expiry.after' => 'Your licence has expired. Please renew it before adding it here.',
            'national_id_number.unique' => 'This national ID number is already registered.',
            'id_image.max' => 'The ID document must be 5 MB or smaller.',
            'licence_image.max' => 'The licence document must be 5 MB or smaller.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'id_image' => 'ID document',
            'licence_image' => 'licence document',
        ];
    }
}
