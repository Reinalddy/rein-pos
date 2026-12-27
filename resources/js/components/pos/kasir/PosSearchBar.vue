<script setup lang="ts">
import { Search, X } from '@lucide/vue';
import { ref } from 'vue';

const modelValue = defineModel<string>({ default: '' });

const inputRef = ref<HTMLInputElement | null>(null);

function focus() {
    inputRef.value?.focus();
    inputRef.value?.select();
}

defineExpose({ focus });
</script>

<template>
    <div class="relative w-full">
        <Search
            class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-neutral-60"
        />
        <input
            ref="inputRef"
            v-model="modelValue"
            type="text"
            placeholder="Cari produk (F2)"
            class="h-11 w-full rounded-xl border border-neutral-30 bg-neutral-10 pr-10 pl-10 text-sm text-neutral-100 shadow-pos-xs transition-all placeholder:text-neutral-60 focus:border-pos-primary focus:ring-3 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-10 dark:placeholder:text-neutral-60"
        />
        <button
            v-if="modelValue"
            type="button"
            class="absolute top-1/2 right-3 -translate-y-1/2 rounded-md p-1 text-neutral-60 transition-colors hover:bg-neutral-20 hover:text-neutral-90 dark:hover:bg-neutral-80 dark:hover:text-neutral-20"
            aria-label="Hapus pencarian"
            @click="modelValue = ''"
        >
            <X class="size-4" />
        </button>
    </div>
</template>
