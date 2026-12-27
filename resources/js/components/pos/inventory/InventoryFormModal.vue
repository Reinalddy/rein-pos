<script setup lang="ts">
import { ImagePlus, X } from '@lucide/vue';
import { reactive, ref, watch } from 'vue';
import { INVENTORY_UNITS } from '@/data/inventoryItems';
import type { InventoryFormData, InventoryItem } from '@/types/inventory';

const props = defineProps<{
    open: boolean;
    editingItem: InventoryItem | null;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
    (e: 'save', payload: InventoryFormData): void;
}>();

const fileInputRef = ref<HTMLInputElement | null>(null);
const imageError = ref('');

const form = reactive<InventoryFormData>({
    code: '',
    barcode: '',
    name: '',
    description: '',
    image: null,
    category: 'Makanan',
    unit: 'Pcs',
    buyPrice: 0,
    sellPrice: 0,
    stock: 0,
    minStock: 20,
    status: 'Aktif',
});

watch(
    () => [props.open, props.editingItem] as const,
    ([isOpen, item]) => {
        if (!isOpen) return;
        imageError.value = '';
        if (item) {
            Object.assign(form, {
                code: item.code,
                barcode: item.barcode ?? '',
                name: item.name,
                description: item.description ?? '',
                image: item.image ?? null,
                category: item.category,
                unit: item.unit,
                buyPrice: item.buyPrice,
                sellPrice: item.sellPrice,
                stock: item.stock,
                minStock: item.minStock,
                status: item.status,
            });
        } else {
            Object.assign(form, {
                code: '',
                barcode: '',
                name: '',
                description: '',
                image: null,
                category: 'Makanan',
                unit: 'Pcs',
                buyPrice: 0,
                sellPrice: 0,
                stock: 0,
                minStock: 20,
                status: 'Aktif',
            });
        }
    },
);

function triggerUpload() {
    fileInputRef.value?.click();
}

function handleFileChange(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    if (!file) return;
    if (file.size > 2 * 1024 * 1024) {
        imageError.value = 'Ukuran file maksimal 2MB.';
        input.value = '';
        return;
    }
    imageError.value = '';
    const reader = new FileReader();
    reader.onload = () => {
        form.image = String(reader.result);
    };
    reader.readAsDataURL(file);
}

function removeImage() {
    form.image = null;
    if (fileInputRef.value) {
        fileInputRef.value.value = '';
    }
}

function toggleStatus() {
    form.status = form.status === 'Aktif' ? 'Nonaktif' : 'Aktif';
}

