<script setup lang="ts">
import { reactive, watch } from 'vue';
import PosModal from '@/components/pos/ui/PosModal.vue';
import type {
    PermissionItem,
    RoleWithPermissions,
} from '@/pages/Pengaturan.vue';

const props = defineProps<{
    open: boolean;
    editingRole: RoleWithPermissions | null;
    permissions: PermissionItem[];
}>();

const emit = defineEmits<{
    (e: 'close'): void;
    (
        e: 'save',
        payload: { name: string; description: string; permissions: string[] },
    ): void;
}>();

const form = reactive({
    name: '',
    description: '',
    permissions: [] as string[],
});

watch(
    () => [props.open, props.editingRole] as const,
    ([isOpen, role]) => {
        if (!isOpen) return;
        if (role) {
            form.name = role.name;
            form.description = role.description;
            form.permissions = [...role.permissionSlugs];
        } else {
            form.name = '';
            form.description = '';
            form.permissions = ['pos.access'];
        }
    },
);

function togglePerm(slug: string) {
    if (form.permissions.includes(slug)) {
        form.permissions = form.permissions.filter((s) => s !== slug);
    } else {
        form.permissions = [...form.permissions, slug];
    }
}

function handleSubmit() {
    if (!form.name.trim()) return;
    emit('save', {
        name: form.name.trim(),
        description: form.description.trim(),
        permissions: [...form.permissions],
    });
}
</script>

<template>
    <PosModal
        :open="open"
        :title="editingRole ? 'Edit Role' : 'Tambah Role Baru'"
        @close="emit('close')"
    >
        <form
            id="rbac-role-form"
            class="space-y-4"
            @submit.prevent="handleSubmit"
        >
            <div>
                <label
                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Nama Role <span class="text-red-500">*</span>
                </label>
                <input
                    v-model="form.name"
                    type="text"
                    required
                    placeholder="Contoh: Supervisor, Gudang, Keuangan"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                />
            </div>

            <div>
                <label
                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Deskripsi (opsional)
                </label>
                <input
                    v-model="form.description"
                    type="text"
                    placeholder="Keterangan singkat tugas role ini"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                />
            </div>

            <div v-if="!editingRole" class="space-y-2">
                <p
                    class="text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Hak Akses Awal
                </p>
                <div
                    class="space-y-2 rounded-xl border border-neutral-30 p-3 dark:border-neutral-80"
                >
                    <label
                        v-for="perm in permissions"
                        :key="perm.slug"
                        class="flex cursor-pointer items-center gap-2.5 text-xs"
                    >
                        <input
                            type="checkbox"
                            :checked="form.permissions.includes(perm.slug)"
                            class="size-4 rounded border-neutral-40 text-pos-primary focus:ring-pos-primary"
                            @change="togglePerm(perm.slug)"
                        />
                        <span class="text-neutral-80 dark:text-neutral-30">
                            {{ perm.name }}
                        </span>
                    </label>
                </div>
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
                    form="rbac-role-form"
                    class="h-10 rounded-xl bg-pos-primary text-xs font-semibold text-neutral-10 shadow-pos-sm hover:bg-pos-primary-hover"
                >
                    Simpan
                </button>
            </div>
        </template>
    </PosModal>
</template>
