<template>
    <main class="page">
        <div class="container" v-if="loaded && product">
            <div class="row" style="align-items: flex-start;">
                <!-- Main Content -->
                <section class="col">
                    <!-- Product Image Card -->
                    <div class="card" style="overflow: hidden;">
                        <div class="product-gallery-container">
                            <gallery-vertical
                                :product="product"
                            ></gallery-vertical>
                        </div>

                        <!-- Product Details -->
                        <detail-one
                            :product="product"
                            @wishlist-updated="onWishlistUpdated"
                        />
                    </div>

                    <!-- Related Products Section -->
                    <div style="margin-top: 36px;">
                        <div
                            class="related-header"
                            style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px;"
                        >
                            <h2
                                style="margin: 0; font-size: 18px; font-weight: 900;"
                            >
                                {{
                                    $t('relatedProducts') || 'Related Products'
                                }}
                            </h2>
                            <nuxt-link
                                to="/pages/shop"
                                class="btn btn--secondary btn--sm"
                                >{{
                                    $t('backToShop') || 'Back to Shop'
                                }}</nuxt-link
                            >
                        </div>

                        <div style="height: 12px;"></div>

                        <div class="grid grid--products">
                            <div
                                v-for="product in look_like.slice(0, 4)"
                                :key="product.id"
                                class="card product"
                            >
                                <nuxt-link
                                    :to="`/product/default/${product.id}`"
                                    class="product__img"
                                >
                                    <img
                                        v-if="product.picture"
                                        :src="product.picture"
                                        :alt="product.name"
                                        class="product-image"
                                    />
                                    <span v-else>Image</span>
                                </nuxt-link>

                                <div class="product__meta">
                                    <!-- Tags -->
                                    <!-- <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 8px; flex-wrap: wrap;">
                                        <span v-if="product.badge" class="tag">{{ product.badge }}</span>
                                        <span v-if="product.is_verified" class="tag verified">{{ $t('verified') }}</span>
                                    </div> -->

                                    <!-- Title -->
                                    <h3 class="product__title">
                                        <nuxt-link
                                            :to="
                                                `/product/default/${product.id}`
                                            "
                                            style="text-decoration: none; color: inherit;"
                                        >
                                            {{ product.name }}
                                        </nuxt-link>
                                    </h3>

                                    <!-- Meta Info -->
                                    <p
                                        class="product__sub"
                                        style="color: var(--sub); font-size: 13px; margin: 0 0 10px 0;"
                                    >
                                        <!-- <strong v-if="vendor.name">{{ vendor.name }}</strong> -->
                                        <template v-if="product.category_name">
                                            {{
                                                product.category_name
                                            }}</template
                                        >
                                    </p>

                                    <!-- Price and MOQ -->
                                    <div
                                        class="product__row price-row"
                                        style="margin-bottom: 10px; display: flex; justify-content: space-between; gap: 8px;"
                                    >
                                        <div
                                            class="price"
                                            style="font-size: 18px; font-weight: 900;"
                                        >
                                            <CurrencySymbol />
                                            {{
                                                formatPrice(
                                                    product.sale_price ||
                                                        product.price
                                                )
                                            }}
                                        </div>
                                        <div
                                            class="kpi"
                                            style="color: var(--sub); font-size: 12px;"
                                        >
                                            {{ $t('moq') }} {{ product.moq }}
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div
                                        class="product-card-actions"
                                        style="display: flex; gap: 10px;"
                                    >
                                        <button
                                            class="btn btn--primary btn--block btn--sm"
                                            @click="goToProduct(product.id)"
                                        >
                                            {{
                                                $t('addToCart') || 'Add to Cart'
                                            }}
                                        </button>
                                        <button
                                            class="btn btn--secondary btn--sm"
                                            @click="toggleWishlist(product.id)"
                                            title="Wishlist"
                                        >
                                            ♡
                                        </button>
                                    </div>

                                    <!-- View Details -->
                                    <div style="margin-top: 10px;">
                                        <nuxt-link
                                            :to="
                                                `/product/default/${product.id}`
                                            "
                                            class="btn btn--ghost btn--block btn--sm"
                                            >{{
                                                $t('viewDetails') ||
                                                    'View Details'
                                            }}</nuxt-link
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Sidebar - Vendor Signals -->
                <aside class="sidebar">
                    <div class="card">
                        <div class="card__pad">
                            <div
                                class="vendor-header-row"
                                style="display: flex; gap: 12px; align-items: center; margin-bottom: 16px;"
                            >
                                <router-link
                                    :to="
                                        `/pages/vendor-store?vendor=${vendor.id}`
                                    "
                                >
                                    <div
                                        class="vendor-avatar"
                                        v-if="
                                            vendor &&
                                                !vendor.image &&
                                                !vendor.picture
                                        "
                                    >
                                        <span class="vendor-avatar__initial">{{
                                            (vendor.name || 'V')
                                                .slice(0, 1)
                                                .toUpperCase()
                                        }}</span>
                                    </div>

                                    <div
                                        class="vendor-avatar-img"
                                        v-else-if="vendor"
                                    >
                                        <img
                                            :src="
                                                vendor.image || vendor.picture
                                            "
                                            :alt="vendor.name"
                                        />
                                    </div>
                                </router-link>
                                <router-link
                                    :to="
                                        `/pages/vendor-store?vendor=${vendor.id}`
                                    "
                                >
                                    <div
                                        class="section-title"
                                        style="margin: 0;"
                                    >
                                        {{ vendor.name }}
                                    </div>
                                </router-link>
                            </div>
                            <div
                                style="color: var(--sub); font-size: 13px; line-height: 1.8; margin-bottom: 16px;"
                            >
                                <ul
                                    class="vendor-meta-list"
                                    style="margin: 0; padding-inline-start: 20px;"
                                >
                                    <li v-if="vendorCity">
                                        {{ $t('city') || 'City' }}:
                                        {{ vendorCity }}
                                    </li>
                                    <li v-if="vendor?.company_category">
                                        {{
                                            $t('company_category') ||
                                                'Vendor Category'
                                        }}: {{ vendor.company_category }}
                                    </li>
                                    <li v-if="vendor?.minimum_order_price">
                                        {{
                                            $t('vendorMetaMin') || 'Min Order'
                                        }}: {{ vendor.minimum_order_price }}
                                    </li>
                                </ul>
                            </div>
                            <nuxt-link
                                :to="
                                    `/messages?vendor_id=${
                                        product.company_id
                                    }&product_id=${
                                        product.id
                                    }&product_name=${encodeURIComponent(
                                        product.name
                                    )}&product_image=${encodeURIComponent(
                                        product.picture || ''
                                    )}&product_price=${product.sale_price ||
                                        product.price}`
                                "
                                class="btn btn--primary btn--block"
                            >
                                {{ $t('messageVendor') || 'Message Vendor' }}
                            </nuxt-link>
                        </div>
                    </div>
                </aside>
            </div>
        </div>

        <!-- Loading State -->
        <div class="container" v-else-if="!loaded">
            <div
                style="display:flex;justify-content:center;align-items:center;min-height:500px;"
            >
                <div
                    class="spinner-border"
                    role="status"
                    style="width:3rem;height:3rem;"
                >
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
        </div>
    </main>
