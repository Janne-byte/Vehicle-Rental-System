<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import ConfirmDialog from '@/components/ConfirmDialog.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { create, destroy, edit, index } from '@/routes/admin/vehicle-types';
import type { VehicleType } from '@/types/models';

defineProps<{
    vehicleTypes: VehicleType[];
    licenceClasses: Record<string, string>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Vehicle types', href: index() }],
    },
});
</script>

<template>
    <Head title="Vehicle types" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading
                title="Vehicle types"
                description="Each type sets the licence class a customer needs to book it"
            />
            <Button as-child>
                <Link :href="create()">Add vehicle type</Link>
            </Button>
        </div>

        <div class="overflow-x-auto rounded-lg border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 font-medium">Name</th>
                        <th class="px-4 py-3 font-medium">Licence needed</th>
                        <th class="px-4 py-3 text-right font-medium">
                            Vehicles
                        </th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="type in vehicleTypes" :key="type.id">
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ type.name }}</div>
                            <div
                                v-if="type.description"
                                class="max-w-md text-xs text-muted-foreground"
                            >
                                {{ type.description }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            {{
                                type.required_licence_class
                                    ? (licenceClasses[
                                          type.required_licence_class
                                      ] ?? type.required_licence_class)
                                    : 'None'
                            }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            {{ type.vehicles_count }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <Button variant="outline" size="sm" as-child>
                                    <Link :href="edit(type.id)">Edit</Link>
                                </Button>
                                <ConfirmDialog
                                    :action="destroy.form(type.id)"
                                    :title="`Delete ${type.name}?`"
                                    description="A vehicle type can only be deleted when no vehicles use it."
                                />
                            </div>
                        </td>
                    </tr>
                    <tr v-if="vehicleTypes.length === 0">
                        <td
                            colspan="4"
                            class="px-4 py-10 text-center text-muted-foreground"
                        >
                            No vehicle types yet.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
