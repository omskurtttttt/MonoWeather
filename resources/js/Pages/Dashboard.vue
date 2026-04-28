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

            <!-- Main Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                <CurrentWeatherCard 
                    v-if="weather"
                    :city="city" 
                    :country="country" 
                    :weather="weather" 
                    class="xl:col-span-3"
                />

                <HourlyForecast 
                    v-if="weather"
                    :hourly="weather.hourly" 
                />
            </div>

            <DailyForecast 
                v-if="weather"
                :daily="weather.daily" 
            />

            <!-- Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4" v-if="weather">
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
                    :visibility="weather.daily.wind_speed_max?.[0] /* Passing max wind temporarily as placeholder since visibility not in API */"
                />
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import CitySearch from '@/Components/CitySearch.vue';
import CurrentWeatherCard from '@/Components/CurrentWeatherCard.vue';
import HourlyForecast from '@/Components/HourlyForecast.vue';
import DailyForecast from '@/Components/DailyForecast.vue';
import WindCard from '@/Components/WindCard.vue';
import SunUvCard from '@/Components/SunUvCard.vue';
import AirMoistureCard from '@/Components/AirMoistureCard.vue';
import PrecipitationCard from '@/Components/PrecipitationCard.vue';

defineProps({
    city: String,
    country: String,
    weather: Object,
    error: String,
});
</script>
