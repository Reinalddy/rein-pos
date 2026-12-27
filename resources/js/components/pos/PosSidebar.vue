<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    BarChart3,
    ChevronsLeft,
    ChevronsRight,
    History,
    LogOut,
    Moon,
    Package,
    Settings,
    ShoppingCart,
    Sun,
    Wallet,
    X,
} from '@lucide/vue';
import { computed } from 'vue';
import { useAppearance } from '@/composables/useAppearance';
import { dashboard, logout } from '@/routes';

const props = withDefaults(
    defineProps<{
        activeMenu?: string;
        collapsed?: boolean;
        mobileOpen?: boolean;
    }>(),
    {
        activeMenu: 'kasir',
        collapsed: false,
        mobileOpen: false,
    },
);

const emit = defineEmits<{
    (e: 'toggle-collapse'): void;
    (e: 'close-mobile'): void;
    (e: 'select-menu', id: string): void;
}>();

const { resolvedAppearance, updateAppearance } = useAppearance();
const isDark = computed(() => resolvedAppearance.value === 'dark');

function toggleTheme() {
    updateAppearance(isDark.value ? 'light' : 'dark');
}

function handleLogout() {
    router.post(logout().url);
}

const page = usePage();
const userPermissions = computed<string[]>(() => {
    const auth = page.props.auth as { permissions?: string[] } | undefined;
    return auth?.permissions ?? [];
});

const allMenuItems = [
    { id: 'kasir', label: 'Kasir', icon: ShoppingCart, href: dashboard().url, permission: 'pos.access' },
    { id: 'barang', label: 'Barang & Stok', icon: Package, href: '/barang-stok', permission: 'inventory.manage' },
    { id: 'riwayat', label: 'Riwayat Transaksi', icon: History, href: '/riwayat-transaksi', permission: 'transactions.view' },
    { id: 'laporan', label: 'Laporan', icon: BarChart3, href: '/laporan', permission: 'reports.view' },
    { id: 'pengeluaran', label: 'Pengeluaran', icon: Wallet, href: '/pengeluaran', permission: 'expenses.manage' },
    { id: 'pengaturan', label: 'Pengaturan', icon: Settings, href: '/pengaturan', permission: 'settings.manage' },
];

const menuItems = computed(() =>
    allMenuItems.filter((item) =>
        userPermissions.value.includes(item.permission),
    ),
);

function handleNavClick(item: (typeof allMenuItems)[number], event: MouseEvent) {
    if (item.href === '#') {
        event.preventDefault();
    }
    emit('select-menu', item.id);
    emit('close-mobile');
}
</script>

