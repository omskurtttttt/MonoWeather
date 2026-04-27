<template>
    <div class="border border-border bg-card">
        <div class="px-6 py-4 border-b border-border">
            <p class="text-xs text-muted-foreground uppercase tracking-widest">7-Day Forecast</p>
        </div>
        <div class="flex flex-col">
            <div
                v-for="(day, index) in dailyData"
                :key="index"
                :class="[
                    'px-6 py-3 flex items-center gap-4 text-xs',
                    index % 2 !== 0 ? 'bg-muted' : ''
                ]"
            >
                <!-- Day Name -->
                <span class="w-12 font-medium">{{ index === 0 ? 'Today' : day.dayName }}</span>

                <!-- Icon & Precipitation -->
                <div class="w-20 flex items-center gap-2">
                    <component :is="day.iconComponent" :size="18" :stroke-width="1.5" class="text-foreground" />
                    <span v-if="day.precipChance > 0" class="text-[10px] text-muted-foreground tabular-nums">{{ day.precipChance }}%</span>
                </div>

                <!-- Temperature Bar Area -->
                <div class="flex-1 flex items-center gap-3">
                    <span class="w-8 text-right text-muted-foreground tabular-nums">{{ day.minTempDisplay }}</span>
                    
                    <!-- Progress Bar -->
                    <div class="flex-1 h-1.5 bg-border relative overflow-hidden">
                        <div 
                            class="absolute h-full bg-foreground"
                            :style="{
                                left: `${day.barLeft}%`,
                                width: `${day.barWidth}%`
                            }"
                        ></div>
                    </div>
                    
                    <span class="w-8 text-left font-medium tabular-nums">{{ day.maxTempDisplay }}</span>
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

const props = defineProps({
    daily: {
        type: Object,
        default: () => ({})
    }
});

const getUnit = () => {
    if (typeof window !== 'undefined') {
        return localStorage.getItem('monoweather-unit') || 'celsius';
    }
    return 'celsius';
};

const dailyData = computed(() => {
    if (!props.daily?.time || !props.daily.time.length) return [];

    const unit = getUnit();
    const minTemps = props.daily.temperature_min;
    const maxTemps = props.daily.temperature_max;
    
    // Find absolute weekly min and max for the bar chart scale
    const weeklyMin = Math.min(...minTemps);
    const weeklyMax = Math.max(...maxTemps);
    const range = weeklyMax - weeklyMin || 1; // avoid division by zero

    return props.daily.time.map((timeStr, index) => {
        const minT = minTemps[index];
        const maxT = maxTemps[index];
        const code = props.daily.weather_code[index];
        const precip = props.daily.precipitation_probability_max[index];
        
        const iconName = getWeatherIcon(code, true); // Always use day icon for daily forecast
        
        // Calculate bar position and width percentages
        const leftPercent = ((minT - weeklyMin) / range) * 100;
        const widthPercent = ((maxT - minT) / range) * 100;

        return {
            dayName: getDayOfWeek(timeStr),
            iconComponent: LucideIcons[iconName] || LucideIcons.Cloud,
            precipChance: precip || 0,
            minTempDisplay: formatTemperature(minT, unit, false),
            maxTempDisplay: formatTemperature(maxT, unit, false),
            barLeft: Math.max(0, leftPercent),
            barWidth: Math.max(2, widthPercent) // Give it at least 2% width so it's visible if min==max
        };
    });
});
</script>
