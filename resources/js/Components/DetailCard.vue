<template>
    <div class="border border-border bg-card p-6 flex flex-col h-full">
        <div class="flex items-center gap-2 mb-4">
            <component v-if="iconComponent" :is="iconComponent" :size="16" :stroke-width="1.5" class="text-muted-foreground" />
            <p class="text-xs text-muted-foreground uppercase tracking-widest">{{ title }}</p>
        </div>
        <div class="flex-1 flex flex-col justify-end">
            <slot />
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import * as LucideIcons from 'lucide-vue-next';

const props = defineProps({
    title: {
        type: String,
        required: true
    },
    icon: {
        type: String,
        required: true
    }
});

const iconComponent = computed(() => {
    return LucideIcons[props.icon] || null;
});
</script>
