<template>
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Header -->
        <header class="lg:hidden flex items-center justify-between border-b border-border px-4 py-3 bg-background">
            <button
                id="mobile-menu-toggle"
                @click="sidebarOpen = !sidebarOpen"
                class="p-2 hover:bg-muted transition-colors"
            >
                <Menu :size="20" :stroke-width="1.5" />
            </button>
            <span class="text-sm font-semibold tracking-tight uppercase">MonoWeather</span>
            <div class="flex items-center gap-2">
                <button
                    id="mobile-unit-toggle"
                    @click="toggleTempUnit"
                    class="px-2 py-1 text-xs border border-border hover:bg-muted transition-colors"
                >
                    {{ tempUnit === 'celsius' ? '°C' : '°F' }}
                </button>
                <button
                    id="mobile-theme-toggle"
                    @click="toggleTheme"
                    class="p-2 hover:bg-muted transition-colors"
                >
                    <Sun v-if="theme === 'dark'" :size="18" :stroke-width="1.5" />
                    <Moon v-else :size="18" :stroke-width="1.5" />
                </button>
            </div>
        </header>

        <!-- Mobile Sidebar Overlay -->
        <Transition name="overlay">
            <div
                v-if="sidebarOpen"
                class="fixed inset-0 bg-black/40 z-40 lg:hidden"
                @click="sidebarOpen = false"
            />
        </Transition>

        <!-- Sidebar -->
        <aside
            :class="[
                'fixed top-0 left-0 z-50 h-full w-56 border-r border-border bg-sidebar text-sidebar-foreground flex flex-col transition-transform duration-200 ease-in-out',
                'lg:static lg:translate-x-0',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full'
            ]"
        >
            <!-- Logo -->
            <div class="px-5 py-5 border-b border-border">
                <span class="text-sm font-semibold tracking-tight uppercase">MonoWeather</span>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-4">
                <ul class="space-y-1">
                    <li v-for="item in navItems" :key="item.name">
                        <Link
                            :id="`nav-${item.name.toLowerCase().replace(/\s+/g, '-')}`"
                            :href="item.href"
                            :class="[
                                'flex items-center gap-3 px-3 py-2 text-xs tracking-wide transition-colors',
                                item.active
                                    ? 'bg-muted text-foreground font-semibold'
                                    : 'text-muted-foreground hover:bg-muted hover:text-foreground',
                                item.disabled ? 'opacity-40 pointer-events-none' : ''
                            ]"
                            @click="sidebarOpen = false"
                        >
                            <component :is="item.icon" :size="18" :stroke-width="1.5" />
                            <span>{{ item.name }}</span>
                            <span
                                v-if="item.disabled"
                                class="ml-auto text-[10px] uppercase tracking-widest text-muted-foreground"
                            >v2</span>
                        </Link>
                    </li>
                </ul>
            </nav>

            <!-- Sidebar Footer -->
            <div class="px-5 py-4 border-t border-border">
                <p class="text-[10px] text-muted-foreground tracking-wide">
                    Data by Open-Meteo
                </p>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-h-screen">
            <!-- Desktop Header -->
            <header class="hidden lg:flex items-center justify-between border-b border-border px-6 py-3 bg-background">
                <!-- Search -->
                <div class="flex-1 max-w-md">
                    <slot name="search">
                        <div class="relative">
                            <Search :size="16" :stroke-width="1.5" class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground" />
                            <input
                                id="city-search-input"
                                type="text"
                                placeholder="Search city..."
                                class="w-full bg-background border border-input pl-9 pr-4 py-2 text-xs font-mono placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-ring"
                                readonly
                            />
                        </div>
                    </slot>
                </div>

                <!-- Controls -->
                <div class="flex items-center gap-3">
                    <button
                        id="unit-toggle"
                        @click="toggleTempUnit"
                        class="px-3 py-1.5 text-xs border border-border hover:bg-muted transition-colors font-mono"
                    >
                        {{ tempUnit === 'celsius' ? '°C' : '°F' }}
                    </button>
                    <button
                        id="theme-toggle"
                        @click="toggleTheme"
                        class="p-2 border border-border hover:bg-muted transition-colors"
                    >
                        <Sun v-if="theme === 'dark'" :size="16" :stroke-width="1.5" />
                        <Moon v-else :size="16" :stroke-width="1.5" />
                    </button>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-4 lg:p-6 overflow-auto">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, markRaw } from 'vue';
import { Link } from '@inertiajs/vue3';
import {
    Menu,
    Search,
    Sun,
    Moon,
    LayoutDashboard,
    MapPin,
    Map as MapIcon,
    Settings,
} from 'lucide-vue-next';
import { usePreferences } from '@/Composables/usePreferences';

// --- Sidebar State ---
const sidebarOpen = ref(false);

// --- Preferences ---
const { theme, tempUnit, toggleTheme, toggleTempUnit, initialize } = usePreferences();

onMounted(() => {
    initialize();
});

// --- Navigation ---
const currentPath = typeof window !== 'undefined' ? window.location.pathname : '/';

const navItems = computed(() => [
    {
        name: 'Dashboard',
        href: '/',
        icon: markRaw(LayoutDashboard),
        active: currentPath === '/' || currentPath.startsWith('/weather'),
        disabled: false,
    },
    {
        name: 'Saved Locations',
        href: '/saved-locations',
        icon: markRaw(MapPin),
        active: currentPath === '/saved-locations',
        disabled: false,
    },
    {
        name: 'Maps',
        href: '/map',
        icon: markRaw(MapIcon),
        active: currentPath === '/map',
        disabled: false,
    },
    {
        name: 'Settings',
        href: '/settings',
        icon: markRaw(Settings),
        active: currentPath === '/settings',
        disabled: false,
    },
]);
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
