<template>
    <DetailCard title="Wind" icon="Wind">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-2xl font-semibold tabular-nums">{{ windSpeedDisplay }}</p>
                <p class="text-xs text-muted-foreground mt-1 tabular-nums">Gusts: {{ windGustsDisplay }}</p>
            </div>
            
            <div class="flex flex-col items-center justify-center w-12 h-12 rounded-full border border-border relative">
                <!-- Compass Arrow -->
                <Navigation 
                    :size="16" 
                    :stroke-width="1.5" 
                    class="text-foreground absolute"
                    :style="{ transform: `rotate(${windDirection || 0}deg)` }"
                />
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-border flex justify-between items-center">
            <span class="text-[10px] text-muted-foreground uppercase tracking-widest">Direction</span>
            <span class="text-xs font-semibold tabular-nums">{{ windDirectionLabel }}</span>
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
    windDirection: Number, // Degrees 0-360
});

const { windUnit } = usePreferences();

const windSpeedDisplay = computed(() => formatWindSpeed(props.windSpeed, windUnit.value));
const windGustsDisplay = computed(() => formatWindSpeed(props.windGusts, windUnit.value));
const windDirectionLabel = computed(() => getWindDirection(props.windDirection));
</script>
