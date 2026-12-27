<script setup lang="ts">
const name = defineModel<string>('name', { required: true });
const code = defineModel<string>('code', { required: true });
const barcode = defineModel<string>('barcode', { default: '' });
const description = defineModel<string>('description', { default: '' });
</script>

<template>
    <div class="space-y-3.5">
        <div>
            <label
                class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
            >
                Nama barang <span class="text-red-500">*</span>
            </label>
            <input
                v-model="name"
                type="text"
                required
                placeholder="Contoh: Barang A"
                class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
            />
        </div>

        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
            <div>
                <label
                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Kode barang <span class="text-red-500">*</span>
                </label>
                <input
                    v-model="code"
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
                    v-model="barcode"
                    type="text"
                    placeholder="Contoh: 00000000"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                />
            </div>
        </div>

        <div>
            <label
                class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
            >
                Deskripsi (opsional)
            </label>
            <textarea
                v-model="description"
                rows="3"
                placeholder="Deskripsi singkat barang (opsional)"
                class="w-full rounded-xl border border-neutral-30 bg-neutral-10 p-3 text-sm placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
            />
        </div>
    </div>
</template>
