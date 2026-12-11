<script setup lang="ts">
import { computed } from 'vue';
import { humanize } from '@/lib/format';

/**
 * A small coloured pill for any status enum value. Colours are muted to suit the neutral palette.
 */
const props = defineProps<{
    status: string;
    label?: string;
}>();

const tones: Record<string, string> = {
    // good
    available: 'green',
    verified: 'green',
    active: 'green',
    successful: 'green',
    completed: 'green',
    paid: 'green',
    // in progress
    pending: 'amber',
    pending_payment: 'amber',
    reserved: 'blue',
    rented: 'blue',
    confirmed: 'blue',
    in_progress: 'blue',
    // needs attention
    maintenance: 'amber',
    overdue: 'red',
    rejected: 'red',
    failed: 'red',
    unpaid: 'red',
    // inactive
    retired: 'gray',
    inactive: 'gray',
    cancelled: 'gray',
    waived: 'gray',
};

const classes: Record<string, string> = {
    green: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300',
    amber: 'bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300',
    blue: 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300',
    red: 'bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-300',
    gray: 'bg-neutral-100 text-neutral-600 ring-neutral-500/20 dark:bg-neutral-500/10 dark:text-neutral-300',
};

const tone = computed(() => classes[tones[props.status] ?? 'gray']);
</script>

<template>
    <span
        class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium whitespace-nowrap ring-1 ring-inset"
        :class="tone"
    >
        {{ label ?? humanize(status) }}
    </span>
</template>
