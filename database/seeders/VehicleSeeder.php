<?php

namespace Database\Seeders;

use App\Enums\FuelType;
use App\Enums\RatePeriod;
use App\Enums\Transmission;
use App\Enums\VehicleStatus;
use App\Models\Branch;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Database\Seeder;

/**
 * Fifteen vehicles split across the two branches, each with hourly, daily and weekly rates.
 * Prices are whole kwacha (MWK) and formatted as decimal strings: no floats.
 */
class VehicleSeeder extends Seeder
{
    /**
     * Pricing per vehicle type in MWK: daily rate, deposit, late fee per hour.
     * Hourly = daily / 6, weekly = daily × 6 (one day free).
     *
     * @var array<string, array{daily: int, deposit: int, late_fee: int}>
     */
    private const PRICING = [
        'Motorbike' => ['daily' => 25_000, 'deposit' => 50_000, 'late_fee' => 3_000],
        'Car' => ['daily' => 60_000, 'deposit' => 150_000, 'late_fee' => 8_000],
        'Van' => ['daily' => 90_000, 'deposit' => 200_000, 'late_fee' => 12_000],
        'Bus' => ['daily' => 180_000, 'deposit' => 400_000, 'late_fee' => 25_000],
        'Truck' => ['daily' => 220_000, 'deposit' => 500_000, 'late_fee' => 30_000],
    ];

    public function run(): void
    {
        $types = VehicleType::pluck('id', 'name');
        [$blantyre, $lilongwe] = Branch::orderBy('id')->pluck('id')->all();

        $vehicles = [
            // type, branch, reg, make, model, year, colour, seats, fuel, transmission, mileage
            ['Motorbike', $blantyre, 'BT 1101', 'Honda', 'XR150L', 2022, 'Red', 2, FuelType::Petrol, Transmission::Manual, 12_400],
            ['Motorbike', $lilongwe, 'LL 2201', 'Yamaha', 'YBR125', 2021, 'Blue', 2, FuelType::Petrol, Transmission::Manual, 18_900],
            ['Motorbike', $blantyre, 'BT 1102', 'Bajaj', 'Boxer 150', 2023, 'Black', 2, FuelType::Petrol, Transmission::Manual, 6_200],
            ['Car', $blantyre, 'BT 3301', 'Toyota', 'Corolla', 2019, 'White', 5, FuelType::Petrol, Transmission::Automatic, 64_000],
            ['Car', $blantyre, 'BT 3302', 'Toyota', 'RAV4', 2020, 'Silver', 5, FuelType::Petrol, Transmission::Automatic, 51_300],
            ['Car', $lilongwe, 'LL 4401', 'Honda', 'Fit', 2018, 'Grey', 5, FuelType::Petrol, Transmission::Automatic, 88_700],
            ['Car', $lilongwe, 'LL 4402', 'Nissan', 'X-Trail', 2021, 'Black', 7, FuelType::Diesel, Transmission::Automatic, 39_800],
            ['Car', $lilongwe, 'LL 4403', 'Toyota', 'Hilux', 2022, 'White', 5, FuelType::Diesel, Transmission::Manual, 27_500],
            ['Van', $blantyre, 'BT 5501', 'Toyota', 'HiAce', 2019, 'White', 14, FuelType::Diesel, Transmission::Manual, 102_000],
            ['Van', $lilongwe, 'LL 6601', 'Nissan', 'NV350', 2020, 'Silver', 12, FuelType::Diesel, Transmission::Manual, 76_400],
            ['Van', $blantyre, 'BT 5502', 'Toyota', 'Noah', 2018, 'Blue', 8, FuelType::Petrol, Transmission::Automatic, 94_100],
            ['Bus', $blantyre, 'BT 7701', 'Toyota', 'Coaster', 2017, 'White', 30, FuelType::Diesel, Transmission::Manual, 210_000],
            ['Bus', $lilongwe, 'LL 8801', 'Isuzu', 'Journey', 2019, 'Cream', 33, FuelType::Diesel, Transmission::Manual, 158_000],
            ['Truck', $blantyre, 'BT 9901', 'Isuzu', 'NPR', 2018, 'White', 3, FuelType::Diesel, Transmission::Manual, 175_000],
            ['Truck', $lilongwe, 'LL 9902', 'Mitsubishi', 'Canter', 2020, 'White', 3, FuelType::Diesel, Transmission::Manual, 121_000],
        ];

        foreach ($vehicles as [$type, $branchId, $reg, $make, $model, $year, $colour, $seats, $fuel, $transmission, $mileage]) {
            $vehicle = Vehicle::create([
                'vehicle_type_id' => $types[$type],
                'branch_id' => $branchId,
                'registration_number' => $reg,
                'make' => $make,
                'model' => $model,
                'year' => $year,
                'colour' => $colour,
                'seats' => $seats,
                'fuel_type' => $fuel,
                'transmission' => $transmission,
                'mileage' => $mileage,
                'status' => VehicleStatus::Available,
            ]);

            $this->createRates($vehicle, self::PRICING[$type]);
        }
    }

    /**
     * @param  array{daily: int, deposit: int, late_fee: int}  $pricing
     */
    private function createRates(Vehicle $vehicle, array $pricing): void
    {
        $amounts = [
            RatePeriod::Hourly->value => intdiv($pricing['daily'], 6),
            RatePeriod::Daily->value => $pricing['daily'],
            RatePeriod::Weekly->value => $pricing['daily'] * 6,
        ];

        foreach ($amounts as $period => $amount) {
            $vehicle->rentalRates()->create([
                'rate_period' => $period,
                'amount' => self::money($amount),
                'deposit_amount' => self::money($pricing['deposit']),
                'late_fee_per_hour' => self::money($pricing['late_fee']),
                'is_active' => true,
            ]);
        }
    }

    private static function money(int $kwacha): string
    {
        return $kwacha.'.00';
    }
}
