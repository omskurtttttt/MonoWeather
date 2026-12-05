<template>
    <div class="relative w-full" v-click-outside="closeDropdown">
        <div class="relative">
            <Search :size="16" :stroke-width="1.5" class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground" aria-hidden="true" />
            <input
                ref="searchInput"
                type="text"
                role="combobox"
                aria-autocomplete="list"
                aria-label="Search city"
                aria-controls="city-search-listbox"
                :aria-expanded="(showDropdown && (results.length > 0 || hasSearched)).toString()"
                :aria-activedescendant="selectedIndex >= 0 ? `city-search-option-${selectedIndex}` : undefined"
                v-model="query"
                @input="handleInput"
                @keydown.down.prevent="navigateResults(1)"
                @keydown.up.prevent="navigateResults(-1)"
                @keydown.enter.prevent="selectCurrentResult"
                @keydown.esc.prevent="closeDropdown"
                @focus="showDropdown = true"
                placeholder="Search city..."
                class="w-full bg-background border border-input pl-9 pr-8 py-2 text-xs font-mono placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-ring"
            />
            <div v-if="isLoading" class="absolute right-3 top-1/2 -translate-y-1/2">
                <Loader2 :size="14" :stroke-width="1.5" class="text-muted-foreground animate-spin motion-reduce:animate-none" aria-hidden="true" />
            </div>
            <button 
                v-else-if="query" 
                type="button"
                @click="clearSearch"
                aria-label="Clear search"
                class="absolute right-2 top-1/2 -translate-y-1/2 p-1 text-muted-foreground hover:text-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer"
            >
                <X :size="14" :stroke-width="1.5" aria-hidden="true" />
            </button>
        </div>

        <div 
            v-if="showDropdown && (results.length > 0 || hasSearched)" 
            class="absolute z-50 w-full mt-1 bg-popover border border-border max-h-60 overflow-y-auto custom-scrollbar text-popover-foreground"
        >
            <ul v-if="results.length > 0" id="city-search-listbox" role="listbox" aria-label="City search results" class="py-1">
                <li 
                    v-for="(result, index) in results" 
                    :key="result.id"
                    :id="`city-search-option-${index}`"
                    role="option"
                    :aria-selected="(selectedIndex === index).toString()"
                    @click="selectResult(result)"
                    @mouseover="selectedIndex = index"
                    :class="[
                        'px-4 py-2 text-xs cursor-pointer flex flex-col transition-colors',
                        selectedIndex === index ? 'bg-muted' : ''
                    ]"
                >
                    <span class="font-medium">{{ result.name }}</span>
                    <span class="text-[10px] text-muted-foreground mt-0.5">
                        {{ result.admin1 ? result.admin1 + ', ' : '' }}{{ result.country }}
                    </span>
                </li>
            </ul>
            <div v-else-if="hasSearched && !isLoading" class="px-4 py-3 text-xs text-muted-foreground text-center">
                No cities found.
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onUnmounted } from 'vue';
import { router } from '@inertiajs/vue3';
import { Search, Loader2, X } from 'lucide-vue-next';

const query = ref('');
const results = ref([]);
const isLoading = ref(false);
const showDropdown = ref(false);
const selectedIndex = ref(-1);
const hasSearched = ref(false);
let debounceTimeout = null;
let activeController = null;

const searchInput = ref(null);

const abortPendingSearch = () => {
    if (debounceTimeout) {
        clearTimeout(debounceTimeout);
        debounceTimeout = null;
    }
    if (activeController) {
        activeController.abort();
        activeController = null;
    }
};

const handleInput = () => {
    showDropdown.value = true;
    hasSearched.value = false;
    selectedIndex.value = -1;

    abortPendingSearch();

    if (query.value.trim().length < 2) {
        isLoading.value = false;
        results.value = [];
        return;
    }

    isLoading.value = true;
    
    debounceTimeout = setTimeout(async () => {
        const controller = new AbortController();
        activeController = controller;

        try {
            const response = await fetch(`/api/search?q=${encodeURIComponent(query.value)}`, {
                signal: controller.signal,
            });
            if (response.ok) {
                const data = await response.json();
                results.value = data.results || [];
                hasSearched.value = true;
            } else {
                results.value = [];
            }
        } catch (error) {
            if (error.name === 'AbortError') return;
            console.error('Search failed:', error);
            results.value = [];
        } finally {
            if (activeController === controller) {
                activeController = null;
                isLoading.value = false;
            }
        }
    }, 300);
};

const navigateResults = (direction) => {
    if (!showDropdown.value || results.value.length === 0) return;
    
    selectedIndex.value += direction;
    
    if (selectedIndex.value < 0) {
        selectedIndex.value = results.value.length - 1;
    } else if (selectedIndex.value >= results.value.length) {
        selectedIndex.value = 0;
    }
};

const selectResult = (result) => {
    query.value = result.name;
    closeDropdown();
    
    // Format city label for the Dashboard
    const cityLabel = result.admin1 
        ? `${result.name}, ${result.admin1}` 
        : result.name;

    router.get('/dashboard', {
        city: cityLabel,
        country: result.country,
        lat: result.latitude,
        lon: result.longitude,
        timezone: result.timezone
    }, {
        preserveState: false,
        preserveScroll: true
    });
};

const selectCurrentResult = () => {
    if (showDropdown.value && results.value.length > 0 && selectedIndex.value >= 0) {
        selectResult(results.value[selectedIndex.value]);
    } else if (query.value.trim().length > 0 && results.value.length > 0) {
        // If they just hit enter without navigating, pick the first result
        selectResult(results.value[0]);
    }
};

const closeDropdown = () => {
    showDropdown.value = false;
    selectedIndex.value = -1;
};

const clearSearch = () => {
    abortPendingSearch();
    isLoading.value = false;
    query.value = '';
    results.value = [];
    hasSearched.value = false;
    closeDropdown();
    searchInput.value?.focus();
};

onUnmounted(() => {
    abortPendingSearch();
});

// Simple click-outside directive implementation
const vClickOutside = {
    mounted(el, binding) {
        el.clickOutsideEvent = function(event) {
            if (!(el === event.target || el.contains(event.target))) {
                binding.value(event, el);
            }
        };
        document.body.addEventListener('click', el.clickOutsideEvent);
    },
    unmounted(el) {
        document.body.removeEventListener('click', el.clickOutsideEvent);
    }
};
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: var(--color-background);
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: var(--color-border);
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: var(--color-ring);
}
</style>
