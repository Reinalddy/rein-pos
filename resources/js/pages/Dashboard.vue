<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { toast } from 'vue-sonner';
import PosCategoryFilter from '@/components/pos/kasir/PosCategoryFilter.vue';
import PosPaymentModal from '@/components/pos/kasir/PosPaymentModal.vue';
import PosPaymentSummary from '@/components/pos/kasir/PosPaymentSummary.vue';
import PosProductGrid from '@/components/pos/kasir/PosProductGrid.vue';
import PosSearchBar from '@/components/pos/kasir/PosSearchBar.vue';
import PosToastNotification from '@/components/pos/PosToastNotification.vue';
import PosLayout from '@/layouts/PosLayout.vue';
import { formatRupiah } from '@/lib/currency';
import type {
    CategoryFilter,
    DiscountType,
    PaymentMethod,
    PosCartItem,
    PosProduct,
} from '@/types/pos';

const props = withDefaults(
    defineProps<{
        products: PosProduct[];
        categories: CategoryFilter[];
        storeName?: string;
    }>(),
    {
        storeName: 'Toko Sumber Rezeki',
    },
);

const searchQuery = ref('');
const selectedCategory = ref<CategoryFilter>('Semua produk');
const cartItems = ref<PosCartItem[]>([]);
const discountType = ref<DiscountType>('percent');
const discountValue = ref(0);
const taxEnabled = ref(true);
const paymentMethod = ref<PaymentMethod>('tunai');
const mobileCartOpen = ref(false);
const paymentModalOpen = ref(false);
const toastVisible = ref(false);
const toastMessage = ref('');
let toastTimer: ReturnType<typeof setTimeout> | null = null;

function showNotification(message: string) {
    toastMessage.value = message;
    toastVisible.value = true;
    if (toastTimer) {
        clearTimeout(toastTimer);
    }
    toastTimer = setTimeout(() => {
        toastVisible.value = false;
    }, 2500);
}

const searchBarRef = ref<InstanceType<typeof PosSearchBar> | null>(null);
const paymentSummaryRef = ref<InstanceType<typeof PosPaymentSummary> | null>(
    null,
);

const filteredProducts = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();
    return props.products.filter((product) => {
        const matchesCategory =
            selectedCategory.value === 'Semua produk' ||
            product.category === selectedCategory.value;
        const matchesQuery =
            !query ||
            product.name.toLowerCase().includes(query) ||
            product.sku.toLowerCase().includes(query);
        return matchesCategory && matchesQuery;
    });
});

const cartQuantities = computed<Record<string, number>>(() => {
    const map: Record<string, number> = {};
    for (const item of cartItems.value) {
        map[item.product.id] = item.quantity;
    }
    return map;
});

const totalCartCount = computed(() =>
    cartItems.value.reduce((sum, item) => sum + item.quantity, 0),
);

const subtotal = computed(() =>
    cartItems.value.reduce(
        (sum, item) => sum + item.product.price * item.quantity,
        0,
    ),
);

const discountAmount = computed(() => {
    if (subtotal.value <= 0 || discountValue.value <= 0) {
        return 0;
    }
    if (discountType.value === 'percent') {
        return Math.min(
            subtotal.value,
            (subtotal.value * discountValue.value) / 100,
        );
    }
    return Math.min(subtotal.value, discountValue.value);
});

const taxableAmount = computed(() =>
    Math.max(0, subtotal.value - discountAmount.value),
);

const taxAmount = computed(() =>
    taxEnabled.value ? Math.round(taxableAmount.value * 0.11) : 0,
);

const totalPayment = computed(() => taxableAmount.value + taxAmount.value);

function addToCart(product: PosProduct) {
    const existing = cartItems.value.find(
        (item) => item.product.id === product.id,
    );
    if (existing) {
        if (existing.quantity < product.stock) {
            existing.quantity += 1;
            showNotification('Produk berhasil ditambahkan');
        }
        return;
    }
    if (product.stock > 0) {
        cartItems.value.push({ product, quantity: 1 });
        showNotification('Produk berhasil ditambahkan');
    }
}

function incrementItem(productId: string) {
    const item = cartItems.value.find((i) => i.product.id === productId);
    if (item && item.quantity < item.product.stock) {
        item.quantity += 1;
    }
}

