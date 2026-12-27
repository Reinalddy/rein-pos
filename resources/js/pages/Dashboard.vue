<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { toast } from 'vue-sonner';
import PosCategoryFilter from '@/components/pos/kasir/PosCategoryFilter.vue';
import PosPaymentSummary from '@/components/pos/kasir/PosPaymentSummary.vue';
import PosProductGrid from '@/components/pos/kasir/PosProductGrid.vue';
import PosSearchBar from '@/components/pos/kasir/PosSearchBar.vue';
import { POS_CATEGORIES, SAMPLE_POS_PRODUCTS } from '@/data/posProducts';
import PosLayout from '@/layouts/PosLayout.vue';
import { formatRupiah } from '@/lib/currency';
import type {
    CategoryFilter,
    DiscountType,
    PaymentMethod,
    PosCartItem,
    PosProduct,
} from '@/types/pos';

const searchQuery = ref('');
const selectedCategory = ref<CategoryFilter>('Semua produk');
const cartItems = ref<PosCartItem[]>([]);
const discountType = ref<DiscountType>('percent');
const discountValue = ref(0);
const taxEnabled = ref(true);
const paymentMethod = ref<PaymentMethod>('tunai');
const mobileCartOpen = ref(false);

const searchBarRef = ref<InstanceType<typeof PosSearchBar> | null>(null);
const paymentSummaryRef = ref<InstanceType<typeof PosPaymentSummary> | null>(
    null,
);

const filteredProducts = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();
    return SAMPLE_POS_PRODUCTS.filter((product) => {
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
        }
        return;
    }
    if (product.stock > 0) {
        cartItems.value.push({ product, quantity: 1 });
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
    toast.success(
        `Pembayaran ${formatRupiah(totalPayment.value)} (${paymentMethod.value.toUpperCase()}) berhasil!`,
    );
    clearCart();
    mobileCartOpen.value = false;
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
});
</script>

<template>
    <Head title="Kasir" />

    <PosLayout
        title="Kasir"
        store-name="Toko Sumber Rezeki"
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
                :categories="POS_CATEGORIES"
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
    </PosLayout>
</template>
