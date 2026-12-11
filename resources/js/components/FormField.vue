<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Label } from '@/components/ui/label';

/**
 * Label + control (default slot) + hint + validation error, stacked.
 */
defineProps<{
    label: string;
    for: string;
    error?: string;
    hint?: string;
    optional?: boolean;
}>();
</script>

<template>
    <div class="grid gap-2">
        <Label :for="$props.for">
            {{ label }}
            <span v-if="optional" class="font-normal text-muted-foreground"
                >(optional)</span
            >
        </Label>
        <slot />
        <p v-if="hint" class="text-xs text-muted-foreground">{{ hint }}</p>
        <InputError :message="error" />
    </div>
</template>
