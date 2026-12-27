<script setup lang="ts">
const checked = defineModel<boolean>({ default: false });

withDefaults(
    defineProps<{
        label?: string;
    }>(),
    {
        label: 'Toggle',
    },
);
</script>

<template>
    <button
        type="button"
        role="switch"
        :aria-checked="checked"
        :aria-label="label"
        :class="[
            'relative inline-flex h-5 w-9 shrink-0 cursor-pointer items-center rounded-full transition-colors duration-200 focus:ring-2 focus:ring-pos-primary-focus focus:outline-none',
            checked ? 'bg-pos-primary' : 'bg-neutral-40 dark:bg-neutral-70',
        ]"
        @click="checked = !checked"
    >
        <span
            :class="[
                'pointer-events-none inline-block size-3.5 rounded-full bg-neutral-10 shadow-pos-xs transition-transform duration-200',
                checked ? 'translate-x-[18px]' : 'translate-x-1',
            ]"
        />
    </button>
</template>
