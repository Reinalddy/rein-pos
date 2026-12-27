<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import { toast } from 'vue-sonner';
import type { StoreSettingProps } from '@/pages/Pengaturan.vue';

const props = defineProps<{
    setting: StoreSettingProps;
}>();

const emit = defineEmits<{
    (e: 'saved', message: string): void;
}>();

const form = reactive({
    invoiceFormat: props.setting.invoiceFormat,
    sequenceReset: props.setting.sequenceReset,
});

function handleSubmit() {
    router.put('/pengaturan/document', form, {
        preserveScroll: true,
        onSuccess: () =>
            emit('saved', 'Format nomor dokumen berhasil disimpan'),
        onError: (errors) =>
            toast.error(
                Object.values(errors)[0] || 'Gagal menyimpan format nomor.',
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
            Nomor Dokumen
        </h2>

        <div class="max-w-lg space-y-4">
            <div>
                <label
                    for="trx-format"
                    class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Format Nomor Transaksi
                </label>
                <input
                    id="trx-format"
                    v-model="form.invoiceFormat"
                    type="text"
                    placeholder="Contoh: DD-MM-YYYY"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                />
                <p class="mt-1 text-[11px] text-neutral-60">
                    (DD) = Tanggal, (MM) = Bulan, (YYYY) = Tahun
                </p>
            </div>

            <div>
                <label
                    for="reset-seq"
                    class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Reset Nomor Urut
                </label>
                <select
                    id="reset-seq"
                    v-model="form.sequenceReset"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                >
                    <option value="monthly">Reset setiap bulan</option>
                    <option value="daily">Reset setiap hari</option>
                    <option value="yearly">Reset setiap tahun</option>
                    <option value="never">Tidak pernah reset</option>
                </select>
            </div>

            <div>
                <button
                    type="submit"
                    class="inline-flex h-10 items-center justify-center rounded-xl bg-pos-primary px-5 text-xs font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover"
                >
                    Simpan Format Nomor
                </button>
            </div>
        </div>
    </form>
</template>
