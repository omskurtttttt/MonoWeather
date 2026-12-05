<template>
    <div class="bg-card flex flex-col h-full">
        <div class="px-6 py-4 border-b border-border flex items-center justify-between">
            <p class="text-xs text-muted-foreground uppercase tracking-widest">7-Day Outlook</p>
            <span class="text-[10px] text-muted-foreground uppercase tracking-widest">Range</span>
        </div>

        <div class="flex flex-col divide-y divide-border flex-1">
            <div
                v-for="(day, index) in dailyData"
                :key="index"
                :class="[
                    'px-6 py-3.5 flex items-center gap-4 text-xs',
                    index === 0 ? 'bg-muted/60' : ''
                ]"
            >
                <!-- Day Name -->
                <div class="w-16 shrink-0 flex items-center gap-1.5">
                    <span
                        v-if="index === 0"
                        class="px-1.5 py-0.5 bg-foreground text-background text-[10px] font-semibold uppercase tracking-wider"
                    >
                        Today
                    </span>
                    <span v-else class="font-medium">{{ day.dayName }}</span>
                </div>

                <!-- Icon & Precipitation -->
                <div class="w-20 shrink-0 flex items-center gap-2">
                    <component :is="day.iconComponent" :size="16" :stroke-width="1.5" class="text-foreground shrink-0" aria-hidden="true" />
                    <span v-if="day.precipChance > 0" class="text-[10px] text-muted-foreground tabular-nums">
                        {{ day.precipChance }}%
                    </span>
                </div>

                <!-- Temperature Bar Area -->
                <div class="flex-1 flex items-center gap-3 min-w-0">
                    <span class="w-8 text-right text-muted-foreground tabular-nums">{{ day.minTempDisplay }}</span>

                    <div class="flex-1 h-2 bg-muted border border-border relative overflow-hidden">
                        <div
                            class="absolute h-full bg-foreground"
                            :style="{
                                left: `${day.barLeft}%`,
                                width: `${day.barWidth}%`,
                            }"
                        ></div>
                    </div>

                    <span class="w-8 text-left font-semibold tabular-nums">{{ day.maxTempDisplay }}</span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { getDayOfWeek } from '@/Utils/dateHelpers';
import { formatTemperature } from '@/Utils/units';
import { getWeatherIcon } from '@/Utils/weatherCodes';
import * as LucideIcons from 'lucide-vue-next';
import { usePreferences } from '@/Composables/usePreferences';

const props = defineProps({
    daily: {
        type: Object,
        default: () => ({}),
    },
});

const { tempUnit } = usePreferences();

const dailyData = computed(() => {
    if (!props.daily?.time || !props.daily.time.length) return [];

    const minTemps = props.daily.temperature_min;
    const maxTemps = props.daily.temperature_max;

    const weeklyMin = Math.min(...minTemps);
    const weeklyMax = Math.max(...maxTemps);
    const range = weeklyMax - weeklyMin || 1;

    return props.daily.time.map((timeStr, index) => {
        const minT = minTemps[index];
        const maxT = maxTemps[index];
        const code = props.daily.weather_code[index];
        const precip = props.daily.precipitation_probability_max[index];

        const iconName = getWeatherIcon(code, true);
        const leftPercent = ((minT - weeklyMin) / range) * 100;
        const widthPercent = ((maxT - minT) / range) * 100;

        return {
            dayName: getDayOfWeek(timeStr),
            iconComponent: LucideIcons[iconName] || LucideIcons.Cloud,
            precipChance: precip || 0,
            minTempDisplay: formatTemperature(minT, tempUnit.value, false),
            maxTempDisplay: formatTemperature(maxT, tempUnit.value, false),
            barLeft: Math.max(0, leftPercent),
            barWidth: Math.max(4, widthPercent),
        };
    });
});
</script>
