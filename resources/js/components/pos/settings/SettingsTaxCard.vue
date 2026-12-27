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
}>();

const form = reactive({
    taxEnabled: props.setting.taxEnabled,
    maxDiscountPercent: props.setting.maxDiscountPercent,
    priceRounding: props.setting.priceRounding,
});

function handleSubmit() {
    router.put('/pengaturan/tax', form, {
        preserveScroll: true,
        onSuccess: () => emit('saved', 'Pengaturan pajak berhasil disimpan'),
        onError: (errors) =>
            toast.error(
                Object.values(errors)[0] || 'Gagal menyimpan pengaturan pajak.',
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
            Pengaturan Pajak
        </h2>

        <div class="max-w-lg space-y-4">
            <div
                class="flex items-center justify-between gap-4 rounded-xl border border-neutral-30 bg-neutral-10 px-4 py-3 dark:border-neutral-80 dark:bg-neutral-100"
            >
                <div>
                    <p
                        class="text-xs font-semibold text-neutral-100 dark:text-neutral-10"
                    >
                        PPN 11%
                    </p>
                    <p class="mt-0.5 text-[11px] text-neutral-60">
                        Aktifkan PPN secara default pada transaksi baru
                    </p>
                </div>
                <PosSwitch v-model="form.taxEnabled" label="PPN 11%" />
            </div>

            <div>
                <label
                    for="max-discount"
                    class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Diskon Maksimal (%)
                </label>
                <input
                    id="max-discount"
                    v-model.number="form.maxDiscountPercent"
                    type="number"
                    min="0"
                    max="100"
                    placeholder="Contoh: 50"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                />
                <p class="mt-1 text-[11px] text-neutral-60">
                    Batas maksimal diskon yang bisa diberikan kasir
                </p>
            </div>

            <div>
                <label
                    for="price-rounding"
                    class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Pembulatan Harga
                </label>
                <select
                    id="price-rounding"
                    v-model="form.priceRounding"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                >
                    <option value="none">Tidak ada pembulatan</option>
                    <option value="100">Bulatkan ke Rp 100</option>
                    <option value="500">Bulatkan ke Rp 500</option>
                    <option value="1000">Bulatkan ke Rp 1.000</option>
                </select>
            </div>

            <div>
                <button
                    type="submit"
                    class="inline-flex h-10 items-center justify-center rounded-xl bg-pos-primary px-5 text-xs font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover"
                >
                    Simpan Pengaturan Pajak
                </button>
            </div>
        </div>
    </form>
</template>
