<script setup lang="ts">
import { Banknote, CreditCard, QrCode } from '@lucide/vue';
import type { PaymentMethod } from '@/types/pos';

const selected = defineModel<PaymentMethod>({ default: 'tunai' });

const methods: Array<{
    id: PaymentMethod;
    label: string;
    icon: typeof Banknote;
}> = [
    { id: 'tunai', label: 'Tunai', icon: Banknote },
    { id: 'qris', label: 'QRIS', icon: QrCode },
    { id: 'debit', label: 'Debit', icon: CreditCard },
];
</script>

<template>
    <div
        class="rounded-xl border border-neutral-30 bg-pos-primary-surface/25 p-3 dark:border-neutral-80 dark:bg-neutral-90"
    >
        <p class="mb-2 text-[11px] font-medium text-neutral-70 dark:text-neutral-50">
            Metode pembayaran:
        </p>
        <div class="grid grid-cols-3 gap-2">
            <button
                v-for="method in methods"
                :key="method.id"
                type="button"
                :class="[
                    'flex items-center justify-center gap-1.5 rounded-lg border px-2 py-2 text-xs font-medium transition-all',
                    selected === method.id
                        ? 'border-pos-primary bg-neutral-10 text-pos-primary shadow-pos-xs dark:bg-neutral-100 dark:text-pos-secondary'
                        : 'border-neutral-30 bg-neutral-10/70 text-neutral-70 hover:border-pos-primary-border hover:text-pos-primary dark:border-neutral-80 dark:bg-neutral-100/50 dark:text-neutral-40',
                ]"
                @click="selected = method.id"
            >
                <component :is="method.icon" class="size-3.5 shrink-0" />
                <span class="truncate">{{ method.label }}</span>
            </button>
        </div>
    </div>
</template>
