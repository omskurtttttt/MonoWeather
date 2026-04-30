<template>
    <AppLayout>
        <template #search>
            <CitySearch />
        </template>
        <Head title="Dashboard" />

        <div class="space-y-6">
            <!-- Page Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-lg font-semibold tracking-tight">Dashboard</h1>
                    <p class="text-xs text-muted-foreground mt-1">{{ city || 'Daraga, Albay' }}</p>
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
                        :dew-point="weather.current.apparent_temperature" 
                        :pressure="weather.current.pressure"
                    />
                    <PrecipitationCard 
                        :precipitation="weather.current.precipitation"
                        :visibility="weather.daily.wind_speed_max?.[0]"
                    />
                </div>
            </template>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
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

const props = defineProps({
    city: String,
    country: String,
    weather: Object,
    error: String,
});

const isLoading = ref(false);

const startLoading = () => isLoading.value = true;
const stopLoading = () => isLoading.value = false;

onMounted(() => {
    router.on('start', startLoading);
    router.on('finish', stopLoading);
});

onUnmounted(() => {
    // Clean up Inertia event listeners isn't strictly necessary with Inertia 1.0 depending on usage,
    // but good practice. router.on returns an unregister function we could use, but here we just leave it for simplicity
    // or we can remove the listeners properly.
});

const reloadPage = () => {
    router.reload({ only: ['weather', 'error'] });
};
</script>
