<script setup lang="ts">
import { Building2, Database, Receipt, Store, Users } from '@lucide/vue';

export type PosSettingsTab = 'profil' | 'struk' | 'pengguna' | 'cabang' | 'data';

const activeTab = defineModel<PosSettingsTab>({ default: 'profil' });

const tabs: Array<{
    id: PosSettingsTab;
    label: string;
    icon: typeof Store;
}> = [
    { id: 'profil', label: 'Profil Toko', icon: Store },
    { id: 'struk', label: 'Struk & Pajak', icon: Receipt },
    { id: 'pengguna', label: 'Pengguna', icon: Users },
    { id: 'cabang', label: 'Cabang', icon: Building2 },
    { id: 'data', label: 'Data', icon: Database },
];
</script>

<template>
    <div class="flex items-center gap-2 overflow-x-auto pb-1">
        <button
            v-for="tab in tabs"
            :key="tab.id"
            type="button"
            :class="[
                'inline-flex shrink-0 items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-medium transition-colors sm:text-sm',
                activeTab === tab.id
                    ? 'bg-pos-primary-surface/55 text-pos-primary dark:bg-pos-primary/30 dark:text-neutral-10'
                    : 'text-neutral-80 hover:bg-neutral-20 hover:text-neutral-100 dark:text-neutral-40 dark:hover:bg-neutral-90 dark:hover:text-neutral-10',
            ]"
            @click="activeTab = tab.id"
        >
            <component
                :is="tab.icon"
                :class="[
                    'size-4 shrink-0',
                    activeTab === tab.id
                        ? 'text-pos-primary dark:text-pos-secondary'
                        : 'text-neutral-70 dark:text-neutral-50',
                ]"
            />
            <span>{{ tab.label }}</span>
        </button>
    </div>
</template>
