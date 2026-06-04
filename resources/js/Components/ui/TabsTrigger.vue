<script setup>
import { cn } from '@/lib/utils';
import { inject } from 'vue';

const props = defineProps({
    value: { type: String, required: true },
    class: { type: String, default: '' },
});

const active = inject('tabs:active');
const setActive = inject('tabs:setActive');
</script>

<template>
    <button
        @click="setActive(value)"
        :class="cn('inline-flex items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50', active === value ? 'bg-background text-foreground shadow-sm' : 'hover:bg-background/50 hover:text-foreground', props.class)"
    >
        <slot />
    </button>
</template>
