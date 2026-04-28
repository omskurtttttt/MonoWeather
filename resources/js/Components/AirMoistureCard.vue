<template>
    <DetailCard title="Air & Moisture" icon="Droplets">
        <div class="flex justify-between items-end mb-4">
            <div>
                <p class="text-2xl font-semibold tabular-nums">{{ humidityDisplay }}</p>
                <p class="text-xs text-muted-foreground mt-1">Humidity</p>
            </div>
            
            <!-- Humidity Bar -->
            <div class="w-1/2 h-1.5 bg-border relative overflow-hidden mb-1">
                <div 
                    class="absolute left-0 top-0 h-full bg-foreground"
                    :style="{ width: `${humidity || 0}%` }"
                ></div>
            </div>
        </div>
        
        <div class="grid grid-cols-2 gap-4 mt-auto pt-4 border-t border-border">
            <div>
                <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Dew Point</p>
                <p class="text-sm font-semibold tabular-nums mt-1">{{ dewPointDisplay }}</p>
            </div>
            <div>
                <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Pressure</p>
                <p class="text-sm font-semibold tabular-nums mt-1">{{ pressureDisplay }}</p>
            </div>
        </div>
    </DetailCard>
</template>

<script setup>
import { computed } from 'vue';
import DetailCard from './DetailCard.vue';
import { formatHumidity, formatPressure, formatTempShort } from '@/Utils/units';

const props = defineProps({
    humidity: Number,
    dewPoint: Number, // in Celsius
    pressure: Number, // in hPa
});

const getTempUnit = () => {
    if (typeof window !== 'undefined') {
        return localStorage.getItem('monoweather-unit') || 'celsius';
    }
    return 'celsius';
};

const humidityDisplay = computed(() => formatHumidity(props.humidity));
const dewPointDisplay = computed(() => formatTempShort(props.dewPoint, getTempUnit()));
const pressureDisplay = computed(() => formatPressure(props.pressure));
</script>
