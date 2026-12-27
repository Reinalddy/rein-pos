<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { ArrowRightLeft, Building2, Pencil, Plus, Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';
import SettingsBranchFormModal from '@/components/pos/settings/SettingsBranchFormModal.vue';
import type { BranchOption } from '@/pages/Pengaturan.vue';

defineProps<{
    branches: BranchOption[];
}>();

const page = usePage();
const activeBranchId = computed<number | null>(() => {
    const auth = page.props.auth as { activeBranch?: { id: number } | null } | undefined;
    return auth?.activeBranch?.id ?? null;
});
const canSwitchBranch = computed<boolean>(() => {
    const auth = page.props.auth as { canSwitchBranch?: boolean } | undefined;
    return Boolean(auth?.canSwitchBranch);
});

const modalOpen = ref(false);
const editingBranch = ref<BranchOption | null>(null);

function openAdd() {
    editingBranch.value = null;
    modalOpen.value = true;
}

function openEdit(branch: BranchOption) {
    editingBranch.value = branch;
    modalOpen.value = true;
}

function showFirstError(errors: Record<string, string>) {
    toast.error(Object.values(errors)[0] || 'Gagal memproses data cabang.');
}

function handleSave(payload: {
    code: string;
    name: string;
    address: string;
    phone: string;
    whatsapp: string;
    isActive: boolean;
}) {
    if (editingBranch.value) {
        router.put(`/pengaturan/branches/${editingBranch.value.id}`, payload, {
            preserveScroll: true,
            onSuccess: () => {
                modalOpen.value = false;
                toast.success('Data cabang berhasil diperbarui.');
            },
            onError: showFirstError,
        });
        return;
    }

    router.post('/pengaturan/branches', payload, {
        preserveScroll: true,
        onSuccess: () => {
            modalOpen.value = false;
            toast.success('Cabang baru berhasil ditambahkan.');
        },
        onError: showFirstError,
    });
}

function handleDelete(branch: BranchOption) {
    router.delete(`/pengaturan/branches/${branch.id}`, {
        preserveScroll: true,
        onSuccess: () => toast.success(`Cabang "${branch.name}" dihapus.`),
        onError: showFirstError,
    });
}

function switchToBranch(branch: BranchOption) {
    router.post(
        '/branches/switch',
        { branch_id: branch.id },
        {
            preserveScroll: true,
            onSuccess: () =>
                toast.success(`Berpindah ke cabang "${branch.name}".`),
            onError: showFirstError,
        },
    );
}
</script>

<template>
    <div
        class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
    >
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <Building2 class="size-5 text-pos-primary dark:text-pos-secondary" />
                <div>
                    <h2
                        class="text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10"
                    >
                        Manajemen Cabang
                    </h2>
                    <p class="text-xs text-neutral-60">
                        Tambah cabang baru, kelola informasi cabang, atau pindah
                        cabang aktif
                    </p>
                </div>
            </div>

            <button
                type="button"
                class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-pos-primary px-4 text-xs font-semibold text-neutral-10 shadow-pos-sm hover:bg-pos-primary-hover"
                @click="openAdd"
            >
                <Plus class="size-4" />
                <span>Tambah Cabang</span>
            </button>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <article
                v-for="branch in branches"
                :key="branch.id"
                :class="[
                    'flex flex-col justify-between rounded-xl border p-4 transition-all',
                    activeBranchId === branch.id
                        ? 'border-pos-primary bg-pos-primary-surface/20 shadow-pos-xs dark:border-pos-secondary dark:bg-pos-primary/20'
                        : 'border-neutral-30 bg-neutral-10 dark:border-neutral-80 dark:bg-neutral-100',
                ]"
            >
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold text-neutral-60">
                                {{ branch.code }}
                            </p>
                            <h3
                                class="truncate text-sm font-bold text-neutral-100 dark:text-neutral-10"
                            >
                                {{ branch.name }}
                            </h3>
                        </div>

                        <div class="flex shrink-0 items-center gap-1.5">
                            <span
                                v-if="activeBranchId === branch.id"
                                class="rounded-full bg-pos-primary px-2.5 py-0.5 text-[10px] font-semibold text-neutral-10"
                            >
                                Aktif Sekarang
                            </span>
                            <span
                                :class="[
                                    'rounded-full px-2.5 py-0.5 text-[10px] font-semibold',
                                    branch.isActive
                                        ? 'bg-pos-secondary text-neutral-10'
                                        : 'bg-neutral-30 text-neutral-70 dark:bg-neutral-80 dark:text-neutral-40',
                                ]"
                            >
                                {{ branch.status }}
                            </span>
                        </div>
                    </div>

                    <p
                        v-if="branch.address"
                        class="mt-2 text-xs text-neutral-70 dark:text-neutral-40"
                    >
                        {{ branch.address }}
                    </p>
                    <p class="mt-2 text-[11px] text-neutral-60">
                        {{ branch.usersCount ?? 0 }} Pengguna •
                        {{ branch.transactionsCount ?? 0 }} Transaksi
                    </p>
                </div>

                <div
                    class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-neutral-30 pt-3 dark:border-neutral-80"
                >
                    <button
                        v-if="
                            canSwitchBranch &&
                            branch.isActive &&
                            activeBranchId !== branch.id
                        "
                        type="button"
                        class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-pos-primary-border bg-neutral-10 px-3 text-xs font-semibold text-pos-primary hover:bg-pos-primary-surface/40 dark:border-pos-primary dark:bg-neutral-90 dark:text-pos-secondary"
                        @click="switchToBranch(branch)"
                    >
                        <ArrowRightLeft class="size-3.5" />
                        <span>Pindah ke Cabang Ini</span>
                    </button>
                    <span v-else />

                    <div class="flex items-center gap-1">
                        <button
                            type="button"
                            class="rounded-md p-1.5 text-pos-primary hover:bg-pos-primary-surface/40 dark:text-pos-secondary"
                            :aria-label="`Edit ${branch.name}`"
                            @click="openEdit(branch)"
                        >
                            <Pencil class="size-3.5" />
                        </button>
                        <button
                            type="button"
                            class="rounded-md p-1.5 text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                            :aria-label="`Hapus ${branch.name}`"
                            @click="handleDelete(branch)"
                        >
                            <Trash2 class="size-3.5" />
                        </button>
                    </div>
                </div>
            </article>
        </div>

        <SettingsBranchFormModal
            :open="modalOpen"
            :editing-branch="editingBranch"
            @close="modalOpen = false"
            @save="handleSave"
        />
    </div>
</template>
