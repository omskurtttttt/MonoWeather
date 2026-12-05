<template>
    <div class="bg-card p-6 space-y-5">
        <!-- Header + Live Selected Readout -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-border pb-4">
            <div>
                <p class="text-xs text-muted-foreground uppercase tracking-widest">24-Hour Forecast</p>
                <p class="text-[11px] text-muted-foreground mt-0.5">
                    Temperature trajectory &amp; precipitation probability
                </p>
            </div>

            <div
                v-if="activeHour"
                class="flex items-center gap-3 border border-border bg-background px-3 py-1.5 text-xs tabular-nums"
                aria-live="polite"
            >
                <span class="text-muted-foreground uppercase text-[10px] tracking-widest">
                    {{ activeHour.isCurrent ? 'Now' : activeHour.timeDisplay }}
                </span>
                <span class="font-semibold">{{ activeHour.tempDisplay }}</span>
                <span class="text-muted-foreground">·</span>
                <span class="text-muted-foreground">{{ activeHour.condition }}</span>
                <span class="text-muted-foreground">·</span>
                <span>{{ activeHour.precipProb }}% rain</span>
            </div>
        </div>

        <!-- Interactive SVG Monochromatic Chart -->
        <div v-if="hourlyData.length > 1" class="border border-border bg-background p-4">
            <svg
                :viewBox="`0 0 ${chartWidth} ${chartHeight}`"
                class="w-full h-36 overflow-visible select-none"
                role="img"
                aria-label="24-hour temperature and precipitation chart"
            >
                <!-- Horizontal reference gridlines -->
                <line
                    v-for="y in gridLinesY"
                    :key="y"
                    :x1="padX"
                    :x2="chartWidth - padX"
                    :y1="y"
                    :y2="y"
                    stroke="currentColor"
                    stroke-dasharray="2 4"
                    stroke-width="1"
                    class="text-border"
                />

                <!-- Precipitation probability bars along baseline -->
                <rect
                    v-for="(pt, idx) in chartPoints"
                    :key="`bar-${idx}`"
                    :x="pt.x - 6"
                    :y="chartHeight - padBottom - pt.precipBarHeight"
                    width="12"
                    :height="pt.precipBarHeight"
                    fill="currentColor"
                    :class="selectedIndex === idx ? 'text-foreground/45' : 'text-muted-foreground/25'"
                />

                <!-- Temperature polyline -->
                <polyline
                    :points="polylinePoints"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    class="text-foreground"
                />

                <!-- Interactive focusable data points -->
                <g v-for="(pt, idx) in chartPoints" :key="`pt-${idx}`">
                    <line
                        v-if="selectedIndex === idx"
                        :x1="pt.x"
                        :x2="pt.x"
                        :y1="padTop"
                        :y2="chartHeight - padBottom"
                        stroke="currentColor"
                        stroke-width="1"
                        stroke-dasharray="2 2"
                        class="text-muted-foreground"
                    />
                    <rect
                        :x="pt.x - (selectedIndex === idx || pt.isCurrent ? 4 : 2.5)"
                        :y="pt.y - (selectedIndex === idx || pt.isCurrent ? 4 : 2.5)"
                        :width="selectedIndex === idx || pt.isCurrent ? 8 : 5"
                        :height="selectedIndex === idx || pt.isCurrent ? 8 : 5"
                        :class="[
                            selectedIndex === idx || pt.isCurrent
                                ? 'fill-foreground stroke-background'
                                : 'fill-background stroke-foreground'
                        ]"
                        stroke-width="1.5"
                    />
                    <rect
                        :x="pt.x - 14"
                        :y="0"
                        width="28"
                        :height="chartHeight"
                        fill="transparent"
                        class="cursor-pointer"
                        @mouseenter="selectedIndex = idx"
                        @click="selectedIndex = idx"
                    />
                </g>
            </svg>
            <div class="flex items-center justify-between text-[10px] text-muted-foreground uppercase tracking-widest mt-2 pt-2 border-t border-border">
                <span>Min: {{ minTempLabel }}</span>
                <span>Bars: Precip %</span>
                <span>Max: {{ maxTempLabel }}</span>
            </div>
        </div>

        <!-- Keyboard-accessible 24h Tile Strip -->
        <div
            class="flex gap-2 overflow-x-auto pb-2 custom-scrollbar focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
            tabindex="0"
            role="region"
            aria-label="Hourly weather forecast timeline"
        >
            <button
                v-for="(hour, index) in hourlyData"
                :key="index"
                type="button"
                @click="selectedIndex = index"
                @focus="selectedIndex = index"
                :aria-pressed="(selectedIndex === index).toString()"
                :class="[
                    'flex-shrink-0 flex flex-col items-center gap-2.5 px-3.5 py-3 border min-w-[76px] transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer',
                    selectedIndex === index
                        ? 'bg-foreground text-background border-foreground'
                        : hour.isCurrent
                            ? 'bg-muted border-foreground text-foreground'
                            : 'bg-background border-border text-foreground hover:bg-muted'
                ]"
            >
                <span
                    class="text-[10px] tracking-widest uppercase"
                    :class="selectedIndex === index ? 'text-background/80' : 'text-muted-foreground'"
                >
                    {{ hour.isCurrent ? 'Now' : hour.timeDisplay }}
                </span>
                <component :is="hour.iconComponent" :size="18" :stroke-width="1.5" aria-hidden="true" />
                <span class="text-sm font-semibold tabular-nums">{{ hour.tempDisplay }}</span>
                <span
                    class="text-[9px] tabular-nums"
                    :class="selectedIndex === index ? 'text-background/80' : 'text-muted-foreground'"
                >
                    {{ hour.precipProb }}%
                </span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { formatHour, isCurrentHour } from '@/Utils/dateHelpers';
