import { ref, watch, onMounted } from 'vue';

const theme = ref('system');
const tempUnit = ref('celsius');
const windUnit = ref('kmh');
const precipUnit = ref('mm');
const timeFormat = ref('24h');
const isInitialized = ref(false);

export function usePreferences() {
    const initialize = () => {
        if (isInitialized.value || typeof window === 'undefined') return;

        // Load from localStorage
        const savedTheme = localStorage.getItem('monoweather-theme');
        const savedTemp = localStorage.getItem('monoweather-unit'); // Kept this key for backward compatibility from Day 1
        const savedWind = localStorage.getItem('monoweather-wind');
        const savedPrecip = localStorage.getItem('monoweather-precip');
        const savedTime = localStorage.getItem('monoweather-time');

        if (savedTheme) theme.value = savedTheme;
        if (savedTemp) tempUnit.value = savedTemp;
        if (savedWind) windUnit.value = savedWind;
        if (savedPrecip) precipUnit.value = savedPrecip;
        if (savedTime) timeFormat.value = savedTime;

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
    });

    watch(tempUnit, (newVal) => {
        localStorage.setItem('monoweather-unit', newVal);
    });

    watch(windUnit, (newVal) => {
        localStorage.setItem('monoweather-wind', newVal);
    });

    watch(precipUnit, (newVal) => {
        localStorage.setItem('monoweather-precip', newVal);
    });

    watch(timeFormat, (newVal) => {
        localStorage.setItem('monoweather-time', newVal);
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
