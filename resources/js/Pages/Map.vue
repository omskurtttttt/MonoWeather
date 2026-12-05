<template>
    <AppLayout>
        <Head title="Weather Map">
            <meta name="description" content="Explore live precipitation maps and watch rain timelines with the MonoWeather interactive weather radar." />
        </Head>

        <div class="max-w-7xl mx-auto h-[calc(100dvh-7.5rem)] min-h-[500px] flex flex-col border border-border bg-card">
            <!-- Console Header -->
            <div class="px-5 py-3.5 border-b border-border flex flex-wrap items-center justify-between gap-3 bg-background">
                <div>
                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Global Precipitation</p>
                    <h1 class="text-base sm:text-lg font-semibold tracking-tight mt-0.5">Weather Radar</h1>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <!-- Saved Location Quick Jump -->
                    <div v-if="savedLocations.length > 0" class="hidden md:flex items-center gap-1 border border-border p-1 bg-card">
                        <span class="px-2 text-[10px] uppercase tracking-widest text-muted-foreground">Jump:</span>
                        <button
                            v-for="loc in savedLocations.slice(0, 4)"
                            :key="loc.id"
                            type="button"
                            @click="focusLocation(loc)"
                            class="px-2 py-1 text-[10px] uppercase tracking-wider hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer"
                        >
                            {{ loc.city_name }}
                        </button>
                    </div>

                    <div
                        v-if="radarFrames.length > 0"
                        class="border border-border bg-card px-3 py-1.5 text-[10px] uppercase tracking-widest tabular-nums flex items-center gap-2"
                    >
                        <span
                            class="w-1.5 h-1.5"
                            :class="isPlaying ? 'bg-foreground animate-pulse motion-reduce:animate-none' : 'bg-muted-foreground'"
                            aria-hidden="true"
                        ></span>
                        <span>{{ isPlaying ? 'Playing' : 'Paused' }}</span>
                        <span class="text-muted-foreground">
                            {{ String(currentTimestampIndex + 1).padStart(2, '0') }}/{{ String(radarFrames.length).padStart(2, '0') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Map Container -->
            <div class="flex-1 w-full relative z-0">
                <div id="weather-map" class="w-full h-full"></div>

                <!-- Rain Intensity Legend -->
                <div class="absolute top-4 right-4 z-[1000] bg-card border border-border p-3 flex flex-col gap-1.5 w-40 pointer-events-none">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-muted-foreground">Intensity</p>
                    <div class="h-2 w-full border border-border" style="background: linear-gradient(to right, #0088ff, #ffee00, #ff0000, #8800ff)"></div>
                    <div class="flex justify-between text-[10px] font-mono text-foreground">
                        <span>Light</span>
                        <span>Extreme</span>
                    </div>
                </div>

                <!-- Radar Playback Controls -->
                <div
                    v-if="radarFrames.length > 0"
                    class="absolute bottom-5 left-1/2 -translate-x-1/2 z-[1000] bg-card border border-border p-2.5 flex items-center gap-3 w-[calc(100%-2rem)] max-w-md"
                >
                    <button
                        type="button"
                        @click="togglePlay"
                        :aria-label="isPlaying ? 'Pause radar animation' : 'Play radar animation'"
                        :aria-pressed="isPlaying.toString()"
                        class="w-8 h-8 shrink-0 flex items-center justify-center border border-border bg-background hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer"
                    >
                        <Play v-if="!isPlaying" class="w-3.5 h-3.5" aria-hidden="true" />
                        <Pause v-else class="w-3.5 h-3.5" aria-hidden="true" />
                    </button>

                    <div class="flex-1 flex items-center">
                        <input
                            type="range"
                            aria-label="Radar timeline"
                            :aria-valuetext="formattedCurrentTime"
                            :min="0"
                            :max="radarFrames.length - 1"
                            v-model.number="currentTimestampIndex"
                            class="w-full brutal-range focus-visible:ring-1 focus-visible:ring-ring"
                            @input="stopAnimation"
                        />
                    </div>

                    <div class="text-xs font-mono w-16 text-right tabular-nums shrink-0">
                        {{ formattedCurrentTime }}
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { onMounted, onUnmounted, ref, watch, computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { usePreferences } from '@/Composables/usePreferences';
import { Play, Pause } from 'lucide-vue-next';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import axios from 'axios';

const { theme, timeFormat } = usePreferences();
let map = null;
let baseLayer = null;
let radarLayer = null;

const radarFrames = ref([]);
const savedLocations = ref([]);
const currentTimestampIndex = ref(0);
const isPlaying = ref(false);
let animationInterval = null;

const formattedCurrentTime = computed(() => {
    if (radarFrames.value.length === 0) return '';
    const time = radarFrames.value[currentTimestampIndex.value].time;
    const date = new Date(time * 1000);
    return date.toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit',
        hour12: timeFormat.value === '12h',
    });
});

const togglePlay = () => {
    isPlaying.value = !isPlaying.value;
    if (isPlaying.value) {
        animationInterval = setInterval(() => {
            currentTimestampIndex.value = (currentTimestampIndex.value + 1) % radarFrames.value.length;
        }, 1000);
    } else {
        clearInterval(animationInterval);
    }
};

const stopAnimation = () => {
    if (isPlaying.value) {
        isPlaying.value = false;
        clearInterval(animationInterval);
    }
};

const focusLocation = (loc) => {
    if (map) {
        map.setView([loc.latitude, loc.longitude], 7);
    }
};

watch(currentTimestampIndex, (newIndex) => {
    if (radarFrames.value.length > 0 && radarLayer) {
        const frame = radarFrames.value[newIndex];
        radarLayer.setUrl(`https://tilecache.rainviewer.com${frame.path}/256/{z}/{x}/{y}/6/1_1.png`);
    }
});

delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
    iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
});

