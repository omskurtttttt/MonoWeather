<template>
    <div class="min-h-dvh flex flex-col lg:flex-row bg-background text-foreground">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:px-3 focus:py-2 focus:bg-foreground focus:text-background focus:text-xs focus:font-mono focus:uppercase focus:outline-none focus:ring-1 focus:ring-ring"
        >
            Skip to main content
        </a>

        <!-- Mobile Header -->
        <header class="lg:hidden flex flex-col border-b border-border bg-background sticky top-0 z-30">
            <div class="flex items-center justify-between px-4 py-3">
                <div class="flex items-center gap-3">
                    <button
                        id="mobile-menu-toggle"
                        type="button"
                        @click="sidebarOpen = !sidebarOpen"
                        class="p-2 border border-border hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer"
                        aria-label="Toggle navigation menu"
                        :aria-expanded="sidebarOpen.toString()"
                        aria-controls="mobile-sidebar"
                    >
                        <Menu :size="18" :stroke-width="1.5" aria-hidden="true" />
                    </button>
                    <Link href="/" class="flex items-center gap-2 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                        <span class="inline-block w-2 h-2 bg-foreground" aria-hidden="true"></span>
                        <span class="text-xs font-semibold tracking-widest uppercase">MonoWeather</span>
                    </Link>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        id="mobile-unit-toggle"
                        type="button"
                        @click="toggleTempUnit"
                        class="px-2.5 py-1.5 text-xs border border-border hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring font-mono cursor-pointer"
                        :aria-label="tempUnit === 'celsius' ? 'Switch to Fahrenheit' : 'Switch to Celsius'"
                    >
                        {{ tempUnit === 'celsius' ? '°C' : '°F' }}
                    </button>
                    <button
                        id="mobile-theme-toggle"
                        type="button"
                        @click="toggleTheme"
                        class="p-2 border border-border hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer"
                        :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
                    >
                        <Sun v-if="theme === 'dark'" :size="16" :stroke-width="1.5" aria-hidden="true" />
                        <Moon v-else :size="16" :stroke-width="1.5" aria-hidden="true" />
                    </button>
                </div>
            </div>

            <!-- Mobile Search Box -->
            <div class="px-4 pb-3 w-full border-t border-border pt-3" v-if="$slots.search">
                <slot name="search"></slot>
            </div>
        </header>

        <!-- Mobile Sidebar Overlay -->
        <Transition name="overlay">
            <div
                v-if="sidebarOpen"
                class="fixed inset-0 bg-black/50 z-40 lg:hidden"
                @click="sidebarOpen = false"
            />
        </Transition>

        <!-- Sidebar -->
        <aside
            id="mobile-sidebar"
            aria-label="Sidebar Navigation"
            :class="[
                'fixed top-0 left-0 z-50 h-full w-60 border-r border-border bg-sidebar text-sidebar-foreground flex flex-col transition-transform duration-200 ease-in-out motion-reduce:transition-none',
                'lg:sticky lg:top-0 lg:h-dvh lg:translate-x-0',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full'
            ]"
        >
            <!-- Brand Block -->
            <div class="px-5 py-5 border-b border-border flex items-center justify-between">
                <Link href="/" class="flex items-center gap-2.5 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                    <span class="inline-block w-2.5 h-2.5 bg-foreground" aria-hidden="true"></span>
                    <span class="text-xs font-semibold tracking-widest uppercase">MonoWeather</span>
                </Link>
                <span class="text-[10px] text-muted-foreground border border-border px-1.5 py-0.5 uppercase tracking-widest">
                    v1.0.0
                </span>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-4 overflow-y-auto" aria-label="Primary">
                <p class="px-3 pb-2 text-[10px] uppercase tracking-widest text-muted-foreground">Navigation</p>
                <ul class="space-y-1">
                    <li v-for="(item, idx) in navItems" :key="item.name">
                        <Link
                            :id="`nav-${item.name.toLowerCase().replace(/\s+/g, '-')}`"
                            :href="item.href"
                            :class="[
                                'flex items-center justify-between px-3 py-2.5 text-xs tracking-wide transition-colors border focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring',
                                item.active
                                    ? 'bg-foreground text-background border-foreground font-semibold'
                                    : 'border-transparent text-muted-foreground hover:bg-muted hover:text-foreground hover:border-border'
                            ]"
                            @click="sidebarOpen = false"
                        >
                            <span class="flex items-center gap-3">
                                <component :is="item.icon" :size="16" :stroke-width="1.5" aria-hidden="true" />
                                <span>{{ item.name }}</span>
                            </span>
                            <span
                                class="text-[10px] tabular-nums opacity-60"
                                aria-hidden="true"
                            >0{{ idx + 1 }}</span>
                        </Link>
                    </li>
                </ul>
            </nav>

            <!-- Account & Data Footer -->
            <div class="border-t border-border">
                <div class="px-4 py-3 border-b border-border">
                    <Link
                        v-if="$page.props.auth?.user"
                        :href="route('profile.edit')"
                        class="flex items-center justify-between gap-2 text-xs hover:text-foreground text-muted-foreground transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                        @click="sidebarOpen = false"
                    >
                        <span class="flex items-center gap-2 min-w-0">
                            <UserIcon :size="14" :stroke-width="1.5" class="shrink-0" aria-hidden="true" />
                            <span class="truncate text-foreground font-medium">{{ $page.props.auth.user.name }}</span>
                        </span>
                        <span class="text-[10px] uppercase tracking-widest shrink-0">Profile</span>
                    </Link>
                    <Link
                        v-else
                        :href="route('login')"
                        class="flex items-center justify-between text-xs text-muted-foreground hover:text-foreground transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                        @click="sidebarOpen = false"
                    >
                        <span class="flex items-center gap-2">
                            <LogIn :size="14" :stroke-width="1.5" aria-hidden="true" />
                            <span>Sign In</span>
                        </span>
                        <span class="text-[10px] uppercase tracking-widest">Sync</span>
                    </Link>
                </div>
                <div class="px-4 py-3 flex items-center justify-between text-[10px] text-muted-foreground uppercase tracking-widest">
                    <span>Open-Meteo</span>
                    <span>Metric/Imp</span>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Desktop Header -->
            <header class="hidden lg:flex items-center justify-between gap-6 border-b border-border px-6 py-3 bg-background sticky top-0 z-20">
                <!-- Search -->
                <div class="flex-1 max-w-md">
                    <slot name="search">
                        <div class="text-[10px] uppercase tracking-widest text-muted-foreground">
                            Monochromatic Weather Telemetry
                        </div>
                    </slot>
                </div>

                <!-- Controls -->
                <div class="flex items-center gap-2">
                    <button
                        id="unit-toggle"
                        type="button"
                        @click="toggleTempUnit"
                        class="px-3 py-1.5 text-xs border border-border bg-card hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring font-mono cursor-pointer"
                        :aria-label="tempUnit === 'celsius' ? 'Switch to Fahrenheit' : 'Switch to Celsius'"
                    >
                        {{ tempUnit === 'celsius' ? 'UNIT: °C' : 'UNIT: °F' }}
                    </button>
                    <button
                        id="theme-toggle"
                        type="button"
                        @click="toggleTheme"
                        class="px-3 py-1.5 text-xs border border-border bg-card hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring flex items-center gap-2 cursor-pointer"
                        :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
                    >
                        <Sun v-if="theme === 'dark'" :size="14" :stroke-width="1.5" aria-hidden="true" />
                        <Moon v-else :size="14" :stroke-width="1.5" aria-hidden="true" />
                        <span class="uppercase tracking-widest">{{ theme === 'dark' ? 'Light' : 'Dark' }}</span>
                    </button>
                </div>
            </header>

            <!-- Page Content -->
            <main id="main-content" class="flex-1 p-4 lg:p-6 overflow-auto">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, markRaw } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Menu,
    Sun,
    Moon,
    LayoutDashboard,
    MapPin,
    Map as MapIcon,
    Settings,
    User as UserIcon,
    LogIn,
} from 'lucide-vue-next';
import { usePreferences } from '@/Composables/usePreferences';

const sidebarOpen = ref(false);
const { theme, tempUnit, toggleTheme, toggleTempUnit, initialize } = usePreferences();

onMounted(() => {
    initialize();
});

const page = usePage();

const navItems = computed(() => {
    const pathname = page.url.split('?')[0];

    return [
        {
            name: 'Dashboard',
            href: '/dashboard',
            icon: markRaw(LayoutDashboard),
            active: pathname === '/dashboard' || pathname.startsWith('/weather'),
        },
        {
            name: 'Saved Locations',
            href: '/saved-locations',
            icon: markRaw(MapPin),
            active: pathname === '/saved-locations',
        },
        {
            name: 'Maps',
            href: '/map',
            icon: markRaw(MapIcon),
            active: pathname === '/map',
        },
        {
            name: 'Settings',
            href: '/settings',
            icon: markRaw(Settings),
            active: pathname === '/settings',
        },
    ];
});
</script>

<style scoped>
.overlay-enter-active,
.overlay-leave-active {
    transition: opacity 0.2s ease;
}
.overlay-enter-from,
.overlay-leave-to {
    opacity: 0;
}
</style>
