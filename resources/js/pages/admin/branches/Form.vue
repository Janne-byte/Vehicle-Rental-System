<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import FormField from '@/components/FormField.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { index, store, update } from '@/routes/admin/branches';
import type { Branch } from '@/types/models';

const props = defineProps<{
    branch: Branch | null;
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Branches', href: index() }],
    },
});

const title = props.branch ? `Edit ${props.branch.name}` : 'Add branch';
</script>

<template>
    <Head :title="title" />

    <div class="max-w-2xl p-4">
        <Heading :title="title" />

        <Form
            v-bind="branch ? update.form(branch.id) : store.form()"
            v-slot="{ errors, processing }"
            class="space-y-6"
        >
            <FormField label="Name" for="name" :error="errors.name">
                <Input
                    id="name"
                    name="name"
                    :default-value="branch?.name"
                    required
                    maxlength="100"
                    placeholder="Blantyre Central"
                />
            </FormField>

            <FormField label="Address" for="address" :error="errors.address">
                <Input
                    id="address"
                    name="address"
                    :default-value="branch?.address"
                    required
                    maxlength="255"
                />
            </FormField>

            <div class="grid gap-6 sm:grid-cols-2">
                <FormField label="City" for="city" :error="errors.city">
                    <Input
                        id="city"
                        name="city"
                        :default-value="branch?.city"
                        required
                        maxlength="60"
                    />
                </FormField>

                <FormField label="Phone" for="phone" :error="errors.phone">
                    <Input
                        id="phone"
                        name="phone"
                        type="tel"
                        :default-value="branch?.phone"
                        required
                        maxlength="20"
                        placeholder="+265 1 820 000"
                    />
                </FormField>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <FormField
                    label="Latitude"
                    for="latitude"
                    :error="errors.latitude"
                    optional
                    hint="Used on the fleet map later, e.g. -15.7861"
                >
                    <Input
                        id="latitude"
                        name="latitude"
                        inputmode="decimal"
                        :default-value="branch?.latitude ?? ''"
                    />
                </FormField>

                <FormField
                    label="Longitude"
                    for="longitude"
                    :error="errors.longitude"
                    optional
                    hint="e.g. 35.0058"
                >
                    <Input
                        id="longitude"
                        name="longitude"
                        inputmode="decimal"
                        :default-value="branch?.longitude ?? ''"
                    />
                </FormField>
            </div>

            <div class="flex gap-3">
                <Button type="submit" :disabled="processing">
                    {{ branch ? 'Save changes' : 'Add branch' }}
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="index()">Cancel</Link>
                </Button>
            </div>
        </Form>
    </div>
</template>
