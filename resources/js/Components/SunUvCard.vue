<template>
    <DetailCard title="Sun & UV" icon="SunDim">
        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-3 pb-3 border-b border-border">
                <div class="flex items-center gap-2.5">
                    <Sunrise :size="18" :stroke-width="1.5" class="text-muted-foreground shrink-0" aria-hidden="true" />
                    <div>
                        <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Sunrise</p>
                        <p class="text-sm font-semibold tabular-nums">{{ sunriseDisplay }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2.5 text-right">
                    <div>
                        <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Sunset</p>
                        <p class="text-sm font-semibold tabular-nums">{{ sunsetDisplay }}</p>
                    </div>
                    <Sunset :size="18" :stroke-width="1.5" class="text-muted-foreground shrink-0" aria-hidden="true" />
                </div>
            </div>

            <div class="space-y-2">
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-2xl font-semibold tabular-nums">{{ uvIndex ?? '--' }}</p>
                        <p class="text-xs text-muted-foreground mt-0.5">Peak UV Index</p>
                    </div>
                    <span class="border border-border bg-background px-2 py-0.5 text-[10px] font-semibold uppercase tracking-widest">
                        {{ uvLabel }}
                    </span>
                </div>
                <div class="h-1.5 bg-muted border border-border relative overflow-hidden">
                    <div
                        class="absolute left-0 top-0 h-full bg-foreground"
                        :style="{ width: `${uvPercent}%` }"
                    ></div>
                </div>
            </div>
        </div>
    </DetailCard>
</template>

<script setup>
import { computed } from 'vue';
import DetailCard from './DetailCard.vue';
import { Sunrise, Sunset } from 'lucide-vue-next';
import { formatTime } from '@/Utils/dateHelpers';
import { getUvLabel } from '@/Utils/weatherCodes';
import { usePreferences } from '@/Composables/usePreferences';

const props = defineProps({
    sunrise: String,
    sunset: String,
    uvIndex: Number,
});

const { timeFormat } = usePreferences();

const sunriseDisplay = computed(() => formatTime(props.sunrise, timeFormat.value));
const sunsetDisplay = computed(() => formatTime(props.sunset, timeFormat.value));
const uvLabel = computed(() => getUvLabel(props.uvIndex));
const uvPercent = computed(() => {
    if (props.uvIndex == null) return 0;
    return Math.min(100, Math.max(0, (props.uvIndex / 11) * 100));
});
</script>
