<script setup lang="ts">
import { reactive, watch } from 'vue';
import PosModal from '@/components/pos/ui/PosModal.vue';
import PosSwitch from '@/components/pos/ui/PosSwitch.vue';
import type { BranchOption } from '@/pages/Pengaturan.vue';

const props = defineProps<{
    open: boolean;
    editingBranch: BranchOption | null;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
    (
        e: 'save',
        payload: {
            code: string;
            name: string;
            address: string;
            phone: string;
            whatsapp: string;
            isActive: boolean;
        },
    ): void;
}>();

const form = reactive({
    code: '',
    name: '',
    address: '',
    phone: '',
    whatsapp: '',
    isActive: true,
});

watch(
    () => [props.open, props.editingBranch] as const,
    ([isOpen, branch]) => {
        if (!isOpen) return;
        if (branch) {
            form.code = branch.code;
            form.name = branch.name;
            form.address = branch.address ?? '';
            form.phone = branch.phone ?? '';
            form.whatsapp = branch.whatsapp ?? '';
            form.isActive = branch.isActive ?? true;
        } else {
            form.code = '';
            form.name = '';
            form.address = '';
            form.phone = '';
            form.whatsapp = '';
            form.isActive = true;
        }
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
        :title="editingBranch ? 'Edit Cabang' : 'Tambah Cabang Baru'"
        @close="emit('close')"
    >
        <form
            id="branch-crud-form"
            class="space-y-4"
            @submit.prevent="handleSubmit"
        >
            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                        Kode Cabang <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.code"
                        type="text"
                        required
                        placeholder="CBG-003"
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm uppercase focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                    />
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                        Nama Cabang <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        placeholder="Toko Sumber Rezeki - Cabang 3"
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                    />
                </div>
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                    Alamat Cabang
                </label>
                <textarea
                    v-model="form.address"
                    rows="3"
                    placeholder="Alamat lengkap cabang..."
                    class="w-full rounded-xl border border-neutral-30 bg-neutral-10 p-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                />
            </div>

            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                        Nomor Telepon
                    </label>
                    <input
                        v-model="form.phone"
                        type="tel"
                        placeholder="+62..."
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                    />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                        WhatsApp
                    </label>
                    <input
                        v-model="form.whatsapp"
                        type="tel"
                        placeholder="+62..."
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                    />
                </div>
            </div>

            <div class="flex items-center justify-between rounded-xl border border-neutral-30 px-3.5 py-2.5 dark:border-neutral-80">
                <span class="text-xs font-medium text-neutral-90 dark:text-neutral-20">
                    Status Cabang Aktif
                </span>
                <PosSwitch v-model="form.isActive" label="Status cabang aktif" />
            </div>
        </form>

        <template #footer>
            <div class="grid grid-cols-2 gap-3">
                <button
                    type="button"
                    class="h-10 rounded-xl border border-pos-primary-border bg-neutral-10 text-xs font-semibold text-pos-primary hover:bg-pos-primary-surface/30 dark:border-pos-primary dark:bg-neutral-90 dark:text-pos-secondary"
                    @click="emit('close')"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    form="branch-crud-form"
                    class="h-10 rounded-xl bg-pos-primary text-xs font-semibold text-neutral-10 shadow-pos-sm hover:bg-pos-primary-hover"
                >
                    Simpan
                </button>
            </div>
        </template>
    </PosModal>
</template>
