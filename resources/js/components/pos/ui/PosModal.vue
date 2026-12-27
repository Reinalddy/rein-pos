<script setup lang="ts">
import { X } from '@lucide/vue';

withDefaults(
    defineProps<{
        open: boolean;
        title: string;
        maxWidthClass?: string;
    }>(),
    {
        maxWidthClass: 'max-w-md',
    },
);

const emit = defineEmits<{
    (e: 'close'): void;
}>();
</script>

<template>
    <Transition
        enter-active-class="transition-opacity duration-150"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-150"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="open"
            class="fixed inset-0 z-50 flex items-center justify-center bg-neutral-100/50 p-4 backdrop-blur-[1px]"
            @click.self="emit('close')"
        >
            <div
                :class="[
                    'flex max-h-[90dvh] w-full flex-col rounded-2xl border border-neutral-30 bg-neutral-10 shadow-pos-lg dark:border-neutral-80 dark:bg-neutral-100',
                    maxWidthClass,
                ]"
            >
                <!-- Header -->
                <div
                    class="flex shrink-0 items-center justify-between border-b border-neutral-30 px-5 py-4 dark:border-neutral-80"
                >
                    <h2
                        class="text-base font-bold text-neutral-100 dark:text-neutral-10"
                    >
                        {{ title }}
                    </h2>
                    <button
                        type="button"
                        class="flex size-8 items-center justify-center rounded-lg text-neutral-70 transition-colors hover:bg-neutral-20 dark:text-neutral-40 dark:hover:bg-neutral-90"
                        aria-label="Tutup modal"
                        @click="emit('close')"
                    >
                        <X class="size-4" />
                    </button>
                </div>

                <!-- Scrollable Body -->
                <div class="flex-1 overflow-y-auto px-5 py-4">
                    <slot />
                </div>

                <!-- Optional Footer -->
                <div
                    v-if="$slots.footer"
                    class="shrink-0 border-t border-neutral-30 px-5 py-4 dark:border-neutral-80"
                >
                    <slot name="footer" />
                </div>
            </div>
        </div>
    </Transition>
</template>
