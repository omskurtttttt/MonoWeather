<template>
    <div class="md:col-span-2 xl:col-span-3 border border-border bg-card p-6">
        <p class="text-xs text-muted-foreground uppercase tracking-widest mb-4">Hourly Forecast</p>
        <div 
            class="flex gap-4 overflow-x-auto pb-4 custom-scrollbar focus:outline-none focus-visible:ring-1 focus-visible:ring-ring"
            tabindex="0"
            role="region"
            aria-label="Hourly weather forecast timeline"
        >
            <div
                v-for="(hour, index) in hourlyData"
                :key="index"
                :class="[
                    'flex-shrink-0 flex flex-col items-center gap-3 px-4 py-3 border min-w-[72px] transition-colors',
                    hour.isCurrent 
                        ? 'bg-muted border-foreground' 
                        : 'border-border'
                ]"
            >
                <span class="text-[10px] text-muted-foreground tracking-widest">{{ hour.timeDisplay }}</span>
                <component :is="hour.iconComponent" :size="20" :stroke-width="1.5" class="text-foreground" />
                <span class="text-sm font-semibold tabular-nums">{{ hour.tempDisplay }}</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { formatHour, isCurrentHour } from '@/Utils/dateHelpers';
import { formatTemperature } from '@/Utils/units';
import { getWeatherIcon } from '@/Utils/weatherCodes';
import * as LucideIcons from 'lucide-vue-next';
import { usePreferences } from '@/Composables/usePreferences';

const props = defineProps({
    hourly: {
        type: Object,
        default: () => ({})
    },
    timezone: {
        type: String,
        default: null
    },
    utcOffsetSeconds: {
        type: Number,
        default: null
    }
});

const { tempUnit, timeFormat } = usePreferences();

const hourlyData = computed(() => {
    if (!props.hourly?.time || !props.hourly.time.length) return [];

    return props.hourly.time.map((timeStr, index) => {
        const temp = props.hourly.temperature[index];
        const code = props.hourly.weather_code[index];
        const isDay = props.hourly.is_day[index];
        
        const iconName = getWeatherIcon(code, !!isDay);
        
        return {
            timeDisplay: formatHour(timeStr, timeFormat.value),
            tempDisplay: formatTemperature(temp, tempUnit.value, false),
            iconComponent: LucideIcons[iconName] || LucideIcons.Cloud,
            isCurrent: isCurrentHour(timeStr, props.timezone, props.utcOffsetSeconds),
        };
    });
});
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    height: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: var(--color-background);
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: var(--color-border);
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: var(--color-ring);
}
</style>
