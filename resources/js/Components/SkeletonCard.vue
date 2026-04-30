<template>
    <div :class="['border border-border bg-card p-6 animate-pulse flex flex-col', heightClass]">
        <div class="h-4 bg-muted w-1/3 mb-6"></div>
        <div class="flex-1"></div>
        <div class="space-y-3">
            <div class="h-10 bg-muted w-1/2"></div>
            <div class="h-4 bg-muted w-3/4"></div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    type: {
        type: String,
        default: 'standard' // standard, hero, tall
    }
});

const heightClass = computed(() => {
    switch (props.type) {
        case 'hero': return 'min-h-[240px]';
        case 'tall': return 'min-h-[320px]';
        default: return 'min-h-[160px]';
    }
});
</script>
