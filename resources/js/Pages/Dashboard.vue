<template>
    <div class="min-h-screen flex items-center justify-center">
        <div class="border border-border p-8">
            <h1 class="text-2xl font-semibold tracking-tight">MonoWeather</h1>
            <p class="text-muted-foreground mt-2">Dashboard loading...</p>
        </div>
    </div>
</template>

<script setup>
defineProps({
    city: String,
});
</script>
