<script setup>
import { cn } from '@/lib/utils';
import { X } from 'lucide-vue-next';

const props = defineProps({
    open: { type: Boolean, default: false },
    onClose: { type: Function, default: () => {} },
    title: { type: String, default: '' },
    description: { type: String, default: '' },
    class: { type: String, default: '' },
});
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition-all duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-all duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="open" class="fixed inset-0 z-50 bg-black/40" @click="onClose" />
        </Transition>
        <Transition
            enter-active-class="transition-all duration-200 ease-out"
            enter-from-class="opacity-0 scale-95 translate-y-2"
            enter-to-class="opacity-100 scale-100 translate-y-0"
            leave-active-class="transition-all duration-150 ease-in"
            leave-from-class="opacity-100 scale-100 translate-y-0"
            leave-to-class="opacity-0 scale-95 translate-y-2"
        >
            <div v-if="open" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div :class="cn('relative w-full max-w-lg rounded-lg border bg-card p-6 text-card-foreground shadow-lg', props.class)">
                    <button @click="onClose" class="absolute right-4 top-4 rounded-sm opacity-70 ring-offset-background transition-opacity hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                        <X class="h-4 w-4" />
                    </button>
                    <div v-if="title" class="mb-2 text-lg font-semibold leading-none tracking-tight">{{ title }}</div>
                    <div v-if="description" class="mb-4 text-sm text-muted-foreground">{{ description }}</div>
                    <slot />
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
