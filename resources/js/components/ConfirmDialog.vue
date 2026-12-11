<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import type { RouteFormDefinition } from '@/wayfinder';

/**
 * A button that opens a confirmation dialog and then submits a form,
 * e.g. a delete. Pass the route's `.form()` definition as `action`.
 */
withDefaults(
    defineProps<{
        action: RouteFormDefinition<'post' | 'get'>;
        title: string;
        description?: string;
        confirmLabel?: string;
        triggerLabel?: string;
        variant?: 'destructive' | 'default' | 'outline' | 'secondary' | 'ghost';
        size?: 'default' | 'sm';
    }>(),
    {
        confirmLabel: 'Delete',
        triggerLabel: 'Delete',
        variant: 'destructive',
        size: 'sm',
    },
);

const open = ref(false);
</script>

<template>
    <Dialog v-model:open="open">
        <DialogTrigger as-child>
            <slot name="trigger">
                <Button :variant="variant" :size="size" type="button">
                    {{ triggerLabel }}
                </Button>
            </slot>
        </DialogTrigger>
        <DialogContent>
            <Form
                v-bind="action"
                :options="{ preserveScroll: true }"
                @finish="open = false"
                v-slot="{ processing }"
                class="space-y-6"
            >
                <DialogHeader class="space-y-3">
                    <DialogTitle>{{ title }}</DialogTitle>
                    <DialogDescription v-if="description">
                        {{ description }}
                    </DialogDescription>
                </DialogHeader>

                <DialogFooter class="gap-2">
                    <DialogClose as-child>
                        <Button variant="secondary" type="button">
                            Cancel
                        </Button>
                    </DialogClose>
                    <Button
                        type="submit"
                        :variant="variant"
                        :disabled="processing"
                    >
                        {{ confirmLabel }}
                    </Button>
                </DialogFooter>
            </Form>
        </DialogContent>
    </Dialog>
</template>
