<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { watchDebounced } from '@vueuse/core';
import { Car } from '@lucide/vue';
import { computed, reactive } from 'vue';
import Heading from '@/components/Heading.vue';
import NativeSelect from '@/components/NativeSelect.vue';
import Pagination from '@/components/Pagination.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatNumber } from '@/lib/format';
import { create, index, show } from '@/routes/vehicles';
import type { IdName, Option, Paginated, Vehicle } from '@/types/models';

const props = defineProps<{
    vehicles: Paginated<Vehicle>;
    filters: {
        search: string;
        vehicle_type_id: number | null;
        branch_id: number | null;
        status: string | null;
    };
    vehicleTypes: IdName[];
    branches: IdName[];
    statuses: Option[];
    can: { create: boolean };
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Vehicles', href: index() }],
    },
});

const filters = reactive({
    search: props.filters.search ?? '',
    vehicle_type_id: props.filters.vehicle_type_id ?? '',
    branch_id: props.filters.branch_id ?? '',
    status: props.filters.status ?? '',
});

const toOptions = (items: IdName[]): Option[] =>
    items.map((item) => ({ value: String(item.id), label: item.name }));
const typeOptions = computed(() => toOptions(props.vehicleTypes));
const branchOptions = computed(() => toOptions(props.branches));

watchDebounced(
    filters,
    () => {
        router.get(
            index.url({
                query: {
                    search: filters.search || undefined,
                    vehicle_type_id: filters.vehicle_type_id || undefined,
                    branch_id: filters.branch_id || undefined,
                    status: filters.status || undefined,
                },
            }),
            {},
            { preserveState: true, replace: true },
        );
    },
    { debounce: 300, deep: true },
);
</script>

<template>
    <Head title="Vehicles" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading
                title="Vehicles"
                :description="
                    branches.length
                        ? 'The fleet across all branches'
                        : 'Vehicles at your branch'
                "
            />
            <Button v-if="can.create" as-child>
                <Link :href="create()">Add vehicle</Link>
            </Button>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <Input
                v-model="filters.search"
                type="search"
                placeholder="Registration, make or model"
            />
            <NativeSelect
                v-model="filters.vehicle_type_id"
                :options="typeOptions"
                placeholder="All types"
            />
            <NativeSelect
                v-if="branches.length"
                v-model="filters.branch_id"
                :options="branchOptions"
                placeholder="All branches"
            />
            <NativeSelect
                v-model="filters.status"
                :options="statuses"
                placeholder="Any status"
            />
        </div>

        <div class="overflow-x-auto rounded-lg border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 font-medium">Vehicle</th>
                        <th class="px-4 py-3 font-medium">Type</th>
                        <th
                            v-if="branches.length"
                            class="px-4 py-3 font-medium"
                        >
                            Branch
                        </th>
                        <th class="px-4 py-3 text-right font-medium">
                            Mileage
                        </th>
                        <th class="px-4 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr
                        v-for="vehicle in vehicles.data"
                        :key="vehicle.id"
                        class="cursor-pointer hover:bg-muted/40"
                        @click="router.visit(show(vehicle.id))"
                    >
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img
                                    v-if="vehicle.primary_image"
                                    :src="vehicle.primary_image.url"
                                    alt=""
                                    class="h-10 w-14 rounded object-cover"
                                />
                                <div
                                    v-else
                                    class="flex h-10 w-14 items-center justify-center rounded bg-muted text-muted-foreground"
                                >
                                    <Car class="size-4" />
                                </div>
                                <div>
                                    <Link
                                        :href="show(vehicle.id)"
                                        class="font-medium hover:underline"
                                        @click.stop
                                    >
                                        {{ vehicle.registration_number }}
                                    </Link>
                                    <div class="text-xs text-muted-foreground">
                                        {{ vehicle.year }} {{ vehicle.make }}
                                        {{ vehicle.model }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            {{ vehicle.vehicle_type?.name }}
                        </td>
                        <td v-if="branches.length" class="px-4 py-3">
                            {{ vehicle.branch?.name }}
                        </td>
                        <td class="px-4 py-3 text-right tabular-nums">
                            {{ formatNumber(vehicle.mileage) }} km
                        </td>
                        <td class="px-4 py-3">
                            <StatusBadge :status="vehicle.status" />
                        </td>
                    </tr>
                    <tr v-if="vehicles.data.length === 0">
                        <td
                            colspan="5"
                            class="px-4 py-10 text-center text-muted-foreground"
                        >
                            No vehicles match these filters.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :paginator="vehicles" />
    </div>
</template>