import { formatTemperature } from '@/Utils/units';
import { getWeatherInfo } from '@/Utils/weatherCodes';
import * as LucideIcons from 'lucide-vue-next';
import { usePreferences } from '@/Composables/usePreferences';

const props = defineProps({
    hourly: {
        type: Object,
        default: () => ({}),
    },
    timezone: {
        type: String,
        default: null,
    },
    utcOffsetSeconds: {
        type: Number,
        default: null,
    },
});

const { tempUnit, timeFormat } = usePreferences();

const chartWidth = 840;
const chartHeight = 132;
const padX = 18;
const padTop = 14;
const padBottom = 14;

const gridLinesY = [padTop, Math.round(chartHeight / 2), chartHeight - padBottom];

const hourlyData = computed(() => {
    if (!props.hourly?.time || !props.hourly.time.length) return [];

    return props.hourly.time.map((timeStr, index) => {
        const temp = props.hourly.temperature?.[index];
        const code = props.hourly.weather_code?.[index] ?? 0;
        const isDay = props.hourly.is_day?.[index] ?? true;
        const precipProb = props.hourly.precipitation_probability?.[index] ?? 0;
        const info = getWeatherInfo(code, !!isDay);

        return {
            timeDisplay: formatHour(timeStr, timeFormat.value),
            rawTemp: temp,
            tempDisplay: formatTemperature(temp, tempUnit.value, false),
            condition: info.description,
            precipProb,
            iconComponent: LucideIcons[info.icon] || LucideIcons.Cloud,
            isCurrent: isCurrentHour(timeStr, props.timezone, props.utcOffsetSeconds),
        };
    });
});

const selectedIndex = ref(0);

watch(
    hourlyData,
    (list) => {
        const currentIdx = list.findIndex((h) => h.isCurrent);
        selectedIndex.value = currentIdx >= 0 ? currentIdx : 0;
    },
    { immediate: true }
);

const activeHour = computed(() => hourlyData.value[selectedIndex.value] || null);

const validTemps = computed(() =>
    hourlyData.value.map((h) => h.rawTemp).filter((t) => typeof t === 'number')
);

const minTempLabel = computed(() => {
    if (!validTemps.value.length) return '--°';
    return formatTemperature(Math.min(...validTemps.value), tempUnit.value, false);
});

const maxTempLabel = computed(() => {
    if (!validTemps.value.length) return '--°';
    return formatTemperature(Math.max(...validTemps.value), tempUnit.value, false);
});

const chartPoints = computed(() => {
    const list = hourlyData.value;
    if (list.length < 2) return [];

    const temps = validTemps.value.length ? validTemps.value : [0];
    const minT = Math.min(...temps);
    const maxT = Math.max(...temps);
    const range = maxT - minT || 1;
    const usableW = chartWidth - padX * 2;
    const usableH = chartHeight - padTop - padBottom;

    return list.map((item, idx) => {
        const x = padX + (idx / Math.max(list.length - 1, 1)) * usableW;
        const t = typeof item.rawTemp === 'number' ? item.rawTemp : minT;
        const y = padTop + (1 - (t - minT) / range) * usableH;
        const precipBarHeight = Math.round(((item.precipProb || 0) / 100) * (usableH * 0.45));

        return {
            x: Number(x.toFixed(1)),
            y: Number(y.toFixed(1)),
            precipBarHeight,
            isCurrent: item.isCurrent,
        };
    });
});

const polylinePoints = computed(() =>
    chartPoints.value.map((pt) => `${pt.x},${pt.y}`).join(' ')
);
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
