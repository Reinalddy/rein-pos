<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';
import { toast } from 'vue-sonner';
import PosImageUpload from '@/components/pos/ui/PosImageUpload.vue';
import type { StoreSettingProps } from '@/pages/Pengaturan.vue';

const props = defineProps<{
    setting: StoreSettingProps;
}>();

const form = reactive({
    storeName: props.setting.storeName,
    address: props.setting.address,
    phone: props.setting.phone,
    whatsapp: props.setting.whatsapp,
    npwp: props.setting.npwp,
});

const logoPreview = ref<string | null>(props.setting.logoPath);

const isFormValid = computed(
    () =>
        form.storeName.trim().length > 0 &&
        form.address.trim().length > 0 &&
        form.phone.trim().length > 0 &&
        form.whatsapp.trim().length > 0,
);

function handleSubmit() {
    if (!isFormValid.value) return;
    router.put(
        '/pengaturan/profile',
        { ...form, logoPath: logoPreview.value },
        {
            preserveScroll: true,
            onSuccess: () => toast.success('Profil toko berhasil disimpan.'),
            onError: (errors) =>
                toast.error(
                    Object.values(errors)[0] || 'Gagal menyimpan profil toko.',
                ),
        },
    );
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="handleSubmit">
        <div
            class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
        >
            <h2
                class="mb-5 text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10"
            >
                Informasi Toko
            </h2>

            <div class="max-w-xl space-y-4">
                <div>
                    <label
                        for="store-name"
                        class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                    >
                        Nama toko <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="store-name"
                        v-model="form.storeName"
                        type="text"
                        placeholder="Contoh: Sumber Rezeki 5"
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                    />
                </div>

                <div>
                    <label
                        for="store-address"
                        class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                    >
                        Alamat lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="store-address"
                        v-model="form.address"
                        rows="4"
                        placeholder="Contoh: Jl. Merdeka Kendala, KM.14.C"
                        class="w-full rounded-xl border border-neutral-30 bg-neutral-10 p-3.5 text-sm text-neutral-100 shadow-pos-xs placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                    />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label
                            for="store-phone"
                            class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                        >
                            Nomor telepon <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="store-phone"
                            v-model="form.phone"
                            type="tel"
                            placeholder="+62"
                            class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                        />
                    </div>

                    <div>
                        <label
                            for="store-whatsapp"
                            class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                        >
                            Nomor WhatsApp <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="store-whatsapp"
                            v-model="form.whatsapp"
                            type="tel"
                            placeholder="+62"
                            class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                        />
                    </div>
                </div>

                <div>
                    <label
                        for="store-npwp"
                        class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                    >
                        NPWP (opsional)
                    </label>
                    <input
                        id="store-npwp"
                        v-model="form.npwp"
                        type="text"
                        placeholder="Contoh: 01.000.000.000"
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm text-neutral-100 shadow-pos-xs placeholder:text-neutral-50 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-10"
                    />
                </div>

                <PosImageUpload
                    v-model="logoPreview"
                    label="Logo toko (opsional)"
                    accept=".jpg,.jpeg,.png,.svg"
                    size-class="size-28"
                    :hints="[
                        'Format: JPG, PNG, atau SVG',
                        'Ukuran maksimal: 2MB',
                    ]"
                />
            </div>
        </div>

        <div>
            <button
                type="submit"
                :disabled="!isFormValid"
                class="inline-flex h-10 items-center justify-center rounded-xl bg-pos-primary px-5 text-xs font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover active:bg-pos-primary-pressed disabled:cursor-not-allowed disabled:bg-neutral-40 disabled:text-neutral-10 sm:text-sm dark:disabled:bg-neutral-80 dark:disabled:text-neutral-60"
            >
                Simpan Perubahan
            </button>
        </div>
    </form>
</template>
