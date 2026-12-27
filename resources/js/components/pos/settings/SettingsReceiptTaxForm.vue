<script setup lang="ts">
import { reactive, ref } from 'vue';
import PosToastNotification from '@/components/pos/PosToastNotification.vue';

const taxForm = reactive({
    enablePpn: true,
    maxDiscount: '',
    priceRounding: 'none',
});

const docForm = reactive({
    transactionFormat: '',
    resetSequence: 'monthly',
});

const printerForm = reactive({
    paperSize: '88mm',
    marginMm: '',
    autoPrint: true,
});

const toastVisible = ref(false);
const toastMessage = ref('');
let toastTimer: ReturnType<typeof setTimeout> | null = null;

function notify(message: string) {
    toastMessage.value = message;
    toastVisible.value = true;
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toastVisible.value = false;
    }, 2500);
}

function saveTax() {
    notify('Pengaturan pajak berhasil disimpan');
}

function saveDocument() {
    notify('Format nomor dokumen berhasil disimpan');
}

function savePrinter() {
    notify('Pengaturan printer berhasil disimpan');
}

function testPrint() {
    notify('Mengirim halaman tes cetak ke printer...');
}
</script>

<template>
    <div class="space-y-4">
        <!-- Card 1: Pengaturan Pajak -->
        <form
            class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
            @submit.prevent="saveTax"
        >
            <h2
                class="mb-4 text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10"
            >
                Pengaturan Pajak
            </h2>

            <div class="max-w-lg space-y-4">
                <!-- PPN 11% Toggle -->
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
                    <button
                        type="button"
                        role="switch"
                        :aria-checked="taxForm.enablePpn"
                        :class="[
                            'relative inline-flex h-5 w-9 shrink-0 cursor-pointer items-center rounded-full transition-colors duration-200',
                            taxForm.enablePpn
                                ? 'bg-pos-primary'
                                : 'bg-neutral-40 dark:bg-neutral-70',
                        ]"
                        @click="taxForm.enablePpn = !taxForm.enablePpn"
                    >
                        <span
                            :class="[
                                'pointer-events-none inline-block size-3.5 rounded-full bg-neutral-10 shadow-pos-xs transition-transform duration-200',
                                taxForm.enablePpn
                                    ? 'translate-x-[18px]'
                                    : 'translate-x-1',
                            ]"
                        />
                    </button>
                </div>

                <!-- Diskon Maksimal (%) -->
                <div>
                    <label
                        for="max-discount"
                        class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                    >
                        Diskon Maksimal (%)
                    </label>
                    <input
                        id="max-discount"
                        v-model="taxForm.maxDiscount"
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

                <!-- Pembulatan Harga -->
                <div>
                    <label
                        for="price-rounding"
                        class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                    >
                        Pembulatan Harga
                    </label>
                    <select
                        id="price-rounding"
                        v-model="taxForm.priceRounding"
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

        <!-- Card 2: Nomor Dokumen -->
        <form
            class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
            @submit.prevent="saveDocument"
        >
            <h2
                class="mb-4 text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10"
            >
                Nomor Dokumen
            </h2>

            <div class="max-w-lg space-y-4">
                <!-- Format Nomor Transaksi -->
                <div>
                    <label
                        for="trx-format"
                        class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                    >
                        Format Nomor Transaksi
                    </label>
                    <input
                        id="trx-format"
                        v-model="docForm.transactionFormat"
                        type="text"
                        placeholder="Contoh: DD-MM-YYYY"
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                    />
                    <p class="mt-1 text-[11px] text-neutral-60">
                        (DD) = Tanggal, (MM) = Bulan, (YYYY) = Tahun
                    </p>
                </div>

                <!-- Reset Nomor Urut -->
                <div>
                    <label
                        for="reset-seq"
                        class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                    >
                        Reset Nomor Urut
                    </label>
                    <select
                        id="reset-seq"
                        v-model="docForm.resetSequence"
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

        <!-- Card 3: Printer -->
        <form
            class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
            @submit.prevent="savePrinter"
        >
            <h2
                class="mb-4 text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10"
            >
                Printer
            </h2>

            <div class="max-w-lg space-y-4">
                <!-- Ukuran Kertas -->
                <div>
                    <label
                        for="paper-size"
                        class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                    >
                        Ukuran Kertas
                    </label>
                    <select
                        id="paper-size"
                        v-model="printerForm.paperSize"
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                    >
                        <option value="88mm">Thermal 88mm</option>
                        <option value="58mm">Thermal 58mm</option>
                        <option value="a4">Kertas A4</option>
                    </select>
                </div>

                <!-- Margin (mm) -->
                <div>
                    <label
                        for="printer-margin"
                        class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                    >
                        Margin (mm)
                    </label>
                    <input
                        id="printer-margin"
                        v-model="printerForm.marginMm"
                        type="number"
                        min="0"
                        max="50"
                        placeholder="Contoh: 5"
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                    />
                </div>

                <!-- Cetak Otomatis -->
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
                    <button
                        type="button"
                        role="switch"
                        :aria-checked="printerForm.autoPrint"
                        :class="[
                            'relative inline-flex h-5 w-9 shrink-0 cursor-pointer items-center rounded-full transition-colors duration-200',
                            printerForm.autoPrint
                                ? 'bg-pos-primary'
                                : 'bg-neutral-40 dark:bg-neutral-70',
                        ]"
                        @click="printerForm.autoPrint = !printerForm.autoPrint"
                    >
                        <span
                            :class="[
                                'pointer-events-none inline-block size-3.5 rounded-full bg-neutral-10 shadow-pos-xs transition-transform duration-200',
                                printerForm.autoPrint
                                    ? 'translate-x-[18px]'
                                    : 'translate-x-1',
                            ]"
                        />
                    </button>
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
                        @click="testPrint"
                    >
                        Tes Cetak
                    </button>
                </div>
            </div>
        </form>

        <PosToastNotification :visible="toastVisible" :message="toastMessage" />
    </div>
</template>
