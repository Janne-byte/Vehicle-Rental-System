<?php

namespace App\Http\Requests;

use App\Enums\RatePeriod;
use App\Models\RentalRate;
use App\Models\Vehicle;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RentalRateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manageRates', $this->vehicle());
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    /**
     * Money is validated as a decimal with at most two places and kept as a string.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $money = ['required', 'decimal:0,2', 'min:0', 'max:9999999999.99'];

        return [
            'rate_period' => ['required', Rule::enum(RatePeriod::class)],
            'amount' => [...$money, 'gt:0'],
            'deposit_amount' => $money,
            'late_fee_per_hour' => $money,
            'is_active' => ['boolean'],
        ];
    }

    /**
     * The vehicle the rate belongs to: from the URL when creating, from the rate when editing.
     */
    public function vehicle(): Vehicle
    {
        $rate = $this->route('rate');

        return $rate instanceof RentalRate ? $rate->vehicle : $this->route('vehicle');
    }
}
