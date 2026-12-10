<template>
    <main class="page">
        <div v-if="isLoading" class="loader-container">
            <div class="loader-spinner"></div>
        </div>
        <div v-else class="container-index">
            <h1 class="page__title">{{ $t('ecommerce.cart') }}</h1>
            <p class="page__sub">
                {{
                    $t('cartSubtitle') ||
                        'Review items, choose delivery address, and checkout.'
                }}
            </p>

            <div
                v-if="cartItems.length > 0"
                class="row"
                style="align-items: flex-start;"
            >
                <!-- Main Cart Items -->
                <section class="col">
                    <div
                        v-for="(product, index) in cartItems"
                        :key="index"
                        class="card"
                        style="margin-bottom: 12px;"
                    >
                        <div
                            class="card__pad"
                            style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;"
                        >
                            <!-- Product Image -->
                            <div
                                style="width: 78px; height: 78px; border-radius: 14px; background: var(--muted); display: grid; place-items: center; color: rgba(17, 24, 39, 0.45); font-weight: 800; overflow: hidden; flex-shrink: 0;"
                            >
                                <nuxt-link
                                    :to="`/product/default/${product.id}`"
                                >
                                    <img
                                        v-if="product.picture"
                                        :src="product.picture"
                                        :alt="product.name"
                                        style="width: 100%; height: 100%; object-fit: cover;"
                                    />
                                    <span v-else>Image</span>
                                </nuxt-link>
                            </div>

                            <!-- Product Details -->
                            <div style="flex: 1; min-width: 260px;">
                                <h3
                                    style="font-weight: 900; margin: 0; font-size: 14px;"
                                >
                                    <nuxt-link
                                        :to="`/product/default/${product.id}`"
                                        style="color: var(--text); text-decoration: none;"
                                        >{{ product.name }}</nuxt-link
                                    >
                                </h3>
                                <div
                                    style="color: var(--sub); font-size: 12px; margin-top: 3px; line-height: 1.4;"
                                >
                                    <template
                                        v-if="
                                            product.company_name || product.moq
                                        "
                                    >
                                        {{ product.company_name }} •
                                        {{ $t('moq') || 'MOQ' }}
                                        {{ product.moq || '1' }}
                                    </template>
                                    <template v-if="product.address">
                                        <br />{{ product.address.address }} •
                                        {{ product.address.city_name }} •
                                        {{ product.address.country_name }}
                                    </template>
                                </div>

                                <!-- Quantity Controls -->
                                <div
                                    style="margin-top: 10px; display: flex; gap: 8px; align-items: center; flex-wrap: wrap;"
                                >
                                    <quantity-input
                                        :product="product"
                                        :cartProduct="true"
                                        @change-qty="
                                            val => changeQty(val, product)
                                        "
                                        class="cart-product-quantity"
                                    ></quantity-input>

                                    <button
                                        class="btn btn--danger btn--sm"
                                        @click="deleteItem(product)"
                                        :disabled="
                                            loadingProducts.includes(product.id)
                                        "
                                    >
                                        {{
                                            loadingProducts.includes(product.id)
                                                ? '...'
                                                : $t('remove') || 'Remove'
                                        }}
                                    </button>
                                    <button
                                        class="btn btn--secondary btn--sm"
                                        @click="toggleWishlist(product.id)"
                                        :disabled="
                                            loadingProducts.includes(product.id)
                                        "
                                        title="Add to Wishlist"
                                    >
                                        {{
                                            loadingProducts.includes(product.id)
                                                ? '...'
                                                : '♡ ' +
                                                  ($t('wishlist') || 'Wishlist')
                                        }}
                                    </button>
                                </div>
                            </div>

                            <!-- Price -->
                            <div
                                style="font-weight: 900; font-size: 16px; text-align: right; flex-shrink: 0;"
                            >
                                <CurrencySymbol />{{
                                    formatPrice(
                                        (product.sale_price
                                            ? product.sale_price
                                            : product.price) * product.quantity
                                    )
                                }}
                            </div>
                        </div>
                    </div>

                    <div class="cart-bottom" style="margin-top: 24px;">
                        <button
                            class="btn btn--secondary"
                            :disabled="btn_loading"
                            @click.prevent="updateCartItem(cartItems)"
                        >
                            {{
                                btn_loading
                                    ? '...'
                                    : $t('updateCart') || 'Update Cart'
                            }}
                        </button>
                        <nuxt-link
                            to="/pages/shop"
                            class="btn btn--ghost"
                            style="margin-left: 10px;"
                        >
                            {{ $t('continueShopping') || 'Continue Shopping' }}
                        </nuxt-link>
                    </div>
                </section>

                <!-- Sidebar Summary -->
                <aside class="sidebar">
                    <div class="card">
                        <div class="card__pad">
                            <div
                                style="font-weight: 900; font-size: 16px; margin-bottom: 8px;"
                            >
                                {{ $t('summary') || 'Summary' }}
                            </div>

                            <div
                                style="display: flex; justify-content: space-between; color: var(--sub); font-size: 13px; margin: 6px 0;"
                            >
                                <span>{{ $t('subtotal') || 'Subtotal' }}</span>
                                <span
                                    style="color: var(--text); font-weight: 900;"
                                >
                                    <CurrencySymbol />{{
                                        formatPrice(getSubtotal)
                                    }}
                                </span>
                            </div>

                            <div
                                style="display: flex; justify-content: space-between; color: var(--sub); font-size: 13px; margin: 6px 0;"
                            >
                                <span>{{
                                    $t('ecommerce.shipping') || 'Delivery'
                                }}</span>
                                <span
                                    style="color: var(--text); font-weight: 900;"
                                >
                                    <CurrencySymbol />{{
                                        formatPrice(
                                            getShipping ? getShipping : 0
                                        )
                                    }}
                                </span>
                            </div>

                            <div
                                style="border-top: 1px solid var(--border); margin: 12px 0;"
                            ></div>

                            <div
                                style="display: flex; justify-content: space-between; font-size: 14px; margin: 6px 0;"
                            >
                                <span style="font-weight: 900;">{{
                                    $t('total') || 'Total'
                                }}</span>
                                <span style="font-weight: 900; color: #29265f;">
                                    <CurrencySymbol />{{
                                        formatPrice(getTotal)
                                    }}
                                </span>
                            </div>

                            <div class="shipping-provider-section">
                                <div class="info-items">
                                    <div class="info-item">
                                        <span class="info-label">{{
                                            $t('shippingProvider') ||
                                                'Shipping Provider'
                                        }}</span>
                                        <span class="info-value">
                                            <img
                                                v-lazy="'./images/JAL.png'"
                                                alt="JAL Logistics"
                                                class="shipping-provider-icon"
                                            />
                                        </span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">{{
                                            $t('shipperPlatform') ||
                                                'Shipper Platform'
                                        }}</span>
                                        <span class="info-value"
                                            ><a
                                                href="https://jal.com.sa/"
                                                target="_blank"
                                                class="shipping-provider-link"
                                                >jal.com.sa</a
                                            ></span
                                        >
                                    </div>
                                </div>
                            </div>

                            <div
                                style="margin-top: 12px; display: flex; gap: 10px; flex-direction: column;"
                            >
                                <template v-if="isAuthenticated">
                                    <nuxt-link
                                        to="/pages/addresses"
                                        class="btn btn--secondary btn--block"
                                    >
                                        {{
                                            $t('selectAddress') ||
                                                'Change Address'
                                        }}
                                    </nuxt-link>
                                    <nuxt-link
                                        to="/shop/checkout"
                                        class="btn btn--primary btn--block"
                                    >
                                        {{ $t('checkout') || 'Checkout' }}
                                    </nuxt-link>
                                </template>
                                <template v-else>
                                    <div
                                        style="background: #fef3c7; padding: 12px; border-radius: 8px; font-size: 13px; color: #92400e; margin-bottom: 8px;"
                                    >
                                        {{
                                            $t('loginToCheckout') ||
                                                'Please login to proceed to checkout'
                                        }}
                                    </div>
                                    <nuxt-link
                                        to="/pages/login"
                                        class="btn btn--primary btn--block"
                                        @click.native="saveCheckoutIntent"
                                    >
                                        {{
                                            $t('menu.login') ||
                                                'Login to Checkout'
                                        }}
                                    </nuxt-link>
                                </template>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>

            <!-- Empty Cart State -->
            <div v-else-if="!isLoading" class="card">
                <div class="empty">
                    <div class="empty__icon">∅</div>
                    <div
                        style="font-weight: 900; color: var(--text); margin-bottom: 6px;"
                    >
                        {{ $t('emptyCart') || 'Cart Empty' }}
                    </div>
                    <div style="margin-bottom: 16px;">
                        {{ $t('emptyCartSub') || 'Your cart is empty.' }}
                    </div>
                    <nuxt-link to="/pages/shop" class="btn btn--primary">{{
                        $t('goShopping') || 'Go Shopping'
                    }}</nuxt-link>
                </div>
            </div>
        </div>
    </main>
