<template>
    <AppLayout>
        <Head title="Saved Locations">
            <meta name="description" content="Manage your favorite cities and bookmarked locations for quick weather monitoring." />
        </Head>

        <div class="max-w-5xl mx-auto space-y-6">
            <!-- Page Header + Slot Capacity Meter -->
            <div class="border-b border-border pb-4 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Bookmarks</p>
                    <h1 class="text-xl font-semibold tracking-tight mt-0.5">Saved Locations</h1>
                    <p class="text-xs text-muted-foreground mt-1">Manage your favorite cities for quick forecast access.</p>
                </div>

                <div v-if="$page.props.auth?.user" class="w-full sm:w-48 space-y-1.5">
                    <div class="flex justify-between text-[10px] uppercase tracking-widest tabular-nums">
                        <span class="text-muted-foreground">Capacity</span>
                        <span class="font-semibold">{{ locations.length }} / 10</span>
                    </div>
                    <div class="h-1.5 bg-muted border border-border relative overflow-hidden">
                        <div
                            class="absolute left-0 top-0 h-full bg-foreground transition-all"
                            :style="{ width: `${Math.min(100, locations.length * 10)}%` }"
                        ></div>
                    </div>
                </div>
            </div>

            <div v-if="!$page.props.auth?.user" class="border border-border bg-card p-8 text-center">
                <MapPin :size="28" class="mx-auto mb-4 text-muted-foreground" :stroke-width="1.5" aria-hidden="true" />
                <h2 class="text-base font-semibold tracking-tight uppercase">Sign In Required</h2>
                <p class="text-xs text-muted-foreground mt-2 mb-5 max-w-sm mx-auto">
                    Sign in to save up to 10 locations and synchronize them across your devices.
                </p>
                <Link
                    :href="route('login')"
                    class="inline-flex items-center justify-center border border-foreground bg-foreground text-background px-5 py-2.5 text-xs font-semibold tracking-widest uppercase transition-colors hover:bg-muted hover:text-foreground hover:border-border focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                >
                    Log in to save locations
                </Link>
            </div>

            <div v-else>
                <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div v-for="i in 3" :key="i" class="border border-border bg-card p-5 h-36 animate-pulse motion-reduce:animate-none flex flex-col justify-between">
                        <div class="h-4 bg-muted w-1/2"></div>
                        <div class="h-3 bg-muted w-full"></div>
                    </div>
                </div>

                <div v-else-if="error" class="border border-destructive bg-card p-10 text-center text-destructive">
                    <p class="text-sm font-mono font-semibold">{{ error }}</p>
                    <button
                        type="button"
                        @click="fetchLocations"
                        class="mt-4 inline-flex items-center justify-center border border-destructive bg-transparent hover:bg-destructive hover:text-destructive-foreground px-4 py-2 text-xs font-mono font-semibold uppercase transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer"
                    >
                        Retry
                    </button>
                </div>

                <div v-else-if="locations.length === 0" class="border border-border bg-card p-10 text-center space-y-3">
                    <p class="text-sm font-mono">No saved locations yet.</p>
                    <p class="text-xs text-muted-foreground">Search for a city on the dashboard and select Save to bookmark it here.</p>
                    <Link
                        :href="route('dashboard')"
                        class="inline-flex items-center justify-center border border-border bg-background hover:bg-muted px-4 py-2 text-xs font-semibold uppercase tracking-widest transition-colors"
                    >
                        Go to Dashboard
                    </Link>
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div
                        v-for="(location, idx) in locations"
                        :key="location.id"
                        class="border border-border bg-card hover:bg-muted/50 transition-colors group relative flex flex-col"
                    >
                        <Link
                            :href="dashboardUrl(location)"
                            class="p-5 flex-1 flex flex-col justify-between focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                        >
                            <div>
                                <div class="flex items-center justify-between pr-8">
                                    <span class="text-[10px] text-muted-foreground tabular-nums uppercase tracking-widest">
                                        {{ String(idx + 1).padStart(2, '0') }}
                                    </span>
                                    <span v-if="location.timezone" class="text-[10px] text-muted-foreground border border-border px-1.5 py-0.5 bg-background">
                                        {{ location.timezone }}
                                    </span>
                                </div>

                                <h3 class="text-base font-semibold tracking-tight truncate mt-3">{{ location.city_name }}</h3>
                                <p class="text-xs text-muted-foreground truncate mt-0.5">{{ location.country || 'Custom Coordinates' }}</p>
                            </div>

                            <div class="mt-5 pt-3 border-t border-border flex items-center justify-between text-[11px] font-mono tabular-nums text-muted-foreground">
                                <span>{{ Number(location.latitude).toFixed(2) }}°, {{ Number(location.longitude).toFixed(2) }}°</span>
                                <span class="text-foreground font-semibold uppercase text-[10px] tracking-widest inline-flex items-center gap-1">
                                    Open <ArrowRight :size="11" aria-hidden="true" />
                                </span>
                            </div>
                        </Link>

                        <button
                            type="button"
                            @click.prevent="removeLocation(location.id)"
                            class="absolute top-3 right-3 p-2 border border-transparent hover:border-border hover:bg-background text-muted-foreground hover:text-destructive transition-colors focus-visible:opacity-100 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none cursor-pointer"
                            :class="deletingId === location.id ? 'opacity-100 text-destructive' : 'opacity-100 md:opacity-0 md:group-hover:opacity-100'"
                            :disabled="deletingId !== null"
                            :aria-label="`Remove ${location.city_name}`"
                            title="Remove Location"
                        >
                            <div v-if="deletingId === location.id" class="w-3.5 h-3.5 border-2 border-current border-t-transparent rounded-full animate-spin motion-reduce:animate-none" aria-hidden="true"></div>
                            <Trash2 v-else :size="14" :stroke-width="1.5" aria-hidden="true" />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <ToastNotification
            :message="toastMessage"
            :type="toastType"
            @dismiss="toastMessage = null"
        />
    </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ToastNotification from '@/Components/ToastNotification.vue';
import { MapPin, Trash2, ArrowRight } from 'lucide-vue-next';
import axios from 'axios';

const locations = ref([]);
const loading = ref(false);
const error = ref(null);
const deletingId = ref(null);
const toastMessage = ref(null);
const toastType = ref('error');
const page = usePage();

const dashboardUrl = (location) => {
    const params = new URLSearchParams({
        city: location.city_name,
        country: location.country || '',
        lat: location.latitude,
        lon: location.longitude,
    });
    if (location.timezone) {
        params.set('timezone', location.timezone);
    }
    return `/dashboard?${params.toString()}`;
};

const showToast = (message, type = 'error') => {
    toastMessage.value = message;
    toastType.value = type;
};

const fetchLocations = async () => {
    if (!page.props.auth?.user) return;

    loading.value = true;
    error.value = null;
    try {
        const response = await axios.get('/api/saved-locations');
        locations.value = response.data;
    } catch (err) {
        console.error('Failed to fetch saved locations', err);
        error.value = 'Failed to load saved locations. Please try again.';
    } finally {
        loading.value = false;
    }
};

const removeLocation = async (id) => {
    if (deletingId.value !== null) return;
    deletingId.value = id;
    try {
        await axios.delete(`/api/saved-locations/${id}`);
        locations.value = locations.value.filter((loc) => loc.id !== id);
        showToast('Location removed successfully.', 'success');
    } catch (err) {
        console.error('Failed to delete location', err);
        const message = err.response?.data?.message || 'Failed to remove location. Please try again.';
        showToast(message, 'error');
    } finally {
        deletingId.value = null;
    }
};

onMounted(() => {
    fetchLocations();
});
</script>
