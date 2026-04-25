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

            <!-- Placeholder Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                <!-- Current Weather Placeholder -->
                <div class="md:col-span-2 xl:col-span-2 border border-border bg-card p-6">
                    <p class="text-xs text-muted-foreground uppercase tracking-widest mb-4">Current Weather</p>
                    <div class="flex items-end gap-4">
                        <span class="text-6xl font-semibold tabular-nums tracking-tighter">--°</span>
                        <div class="pb-2">
                            <p class="text-sm">Loading...</p>
                            <p class="text-xs text-muted-foreground mt-1">H: --° L: --°</p>
                        </div>
                    </div>
                </div>

                <!-- Wind Placeholder -->
                <div class="border border-border bg-card p-6">
                    <p class="text-xs text-muted-foreground uppercase tracking-widest mb-4">Wind</p>
                    <p class="text-2xl font-semibold tabular-nums">-- km/h</p>
                    <p class="text-xs text-muted-foreground mt-1">Gusts: -- km/h</p>
                </div>

                <!-- Hourly Forecast Placeholder -->
                <div class="md:col-span-2 xl:col-span-3 border border-border bg-card p-6">
                    <p class="text-xs text-muted-foreground uppercase tracking-widest mb-4">Hourly Forecast</p>
                    <div class="flex gap-4 overflow-x-auto pb-2">
                        <div
                            v-for="i in 12"
                            :key="i"
                            class="flex-shrink-0 flex flex-col items-center gap-2 px-3 py-2 border border-border min-w-[64px]"
                        >
                            <span class="text-[10px] text-muted-foreground">--:--</span>
                            <span class="text-xs font-semibold tabular-nums">--°</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 7-Day Forecast Placeholder -->
            <div class="border border-border bg-card">
                <div class="px-6 py-4 border-b border-border">
                    <p class="text-xs text-muted-foreground uppercase tracking-widest">7-Day Forecast</p>
                </div>
                <div v-for="i in 7" :key="i" :class="['px-6 py-3 flex items-center justify-between text-xs', i % 2 === 0 ? 'bg-muted' : '']">
                    <span class="w-20">Day {{ i }}</span>
                    <span class="text-muted-foreground tabular-nums">--° / --°</span>
                    <span class="text-muted-foreground tabular-nums">-- %</span>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    city: String,
});
</script>