function handleSubmit() {
    if (!form.code.trim() || !form.name.trim()) {
        return;
    }
    emit('save', { ...form });
}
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
                class="flex max-h-[90dvh] w-full max-w-lg flex-col rounded-2xl border border-neutral-30 bg-neutral-10 shadow-pos-lg dark:border-neutral-80 dark:bg-neutral-100"
            >
                <!-- Header -->
                <div
                    class="flex shrink-0 items-center justify-between border-b border-neutral-30 px-5 py-4 dark:border-neutral-80"
                >
                    <h2
                        class="text-base font-bold text-neutral-100 dark:text-neutral-10"
                    >
                        {{
                            editingItem ? 'Edit Barang' : 'Tambah Barang Baru'
                        }}
                    </h2>
                    <button
                        type="button"
                        class="flex size-8 items-center justify-center rounded-lg text-neutral-70 hover:bg-neutral-20 dark:hover:bg-neutral-90"
                        aria-label="Tutup modal"
                        @click="emit('close')"
                    >
                        <X class="size-4" />
                    </button>
                </div>

                <!-- Scrollable Form -->
                <form
                    class="flex min-h-0 flex-1 flex-col"
                    @submit.prevent="handleSubmit"
                >
                    <div class="flex-1 space-y-4 overflow-y-auto px-5 py-4">
                        <p class="text-xs text-neutral-70 dark:text-neutral-40">
                            {{
                                editingItem
                                    ? 'Perbarui detail barang'
                                    : 'Masukkan detail barang baru'
                            }}
                        </p>

                        <!-- Nama barang -->
                        <div>
                            <label
                                class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                            >
                                Nama barang <span class="text-red-500">*</span>
                            </label>
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                placeholder="Contoh: Barang A"
                                class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                            />
                        </div>

                        <!-- Kode barang & Barcode -->
                        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                            <div>
                                <label
                                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                                >
                                    Kode barang
                                    <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.code"
                                    type="text"
                                    required
                                    placeholder="Contoh: BRG-001"
                                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                                />
                            </div>

                            <div>
                                <label
                                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                                >
                                    Barcode (opsional)
                                </label>
                                <input
                                    v-model="form.barcode"
                                    type="text"
                                    placeholder="Contoh: 00000000"
                                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                                />
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label
                                class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                            >
                                Deskripsi (opsional)
                            </label>
                            <textarea
                                v-model="form.description"
                                rows="3"
                                placeholder="Deskripsi singkat barang (opsional)"
                                class="w-full rounded-xl border border-neutral-30 bg-neutral-10 p-3 text-sm placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                            />
                        </div>

                        <!-- Gambar produk -->
                        <div>
                            <span
                                class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                            >
                                Gambar produk (opsional)
                            </span>
                            <div class="flex flex-wrap items-center gap-3.5">
                                <input
                                    ref="fileInputRef"
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.gif"
                                    class="hidden"
                                    @change="handleFileChange"
                                />

                                <div v-if="form.image" class="relative size-24">
                                    <img
                                        :src="form.image"
                                        alt="Preview gambar produk"
                                        class="size-24 rounded-xl border border-neutral-30 object-cover dark:border-neutral-80"
                                    />
                                    <button
                                        type="button"
                                        class="absolute -top-2 -right-2 flex size-5 items-center justify-center rounded-full bg-red-600 text-white shadow-pos-xs"
                                        @click="removeImage"
                                    >
                                        <X class="size-3" />
                                    </button>
                                </div>

                                <button
                                    v-else
                                    type="button"
                                    class="flex size-24 flex-col items-center justify-center gap-1 rounded-xl border border-dashed border-neutral-40 bg-neutral-20/40 text-neutral-60 transition-colors hover:border-pos-primary hover:text-pos-primary dark:border-neutral-70 dark:bg-neutral-90"
                                    @click="triggerUpload"
                                >
                                    <ImagePlus class="size-5" />
                                    <span class="px-1 text-center text-[10px] font-medium">
                                        Klik untuk upload
                                    </span>
                                </button>

                                <div class="space-y-0.5 text-[11px] text-neutral-60">
                                    <p>Format: JPG, PNG, atau GIF</p>
                                    <p>Ukuran maksimal: 2MB</p>
                                    <p>Rasio: 1:1 (persegi)</p>
                                    <p v-if="imageError" class="text-red-600">
                                        {{ imageError }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Kategori & Satuan -->
                        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                            <div>
                                <label
                                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                                >
                                    Kategori <span class="text-red-500">*</span>
                                </label>
                                <select
                                    v-model="form.category"
                                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                                >
                                    <option value="Makanan">Makanan</option>
                                    <option value="Minuman">Minuman</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div>
                                <label
                                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                                >
                                    Satuan <span class="text-red-500">*</span>
                                </label>
                                <select
                                    v-model="form.unit"
                                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                                >
                                    <option
                                        v-for="unit in INVENTORY_UNITS"
                                        :key="unit"
                                        :value="unit"
                                    >
                                        {{ unit }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <!-- Harga beli & Harga jual -->
                        <div class="grid grid-cols-2 gap-3.5">
                            <div>
                                <label
                                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                                >
                                    Harga beli (Rp)
                                    <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model.number="form.buyPrice"
                                    type="number"
                                    min="0"
                                    required
                                    placeholder="Rp 0"
                                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                                />
                            </div>
                            <div>
                                <label
                                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                                >
                                    Harga jual (Rp)
                                    <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model.number="form.sellPrice"
                                    type="number"
                                    min="0"
                                    required
                                    placeholder="Rp 0"
                                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                                />
                            </div>
                        </div>

                        <!-- Stok awal & Minimum stok -->
                        <div class="grid grid-cols-2 gap-3.5">
                            <div>
                                <label
                                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                                >
                                    Stok awal
                                    <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model.number="form.stock"
                                    type="number"
                                    min="0"
                                    required
                                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                                />
                            </div>
                            <div>
                                <label
                                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                                >
                                    Minimum stok
                                    <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model.number="form.minStock"
                                    type="number"
                                    min="0"
                                    required
                                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                                />
                            </div>
                        </div>

                        <!-- Status aktif toggle -->
                        <div class="space-y-1.5">
                            <span
                                class="block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                            >
                                Status aktif
                            </span>
                            <button
                                type="button"
                                role="switch"
                                :aria-checked="form.status === 'Aktif'"
                                :class="[
                                    'relative inline-flex h-5 w-9 shrink-0 cursor-pointer items-center rounded-full transition-colors duration-200',
                                    form.status === 'Aktif'
                                        ? 'bg-pos-primary'
                                        : 'bg-neutral-40 dark:bg-neutral-70',
                                ]"
                                @click="toggleStatus"
                            >
                                <span
                                    :class="[
                                        'pointer-events-none inline-block size-3.5 rounded-full bg-neutral-10 shadow-pos-xs transition-transform duration-200',
                                        form.status === 'Aktif'
                                            ? 'translate-x-[18px]'
                                            : 'translate-x-1',
                                    ]"
                                />
                            </button>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div
                        class="grid shrink-0 grid-cols-2 gap-3 border-t border-neutral-30 px-5 py-4 dark:border-neutral-80"
                    >
                        <button
                            type="button"
                            class="h-10 rounded-xl border border-pos-primary-border bg-neutral-10 text-xs font-semibold text-pos-primary transition-colors hover:bg-pos-primary-surface/30 dark:border-pos-primary dark:bg-neutral-90 dark:text-pos-secondary"
                            @click="emit('close')"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="h-10 rounded-xl bg-pos-primary text-xs font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover"
                        >
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </Transition>
</template>