<template>
    <!-- Mobile backdrop -->
    <Transition
        enter-active-class="transition-opacity duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="mobileOpen"
            class="fixed inset-0 z-40 bg-neutral-100/40 backdrop-blur-[1px] lg:hidden"
            @click="emit('close-mobile')"
        />
    </Transition>

    <!-- Sidebar -->
    <aside
        :class="[
            'fixed inset-y-0 left-0 z-50 flex flex-col border-r border-neutral-30 bg-neutral-10 transition-all duration-200 ease-in-out dark:border-neutral-80 dark:bg-neutral-100',
            'lg:static lg:translate-x-0',
            mobileOpen ? 'translate-x-0 shadow-pos-lg' : '-translate-x-full',
            collapsed ? 'w-[260px] lg:w-[80px]' : 'w-[260px]',
        ]"
    >
        <!-- Brand Header -->
        <div
            class="flex h-[72px] shrink-0 items-center justify-between border-b border-neutral-30 px-4 dark:border-neutral-80"
        >
            <div class="flex min-w-0 items-center gap-3">
                <div
                    class="flex size-10 shrink-0 items-center justify-center rounded-full bg-pos-primary text-neutral-10 shadow-pos-sm"
                >
                    <ShoppingCart class="size-5" />
                </div>
                <div
                    v-if="!collapsed"
                    class="min-w-0 truncate lg:block"
                >
                    <p
                        class="truncate text-base leading-tight font-bold text-pos-primary dark:text-pos-secondary"
                    >
                        Pos System
                    </p>
                    <p class="truncate text-xs text-neutral-70 dark:text-neutral-50">
                        Sistem kasir
                    </p>
                </div>
            </div>

            <!-- Desktop collapse toggle -->
            <button
                type="button"
                class="hidden size-8 shrink-0 items-center justify-center rounded-lg text-neutral-70 transition-colors hover:bg-neutral-20 hover:text-neutral-100 lg:flex dark:text-neutral-50 dark:hover:bg-neutral-90 dark:hover:text-neutral-10"
                :aria-label="collapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"
                @click="emit('toggle-collapse')"
            >
                <ChevronsRight v-if="collapsed" class="size-4" />
                <ChevronsLeft v-else class="size-4" />
            </button>

            <!-- Mobile close button -->
            <button
                type="button"
                class="flex size-8 shrink-0 items-center justify-center rounded-lg text-neutral-70 transition-colors hover:bg-neutral-20 lg:hidden dark:text-neutral-50 dark:hover:bg-neutral-90"
                aria-label="Tutup menu"
                @click="emit('close-mobile')"
            >
                <X class="size-5" />
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 space-y-1.5 overflow-y-auto px-3 py-5">
            <component
                :is="item.href === '#' ? 'a' : Link"
                v-for="item in menuItems"
                :key="item.id"
                :href="item.href"
                :title="collapsed ? item.label : undefined"
                :class="[
                    'group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                    collapsed ? 'lg:justify-center lg:px-0' : '',
                    activeMenu === item.id
                        ? 'bg-pos-primary-surface/55 text-pos-primary dark:bg-pos-primary/30 dark:text-neutral-10'
                        : 'text-neutral-80 hover:bg-neutral-20 hover:text-neutral-100 dark:text-neutral-40 dark:hover:bg-neutral-90 dark:hover:text-neutral-10',
                ]"
                @click="(e: MouseEvent) => handleNavClick(item, e)"
            >
                <component
                    :is="item.icon"
                    :class="[
                        'size-[18px] shrink-0 transition-colors',
                        activeMenu === item.id
                            ? 'text-pos-primary dark:text-pos-secondary'
                            : 'text-neutral-70 group-hover:text-neutral-100 dark:text-neutral-50 dark:group-hover:text-neutral-10',
                    ]"
                />
                <span :class="['truncate', collapsed ? 'lg:hidden' : '']">
                    {{ item.label }}
                </span>
            </component>
        </nav>

        <!-- Sidebar Footer -->
        <div
            class="shrink-0 space-y-1.5 border-t border-neutral-30 px-3 py-4 dark:border-neutral-80"
        >
            <button
                type="button"
                :title="collapsed ? 'Mode Tampilan' : undefined"
                :class="[
                    'flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-medium text-neutral-80 transition-colors hover:bg-neutral-20 dark:text-neutral-40 dark:hover:bg-neutral-90',
                    collapsed ? 'lg:justify-center lg:px-0' : '',
                ]"
                @click="toggleTheme"
            >
                <span class="flex items-center gap-3">
                    <Sun v-if="isDark" class="size-[18px] shrink-0 text-amber-500" />
                    <Moon v-else class="size-[18px] shrink-0 text-neutral-70 dark:text-neutral-50" />
                    <span :class="['truncate', collapsed ? 'lg:hidden' : '']">
                        Mode Tampilan
                    </span>
                </span>
                <span
                    v-if="!collapsed"
                    class="flex size-7 items-center justify-center rounded-full bg-neutral-20 text-neutral-80 dark:bg-neutral-90 dark:text-neutral-30"
                >
                    <Sun v-if="isDark" class="size-3.5" />
                    <Moon v-else class="size-3.5" />
                </span>
            </button>

            <button
                type="button"
                :title="collapsed ? 'Keluar' : undefined"
                :class="[
                    'flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30',
                    collapsed ? 'lg:justify-center lg:px-0' : '',
                ]"
                @click="handleLogout"
            >
                <LogOut class="size-[18px] shrink-0" />
                <span :class="['truncate', collapsed ? 'lg:hidden' : '']">
                    Keluar
                </span>
            </button>
        </div>
    </aside>
</template>
