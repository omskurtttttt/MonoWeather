<template>
    <DetailCard title="Precipitation" icon="CloudRain">
        <div class="flex justify-between items-end mb-5">
            <div>
                <p class="text-2xl font-semibold tabular-nums">{{ precipitationDisplay }}</p>
                <p class="text-xs text-muted-foreground mt-1">Current</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mt-auto pt-4 border-t border-border">
            <div>
                <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Visibility</p>
                <p class="text-sm font-semibold tabular-nums mt-1">{{ visibilityDisplay }}</p>
            </div>
            <div>
                <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Daily Sum</p>
                <p class="text-sm font-semibold tabular-nums mt-1">{{ dailySumDisplay }}</p>
            </div>
        </div>
    </DetailCard>
</template>

<script setup>
import { computed } from 'vue';
import DetailCard from './DetailCard.vue';
import { formatPrecipitation, formatVisibility } from '@/Utils/units';
import { usePreferences } from '@/Composables/usePreferences';

const props = defineProps({
    precipitation: Number,
    visibility: Number,
    dailySum: Number,
});

const { precipUnit } = usePreferences();

const precipitationDisplay = computed(() => formatPrecipitation(props.precipitation, precipUnit.value));
const visibilityDisplay = computed(() => formatVisibility(props.visibility));
const dailySumDisplay = computed(() => formatPrecipitation(props.dailySum, precipUnit.value));
</script>
