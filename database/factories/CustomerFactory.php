<?php

namespace Database\Factories;

use App\Enums\VerificationStatus;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Default: a pending customer with a valid class B licence.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->customer(),
            'national_id_number' => strtoupper(fake()->unique()->bothify('????####')),
            'date_of_birth' => fake()->dateTimeBetween('-60 years', '-21 years')->format('Y-m-d'),
            'address' => fake()->streetAddress().', '.fake()->randomElement(['Blantyre', 'Lilongwe', 'Mzuzu', 'Zomba']),
            'licence_number' => strtoupper(fake()->unique()->bothify('DL######??')),
            'licence_class' => 'B',
            'licence_expiry' => now()->addYears(2)->toDateString(),
            'licence_image' => 'customers/licences/sample-licence.jpg',
            'id_image' => 'customers/ids/sample-id.jpg',
            'verification_status' => VerificationStatus::Pending,
            'verified_by' => null,
            'verified_at' => null,
        ];
    }

    public function verified(?User $verifier = null): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => VerificationStatus::Verified,
            'verified_by' => $verifier?->id ?? User::factory()->staff(),
            'verified_at' => now(),
        ]);
    }

    public function rejected(?User $verifier = null): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => VerificationStatus::Rejected,
            'verified_by' => $verifier?->id ?? User::factory()->staff(),
            'verified_at' => now(),
            'rejection_reason' => 'The ID photo is blurred. Please upload a clearer picture.',
        ]);
    }

    public function licenceClass(string $class): static
    {
        return $this->state(fn (array $attributes) => [
            'licence_class' => $class,
        ]);
    }

    public function expiredLicence(): static
    {
        return $this->state(fn (array $attributes) => [
            'licence_expiry' => now()->subMonth()->toDateString(),
        ]);
    }

    public function withoutLicence(): static
    {
        return $this->state(fn (array $attributes) => [
            'licence_number' => null,
            'licence_class' => null,
            'licence_expiry' => null,
            'licence_image' => null,
        ]);
    }
}
