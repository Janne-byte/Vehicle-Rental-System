<?php

namespace Database\Factories;

use App\Models\VehicleType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VehicleType>
 */
class VehicleTypeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ucfirst(fake()->unique()->word()).' '.fake()->unique()->numberBetween(1, 9999),
            'required_licence_class' => 'B',
            'description' => fake()->sentence(),
        ];
    }

    public function requiresLicence(?string $class): static
    {
        return $this->state(fn (array $attributes) => [
            'required_licence_class' => $class,
        ]);
    }
}
