<script setup lang="ts">
import { computed, reactive, watch } from 'vue';
import InventoryBasicFields from '@/components/pos/inventory/InventoryBasicFields.vue';
import InventoryPricingFields from '@/components/pos/inventory/InventoryPricingFields.vue';
import PosImageUpload from '@/components/pos/ui/PosImageUpload.vue';
import PosModal from '@/components/pos/ui/PosModal.vue';
import PosSwitch from '@/components/pos/ui/PosSwitch.vue';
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

const isActive = computed({
    get: () => form.status === 'Aktif',
    set: (val: boolean) => {
        form.status = val ? 'Aktif' : 'Nonaktif';
    },
});

watch(
    () => [props.open, props.editingItem] as const,
    ([isOpen, item]) => {
        if (!isOpen) return;
        Object.assign(
            form,
            item
                ? {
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
                  }
                : {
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
                  },
        );
    },
);

function handleSubmit() {
    if (!form.code.trim() || !form.name.trim()) return;
    emit('save', { ...form });
}
</script>

<template>
    <PosModal
        :open="open"
        :title="editingItem ? 'Edit Barang' : 'Tambah Barang Baru'"
        max-width-class="max-w-lg"
        @close="emit('close')"
    >
        <form
            id="inventory-item-form"
            class="space-y-4"
            @submit.prevent="handleSubmit"
        >
            <p class="text-xs text-neutral-70 dark:text-neutral-40">
                {{
                    editingItem
                        ? 'Perbarui detail barang'
                        : 'Masukkan detail barang baru'
                }}
            </p>

            <InventoryBasicFields
                v-model:name="form.name"
                v-model:code="form.code"
                v-model:barcode="form.barcode"
                v-model:description="form.description"
            />

            <PosImageUpload
                v-model="form.image"
                label="Gambar produk (opsional)"
                :hints="[
                    'Format: JPG, PNG, atau GIF',
                    'Ukuran maksimal: 2MB',
                    'Rasio: 1:1 (persegi)',
                ]"
            />

            <InventoryPricingFields
                v-model:category="form.category"
                v-model:unit="form.unit"
                v-model:buy-price="form.buyPrice"
                v-model:sell-price="form.sellPrice"
                v-model:stock="form.stock"
                v-model:min-stock="form.minStock"
            />

            <div class="space-y-1.5">
                <span
                    class="block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Status aktif
                </span>
                <PosSwitch v-model="isActive" label="Status aktif" />
            </div>
        </form>

        <template #footer>
            <div class="grid grid-cols-2 gap-3">
                <button
                    type="button"
                    class="h-10 rounded-xl border border-pos-primary-border bg-neutral-10 text-xs font-semibold text-pos-primary transition-colors hover:bg-pos-primary-surface/30 dark:border-pos-primary dark:bg-neutral-90 dark:text-pos-secondary"
                    @click="emit('close')"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    form="inventory-item-form"
                    class="h-10 rounded-xl bg-pos-primary text-xs font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover"
                >
                    Simpan
                </button>
            </div>
        </template>
    </PosModal>
</template>