function decrementItem(productId: string) {
    const index = cartItems.value.findIndex((i) => i.product.id === productId);
    if (index === -1) {
        return;
    }
    if (cartItems.value[index].quantity <= 1) {
        cartItems.value.splice(index, 1);
    } else {
        cartItems.value[index].quantity -= 1;
    }
}

function removeItem(productId: string) {
    cartItems.value = cartItems.value.filter(
        (i) => i.product.id !== productId,
    );
}

function clearCart() {
    cartItems.value = [];
    discountValue.value = 0;
}

function handleCheckout() {
    if (cartItems.value.length === 0) {
        return;
    }
    paymentModalOpen.value = true;
}

function handleConfirmPayment(payload: {
    method: PaymentMethod;
    paidAmount: number;
    change: number;
    printReceipt: boolean;
}) {
    const finalTotal = totalPayment.value;

    router.post(
        '/dashboard/checkout',
        {
            items: cartItems.value.map((item) => ({
                product_id: Number(item.product.id),
                quantity: item.quantity,
            })),
            discount_type: discountType.value,
            discount_value: discountValue.value,
            tax_enabled: taxEnabled.value,
            payment_method: payload.method,
            paid_amount: payload.paidAmount,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                const suffix = payload.printReceipt ? ' & mencetak resi' : '';
                showNotification(
                    `Pembayaran ${formatRupiah(finalTotal)} (${payload.method.toUpperCase()}) berhasil${suffix}`,
                );
                paymentModalOpen.value = false;
                mobileCartOpen.value = false;
                clearCart();
            },
            onError: (errors) => {
                const firstMessage = Object.values(errors)[0];
                toast.error(
                    firstMessage || 'Gagal memproses transaksi pembayaran.',
                );
            },
        },
    );
}

function handleKeydown(event: KeyboardEvent) {
    if (event.key === 'F2') {
        event.preventDefault();
        searchBarRef.value?.focus();
    } else if (event.key === 'F7') {
        event.preventDefault();
        mobileCartOpen.value = true;
        paymentSummaryRef.value?.focusDiscount();
    } else if (event.key === 'F9') {
        event.preventDefault();
        handleCheckout();
    }
}

onMounted(() => {
    window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    window.removeEventListener('keydown', handleKeydown);
    if (toastTimer) {
        clearTimeout(toastTimer);
    }
});
</script>

<template>
    <Head title="Kasir" />

    <PosLayout
        title="Kasir"
        :store-name="storeName"
        active-menu="kasir"
        :cart-count="totalCartCount"
        :show-cart-trigger="true"
        @open-mobile-cart="mobileCartOpen = true"
    >
        <!-- Left: Product Catalog -->
        <section
            class="flex min-w-0 flex-1 flex-col gap-4 overflow-y-auto p-4 sm:p-6"
        >
            <PosSearchBar ref="searchBarRef" v-model="searchQuery" />

            <PosCategoryFilter
                :categories="props.categories"
                :selected="selectedCategory"
                @select="(cat) => (selectedCategory = cat)"
            />

            <PosProductGrid
                :products="filteredProducts"
                :cart-quantities="cartQuantities"
                @add="addToCart"
            />
        </section>

        <!-- Right: Payment Summary -->
        <PosPaymentSummary
            ref="paymentSummaryRef"
            v-model:discount-type="discountType"
            v-model:discount-value="discountValue"
            v-model:tax-enabled="taxEnabled"
            v-model:payment-method="paymentMethod"
            :items="cartItems"
            :subtotal="subtotal"
            :tax-amount="taxAmount"
            :total="totalPayment"
            :mobile-open="mobileCartOpen"
            @increment="incrementItem"
            @decrement="decrementItem"
            @remove="removeItem"
            @clear-cart="clearCart"
            @checkout="handleCheckout"
            @close-mobile="mobileCartOpen = false"
        />

        <PosPaymentModal
            v-model:payment-method="paymentMethod"
            :open="paymentModalOpen"
            :total="totalPayment"
            @close="paymentModalOpen = false"
            @confirm="handleConfirmPayment"
        />

        <PosToastNotification :visible="toastVisible" :message="toastMessage" />
    </PosLayout>
</template>