const getBaseMapUrl = () => {
    const isDark = document.documentElement.classList.contains('dark');
    return isDark
        ? 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png'
        : 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png';
};

const createLocationPopup = (loc) => {
    const container = document.createElement('div');
    const title = document.createElement('strong');
    title.textContent = loc.city_name || '';
    container.appendChild(title);

    if (loc.country) {
        container.appendChild(document.createElement('br'));
        container.appendChild(document.createTextNode(loc.country));
    }

    return container;
};

const initMap = async () => {
    map = L.map('weather-map').setView([13.1575, 123.6978], 5);

    baseLayer = L.tileLayer(getBaseMapUrl(), {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains: 'abcd',
        maxZoom: 20,
        className: 'brutalist-base-map',
    }).addTo(map);

    try {
        const response = await axios.get('https://api.rainviewer.com/public/weather-maps.json');
        const radarData = response.data;

        if (radarData?.radar?.past?.length > 0) {
            radarFrames.value = radarData.radar.past;
            currentTimestampIndex.value = radarFrames.value.length - 1;

            const latestFrame = radarFrames.value[currentTimestampIndex.value];

            L.tileLayer('https://tilecache.rainviewer.com/v2/coverage/0/256/{z}/{x}/{y}/0/0_0.png', {
                tileSize: 256,
                opacity: 0.15,
                transparent: true,
                zIndex: 9,
                maxNativeZoom: 7,
            }).addTo(map);

            radarLayer = L.tileLayer(`https://tilecache.rainviewer.com${latestFrame.path}/256/{z}/{x}/{y}/6/1_1.png`, {
                tileSize: 256,
                opacity: 0.9,
                transparent: true,
                attribution: '<a href="https://rainviewer.com" target="_blank" rel="noopener noreferrer">rainviewer.com</a>',
                zIndex: 10,
                maxNativeZoom: 7,
                className: 'saturated-radar-layer',
            }).addTo(map);
        }
    } catch (e) {
        console.error('Could not load radar data', e);
    }

    const page = usePage();
    if (page.props.auth?.user) {
        try {
            const locRes = await axios.get('/api/saved-locations');
            const locations = locRes.data;
            savedLocations.value = locations;

            locations.forEach((loc) => {
                L.marker([loc.latitude, loc.longitude])
                    .addTo(map)
                    .bindPopup(createLocationPopup(loc));
            });

            if (locations.length > 0) {
                map.setView([locations[0].latitude, locations[0].longitude], 6);
            }
        } catch (e) {
            console.error('Could not load saved locations', e);
        }
    }
};

onMounted(() => {
    initMap();
});

onUnmounted(() => {
    if (map) {
        map.remove();
    }
    if (animationInterval) {
        clearInterval(animationInterval);
    }
});

watch(theme, () => {
    if (map && baseLayer) {
        setTimeout(() => {
            baseLayer.setUrl(getBaseMapUrl());
        }, 50);
    }
});
</script>

<style>
.brutalist-base-map {
    filter: grayscale(100%) contrast(1.1);
}

.saturated-radar-layer {
    filter: saturate(250%) contrast(120%) drop-shadow(0 0 6px rgba(0, 150, 255, 0.6));
}

.leaflet-popup-content-wrapper,
.leaflet-popup-tip {
    background: var(--color-card);
    color: var(--color-foreground);
    border: 1px solid var(--color-border);
    border-radius: 0;
    box-shadow: none;
    font-family: inherit;
}

.leaflet-popup-content-wrapper {
    padding: 0;
}

.brutal-range {
    -webkit-appearance: none;
    appearance: none;
    background: transparent;
    cursor: pointer;
}

.brutal-range:focus {
    outline: none;
}

.brutal-range::-webkit-slider-runnable-track {
    background-color: var(--color-border);
    height: 2px;
}

.brutal-range::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    margin-top: -5px;
    background-color: var(--color-foreground);
    height: 12px;
    width: 12px;
    border-radius: 0;
}

.brutal-range::-moz-range-track {
    background-color: var(--color-border);
    height: 2px;
}

.brutal-range::-moz-range-thumb {
    background-color: var(--color-foreground);
    height: 12px;
    width: 12px;
    border: none;
    border-radius: 0;
}
</style>
