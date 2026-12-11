<?php

namespace App\Http\Requests;

use App\Models\Vehicle;
use App\Services\VehicleImageService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('vehicle'));
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Vehicle $vehicle */
        $vehicle = $this->route('vehicle');
        $remaining = max(0, VehicleImageService::MAX_IMAGES_PER_VEHICLE - $vehicle->images()->count());

        return [
            'images' => ['required', 'array', 'min:1', "max:{$remaining}"],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('rental.uploads.max_image_kb')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'images.max' => 'A vehicle can have at most '.VehicleImageService::MAX_IMAGES_PER_VEHICLE.' photos.',
            'images.*.max' => 'Each photo must be 5 MB or smaller.',
        ];
    }
}
