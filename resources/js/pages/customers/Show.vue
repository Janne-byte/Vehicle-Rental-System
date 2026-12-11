<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { FileText } from '@lucide/vue';
import { computed, ref } from 'vue';
import FormField from '@/components/FormField.vue';
import Heading from '@/components/Heading.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { formatDate, formatDateTime } from '@/lib/format';
import { index } from '@/routes/customers';
import { update } from '@/routes/customers/verification';
import type { Customer } from '@/types/models';

type Document = { url: string; isPdf: boolean } | null;

const props = defineProps<{
    customer: Customer;
    documents: { id: Document; licence: Document };
    licence: { classLabel: string | null; isValid: boolean };
    can: { verify: boolean };
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Customers', href: index() }],
    },
});

const decision = ref<'verified' | 'rejected'>('verified');

function age(dateOfBirth: string): number {
    const dob = new Date(`${dateOfBirth}T00:00:00`);
    const now = new Date();
    let years = now.getFullYear() - dob.getFullYear();

    if (
        now.getMonth() < dob.getMonth() ||
        (now.getMonth() === dob.getMonth() && now.getDate() < dob.getDate())
    ) {
        years--;
    }

    return years;
}

const details = computed(() => [
    ['Email', props.customer.user?.email],
    ['Phone', props.customer.user?.phone],
    ['National ID', props.customer.national_id_number],
    [
        'Date of birth',
        `${formatDate(props.customer.date_of_birth)} (age ${age(props.customer.date_of_birth)})`,
    ],
    ['Address', props.customer.address],
    ['Registered', formatDate(props.customer.user?.created_at)],
]);

const documentList = computed(() => [
    { key: 'id', title: 'National ID', doc: props.documents.id },
    { key: 'licence', title: 'Driving licence', doc: props.documents.licence },
]);
</script>

<template>
    <Head :title="customer.user?.name ?? 'Customer'" />

    <div class="flex flex-col gap-8 p-4">
        <header class="space-y-0.5">
            <div class="flex items-center gap-3">
                <h2 class="text-xl font-semibold tracking-tight">
                    {{ customer.user?.name }}
                </h2>
                <StatusBadge :status="customer.verification_status" />
            </div>
            <p
                v-if="customer.verified_at && customer.verifier"
                class="text-sm text-muted-foreground"
            >
                {{
                    customer.verification_status === 'verified'
                        ? 'Verified'
                        : 'Rejected'
                }}
                by {{ customer.verifier.name }} on
                {{ formatDateTime(customer.verified_at) }}
            </p>
        </header>

        <p
            v-if="
                customer.verification_status === 'rejected' &&
                customer.rejection_reason
            "
            class="rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-800 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300"
        >
            <span class="font-medium">Rejection reason:</span>
            {{ customer.rejection_reason }}
        </p>

        <div class="grid gap-8 lg:grid-cols-2">
            <section class="space-y-4">
                <Heading variant="small" title="Personal details" />
                <dl class="grid gap-4 rounded-lg border p-4 text-sm">
                    <div v-for="[label, value] in details" :key="label">
                        <dt class="text-muted-foreground">{{ label }}</dt>
                        <dd class="font-medium">{{ value }}</dd>
                    </div>
                </dl>

                <Heading variant="small" title="Driving licence" />
                <dl
                    v-if="customer.licence_number"
                    class="grid gap-4 rounded-lg border p-4 text-sm"
                >
                    <div>
                        <dt class="text-muted-foreground">Licence number</dt>
                        <dd class="font-medium">
                            {{ customer.licence_number }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Class</dt>
                        <dd class="font-medium">{{ licence.classLabel }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Expires</dt>
                        <dd class="flex items-center gap-2 font-medium">
                            {{ formatDate(customer.licence_expiry) }}
                            <StatusBadge
                                v-if="!licence.isValid"
                                status="failed"
                                label="Expired"
                            />
                        </dd>
                    </div>
                </dl>
                <p
                    v-else
                    class="rounded-lg border border-dashed p-4 text-sm text-muted-foreground"
                >
                    No licence added. The customer can be verified, but can't
                    book until they add a valid licence.
                </p>
            </section>

            <section class="space-y-4">
                <Heading
                    variant="small"
                    title="Documents"
                    description="Check the documents match the details on the left."
                />
                <div
                    v-for="item in documentList"
                    :key="item.key"
                    class="overflow-hidden rounded-lg border"
                >
                    <div
                        class="flex items-center justify-between border-b bg-muted/40 px-3 py-2 text-sm font-medium"
                    >
                        {{ item.title }}
                        <a
                            v-if="item.doc"
                            :href="item.doc.url"
                            target="_blank"
                            rel="noopener"
                            class="text-xs font-normal underline underline-offset-4"
                        >
                            Open full size
                        </a>
                    </div>
                    <template v-if="item.doc">
                        <a
                            v-if="item.doc.isPdf"
                            :href="item.doc.url"
                            target="_blank"
                            rel="noopener"
                            class="flex items-center gap-2 p-6 text-sm hover:bg-muted/40"
                        >
                            <FileText class="size-5" /> Open PDF document
                        </a>
                        <img
                            v-else
                            :src="item.doc.url"
                            :alt="item.title"
                            class="max-h-96 w-full bg-muted object-contain"
                        />
                    </template>
                    <p v-else class="p-6 text-sm text-muted-foreground">
                        Not uploaded.
                    </p>
                </div>
            </section>
        </div>

        <section v-if="can.verify" class="max-w-2xl space-y-4">
            <Heading
                variant="small"
                title="Decision"
                description="The customer is emailed when you save."
            />

            <Form
                v-bind="update.form(customer.id)"
                v-slot="{ errors, processing }"
                class="space-y-4 rounded-lg border p-4"
            >
                <div class="flex flex-col gap-3 text-sm sm:flex-row sm:gap-6">
                    <label class="flex items-center gap-2">
                        <input
                            v-model="decision"
                            type="radio"
                            name="decision"
                            value="verified"
                            class="size-4"
                        />
                        Documents are valid: verify
                    </label>
                    <label class="flex items-center gap-2">
                        <input
                            v-model="decision"
                            type="radio"
                            name="decision"
                            value="rejected"
                            class="size-4"
                        />
                        Something is wrong: reject
                    </label>
                </div>

                <FormField
                    v-if="decision === 'rejected'"
                    label="Reason (shown to the customer)"
                    for="rejection_reason"
                    :error="errors.rejection_reason"
                >
                    <textarea
                        id="rejection_reason"
                        name="rejection_reason"
                        rows="3"
                        maxlength="255"
                        required
                        placeholder="e.g. The licence photo is blurred. Please upload a clearer picture."
                        class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 dark:bg-input/30"
                    ></textarea>
                </FormField>

                <Button
                    type="submit"
                    :variant="
                        decision === 'rejected' ? 'destructive' : 'default'
                    "
                    :disabled="processing"
                >
                    {{
                        decision === 'rejected'
                            ? 'Reject documents'
                            : 'Verify customer'
                    }}
                </Button>
            </Form>
        </section>
    </div>
</template>
