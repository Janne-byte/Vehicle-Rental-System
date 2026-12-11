<?php

namespace App\Http\Requests;

use App\Models\VehicleType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $vehicleType = $this->route('vehicle_type');

        return $vehicleType instanceof VehicleType
            ? $this->user()->can('update', $vehicleType)
            : $this->user()->can('create', VehicleType::class);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique(VehicleType::class)->ignore($this->route('vehicle_type'))],
            'required_licence_class' => ['nullable', Rule::in(array_keys(config('rental.licence_classes')))],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
