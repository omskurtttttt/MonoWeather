<template>
    <AppLayout>
        <Head title="Weather Map" />

        <div class="h-[calc(100vh-6rem)] flex flex-col border border-border bg-card">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-semibold tracking-tight">Weather Radar</h1>
                    <p class="text-xs text-muted-foreground mt-1">Live precipitation map</p>
                </div>
            </div>

            <!-- Map Container -->
            <div id="weather-map" class="flex-1 w-full relative z-0 grayscale-map"></div>
        </div>
    </AppLayout>
</template>

<script setup>
import { onMounted, onUnmounted, ref, watch } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { usePreferences } from '@/Composables/usePreferences';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import axios from 'axios';

const { theme } = usePreferences();
let map = null;
let baseLayer = null;
let radarLayer = null;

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

const initMap = async () => {
    map = L.map('weather-map').setView([13.1575, 123.6978], 5); // Default to Philippines

    // Add Base Map
    baseLayer = L.tileLayer(getBaseMapUrl(), {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains: 'abcd',
        maxZoom: 20
    }).addTo(map);

    // Fetch RainViewer past radar timestamps
    try {
        const response = await axios.get('https://api.rainviewer.com/public/weather-maps.json');
        const radarData = response.data;
        
        if (radarData && radarData.radar && radarData.radar.past && radarData.radar.past.length > 0) {
            // Get the latest timestamp
            const latestTime = radarData.radar.past[radarData.radar.past.length - 1].time;
            
            // Add RainViewer coverage mask (shows where radars are actually scanning)
            L.tileLayer('https://tilecache.rainviewer.com/v2/coverage/0/256/{z}/{x}/{y}/0/0_0.png', {
                tileSize: 256,
                opacity: 0.15,
                transparent: true,
                zIndex: 9,
                maxNativeZoom: 7
            }).addTo(map);

            // Add RainViewer radar layer
            radarLayer = L.tileLayer(`https://tilecache.rainviewer.com/v2/radar/${latestTime}/256/{z}/{x}/{y}/2/1_1.png`, {
                tileSize: 256,
                opacity: 0.85,
                transparent: true,
                attribution: '<a href="https://rainviewer.com" target="_blank">rainnviewer.com</a>',
                zIndex: 10,
                maxNativeZoom: 7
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
                    .bindPopup(`<b>${loc.city_name}</b><br>${loc.country}`);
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
/* Brutalist grayscale override for the map */
.grayscale-map {
    filter: grayscale(100%) contrast(1.1);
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
</style>
