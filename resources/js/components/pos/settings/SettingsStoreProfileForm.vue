<script setup lang="ts">
import { FileUp, X } from '@lucide/vue';
import { computed, reactive, ref } from 'vue';
import { toast } from 'vue-sonner';

const form = reactive({
    storeName: '',
    address: '',
    phone: '',
    whatsapp: '',
    npwp: '',
});

const logoPreview = ref<string | null>(null);
const fileInputRef = ref<HTMLInputElement | null>(null);

const isFormValid = computed(
    () =>
        form.storeName.trim().length > 0 &&
        form.address.trim().length > 0 &&
        form.phone.trim().length > 0 &&
        form.whatsapp.trim().length > 0,
);

function triggerUpload() {
    fileInputRef.value?.click();
}

function handleFileChange(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
        toast.error('Ukuran file maksimal 2MB.');
        input.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = () => {
        logoPreview.value = String(reader.result);
    };
    reader.readAsDataURL(file);
}

function removeLogo() {
    logoPreview.value = null;
    if (fileInputRef.value) {
        fileInputRef.value.value = '';
    }
}

function handleSubmit() {
    if (!isFormValid.value) return;
    toast.success('Profil toko berhasil disimpan.');
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="handleSubmit">
        <div
            class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
        >
            <h2 class="mb-5 text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10">
                Informasi Toko
            </h2>

            <div class="max-w-xl space-y-4">
                <!-- Nama toko -->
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

                <!-- Alamat lengkap -->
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

                <!-- Nomor telepon & WhatsApp -->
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

                <!-- NPWP -->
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

                <!-- Logo toko -->
                <div>
                    <span
                        class="mb-1.5 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                    >
                        Logo toko (opsional)
                    </span>

                    <div class="flex flex-wrap items-center gap-4">
                        <input
                            ref="fileInputRef"
                            type="file"
                            accept=".jpg,.jpeg,.png,.svg"
                            class="hidden"
                            @change="handleFileChange"
                        />

                        <div v-if="logoPreview" class="relative size-28">
                            <img
                                :src="logoPreview"
                                alt="Preview logo toko"
                                class="size-28 rounded-xl border border-neutral-30 object-cover dark:border-neutral-80"
                            />
                            <button
                                type="button"
                                class="absolute -top-2 -right-2 flex size-6 items-center justify-center rounded-full bg-red-600 text-white shadow-pos-sm hover:bg-red-700"
                                aria-label="Hapus logo"
                                @click="removeLogo"
                            >
                                <X class="size-3.5" />
                            </button>
                        </div>

                        <button
                            v-else
                            type="button"
                            class="flex size-28 flex-col items-center justify-center gap-1.5 rounded-xl border border-dashed border-neutral-40 bg-neutral-20/40 text-neutral-60 transition-colors hover:border-pos-primary hover:text-pos-primary dark:border-neutral-70 dark:bg-neutral-100/50"
                            @click="triggerUpload"
                        >
                            <FileUp class="size-5" />
                            <span class="px-2 text-center text-[11px] font-medium">
                                Klik untuk upload
                            </span>
                        </button>

                        <div class="space-y-0.5 text-xs text-neutral-60">
                            <p>Format: JPG, PNG, atau SVG</p>
                            <p>Ukuran maksimal: 2MB</p>
                        </div>
                    </div>
                </div>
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
