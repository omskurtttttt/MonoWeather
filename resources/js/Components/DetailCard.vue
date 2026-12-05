<template>
    <div class="bg-card p-6 flex flex-col justify-between h-full">
        <div class="flex items-center justify-between gap-2 mb-4">
            <p class="text-[10px] text-muted-foreground uppercase tracking-widest">{{ title }}</p>
            <component v-if="iconComponent" :is="iconComponent" :size="15" :stroke-width="1.5" class="text-muted-foreground" aria-hidden="true" />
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
        required: true,
    },
    icon: {
        type: String,
        required: true,
    },
});

const iconComponent = computed(() => {
    return LucideIcons[props.icon] || null;
});
</script>
