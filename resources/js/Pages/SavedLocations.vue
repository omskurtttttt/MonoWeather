<template>
    <AppLayout>
        <Head title="Saved Locations">
            <meta name="description" content="Manage your favorite cities and bookmarked locations for quick weather monitoring." />
        </Head>

        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Page Header -->
            <div class="border-b border-border pb-4 mb-6">
                <h1 class="text-xl font-semibold tracking-tight">Saved Locations</h1>
                <p class="text-xs text-muted-foreground mt-1">Manage your favorite cities for quick access.</p>
            </div>

            <div v-if="!$page.props.auth?.user" class="border border-border bg-card p-6 text-center">
                <MapPin :size="32" class="mx-auto mb-4 text-muted-foreground" :stroke-width="1" />
                <h2 class="text-lg font-semibold tracking-tight">Sign In Required</h2>
                <p class="text-xs text-muted-foreground mt-2 mb-4 max-w-sm mx-auto">
                    You need to be signed in to save and sync locations across your devices.
                </p>
                <Link 
                    :href="route('login')"
                    class="inline-flex items-center justify-center border border-border bg-foreground text-background px-4 py-2 text-xs font-semibold tracking-widest uppercase transition-colors hover:bg-muted hover:text-foreground"
                >
                    Log in to save locations
                </Link>
            </div>

            <div v-else>
                <div v-if="loading" class="flex items-center justify-center py-12">
                    <div class="w-6 h-6 border-2 border-foreground border-t-transparent rounded-full animate-spin"></div>
                </div>
                
                <div v-else-if="locations.length === 0" class="border border-border bg-card p-12 text-center text-muted-foreground">
                    <p class="text-sm font-mono">No saved locations yet.</p>
                    <p class="text-xs mt-2">Search for a city and click the "Save Location" button.</p>
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div 
                        v-for="location in locations" 
                        :key="location.id"
                        class="border border-border bg-card hover:bg-muted transition-colors group relative flex flex-col"
                    >
                        <Link 
                            :href="`/dashboard?city=${encodeURIComponent(location.city_name)}&country=${encodeURIComponent(location.country)}&lat=${location.latitude}&lon=${location.longitude}`"
                            class="p-4 flex-1"
                        >
                            <h3 class="text-lg font-semibold tracking-tight truncate">{{ location.city_name }}</h3>
                            <p class="text-xs text-muted-foreground truncate">{{ location.country }}</p>
                            
                            <div class="mt-4 pt-4 border-t border-border flex items-center justify-between text-xs font-mono">
                                <span>Lat: {{ Number(location.latitude).toFixed(2) }}</span>
                                <span>Lon: {{ Number(location.longitude).toFixed(2) }}</span>
                            </div>
                        </Link>
                        
                        <button 
                            @click.prevent="removeLocation(location.id)"
                            class="absolute top-3 right-3 p-1.5 border border-transparent hover:border-border hover:bg-background text-muted-foreground hover:text-red-500 transition-colors opacity-0 group-hover:opacity-100"
                            title="Remove Location"
                        >
                            <Trash2 :size="14" :stroke-width="1.5" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { MapPin, Trash2 } from 'lucide-vue-next';
import axios from 'axios';

const locations = ref([]);
const loading = ref(false);
const page = usePage();

const fetchLocations = async () => {
    if (!page.props.auth?.user) return;
    
    loading.value = true;
    try {
        const response = await axios.get('/api/saved-locations');
        locations.value = response.data;
    } catch (error) {
        console.error('Failed to fetch saved locations', error);
    } finally {
        loading.value = false;
    }
};

const removeLocation = async (id) => {
    try {
        await axios.delete(`/api/saved-locations/${id}`);
        locations.value = locations.value.filter(loc => loc.id !== id);
    } catch (error) {
        console.error('Failed to delete location', error);
    }
};

onMounted(() => {
    fetchLocations();
});
</script>
