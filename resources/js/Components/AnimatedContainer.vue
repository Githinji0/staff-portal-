<script setup lang="ts">
import { cn } from '@/lib/utils';
import { useAnimate } from '@/composables/useAnimate';

interface Props {
    class?: string;
    delay?: number;
    animation?: 'fade-in' | 'fade-in-left' | 'fade-in-right' | 'slide-up' | 'scale-in';
}

const props = withDefaults(defineProps<Props>(), {
    animation: 'fade-in',
    delay: 0,
});

const el = useAnimate(`animate-${props.animation}`);
</script>

<template>
    <div ref="el" :class="cn('opacity-0', props.class)" :style="{ transitionDelay: `${props.delay}ms` }">
        <slot />
    </div>
</template>
