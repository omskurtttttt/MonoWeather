<template>
    <AppLayout>
        <Head title="Settings">
            <meta name="description" content="Configure your MonoWeather preferences, including themes, temperature scales, wind speed units, and clock formats." />
        </Head>

        <div class="max-w-2xl mx-auto space-y-6">
            <!-- Page Header -->
            <div class="border-b border-border pb-4 mb-6">
                <h1 class="text-xl font-semibold tracking-tight">Settings</h1>
                <p class="text-xs text-muted-foreground mt-1">Manage your application preferences.</p>
            </div>

            <!-- Preferences Form -->
            <div class="border border-border bg-card">
                <div class="px-6 py-4 border-b border-border">
                    <p class="text-xs text-muted-foreground uppercase tracking-widest">Preferences</p>
                </div>
                
                <div class="p-6 space-y-8">
                    <!-- Theme -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Theme</p>
                            <p class="text-xs text-muted-foreground mt-1">Select the appearance of the application.</p>
                        </div>
                        <div class="flex border border-border text-sm">
                            <button 
                                v-for="option in ['light', 'dark', 'system']" 
                                :key="option"
                                @click="theme = option"
                                :class="[
                                    'px-4 py-2 capitalize transition-colors',
                                    theme === option ? 'bg-foreground text-background font-medium' : 'hover:bg-muted text-foreground'
                                ]"
                            >
                                {{ option }}
                            </button>
                        </div>
                    </div>

                    <!-- Temperature Unit -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Temperature Unit</p>
                            <p class="text-xs text-muted-foreground mt-1">Choose between Celsius and Fahrenheit.</p>
                        </div>
                        <div class="flex border border-border text-sm">
                            <button 
                                v-for="option in [{ val: 'celsius', label: 'Celsius (°C)' }, { val: 'fahrenheit', label: 'Fahrenheit (°F)' }]" 
                                :key="option.val"
                                @click="tempUnit = option.val"
                                :class="[
                                    'px-4 py-2 transition-colors',
                                    tempUnit === option.val ? 'bg-foreground text-background font-medium' : 'hover:bg-muted text-foreground'
                                ]"
                            >
                                {{ option.label }}
                            </button>
                        </div>
                    </div>

                    <!-- Wind Unit -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Wind Speed Unit</p>
                            <p class="text-xs text-muted-foreground mt-1">Choose your preferred measurement for wind.</p>
                        </div>
                        <div class="flex border border-border text-sm">
                            <button 
                                v-for="option in [{ val: 'kmh', label: 'km/h' }, { val: 'mph', label: 'mph' }, { val: 'knots', label: 'knots' }]" 
                                :key="option.val"
                                @click="windUnit = option.val"
                                :class="[
                                    'px-4 py-2 transition-colors',
                                    windUnit === option.val ? 'bg-foreground text-background font-medium' : 'hover:bg-muted text-foreground'
                                ]"
                            >
                                {{ option.label }}
                            </button>
                        </div>
                    </div>

                    <!-- Precipitation Unit -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Precipitation Unit</p>
                            <p class="text-xs text-muted-foreground mt-1">Millimeters or Inches.</p>
                        </div>
                        <div class="flex border border-border text-sm">
                            <button 
                                v-for="option in [{ val: 'mm', label: 'mm' }, { val: 'inch', label: 'inch' }]" 
                                :key="option.val"
                                @click="precipUnit = option.val"
                                :class="[
                                    'px-4 py-2 transition-colors',
                                    precipUnit === option.val ? 'bg-foreground text-background font-medium' : 'hover:bg-muted text-foreground'
                                ]"
                            >
                                {{ option.label }}
                            </button>
                        </div>
                    </div>

                    <!-- Time Format -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Time Format</p>
                            <p class="text-xs text-muted-foreground mt-1">24-hour clock or 12-hour clock.</p>
                        </div>
                        <div class="flex border border-border text-sm">
                            <button 
                                v-for="option in [{ val: '24h', label: '24-hour' }, { val: '12h', label: '12-hour' }]" 
                                :key="option.val"
                                @click="timeFormat = option.val"
                                :class="[
                                    'px-4 py-2 transition-colors',
                                    timeFormat === option.val ? 'bg-foreground text-background font-medium' : 'hover:bg-muted text-foreground'
                                ]"
                            >
                                {{ option.label }}
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Account Settings -->
            <div class="border border-border bg-card">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <p class="text-xs text-muted-foreground uppercase tracking-widest">Account</p>
                </div>
                <div class="p-6">
                    <div v-if="$page.props.auth?.user" class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Profile & Security</p>
                            <p class="text-xs text-muted-foreground mt-1">Update your name, email, or password.</p>
                        </div>
                        <Link 
                            :href="route('profile.edit')"
                            class="inline-flex items-center justify-center border border-border bg-foreground text-background px-4 py-2 text-xs font-semibold tracking-widest uppercase transition-colors hover:bg-muted hover:text-foreground focus:outline-none focus:ring-1 focus:ring-ring"
                        >
                            Manage Account
                        </Link>
                    </div>
                    <div v-else class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Sign In Required</p>
                            <p class="text-xs text-muted-foreground mt-1">Sign in to sync your saved locations and preferences across devices.</p>
                        </div>
                        <Link 
                            :href="route('login')"
                            class="inline-flex items-center justify-center border border-border bg-foreground text-background px-4 py-2 text-xs font-semibold tracking-widest uppercase transition-colors hover:bg-muted hover:text-foreground focus:outline-none focus:ring-1 focus:ring-ring"
                        >
                            Log in
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { usePreferences } from '@/Composables/usePreferences';

const { theme, tempUnit, windUnit, precipUnit, timeFormat } = usePreferences();
</script>