</template>
<script>
import { mapGetters, mapActions } from 'vuex';
import QuantityInput from '~/components/elements/QuantityInput';
import Repository, { baseUrl, publicApiUrl } from '~/repositories/repository';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'cart-view',
    components: {
        QuantityInput,
        CurrencySymbol
    },
    data: function() {
        return {
            cartItems: [],
            baseUrl: baseUrl,
            // publicApiUrl: publicApiUrl,
            shipping: 0,
            btn_loading: false,
            loadingProducts: [],
            skipNextWatch: false, // Flag to skip watch when we manually update
            isLoading: true
        };
    },
    computed: {
        ...mapGetters('cart', [
            'cartList',
            'getDiscount',
            'getShipping',
            'getTax'
        ]),
        ...mapGetters('login', ['isAuthenticated']),
        // Local computed properties for live updates during editing
        getSubtotal() {
            if (!this.cartItems || this.cartItems.length === 0) return 0;
            return this.cartItems.reduce((sum, item) => {
                const price = item.sale_price || item.price || 0;
                const quantity = parseInt(item.quantity) || 0;
                return sum + price * quantity;
            }, 0);
        },
        getTotal() {
            return (
                this.getSubtotal +
                (this.getShipping || 0) +
                (this.getTax || 0) -
                (this.getDiscount || 0)
            );
        },
        getQty() {
            if (!this.cartItems || this.cartItems.length === 0) return 0;
            return this.cartItems.reduce(
                (sum, item) => sum + (parseInt(item.quantity) || 0),
                0
            );
        }
    },
    watch: {
        cartList: {
            handler: function(newVal) {
                // Skip this watch if we just manually updated
                if (this.skipNextWatch) {
                    this.skipNextWatch = false;
                    return;
                }
                // Create a deep copy to avoid mutating store state
                if (newVal && Array.isArray(newVal)) {
                    this.cartItems = JSON.parse(JSON.stringify(newVal));
                } else {
                    this.cartItems = [];
                }
            },
            immediate: false,
            deep: true
        }
    },
    created: function() {
        this.fetchCart().finally(() => {
            // Set loading to false after a minimum delay to show the loader
            setTimeout(() => {
                this.isLoading = false;
            }, 300);
        });
    },
    mounted() {
        // Manually trigger initial cart load
        if (this.cartList && Array.isArray(this.cartList)) {
            this.cartItems = JSON.parse(JSON.stringify(this.cartList));
        }
    },
    methods: {
        ...mapActions('cart', ['fetchCart', 'updateCart', 'deleteItem']),
        ...mapActions('wishlist2', ['addToWishlist']),
        saveCheckoutIntent() {
            // Save the checkout intent when guest clicks login
            localStorage.setItem('redirect_after_login', '/shop/checkout');
        },
        formatPrice(price) {
            if (!price) return '0';
            // Check if price is a whole number
            const isWholeNumber = price % 1 === 0;
            // Format with thousands separator (,) and decimal separator (.)
            return price.toLocaleString('en-US', {
                minimumFractionDigits: isWholeNumber ? 0 : 2,
                maximumFractionDigits: isWholeNumber ? 0 : 2
            });
        },
        changeQty: function(value, product) {
            if (!product || !product.id) {
                console.warn('Invalid product in changeQty:', product);
                return;
            }

            // Enforce min/max constraints
            const minQty = product.moq || product.minimum_quantity || 1;
            const maxQty = product.maximum_quantity || product.stock || 999;
            let quantity = parseInt(value) || minQty;

            if (quantity < minQty) {
                quantity = minQty;
                this.$vToastify.warning(`Minimum quantity is ${minQty}`);
            } else if (quantity > maxQty) {
                quantity = maxQty;
                this.$vToastify.warning(`Maximum quantity is ${maxQty}`);
            }

            // Update local copy
            this.cartItems = this.cartItems.map(item =>
                item.id === product.id ? { ...item, quantity: quantity } : item
            );

            // Also update store for header cart count, but skip the watch
            this.skipNextWatch = true;
            const subtotal = this.cartItems.reduce((sum, item) => {
                const price = item.sale_price || item.price || 0;
                return sum + price * item.quantity;
            }, 0);

            const cartData = {
                items: this.cartItems,
                subtotal: subtotal,
                discount: 0,
                shipping: 0,
                tax: 0,
                total: subtotal,
                item_count: this.cartItems.reduce(
                    (sum, item) => sum + item.quantity,
                    0
                )
            };

            this.$store.commit('cart/setCart', cartData);
        },
        updateCartItem(cartItems) {
            this.btn_loading = true;
            // This will save the already-updated cart to API/localStorage
            this.updateCart(cartItems)
                .then(() => {
                    this.btn_loading = false;
                    this.$vToastify.success('Cart updated');
                })
                .catch(() => {
                    this.btn_loading = false;
                    this.$vToastify.error('Failed to update cart');
                });
        },
        deleteItem(product) {
            if (this.loadingProducts.includes(product.id)) return;
            this.loadingProducts.push(product.id);

            this.$store
                .dispatch('cart/deleteItem', product)
                .then(() => {
                    this.loadingProducts = this.loadingProducts.filter(
                        id => id !== product.id
                    );
                    this.$vToastify.success('Removed from cart');
                })
                .catch(() => {
                    this.loadingProducts = this.loadingProducts.filter(
                        id => id !== product.id
                    );
                    this.$vToastify.error('Failed to remove item');
                });
        },
        toggleWishlist(productId) {
            if (this.loadingProducts.includes(productId)) return;

            const product = this.cartItems.find(p => p.id === productId);
            if (!product) return;

            this.loadingProducts.push(productId);

            this.addToWishlist(product)
                .then(() => {
                    // Remove from cart after adding to wishlist
                    this.$store
                        .dispatch('cart/deleteItem', product)
                        .then(() => {
                            this.loadingProducts = this.loadingProducts.filter(
                                id => id !== productId
                            );
                            this.$vToastify.success(
                                'Added to Wishlist and removed from cart'
                            );
                        })
                        .catch(() => {
                            this.loadingProducts = this.loadingProducts.filter(
                                id => id !== productId
                            );
                            this.$vToastify.success('Added to Wishlist');
                        });
                })
                .catch(() => {
                    this.loadingProducts = this.loadingProducts.filter(
                        id => id !== productId
                    );
                    this.$vToastify.error('Failed to add to wishlist');
                });
        }
    }
};
</script>

