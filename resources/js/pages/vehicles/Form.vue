<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { computed, reactive } from 'vue';
import FormField from '@/components/FormField.vue';
import Heading from '@/components/Heading.vue';
import NativeSelect from '@/components/NativeSelect.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { index, show, store, update } from '@/routes/vehicles';
import type { IdName, Option, Vehicle } from '@/types/models';

const props = defineProps<{
    vehicle: Vehicle | null;
    vehicleTypes: IdName[];
    branches: IdName[];
    fuelTypes: Option[];
    transmissions: Option[];
    statuses: Option[];
    statusLocked: boolean;
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Vehicles', href: index() }],
    },
});

const title = props.vehicle
    ? `Edit ${props.vehicle.registration_number}`
    : 'Add vehicle';

const toOptions = (items: IdName[]): Option[] =>
    items.map((item) => ({ value: String(item.id), label: item.name }));
const typeOptions = computed(() => toOptions(props.vehicleTypes));
const branchOptions = computed(() => toOptions(props.branches));

const selected = reactive({
    vehicle_type_id: props.vehicle ? String(props.vehicle.vehicle_type_id) : '',
    branch_id: props.vehicle ? String(props.vehicle.branch_id) : '',
    fuel_type: props.vehicle?.fuel_type ?? 'petrol',
    transmission: props.vehicle?.transmission ?? '',
    status: props.vehicle?.status ?? 'available',
});
</script>

<template>
    <Head :title="title" />

    <div class="max-w-3xl p-4">
        <Heading :title="title" />

        <Form
            v-bind="vehicle ? update.form(vehicle.id) : store.form()"
            v-slot="{ errors, processing }"
            class="space-y-6"
        >
            <div class="grid gap-6 sm:grid-cols-2">
                <FormField
                    label="Registration number"
                    for="registration_number"
                    :error="errors.registration_number"
                >
                    <Input
                        id="registration_number"
                        name="registration_number"
                        :default-value="vehicle?.registration_number"
                        required
                        maxlength="20"
                        placeholder="BT 1234"
                        class="uppercase"
                    />
                </FormField>

                <FormField
                    label="Vehicle type"
                    for="vehicle_type_id"
                    :error="errors.vehicle_type_id"
                >
                    <NativeSelect
                        id="vehicle_type_id"
                        name="vehicle_type_id"
                        v-model="selected.vehicle_type_id"
                        :options="typeOptions"
                        placeholder="Choose a type"
                        required
                    />
                </FormField>
            </div>

            <FormField
                v-if="branches.length"
                label="Branch"
                for="branch_id"
                :error="errors.branch_id"
            >
                <NativeSelect
                    id="branch_id"
                    name="branch_id"
                    v-model="selected.branch_id"
                    :options="branchOptions"
                    placeholder="Choose a branch"
                    required
                />
            </FormField>

            <div class="grid gap-6 sm:grid-cols-3">
                <FormField label="Make" for="make" :error="errors.make">
                    <Input
                        id="make"
                        name="make"
                        :default-value="vehicle?.make"
                        required
                        maxlength="50"
                        placeholder="Toyota"
                    />
                </FormField>
                <FormField label="Model" for="model" :error="errors.model">
                    <Input
                        id="model"
                        name="model"
                        :default-value="vehicle?.model"
                        required
                        maxlength="50"
                        placeholder="Corolla"
                    />
                </FormField>
                <FormField label="Year" for="year" :error="errors.year">
                    <Input
                        id="year"
                        name="year"
                        type="number"
                        :default-value="vehicle?.year"
                        required
                        min="1980"
                    />
                </FormField>
            </div>

            <div class="grid gap-6 sm:grid-cols-3">
                <FormField label="Colour" for="colour" :error="errors.colour">
                    <Input
                        id="colour"
                        name="colour"
                        :default-value="vehicle?.colour"
                        required
                        maxlength="30"
                    />
                </FormField>
                <FormField label="Seats" for="seats" :error="errors.seats">
                    <Input
                        id="seats"
                        name="seats"
                        type="number"
                        :default-value="vehicle?.seats ?? 5"
                        required
                        min="1"
                        max="255"
                    />
                </FormField>
                <FormField
                    label="Mileage (km)"
                    for="mileage"
                    :error="errors.mileage"
                >
                    <Input
                        id="mileage"
                        name="mileage"
                        type="number"
                        :default-value="vehicle?.mileage ?? 0"
                        required
                        min="0"
                    />
                </FormField>
            </div>

            <div class="grid gap-6 sm:grid-cols-3">
                <FormField
                    label="Fuel"
                    for="fuel_type"
                    :error="errors.fuel_type"
                >
                    <NativeSelect
                        id="fuel_type"
                        name="fuel_type"
                        v-model="selected.fuel_type"
                        :options="fuelTypes"
                    />
                </FormField>
                <FormField
                    label="Transmission"
                    for="transmission"
                    :error="errors.transmission"
                    optional
                >
                    <NativeSelect
                        id="transmission"
                        name="transmission"
                        v-model="selected.transmission"
                        :options="transmissions"
                        placeholder="Not applicable"
                    />
                </FormField>
                <FormField
                    label="Status"
                    for="status"
                    :error="errors.status"
                    :hint="
                        statusLocked
                            ? 'Held by a booking: the status changes automatically.'
                            : undefined
                    "
                >
                    <NativeSelect
                        id="status"
                        name="status"
                        v-model="selected.status"
                        :options="statuses"
                    />
                </FormField>
            </div>

            <div class="flex gap-3">
                <Button type="submit" :disabled="processing">
                    {{ vehicle ? 'Save changes' : 'Add vehicle' }}
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="vehicle ? show(vehicle.id) : index()">
                        Cancel
                    </Link>
                </Button>
            </div>
        </Form>
    </div>
</template>
