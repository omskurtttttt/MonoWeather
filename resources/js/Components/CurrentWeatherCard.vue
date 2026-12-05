<template>
    <div class="bg-card p-6 lg:p-8 flex flex-col justify-between h-full">
        <div class="flex justify-between items-start gap-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2 text-[10px] text-muted-foreground uppercase tracking-widest">
                    <span>Current Conditions</span>
                    <span v-if="coordsLabel" aria-hidden="true">·</span>
                    <span v-if="coordsLabel" class="tabular-nums">{{ coordsLabel }}</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-semibold tracking-tight">
                    {{ city }}<span v-if="country" class="text-muted-foreground font-normal">, {{ country }}</span>
                </h2>
            </div>

            <div class="p-3.5 border border-border bg-background shrink-0">
                <component :is="weatherIcon" :size="40" :stroke-width="1.5" class="text-foreground" aria-hidden="true" />
            </div>
        </div>

        <div class="my-8 flex flex-wrap items-end justify-between gap-6">
            <div class="flex items-end gap-5">
                <span class="text-6xl sm:text-7xl font-semibold tabular-nums tracking-tighter leading-none">
                    {{ formattedTemp }}
                </span>
                <div class="pb-1 space-y-1">
                    <p class="text-sm sm:text-base font-medium">{{ weatherDescription }}</p>
                    <p class="text-xs text-muted-foreground tabular-nums">
                        H: {{ highTemp }} &nbsp; L: {{ lowTemp }}
                    </p>
                </div>
            </div>

            <div class="border border-border bg-background px-4 py-2.5 flex items-center gap-4">
                <div>
                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Feels Like</p>
                    <p class="text-base font-semibold tabular-nums mt-0.5">{{ feelsLikeTemp }}</p>
                </div>
                <div class="w-px h-7 bg-border" aria-hidden="true"></div>
                <div>
                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Timezone</p>
                    <p class="text-xs font-medium mt-1">{{ weather.timezone || 'UTC' }}</p>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-border flex flex-wrap justify-between items-center gap-2 text-[10px] text-muted-foreground uppercase tracking-widest">
            <span>Updated {{ lastUpdated }}</span>
            <span>{{ weather.current?.is_day ? 'Daylight' : 'Nighttime' }}</span>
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
        required: true,
    },
    country: {
        type: String,
        default: '',
    },
    weather: {
        type: Object,
        required: true,
    },
});

const { tempUnit } = usePreferences();

const weatherInfo = computed(() => {
    if (!props.weather?.current) return { description: '--', icon: 'Cloud' };
    return getWeatherInfo(props.weather.current.weather_code, props.weather.current.is_day);
});

const weatherDescription = computed(() => weatherInfo.value.description);

const weatherIcon = computed(() => {
    const iconName = weatherInfo.value.icon;
    return LucideIcons[iconName] || LucideIcons.Cloud;
});

const formattedTemp = computed(() => {
    if (!props.weather?.current) return '--°';
    return formatTemperature(props.weather.current.temperature, tempUnit.value, false);
});

const feelsLikeTemp = computed(() => {
    const value = props.weather?.current?.apparent_temperature;
    if (value == null) return '--°';
    return formatTemperature(value, tempUnit.value, false);
});

const highTemp = computed(() => {
    const value = props.weather?.daily?.temperature_max?.[0];
    if (value == null) return '--°';
    return formatTemperature(value, tempUnit.value, false);
});

const lowTemp = computed(() => {
    const value = props.weather?.daily?.temperature_min?.[0];
    if (value == null) return '--°';
    return formatTemperature(value, tempUnit.value, false);
});

const coordsLabel = computed(() => {
    const lat = props.weather?.latitude;
    const lon = props.weather?.longitude;
    if (lat == null || lon == null) return '';
    return `${Number(lat).toFixed(2)}°, ${Number(lon).toFixed(2)}°`;
});

const lastUpdated = computed(() => {
    if (!props.weather?.fetched_at) return '--';
    return getRelativeTime(props.weather.fetched_at);
});
</script>
