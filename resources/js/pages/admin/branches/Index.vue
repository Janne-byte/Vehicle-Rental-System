<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { watchDebounced } from '@vueuse/core';
import { ref } from 'vue';
import ConfirmDialog from '@/components/ConfirmDialog.vue';
import Heading from '@/components/Heading.vue';
import Pagination from '@/components/Pagination.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { create, destroy, edit, index } from '@/routes/admin/branches';
import type { Branch, Paginated } from '@/types/models';

const props = defineProps<{
    branches: Paginated<Branch>;
    filters: { search: string };
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Branches', href: index() }],
    },
});

const search = ref(props.filters.search ?? '');

watchDebounced(
    search,
    (value) => {
        router.get(
            index.url({ query: { search: value || undefined } }),
            {},
            { preserveState: true, replace: true },
        );
    },
    { debounce: 300 },
);
</script>

<template>
    <Head title="Branches" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading
                title="Branches"
                description="Locations where customers pick up and return vehicles"
            />
            <Button as-child>
                <Link :href="create()">Add branch</Link>
            </Button>
        </div>

        <Input
            v-model="search"
            type="search"
            placeholder="Search by name or city"
            class="max-w-sm"
        />

        <div class="overflow-x-auto rounded-lg border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 font-medium">Name</th>
                        <th class="px-4 py-3 font-medium">City</th>
                        <th class="px-4 py-3 font-medium">Phone</th>
                        <th class="px-4 py-3 text-right font-medium">
                            Vehicles
                        </th>
                        <th class="px-4 py-3 text-right font-medium">Staff</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="branch in branches.data" :key="branch.id">
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ branch.name }}</div>
                            <div class="text-xs text-muted-foreground">
                                {{ branch.address }}
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ branch.city }}</td>
                        <td class="px-4 py-3">{{ branch.phone }}</td>
                        <td class="px-4 py-3 text-right">
                            {{ branch.vehicles_count }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            {{ branch.staff_count }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <Button variant="outline" size="sm" as-child>
                                    <Link :href="edit(branch.id)">Edit</Link>
                                </Button>
                                <ConfirmDialog
                                    :action="destroy.form(branch.id)"
                                    :title="`Delete ${branch.name}?`"
                                    description="A branch can only be deleted when it has no staff, vehicles or bookings."
                                />
                            </div>
                        </td>
                    </tr>
                    <tr v-if="branches.data.length === 0">
                        <td
                            colspan="6"
                            class="px-4 py-10 text-center text-muted-foreground"
                        >
                            No branches found.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :paginator="branches" />
    </div>
</template>
