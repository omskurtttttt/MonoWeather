<template>
    <DetailCard title="Sun & UV" icon="SunDim">
        <div class="space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-border">
                <div class="flex items-center gap-3">
                    <Sunrise :size="20" :stroke-width="1.5" class="text-muted-foreground" />
                    <div>
                        <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Sunrise</p>
                        <p class="text-sm font-semibold tabular-nums">{{ sunriseDisplay }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 text-right">
                    <div>
                        <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Sunset</p>
                        <p class="text-sm font-semibold tabular-nums">{{ sunsetDisplay }}</p>
                    </div>
                    <Sunset :size="20" :stroke-width="1.5" class="text-muted-foreground" />
                </div>
            </div>
            
            <div class="flex justify-between items-end">
                <div>
                    <p class="text-2xl font-semibold tabular-nums">{{ uvIndex ?? '--' }}</p>
                    <p class="text-xs text-muted-foreground mt-1">UV Index</p>
                </div>
                <span class="text-xs font-semibold uppercase tracking-widest">{{ uvLabel }}</span>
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

const props = defineProps({
    sunrise: String,
    sunset: String,
    uvIndex: Number,
});

const getTimeFormat = () => {
    if (typeof window !== 'undefined') {
        return localStorage.getItem('monoweather-time') || '24h';
    }
    return '24h';
};

const sunriseDisplay = computed(() => formatTime(props.sunrise, getTimeFormat()));
const sunsetDisplay = computed(() => formatTime(props.sunset, getTimeFormat()));
const uvLabel = computed(() => getUvLabel(props.uvIndex));
</script>
