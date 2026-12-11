<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Paginated } from '@/types/models';

defineProps<{
    paginator: Paginated<unknown>;
}>();

// Laravel's labels include HTML entities ("&laquo; Previous").
function label(text: string): string {
    return text.replace('&laquo;', '‹').replace('&raquo;', '›');
}
</script>

<template>
    <div
        v-if="paginator.total > 0"
        class="flex flex-col items-center justify-between gap-3 text-sm text-muted-foreground sm:flex-row"
    >
        <p>
            Showing {{ paginator.from }}–{{ paginator.to }} of
            {{ paginator.total }}
        </p>

        <nav v-if="paginator.last_page > 1" class="flex flex-wrap gap-1">
            <template v-for="(link, i) in paginator.links" :key="i">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    preserve-state
                    class="rounded-md border px-3 py-1"
                    :class="
                        link.active
                            ? 'border-foreground bg-foreground text-background'
                            : 'hover:bg-accent'
                    "
                >
                    {{ label(link.label) }}
                </Link>
                <span v-else class="rounded-md border px-3 py-1 opacity-50">
                    {{ label(link.label) }}
                </span>
            </template>
        </nav>
    </div>
</template>
