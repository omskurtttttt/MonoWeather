<template>
    <DetailCard title="Wind" icon="Wind">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-2xl font-semibold tabular-nums">{{ windSpeedDisplay }}</p>
                <p class="text-xs text-muted-foreground mt-1 tabular-nums">Gusts: {{ windGustsDisplay }}</p>
            </div>

            <div class="flex items-center justify-center w-12 h-12 border border-border bg-background relative shrink-0">
                <span class="absolute top-0.5 text-[8px] text-muted-foreground leading-none" aria-hidden="true">N</span>
                <Navigation
                    :size="15"
                    :stroke-width="1.5"
                    class="text-foreground"
                    aria-hidden="true"
                    :style="{ transform: `rotate(${windDirection || 0}deg)` }"
                />
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-border flex justify-between items-center">
            <span class="text-[10px] text-muted-foreground uppercase tracking-widest">Bearing</span>
            <span class="text-xs font-semibold tabular-nums">
                {{ windDirectionLabel }}<span v-if="windDirection != null" class="text-muted-foreground font-normal"> ({{ Math.round(windDirection) }}°)</span>
            </span>
        </div>
    </DetailCard>
</template>

<script setup>
import { computed } from 'vue';
import DetailCard from './DetailCard.vue';
import { Navigation } from 'lucide-vue-next';
import { formatWindSpeed } from '@/Utils/units';
import { getWindDirection } from '@/Utils/weatherCodes';
import { usePreferences } from '@/Composables/usePreferences';

const props = defineProps({
    windSpeed: Number,
    windGusts: Number,
    windDirection: Number,
});

const { windUnit } = usePreferences();

const windSpeedDisplay = computed(() => formatWindSpeed(props.windSpeed, windUnit.value));
const windGustsDisplay = computed(() => formatWindSpeed(props.windGusts, windUnit.value));
const windDirectionLabel = computed(() => getWindDirection(props.windDirection));
</script>
