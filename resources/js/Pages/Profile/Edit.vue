<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Profile" />

    <AppLayout>
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="border-b border-border pb-4 mb-6">
                <h1 class="text-xl font-semibold tracking-tight">Profile</h1>
                <p class="text-xs text-muted-foreground mt-1">Manage your account information and security.</p>
            </div>

            <div class="space-y-6">
                <div class="border border-border bg-card p-6">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div class="border border-border bg-card p-6">
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <div class="border border-border bg-card p-6 border-red-900/30">
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
