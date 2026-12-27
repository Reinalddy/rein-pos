<script setup lang="ts">
import { PackageSearch, Pencil, Trash2 } from '@lucide/vue';
import InventoryMobileCard from '@/components/pos/inventory/InventoryMobileCard.vue';
import { formatRupiah } from '@/lib/currency';
import type { InventoryItem } from '@/types/inventory';

defineProps<{
    items: InventoryItem[];
    totalCount: number;
}>();

const emit = defineEmits<{
    (e: 'edit', item: InventoryItem): void;
    (e: 'delete', item: InventoryItem): void;
}>();
</script>

<template>
    <div class="space-y-3">
        <!-- Empty State -->
        <div
            v-if="items.length === 0"
            class="flex flex-col items-center justify-center rounded-xl border border-dashed border-neutral-40 bg-neutral-10 px-6 py-14 text-center dark:border-neutral-80 dark:bg-neutral-90"
        >
            <PackageSearch class="mb-3 size-10 text-neutral-50" />
            <p class="text-sm font-semibold text-neutral-90 dark:text-neutral-20">
                Data barang tidak ditemukan
            </p>
            <p class="mt-1 text-xs text-neutral-60">
                Coba ubah filter kategori atau kata kunci pencarian.
            </p>
        </div>

        <template v-else>
            <!-- Mobile Card List (< md) -->
            <div class="space-y-3 md:hidden">
                <InventoryMobileCard
                    v-for="item in items"
                    :key="item.id"
                    :item="item"
                    @edit="(i) => emit('edit', i)"
                    @delete="(i) => emit('delete', i)"
                />
            </div>

            <!-- Desktop Table (md+) -->
            <div
                class="hidden overflow-hidden rounded-xl border border-neutral-30 bg-neutral-10 shadow-pos-xs md:block dark:border-neutral-80 dark:bg-neutral-90"
            >
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-xs">
                        <thead>
                            <tr
                                class="border-b border-neutral-30 bg-neutral-20/70 text-neutral-90 dark:border-neutral-80 dark:bg-neutral-100/60 dark:text-neutral-30"
                            >
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                    Kode barang
                                </th>
                                <th class="px-4 py-3 font-semibold">
                                    Nama barang
                                </th>
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                    Kategori
                                </th>
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                    Satuan
                                </th>
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                    Harga beli
                                </th>
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                    Harga jual
                                </th>
                                <th class="px-4 py-3 text-center font-semibold whitespace-nowrap">
                                    Stok
                                </th>
                                <th class="px-4 py-3 text-center font-semibold whitespace-nowrap">
                                    Min. stok
                                </th>
                                <th class="px-4 py-3 text-center font-semibold whitespace-nowrap">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-center font-semibold whitespace-nowrap">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-30 dark:divide-neutral-80">
                            <tr
                                v-for="item in items"
                                :key="item.id"
                                class="transition-colors hover:bg-neutral-20/50 dark:hover:bg-neutral-100/40"
                            >
                                <td
                                    class="px-4 py-3.5 font-medium whitespace-nowrap text-neutral-90 dark:text-neutral-20"
                                >
                                    {{ item.code }}
                                </td>
                                <td
                                    class="max-w-[220px] px-4 py-3.5 font-medium text-neutral-100 dark:text-neutral-10"
                                >
                                    {{ item.name }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-neutral-80 dark:text-neutral-40">
                                    {{ item.category }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-neutral-80 dark:text-neutral-40">
                                    {{ item.unit }}
                                </td>
                                <td
                                    class="px-4 py-3.5 whitespace-nowrap text-neutral-90 tabular-nums dark:text-neutral-20"
                                >
                                    {{ formatRupiah(item.buyPrice) }}
                                </td>
                                <td
                                    class="px-4 py-3.5 font-medium whitespace-nowrap text-neutral-100 tabular-nums dark:text-neutral-10"
                                >
                                    {{ formatRupiah(item.sellPrice) }}
                                </td>
                                <td
                                    :class="[
                                        'px-4 py-3.5 text-center font-semibold whitespace-nowrap tabular-nums',
                                        item.stock < item.minStock
                                            ? 'text-red-600 dark:text-red-400'
                                            : 'text-neutral-90 dark:text-neutral-20',
                                    ]"
                                >
                                    {{ item.stock }}
                                </td>
                                <td
                                    class="px-4 py-3.5 text-center whitespace-nowrap text-neutral-80 tabular-nums dark:text-neutral-40"
                                >
                                    {{ item.minStock }}
                                </td>
                                <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                    <span
                                        :class="[
                                            'inline-flex items-center justify-center rounded-full px-3 py-0.5 text-[11px] font-semibold',
                                            item.status === 'Aktif'
                                                ? 'bg-pos-secondary text-neutral-10'
                                                : 'bg-neutral-30 text-neutral-70 dark:bg-neutral-80 dark:text-neutral-40',
                                        ]"
                                    >
                                        {{ item.status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button
                                            type="button"
                                            class="rounded-md p-1.5 text-pos-primary transition-colors hover:bg-pos-primary-surface/50 dark:text-pos-secondary dark:hover:bg-pos-primary/30"
                                            :aria-label="`Edit ${item.name}`"
                                            @click="emit('edit', item)"
                                        >
                                            <Pencil class="size-3.5" />
                                        </button>
                                        <button
                                            type="button"
                                            class="rounded-md p-1.5 text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                                            :aria-label="`Hapus ${item.name}`"
                                            @click="emit('delete', item)"
                                        >
                                            <Trash2 class="size-3.5" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        <!-- Footer Summary -->
        <p class="text-xs text-neutral-70 dark:text-neutral-50">
            Menampilkan {{ items.length > 0 ? 1 : 0 }} - {{ items.length }} dari
            {{ totalCount }} data
        </p>
    </div>
</template>
