<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { Bell, Building2, Menu, ShoppingBag } from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { toast } from 'vue-sonner';
import { useInitials } from '@/composables/useInitials';

withDefaults(
    defineProps<{
        title?: string;
        storeName?: string;
        cartCount?: number;
        showCartTrigger?: boolean;
    }>(),
    {
        title: 'Kasir',
        storeName: 'Toko Sumber Rezeki',
        cartCount: 0,
        showCartTrigger: false,
    },
);

const emit = defineEmits<{
    (e: 'open-mobile-menu'): void;
    (e: 'open-mobile-cart'): void;
}>();

const page = usePage();
const { getInitials } = useInitials();

const userName = computed(() => {
    const user = (page.props.auth as { user?: { name?: string } } | undefined)?.user;
    return user?.name || 'Akbar Hidayat';
});

const userRoleName = computed(() => {
    const auth = page.props.auth as { roleName?: string } | undefined;
    return auth?.roleName || 'Kasir';
});

interface SharedBranch {
    id: number;
    code: string;
    name: string;
}

const canSwitchBranch = computed(() => {
    const auth = page.props.auth as { canSwitchBranch?: boolean } | undefined;
    return Boolean(auth?.canSwitchBranch);
});

const activeBranch = computed<SharedBranch | null>(() => {
    const auth = page.props.auth as { activeBranch?: SharedBranch | null } | undefined;
    return auth?.activeBranch ?? null;
});

const branches = computed<SharedBranch[]>(() => {
    const auth = page.props.auth as { branches?: SharedBranch[] } | undefined;
    return auth?.branches ?? [];
});

function handleBranchSwitch(event: Event) {
    const branchId = Number((event.target as HTMLSelectElement).value);
    if (!branchId || branchId === activeBranch.value?.id) return;

    router.post(
        '/branches/switch',
        { branch_id: branchId },
        {
            preserveScroll: true,
            onSuccess: () => toast.success('Cabang aktif berhasil diganti.'),
            onError: () => toast.error('Gagal berpindah cabang.'),
        },
    );
}

const userInitials = computed(() => getInitials(userName.value));

const currentTime = ref('');
let timer: ReturnType<typeof setInterval> | null = null;

function updateClock() {
    const now = new Date();
    const formatted = now.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false,
    });
    currentTime.value = `${formatted.replace(/\./g, ':')} WIB`;
}

onMounted(() => {
    updateClock();
    timer = setInterval(updateClock, 1000);
});

onUnmounted(() => {
    if (timer) {
        clearInterval(timer);
    }
});
</script>

<template>
    <header
        class="sticky top-0 z-30 flex h-[72px] shrink-0 items-center justify-between gap-3 border-b border-neutral-30 bg-neutral-10 px-4 sm:px-6 dark:border-neutral-80 dark:bg-neutral-100"
    >
        <!-- Left: Mobile Menu + Page Title -->
        <div class="flex min-w-0 items-center gap-3">
            <button
                type="button"
                class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-neutral-30 bg-neutral-10 text-neutral-80 transition-colors hover:bg-neutral-20 lg:hidden dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-30"
                aria-label="Buka navigasi"
                @click="emit('open-mobile-menu')"
            >
                <Menu class="size-5" />
            </button>

            <div class="min-w-0">
                <h1
                    class="truncate text-lg leading-tight font-bold text-neutral-100 sm:text-xl dark:text-neutral-10"
                >
                    {{ title }}
                </h1>
                <p class="truncate text-xs text-neutral-70 dark:text-neutral-50">
                    {{ storeName }}
                </p>
            </div>
        </div>

        <!-- Right: Branch Switcher, Notification, Clock, User Profile, Mobile Cart -->
        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            <!-- Branch Switcher (Owner) -->
            <div
                v-if="canSwitchBranch && branches.length > 0"
                class="relative hidden items-center md:flex"
            >
                <Building2
                    class="pointer-events-none absolute left-3 size-4 text-pos-primary dark:text-pos-secondary"
                />
                <select
                    :value="activeBranch?.id"
                    aria-label="Pilih cabang aktif"
                    class="h-10 max-w-[200px] truncate rounded-xl border border-pos-primary-border/70 bg-pos-primary-surface/25 pr-3 pl-9 text-xs font-semibold text-pos-primary shadow-pos-xs focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-pos-primary dark:bg-neutral-90 dark:text-pos-secondary"
                    @change="handleBranchSwitch"
                >
                    <option
                        v-for="branch in branches"
                        :key="branch.id"
                        :value="branch.id"
                    >
                        {{ branch.name }}
                    </option>
                </select>
            </div>

            <!-- Notification Bell -->
            <button
                type="button"
                class="relative flex size-10 items-center justify-center rounded-full border border-neutral-30 bg-neutral-10 text-neutral-80 shadow-pos-xs transition-colors hover:bg-neutral-20 dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-30 dark:hover:bg-neutral-80"
                aria-label="Notifikasi"
            >
                <Bell class="size-[18px]" />
            </button>

            <!-- Live Clock -->
            <div
                class="hidden flex-col items-center justify-center rounded-xl border border-neutral-30 bg-neutral-20/70 px-3.5 py-1.5 text-center sm:flex dark:border-neutral-80 dark:bg-neutral-90"
            >
                <span class="text-[11px] leading-tight font-medium text-neutral-70 dark:text-neutral-50">
                    Waktu
                </span>
                <span
                    class="font-mono text-xs leading-tight font-semibold text-neutral-90 tabular-nums dark:text-neutral-20"
                >
                    {{ currentTime }}
                </span>
            </div>

            <!-- User Profile Pill -->
            <div
                class="flex items-center gap-2.5 rounded-xl border border-neutral-30 bg-neutral-20/70 px-2.5 py-1.5 sm:px-3 dark:border-neutral-80 dark:bg-neutral-90"
            >
                <div
                    class="flex size-8 shrink-0 items-center justify-center rounded-full bg-pos-primary text-xs font-bold text-neutral-10"
                >
                    {{ userInitials }}
                </div>
                <div class="hidden min-w-0 sm:block">
                    <p
                        class="max-w-[130px] truncate text-xs leading-tight font-semibold text-neutral-100 dark:text-neutral-10"
                    >
                        {{ userName }}
                    </p>
                    <p class="text-[11px] leading-tight text-neutral-70 dark:text-neutral-50">
                        {{ userRoleName }}
                    </p>
                </div>
            </div>

            <!-- Mobile/Tablet Cart Trigger -->
            <button
                v-if="showCartTrigger"
                type="button"
                class="relative flex size-10 items-center justify-center rounded-xl bg-pos-primary text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover xl:hidden"
                aria-label="Buka ringkasan pembayaran"
                @click="emit('open-mobile-cart')"
            >
                <ShoppingBag class="size-5" />
                <span
                    v-if="cartCount > 0"
                    class="absolute -top-1.5 -right-1.5 flex min-w-5 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white"
                >
                    {{ cartCount }}
                </span>
            </button>
        </div>
    </header>
</template>
