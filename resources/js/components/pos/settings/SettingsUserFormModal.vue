<script setup lang="ts">
import { reactive, watch } from 'vue';
import PosModal from '@/components/pos/ui/PosModal.vue';
import PosSwitch from '@/components/pos/ui/PosSwitch.vue';
import type {
    BranchOption,
    RoleWithPermissions,
    StoreUserItem,
} from '@/pages/Pengaturan.vue';

const props = defineProps<{
    open: boolean;
    editingUser: StoreUserItem | null;
    roles: RoleWithPermissions[];
    branches: BranchOption[];
}>();

const emit = defineEmits<{
    (e: 'close'): void;
    (
        e: 'save',
        payload: {
            name: string;
            email: string;
            password: string;
            roleId: number;
            branchId: number | null;
            isActive: boolean;
        },
    ): void;
}>();

const form = reactive({
    name: '',
    email: '',
    password: '',
    roleId: 3,
    branchId: null as number | null,
    isActive: true,
});

watch(
    () => [props.open, props.editingUser] as const,
    ([isOpen, user]) => {
        if (!isOpen) return;
        if (user) {
            form.name = user.name;
            form.email = user.email;
            form.password = '';
            form.roleId = user.roleId ?? props.roles[0]?.id ?? 1;
            form.branchId = user.branchId;
            form.isActive = user.isActive;
        } else {
            const kasirRole = props.roles.find((r) => r.slug === 'kasir');
            form.name = '';
            form.email = '';
            form.password = '';
            form.roleId = kasirRole?.id ?? props.roles[0]?.id ?? 1;
            form.branchId = props.branches[0]?.id ?? null;
            form.isActive = true;
        }
    },
);

function handleSubmit() {
    if (!form.name.trim() || !form.email.trim()) return;
    emit('save', { ...form });
}
</script>

<template>
    <PosModal
        :open="open"
        :title="editingUser ? 'Edit Pengguna' : 'Tambah Pengguna Baru'"
        @close="emit('close')"
    >
        <form
            id="rbac-user-form"
            class="space-y-4"
            @submit.prevent="handleSubmit"
        >
            <div>
                <label class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                    Nama lengkap <span class="text-red-500">*</span>
                </label>
                <input
                    v-model="form.name"
                    type="text"
                    required
                    placeholder="Contoh: Budi Santoso"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                />
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                    Email <span class="text-red-500">*</span>
                </label>
                <input
                    v-model="form.email"
                    type="email"
                    required
                    placeholder="budi@sumberrezeki.id"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                />
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                    Password
                    <span v-if="!editingUser" class="text-red-500">*</span>
                    <span v-else class="text-neutral-60">(kosongkan jika tidak diubah)</span>
                </label>
                <input
                    v-model="form.password"
                    type="password"
                    :required="!editingUser"
                    minlength="6"
                    placeholder="Minimal 6 karakter"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                />
            </div>

            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                        Role <span class="text-red-500">*</span>
                    </label>
                    <select
                        v-model="form.roleId"
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                    >
                        <option
                            v-for="role in roles"
                            :key="role.id"
                            :value="role.id"
                        >
                            {{ role.name }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                        Penempatan Cabang
                    </label>
                    <select
                        v-model="form.branchId"
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                    >
                        <option :value="null">Semua Cabang (Owner)</option>
                        <option
                            v-for="branch in branches"
                            :key="branch.id"
                            :value="branch.id"
                        >
                            {{ branch.name }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-between rounded-xl border border-neutral-30 px-3.5 py-2.5 dark:border-neutral-80">
                <span class="text-xs font-medium text-neutral-90 dark:text-neutral-20">
                    Status Aktif
                </span>
                <PosSwitch v-model="form.isActive" label="Status aktif" />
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
                    form="rbac-user-form"
                    class="h-10 rounded-xl bg-pos-primary text-xs font-semibold text-neutral-10 shadow-pos-sm hover:bg-pos-primary-hover"
                >
                    Simpan
                </button>
            </div>
        </template>
    </PosModal>
</template>
