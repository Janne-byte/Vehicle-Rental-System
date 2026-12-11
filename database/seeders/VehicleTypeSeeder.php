<?php

namespace Database\Seeders;

use App\Models\VehicleType;
use Illuminate\Database\Seeder;

/**
 * Required licence classes follow Malawi's driving licence classes:
 * A motorcycles, B light vehicles, C heavy goods vehicles, D buses.
 */
class VehicleTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Motorbike', 'required_licence_class' => 'A', 'description' => 'Motorcycles for quick town trips and deliveries.'],
            ['name' => 'Car', 'required_licence_class' => 'B', 'description' => 'Saloons, hatchbacks and SUVs for personal and business travel.'],
            ['name' => 'Van', 'required_licence_class' => 'B', 'description' => 'Panel and passenger vans for small loads and groups.'],
            ['name' => 'Bus', 'required_licence_class' => 'D', 'description' => 'Minibuses and coaches for group travel.'],
            ['name' => 'Truck', 'required_licence_class' => 'C', 'description' => 'Light and medium trucks for goods transport.'],
        ];

        foreach ($types as $type) {
            VehicleType::create($type);
        }
    }
}
