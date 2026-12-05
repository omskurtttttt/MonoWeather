<template>
    <div :class="['bg-card p-6 animate-pulse motion-reduce:animate-none flex flex-col justify-between', heightClass]">
        <div class="h-3 bg-muted w-1/3 mb-6"></div>
        <div class="space-y-3">
            <div class="h-10 bg-muted w-1/2"></div>
            <div class="h-3 bg-muted w-3/4"></div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    type: {
        type: String,
        default: 'standard',
    },
});

const heightClass = computed(() => {
    switch (props.type) {
        case 'hero':
            return 'min-h-[280px]';
        case 'tall':
            return 'min-h-[340px]';
        default:
            return 'min-h-[160px]';
    }
});
</script>
