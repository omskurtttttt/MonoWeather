<template>
    <AppLayout>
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
                />

                <!-- Wind Placeholder -->
                <div class="border border-border bg-card p-6">
                    <p class="text-xs text-muted-foreground uppercase tracking-widest mb-4">Wind</p>
                    <p class="text-2xl font-semibold tabular-nums">-- km/h</p>
                    <p class="text-xs text-muted-foreground mt-1">Gusts: -- km/h</p>
                </div>

                <HourlyForecast 
                    v-if="weather"
                    :hourly="weather.hourly" 
                />
            </div>

            <DailyForecast 
                v-if="weather"
                :daily="weather.daily" 
            />
        </div>
    </AppLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import CurrentWeatherCard from '@/Components/CurrentWeatherCard.vue';
import HourlyForecast from '@/Components/HourlyForecast.vue';
import DailyForecast from '@/Components/DailyForecast.vue';

defineProps({
    city: String,
    country: String,
    weather: Object,
    error: String,
});
</script>
