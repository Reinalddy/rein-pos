<script setup lang="ts">
import { onUnmounted, ref } from 'vue';
import PosToastNotification from '@/components/pos/PosToastNotification.vue';
import SettingsDocumentNumberCard from '@/components/pos/settings/SettingsDocumentNumberCard.vue';
import SettingsPrinterCard from '@/components/pos/settings/SettingsPrinterCard.vue';
import SettingsTaxCard from '@/components/pos/settings/SettingsTaxCard.vue';

const toastVisible = ref(false);
const toastMessage = ref('');
let toastTimer: ReturnType<typeof setTimeout> | null = null;

function notify(message: string) {
    toastMessage.value = message;
    toastVisible.value = true;
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toastVisible.value = false;
    }, 2500);
}

onUnmounted(() => {
    if (toastTimer) clearTimeout(toastTimer);
});
</script>

<template>
    <div class="space-y-4">
        <SettingsTaxCard @saved="notify" />
        <SettingsDocumentNumberCard @saved="notify" />
        <SettingsPrinterCard
            @saved="notify"
            @test-print="notify('Mengirim halaman tes cetak ke printer...')"
        />

        <PosToastNotification :visible="toastVisible" :message="toastMessage" />
    </div>
</template>
