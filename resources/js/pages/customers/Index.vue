<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { watchDebounced } from '@vueuse/core';
import { computed, ref } from 'vue';
import Heading from '@/components/Heading.vue';
import Pagination from '@/components/Pagination.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { Input } from '@/components/ui/input';
import { formatDateTime } from '@/lib/format';
import { index, show } from '@/routes/customers';
import type { Customer, Paginated } from '@/types/models';

const props = defineProps<{
    customers: Paginated<Customer>;
    filters: { status: string; search: string };
    counts: Partial<Record<'pending' | 'verified' | 'rejected', number>>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Customers', href: index() }],
    },
});

const tabs = computed(() => [
    { value: 'pending', label: 'Waiting', count: props.counts.pending ?? 0 },
    { value: 'verified', label: 'Verified', count: props.counts.verified ?? 0 },
    { value: 'rejected', label: 'Rejected', count: props.counts.rejected ?? 0 },
    { value: 'all', label: 'All', count: null },
]);

const search = ref(props.filters.search ?? '');

function filterUrl(status: string, term = search.value): string {
    return index.url({ query: { status, search: term || undefined } });
}

watchDebounced(
    search,
    (value) => {
        router.get(
            filterUrl(props.filters.status, value),
            {},
            { preserveState: true, replace: true },
        );
    },
    { debounce: 300 },
);
</script>

<template>
    <Head title="Customers" />

    <div class="flex flex-col gap-6 p-4">
        <Heading
            title="Customers"
            description="Check customers' ID and licence documents before they can book"
        />

        <div class="flex flex-wrap items-center justify-between gap-4">
            <nav class="flex gap-1 rounded-lg bg-muted p-1 text-sm">
                <Link
                    v-for="tab in tabs"
                    :key="tab.value"
                    :href="filterUrl(tab.value)"
                    preserve-state
                    class="rounded-md px-3 py-1.5"
                    :class="
                        filters.status === tab.value
                            ? 'bg-background font-medium shadow-xs'
                            : 'text-muted-foreground hover:text-foreground'
                    "
                >
                    {{ tab.label }}
                    <span v-if="tab.count !== null" class="ml-1 tabular-nums">
                        {{ tab.count }}
                    </span>
                </Link>
            </nav>

            <Input
                v-model="search"
                type="search"
                placeholder="Name, email, phone or national ID"
                class="max-w-xs"
            />
        </div>

        <div class="overflow-x-auto rounded-lg border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 font-medium">Customer</th>
                        <th class="px-4 py-3 font-medium">National ID</th>
                        <th class="px-4 py-3 font-medium">Licence</th>
                        <th class="px-4 py-3 font-medium">Last updated</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr
                        v-for="customer in customers.data"
                        :key="customer.id"
                        class="cursor-pointer hover:bg-muted/40"
                        @click="router.visit(show(customer.id))"
                    >
                        <td class="px-4 py-3">
                            <Link
                                :href="show(customer.id)"
                                class="font-medium hover:underline"
                                @click.stop
                            >
                                {{ customer.user?.name }}
                            </Link>
                            <div class="text-xs text-muted-foreground">
                                {{ customer.user?.email }} ·
                                {{ customer.user?.phone }}
                            </div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs">
                            {{ customer.national_id_number }}
                        </td>
                        <td class="px-4 py-3">
                            {{
                                customer.licence_class
                                    ? `Class ${customer.licence_class}`
                                    : 'None'
                            }}
                        </td>
                        <td class="px-4 py-3 text-muted-foreground">
                            {{ formatDateTime(customer.updated_at) }}
                        </td>
                        <td class="px-4 py-3">
                            <StatusBadge
                                :status="customer.verification_status"
                            />
                        </td>
                    </tr>
                    <tr v-if="customers.data.length === 0">
                        <td
                            colspan="5"
                            class="px-4 py-10 text-center text-muted-foreground"
                        >
                            {{
                                filters.status === 'pending' && !filters.search
                                    ? 'Nobody is waiting for verification.'
                                    : 'No customers found.'
                            }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :paginator="customers" />
    </div>
</template>
