<template>
    <AppLayout>
        <template #search>
            <CitySearch />
        </template>
        <Head title="Dashboard">
            <meta name="description" content="View real-time weather conditions, hourly forecasts, and 7-day reports on your minimalist MonoWeather dashboard." />
        </Head>

        <div class="space-y-6">
            <!-- Page Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div>
                        <h1 class="text-lg font-semibold tracking-tight">Dashboard</h1>
                        <p class="text-xs text-muted-foreground mt-1">{{ city || 'Daraga, Albay' }}</p>
                    </div>
                    <button 
                        v-if="$page.props.auth?.user && weather"
                        @click="toggleSaveLocation"
                        class="p-2 border transition-colors flex items-center justify-center"
                        :class="isSaved ? 'border-foreground bg-foreground text-background' : 'border-border bg-card text-foreground hover:bg-muted'"
                        :title="isSaved ? 'Remove from Saved Locations' : 'Add to Saved Locations'"
                    >
                        <MapPin v-if="!isSaved" :size="16" :stroke-width="1.5" />
                        <MapPinOff v-else :size="16" :stroke-width="1.5" />
                    </button>
                </div>
                <div class="text-[10px] text-muted-foreground uppercase tracking-widest">
                    Live
                </div>
            </div>

            <!-- Error State -->
            <ErrorState v-if="error" :message="error" @retry="reloadPage" />

            <!-- Loading State -->
            <template v-else-if="isLoading">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    <SkeletonCard type="hero" class="xl:col-span-3" />
                    <SkeletonCard class="xl:col-span-3" />
                </div>
                <SkeletonCard type="tall" />
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <SkeletonCard v-for="i in 4" :key="i" />
                </div>
            </template>

            <!-- Main Content -->
            <template v-else-if="weather">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    <CurrentWeatherCard 
                        :city="city" 
                        :country="country" 
                        :weather="weather" 
                        class="xl:col-span-3"
                    />

                    <HourlyForecast 
                        :hourly="weather.hourly" 
                        :timezone="weather.timezone || timezone"
                        :utc-offset-seconds="weather.utc_offset_seconds"
                        class="md:col-span-2 xl:col-span-3"
                    />
                </div>

                <DailyForecast 
                    :daily="weather.daily" 
                />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <WindCard 
                        :wind-speed="weather.current.wind_speed"
                        :wind-gusts="weather.current.wind_gusts"
                        :wind-direction="weather.current.wind_direction"
                    />
                    <SunUvCard 
                        :sunrise="weather.daily.sunrise?.[0]"
                        :sunset="weather.daily.sunset?.[0]"
                        :uv-index="weather.daily.uv_index_max?.[0]"
                    />
                    <AirMoistureCard 
                        :humidity="weather.current.humidity"
                        :dew-point="weather.current.dew_point" 
                        :pressure="weather.current.pressure"
                    />
                    <PrecipitationCard 
                        :precipitation="weather.current.precipitation"
                        :visibility="weather.current.visibility"
                    />
                </div>
            </template>
            <!-- Brutalist Toast Notification -->
            <Transition name="toast">
                <div 
                    v-if="toastMessage" 
                    class="fixed bottom-6 right-6 z-50 px-4 py-3 border border-border bg-card shadow-sm flex items-center justify-between gap-4 max-w-sm"
                    :class="toastType === 'error' ? 'border-destructive text-destructive' : 'border-foreground text-foreground'"
                >
                    <span class="text-xs font-mono">{{ toastMessage }}</span>
                    <button 
                        @click="toastMessage = null" 
                        class="p-1 border border-transparent hover:border-border hover:bg-muted transition-colors text-muted-foreground hover:text-foreground cursor-pointer"
                    >
                        <X :size="12" :stroke-width="1.5" />
                    </button>
                </div>
            </Transition>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import CitySearch from '@/Components/CitySearch.vue';
import CurrentWeatherCard from '@/Components/CurrentWeatherCard.vue';
import HourlyForecast from '@/Components/HourlyForecast.vue';
import DailyForecast from '@/Components/DailyForecast.vue';
import WindCard from '@/Components/WindCard.vue';
import SunUvCard from '@/Components/SunUvCard.vue';
import AirMoistureCard from '@/Components/AirMoistureCard.vue';
import PrecipitationCard from '@/Components/PrecipitationCard.vue';
import SkeletonCard from '@/Components/SkeletonCard.vue';
import ErrorState from '@/Components/ErrorState.vue';
import { MapPin, MapPinOff, X } from 'lucide-vue-next';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
    city: String,
    country: String,
    latitude: Number,
    longitude: Number,
    timezone: String,
    weather: Object,
    error: String,
});

const isLoading = ref(false);
const toastMessage = ref(null);
const toastType = ref('error');

const showToast = (message, type = 'error') => {
    toastMessage.value = message;
    toastType.value = type;
    setTimeout(() => {
        if (toastMessage.value === message) {
            toastMessage.value = null;
        }
    }, 4000);
};

const startLoading = () => isLoading.value = true;
const stopLoading = () => isLoading.value = false;

const savedLocations = ref([]);
const page = usePage();

const isSaved = computed(() => {
    return savedLocations.value.some(loc => 
        Math.abs(loc.latitude - props.latitude) < 0.01 && 
        Math.abs(loc.longitude - props.longitude) < 0.01
    );
});

const fetchSavedLocations = async () => {
    if (!page.props.auth?.user) return;
    try {
        const response = await axios.get('/api/saved-locations');
        savedLocations.value = response.data;
    } catch (e) {
        console.error('Failed to fetch saved locations', e);
    }
};

const toggleSaveLocation = async () => {
    if (!page.props.auth?.user) return;
    try {
        if (isSaved.value) {
            const loc = savedLocations.value.find(l => 
                Math.abs(l.latitude - props.latitude) < 0.01 && 
                Math.abs(l.longitude - props.longitude) < 0.01
            );
            if (loc) await axios.delete(`/api/saved-locations/${loc.id}`);
        } else {
            await axios.post('/api/saved-locations', {
                city_name: props.city,
                country: props.country,
                latitude: props.latitude,
                longitude: props.longitude,
                timezone: props.timezone && props.timezone !== 'auto' ? props.timezone : null,
            });
        }
        await fetchSavedLocations();
    } catch (e) {
        console.error('Failed to toggle saved location', e);
        if (e.response?.status === 422) {
            showToast(e.response.data.message);
        } else {
            showToast('Failed to toggle saved location.');
        }
    }
};

let unsubscribeStart = null;
let unsubscribeFinish = null;

onMounted(() => {
    unsubscribeStart = router.on('start', startLoading);
    unsubscribeFinish = router.on('finish', stopLoading);
    fetchSavedLocations();
});

onUnmounted(() => {
    if (unsubscribeStart) unsubscribeStart();
    if (unsubscribeFinish) unsubscribeFinish();
});

const reloadPage = () => {
    router.reload({ only: ['weather', 'error'] });
};
</script>

<style scoped>
.toast-enter-active,
.toast-leave-active {
    transition: transform 0.2s ease, opacity 0.2s ease;
}
.toast-enter-from,
.toast-leave-to {
    transform: translateY(10px);
    opacity: 0;
}
</style>
