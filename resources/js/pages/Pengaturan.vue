<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import SettingsDataPanel from '@/components/pos/settings/SettingsDataPanel.vue';
import SettingsReceiptTaxForm from '@/components/pos/settings/SettingsReceiptTaxForm.vue';
import SettingsStoreProfileForm from '@/components/pos/settings/SettingsStoreProfileForm.vue';
import SettingsTabs, {
    type PosSettingsTab,
} from '@/components/pos/settings/SettingsTabs.vue';
import SettingsUsersPanel from '@/components/pos/settings/SettingsUsersPanel.vue';
import PosLayout from '@/layouts/PosLayout.vue';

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

                    <SettingsStoreProfileForm v-if="activeTab === 'profil'" />
                    <SettingsReceiptTaxForm
                        v-else-if="activeTab === 'struk'"
                    />
                    <SettingsUsersPanel
                        v-else-if="activeTab === 'pengguna'"
                    />
                    <SettingsDataPanel v-else />
                </div>
            </div>
        </section>
    </PosLayout>
</template>
