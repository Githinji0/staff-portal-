<script setup>
import { cn } from '@/lib/utils.js';

const props = defineProps({
    class: { type: [String, Array, Object], default: '' },
});
</script>

<template>
    <div :class="cn('inline-flex items-center rounded-md shadow-sm [&>button]:rounded-none [&>button]:shadow-none first:[&>button]:rounded-l-md last:[&>button]:rounded-r-md [&>button]:border-r last:[&>button]:border-r-0', props.class)">
        <slot />
    </div>
</template>
