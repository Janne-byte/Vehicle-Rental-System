<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import FormField from '@/components/FormField.vue';
import Heading from '@/components/Heading.vue';
import NativeSelect from '@/components/NativeSelect.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { update } from '@/routes/admin/rates';
import { store } from '@/routes/admin/vehicles/rates';
import { index as vehiclesIndex, show as vehicleShow } from '@/routes/vehicles';
import type { Option, RentalRate } from '@/types/models';

const props = defineProps<{
    vehicle: {
        id: number;
        registration_number: string;
        make: string;
        model: string;
    };
    rate: RentalRate | null;
    periods: Option[];
    currency: string;
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Vehicles', href: vehiclesIndex() }],
    },
});

const title = props.rate ? 'Edit rate' : 'Add rate';
const period = ref<string>(props.rate?.rate_period ?? 'daily');
const isActive = ref(props.rate?.is_active ?? true);
</script>

<template>
    <Head :title="title" />

    <div class="max-w-2xl p-4">
        <Heading
            :title="title"
            :description="`${vehicle.registration_number} · ${vehicle.make} ${vehicle.model}`"
        />

        <Form
            v-bind="
                rate
                    ? update.form(rate.id)
                    : store.form({ vehicle: vehicle.id })
            "
            v-slot="{ errors, processing }"
            class="space-y-6"
        >
            <FormField
                label="Period"
                for="rate_period"
                :error="errors.rate_period"
            >
                <NativeSelect
                    id="rate_period"
                    name="rate_period"
                    v-model="period"
                    :options="periods"
                />
            </FormField>

            <div class="grid gap-6 sm:grid-cols-3">
                <FormField
                    :label="`Price (${currency})`"
                    for="amount"
                    :error="errors.amount"
                >
                    <Input
                        id="amount"
                        name="amount"
                        inputmode="decimal"
                        :default-value="rate?.amount"
                        required
                        placeholder="60000.00"
                    />
                </FormField>

                <FormField
                    :label="`Deposit (${currency})`"
                    for="deposit_amount"
                    :error="errors.deposit_amount"
                >
                    <Input
                        id="deposit_amount"
                        name="deposit_amount"
                        inputmode="decimal"
                        :default-value="rate?.deposit_amount"
                        required
                        placeholder="150000.00"
                    />
                </FormField>

                <FormField
                    :label="`Late fee per hour (${currency})`"
                    for="late_fee_per_hour"
                    :error="errors.late_fee_per_hour"
                >
                    <Input
                        id="late_fee_per_hour"
                        name="late_fee_per_hour"
                        inputmode="decimal"
                        :default-value="rate?.late_fee_per_hour"
                        required
                        placeholder="8000.00"
                    />
                </FormField>
            </div>

            <label class="flex items-start gap-3 text-sm">
                <!-- Unchecked boxes send nothing; the server reads that as false. -->
                <input
                    v-model="isActive"
                    type="checkbox"
                    name="is_active"
                    value="1"
                    class="mt-0.5 size-4 rounded border-input"
                />
                <span>
                    <span class="font-medium">Active</span>
                    <span class="block text-muted-foreground">
                        Customers are charged the active rate. Activating this
                        rate deactivates any other active rate for the same
                        period.
                    </span>
                </span>
            </label>

            <div class="flex gap-3">
                <Button type="submit" :disabled="processing">
                    {{ rate ? 'Save changes' : 'Add rate' }}
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="vehicleShow(vehicle.id)">Cancel</Link>
                </Button>
            </div>
        </Form>
    </div>
</template>
