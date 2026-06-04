<script setup>
import { cn } from '@/lib/utils';
import { ref, provide, inject, watch } from 'vue';

const props = defineProps({
    modelValue: { type: String, default: '' },
    class: { type: String, default: '' },
});

const emit = defineEmits(['update:modelValue']);
const active = ref(props.modelValue);

watch(() => props.modelValue, (v) => active.value = v);

provide('tabs:active', active);
provide('tabs:setActive', (v) => { active.value = v; emit('update:modelValue', v); });
</script>

<template>
    <div :class="props.class">
        <slot />
    </div>
</template>
