<script setup>
import { ref, computed, onMounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { usePreferences } from '@/Composables/usePreferences';
import { 
    Sun, Moon, Wind, CloudRain, CloudLightning, Cloud, CloudSun, 
    ArrowRight, Github, Compass, Shield, Layers, RefreshCw, Navigation
} from 'lucide-vue-next';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const { theme, toggleTheme, initialize } = usePreferences();

onMounted(() => {
    initialize();
});

// Interactive preview widget mock data
const previewCities = [
    {
        id: 'daraga',
        name: 'Daraga',
        country: 'Philippines',
        temp: 29,
        condition: 'Thunderstorm',
        icon: CloudLightning,
        high: 32,
        low: 25,
        wind: '24 km/h',
        direction: 135,
        humidity: '85%',
        precip: '12.0 mm',
        uv: 'Extreme',
        hourly: [
            { time: '12:00', temp: 31, icon: Sun },
            { time: '13:00', temp: 32, icon: Sun },
            { time: '14:00', temp: 29, icon: CloudLightning },
            { time: '15:00', temp: 28, icon: CloudRain },
            { time: '16:00', temp: 27, icon: Cloud }
        ]
    },
    {
        id: 'tokyo',
        name: 'Tokyo',
        country: 'Japan',
        temp: 21,
        condition: 'Clear Sky',
        icon: Sun,
        high: 23,
        low: 15,
        wind: '12 km/h',
        direction: 45,
        humidity: '55%',
        precip: '0.0 mm',
        uv: 'Moderate',
        hourly: [
            { time: '12:00', temp: 21, icon: Sun },
            { time: '13:00', temp: 22, icon: Sun },
            { time: '14:00', temp: 22, icon: Sun },
            { time: '15:00', temp: 20, icon: Sun },
            { time: '16:00', temp: 18, icon: Sun }
        ]
    },
    {
        id: 'newyork',
        name: 'New York',
        country: 'United States',
        temp: 14,
        condition: 'Partly Cloudy',
        icon: CloudSun,
        high: 17,
        low: 9,
        wind: '18 km/h',
        direction: 270,
        humidity: '65%',
        precip: '0.1 mm',
        uv: 'Low',
        hourly: [
            { time: '12:00', temp: 13, icon: Cloud },
            { time: '13:00', temp: 14, icon: CloudSun },
            { time: '14:00', temp: 15, icon: CloudSun },
            { time: '15:00', temp: 14, icon: Sun },
            { time: '16:00', temp: 12, icon: Sun }
        ]
    },
    {
        id: 'london',
        name: 'London',
        country: 'United Kingdom',
        temp: 11,
        condition: 'Moderate Rain',
        icon: CloudRain,
        high: 13,
        low: 8,
        wind: '22 km/h',
        direction: 225,
        humidity: '92%',
        precip: '4.8 mm',
        uv: 'Low',
        hourly: [
            { time: '12:00', temp: 10, icon: CloudRain },
            { time: '13:00', temp: 11, icon: CloudRain },
            { time: '14:00', temp: 11, icon: Cloud },
            { time: '15:00', temp: 12, icon: Cloud },
            { time: '16:00', temp: 11, icon: CloudSun }
        ]
    }
];

const selectedCityIndex = ref(0);
const selectedCity = computed(() => previewCities[selectedCityIndex.value]);
</script>

<template>
    <Head title="Welcome to MonoWeather">
        <meta name="description" content="MonoWeather is a high-performance, minimalist weather dashboard built with Laravel, Inertia.js, and Vue 3, featuring a monochromatic brutalist design." />
    </Head>
    
    <div class="min-h-screen bg-background text-foreground flex flex-col font-mono selection:bg-foreground selection:text-background text-xs">
        <!-- Top Nav Bar -->
        <header class="border-b border-border bg-background px-6 py-4 flex items-center justify-between sticky top-0 z-50">
            <div class="flex items-center gap-3">
                <span class="text-xs font-semibold tracking-tight uppercase border border-border px-3 py-1 bg-card">
                    MonoWeather
                </span>
            </div>
            
            <div class="flex items-center gap-4">
                <!-- Theme Toggle -->
                <button
                    @click="toggleTheme"
                    class="p-2 border border-border hover:bg-muted transition-colors cursor-pointer"
                    aria-label="Toggle Theme"
                >
                    <Sun v-if="theme === 'dark'" :size="16" :stroke-width="1.5" />
                    <Moon v-else :size="16" :stroke-width="1.5" />
                </button>

                <!-- Auth Navigation -->
                <nav v-if="canLogin" class="flex items-center gap-2">
                    <Link
                        v-if="$page.props.auth?.user"
                        :href="route('dashboard')"
                        class="px-4 py-1.5 border border-foreground bg-foreground text-background font-semibold uppercase hover:bg-muted hover:text-foreground hover:border-border transition-colors text-[10px]"
                    >
                        Dashboard
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="px-4 py-1.5 border border-border font-semibold uppercase hover:bg-muted transition-colors text-[10px]"
                        >
                            Log in
                        </Link>

                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="hidden sm:inline-block px-4 py-1.5 border border-foreground bg-foreground text-background font-semibold uppercase hover:bg-muted hover:text-foreground hover:border-border transition-colors text-[10px]"
                        >
                            Register
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-1 flex flex-col">
            <!-- Hero Section -->
            <section class="border-b border-border px-6 py-16 lg:py-24 max-w-7xl mx-auto w-full grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-block border border-border bg-muted px-2 py-0.5 text-[9px] tracking-widest uppercase text-muted-foreground">
                        Project Version 1.0.0
                    </div>
                    
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-semibold tracking-tighter leading-none uppercase">
                        Minimalist <br class="hidden sm:inline" />Weather <br />Interface.
                    </h1>
                    
                    <p class="text-xs text-muted-foreground leading-relaxed max-w-xl">
                        A high-performance weather dashboard built with Laravel, Inertia.js, and Vue 3. 
                        Designed with a striking monochromatic brutalist aesthetic, smart server caching, 
                        and custom measurements.
                    </p>
                    
                    <div class="flex flex-wrap gap-3 pt-2">
                        <Link
                            :href="route('dashboard')"
                            class="px-6 py-3 border border-foreground bg-foreground text-background font-semibold uppercase hover:bg-muted hover:text-foreground hover:border-border transition-colors flex items-center gap-2 group"
                        >
                            <span>Open Dashboard</span>
                            <ArrowRight :size="14" class="group-hover:translate-x-1 transition-transform" />
                        </Link>
                        
                        <a
                            href="https://github.com/omskurtttttt/MonoWeather"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="px-6 py-3 border border-border font-semibold uppercase hover:bg-muted transition-colors flex items-center gap-2"
                        >
                            <Github :size="14" />
                            <span>Repository</span>
                        </a>
                    </div>
                </div>

                <!-- Interactive Preview Widget -->
                <div class="lg:col-span-6 border border-border bg-card p-6 relative flex flex-col justify-between self-stretch">
                    <!-- Widget Header -->
                    <div class="flex items-center justify-between border-b border-border pb-4 mb-4">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 bg-green-500 animate-pulse"></span>
                            <span class="text-[9px] tracking-wider uppercase text-muted-foreground">Live App Preview</span>
                        </div>
                        
                        <!-- Mini Tab Selectors -->
                        <div class="flex border border-border text-[9px]">
                            <button
                                v-for="(city, index) in previewCities"
                                :key="city.id"
                                @click="selectedCityIndex = index"
                                :class="[
                                    'px-2.5 py-1 uppercase transition-colors cursor-pointer',
                                    selectedCityIndex === index 
                                        ? 'bg-foreground text-background font-semibold' 
                                        : 'hover:bg-muted text-foreground'
                                ]"
                            >
                                {{ city.name }}
                            </button>
                        </div>
                    </div>

                    <!-- Mini Dashboard Layout -->
                    <div class="space-y-4">
                        <!-- Hero Card Preview -->
                        <div class="border border-border p-4 flex items-center justify-between bg-background">
                            <div>
                                <p class="text-[8px] text-muted-foreground uppercase tracking-widest mb-1">Current Weather</p>
                                <h3 class="text-xs font-semibold tracking-tight">
                                    {{ selectedCity.name }}, 
                                    <span class="text-muted-foreground font-normal">{{ selectedCity.country }}</span>
                                </h3>
                                <div class="mt-4 flex items-end gap-2">
                                    <span class="text-3xl font-semibold leading-none tabular-nums tracking-tighter">{{ selectedCity.temp }}°C</span>
                                    <span class="text-[10px] pb-0.5 text-muted-foreground">{{ selectedCity.condition }}</span>
                                </div>
                            </div>
                            <component :is="selectedCity.icon" :size="38" :stroke-width="1.5" class="text-foreground shrink-0" />
                        </div>

                        <!-- Mini Stats Grid -->
                        <div class="grid grid-cols-2 gap-3">
                            <div class="border border-border p-3 bg-background flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[8px] text-muted-foreground uppercase tracking-widest">Wind</span>
                                    <Wind :size="12" :stroke-width="1.5" class="text-muted-foreground" />
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] font-semibold">{{ selectedCity.wind }}</span>
                                    <div class="w-6 h-6 rounded-full border border-border flex items-center justify-center relative">
                                        <Navigation 
                                            :size="8" 
                                            :stroke-width="1.5" 
                                            class="text-foreground absolute animate-pulse"
                                            :style="{ transform: `rotate(${selectedCity.direction}deg)` }"
                                        />
                                    </div>
                                </div>
                            </div>

                            <div class="border border-border p-3 bg-background flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[8px] text-muted-foreground uppercase tracking-widest">Rain</span>
                                    <CloudRain :size="12" :stroke-width="1.5" class="text-muted-foreground" />
                                </div>
                                <div class="flex justify-between items-baseline">
                                    <span class="text-[11px] font-semibold">{{ selectedCity.precip }}</span>
                                    <span class="text-[8px] text-muted-foreground uppercase tracking-widest font-mono">Last 24h</span>
                                </div>
                            </div>
                        </div>

                        <!-- Mini Hourly Forecast -->
                        <div class="border border-border p-3 bg-background">
                            <p class="text-[8px] text-muted-foreground uppercase tracking-widest mb-3">Hourly Forecast</p>
                            <div class="flex justify-between text-center overflow-x-auto gap-2">
                                <div 
                                    v-for="(hour, idx) in selectedCity.hourly" 
                                    :key="idx"
                                    class="flex-1 flex flex-col items-center gap-1 border border-border py-1.5 min-w-[44px]"
                                >
                                    <span class="text-[8px] text-muted-foreground">{{ hour.time }}</span>
                                    <component :is="hour.icon" :size="12" :stroke-width="1.5" class="text-foreground" />
                                    <span class="text-[10px] font-semibold">{{ hour.temp }}°</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Grid Section -->
            <section class="border-t border-border px-6 py-16 bg-muted/30">
                <div class="max-w-7xl mx-auto w-full space-y-12">
                    <div class="space-y-4 max-w-xl">
                        <p class="text-[10px] tracking-widest uppercase text-muted-foreground">Technical Features</p>
                        <h2 class="text-2xl sm:text-3xl font-semibold uppercase tracking-tight">Core Project Architecture</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Card 1 -->
                        <div class="border border-border bg-card p-6 flex flex-col justify-between">
                            <div class="space-y-4">
                                <div class="w-8 h-8 border border-border flex items-center justify-center bg-background">
                                    <Compass :size="16" :stroke-width="1.5" />
                                </div>
                                <h3 class="text-[11px] font-semibold uppercase tracking-wider">Brutalist Design</h3>
                                <p class="text-xs text-muted-foreground leading-relaxed">
                                    Zero rounded corners, grid lines, monospace typography, and a curated high-contrast monochromatic layout. Complete dark-mode toggling with system preferences support.
                                </p>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="border border-border bg-card p-6 flex flex-col justify-between">
                            <div class="space-y-4">
                                <div class="w-8 h-8 border border-border flex items-center justify-center bg-background">
                                    <Layers :size="16" :stroke-width="1.5" />
                                </div>
                                <h3 class="text-[11px] font-semibold uppercase tracking-wider">Live Radar Map</h3>
                                <p class="text-xs text-muted-foreground leading-relaxed">
                                    Seamless mapping of global rainfall using Leaflet layers customized in grayscale, alongside saturated RainViewer radar overlays and timeline playback animation.
                                </p>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="border border-border bg-card p-6 flex flex-col justify-between">
                            <div class="space-y-4">
                                <div class="w-8 h-8 border border-border flex items-center justify-center bg-background">
                                    <RefreshCw :size="16" :stroke-width="1.5" />
                                </div>
                                <h3 class="text-[11px] font-semibold uppercase tracking-wider">Smart Caching</h3>
                                <p class="text-xs text-muted-foreground leading-relaxed">
                                    Includes a cache wrapper layer utilizing Laravel Cache to limit API queries to once every 15 minutes for weather data and 24 hours for coordinate search resolutions.
                                </p>
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="border border-border bg-card p-6 flex flex-col justify-between">
                            <div class="space-y-4">
                                <div class="w-8 h-8 border border-border flex items-center justify-center bg-background">
                                    <Shield :size="16" :stroke-width="1.5" />
                                </div>
                                <h3 class="text-[11px] font-semibold uppercase tracking-wider">User Saved Sync</h3>
                                <p class="text-xs text-muted-foreground leading-relaxed">
                                    Secure registration and session flow allowing authenticated users to bookmark up to 10 cities and save custom unit preferences seamlessly in the database.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-border px-6 py-12 bg-background">
            <div class="max-w-7xl mx-auto w-full flex flex-col md:flex-row items-center justify-between gap-6 text-xs text-muted-foreground">
                <div class="flex items-center gap-2">
                    <span class="font-semibold text-foreground uppercase">MonoWeather</span>
                    <span>© 2026. Open-source software under the MIT License.</span>
                </div>
                
                <div class="flex gap-4 text-[10px]">
                    <span class="hover:text-foreground">Laravel 13</span>
                    <span class="text-border">|</span>
                    <span class="hover:text-foreground">Inertia.js v3</span>
                    <span class="text-border">|</span>
                    <span class="hover:text-foreground">Vue 3</span>
                    <span class="text-border">|</span>
                    <span class="hover:text-foreground">Tailwind 4</span>
                </div>
            </div>
        </footer>
    </div>
</template>
