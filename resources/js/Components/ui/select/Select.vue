<script setup>
import { cn } from '@/lib/utils.js';
import {
    SelectRoot,
    SelectTrigger,
    SelectValue,
    SelectContent,
    SelectViewport,
    SelectItem,
    SelectItemIndicator,
    SelectItemText,
    SelectIcon,
} from 'radix-vue';
import { Check } from 'lucide-vue-next';

const props = defineProps({
    class: { type: [String, Array, Object], default: '' },
    modelValue: { type: [String, Number], default: '' },
    placeholder: { type: String, default: 'Select...' },
    options: { type: Array, default: () => [] },
    disabled: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <SelectRoot :model-value="modelValue" @update:model-value="emit('update:modelValue', $event)" :disabled="disabled">
        <SelectTrigger
            :class="cn('flex h-9 w-full items-center justify-between whitespace-nowrap rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-sm ring-offset-background placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-ring disabled:cursor-not-allowed disabled:opacity-50 [&>span]:line-clamp-1', props.class)"
        >
            <SelectValue :placeholder="placeholder" />
            <SelectIcon as-child>
                <svg class="h-4 w-4 opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
            </SelectIcon>
        </SelectTrigger>
        <SelectContent class="z-50 max-h-96 min-w-[8rem] overflow-hidden rounded-md border bg-popover text-popover-foreground shadow-md animate-in fade-in-80">
            <SelectViewport class="p-1">
                <SelectItem v-for="opt in options" :key="opt.value" :value="opt.value" class="relative flex w-full cursor-default select-none items-center rounded-sm py-1.5 pl-8 pr-2 text-sm outline-none focus:bg-accent focus:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50">
                    <span class="absolute left-2 flex h-3.5 w-3.5 items-center justify-center">
                        <SelectItemIndicator>
                            <Check class="h-4 w-4" />
                        </SelectItemIndicator>
                    </span>
                    <SelectItemText>{{ opt.label }}</SelectItemText>
                </SelectItem>
            </SelectViewport>
        </SelectContent>
    </SelectRoot>
</template>
