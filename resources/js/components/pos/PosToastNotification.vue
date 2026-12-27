<script setup lang="ts">
import { CheckCircle2 } from '@lucide/vue';

defineProps<{
    visible: boolean;
    message: string;
}>();
</script>

<template>
    <Transition
        enter-active-class="transition-all duration-200 ease-out"
        enter-from-class="translate-y-[-8px] opacity-0"
        enter-to-class="translate-y-0 opacity-100"
        leave-active-class="transition-all duration-150 ease-in"
        leave-from-class="translate-y-0 opacity-100"
        leave-to-class="translate-y-[-8px] opacity-0"
    >
        <div
            v-if="visible"
            role="status"
            aria-live="polite"
            class="fixed top-[84px] right-4 z-50 flex items-center gap-2.5 rounded-xl border border-pos-primary-border/70 bg-blue-50/95 px-4 py-3 text-xs font-semibold text-pos-primary shadow-pos-lg backdrop-blur-xs sm:right-6 sm:text-sm dark:border-pos-primary dark:bg-neutral-90/95 dark:text-pos-secondary"
        >
            <CheckCircle2 class="size-4 shrink-0 fill-pos-primary text-white dark:fill-pos-secondary dark:text-neutral-100" />
            <span>{{ message }}</span>
        </div>
    </Transition>
</template>
