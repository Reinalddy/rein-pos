<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ShieldCheck } from '@lucide/vue';
import { reactive, watch } from 'vue';
import { toast } from 'vue-sonner';
import type {
    PermissionItem,
    RoleWithPermissions,
} from '@/pages/Pengaturan.vue';

const props = defineProps<{
    roles: RoleWithPermissions[];
    permissions: PermissionItem[];
}>();

const roleSelections = reactive<Record<number, string[]>>({});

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

function saveRole(role: RoleWithPermissions) {
    router.put(
        `/pengaturan/roles/${role.id}/permissions`,
        { permissions: roleSelections[role.id] ?? [] },
        {
            preserveScroll: true,
            onSuccess: () =>
                toast.success(`Permission role ${role.name} berhasil disimpan.`),
            onError: (errors) =>
                toast.error(
                    Object.values(errors)[0] ||
                        'Gagal menyimpan permission role.',
                ),
        },
    );
}
</script>

<template>
    <div
        class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
    >
        <div class="mb-4 flex items-center gap-2">
            <ShieldCheck class="size-5 text-pos-primary dark:text-pos-secondary" />
            <div>
                <h2
                    class="text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10"
                >
                    Hak Akses Role (RBAC)
                </h2>
                <p class="text-xs text-neutral-60">
                    Atur menu dan fitur yang dapat diakses oleh masing-masing
                    role
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
            <div
                v-for="role in roles"
                :key="role.id"
                class="flex flex-col justify-between rounded-xl border border-neutral-30 bg-neutral-10 p-4 dark:border-neutral-80 dark:bg-neutral-100"
            >
                <div>
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <h3
                            class="text-sm font-bold text-neutral-100 dark:text-neutral-10"
                        >
                            {{ role.name }}
                        </h3>
                        <span
                            v-if="role.slug === 'owner'"
                            class="rounded-full bg-pos-primary-surface/60 px-2.5 py-0.5 text-[10px] font-semibold text-pos-primary dark:bg-pos-primary/30 dark:text-pos-secondary"
                        >
                            Akses Penuh
                        </span>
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

                <div v-if="role.slug !== 'owner'" class="mt-4 pt-3 border-t border-neutral-30 dark:border-neutral-80">
                    <button
                        type="button"
                        class="h-9 w-full rounded-xl bg-pos-primary text-xs font-semibold text-neutral-10 shadow-pos-xs transition-colors hover:bg-pos-primary-hover"
                        @click="saveRole(role)"
                    >
                        Simpan Hak Akses {{ role.name }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
