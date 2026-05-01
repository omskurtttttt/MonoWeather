<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-background text-foreground p-4"
    >
        <div class="mb-8">
            <Link href="/" class="text-xl font-semibold tracking-tight uppercase border border-border px-4 py-2 hover:bg-muted transition-colors">
                MonoWeather
            </Link>
        </div>

        <div
            class="w-full bg-card px-6 py-8 border border-border sm:max-w-md"
        >
            <slot />
        </div>
    </div>
</template>
