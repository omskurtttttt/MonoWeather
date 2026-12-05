<template>
    <AppLayout>
        <template #search>
            <CitySearch />
        </template>
        <Head title="Dashboard">
            <meta name="description" content="View real-time weather conditions, hourly forecasts, and 7-day reports on your minimalist MonoWeather dashboard." />
        </Head>

        <div class="space-y-6 max-w-7xl mx-auto">
            <!-- Telemetry Header -->
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border pb-4">
                <div>
                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Weather Telemetry</p>
                    <h1 class="text-xl font-semibold tracking-tight mt-0.5">
                        {{ city || 'Daraga' }}<span v-if="country" class="text-muted-foreground font-normal">, {{ country }}</span>
                    </h1>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        v-if="$page.props.auth?.user && weather"
                        type="button"
                        @click="toggleSaveLocation"
                        :disabled="isSavingLocation"
                        class="px-3 py-1.5 border text-xs font-mono uppercase tracking-wider transition-colors flex items-center gap-2 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:opacity-50 cursor-pointer"
                        :class="isSaved ? 'border-foreground bg-foreground text-background' : 'border-border bg-card text-foreground hover:bg-muted'"
                        :aria-label="isSaved ? 'Remove from Saved Locations' : 'Add to Saved Locations'"
                        :aria-pressed="isSaved.toString()"
                    >
                        <MapPin v-if="!isSaved" :size="14" :stroke-width="1.5" aria-hidden="true" />
                        <MapPinOff v-else :size="14" :stroke-width="1.5" aria-hidden="true" />
                        <span>{{ isSaved ? 'Saved' : 'Save' }}</span>
                    </button>

                    <div class="border border-border bg-card px-3 py-1.5 flex items-center gap-2 text-[10px] uppercase tracking-widest">
                        <span class="w-1.5 h-1.5 bg-foreground animate-pulse motion-reduce:animate-none" aria-hidden="true"></span>
                        <span>Live</span>
                    </div>
                </div>
            </div>

            <!-- Error State -->
            <ErrorState v-if="error" :message="error" @retry="reloadPage" />

            <!-- Loading State -->
            <div v-else-if="isLoading" class="grid grid-cols-1 xl:grid-cols-12 gap-px bg-border border border-border">
                <SkeletonCard type="hero" class="xl:col-span-8" />
                <div class="xl:col-span-4 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-1 gap-px bg-border">
                    <SkeletonCard />
                    <SkeletonCard />
                </div>
                <SkeletonCard class="xl:col-span-12" />
                <SkeletonCard type="tall" class="xl:col-span-7" />
                <div class="xl:col-span-5 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-1 gap-px bg-border">
                    <SkeletonCard />
                    <SkeletonCard />
                </div>
            </div>

            <!-- Asymmetric Hairline Bento Grid -->
            <div v-else-if="weather" class="grid grid-cols-1 xl:grid-cols-12 gap-px bg-border border border-border">
                <!-- Row 1: Hero + Wind & Sun/UV Stack -->
                <CurrentWeatherCard
                    :city="city"
                    :country="country"
                    :weather="weather"
                    class="xl:col-span-8"
                />

                <div class="xl:col-span-4 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-1 gap-px bg-border">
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
                </div>

                <!-- Row 2: 24-Hour Interactive Trajectory & Strip -->
                <HourlyForecast
                    :hourly="weather.hourly"
                    :timezone="weather.timezone || timezone"
                    :utc-offset-seconds="weather.utc_offset_seconds"
                    class="xl:col-span-12"
                />

                <!-- Row 3: 7-Day Outlook + Moisture/Precipitation Stack -->
                <DailyForecast
                    :daily="weather.daily"
                    class="xl:col-span-7"
                />

                <div class="xl:col-span-5 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-1 gap-px bg-border">
                    <AirMoistureCard
                        :humidity="weather.current.humidity"
                        :dew-point="weather.current.dew_point"
                        :pressure="weather.current.pressure"
                    />
                    <PrecipitationCard
                        :precipitation="weather.current.precipitation"
                        :visibility="weather.current.visibility"
                        :daily-sum="weather.daily.precipitation_sum?.[0]"
                    />
                </div>
            </div>

            <ToastNotification
                :message="toastMessage"
                :type="toastType"
                @dismiss="toastMessage = null"
            />
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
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
import ToastNotification from '@/Components/ToastNotification.vue';
import { MapPin, MapPinOff } from 'lucide-vue-next';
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
const isSavingLocation = ref(false);
const toastMessage = ref(null);
const toastType = ref('error');

const showToast = (message, type = 'error') => {
    toastMessage.value = message;
    toastType.value = type;
};

const startLoading = () => (isLoading.value = true);
const stopLoading = () => (isLoading.value = false);

const savedLocations = ref([]);
const page = usePage();

const isSaved = computed(() => {
    return savedLocations.value.some(
        (loc) =>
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
    if (!page.props.auth?.user || isSavingLocation.value) return;
    isSavingLocation.value = true;
    try {
        if (isSaved.value) {
            const loc = savedLocations.value.find(
                (l) =>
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
    } finally {
        isSavingLocation.value = false;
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
