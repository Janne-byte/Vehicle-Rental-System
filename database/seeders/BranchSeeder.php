<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::create([
            'name' => 'Blantyre Central',
            'address' => 'Victoria Avenue, Blantyre CBD',
            'city' => 'Blantyre',
            'phone' => '+265111820000',
            'latitude' => '-15.7861000',
            'longitude' => '35.0058000',
        ]);

        Branch::create([
            'name' => 'Lilongwe City Centre',
            'address' => 'Kenyatta Drive, City Centre',
            'city' => 'Lilongwe',
            'phone' => '+265111770000',
            'latitude' => '-13.9626000',
            'longitude' => '33.7741000',
        ]);
    }
}
