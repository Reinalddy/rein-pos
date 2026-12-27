<script setup lang="ts">
import { ref } from 'vue';
import { Toaster } from 'vue-sonner';
import PosHeader from '@/components/pos/PosHeader.vue';
import PosSidebar from '@/components/pos/PosSidebar.vue';

withDefaults(
    defineProps<{
        title?: string;
        storeName?: string;
        activeMenu?: string;
        cartCount?: number;
        showCartTrigger?: boolean;
    }>(),
    {
        title: 'Kasir',
        storeName: 'Toko Sumber Rezeki',
        activeMenu: 'kasir',
        cartCount: 0,
        showCartTrigger: false,
    },
);

const emit = defineEmits<{
    (e: 'open-mobile-cart'): void;
    (e: 'select-menu', id: string): void;
}>();

const sidebarCollapsed = ref(false);
const mobileMenuOpen = ref(false);
</script>

<template>
    <div
        class="flex h-dvh w-full overflow-hidden bg-neutral-20 text-neutral-100 dark:bg-neutral-100 dark:text-neutral-10"
    >
        <PosSidebar
            :active-menu="activeMenu"
            :collapsed="sidebarCollapsed"
            :mobile-open="mobileMenuOpen"
            @toggle-collapse="sidebarCollapsed = !sidebarCollapsed"
            @close-mobile="mobileMenuOpen = false"
            @select-menu="(id) => emit('select-menu', id)"
        />

        <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
            <PosHeader
                :title="title"
                :store-name="storeName"
                :cart-count="cartCount"
                :show-cart-trigger="showCartTrigger"
                @open-mobile-menu="mobileMenuOpen = true"
                @open-mobile-cart="emit('open-mobile-cart')"
            />

            <main class="flex min-h-0 flex-1 overflow-hidden">
                <slot />
            </main>
        </div>

        <Toaster position="top-right" rich-colors close-button />
    </div>
</template>
