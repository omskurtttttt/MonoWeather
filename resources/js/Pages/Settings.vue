<template>
    <AppLayout>
        <Head title="Settings">
            <meta name="description" content="Configure your MonoWeather preferences, including themes, temperature scales, wind speed units, and clock formats." />
        </Head>

        <div class="max-w-3xl mx-auto space-y-6">
            <!-- Page Header -->
            <div class="border-b border-border pb-4 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Configuration</p>
                    <h1 class="text-xl font-semibold tracking-tight mt-0.5">Settings</h1>
                    <p class="text-xs text-muted-foreground mt-1">Manage theme, measurement scales, and account synchronization.</p>
                </div>

                <!-- Live Unit Preview Badge -->
                <div class="border border-border bg-card px-3 py-2 text-[11px] font-mono tabular-nums">
                    <span class="text-muted-foreground uppercase text-[9px] tracking-widest block">Live Format</span>
                    <span>{{ previewFormat }}</span>
                </div>
            </div>

            <!-- Preferences Matrix -->
            <div class="border border-border bg-card">
                <div class="px-6 py-3.5 border-b border-border flex items-center justify-between bg-background">
                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Display &amp; Units</p>
                    <span class="text-[10px] text-muted-foreground uppercase tracking-widest">
                        {{ $page.props.auth?.user ? 'Synced to Account' : 'Saved Locally' }}
                    </span>
                </div>

                <div class="divide-y divide-border">
                    <!-- Theme -->
                    <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Theme</p>
                            <p class="text-xs text-muted-foreground mt-1">Select light, dark, or match your OS appearance.</p>
                        </div>
                        <div class="flex border border-border text-xs bg-background" role="group" aria-label="Theme">
                            <button
                                v-for="option in ['light', 'dark', 'system']"
                                :key="option"
                                type="button"
                                :aria-pressed="(theme === option).toString()"
                                @click="theme = option"
                                :class="[
                                    'px-4 py-2 capitalize transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer',
                                    theme === option ? 'bg-foreground text-background font-semibold' : 'hover:bg-muted text-foreground'
                                ]"
                            >
                                {{ option }}
                            </button>
                        </div>
                    </div>

                    <!-- Temperature Unit -->
                    <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Temperature Scale</p>
                            <p class="text-xs text-muted-foreground mt-1">Choose between Celsius and Fahrenheit.</p>
                        </div>
                        <div class="flex border border-border text-xs bg-background" role="group" aria-label="Temperature Scale">
                            <button
                                v-for="option in [{ val: 'celsius', label: 'Celsius (°C)' }, { val: 'fahrenheit', label: 'Fahrenheit (°F)' }]"
                                :key="option.val"
                                type="button"
                                :aria-pressed="(tempUnit === option.val).toString()"
                                @click="tempUnit = option.val"
                                :class="[
                                    'px-4 py-2 transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer',
                                    tempUnit === option.val ? 'bg-foreground text-background font-semibold' : 'hover:bg-muted text-foreground'
                                ]"
                            >
                                {{ option.label }}
                            </button>
                        </div>
                    </div>

                    <!-- Wind Unit -->
                    <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Wind Speed Unit</p>
                            <p class="text-xs text-muted-foreground mt-1">Choose your preferred measurement for wind speed and gusts.</p>
                        </div>
                        <div class="flex border border-border text-xs bg-background" role="group" aria-label="Wind Speed Unit">
                            <button
                                v-for="option in [{ val: 'kmh', label: 'km/h' }, { val: 'mph', label: 'mph' }, { val: 'knots', label: 'knots' }]"
                                :key="option.val"
                                type="button"
                                :aria-pressed="(windUnit === option.val).toString()"
                                @click="windUnit = option.val"
                                :class="[
                                    'px-4 py-2 transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer',
                                    windUnit === option.val ? 'bg-foreground text-background font-semibold' : 'hover:bg-muted text-foreground'
                                ]"
                            >
                                {{ option.label }}
                            </button>
                        </div>
                    </div>

                    <!-- Precipitation Unit -->
                    <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Precipitation Unit</p>
                            <p class="text-xs text-muted-foreground mt-1">Millimeters or inches.</p>
                        </div>
                        <div class="flex border border-border text-xs bg-background" role="group" aria-label="Precipitation Unit">
                            <button
                                v-for="option in [{ val: 'mm', label: 'mm' }, { val: 'inch', label: 'inch' }]"
                                :key="option.val"
                                type="button"
                                :aria-pressed="(precipUnit === option.val).toString()"
                                @click="precipUnit = option.val"
                                :class="[
                                    'px-4 py-2 transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer',
                                    precipUnit === option.val ? 'bg-foreground text-background font-semibold' : 'hover:bg-muted text-foreground'
                                ]"
                            >
                                {{ option.label }}
                            </button>
                        </div>
                    </div>

                    <!-- Time Format -->
                    <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Time Format</p>
                            <p class="text-xs text-muted-foreground mt-1">24-hour clock or 12-hour clock.</p>
                        </div>
                        <div class="flex border border-border text-xs bg-background" role="group" aria-label="Time Format">
                            <button
                                v-for="option in [{ val: '24h', label: '24-hour' }, { val: '12h', label: '12-hour' }]"
                                :key="option.val"
                                type="button"
                                :aria-pressed="(timeFormat === option.val).toString()"
                                @click="timeFormat = option.val"
                                :class="[
                                    'px-4 py-2 transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer',
                                    timeFormat === option.val ? 'bg-foreground text-background font-semibold' : 'hover:bg-muted text-foreground'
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
                <div class="px-6 py-3.5 border-b border-border bg-background flex items-center justify-between">
                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Account</p>
                </div>
                <div class="p-6">
                    <div v-if="$page.props.auth?.user" class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">{{ $page.props.auth.user.name }}</p>
                            <p class="text-xs text-muted-foreground mt-1">{{ $page.props.auth.user.email }} · Profile &amp; security settings</p>
                        </div>
                        <Link
                            :href="route('profile.edit')"
                            class="inline-flex items-center justify-center border border-foreground bg-foreground text-background px-4 py-2 text-xs font-semibold tracking-widest uppercase transition-colors hover:bg-muted hover:text-foreground hover:border-border focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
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
                            class="inline-flex items-center justify-center border border-foreground bg-foreground text-background px-4 py-2 text-xs font-semibold tracking-widest uppercase transition-colors hover:bg-muted hover:text-foreground hover:border-border focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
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
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { usePreferences } from '@/Composables/usePreferences';
import { formatTemperature, formatWindSpeed, formatPrecipitation } from '@/Utils/units';
import { formatTime } from '@/Utils/dateHelpers';

const { theme, tempUnit, windUnit, precipUnit, timeFormat } = usePreferences();

const previewFormat = computed(() => {
    const temp = formatTemperature(24, tempUnit.value, true);
    const wind = formatWindSpeed(12, windUnit.value);
    const precip = formatPrecipitation(1.5, precipUnit.value);
    const clock = formatTime('2026-12-06T14:30', timeFormat.value);
    return `${temp} · ${wind} · ${precip} · ${clock}`;
});
</script>
