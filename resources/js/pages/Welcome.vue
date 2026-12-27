<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import LandingClients from '@/components/landing/LandingClients.vue';
import LandingCtaFooter from '@/components/landing/LandingCtaFooter.vue';
import LandingFeatures from '@/components/landing/LandingFeatures.vue';
import LandingHero from '@/components/landing/LandingHero.vue';
import LandingHighlights from '@/components/landing/LandingHighlights.vue';
import LandingNavbar from '@/components/landing/LandingNavbar.vue';
import LandingStats from '@/components/landing/LandingStats.vue';
</script>

<template>
    <Head title="Thovalea POS — Sistem Kasir & Inventori Modern" />

    <div
        class="min-h-dvh bg-neutral-10 text-neutral-100 antialiased dark:bg-neutral-100 dark:text-neutral-10"
    >
        <LandingNavbar />
        <main>
            <LandingHero />
            <LandingClients />
            <LandingFeatures />
            <LandingStats />
            <LandingHighlights />
        </main>
        <LandingCtaFooter />
    </div>
</template>
