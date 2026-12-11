<?php

namespace App\Services;

use App\Exceptions\ModelInUseException;
use App\Models\VehicleType;

class VehicleTypeService
{
    /**
     * @throws ModelInUseException
     */
    public function delete(VehicleType $vehicleType): void
    {
        if ($vehicleType->vehicles()->exists()) {
            throw new ModelInUseException('Vehicles still use this type. Change or delete them first.');
        }

        $vehicleType->delete();
    }
}
