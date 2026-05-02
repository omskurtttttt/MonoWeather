import { ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

const theme = ref('system');
const tempUnit = ref('celsius');
const windUnit = ref('kmh');
const precipUnit = ref('mm');
const timeFormat = ref('24h');
const isInitialized = ref(false);

export function usePreferences() {
    const syncToDatabase = () => {
        const page = usePage();
        if (page.props.auth?.user) {
            router.patch(route('profile.preferences'), {
                theme: theme.value,
                tempUnit: tempUnit.value,
                windUnit: windUnit.value,
                precipUnit: precipUnit.value,
                timeFormat: timeFormat.value,
            }, {
                preserveScroll: true,
                preserveState: true,
            });
        }
    };

    const initialize = () => {
        if (isInitialized.value || typeof window === 'undefined') return;

        const page = usePage();
        const userPrefs = page.props.auth?.user?.preferences;

        if (userPrefs) {
            // Load from database if user is logged in
            theme.value = userPrefs.theme || 'system';
            tempUnit.value = userPrefs.tempUnit || 'celsius';
            windUnit.value = userPrefs.windUnit || 'kmh';
            precipUnit.value = userPrefs.precipUnit || 'mm';
            timeFormat.value = userPrefs.timeFormat || '24h';
        } else {
            // Load from localStorage for guests
            const savedTheme = localStorage.getItem('monoweather-theme');
            const savedTemp = localStorage.getItem('monoweather-unit');
            const savedWind = localStorage.getItem('monoweather-wind');
            const savedPrecip = localStorage.getItem('monoweather-precip');
            const savedTime = localStorage.getItem('monoweather-time');

            if (savedTheme) theme.value = savedTheme;
            if (savedTemp) tempUnit.value = savedTemp;
            if (savedWind) windUnit.value = savedWind;
            if (savedPrecip) precipUnit.value = savedPrecip;
            if (savedTime) timeFormat.value = savedTime;
        }

        applyTheme(theme.value);
        isInitialized.value = true;
    };

    const applyTheme = (newTheme) => {
        if (typeof window === 'undefined') return;
        
        let isDark = false;
        if (newTheme === 'system') {
            isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        } else {
            isDark = newTheme === 'dark';
        }

        document.documentElement.classList.toggle('dark', isDark);
    };

    // Watchers to update localStorage and apply changes
    watch(theme, (newVal) => {
        localStorage.setItem('monoweather-theme', newVal);
        applyTheme(newVal);
        if (isInitialized.value) syncToDatabase();
    });

    watch(tempUnit, (newVal) => {
        localStorage.setItem('monoweather-unit', newVal);
        if (isInitialized.value) syncToDatabase();
    });

    watch(windUnit, (newVal) => {
        localStorage.setItem('monoweather-wind', newVal);
        if (isInitialized.value) syncToDatabase();
    });

    watch(precipUnit, (newVal) => {
        localStorage.setItem('monoweather-precip', newVal);
        if (isInitialized.value) syncToDatabase();
    });

    watch(timeFormat, (newVal) => {
        localStorage.setItem('monoweather-time', newVal);
        if (isInitialized.value) syncToDatabase();
    });

    // Helper to toggle theme cyclically or specific to light/dark if needed by AppLayout
    const cycleTheme = () => {
        if (theme.value === 'light') theme.value = 'dark';
        else if (theme.value === 'dark') theme.value = 'system';
        else theme.value = 'light';
    };
    
    // Quick toggle just between light/dark for AppLayout header button
    const toggleTheme = () => {
        theme.value = theme.value === 'dark' ? 'light' : 'dark';
    };

    const toggleTempUnit = () => {
        tempUnit.value = tempUnit.value === 'celsius' ? 'fahrenheit' : 'celsius';
    };

    return {
        theme,
        tempUnit,
        windUnit,
        precipUnit,
        timeFormat,
        initialize,
        cycleTheme,
        toggleTheme,
        toggleTempUnit
    };
}