<style scoped>
.page {
    padding: 24px 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
}

.page__title {
    font-size: 28px;
    font-weight: 900;
    color: var(--text);
    margin: 0 0 8px 0;
}

.page__sub {
    font-size: 14px;
    color: var(--sub);
    margin: 0 0 24px 0;
}

.row {
    display: flex;
    gap: 24px;
    align-items: flex-start;
}

.col {
    flex: 1;
    min-width: 0;
}

.sidebar {
    flex: 0 0 300px;
}

.card {
    border: 1px solid var(--border);
    border-radius: 8px;
    background: var(--white);
}

.card__pad {
    padding: 16px;
}

.empty {
    padding: 48px 24px;
    text-align: center;
}

.empty__icon {
    font-size: 64px;
    color: var(--muted);
    margin-bottom: 16px;
    line-height: 1;
}

.cart-bottom {
    display: flex;
    gap: 10px;
    margin-top: 24px;
}

/* Info Items */
.info-items {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.info-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    font-size: 13px;
    color: var(--sub, #666);
    line-height: 1.5;
}

/* Shipping Provider Section */
.shipping-provider-section {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding-top: 16px;
    border-top: 1px solid var(--border, #eee);
    margin-top: 16px;
}

.shipping-provider-title {
    font-size: 12px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.shipping-provider-items {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.shipping-provider-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 10px;
    border-radius: 6px;
    background: var(--muted, #f9f9f9);
    transition: all 0.3s ease;
}

.shipping-provider-item:hover {
    background: var(--white, #fff);
    border: 1px solid var(--border, #eee);
}

.shipping-provider-item svg {
    flex-shrink: 0;
    color: #29265f;
    stroke-width: 2;
    margin-top: 2px;
}

.shipping-provider-content {
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1;
}

.shipping-provider-label {
    font-size: 11px;
    font-weight: 600;
    color: var(--sub, #666);
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

.shipping-provider-value {
    font-size: 13px;
    font-weight: 600;
    color: var(--text, #1a1a1a);
}

.shipping-provider-link {
    font-size: 13px;
    color: #29265f;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.shipping-provider-link:hover {
    color: #3e3c6f;
    text-decoration: underline;
}

.shipping-provider-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: contain;
    border: 1px solid var(--border, #eee);
    padding: 4px;
    background: var(--white, #fff);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.shipping-provider-icon:hover {
    box-shadow: 0 2px 8px rgba(36, 91, 255, 0.15);
    border-color: var(--primary, #29265f);
}

.btn {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 6px;
    border: 1px solid transparent;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s;
    text-align: center;
    text-decoration: none;
    white-space: nowrap;
}

.btn--primary {
    background: #29265f;
    color: white;
    border-color: #29265f;
}

.btn--primary:hover {
    background: #3e3c6f;
    border-color: #3e3c6f;
}

.btn--secondary {
    background: transparent;
    color: #29265f;
    border-color: #29265f;
}

.btn--secondary:hover {
    background: #29265f;
    color: white;
}

.btn--ghost {
    background: transparent;
    color: var(--text);
    border-color: var(--border);
}

.btn--ghost:hover {
    background: var(--muted);
    border-color: var(--text);
}

.btn--danger {
    background: transparent;
    color: #d62828;
    border-color: #d62828;
}

.btn--danger:hover {
    background: #d62828;
    color: white;
}

.btn--block {
    display: block;
    width: 100%;
}

.btn--sm {
    padding: 6px 12px;
    font-size: 12px;
}

@media (max-width: 768px) {
    .page__title {
        font-size: 24px;
    }

    .row {
        flex-direction: column;
    }

    .sidebar {
        flex: 1;
        min-width: 100%;
    }

    .cart-bottom {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .page__title {
        font-size: 20px;
    }
}

/* Loader Styles */
.loader-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 400px;
    padding: 48px 16px;
}

.loader-spinner {
    width: 48px;
    height: 48px;
    border: 4px solid #e5e7eb;
    border-top-color: #29265f;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
</style>
