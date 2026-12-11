<?php

namespace App\Http\Requests;

use App\Enums\VerificationStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('verify', $this->route('customer'));
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::in([VerificationStatus::Verified->value, VerificationStatus::Rejected->value])],
            'rejection_reason' => ['nullable', 'required_if:decision,rejected', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'rejection_reason.required_if' => 'Tell the customer why their documents were rejected.',
        ];
    }

    public function decision(): VerificationStatus
    {
        return VerificationStatus::from($this->validated('decision'));
    }
}
