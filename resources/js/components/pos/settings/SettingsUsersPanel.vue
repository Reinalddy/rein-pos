<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import SettingsRolePermissionsCard from '@/components/pos/settings/SettingsRolePermissionsCard.vue';
import SettingsUserFormModal from '@/components/pos/settings/SettingsUserFormModal.vue';
import type {
    BranchOption,
    PermissionItem,
    RoleWithPermissions,
    StoreUserItem,
} from '@/pages/Pengaturan.vue';

defineProps<{
    users: StoreUserItem[];
    roles: RoleWithPermissions[];
    permissions: PermissionItem[];
    branches: BranchOption[];
}>();

const modalOpen = ref(false);
const editingUser = ref<StoreUserItem | null>(null);

function openAdd() {
    editingUser.value = null;
    modalOpen.value = true;
}

function openEdit(user: StoreUserItem) {
    editingUser.value = user;
    modalOpen.value = true;
}

function showFirstError(errors: Record<string, string>) {
    toast.error(Object.values(errors)[0] || 'Gagal memproses data pengguna.');
}

function handleSave(payload: {
    name: string;
    email: string;
    password: string;
    roleId: number;
    branchId: number | null;
    isActive: boolean;
}) {
    if (editingUser.value) {
        router.put(`/pengaturan/users/${editingUser.value.id}`, payload, {
            preserveScroll: true,
            onSuccess: () => {
                modalOpen.value = false;
                toast.success('Data pengguna berhasil diperbarui.');
            },
            onError: showFirstError,
        });
        return;
    }

    router.post('/pengaturan/users', payload, {
        preserveScroll: true,
        onSuccess: () => {
            modalOpen.value = false;
            toast.success('Pengguna baru berhasil ditambahkan.');
        },
        onError: showFirstError,
    });
}

function handleDelete(user: StoreUserItem) {
    router.delete(`/pengaturan/users/${user.id}`, {
        preserveScroll: true,
        onSuccess: () => toast.success(`Pengguna "${user.name}" dihapus.`),
        onError: showFirstError,
    });
}
</script>

<template>
    <div class="space-y-4">
        <!-- Daftar Pengguna -->
        <div
            class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
        >
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2
                        class="text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10"
                    >
                        Manajemen Pengguna
                    </h2>
                    <p class="text-xs text-neutral-60">
                        Tambah dan kelola akun Owner, Admin, serta Kasir cabang
                    </p>
                </div>

                <button
                    type="button"
                    class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-pos-primary px-4 text-xs font-semibold text-neutral-10 shadow-pos-sm hover:bg-pos-primary-hover"
                    @click="openAdd"
                >
                    <Plus class="size-4" />
                    <span>Tambah Pengguna</span>
                </button>
            </div>

            <div
                class="divide-y divide-neutral-30 rounded-xl border border-neutral-30 dark:divide-neutral-80 dark:border-neutral-80"
            >
                <div
                    v-for="user in users"
                    :key="user.id"
                    class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 text-xs"
                >
                    <div class="min-w-0">
                        <p
                            class="font-semibold text-neutral-100 dark:text-neutral-10"
                        >
                            {{ user.name }}
                        </p>
                        <p class="text-neutral-60">
                            {{ user.email }} • {{ user.branch }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <span
                            class="rounded-full bg-neutral-20 px-2.5 py-0.5 font-medium text-neutral-80 dark:bg-neutral-80 dark:text-neutral-30"
                        >
                            {{ user.role }}
                        </span>
                        <span
                            :class="[
                                'rounded-full px-2.5 py-0.5 font-semibold',
                                user.isActive
                                    ? 'bg-pos-secondary text-neutral-10'
                                    : 'bg-neutral-30 text-neutral-70 dark:bg-neutral-80 dark:text-neutral-40',
                            ]"
                        >
                            {{ user.status }}
                        </span>
                        <button
                            type="button"
                            class="rounded-md p-1.5 text-pos-primary hover:bg-pos-primary-surface/40 dark:text-pos-secondary"
                            :aria-label="`Edit ${user.name}`"
                            @click="openEdit(user)"
                        >
                            <Pencil class="size-3.5" />
                        </button>
                        <button
                            type="button"
                            class="rounded-md p-1.5 text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                            :aria-label="`Hapus ${user.name}`"
                            @click="handleDelete(user)"
                        >
                            <Trash2 class="size-3.5" />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Matriks Hak Akses Role -->
        <SettingsRolePermissionsCard
            :roles="roles"
            :permissions="permissions"
        />

        <SettingsUserFormModal
            :open="modalOpen"
            :editing-user="editingUser"
            :roles="roles"
            :branches="branches"
            @close="modalOpen = false"
            @save="handleSave"
        />
    </div>
</template>
