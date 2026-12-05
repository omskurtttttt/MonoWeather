<script setup>
import { ref, computed, onMounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { usePreferences } from '@/Composables/usePreferences';
import {
    Sun,
    Moon,
    Wind,
    CloudRain,
    CloudLightning,
    Cloud,
    CloudSun,
    ArrowRight,
    Github,
    Compass,
    Shield,
    Layers,
    RefreshCw,
    Navigation,
} from 'lucide-vue-next';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const { theme, toggleTheme, initialize } = usePreferences();

onMounted(() => {
    initialize();
});

const previewCities = [
    {
        id: 'daraga',
        name: 'Daraga',
        country: 'Philippines',
        coords: '13.16°N · 123.70°E',
        temp: 29,
        feelsLike: 33,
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
            { time: '16:00', temp: 27, icon: Cloud },
        ],
    },
    {
        id: 'tokyo',
        name: 'Tokyo',
        country: 'Japan',
        coords: '35.69°N · 139.69°E',
        temp: 21,
        feelsLike: 20,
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
            { time: '16:00', temp: 18, icon: Sun },
        ],
    },
    {
        id: 'newyork',
        name: 'New York',
        country: 'United States',
        coords: '40.71°N · 74.01°W',
        temp: 14,
        feelsLike: 12,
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
            { time: '16:00', temp: 12, icon: Sun },
        ],
    },
    {
        id: 'london',
        name: 'London',
        country: 'United Kingdom',
        coords: '51.51°N · 0.13°W',
        temp: 11,
        feelsLike: 9,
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
            { time: '16:00', temp: 11, icon: CloudSun },
        ],
    },
];

const selectedCityIndex = ref(0);
const selectedCity = computed(() => previewCities[selectedCityIndex.value]);

const sparklinePoints = computed(() => {
    const temps = selectedCity.value.hourly.map((h) => h.temp);
    const min = Math.min(...temps);
    const max = Math.max(...temps);
    const range = max - min || 1;
    const width = 280;
    const height = 44;
    const padX = 14;
    const padY = 8;

    return temps
        .map((t, idx) => {
            const x = padX + (idx / Math.max(temps.length - 1, 1)) * (width - padX * 2);
            const y = padY + (1 - (t - min) / range) * (height - padY * 2);
            return `${x.toFixed(1)},${y.toFixed(1)}`;
        })
        .join(' ');
});

const architecturePillars = [
    {
        code: '01',
        title: 'Brutalist Bento',
        description: 'Zero-radius geometry, 1px hairline grids, Geist Mono typography, and WCAG-verified light/dark contrast.',
        icon: Compass,
    },
    {
        code: '02',
        title: 'Live Radar Map',
        description: 'Global RainViewer precipitation overlays rendered atop monochrome CARTO basemaps with timeline playback.',
        icon: Layers,
    },
    {
        code: '03',
        title: 'Resilient Cache',
        description: 'Timezone-scoped 15-minute weather caching and 24-hour geocoding lookup with automatic failure bypass.',
        icon: RefreshCw,
    },
    {
        code: '04',
        title: 'Synced Bookmarks',
        description: 'Guest-ready local preferences plus authenticated sync for up to 10 saved locations across devices.',
        icon: Shield,
    },
];
</script>

