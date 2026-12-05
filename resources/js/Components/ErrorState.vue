<template>
    <div class="border border-destructive/50 bg-destructive/10 p-8 flex flex-col items-center justify-center text-center min-h-[300px]">
        <AlertTriangle :size="32" :stroke-width="1.5" class="text-destructive mb-4" aria-hidden="true" />
        <h3 class="text-lg font-semibold tracking-tight text-foreground mb-2">{{ title }}</h3>
        <p class="text-sm text-muted-foreground max-w-md mb-6">{{ message }}</p>
        
        <button 
            type="button"
            @click="$emit('retry')"
            class="px-4 py-2 bg-foreground text-background text-xs font-medium uppercase tracking-widest hover:bg-foreground/90 transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer"
        >
            Try Again
        </button>
    </div>
</template>

<script setup>
import { AlertTriangle } from 'lucide-vue-next';

defineProps({
    title: {
        type: String,
        default: 'Data Unavailable'
    },
    message: {
        type: String,
        default: 'We encountered an error while fetching the weather data.'
    }
});

defineEmits(['retry']);
</script>
