<script setup>
import { cn } from '@/lib/utils';
import { inject } from 'vue';

const props = defineProps({
    value: { type: String, required: true },
    class: { type: String, default: '' },
});

const active = inject('tabs:active');
</script>

<template>
    <div v-if="active === value" :class="cn('mt-2 ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 animate-fade-in', props.class)">
        <slot />
    </div>
</template>
