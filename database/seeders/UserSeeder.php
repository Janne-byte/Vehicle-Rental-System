<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * One admin plus two staff members per branch. Every password is "password".
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'System Admin',
            'email' => 'admin@rental.test',
            'phone' => '+265990000001',
        ]);

        $staffNumber = 10;

        foreach (Branch::orderBy('id')->get() as $branch) {
            $slug = strtolower(strtok($branch->city, ' '));

            foreach ([1, 2] as $n) {
                User::factory()->staff($branch)->create([
                    'name' => fake()->name(),
                    'email' => "staff{$n}.{$slug}@rental.test",
                    'phone' => '+2659900000'.$staffNumber++,
                ]);
            }
        }
    }
}
