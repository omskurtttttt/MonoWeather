<template>
    <Transition name="toast">
        <div
            v-if="message"
            role="status"
            aria-live="polite"
            class="fixed bottom-6 right-6 z-50 px-4 py-3 border bg-card flex items-center justify-between gap-4 max-w-sm"
            :class="type === 'error' ? 'border-destructive text-destructive' : 'border-foreground text-foreground'"
        >
            <span class="text-xs font-mono">{{ message }}</span>
            <button
                type="button"
                @click="$emit('dismiss')"
                aria-label="Dismiss notification"
                class="p-1 border border-transparent hover:border-border hover:bg-muted transition-colors text-muted-foreground hover:text-foreground cursor-pointer"
            >
                <X :size="12" :stroke-width="1.5" />
            </button>
        </div>
    </Transition>
</template>

<script setup>
import { watch, onUnmounted } from 'vue';
import { X } from 'lucide-vue-next';

const props = defineProps({
    message: {
        type: String,
        default: null,
    },
    type: {
        type: String,
        default: 'error',
    },
    duration: {
        type: Number,
        default: 4000,
    },
});

const emit = defineEmits(['dismiss']);

let dismissTimer = null;

const clearTimer = () => {
    if (dismissTimer) {
        clearTimeout(dismissTimer);
        dismissTimer = null;
    }
};

watch(
    () => props.message,
    (newMessage) => {
        clearTimer();
        if (newMessage && props.duration > 0) {
            dismissTimer = setTimeout(() => {
                emit('dismiss');
            }, props.duration);
        }
    },
    { immediate: true }
);

onUnmounted(clearTimer);
</script>

<style scoped>
.toast-enter-active,
.toast-leave-active {
    transition: transform 0.2s ease, opacity 0.2s ease;
}
.toast-enter-from,
.toast-leave-to {
    transform: translateY(10px);
    opacity: 0;
}
</style>
