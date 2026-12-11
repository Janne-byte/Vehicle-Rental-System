<?php

namespace App\Http\Controllers;

use App\Enums\VehicleStatus;
use Inertia\Inertia;

abstract class Controller
{
    /**
     * Show a toast on the next page (see resources/js/lib/flashToast.ts).
     *
     * @param  'success'|'error'|'info'|'warning'  $type
     */
    protected function toast(string $message, string $type = 'success'): void
    {
        Inertia::flash('toast', ['type' => $type, 'message' => $message]);
    }

    /**
     * Turn a backed enum's cases into {value, label} options for select inputs.
     *
     * Every enum in app/Enums has a label() method.
     *
     * @param  iterable<\BackedEnum>|class-string<\BackedEnum>  $cases
     * @return list<array{value: string, label: string}>
     */
    protected function enumOptions(iterable|string $cases): array
    {
        if (is_string($cases)) {
            $cases = $cases::cases();
        }

        $options = [];

        foreach ($cases as $case) {
            $options[] = ['value' => $case->value, 'label' => $case->label()];
        }

        return $options;
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    protected function licenceClassOptions(): array
    {
        return collect(config('rental.licence_classes'))
            ->map(fn (string $label, string $code) => ['value' => $code, 'label' => $label])
            ->values()
            ->all();
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    protected function vehicleStatusOptions(): array
    {
        return $this->enumOptions(VehicleStatus::class);
    }
}