</template>
<script>
import { mapGetters, mapActions } from 'vuex';

import GalleryVertical from '~/components/partial/product/gallery/GalleryVertical';
import DetailOne from '~/components/partial/product/details/DetailOne';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';
import Repository, { publicApiUrl } from '~/repositories/repository.js';

export default {
    components: {
        DetailOne,
        GalleryVertical,
        CurrencySymbol
    },
    data: function() {
        return {
            product: null,
            vendor: null,
            relatedProducts: [],
            loaded: false,
            look_like: []
        };
    },
    computed: {
        ...mapGetters('demo', ['currentDemo']),
        ...mapGetters('login', ['isAuthenticated']),
        ...mapGetters('wishlist2', ['getWishlist']),
        vendorCity() {
            if (!this.vendor.city) return '';
            let city = this.vendor.city;
            const locale = this.$i18n.locale || 'en';

            // If it's a string that looks like JSON, parse it
            if (
                typeof city === 'string' &&
                (city.startsWith('{') || city.startsWith('['))
            ) {
                try {
                    city = JSON.parse(city);
                    console.log('Parsed JSON city:', city);
                } catch (e) {
                    console.log('Failed to parse city JSON:', e);
                    return city; // Return as-is if parsing fails
                }
            }

            // If it's a string, return it as is
            if (typeof city === 'string') {
                console.log('City is plain string:', city);
                return city;
            }

            // If it's an object, get the current language version
            if (typeof city === 'object') {
                // Try with region code (en-GB, ar-SA)
                if (locale === 'en' && city['en-GB']) {
                    console.log('Returning en-GB:', city['en-GB']);
                    return city['en-GB'];
                }
                if (locale === 'ar' && city['ar-SA']) {
                    console.log('Returning ar-SA:', city['ar-SA']);
                    return city['ar-SA'];
                }
                // Try exact match
                if (city[locale]) {
                    console.log('Returning exact match:', city[locale]);
                    return city[locale];
                }
                // Fall back to first available value
                const fallback = Object.values(city)[0] || '';
                console.log('Returning fallback:', fallback);
                return fallback;
            }
            return city;
        }
    },
    created: function() {
        this.getProduct();
    },
    methods: {
        ...mapActions('wishlist2', [
            'addToWishlist',
            'removeFromWishlist',
            'fetchWishlist'
        ]),
        ...mapActions('cart', ['addToCart']),

        async getProduct() {
            this.loaded = false;

            const id = this.$route.params.id;
            if (!id) {
                this.$router.replace('/pages/shop');
                return;
            }

            try {
                const response = await Repository.get(
                    `${publicApiUrl}/api/marketplace/single-product/${id}`
                );
                const data = response?.data?.data;

                if (data.product.company_id) {
                    try {
                        const vendorResponse = await Repository.get(
                            `${publicApiUrl}/api/marketplace/vendors`
                        );
                        const vendors =
                            vendorResponse?.data?.data?.vendors || [];
                        const vendor = vendors.find(
                            v => v.id === data.product.company_id
                        );
                        if (vendor) {
                            data.product.company_name = vendor.name;
                            this.vendor = vendor;
                        } else {
                            data.product.company_name = 'Unknown Vendor';
                            this.vendor = null;
                        }
                    } catch (vendorError) {
                        console.error(
                            'Failed to load vendor data:',
                            vendorError
                        );
                        data.product.company_name = '';
                        this.vendor = null;
                    }
                }

                this.product = { ...data.product };

                // Fetch all products and display first 4
                try {
                    const allProductsResponse = await Repository.get(
                        `${publicApiUrl}/api/marketplace/products`
                    );

                    // The products are nested in data.data.products
                    let products = allProductsResponse?.data?.data?.products;

                    // If products is an object with data array inside, get the data
                    if (
                        products &&
                        typeof products === 'object' &&
                        !Array.isArray(products)
                    ) {
                        products = products.data || products;
                    }

                    console.log('Products found:', products);

                    const allProducts = Array.isArray(products) ? products : [];

                    // Filter products by same category and exclude current product
                    const sameCategoryProducts = allProducts.filter(
                        p =>
                            p.category_name === this.product.category_name &&
                            p.id !== this.product.id
                    );

                    this.look_like = sameCategoryProducts.slice(0, 4);
                    console.log(
                        'Related products (same category):',
                        this.look_like
                    );
                } catch (fetchError) {
                    console.error('Could not fetch products:', fetchError);
                    this.look_like = [];
                }

                this.loaded = true;
            } catch (error) {
                console.error('Failed to load product:', error);
                this.$router.replace('/pages/shop');
            }
        },

        onWishlistUpdated(newVal) {
            if (this.product) {
                this.product = {
                    ...this.product,
                    is_fav: newVal
                };
            }
        },

        toggleWishlist(productId) {
            if (!this.isAuthenticated) {
                this.$vToastify.info('Please login to add items to wishlist');
                this.$router.push('/pages/login');
                return;
            }

            const wishlistProducts = this.getWishlist || [];
            const isInWishlist = wishlistProducts.some(
                item => item.id === productId
            );

            if (isInWishlist) {
                this.removeFromWishlist(productId)
                    .then(() => {
                        this.$vToastify.success('Removed from Wishlist');
                    })
                    .catch(() => {
                        this.$vToastify.error('Failed to remove from wishlist');
                    });
            } else {
                const product = this.look_like.find(p => p.id === productId);
                if (product) {
                    this.addToWishlist(product)
                        .then(() => {
                            this.$vToastify.success('Added to Wishlist');
                        })
                        .catch(() => {
                            this.$vToastify.error('Failed to add to wishlist');
                        });
                }
            }
        },

        goToProduct(productId) {
            this.$router.push(`/product/default/${productId}`);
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

.row {
    display: flex;
    gap: 24px;
    align-items: flex-start;
}

.col {
    flex: 1;
    min-width: 0;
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

.card__pad {
    padding: 16px;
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

.product__img img {
    width: 100%;
    height: 100%;
    object-fit: contain;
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

.tag {
    display: inline-block;
    padding: 4px 8px;
    background: #d4e7f3;
    color: #245bff;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.tag.verified {
    background: #d0f0dc;
    color: #00a651;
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
    background: #3e3c6f;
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

.btn--block {
    display: block;
    width: 100%;
}

.btn--sm {
    padding: 6px 12px;
    font-size: 12px;
}

.section-title {
    font-size: 16px;
    font-weight: 900;
    color: var(--text);
    margin-bottom: 12px;
}

.sidebar {
    flex: 0 0 300px;
}

.vendor-avatar {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background: linear-gradient(135deg, #e6eeff 0%, #d4e8ff 100%);
    display: grid;
    place-items: center;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(36, 91, 255, 0.12);
}

.vendor-avatar__initial {
    font-weight: 900;
    color: #245bff;
    font-size: 20px;
    line-height: 1;
}

.vendor-avatar-img {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);
}

.vendor-avatar-img img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

@media (max-width: 1024px) {
    .grid--products {
        grid-template-columns: repeat(3, 1fr);
    }

    .sidebar {
        flex: 0 0 280px;
    }
}

@media (max-width: 768px) {
    .grid--products {
        grid-template-columns: repeat(2, 1fr);
    }

    .sidebar {
        flex: 1;
        min-width: 100%;
        margin-top: 16px;
    }

    .row {
        flex-direction: column;
    }

    .col {
        flex: 1;
    }
}

@media (max-width: 480px) {
    .grid--products {
        grid-template-columns: 1fr;
    }
}

/* Product Gallery Container Styles */
.product-gallery-container {
    width: 100%;
    overflow: hidden;
    background: #f4f4f8;
}

.product-gallery-container :deep(.product-gallery) {
    width: 100%;
}

.product-gallery-container :deep(.pgv-main) {
    max-height: 480px;
}

/* Related Products Image Styling */
.product__img {
    height: 200px;
    background: var(--muted);
    display: grid;
    place-items: center;
    color: rgba(17, 24, 39, 0.45);
    overflow: hidden;
    width: 100%;
    text-decoration: none;
    transition: opacity 0.2s;
}

.product__img:hover {
    opacity: 0.8;
}

.product-image {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
    display: block;
}

.product__title a:hover {
    text-decoration: underline;
}

/* RTL Support */
[dir='rtl'] .sidebar {
    order: -1;
}

[dir='rtl'] .related-header {
    flex-direction: row-reverse;
}

[dir='rtl'] .section-title {
    text-align: right;
}

[dir='rtl'] .product__meta {
    text-align: right;
}

[dir='rtl'] .product__title {
    text-align: right;
}

[dir='rtl'] .product__sub {
    text-align: right;
}

[dir='rtl'] .price-row {
    flex-direction: row-reverse;
}

[dir='rtl'] .product-card-actions {
    flex-direction: row-reverse;
}

[dir='rtl'] .vendor-header-row {
    direction: rtl;
}

[dir='rtl'] .vendor-meta-list {
    direction: rtl;
    text-align: right;
}
</style>
