<script setup lang="ts">
import { Form, Head, Link, router } from '@inertiajs/vue3';
import { Car, Star } from '@lucide/vue';
import { computed } from 'vue';
import ConfirmDialog from '@/components/ConfirmDialog.vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { formatMoney, formatNumber, humanize } from '@/lib/format';
import { destroy as destroyRate, edit as editRate } from '@/routes/admin/rates';
import { create as createRate } from '@/routes/admin/vehicles/rates';
import { destroy, edit, index } from '@/routes/vehicles';
import {
    destroy as destroyImage,
    primary,
    store as storeImages,
} from '@/routes/vehicles/images';
import type { Vehicle } from '@/types/models';

const props = defineProps<{
    vehicle: Vehicle;
    maxImages: number;
    currency: string;
    can: { update: boolean; delete: boolean; manageRates: boolean };
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Vehicles', href: index() }],
    },
});

const images = computed(() => props.vehicle.images ?? []);
const rates = computed(() => props.vehicle.rental_rates ?? []);
const hasActiveRate = computed(() => rates.value.some((r) => r.is_active));
const canUploadMore = computed(() => images.value.length < props.maxImages);

const details = computed(() => [
    ['Type', props.vehicle.vehicle_type?.name],
    ['Branch', props.vehicle.branch?.name],
    ['Year', props.vehicle.year],
    ['Colour', props.vehicle.colour],
    ['Seats', props.vehicle.seats],
    ['Fuel', humanize(props.vehicle.fuel_type)],
    ['Transmission', humanize(props.vehicle.transmission)],
    ['Mileage', `${formatNumber(props.vehicle.mileage)} km`],
    [
        'Licence needed',
        props.vehicle.vehicle_type?.required_licence_class ?? 'None',
    ],
]);

