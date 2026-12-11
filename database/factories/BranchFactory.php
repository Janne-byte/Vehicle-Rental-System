<?php

namespace Database\Factories;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Branch>
 */
class BranchFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $city = fake()->randomElement(['Blantyre', 'Lilongwe', 'Mzuzu', 'Zomba']);

        return [
            'name' => $city.' '.fake()->unique()->randomElement(['Central', 'North', 'South', 'East', 'West', 'Airport', 'Depot', 'Town']),
            'address' => fake()->streetAddress(),
            'city' => $city,
            'phone' => fake()->numerify('+2651#######'),
            'latitude' => fake()->latitude(-17.1, -9.4),
            'longitude' => fake()->longitude(32.7, 35.9),
        ];
    }
}
