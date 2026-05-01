<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div class="mb-6">
            <h2 class="text-2xl font-bold tracking-tight uppercase">Log in</h2>
            <p class="text-xs text-muted-foreground mt-1">Enter your credentials to access your account.</p>
        </div>

        <div v-if="status" class="mb-4 text-xs font-mono font-medium text-green-600">
            {{ status }}
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Password" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4 block">
                <label class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span class="ms-2 text-xs font-mono text-muted-foreground"
                        >Remember me</span
                    >
                </label>
            </div>

            <div class="mt-6 flex flex-col gap-4">
                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Log in
                </PrimaryButton>

                <div class="flex items-center justify-between text-xs font-mono">
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-muted-foreground underline hover:text-foreground transition-colors"
                    >
                        Forgot password?
                    </Link>
                    <Link
                        :href="route('register')"
                        class="text-muted-foreground underline hover:text-foreground transition-colors"
                    >
                        Don't have an account?
                    </Link>
                </div>
            </div>
        </form>
    </GuestLayout>
</template>
