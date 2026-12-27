<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import SettingsBranchesPanel from '@/components/pos/settings/SettingsBranchesPanel.vue';
import SettingsDataPanel from '@/components/pos/settings/SettingsDataPanel.vue';
import SettingsReceiptTaxForm from '@/components/pos/settings/SettingsReceiptTaxForm.vue';
import SettingsStoreProfileForm from '@/components/pos/settings/SettingsStoreProfileForm.vue';
import SettingsTabs, {
    type PosSettingsTab,
} from '@/components/pos/settings/SettingsTabs.vue';
import SettingsUsersPanel from '@/components/pos/settings/SettingsUsersPanel.vue';
import PosLayout from '@/layouts/PosLayout.vue';

export interface StoreSettingProps {
    storeName: string;
    address: string;
    phone: string;
    whatsapp: string;
    npwp: string;
    logoPath: string | null;
    taxEnabled: boolean;
    maxDiscountPercent: number;
    priceRounding: string;
    invoiceFormat: string;
    sequenceReset: string;
    paperSize: string;
    printerMarginMm: number;
    autoPrint: boolean;
}

export interface StoreUserItem {
    id: number;
    name: string;
    email: string;
    roleId: number | null;
    role: string;
    roleSlug: string;
    branchId: number | null;
    branch: string;
    isActive: boolean;
    status: string;
}

export interface RoleWithPermissions {
    id: number;
    name: string;
    slug: string;
    description: string;
    permissionSlugs: string[];
}

export interface PermissionItem {
    id: number;
    name: string;
    slug: string;
    group: string;
}

export interface BranchOption {
    id: number;
    code: string;
    name: string;
    address?: string;
    phone?: string;
    whatsapp?: string;
    isActive?: boolean;
    status?: string;
    usersCount?: number;
    transactionsCount?: number;
}

const props = defineProps<{
    setting: StoreSettingProps;
    users: StoreUserItem[];
    roles: RoleWithPermissions[];
    permissions: PermissionItem[];
    branches: BranchOption[];
}>();

const activeTab = ref<PosSettingsTab>('profil');
</script>

<template>
    <Head title="Pengaturan Toko" />

    <PosLayout
        title="Pengaturan Toko"
        store-name="Konfigurasi sistem dan preferensi toko"
        active-menu="pengaturan"
    >
        <section class="flex-1 overflow-y-auto p-4 sm:p-6">
            <div class="mx-auto flex w-full max-w-[1440px] flex-col gap-4">
                <div
                    class="space-y-4 rounded-2xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-sm sm:p-6 dark:border-neutral-80 dark:bg-neutral-100"
                >
                    <SettingsTabs v-model="activeTab" />

                    <SettingsStoreProfileForm
                        v-if="activeTab === 'profil'"
                        :setting="props.setting"
                    />
                    <SettingsReceiptTaxForm
                        v-else-if="activeTab === 'struk'"
                        :setting="props.setting"
                    />
                    <SettingsUsersPanel
                        v-else-if="activeTab === 'pengguna'"
                        :users="props.users"
                        :roles="props.roles"
                        :permissions="props.permissions"
                        :branches="props.branches"
                    />
                    <SettingsBranchesPanel
                        v-else-if="activeTab === 'cabang'"
                        :branches="props.branches"
                    />
                    <SettingsDataPanel v-else />
                </div>
            </div>
        </section>
    </PosLayout>
</template>