function makePrimary(imageId: number) {
    router.patch(
        primary.url({ vehicle: props.vehicle.id, image: imageId }),
        {},
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head :title="vehicle.registration_number" />

    <div class="flex flex-col gap-8 p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <header class="space-y-0.5">
                <div class="flex items-center gap-3">
                    <h2 class="text-xl font-semibold tracking-tight">
                        {{ vehicle.registration_number }}
                    </h2>
                    <StatusBadge :status="vehicle.status" />
                </div>
                <p class="text-sm text-muted-foreground">
                    {{ vehicle.year }} {{ vehicle.make }} {{ vehicle.model }}
                </p>
            </header>
            <div class="flex gap-2">
                <Button v-if="can.update" variant="outline" as-child>
                    <Link :href="edit(vehicle.id)">Edit</Link>
                </Button>
                <ConfirmDialog
                    v-if="can.delete"
                    :action="destroy.form(vehicle.id)"
                    :title="`Delete ${vehicle.registration_number}?`"
                    description="Only vehicles with no bookings or history can be deleted. Otherwise set the status to retired."
                    size="default"
                />
            </div>
        </div>

        <!-- Details -->
        <section>
            <dl
                class="grid gap-x-8 gap-y-4 rounded-lg border p-4 text-sm sm:grid-cols-3"
            >
                <div v-for="[label, value] in details" :key="label">
                    <dt class="text-muted-foreground">{{ label }}</dt>
                    <dd class="font-medium">{{ value }}</dd>
                </div>
            </dl>
        </section>

        <!-- Photos -->
        <section class="space-y-4">
            <Heading
                variant="small"
                title="Photos"
                :description="`Up to ${maxImages} photos. The starred photo is shown to customers first.`"
            />

            <div
                v-if="images.length"
                class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4"
            >
                <figure
                    v-for="image in images"
                    :key="image.id"
                    class="overflow-hidden rounded-lg border"
                >
                    <img
                        :src="image.url"
                        :alt="`${vehicle.make} ${vehicle.model}`"
                        class="aspect-video w-full object-cover"
                    />
                    <figcaption
                        class="flex items-center justify-between gap-2 p-2 text-xs"
                    >
                        <span
                            v-if="image.is_primary"
                            class="inline-flex items-center gap-1 font-medium"
                        >
                            <Star class="size-3.5 fill-current" /> Main photo
                        </span>
                        <Button
                            v-else-if="can.update"
                            variant="ghost"
                            size="sm"
                            @click="makePrimary(image.id)"
                        >
                            Make main
                        </Button>
                        <ConfirmDialog
                            v-if="can.update"
                            :action="
                                destroyImage.form({
                                    vehicle: vehicle.id,
                                    image: image.id,
                                })
                            "
                            title="Delete this photo?"
                            variant="ghost"
                        />
                    </figcaption>
                </figure>
            </div>
            <div
                v-else
                class="flex flex-col items-center gap-2 rounded-lg border border-dashed p-8 text-sm text-muted-foreground"
            >
                <Car class="size-6" />
                No photos yet.
            </div>

            <Form
                v-if="can.update && canUploadMore"
                v-bind="storeImages.form(vehicle.id)"
                reset-on-success
                :options="{ preserveScroll: true }"
                v-slot="{ errors, processing, progress }"
                class="flex flex-col gap-2"
            >
                <div class="flex flex-wrap items-center gap-3">
                    <input
                        type="file"
                        name="images[]"
                        multiple
                        accept="image/jpeg,image/png,image/webp"
                        required
                        class="text-sm file:mr-3 file:rounded-md file:border file:bg-background file:px-3 file:py-1.5 file:text-sm file:font-medium hover:file:bg-accent"
                    />
                    <Button type="submit" size="sm" :disabled="processing">
                        Upload
                    </Button>
                    <span v-if="progress" class="text-xs text-muted-foreground">
                        {{ progress.percentage }}%
                    </span>
                </div>
                <p class="text-xs text-muted-foreground">
                    JPG, PNG or WebP, up to 5 MB each.
                </p>
                <InputError :message="errors.images" />
                <InputError
                    v-for="(message, key) in errors"
                    v-show="String(key).startsWith('images.')"
                    :key="key"
                    :message="message"
                />
            </Form>
        </section>

        <!-- Rates -->
        <section class="space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <Heading
                    variant="small"
                    title="Rental rates"
                    description="Customers are charged the active rate for the period they book."
                />
                <Button v-if="can.manageRates" size="sm" as-child>
                    <Link :href="createRate(vehicle.id)">Add rate</Link>
                </Button>
            </div>

            <p
                v-if="!hasActiveRate"
                class="rounded-md border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300"
            >
                This vehicle has no active rate, so customers can't book it yet.
            </p>

            <div v-if="rates.length" class="overflow-x-auto rounded-lg border">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-left text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Period</th>
                            <th class="px-4 py-3 text-right font-medium">
                                Price
                            </th>
                            <th class="px-4 py-3 text-right font-medium">
                                Deposit
                            </th>
                            <th class="px-4 py-3 text-right font-medium">
                                Late fee / hour
                            </th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th v-if="can.manageRates" class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="rate in rates" :key="rate.id">
                            <td class="px-4 py-3 font-medium">
                                {{ humanize(rate.rate_period) }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{ formatMoney(rate.amount, currency) }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{ formatMoney(rate.deposit_amount, currency) }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{
                                    formatMoney(
                                        rate.late_fee_per_hour,
                                        currency,
                                    )
                                }}
                            </td>
                            <td class="px-4 py-3">
                                <StatusBadge
                                    :status="
                                        rate.is_active ? 'active' : 'inactive'
                                    "
                                />
                            </td>
                            <td v-if="can.manageRates" class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        as-child
                                    >
                                        <Link :href="editRate(rate.id)">
                                            Edit
                                        </Link>
                                    </Button>
                                    <ConfirmDialog
                                        :action="destroyRate.form(rate.id)"
                                        title="Delete this rate?"
                                        description="Rates used by bookings can't be deleted; deactivate them instead."
                                    />
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
