<?php

namespace App\Http\Requests;

use App\Enums\FuelType;
use App\Enums\Transmission;
use App\Enums\VehicleStatus;
use App\Models\Branch;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $vehicle = $this->vehicle();

        return $vehicle !== null
            ? $this->user()->can('update', $vehicle)
            : $this->user()->can('create', Vehicle::class);
    }

    /**
     * Staff always work on their own branch, whatever the form sends.
     */
    protected function prepareForValidation(): void
    {
        if ($this->user()->isStaff()) {
            $this->merge(['branch_id' => $this->user()->branch_id]);
        }

        if ($this->filled('registration_number')) {
            $this->merge([
                'registration_number' => strtoupper(trim(preg_replace('/\s+/', ' ', $this->input('registration_number')))),
            ]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $vehicle = $this->vehicle();

        // A vehicle held by a booking keeps its status; otherwise only the manual statuses are allowed.
        $allowedStatuses = $vehicle?->status->isHeldByBooking()
            ? [$vehicle->status]
            : VehicleStatus::manual();

        return [
            'vehicle_type_id' => ['required', 'integer', Rule::exists(VehicleType::class, 'id')],
            'branch_id' => ['required', 'integer', Rule::exists(Branch::class, 'id')],
            'registration_number' => ['required', 'string', 'max:20', Rule::unique(Vehicle::class)->ignore($vehicle)],
            'make' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:50'],
            'year' => ['required', 'integer', 'between:1980,'.(now()->year + 1)],
            'colour' => ['required', 'string', 'max:30'],
            'seats' => ['required', 'integer', 'between:1,255'],
            'fuel_type' => ['required', Rule::enum(FuelType::class)],
            'transmission' => ['nullable', Rule::enum(Transmission::class)],
            'mileage' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'status' => ['required', Rule::in(array_map(fn (VehicleStatus $s) => $s->value, $allowedStatuses))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.in' => 'Choose available, maintenance or retired. A reserved or rented vehicle keeps its status until the booking ends.',
        ];
    }

    private function vehicle(): ?Vehicle
    {
        $vehicle = $this->route('vehicle');

        return $vehicle instanceof Vehicle ? $vehicle : null;
    }
}
