<template>
    <DetailCard title="Precipitation" icon="CloudRain">
        <div class="flex justify-between items-end mb-6">
            <div>
                <p class="text-2xl font-semibold tabular-nums">{{ precipitationDisplay }}</p>
                <p class="text-xs text-muted-foreground mt-1">Last 24h</p>
            </div>
        </div>
        
        <div class="mt-auto pt-4 border-t border-border flex justify-between items-center">
            <span class="text-[10px] text-muted-foreground uppercase tracking-widest">Visibility</span>
            <span class="text-sm font-semibold tabular-nums">{{ visibilityDisplay }}</span>
        </div>
    </DetailCard>
</template>

<script setup>
import { computed } from 'vue';
import DetailCard from './DetailCard.vue';
import { formatPrecipitation, formatVisibility } from '@/Utils/units';

const props = defineProps({
    precipitation: Number, // in mm
    visibility: Number, // visibility isn't directly in the weather data array we requested, but we'll prepare the prop. We can calculate daily sum.
});

const getPrecipUnit = () => {
    if (typeof window !== 'undefined') {
        return localStorage.getItem('monoweather-precip') || 'mm';
    }
    return 'mm';
};

const precipitationDisplay = computed(() => formatPrecipitation(props.precipitation, getPrecipUnit()));
const visibilityDisplay = computed(() => formatVisibility(props.visibility));
</script>
