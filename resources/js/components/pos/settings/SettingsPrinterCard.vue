<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import { toast } from 'vue-sonner';
import PosSwitch from '@/components/pos/ui/PosSwitch.vue';
import type { StoreSettingProps } from '@/pages/Pengaturan.vue';

const props = defineProps<{
    setting: StoreSettingProps;
}>();

const emit = defineEmits<{
    (e: 'saved', message: string): void;
    (e: 'test-print'): void;
}>();

const form = reactive({
    paperSize: props.setting.paperSize,
    printerMarginMm: props.setting.printerMarginMm,
    autoPrint: props.setting.autoPrint,
});

function handleSubmit() {
    router.put('/pengaturan/printer', form, {
        preserveScroll: true,
        onSuccess: () => emit('saved', 'Pengaturan printer berhasil disimpan'),
        onError: (errors) =>
            toast.error(
                Object.values(errors)[0] ||
                    'Gagal menyimpan pengaturan printer.',
            ),
    });
}
</script>

<template>
    <form
        class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
        @submit.prevent="handleSubmit"
    >
        <h2
            class="mb-4 text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10"
        >
            Printer
        </h2>

        <div class="max-w-lg space-y-4">
            <div>
                <label
                    for="paper-size"
                    class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Ukuran Kertas
                </label>
                <select
                    id="paper-size"
                    v-model="form.paperSize"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                >
                    <option value="88mm">Thermal 88mm</option>
                    <option value="58mm">Thermal 58mm</option>
                    <option value="a4">Kertas A4</option>
                </select>
            </div>

            <div>
                <label
                    for="printer-margin"
                    class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Margin (mm)
                </label>
                <input
                    id="printer-margin"
                    v-model.number="form.printerMarginMm"
                    type="number"
                    min="0"
                    max="50"
                    placeholder="Contoh: 5"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                />
            </div>

            <div
                class="flex items-center justify-between gap-4 rounded-xl border border-neutral-30 bg-neutral-10 px-4 py-3 dark:border-neutral-80 dark:bg-neutral-100"
            >
                <div>
                    <p
                        class="text-xs font-semibold text-neutral-100 dark:text-neutral-10"
                    >
                        Cetak Otomatis
                    </p>
                    <p class="mt-0.5 text-[11px] text-neutral-60">
                        Cetak struk secara otomatis setelah pembayaran
                    </p>
                </div>
                <PosSwitch v-model="form.autoPrint" label="Cetak Otomatis" />
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <button
                    type="submit"
                    class="inline-flex h-10 items-center justify-center rounded-xl bg-pos-primary px-5 text-xs font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover"
                >
                    Simpan Pengaturan Printer
                </button>
                <button
                    type="button"
                    class="inline-flex h-10 items-center justify-center rounded-xl border border-neutral-30 bg-neutral-10 px-4 text-xs font-semibold text-neutral-80 shadow-pos-xs transition-colors hover:border-pos-primary hover:text-pos-primary dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-30"
                    @click="emit('test-print')"
                >
                    Tes Cetak
                </button>
            </div>
        </div>
    </form>
</template>
