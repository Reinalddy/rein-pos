<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, onUnmounted, ref } from 'vue';
import { toast } from 'vue-sonner';
import InventoryFormModal from '@/components/pos/inventory/InventoryFormModal.vue';
import InventoryHeaderActions from '@/components/pos/inventory/InventoryHeaderActions.vue';
import InventoryLowStockAlert from '@/components/pos/inventory/InventoryLowStockAlert.vue';
import InventoryTable from '@/components/pos/inventory/InventoryTable.vue';
import InventoryToolbar from '@/components/pos/inventory/InventoryToolbar.vue';
import PosToastNotification from '@/components/pos/PosToastNotification.vue';
import { SAMPLE_INVENTORY_ITEMS } from '@/data/inventoryItems';
import PosLayout from '@/layouts/PosLayout.vue';
import type { InventoryFormData, InventoryItem } from '@/types/inventory';
import type { ProductCategory } from '@/types/pos';

const items = ref<InventoryItem[]>([...SAMPLE_INVENTORY_ITEMS]);
const selectedCategory = ref<'Semua kategori' | ProductCategory>(
    'Semua kategori',
);
const searchQuery = ref('');

const modalOpen = ref(false);
const editingItem = ref<InventoryItem | null>(null);
const toastVisible = ref(false);
const toastMessage = ref('');
let toastTimer: ReturnType<typeof setTimeout> | null = null;

function showNotification(message: string) {
    toastMessage.value = message;
    toastVisible.value = true;
    if (toastTimer) {
        clearTimeout(toastTimer);
    }
    toastTimer = setTimeout(() => {
        toastVisible.value = false;
    }, 2500);
}

onUnmounted(() => {
    if (toastTimer) {
        clearTimeout(toastTimer);
    }
});

const lowStockCount = computed(
    () => items.value.filter((item) => item.stock < item.minStock).length,
);

const filteredItems = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();
    return items.value.filter((item) => {
        const matchesCategory =
            selectedCategory.value === 'Semua kategori' ||
            item.category === selectedCategory.value;
        const matchesQuery =
            !query ||
            item.name.toLowerCase().includes(query) ||
            item.code.toLowerCase().includes(query);
        return matchesCategory && matchesQuery;
    });
});

function openAddModal() {
    editingItem.value = null;
    modalOpen.value = true;
}

function openEditModal(item: InventoryItem) {
    editingItem.value = item;
    modalOpen.value = true;
}

function handleSave(payload: InventoryFormData) {
    if (editingItem.value) {
        const index = items.value.findIndex(
            (i) => i.id === editingItem.value?.id,
        );
        if (index !== -1) {
            items.value[index] = {
                id: editingItem.value.id,
                ...payload,
            };
            showNotification('Data berhasil diperbarui');
        }
    } else {
        items.value.unshift({
            id: String(Date.now()),
            ...payload,
        });
        showNotification('Data berhasil ditambahkan');
    }
    modalOpen.value = false;
}

function handleDelete(item: InventoryItem) {
    items.value = items.value.filter((i) => i.id !== item.id);
    showNotification('Data berhasil dihapus');
}

function handleExportPdf() {
    toast.info('Fitur Ekspor PDF akan terhubung setelah backend siap.');
}
</script>

<template>
    <Head title="Daftar Barang" />

    <PosLayout
        title="Daftar Barang"
        store-name="Kelola data barang & inventori"
        active-menu="barang"
    >
        <section class="flex-1 overflow-y-auto p-4 sm:p-6">
            <div class="mx-auto flex w-full max-w-[1440px] flex-col gap-4">
                <div
                    class="space-y-4 rounded-2xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-sm sm:p-6 dark:border-neutral-80 dark:bg-neutral-100"
                >
                    <InventoryHeaderActions
                        @export-pdf="handleExportPdf"
                        @add-item="openAddModal"
                    />

                    <InventoryLowStockAlert :low-stock-count="lowStockCount" />

                    <InventoryToolbar
                        v-model:category="selectedCategory"
                        v-model:search="searchQuery"
                    />

                    <InventoryTable
                        :items="filteredItems"
                        :total-count="items.length"
                        @edit="openEditModal"
                        @delete="handleDelete"
                    />
                </div>
            </div>
        </section>

        <InventoryFormModal
            :open="modalOpen"
            :editing-item="editingItem"
            @close="modalOpen = false"
            @save="handleSave"
        />

        <PosToastNotification :visible="toastVisible" :message="toastMessage" />
    </PosLayout>
</template>
