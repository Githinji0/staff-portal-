<script setup>
import { cn } from '@/lib/utils.js';

const props = defineProps({ class: { type: [String, Array, Object], default: '' } });
</script>

<template>
    <div :class="cn('w-full overflow-auto', props.class)">
        <table class="w-full caption-bottom text-sm">
            <slot />
        </table>
    </div>
</template>
