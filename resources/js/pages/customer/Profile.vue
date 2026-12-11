<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import FormField from '@/components/FormField.vue';
import Heading from '@/components/Heading.vue';
import NativeSelect from '@/components/NativeSelect.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { edit, update } from '@/routes/customer/profile';
import type { Customer, Option } from '@/types/models';

const props = defineProps<{
    customer: Customer | null;
    documents: { id: string | null; licence: string | null };
    licenceClasses: Option[];
    minimumAge: number;
    latestBirthDate: string;
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'My profile', href: edit() }],
    },
});

const licenceClass = ref(props.customer?.licence_class ?? '');
const status = computed(() => props.customer?.verification_status ?? null);
const today = new Date().toISOString().slice(0, 10);

const fileInputClass =
    'text-sm file:mr-3 file:rounded-md file:border file:bg-background file:px-3 file:py-1.5 file:text-sm file:font-medium hover:file:bg-accent';
</script>

<template>
    <Head title="My profile" />

    <div class="flex max-w-3xl flex-col gap-6 p-4">
        <Heading
            title="My rental profile"
            description="We need your ID and driving licence before you can book a vehicle."
        />

        <!-- Verification status -->
        <div
            v-if="status === null"
            class="rounded-md border border-sky-200 bg-sky-50 p-4 text-sm text-sky-800 dark:border-sky-500/20 dark:bg-sky-500/10 dark:text-sky-300"
        >
            Fill in your details and upload your documents. Our staff will check
            them, usually within one working day.
        </div>
        <div
            v-else
            class="flex flex-col gap-2 rounded-md border p-4 text-sm"
            :class="{
                'border-red-200 bg-red-50 text-red-800 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300':
                    status === 'rejected',
            }"
        >
            <div class="flex items-center gap-2">
                <span class="font-medium">Verification:</span>
                <StatusBadge :status="status" />
            </div>
            <p v-if="status === 'pending'">
                Thanks! Our staff are checking your documents.
            </p>
            <p v-else-if="status === 'verified'">
                You're verified. If you change your ID or licence details, we'll
                need to check them again before your next booking.
            </p>
            <p v-else-if="status === 'rejected'">
                <span class="font-medium">We couldn't verify you:</span>
                {{ customer?.rejection_reason }}
                Please fix the details below and submit again.
            </p>
        </div>

        <Form
            v-bind="update.form()"
            v-slot="{ errors, processing, progress }"
            class="space-y-8"
        >
            <section class="space-y-6">
                <Heading variant="small" title="Identity" />

                <div class="grid gap-6 sm:grid-cols-2">
                    <FormField
                        label="National ID number"
                        for="national_id_number"
                        :error="errors.national_id_number"
                    >
                        <Input
                            id="national_id_number"
                            name="national_id_number"
                            :default-value="customer?.national_id_number"
                            required
                            maxlength="30"
                            class="uppercase"
                        />
                    </FormField>

                    <FormField
                        label="Date of birth"
                        for="date_of_birth"
                        :error="errors.date_of_birth"
                        :hint="`You must be at least ${minimumAge}.`"
                    >
                        <Input
                            id="date_of_birth"
                            name="date_of_birth"
                            type="date"
                            :max="latestBirthDate"
                            :default-value="
                                customer?.date_of_birth?.slice(0, 10)
                            "
                            required
                        />
                    </FormField>
                </div>

                <FormField
                    label="Address"
                    for="address"
                    :error="errors.address"
                >
                    <Input
                        id="address"
                        name="address"
                        :default-value="customer?.address"
                        required
                        maxlength="255"
                        placeholder="House, street, area and city"
                    />
                </FormField>

                <FormField
                    label="Photo or scan of your national ID"
                    for="id_image"
                    :error="errors.id_image"
                    hint="JPG, PNG, WebP or PDF, up to 5 MB."
                >
                    <div class="flex flex-wrap items-center gap-3">
                        <input
                            id="id_image"
                            type="file"
                            name="id_image"
                            accept="image/jpeg,image/png,image/webp,application/pdf"
                            :required="!documents.id"
                            :class="fileInputClass"
                        />
                        <a
                            v-if="documents.id"
                            :href="documents.id"
                            target="_blank"
                            rel="noopener"
                            class="text-xs underline underline-offset-4"
                        >
                            View current document
                        </a>
                    </div>
                </FormField>
            </section>

            <section class="space-y-6">
                <Heading
                    variant="small"
                    title="Driving licence"
                    description="You can add this later, but you'll need it to book."
                />

                <div class="grid gap-6 sm:grid-cols-3">
                    <FormField
                        label="Licence number"
                        for="licence_number"
                        :error="errors.licence_number"
                    >
                        <Input
                            id="licence_number"
                            name="licence_number"
                            :default-value="customer?.licence_number ?? ''"
                            maxlength="30"
                            class="uppercase"
                        />
                    </FormField>

                    <FormField
                        label="Class"
                        for="licence_class"
                        :error="errors.licence_class"
                    >
                        <NativeSelect
                            id="licence_class"
                            name="licence_class"
                            v-model="licenceClass"
                            :options="licenceClasses"
                            placeholder="Choose"
                        />
                    </FormField>

                    <FormField
                        label="Expiry date"
                        for="licence_expiry"
                        :error="errors.licence_expiry"
                    >
                        <Input
                            id="licence_expiry"
                            name="licence_expiry"
                            type="date"
                            :min="today"
                            :default-value="
                                customer?.licence_expiry?.slice(0, 10) ?? ''
                            "
                        />
                    </FormField>
                </div>

                <FormField
                    label="Photo or scan of your licence"
                    for="licence_image"
                    :error="errors.licence_image"
                    hint="JPG, PNG, WebP or PDF, up to 5 MB."
                >
                    <div class="flex flex-wrap items-center gap-3">
                        <input
                            id="licence_image"
                            type="file"
                            name="licence_image"
                            accept="image/jpeg,image/png,image/webp,application/pdf"
                            :class="fileInputClass"
                        />
                        <a
                            v-if="documents.licence"
                            :href="documents.licence"
                            target="_blank"
                            rel="noopener"
                            class="text-xs underline underline-offset-4"
                        >
                            View current document
                        </a>
                    </div>
                </FormField>
            </section>

            <div class="flex items-center gap-3">
                <Button type="submit" :disabled="processing">
                    {{
                        customer ? 'Save and submit' : 'Submit for verification'
                    }}
                </Button>
                <span v-if="progress" class="text-xs text-muted-foreground">
                    Uploading… {{ progress.percentage }}%
                </span>
            </div>
        </Form>
    </div>
</template>
