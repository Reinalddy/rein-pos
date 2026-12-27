<script setup lang="ts">
import { reactive } from 'vue';
import { toast } from 'vue-sonner';

const form = reactive({
    enableTax: true,
    taxRate: 11,
    receiptFooter: 'Terima kasih telah berbelanja di Toko Sumber Rezeki!',
});

function handleSave() {
    toast.success('Pengaturan struk & pajak berhasil disimpan.');
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="handleSave">
        <div
            class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
        >
            <h2 class="mb-5 text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10">
                Struk & Pajak
            </h2>

            <div class="max-w-xl space-y-4">
                <div class="flex items-center justify-between rounded-xl border border-neutral-30 p-3.5 dark:border-neutral-80">
                    <div>
                        <p class="text-xs font-semibold text-neutral-100 dark:text-neutral-10">
                            Aktifkan PPN Otomatis
                        </p>
                        <p class="text-[11px] text-neutral-60">
                            Terapkan pajak secara default pada setiap transaksi kasir
                        </p>
                    </div>
                    <button
                        type="button"
                        role="switch"
                        :aria-checked="form.enableTax"
                        :class="[
                            'relative inline-flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full transition-colors',
                            form.enableTax ? 'bg-pos-primary' : 'bg-neutral-40 dark:bg-neutral-70',
                        ]"
                        @click="form.enableTax = !form.enableTax"
                    >
                        <span
                            :class="[
                                'inline-block size-4 rounded-full bg-neutral-10 shadow-pos-xs transition-transform',
                                form.enableTax ? 'translate-x-6' : 'translate-x-1',
                            ]"
                        />
                    </button>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                        Persentase Pajak (%)
                    </label>
                    <input
                        v-model.number="form.taxRate"
                        type="number"
                        min="0"
                        max="100"
                        class="h-10 w-36 rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100"
                    />
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                        Catatan Kaki Struk
                    </label>
                    <textarea
                        v-model="form.receiptFooter"
                        rows="3"
                        class="w-full rounded-xl border border-neutral-30 bg-neutral-10 p-3.5 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100"
                    />
                </div>
            </div>
        </div>

        <button
            type="submit"
            class="inline-flex h-10 items-center justify-center rounded-xl bg-pos-primary px-5 text-xs font-semibold text-neutral-10 shadow-pos-sm hover:bg-pos-primary-hover sm:text-sm"
        >
            Simpan Perubahan
        </button>
    </form>
</template>
