<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import LoginFormCard from '@/components/auth/LoginFormCard.vue';
import LoginVisualPanel from '@/components/auth/LoginVisualPanel.vue';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Login" />

    <div
        class="flex min-h-dvh items-center justify-center bg-neutral-20 p-4 sm:p-6 dark:bg-neutral-100"
    >
        <div
            class="grid w-full max-w-4xl grid-cols-1 overflow-hidden rounded-3xl border border-neutral-30 bg-neutral-10 p-3 shadow-pos-lg lg:grid-cols-2 lg:gap-4 dark:border-neutral-80 dark:bg-neutral-100"
        >
            <LoginFormCard
                :status="status"
                :can-reset-password="canResetPassword"
            />
            <LoginVisualPanel />
        </div>
    </div>
</template>
