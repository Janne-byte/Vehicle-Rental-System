<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import FormField from '@/components/FormField.vue';
import Heading from '@/components/Heading.vue';
import NativeSelect from '@/components/NativeSelect.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { index, store, update } from '@/routes/admin/vehicle-types';
import type { Option, VehicleType } from '@/types/models';

const props = defineProps<{
    vehicleType: VehicleType | null;
    licenceClasses: Option[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Vehicle types', href: index() }],
    },
});

const title = props.vehicleType
    ? `Edit ${props.vehicleType.name}`
    : 'Add vehicle type';
const licenceClass = ref(props.vehicleType?.required_licence_class ?? '');
</script>

<template>
    <Head :title="title" />

    <div class="max-w-2xl p-4">
        <Heading :title="title" />

        <Form
            v-bind="vehicleType ? update.form(vehicleType.id) : store.form()"
            v-slot="{ errors, processing }"
            class="space-y-6"
        >
            <FormField label="Name" for="name" :error="errors.name">
                <Input
                    id="name"
                    name="name"
                    :default-value="vehicleType?.name"
                    required
                    maxlength="50"
                    placeholder="Car"
                />
            </FormField>

            <FormField
                label="Licence class needed"
                for="required_licence_class"
                :error="errors.required_licence_class"
                hint="Customers must hold this class (or one that covers it) to book."
            >
                <NativeSelect
                    id="required_licence_class"
                    name="required_licence_class"
                    v-model="licenceClass"
                    :options="licenceClasses"
                    placeholder="No licence needed"
                />
            </FormField>

            <FormField
                label="Description"
                for="description"
                :error="errors.description"
                optional
            >
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    maxlength="2000"
                    class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 dark:bg-input/30"
                    >{{ vehicleType?.description ?? '' }}</textarea>
            </FormField>

            <div class="flex gap-3">
                <Button type="submit" :disabled="processing">
                    {{ vehicleType ? 'Save changes' : 'Add vehicle type' }}
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="index()">Cancel</Link>
                </Button>
            </div>
        </Form>
    </div>
</template>
