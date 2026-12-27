<script setup lang="ts">
import type { StoreUserItem } from '@/pages/Pengaturan.vue';

defineProps<{
    users: StoreUserItem[];
}>();
</script>

<template>
    <div
        class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
    >
        <h2
            class="mb-4 text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10"
        >
            Manajemen Pengguna
        </h2>

        <div
            class="divide-y divide-neutral-30 rounded-xl border border-neutral-30 dark:divide-neutral-80 dark:border-neutral-80"
        >
            <div
                v-for="user in users"
                :key="user.email"
                class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 text-xs"
            >
                <div>
                    <p class="font-semibold text-neutral-100 dark:text-neutral-10">
                        {{ user.name }}
                    </p>
                    <p class="text-neutral-60">
                        {{ user.email }} • {{ user.branch }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span
                        class="rounded-full bg-neutral-20 px-2.5 py-0.5 font-medium text-neutral-80 dark:bg-neutral-80 dark:text-neutral-30"
                    >
                        {{ user.role }}
                    </span>
                    <span
                        class="rounded-full bg-pos-secondary px-2.5 py-0.5 font-semibold text-neutral-10"
                    >
                        {{ user.status }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>
