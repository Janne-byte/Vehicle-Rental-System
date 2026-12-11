<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Five customers covering the cases the booking rules care about.
 * Logins: customer1@rental.test … customer5@rental.test, password "password".
 */
class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $verifier = User::where('role', UserRole::Staff)->orderBy('id')->firstOrFail();

        $customers = [
            // 1. Verified, class B: can book cars and vans.
            ['name' => 'Chikondi Banda', 'state' => fn ($f) => $f->verified($verifier)->licenceClass('B')],
            // 2. Verified, class C: can book trucks (and anything class C covers).
            ['name' => 'Tiyamike Phiri', 'state' => fn ($f) => $f->verified($verifier)->licenceClass('C')],
            // 3. Verified, class A: motorbikes only.
            ['name' => 'Kondwani Mwale', 'state' => fn ($f) => $f->verified($verifier)->licenceClass('A')],
            // 4. Pending verification: cannot book yet.
            ['name' => 'Thokozani Gondwe', 'state' => fn ($f) => $f->licenceClass('B')],
            // 5. Verified but licence expired: cannot book.
            ['name' => 'Mphatso Chirwa', 'state' => fn ($f) => $f->verified($verifier)->licenceClass('B')->expiredLicence()],
        ];

        foreach ($customers as $i => $data) {
            $n = $i + 1;

            $user = User::factory()->customer()->create([
                'name' => $data['name'],
                'email' => "customer{$n}@rental.test",
                'phone' => '+2658800000'.str_pad((string) $n, 2, '0', STR_PAD_LEFT),
            ]);

            $data['state'](Customer::factory())->for($user)->create([
                'id_image' => $this->writeSampleDocument("customers/{$user->id}/id.jpg", "SAMPLE NATIONAL ID - {$data['name']}"),
                'licence_image' => $this->writeSampleDocument("customers/{$user->id}/licence.jpg", "SAMPLE DRIVING LICENCE - {$data['name']}"),
            ]);
        }
    }

    /**
     * Write a placeholder document image so the staff verification screen has
     * something to show. Each customer gets their own files, as real uploads would.
     */
    private function writeSampleDocument(string $path, string $text): string
    {
        $image = imagecreatetruecolor(640, 400);
        imagefill($image, 0, 0, imagecolorallocate($image, 229, 231, 235));
        imagerectangle($image, 10, 10, 629, 389, imagecolorallocate($image, 115, 115, 115));
        imagestring($image, 5, 40, 190, $text, imagecolorallocate($image, 38, 38, 38));

        ob_start();
        imagejpeg($image);
        Storage::disk(Customer::DOCUMENT_DISK)->put($path, ob_get_clean());

        return $path;
    }
}
