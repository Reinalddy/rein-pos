<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff, LoaderCircle, ShoppingCart } from '@lucide/vue';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { home } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post(store().url, {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <div class="flex flex-col justify-center p-6 sm:p-10">
        <!-- Brand Logo -->
        <Link :href="home().url" class="mb-8 inline-flex items-center gap-2.5">
            <div
                class="flex size-9 items-center justify-center rounded-full bg-pos-primary text-neutral-10 shadow-pos-sm"
            >
                <ShoppingCart class="size-4" />
            </div>
            <span
                class="text-base font-bold text-pos-primary dark:text-pos-secondary"
            >
                Thovalea POS
            </span>
        </Link>

        <!-- Heading -->
        <div class="mb-6">
            <h1
                class="text-2xl font-bold text-neutral-100 sm:text-3xl dark:text-neutral-10"
            >
                Login
            </h1>
            <p class="mt-1.5 text-xs text-neutral-70 sm:text-sm dark:text-neutral-40">
                Masuk untuk mengakses sistem kasir & inventori toko Anda
            </p>
        </div>

        <!-- Status Alert -->
        <div
            v-if="status"
            class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-medium text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-400"
        >
            {{ status }}
        </div>

        <!-- Form -->
        <form class="space-y-4" @submit.prevent="submit">
            <!-- Email -->
            <div>
                <label
                    for="email"
                    class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Email
                </label>
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="kasir@sumberrezeki.id"
                    class="h-11 w-full rounded-xl border border-neutral-40 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs transition-all placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-10"
                />
                <InputError class="mt-1" :message="form.errors.email" />
            </div>

            <!-- Password -->
            <div>
                <label
                    for="password"
                    class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Password
                </label>
                <div class="relative">
                    <input
                        id="password"
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="h-11 w-full rounded-xl border border-neutral-40 bg-neutral-10 pr-10 pl-3.5 text-sm text-neutral-100 shadow-pos-xs transition-all placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-10"
                    />
                    <button
                        type="button"
                        class="absolute top-1/2 right-3 -translate-y-1/2 rounded-md p-1 text-neutral-60 hover:text-neutral-90 dark:hover:text-neutral-20"
                        :aria-label="
                            showPassword
                                ? 'Sembunyikan password'
                                : 'Lihat password'
                        "
                        @click="showPassword = !showPassword"
                    >
                        <EyeOff v-if="showPassword" class="size-4" />
                        <Eye v-else class="size-4" />
                    </button>
                </div>
                <InputError class="mt-1" :message="form.errors.password" />
            </div>

            <!-- Remember & Forgot Password -->
            <div class="flex items-center justify-between gap-2 pt-0.5">
                <label
                    for="remember"
                    class="flex cursor-pointer items-center gap-2 text-xs text-neutral-80 dark:text-neutral-30"
                >
                    <input
                        id="remember"
                        v-model="form.remember"
                        type="checkbox"
                        class="size-4 rounded border-neutral-40 text-pos-primary focus:ring-pos-primary"
                    />
                    <span>Ingat saya</span>
                </label>

                <Link
                    v-if="canResetPassword"
                    :href="request().url"
                    class="text-xs font-medium text-red-500 transition-colors hover:text-red-600 dark:text-red-400"
                >
                    Lupa password?
                </Link>
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                :disabled="form.processing"
                class="mt-2 flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-pos-primary text-sm font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover active:bg-pos-primary-pressed disabled:cursor-not-allowed disabled:opacity-60"
            >
                <LoaderCircle
                    v-if="form.processing"
                    class="size-4 animate-spin"
                />
                <span>Login</span>
            </button>
        </form>

        <!-- Admin-managed account note -->
        <p class="mt-6 text-center text-xs text-neutral-60">
            Belum punya akun? Hubungi
            <span class="font-semibold text-pos-primary dark:text-pos-secondary">
                Owner / Admin
            </span>
            toko Anda.
        </p>
    </div>
</template>
