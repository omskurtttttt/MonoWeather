<template>
    <AppLayout>
        <Head title="Weather Map">
            <meta name="description" content="Explore live precipitation maps and watch rain timelines with the MonoWeather interactive weather radar." />
        </Head>

        <div class="h-[calc(100vh-6rem)] flex flex-col border border-border bg-card">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-semibold tracking-tight">Weather Radar</h1>
                    <p class="text-xs text-muted-foreground mt-1">Live precipitation map</p>
                </div>
            </div>

            <!-- Map Container -->
            <div class="flex-1 w-full relative z-0">
                <div id="weather-map" class="w-full h-full"></div>

                <!-- Rain Intensity Legend -->
                <div class="absolute top-4 right-4 z-[1000] bg-card border border-border p-3 shadow-sm flex flex-col gap-1 w-36 pointer-events-none">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-muted-foreground mb-1">Precipitation</p>
                    <div class="h-2 w-full border border-border" style="background: linear-gradient(to right, #0088ff, #ffee00, #ff0000, #8800ff)"></div>
                    <div class="flex justify-between text-[10px] font-mono text-foreground mt-1">
                        <span>Light</span>
                        <span>Extreme</span>
                    </div>
                </div>

                <!-- Radar Controls -->
                <div v-if="radarFrames.length > 0" class="absolute bottom-6 left-1/2 -translate-x-1/2 z-[1000] bg-card border border-border p-3 flex items-center gap-4 shadow-sm">
                    <button @click="togglePlay" class="w-8 h-8 flex items-center justify-center border border-border hover:bg-muted transition-colors focus:outline-none focus:ring-1 focus:ring-ring">
                        <Play v-if="!isPlaying" class="w-4 h-4" />
                        <Pause v-else class="w-4 h-4" />
                    </button>
                    
                    <div class="flex-1 w-48 md:w-64 flex items-center">
                        <input 
                            type="range" 
                            :min="0" 
                            :max="radarFrames.length - 1" 
                            v-model.number="currentTimestampIndex"
                            class="w-full brutal-range"
                            @input="stopAnimation"
                        />
                    </div>
                    
                    <div class="text-xs font-mono w-16 text-center tabular-nums">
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

const { theme } = usePreferences();
let map = null;
let baseLayer = null;
let radarLayer = null;

const radarFrames = ref([]);
const currentTimestampIndex = ref(0);
const isPlaying = ref(false);
let animationInterval = null;

const formattedCurrentTime = computed(() => {
    if (radarFrames.value.length === 0) return '';
    const time = radarFrames.value[currentTimestampIndex.value].time;
    const date = new Date(time * 1000);
    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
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

watch(currentTimestampIndex, (newIndex) => {
    if (radarFrames.value.length > 0 && radarLayer) {
        const frame = radarFrames.value[newIndex];
        radarLayer.setUrl(`https://tilecache.rainviewer.com${frame.path}/256/{z}/{x}/{y}/6/1_1.png`);
    }
});

// Fix Leaflet marker icons
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
    iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
});

const getBaseMapUrl = () => {
    // Check if we're in dark mode (actual DOM class or theme value)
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
    map = L.map('weather-map').setView([13.1575, 123.6978], 5); // Default to Philippines

    // Add Base Map
    baseLayer = L.tileLayer(getBaseMapUrl(), {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains: 'abcd',
        maxZoom: 20,
        className: 'brutalist-base-map'
    }).addTo(map);

    // Fetch RainViewer past radar timestamps
    try {
        const response = await axios.get('https://api.rainviewer.com/public/weather-maps.json');
        const radarData = response.data;
        
        if (radarData && radarData.radar && radarData.radar.past && radarData.radar.past.length > 0) {
            // Extract all frames
            radarFrames.value = radarData.radar.past;
            currentTimestampIndex.value = radarFrames.value.length - 1; // Start at the latest time
            
            const latestFrame = radarFrames.value[currentTimestampIndex.value];
            
            // Add RainViewer coverage mask (shows where radars are actually scanning)
            L.tileLayer('https://tilecache.rainviewer.com/v2/coverage/0/256/{z}/{x}/{y}/0/0_0.png', {
                tileSize: 256,
                opacity: 0.15,
                transparent: true,
                zIndex: 9,
                maxNativeZoom: 7
            }).addTo(map);

            // Add RainViewer radar layer
            radarLayer = L.tileLayer(`https://tilecache.rainviewer.com${latestFrame.path}/256/{z}/{x}/{y}/6/1_1.png`, {
                tileSize: 256,
                opacity: 0.9,
                transparent: true,
                attribution: '<a href="https://rainviewer.com" target="_blank">rainviewer.com</a>',
                zIndex: 10,
                maxNativeZoom: 7,
                className: 'saturated-radar-layer'
            }).addTo(map);
        }
    } catch (e) {
        console.error("Could not load radar data", e);
    }

    // Load user's saved locations
    const page = usePage();
    if (page.props.auth?.user) {
        try {
            const locRes = await axios.get('/api/saved-locations');
            const locations = locRes.data;
            
            locations.forEach(loc => {
                L.marker([loc.latitude, loc.longitude])
                    .addTo(map)
                    .bindPopup(createLocationPopup(loc));
            });
            
            if (locations.length > 0) {
                map.setView([locations[0].latitude, locations[0].longitude], 6);
            }
        } catch (e) {
            console.error("Could not load saved locations", e);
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

// Watch for theme changes to update the base map
watch(theme, () => {
    if (map && baseLayer) {
        // Wait a tick for the dark class to be applied to the document
        setTimeout(() => {
            baseLayer.setUrl(getBaseMapUrl());
        }, 50);
    }
});
</script>

<style>
/* Brutalist grayscale override for ONLY the base map */
.brutalist-base-map {
    filter: grayscale(100%) contrast(1.1);
}

/* Make precipitation colors pop heavily and add glow */
.saturated-radar-layer {
    filter: saturate(250%) contrast(120%) drop-shadow(0 0 6px rgba(0, 150, 255, 0.6));
}

.leaflet-popup-content-wrapper, .leaflet-popup-tip {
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

/* Brutalist range slider */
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
