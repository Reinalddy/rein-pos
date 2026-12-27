<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Menu, ShoppingCart, X } from '@lucide/vue';
import { ref } from 'vue';
import { dashboard, login } from '@/routes';

const mobileOpen = ref(false);

const navLinks = [
    { label: 'Beranda', href: '#beranda' },
    { label: 'Fitur', href: '#fitur' },
    { label: 'Statistik', href: '#statistik' },
    { label: 'Keunggulan', href: '#keunggulan' },
];
</script>

<template>
    <header
        class="sticky top-0 z-40 border-b border-neutral-30 bg-neutral-10/95 backdrop-blur-xs dark:border-neutral-80 dark:bg-neutral-100/95"
    >
        <div
            class="mx-auto flex h-[72px] max-w-6xl items-center justify-between gap-4 px-4 sm:px-6"
        >
            <!-- Brand -->
            <a href="#beranda" class="flex items-center gap-2.5">
                <div
                    class="flex size-9 items-center justify-center rounded-full bg-pos-primary text-neutral-10 shadow-pos-sm"
                >
                    <ShoppingCart class="size-4" />
                </div>
                <div>
                    <p
                        class="text-base leading-tight font-bold text-pos-primary dark:text-pos-secondary"
                    >
                        Thovalea POS
                    </p>
                    <p class="text-[11px] leading-tight text-neutral-60">
                        Sistem Kasir Modern
                    </p>
                </div>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden items-center gap-7 md:flex">
                <a
                    v-for="item in navLinks"
                    :key="item.label"
                    :href="item.href"
                    class="text-sm font-medium text-neutral-80 transition-colors hover:text-pos-primary dark:text-neutral-30 dark:hover:text-pos-secondary"
                >
                    {{ item.label }}
                </a>
            </nav>

            <!-- Desktop Actions -->
            <div class="hidden items-center gap-3 md:flex">
                <Link
                    :href="login().url"
                    class="rounded-xl px-4 py-2 text-sm font-semibold text-pos-primary transition-colors hover:bg-pos-primary-surface/40 dark:text-pos-secondary"
                >
                    Masuk
                </Link>
                <Link
                    :href="dashboard().url"
                    class="inline-flex h-10 items-center gap-2 rounded-xl bg-pos-primary px-4 text-sm font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover"
                >
                    <span>Coba Kasir</span>
                    <ArrowRight class="size-4" />
                </Link>
            </div>

            <!-- Mobile Hamburger -->
            <button
                type="button"
                class="flex size-10 items-center justify-center rounded-xl border border-neutral-30 text-neutral-80 md:hidden dark:border-neutral-80 dark:text-neutral-30"
                aria-label="Toggle menu"
                @click="mobileOpen = !mobileOpen"
            >
                <X v-if="mobileOpen" class="size-5" />
                <Menu v-else class="size-5" />
            </button>
        </div>

        <!-- Mobile Menu -->
        <div
            v-if="mobileOpen"
            class="border-t border-neutral-30 bg-neutral-10 px-4 py-4 md:hidden dark:border-neutral-80 dark:bg-neutral-100"
        >
            <nav class="flex flex-col space-y-2">
                <a
                    v-for="item in navLinks"
                    :key="item.label"
                    :href="item.href"
                    class="rounded-xl px-3 py-2 text-sm font-medium text-neutral-80 hover:bg-neutral-20 dark:text-neutral-30 dark:hover:bg-neutral-90"
                    @click="mobileOpen = false"
                >
                    {{ item.label }}
                </a>
                <div class="flex flex-col gap-2 pt-3">
                    <Link
                        :href="login().url"
                        class="flex h-10 items-center justify-center rounded-xl border border-pos-primary-border text-sm font-semibold text-pos-primary dark:text-pos-secondary"
                    >
                        Masuk
                    </Link>
                    <Link
                        :href="dashboard().url"
                        class="flex h-10 items-center justify-center gap-2 rounded-xl bg-pos-primary text-sm font-semibold text-neutral-10"
                    >
                        <span>Coba Kasir</span>
                        <ArrowRight class="size-4" />
                    </Link>
                </div>
            </nav>
        </div>
    </header>
</template>
