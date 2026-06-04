<script setup>
import { cn } from '@/lib/utils.js';

const props = defineProps({
    orientation: { type: String, default: 'horizontal' },
    decorative: { type: Boolean, default: true },
    class: { type: [String, Array, Object], default: '' },
});
</script>

<template>
    <div
        role="separator"
        :aria-orientation="orientation"
        :class="cn(
            'shrink-0 bg-border',
            orientation === 'horizontal' ? 'h-[1px] w-full' : 'h-full w-[1px]',
            props.class,
        )"
    />
</template>
