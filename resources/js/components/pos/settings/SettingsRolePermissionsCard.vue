<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Pencil, Plus, ShieldCheck, Trash2 } from '@lucide/vue';
import { reactive, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import SettingsRoleFormModal from '@/components/pos/settings/SettingsRoleFormModal.vue';
import type {
    PermissionItem,
    RoleWithPermissions,
} from '@/pages/Pengaturan.vue';

const props = defineProps<{
    roles: RoleWithPermissions[];
    permissions: PermissionItem[];
}>();

const roleSelections = reactive<Record<number, string[]>>({});
const roleModalOpen = ref(false);
const editingRole = ref<RoleWithPermissions | null>(null);

const systemRoles = ['owner', 'admin', 'kasir'];

watch(
    () => props.roles,
    (roles) => {
        for (const role of roles) {
            roleSelections[role.id] = [...role.permissionSlugs];
        }
    },
    { immediate: true },
);

function togglePermission(roleId: number, slug: string) {
    const current = roleSelections[roleId] ?? [];
    if (current.includes(slug)) {
        roleSelections[roleId] = current.filter((s) => s !== slug);
    } else {
        roleSelections[roleId] = [...current, slug];
    }
}

function showFirstError(errors: Record<string, string>) {
    toast.error(Object.values(errors)[0] || 'Gagal memproses data role.');
}

function saveRolePermissions(role: RoleWithPermissions) {
    router.put(
        `/pengaturan/roles/${role.id}/permissions`,
        { permissions: roleSelections[role.id] ?? [] },
        {
            preserveScroll: true,
            onSuccess: () =>
                toast.success(`Permission role ${role.name} berhasil disimpan.`),
            onError: showFirstError,
        },
    );
}

function openAddRole() {
    editingRole.value = null;
    roleModalOpen.value = true;
}

function openEditRole(role: RoleWithPermissions) {
    editingRole.value = role;
    roleModalOpen.value = true;
}

function handleSaveRole(payload: {
    name: string;
    description: string;
    permissions: string[];
}) {
    if (editingRole.value) {
        router.put(
            `/pengaturan/roles/${editingRole.value.id}`,
            { name: payload.name, description: payload.description },
            {
                preserveScroll: true,
                onSuccess: () => {
                    roleModalOpen.value = false;
                    toast.success('Role berhasil diperbarui.');
                },
                onError: showFirstError,
            },
        );
        return;
    }

    router.post('/pengaturan/roles', payload, {
        preserveScroll: true,
        onSuccess: () => {
            roleModalOpen.value = false;
            toast.success('Role baru berhasil ditambahkan.');
        },
        onError: showFirstError,
    });
}

function handleDeleteRole(role: RoleWithPermissions) {
    router.delete(`/pengaturan/roles/${role.id}`, {
        preserveScroll: true,
        onSuccess: () => toast.success(`Role "${role.name}" berhasil dihapus.`),
        onError: showFirstError,
    });
}
</script>

<template>
    <div
        class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
    >
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <ShieldCheck
                    class="size-5 text-pos-primary dark:text-pos-secondary"
                />
                <div>
                    <h2
                        class="text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10"
                    >
                        Hak Akses Role (RBAC)
                    </h2>
                    <p class="text-xs text-neutral-60">
                        Tambah role karyawan dan atur hak akses menu
                        masing-masing role
                    </p>
                </div>
            </div>

            <button
                type="button"
                class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-pos-primary px-4 text-xs font-semibold text-neutral-10 shadow-pos-sm hover:bg-pos-primary-hover"
                @click="openAddRole"
            >
                <Plus class="size-4" />
                <span>Tambah Role</span>
            </button>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
            <div
                v-for="role in roles"
                :key="role.id"
                class="flex flex-col justify-between rounded-xl border border-neutral-30 bg-neutral-10 p-4 dark:border-neutral-80 dark:bg-neutral-100"
            >
                <div>
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <h3
                                class="truncate text-sm font-bold text-neutral-100 dark:text-neutral-10"
                            >
                                {{ role.name }}
                            </h3>
                            <p
                                v-if="role.description"
                                class="truncate text-[11px] text-neutral-60"
                            >
                                {{ role.description }}
                            </p>
                        </div>

                        <span
                            v-if="role.slug === 'owner'"
                            class="shrink-0 rounded-full bg-pos-primary-surface/60 px-2.5 py-0.5 text-[10px] font-semibold text-pos-primary dark:bg-pos-primary/30 dark:text-pos-secondary"
                        >
                            Akses Penuh
                        </span>

                        <div v-else class="flex shrink-0 items-center gap-1">
                            <button
                                type="button"
                                class="rounded-md p-1 text-pos-primary hover:bg-pos-primary-surface/40 dark:text-pos-secondary"
                                :aria-label="`Edit role ${role.name}`"
                                @click="openEditRole(role)"
                            >
                                <Pencil class="size-3.5" />
                            </button>
                            <button
                                v-if="!systemRoles.includes(role.slug)"
                                type="button"
                                class="rounded-md p-1 text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                                :aria-label="`Hapus role ${role.name}`"
                                @click="handleDeleteRole(role)"
                            >
                                <Trash2 class="size-3.5" />
                            </button>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <label
                            v-for="perm in permissions"
                            :key="perm.slug"
                            :class="[
                                'flex items-center gap-2.5 text-xs',
                                role.slug === 'owner'
                                    ? 'cursor-not-allowed opacity-70'
                                    : 'cursor-pointer',
                            ]"
                        >
                            <input
                                type="checkbox"
                                :disabled="role.slug === 'owner'"
                                :checked="
                                    role.slug === 'owner' ||
                                    (roleSelections[role.id] ?? []).includes(
                                        perm.slug,
                                    )
                                "
                                class="size-4 rounded border-neutral-40 text-pos-primary focus:ring-pos-primary"
                                @change="togglePermission(role.id, perm.slug)"
                            />
                            <span class="text-neutral-80 dark:text-neutral-30">
                                {{ perm.name }}
                            </span>
                        </label>
                    </div>
                </div>

                <div
                    v-if="role.slug !== 'owner'"
                    class="mt-4 border-t border-neutral-30 pt-3 dark:border-neutral-80"
                >
                    <button
                        type="button"
                        class="h-9 w-full rounded-xl bg-pos-primary text-xs font-semibold text-neutral-10 shadow-pos-xs transition-colors hover:bg-pos-primary-hover"
                        @click="saveRolePermissions(role)"
                    >
                        Simpan Hak Akses {{ role.name }}
                    </button>
                </div>
            </div>
        </div>

        <SettingsRoleFormModal
            :open="roleModalOpen"
            :editing-role="editingRole"
            :permissions="permissions"
            @close="roleModalOpen = false"
            @save="handleSaveRole"
        />
    </div>
</template>
