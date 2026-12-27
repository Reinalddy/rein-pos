<script setup lang="ts">
import { X } from '@lucide/vue';
import { reactive, watch } from 'vue';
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

const form = reactive<InventoryFormData>({
    code: '',
    name: '',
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
        if (item) {
            Object.assign(form, {
                code: item.code,
                name: item.name,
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
                name: '',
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
                class="w-full max-w-lg rounded-2xl border border-neutral-30 bg-neutral-10 shadow-pos-lg dark:border-neutral-80 dark:bg-neutral-100"
            >
                <div
                    class="flex items-center justify-between border-b border-neutral-30 px-5 py-4 dark:border-neutral-80"
                >
                    <h2 class="text-base font-bold text-neutral-100 dark:text-neutral-10">
                        {{ editingItem ? 'Edit Barang' : 'Tambah Barang' }}
                    </h2>
                    <button
                        type="button"
                        class="flex size-8 items-center justify-center rounded-lg text-neutral-70 hover:bg-neutral-20 dark:hover:bg-neutral-90"
                        @click="emit('close')"
                    >
                        <X class="size-4" />
                    </button>
                </div>

                <form class="space-y-4 p-5" @submit.prevent="handleSubmit">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                                Kode barang
                            </label>
                            <input
                                v-model="form.code"
                                type="text"
                                required
                                placeholder="BRG-008"
                                class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                            />
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                                Status
                            </label>
                            <select
                                v-model="form.status"
                                class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                            >
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                            Nama barang
                        </label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="Contoh: Kopi Susu Gula Aren"
                            class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                        />
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                                Kategori
                            </label>
                            <select
                                v-model="form.category"
                                class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                            >
                                <option value="Makanan">Makanan</option>
                                <option value="Minuman">Minuman</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                                Satuan
                            </label>
                            <select
                                v-model="form.unit"
                                class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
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

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                                Harga beli (Rp)
                            </label>
                            <input
                                v-model.number="form.buyPrice"
                                type="number"
                                min="0"
                                required
                                class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                            />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                                Harga jual (Rp)
                            </label>
                            <input
                                v-model.number="form.sellPrice"
                                type="number"
                                min="0"
                                required
                                class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                                Stok
                            </label>
                            <input
                                v-model.number="form.stock"
                                type="number"
                                min="0"
                                required
                                class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                            />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                                Min. stok
                            </label>
                            <input
                                v-model.number="form.minStock"
                                type="number"
                                min="0"
                                required
                                class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                            />
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-end gap-2.5 border-t border-neutral-30 pt-4 dark:border-neutral-80"
                    >
                        <button
                            type="button"
                            class="h-10 rounded-xl border border-neutral-30 px-4 text-xs font-medium text-neutral-80 hover:bg-neutral-20 dark:border-neutral-80 dark:text-neutral-30 dark:hover:bg-neutral-90"
                            @click="emit('close')"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="h-10 rounded-xl bg-pos-primary px-5 text-xs font-semibold text-neutral-10 shadow-pos-sm hover:bg-pos-primary-hover"
                        >
                            {{ editingItem ? 'Simpan Perubahan' : 'Simpan Barang' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </Transition>
</template>