<template>
    <Head title="Welcome to MonoWeather">
        <meta name="description" content="MonoWeather is a high-performance, minimalist weather dashboard built with Laravel, Inertia.js, and Vue 3, featuring a monochromatic brutalist design." />
    </Head>

    <div class="min-h-dvh bg-background text-foreground flex flex-col font-mono selection:bg-foreground selection:text-background text-xs">
        <a
            href="#welcome-main"
            class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:px-3 focus:py-2 focus:bg-foreground focus:text-background focus:text-xs focus:uppercase"
        >
            Skip to content
        </a>

        <!-- Top Nav Bar -->
        <header class="border-b border-border bg-background/95 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-2 text-xs font-semibold tracking-widest uppercase border border-border px-3 py-1.5 bg-card">
                        <span class="w-2 h-2 bg-foreground" aria-hidden="true"></span>
                        MonoWeather
                    </span>
                    <span class="hidden sm:inline-block text-[10px] uppercase tracking-widest text-muted-foreground">
                        Open-Meteo · RainViewer
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="toggleTheme"
                        class="p-2 border border-border hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer"
                        :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
                    >
                        <Sun v-if="theme === 'dark'" :size="15" :stroke-width="1.5" aria-hidden="true" />
                        <Moon v-else :size="15" :stroke-width="1.5" aria-hidden="true" />
                    </button>

                    <nav v-if="canLogin" class="flex items-center gap-2" aria-label="Account">
                        <Link
                            v-if="$page.props.auth?.user"
                            :href="route('dashboard')"
                            class="px-4 py-2 border border-foreground bg-foreground text-background font-semibold uppercase tracking-widest hover:bg-muted hover:text-foreground hover:border-border transition-colors text-[10px]"
                        >
                            Dashboard
                        </Link>

                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="px-4 py-2 border border-border font-semibold uppercase tracking-widest hover:bg-muted transition-colors text-[10px]"
                            >
                                Log in
                            </Link>

                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="hidden sm:inline-block px-4 py-2 border border-foreground bg-foreground text-background font-semibold uppercase tracking-widest hover:bg-muted hover:text-foreground hover:border-border transition-colors text-[10px]"
                            >
                                Register
                            </Link>
                        </template>
                    </nav>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main id="welcome-main" class="flex-1 flex flex-col">
            <!-- Hero Section -->
            <section class="border-b border-border brutalist-grid-bg">
                <div class="max-w-7xl mx-auto w-full px-6 py-12 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-stretch">
                    <!-- Left Column: Direct Hero -->
                    <div class="lg:col-span-6 flex flex-col justify-between bg-background border border-border p-6 sm:p-8 space-y-8">
                        <div class="space-y-6">
                            <div class="flex items-center justify-between border-b border-border pb-4">
                                <span class="text-[10px] tracking-widest uppercase text-muted-foreground">
                                    Real-Time Weather
                                </span>
                                <span class="border border-border bg-muted px-2 py-0.5 text-[10px] tracking-widest uppercase text-foreground">
                                    v1.0.0
                                </span>
                            </div>

                            <h1 class="text-4xl sm:text-5xl xl:text-6xl font-semibold tracking-tighter leading-[0.95] uppercase">
                                Weather<br />Without<br />The Noise.
                            </h1>

                            <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed max-w-lg">
                                Real-time atmospheric conditions, 24-hour forecast curves, and live precipitation radar in high-contrast monochrome.
                            </p>

                            <ul class="space-y-2 border-t border-border pt-4 text-xs text-foreground">
                                <li class="flex items-center gap-2.5">
                                    <span class="w-1.5 h-1.5 bg-foreground shrink-0" aria-hidden="true"></span>
                                    <span>Timezone-accurate 24h &amp; 7-day forecasts via Open-Meteo</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="w-1.5 h-1.5 bg-foreground shrink-0" aria-hidden="true"></span>
                                    <span>Interactive monochrome radar playback powered by RainViewer</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="w-1.5 h-1.5 bg-foreground shrink-0" aria-hidden="true"></span>
                                    <span>Custom °C/°F, wind, precipitation &amp; 12h/24h unit persistence</span>
                                </li>
                            </ul>
                        </div>

                        <div class="flex flex-wrap gap-3 pt-2">
                            <Link
                                :href="route('dashboard')"
                                class="px-6 py-3 border border-foreground bg-foreground text-background font-semibold uppercase tracking-widest hover:bg-muted hover:text-foreground hover:border-border transition-colors flex items-center gap-2 group focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                            >
                                <span>Open Dashboard</span>
                                <ArrowRight :size="14" class="group-hover:translate-x-1 transition-transform motion-reduce:transform-none" aria-hidden="true" />
                            </Link>

                            <Link
                                :href="route('map')"
                                class="px-5 py-3 border border-border bg-card font-semibold uppercase tracking-widest hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                            >
                                Radar Map
                            </Link>

                            <a
                                href="https://github.com/omskurtttttt/MonoWeather"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="px-5 py-3 border border-border bg-card font-semibold uppercase tracking-widest hover:bg-muted transition-colors flex items-center gap-2 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                            >
                                <Github :size="14" aria-hidden="true" />
                                <span>GitHub</span>
                            </a>
                        </div>
                    </div>

                    <!-- Right Column: Interactive Bento Preview -->
                    <div class="lg:col-span-6 border border-border bg-card flex flex-col justify-between">
                        <!-- Widget Header -->
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border px-5 py-3.5 bg-background">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 bg-foreground animate-pulse motion-reduce:animate-none" aria-hidden="true"></span>
                                <span class="text-[10px] tracking-widest uppercase text-muted-foreground">Live Preview</span>
                            </div>

                            <!-- City Selector Tabs -->
                            <div class="flex flex-wrap border border-border text-[10px]" role="group" aria-label="Preview cities">
                                <button
                                    v-for="(city, index) in previewCities"
                                    :key="city.id"
                                    type="button"
                                    :aria-pressed="(selectedCityIndex === index).toString()"
                                    @click="selectedCityIndex = index"
                                    :class="[
                                        'px-2.5 py-1 uppercase tracking-wider transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer',
                                        selectedCityIndex === index
                                            ? 'bg-foreground text-background font-semibold'
                                            : 'hover:bg-muted text-foreground'
                                    ]"
                                >
                                    {{ city.name }}
                                </button>
                            </div>
                        </div>

                        <!-- Hairline Bento Preview Cells -->
                        <div class="flex-1 grid grid-cols-2 gap-px bg-border">
                            <!-- Hero Temp Tile -->
                            <div class="col-span-2 bg-background p-5 flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest">
                                        {{ selectedCity.coords }}
                                    </p>
                                    <h2 class="text-sm font-semibold tracking-tight mt-1">
                                        {{ selectedCity.name }},
                                        <span class="text-muted-foreground font-normal">{{ selectedCity.country }}</span>
                                    </h2>
                                    <div class="mt-4 flex items-baseline gap-3">
                                        <span class="text-5xl font-semibold leading-none tabular-nums tracking-tighter">
                                            {{ selectedCity.temp }}°C
                                        </span>
                                        <div class="space-y-0.5">
                                            <p class="text-xs font-medium">{{ selectedCity.condition }}</p>
                                            <p class="text-[10px] text-muted-foreground tabular-nums">
                                                Feels {{ selectedCity.feelsLike }}° · H {{ selectedCity.high }}° / L {{ selectedCity.low }}°
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-3 border border-border bg-card shrink-0">
                                    <component :is="selectedCity.icon" :size="30" :stroke-width="1.5" class="text-foreground" aria-hidden="true" />
                                </div>
                            </div>

                            <!-- Wind Tile -->
                            <div class="bg-background p-4 flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest flex items-center gap-1.5">
                                        <Wind :size="11" :stroke-width="1.5" aria-hidden="true" />
                                        Wind
                                    </p>
                                    <p class="text-sm font-semibold tabular-nums mt-2">{{ selectedCity.wind }}</p>
                                </div>
                                <div class="w-8 h-8 border border-border flex items-center justify-center relative bg-card">
                                    <Navigation
                                        :size="11"
                                        :stroke-width="1.5"
                                        class="text-foreground"
                                        aria-hidden="true"
                                        :style="{ transform: `rotate(${selectedCity.direction}deg)` }"
                                    />
                                </div>
                            </div>

                            <!-- Precip / Humidity Tile -->
                            <div class="bg-background p-4 flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest flex items-center gap-1.5">
                                        <CloudRain :size="11" :stroke-width="1.5" aria-hidden="true" />
                                        Precip
                                    </p>
                                    <p class="text-sm font-semibold tabular-nums mt-2">{{ selectedCity.precip }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Humidity</p>
                                    <p class="text-xs font-semibold tabular-nums mt-2">{{ selectedCity.humidity }}</p>
                                </div>
                            </div>

                            <!-- Hourly Curve + Strip -->
                            <div class="col-span-2 bg-background p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Hourly Trajectory</p>
                                    <span class="text-[10px] text-muted-foreground uppercase tracking-widest">UV: {{ selectedCity.uv }}</span>
                                </div>

                                <svg viewBox="0 0 280 44" class="w-full h-11 overflow-visible" aria-hidden="true">
                                    <polyline
                                        :points="sparklinePoints"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        class="text-foreground"
                                    />
                                </svg>

                                <div class="grid grid-cols-5 gap-2 text-center">
                                    <div
                                        v-for="(hour, idx) in selectedCity.hourly"
                                        :key="idx"
                                        class="border border-border bg-card py-2 px-1 flex flex-col items-center gap-1"
                                    >
                                        <span class="text-[9px] text-muted-foreground tabular-nums">{{ hour.time }}</span>
                                        <component :is="hour.icon" :size="12" :stroke-width="1.5" class="text-foreground" aria-hidden="true" />
                                        <span class="text-[11px] font-semibold tabular-nums">{{ hour.temp }}°</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Architecture Bento Grid Section -->
            <section class="px-6 py-14 bg-background">
                <div class="max-w-7xl mx-auto w-full space-y-8">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-border pb-4">
                        <div>
                            <p class="text-[10px] tracking-widest uppercase text-muted-foreground">System Specifications</p>
                            <h2 class="text-xl sm:text-2xl font-semibold uppercase tracking-tight mt-1">Core Architecture</h2>
                        </div>
                        <p class="text-xs text-muted-foreground max-w-md">
                            Built for speed, clarity, and resilient API caching without decorative clutter.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-px bg-border border border-border">
                        <div
                            v-for="pillar in architecturePillars"
                            :key="pillar.code"
                            class="bg-card p-6 flex flex-col justify-between gap-6"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] tracking-widest text-muted-foreground tabular-nums">{{ pillar.code }}</span>
                                <div class="w-8 h-8 border border-border flex items-center justify-center bg-background">
                                    <component :is="pillar.icon" :size="15" :stroke-width="1.5" aria-hidden="true" />
                                </div>
                            </div>
                            <div class="space-y-2">
                                <h3 class="text-xs font-semibold uppercase tracking-wider">{{ pillar.title }}</h3>
                                <p class="text-xs text-muted-foreground leading-relaxed">{{ pillar.description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-border px-6 py-8 bg-background">
            <div class="max-w-7xl mx-auto w-full flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-muted-foreground">
                <div class="flex items-center gap-2">
                    <span class="font-semibold text-foreground uppercase tracking-widest">MonoWeather</span>
                    <span>· MIT License</span>
                </div>

                <div class="flex flex-wrap items-center gap-3 text-[10px] uppercase tracking-widest">
                    <span>Laravel 13</span>
                    <span class="text-border">/</span>
                    <span>Inertia.js v3</span>
                    <span class="text-border">/</span>
                    <span>Vue 3</span>
                    <span class="text-border">/</span>
                    <span>Tailwind 4</span>
                </div>
            </div>
        </footer>
    </div>
</template>
