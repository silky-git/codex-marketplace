<template>
    <main class="page">
        <div class="container-index">
            <h1 class="page__title">
                {{ $t('ecommerce.wishlist') || 'Wishlist' }}
            </h1>
            <p class="page__sub">
                {{
                    $t('wishlistSubtitle') ||
                        'Saved items from multiple vendors.'
                }}
            </p>

            <div v-if="wishItems.length > 0" class="grid grid--products">
                <div
                    v-for="product in wishItems"
                    :key="product.id"
                    class="card product"
                >
                    <div
                        class="product__img"
                        style="height: 200px; background: var(--muted); display: grid; place-items: center; color: rgba(17, 24, 39, 0.45);"
                    >
                        <nuxt-link :to="`/product/default/${product.id}`">
                            <img
                                v-if="product.picture"
                                :src="product.picture"
                                :alt="product.name"
                                style="max-width: 100%; max-height: 100%; object-fit: contain;"
                            />
                            <span v-else>Image</span>
                        </nuxt-link>
                    </div>

                    <div class="product__meta">
                        <!-- Title -->
                        <h3 class="product__title">
                            <nuxt-link :to="`/product/default/${product.id}`">{{
                                product.name
                            }}</nuxt-link>
                        </h3>

                        <!-- Meta Info -->
                        <p
                            class="product__sub"
                            style="color: var(--sub); font-size: 13px; margin: 0 0 10px 0;"
                        >
                            <span
                                :class="
                                    product.stock && product.stock <= 0
                                        ? 'stock-badge out-of-stock'
                                        : 'stock-badge in-stock'
                                "
                            >
                                {{
                                    product.stock && product.stock <= 0
                                        ? $t('ecommerce.OutOfStock') ||
                                          'Out of Stock'
                                        : $t('ecommerce.InStock') || 'In Stock'
                                }}
                            </span>
                        </p>

                        <!-- Price -->
                        <div
                            class="product__row"
                            style="margin-bottom: 10px; display: flex; justify-content: space-between; gap: 8px;"
                        >
                            <div
                                class="price"
                                style="font-size: 18px; font-weight: 900;"
                            >
                                <CurrencySymbol />
                                {{
                                    product.sale_price
                                        ? product.sale_price.toFixed(2)
                                        : product.price?.toFixed(2)
                                }}
                            </div>
                        </div>

                        <!-- Actions -->
                        <div style="display: flex; gap: 10px;">
                            <button
                                class="btn btn--primary btn--block btn--sm"
                                @click="addCart(product)"
                                :disabled="loadingProducts.includes(product.id)"
                            >
                                {{
                                    loadingProducts.includes(product.id)
                                        ? '...'
                                        : $t('ecommerce.addToCart') ||
                                          'Add to Cart'
                                }}
                            </button>
                            <button
                                class="btn btn--secondary btn--sm"
                                @click="deleteFromWishlist(product)"
                                title="Remove from Wishlist"
                            >
                                ✕
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="card">
                <div class="empty">
                    <div class="empty__icon">∅</div>
                    <div
                        style="font-weight:900;color:var(--text);margin-bottom:6px;"
                    >
                        {{ $t('emptyWishlist') || 'No Saved Items' }}
                    </div>
                    <div style="margin-bottom: 16px;">
                        {{
                            $t('emptyWishlistSub') ||
                                'No products added to wishlist yet.'
                        }}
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
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';
import Repository, { baseUrl } from '~/repositories/repository.js';

export default {
    components: {
        CurrencySymbol
    },
    data: function() {
        return {
            baseUrl: baseUrl,
            loadingProducts: []
        };
    },
    computed: {
        ...mapGetters('wishlist', ['wishlistQty', 'wishlist']),
        ...mapGetters('wishlist2', ['getQty', 'WishlistList']),
        wishItems: function() {
            return this.WishlistList.reduce((acc, product) => {
                return [
                    ...acc,
                    {
                        ...product
                    }
                ];
            }, []);
        }
    },
    methods: {
        ...mapActions('wishlist', ['removeFromWishlist', 'moveToCart']),
        ...mapActions('wishlist2', ['fetchWishlist', 'addToWishlist']),
        ...mapActions('cart', ['fetchCart']),
        deleteFromWishlist(product) {
            this.addToWishlist(product).then(() => {
                this.removeFromWishlist({ product: product });
            });
        },
        addCart: function(product) {
            // Add product ID to loading list
            if (!this.loadingProducts.includes(product.id)) {
                this.loadingProducts.push(product.id);
            }

            let data = new FormData();
            data.append('item_id', product.id);
            data.append('item_quantity', 1);

            return Repository.post(`${baseUrl}/api/marketplace/cart`, data)
                .then(() => {
                    this.moveToCart({
                        product: product
                    });
                    // Fetch cart to update cart badge
                    this.fetchCart();
                    // Remove from wishlist after adding to cart
                    this.addToWishlist(product).then(() => {
                        this.removeFromWishlist({ product: product });
                    });
                    // Remove from loading list
                    this.loadingProducts = this.loadingProducts.filter(
                        id => id !== product.id
                    );
                    this.$vToastify.success({
                        body: 'Added to cart',
                        url: { path: '/pages/cart' }
                    });
                })

                .catch(() => {
                    this.$vToastify.error(
                        "Sorry, you can't add that amount to the cart."
                    );
                    // Remove from loading list
                    this.loadingProducts = this.loadingProducts.filter(
                        id => id !== product.id
                    );
                });
        }
    },
    created() {
        this.fetchWishlist();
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

.grid {
    display: grid;
    gap: 16px;
}

.grid--products {
    grid-template-columns: repeat(4, 1fr);
}

.card {
    border: 1px solid var(--border);
    border-radius: 8px;
    background: var(--white);
}

.product {
    overflow: hidden;
}

.product__img {
    width: 100%;
    aspect-ratio: 1;
    background: var(--muted);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.product__img img,
.product__img a {
    width: 100%;
    height: 100%;
}

.product__img a {
    display: flex;
    align-items: center;
    justify-content: center;
}

.product__meta {
    padding: 12px;
}

.product__title {
    font-size: 14px;
    font-weight: 600;
    margin: 8px 0;
    line-height: 1.4;
}

.product__title a {
    color: var(--text);
    text-decoration: none;
}

.product__title a:hover {
    color: #29265f;
}

.product__row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.price {
    font-size: 16px;
    font-weight: 900;
    color: var(--text);
}

.stock-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.stock-badge.in-stock {
    background: #d0f0dc;
    color: #00a651;
}

.stock-badge.out-of-stock {
    background: #fde2e4;
    color: #d62828;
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

.btn--block {
    display: block;
    width: 100%;
}

.btn--sm {
    padding: 6px 12px;
    font-size: 12px;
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

@media (max-width: 1024px) {
    .grid--products {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .grid--products {
        grid-template-columns: repeat(2, 1fr);
    }

    .page__title {
        font-size: 24px;
    }
}

@media (max-width: 480px) {
    .grid--products {
        grid-template-columns: 1fr;
    }

    .page__title {
        font-size: 20px;
    }
}
</style>
