<template>
    <div class="md:col-span-2 xl:col-span-2 border border-border bg-card p-6 flex flex-col justify-between">
        <div class="flex justify-between items-start mb-6">
            <div>
                <p class="text-xs text-muted-foreground uppercase tracking-widest mb-1">Current Weather</p>
                <h2 class="text-lg font-semibold tracking-tight">{{ city }}<span v-if="country" class="text-muted-foreground font-normal">, {{ country }}</span></h2>
            </div>
            <component :is="weatherIcon" :size="48" :stroke-width="1.5" class="text-foreground" />
        </div>
        
        <div class="flex items-end gap-4 mt-auto">
            <span class="text-6xl font-semibold tabular-nums tracking-tighter">{{ formattedTemp }}</span>
            <div class="pb-2">
                <p class="text-sm">{{ weatherDescription }}</p>
                <p class="text-xs text-muted-foreground mt-1">H: {{ highTemp }} L: {{ lowTemp }}</p>
            </div>
        </div>
        
        <div class="mt-6 pt-4 border-t border-border flex justify-between items-center text-[10px] text-muted-foreground uppercase tracking-widest">
            <span>Updated: {{ lastUpdated }}</span>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { getWeatherInfo } from '@/Utils/weatherCodes';
import { formatTemperature } from '@/Utils/units';
import { getRelativeTime } from '@/Utils/dateHelpers';
import * as LucideIcons from 'lucide-vue-next';
import { usePreferences } from '@/Composables/usePreferences';

const props = defineProps({
    city: {
        type: String,
        required: true
    },
    country: {
        type: String,
        default: ''
    },
    weather: {
        type: Object,
        required: true
    }
});

const { tempUnit } = usePreferences();

const weatherInfo = computed(() => {
    if (!props.weather?.current) return { description: '--', icon: 'Cloud' };
    return getWeatherInfo(props.weather.current.weather_code, props.weather.current.is_day);
});

const weatherDescription = computed(() => weatherInfo.value.description);

// Dynamically resolve the Lucide icon component
const weatherIcon = computed(() => {
    const iconName = weatherInfo.value.icon;
    return LucideIcons[iconName] || LucideIcons.Cloud;
});

const formattedTemp = computed(() => {
    if (!props.weather?.current) return '--°';
    return formatTemperature(props.weather.current.temperature, tempUnit.value, false);
});

const highTemp = computed(() => {
    if (!props.weather?.daily?.temperature_max?.[0]) return '--°';
    return formatTemperature(props.weather.daily.temperature_max[0], tempUnit.value, false);
});

const lowTemp = computed(() => {
    if (!props.weather?.daily?.temperature_min?.[0]) return '--°';
    return formatTemperature(props.weather.daily.temperature_min[0], tempUnit.value, false);
});

const lastUpdated = computed(() => {
    if (!props.weather?.fetched_at) return '--';
    return getRelativeTime(props.weather.fetched_at);
});
</script>
