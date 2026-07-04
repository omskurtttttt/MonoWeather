<template>
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Header -->
        <header class="lg:hidden flex flex-col border-b border-border bg-background">
            <div class="flex items-center justify-between px-4 py-3">
                <button
                    id="mobile-menu-toggle"
                    @click="sidebarOpen = !sidebarOpen"
                    class="p-2 hover:bg-muted transition-colors cursor-pointer"
                    aria-label="Toggle navigation menu"
                    :aria-expanded="sidebarOpen.toString()"
                    aria-controls="mobile-sidebar"
                >
                    <Menu :size="20" :stroke-width="1.5" />
                </button>
                <span class="text-sm font-semibold tracking-tight uppercase">MonoWeather</span>
                <div class="flex items-center gap-2">
                    <button
                        id="mobile-unit-toggle"
                        @click="toggleTempUnit"
                        class="px-2 py-1 text-xs border border-border hover:bg-muted transition-colors font-mono cursor-pointer"
                        :aria-label="tempUnit === 'celsius' ? 'Switch to Fahrenheit' : 'Switch to Celsius'"
                    >
                        {{ tempUnit === 'celsius' ? '°C' : '°F' }}
                    </button>
                    <button
                        id="mobile-theme-toggle"
                        @click="toggleTheme"
                        class="p-2 border border-border hover:bg-muted transition-colors cursor-pointer"
                        :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
                    >
                        <Sun v-if="theme === 'dark'" :size="16" :stroke-width="1.5" />
                        <Moon v-else :size="16" :stroke-width="1.5" />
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
                class="fixed inset-0 bg-black/40 z-40 lg:hidden"
                @click="sidebarOpen = false"
            />
        </Transition>

        <!-- Sidebar -->
        <aside
            id="mobile-sidebar"
            aria-label="Sidebar Navigation"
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
                    <slot name="search"></slot>
                </div>

                <!-- Controls -->
                <div class="flex items-center gap-3">
                    <button
                        id="unit-toggle"
                        @click="toggleTempUnit"
                        class="px-3 py-1.5 text-xs border border-border hover:bg-muted transition-colors font-mono cursor-pointer"
                        :aria-label="tempUnit === 'celsius' ? 'Switch to Fahrenheit' : 'Switch to Celsius'"
                    >
                        {{ tempUnit === 'celsius' ? '°C' : '°F' }}
                    </button>
                    <button
                        id="theme-toggle"
                        @click="toggleTheme"
                        class="p-2 border border-border hover:bg-muted transition-colors cursor-pointer"
                        :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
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
import { Link, usePage } from '@inertiajs/vue3';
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
const page = usePage();

const navItems = computed(() => {
    const pathname = page.url.split('?')[0];
    
    return [
        {
            name: 'Dashboard',
            href: '/dashboard',
            icon: markRaw(LayoutDashboard),
            active: pathname === '/dashboard' || pathname.startsWith('/weather'),
            disabled: false,
        },
        {
            name: 'Saved Locations',
            href: '/saved-locations',
            icon: markRaw(MapPin),
            active: pathname === '/saved-locations',
            disabled: false,
        },
        {
            name: 'Maps',
            href: '/map',
            icon: markRaw(MapIcon),
            active: pathname === '/map',
            disabled: false,
        },
        {
            name: 'Settings',
            href: '/settings',
            icon: markRaw(Settings),
            active: pathname === '/settings',
            disabled: false,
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
