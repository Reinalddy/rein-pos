<script setup lang="ts">
import { ImagePlus, X } from '@lucide/vue';
import { ref } from 'vue';

const modelValue = defineModel<string | null>({ default: null });

const props = withDefaults(
    defineProps<{
        label: string;
        accept?: string;
        hints?: string[];
        maxSizeMb?: number;
        sizeClass?: string;
    }>(),
    {
        accept: '.jpg,.jpeg,.png,.gif',
        hints: () => ['Format: JPG, PNG, atau GIF', 'Ukuran maksimal: 2MB'],
        maxSizeMb: 2,
        sizeClass: 'size-24',
    },
);

const fileInputRef = ref<HTMLInputElement | null>(null);
const errorText = ref('');

function triggerUpload() {
    fileInputRef.value?.click();
}

function handleFileChange(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    if (!file) return;

    if (file.size > props.maxSizeMb * 1024 * 1024) {
        errorText.value = `Ukuran file maksimal ${props.maxSizeMb}MB.`;
        input.value = '';
        return;
    }

    errorText.value = '';
    const reader = new FileReader();
    reader.onload = () => {
        modelValue.value = String(reader.result);
    };
    reader.readAsDataURL(file);
}

function removeImage() {
    modelValue.value = null;
    errorText.value = '';
    if (fileInputRef.value) {
        fileInputRef.value.value = '';
    }
}
</script>

<template>
    <div>
        <span
            class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
        >
            {{ label }}
        </span>

        <div class="flex flex-wrap items-center gap-3.5">
            <input
                ref="fileInputRef"
                type="file"
                :accept="accept"
                class="hidden"
                @change="handleFileChange"
            />

            <div v-if="modelValue" :class="['relative', sizeClass]">
                <img
                    :src="modelValue"
                    :alt="label"
                    :class="[
                        'rounded-xl border border-neutral-30 object-cover dark:border-neutral-80',
                        sizeClass,
                    ]"
                />
                <button
                    type="button"
                    class="absolute -top-2 -right-2 flex size-5 items-center justify-center rounded-full bg-red-600 text-white shadow-pos-xs hover:bg-red-700"
                    aria-label="Hapus gambar"
                    @click="removeImage"
                >
                    <X class="size-3" />
                </button>
            </div>

            <button
                v-else
                type="button"
                :class="[
                    'flex flex-col items-center justify-center gap-1 rounded-xl border border-dashed border-neutral-40 bg-neutral-20/40 text-neutral-60 transition-colors hover:border-pos-primary hover:text-pos-primary dark:border-neutral-70 dark:bg-neutral-90',
                    sizeClass,
                ]"
                @click="triggerUpload"
            >
                <ImagePlus class="size-5" />
                <span class="px-1.5 text-center text-[10px] font-medium">
                    Klik untuk upload
                </span>
            </button>

            <div class="space-y-0.5 text-[11px] text-neutral-60">
                <p v-for="hint in hints" :key="hint">{{ hint }}</p>
                <p v-if="errorText" class="text-red-600">{{ errorText }}</p>
            </div>
        </div>
    </div>
</template>
