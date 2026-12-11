<?php

namespace App\Services;

use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Vehicle photos. Each vehicle with photos has exactly one primary photo.
 */
class VehicleImageService
{
    public const MAX_IMAGES_PER_VEHICLE = 10;

    /**
     * @param  list<UploadedFile>  $files
     */
    public function store(Vehicle $vehicle, array $files): void
    {
        $stored = [];

        try {
            DB::transaction(function () use ($vehicle, $files, &$stored) {
                $needsPrimary = $vehicle->images()->where('is_primary', true)->doesntExist();

                foreach ($files as $file) {
                    $path = $file->store("vehicles/{$vehicle->id}", VehicleImage::DISK);
                    $stored[] = $path;

                    $vehicle->images()->create([
                        'path' => $path,
                        'is_primary' => $needsPrimary,
                    ]);

                    $needsPrimary = false;
                }
            });
        } catch (\Throwable $e) {
            // Don't leave orphaned files behind if the database write failed.
            Storage::disk(VehicleImage::DISK)->delete($stored);

            throw $e;
        }
    }

    public function makePrimary(VehicleImage $image): void
    {
        DB::transaction(function () use ($image) {
            VehicleImage::where('vehicle_id', $image->vehicle_id)->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });
    }

    /**
     * Delete a photo. If it was the primary, the oldest remaining photo becomes primary.
     */
    public function delete(VehicleImage $image): void
    {
        DB::transaction(function () use ($image) {
            $image->delete();

            if ($image->is_primary) {
                VehicleImage::where('vehicle_id', $image->vehicle_id)
                    ->orderBy('id')
                    ->first()
                    ?->update(['is_primary' => true]);
            }
        });

        Storage::disk(VehicleImage::DISK)->delete($image->path);
    }
}
