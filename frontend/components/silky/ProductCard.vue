<template>
    <div class="card product">
        <router-link
            :to="`/product/default/${product.id}`"
            class="product__img"
        >
            <img v-if="productImage" :src="productImage" :alt="product.name" />
            <div v-else>Image</div>
        </router-link>
        <div class="product__meta">
            <div
                style="display: flex; gap: 8px; align-items: center; margin-bottom: 8px; flex-wrap: wrap;"
            >
                <span v-if="product.is_new || product.badge" class="tag">{{
                    t('new')
                }}</span>
                <span v-if="isVendorVerified" class="tag verified">{{
                    t('verified')
                }}</span>
            </div>

            <router-link
                :to="`/product/default/${product.id}`"
                class="product__title"
                >{{ product.name }}</router-link
            >

            <div class="product__sub-row">
                <p class="product__sub">
                    {{ categoryName }}
                </p>
                <router-link
                    v-if="vendorId"
                    :to="`/pages/vendor-store?vendor=${vendorId}`"
                    class="vendor-logo-link"
                    :title="vendorName || ''"
                    @click.native.stop
                >
                    <img
                        v-if="vendorLogo"
                        :src="vendorLogo"
                        :alt="vendorName || 'Vendor'"
                        class="vendor-logo-img"
                    />
                    <span v-else class="vendor-logo-placeholder">{{
                        vendorName ? vendorName.slice(0, 1).toUpperCase() : 'V'
                    }}</span>
                </router-link>
            </div>
            <div class="product__row" style="margin-bottom: 10px;">
                <div class="price" v-if="productPrice">
                    <CurrencySymbol />
                    {{ formatPrice(productPrice) }}
                    / <template v-if="unitName"> {{ unitName }}</template>
                </div>
                <div class="kpi" v-if="moqValue">
                    {{ t('moq') }} {{ moqValue
                    }}<template v-if="leadTime">
                        • {{ t('lead') }} {{ leadTime }}</template
                    >
                </div>
            </div>

            <!-- Show quantity controls if item is in cart -->
            <div v-if="cartItem" class="cart-controls">
                <!-- Show delete button only when at minimum quantity -->
                <button
                    v-if="isAtMinimumQuantity"
                    class="btn btn--icon btn--danger"
                    @click="removeFromCart"
                    type="button"
                    :disabled="btn_loading"
                    :title="t('removeFromCart')"
                >
                    <svg
                        width="16"
                        height="16"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path
                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"
                        ></path>
                        <line x1="10" y1="11" x2="10" y2="17"></line>
                        <line x1="14" y1="11" x2="14" y2="17"></line>
                    </svg>
                </button>

                <!-- Show minus button when above minimum quantity -->
                <button
                    v-else
                    class="btn btn--icon btn--secondary"
                    @click="decrementQuantity"
                    type="button"
                    :disabled="btn_loading"
                    :title="t('decreaseQuantity')"
                >
                    <svg
                        width="16"
                        height="16"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </button>

                <div class="quantity-display">{{ cartItem.quantity }}</div>

                <button
                    class="btn btn--icon btn--primary"
                    @click="incrementQuantity"
                    type="button"
                    :disabled="btn_loading || isMaxQuantityReached"
                    :title="t('increaseQuantity')"
                >
                    <svg
                        width="16"
                        height="16"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </button>

                <button
                    class="btn btn--secondary wishlist-icon-btn"
                    @click.prevent="addWishlist"
                    :title="t('wishlist')"
                    :class="{ active: isInWishlist }"
                    type="button"
                >
                    {{ isInWishlist ? '♥' : '♡' }}
                </button>
            </div>

            <!-- Show add to cart button if item is not in cart -->
            <div v-else class="button-group">
                <!-- Show Request for Quotation button if price is 0 or null -->
                <button
                    v-if="needsQuotation"
                    class="btn btn--primary"
                    @click="openQuotationModal"
                    type="button"
                >
                    {{ t('ecommerce.requestQuotation') }}
                </button>
                <!-- Show Add to Cart button if price is available -->
                <button
                    v-else
                    class="btn btn--primary"
                    @click="addCart"
                    type="button"
                    :disabled="btn_loading"
                >
                    <span v-if="!btn_loading">{{ t('addToCart') }}</span>
                    <span
                        v-if="btn_loading"
                        class="spinner-border spinner-border-sm"
                        role="status"
                        aria-hidden="true"
                    ></span>
                </button>
                <button
                    class="btn btn--secondary wishlist-icon-btn"
                    @click.prevent="addWishlist"
                    :title="t('wishlist')"
                    :class="{ active: isInWishlist }"
                    type="button"
                >
                    {{ isInWishlist ? '♥' : '♡' }}
                </button>
            </div>

            <div
                style="margin-top: 10px; margin-bottom: 6px; margin-right: 6px;"
            >
                <button
                    class="btn btn--ghost btn--block"
                    @click="$router.push(`/product/default/${product.id}`)"
                    type="button"
                >
                    {{ t('viewDetails') }}
                </button>
            </div>
        </div>

        <!-- Request Quotation Modal -->
        <modal
            :name="'request-quotation-modal-' + product.id"
            height="auto"
            width="760px"
            :scrollable="true"
            :adaptive="true"
            classes="rfq-modal"
        >
            <request-quotation-modal
                :product="product"
                @close="closeQuotationModal"
                @quotation-requested="onQuotationRequested"
            />
        </modal>
    </div>
</template>

<script>
import { mapState, mapActions, mapGetters } from 'vuex';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';
import RequestQuotationModal from '~/components/elements/modals/RequestQuotationModal.vue';
import Repository, { publicApiUrl, baseUrl } from '~/repositories/repository';

export default {
    name: 'ProductCard',
    components: {
        CurrencySymbol,
        RequestQuotationModal
    },
    props: {
        product: {
            type: Object,
            required: true
        },
        showVendor: {
            type: Boolean,
            default: true
        },
        categories: {
            type: Array,
            default: () => []
        },
        vendors: {
            type: Array,
            default: () => []
        }
    },
    data() {
        return {
            btn_loading: false
        };
    },
    computed: {
        ...mapState('wishlist2', {
            wishlistItems: state => state.data
        }),
        ...mapGetters('cart', ['canAddToCart', 'cartList']),
        ...mapGetters('login', ['isAuthenticated']),
        cartItem() {
            if (!this.cartList || !Array.isArray(this.cartList)) {
                return null;
            }
            return this.cartList.find(item => item.id === this.product.id);
        },
        isMaxQuantityReached() {
            if (!this.cartItem) return false;
            if (
                this.product.max_quantity &&
                this.cartItem.quantity >= this.product.max_quantity
            ) {
                return true;
            }
            if (
                this.product.maximum_quantity &&
                this.cartItem.quantity >= this.product.maximum_quantity
            ) {
                return true;
            }
            return false;
        },
        isAtMinimumQuantity() {
            if (!this.cartItem) return false;
            const minQty =
                this.product.minimum_quantity ||
                this.product.minimum_order_quantity ||
                this.product.moq ||
                1;
            return this.cartItem.quantity <= minQty;
        },
        productImage() {
            // Prefer first item from images[] array, fall back to picture/image/thumbnail
            return (
                (Array.isArray(this.product.images) &&
                    this.product.images[0]) ||
                this.product.picture ||
                this.product.image ||
                this.product.thumbnail ||
                null
            );
        },
        productPrice() {
            // API returns 'sale_price' field
            return this.product.sale_price || this.product.price || null;
        },
        vendorName() {
            // First try direct fields from API
            if (this.product.company_name) {
                return this.product.company_name;
            }
            if (this.product.company && this.product.company.name) {
                return this.product.company.name;
            }
            if (this.product.vendor && this.product.vendor.name) {
                return this.product.vendor.name;
            }
            if (this.product.vendor_name) {
                return this.product.vendor_name;
            }

            // Lookup from vendors array by company_id
            if (
                this.product.company_id &&
                this.vendors &&
                this.vendors.length > 0
            ) {
                const vendor = this.vendors.find(
                    v => v.id === this.product.company_id
                );
                if (vendor) {
                    return vendor.name;
                }
            }

            return null;
        },
        categoryName() {
            // First try direct fields from API
            if (this.product.category_name) {
                return this.product.category_name;
            }
            if (this.product.category && this.product.category.name) {
                return this.product.category.name;
            }

            // Lookup from categories array by category_id
            if (
                this.product.category_id &&
                this.categories &&
                this.categories.length > 0
            ) {
                const category = this.categories.find(
                    c => c.id === this.product.category_id
                );
                if (category) {
                    return category.name;
                }
            }

            return null;
        },
        unitName() {
            // Try various unit field names from API
            if (this.product.unit) {
                return this.product.unit;
            }

            return null;
        },
        isVendorVerified() {
            if (this.product.company && this.product.company.verified) {
                return true;
            }
            if (this.product.vendor && this.product.vendor.verified) {
                return true;
            }
            if (this.product.is_verified || this.product.verified) {
                return true;
            }
            return false;
        },
        vendorId() {
            if (this.product.company_id) return this.product.company_id;
            if (this.product.company && this.product.company.id)
                return this.product.company.id;
            if (this.product.vendor && this.product.vendor.id)
                return this.product.vendor.id;
            return null;
        },
        vendorLogo() {
            // Check nested objects on the product first
            if (
                this.product.company &&
                (this.product.company.image ||
                    this.product.company.picture ||
                    this.product.company.logo)
            ) {
                return (
                    this.product.company.image ||
                    this.product.company.picture ||
                    this.product.company.logo
                );
            }
            if (
                this.product.vendor &&
                (this.product.vendor.image ||
                    this.product.vendor.picture ||
                    this.product.vendor.logo)
            ) {
                return (
                    this.product.vendor.image ||
                    this.product.vendor.picture ||
                    this.product.vendor.logo
                );
            }
            if (this.product.company_logo) return this.product.company_logo;
            if (this.product.vendor_logo) return this.product.vendor_logo;

            // Look up from the vendors prop array (same as vendorName does)
            if (
                this.product.company_id &&
                this.vendors &&
                this.vendors.length > 0
            ) {
                const vendor = this.vendors.find(
                    v => v.id === this.product.company_id
                );
                if (vendor)
                    return (
                        vendor.image || vendor.picture || vendor.logo || null
                    );
            }

            return null;
        },
        moqValue() {
            return this.product.minimum_quantity || null;
        },
        leadTime() {
            if (this.product.lead_time) {
                return this.product.lead_time;
            }
            if (this.product.leadTime) {
                return this.product.leadTime;
            }
            if (this.product.delivery_time) {
                return this.product.delivery_time;
            }
            return null;
        },
        isInWishlist() {
            if (!this.wishlistItems || !Array.isArray(this.wishlistItems)) {
                return false;
            }
            return this.wishlistItems.some(item => item.id === this.product.id);
        },
        needsQuotation() {
            return !this.productPrice || this.productPrice === 0;
        }
    },
    methods: {
        ...mapActions('wishlist2', ['addToWishlist', 'fetchWishlist']),
        ...mapActions('cart', [
            'fetchCart',
            'addToCart',
            'updateCart',
            'deleteItem'
        ]),
        t(key) {
            // Handle both simple keys and nested keys like 'ecommerce.requestForQuotation'
            const translation =
                this.$i18n.t(key) || this.$i18n.t('ecommerce.' + key);
            return translation || key;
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
        async addCart() {
            this.btn_loading = true;
            const quantity =
                this.product.minimum_quantity ||
                this.product.minimum_order_quantity ||
                1;

            this.addToCart({
                product: this.product,
                quantity: quantity
            })
                .then(() => {
                    this.fetchCart();
                    this.$vToastify.success({
                        body: 'Added Successfully',
                        url: { path: '/pages/cart' }
                    });
                    this.btn_loading = false;
                })
                .catch(() => {
                    this.$vToastify.error(
                        "Sorry, you can't add that amount to the cart."
                    );
                    this.btn_loading = false;
                });
        },
        addWishlist() {
            if (!this.isAuthenticated) {
                this.$vToastify.info('Please login to add items to wishlist');
                return;
            }

            this.addToWishlist(this.product)
                .then(() => {
                    this.fetchWishlist();
                    this.$emit('wishlist-updated', {
                        id: this.product.id,
                        is_fav: !this.product.is_fav
                    });

                    this.$vToastify.success('Wishlist updated!');
                })
                .catch(() => {
                    this.$vToastify.error('Failed to update wishlist');
                });
        },
        async incrementQuantity() {
            if (!this.cartItem) return;

            this.btn_loading = true;
            const newQuantity = this.cartItem.quantity + 1;

            // Check max quantity
            const maxQty =
                this.product.max_quantity || this.product.maximum_quantity;
            if (maxQty && newQuantity > maxQty) {
                this.$vToastify.error(`Maximum quantity is ${maxQty}`);
                this.btn_loading = false;
                return;
            }

            const updatedItems = this.cartList.map(item => {
                if (item.id === this.product.id) {
                    return { ...item, quantity: newQuantity };
                }
                return item;
            });

            this.updateCart(updatedItems)
                .then(() => {
                    this.fetchCart();
                    this.btn_loading = false;
                })
                .catch(error => {
                    console.error('Update error:', error);
                    this.$vToastify.error('Failed to update quantity');
                    this.btn_loading = false;
                });
        },
        async decrementQuantity() {
            if (!this.cartItem) return;

            this.btn_loading = true;
            const minQty =
                this.product.minimum_quantity ||
                this.product.minimum_order_quantity ||
                this.product.moq ||
                1;
            const newQuantity = this.cartItem.quantity - 1;

            // Don't allow going below minimum quantity
            if (newQuantity < minQty) {
                this.btn_loading = false;
                return;
            }

            const updatedItems = this.cartList.map(item => {
                if (item.id === this.product.id) {
                    return { ...item, quantity: newQuantity };
                }
                return item;
            });

            this.updateCart(updatedItems)
                .then(() => {
                    this.fetchCart();
                    this.btn_loading = false;
                })
                .catch(error => {
                    console.error('Update error:', error);
                    this.$vToastify.error('Failed to update quantity');
                    this.btn_loading = false;
                });
        },
        async removeFromCart() {
            if (!this.cartItem) return;

            this.btn_loading = true;

            this.deleteItem(this.cartItem)
                .then(() => {
                    this.fetchCart();
                    this.$vToastify.success('Removed from cart');
                    this.btn_loading = false;
                })
                .catch(error => {
                    console.error('Delete error:', error);
                    this.$vToastify.error('Failed to remove from cart');
                    this.btn_loading = false;
                });
        },
        openQuotationModal() {
            this.$modal.show('request-quotation-modal-' + this.product.id);
        },
        closeQuotationModal() {
            this.$modal.hide('request-quotation-modal-' + this.product.id);
        },
        onQuotationRequested() {
            this.closeQuotationModal();
            this.$vToastify.success('Quotation request sent successfully');
        }
    }
};
</script>

<style scoped>
/* Override Silky theme for better product card layout */
.card {
    display: flex;
    flex-direction: column;
    /* height: 100%; */
    overflow: visible;
    box-shadow: var(--shadow-md);
}

.card:hover {
    box-shadow: var(--shadow-lg);
}

.product__img {
    height: 150px;
    border-radius: 8px 8px 0 0;
    width: 100%;
    overflow: hidden;
    flex-shrink: 0;
    background: var(--muted);
    display: flex;
    align-items: center;
    justify-content: center;

    @media (min-width: 480px) {
        height: 110px;
    }

    @media (min-width: 576px) {
        height: 130px;
    }

    @media (min-width: 768px) {
        height: 150px;
    }

    @media (min-width: 1200px) {
        height: 170px;
    }
}

.product__img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product__meta {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    padding: 10px 12px;

    @media (min-width: 480px) {
        padding: 7px 8px;
    }

    @media (min-width: 768px) {
        padding: 8px 10px;
    }

    @media (min-width: 992px) {
        padding: 10px 12px;
    }
}

.product__title {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    /* min-height: 32px; */
    /* margin-bottom: 6px; */
    font-size: 13px;
    line-height: 1.3;

    @media (min-width: 480px) {
        font-size: 14px;
        /* margin-bottom: 8px; */
    }

    @media (min-width: 768px) {
        /* min-height: 40px; */
        font-size: 15px;
        /* margin-bottom: 10px; */
    }

    @media (min-width: 1200px) {
        font-size: 16px;
    }
}

.product__sub-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 4px;
}

.vendor-logo-link {
    flex-shrink: 0;
    display: block;
    width: 40px;
    height: 40px;
    border-radius: 12px;
    overflow: hidden;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);
    background: #fff;
}

.vendor-logo-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.vendor-logo-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #e6eeff 0%, #d4e8ff 100%);
    color: #245bff;
    font-weight: 700;
    font-size: 16px;
}

.product__sub {
    flex-grow: 1;
    /* margin-bottom: 8px; */
    font-size: 11px;
    color: #666;

    @media (min-width: 480px) {
        font-size: 12px;
        /* margin-bottom: 10px; */
    }

    @media (min-width: 768px) {
        font-size: 13px;
        /* margin-bottom: 12px; */
    }

    @media (min-width: 1200px) {
        /* font-size: 14px; */
    }
}

.tag {
    display: inline-block;
    padding: 2px 6px;
    background: #021da5;
    color: white;
    border-radius: 3px;
    font-size: 9px;
    font-weight: 600;

    @media (min-width: 768px) {
        padding: 3px 8px;
        font-size: 10px;
    }
}

.tag.verified {
    background: #10b981;
}

.price {
    font-size: 14px;
    font-weight: 900;

    @media (min-width: 480px) {
        font-size: 15px;
    }

    @media (min-width: 768px) {
        font-size: 16px;
    }

    @media (min-width: 1200px) {
        font-size: 18px;
    }
}

/* Button group for Add to Cart + Wishlist */
.button-group {
    display: flex;
    gap: 6px;
    align-items: stretch;
    margin-bottom: 0;

    @media (min-width: 768px) {
        gap: 8px;
    }
}

/* Cart controls with quantity */
.cart-controls {
    display: flex;
    gap: 6px;
    align-items: stretch;
    margin-bottom: 0;

    @media (min-width: 768px) {
        gap: 8px;
    }
}

.btn--icon {
    width: 32px;
    min-width: 32px;
    max-width: 32px;
    padding: 0 !important;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;

    @media (min-width: 480px) {
        width: 34px;
        min-width: 34px;
        max-width: 34px;
    }

    @media (min-width: 768px) {
        width: 38px;
        min-width: 38px;
        max-width: 38px;
    }

    @media (min-width: 1200px) {
        width: 40px;
        min-width: 40px;
        max-width: 40px;
    }
}

.btn--icon svg {
    width: 14px;
    height: 14px;

    @media (min-width: 768px) {
        width: 16px;
        height: 16px;
    }
}

.btn--danger {
    background: #ffe5e5;
    border: 1px solid #ffcccc;
    color: #dc2626;
}

.btn--danger:hover:not(:disabled) {
    background: #ffcccc;
    border-color: #ff9999;
    color: #dc2626;
}

.btn--icon:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.quantity-display {
    flex: 1;
    min-width: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 6px;
    font-weight: 700;
    font-size: 14px;

    @media (min-width: 768px) {
        font-size: 16px;
    }
}

.button-group .btn--primary {
    flex: 1;
    min-width: 0;
    font-size: 10px;
    white-space: nowrap;
    padding: 6px 8px;

    @media (min-width: 480px) {
        font-size: 11px;
        padding: 8px 10px;
    }

    @media (min-width: 768px) {
        font-size: 12px;
        padding: 10px 12px;
    }

    @media (min-width: 1200px) {
        font-size: 14px;
        padding: 10px 16px;
    }
}

.btn--primary:hover {
    color: #fff !important;
}

/* Wishlist icon button */
.wishlist-icon-btn {
    width: 32px;
    min-width: 32px;
    max-width: 32px;
    padding: 0 !important;
    font-size: 14px;
    line-height: 1;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;

    @media (min-width: 480px) {
        width: 34px;
        min-width: 34px;
        max-width: 34px;
        font-size: 15px;
    }

    @media (min-width: 768px) {
        width: 38px;
        min-width: 38px;
        max-width: 38px;
        font-size: 16px;
    }

    @media (min-width: 1200px) {
        width: 40px;
        min-width: 40px;
        max-width: 40px;
        font-size: 18px;
    }
}

/* Wishlist button active state */
.wishlist-icon-btn.active {
    color: #29265f !important;
    border-color: #29265f !important;
    background: #f0f5ff !important;
}

.btn--ghost {
    font-size: 11px;
    padding: 6px 8px;

    @media (min-width: 480px) {
        font-size: 12px;
        padding: 8px 10px;
    }

    @media (min-width: 768px) {
        font-size: 13px;
        padding: 10px 12px;
    }

    @media (min-width: 1200px) {
        font-size: 14px;
        padding: 12px 16px;
    }
}

/* RTL Support */
[dir='rtl'] .product__meta {
    text-align: right;
    direction: rtl;
}

[dir='rtl'] .product__title {
    text-align: right;
}

[dir='rtl'] .product__sub {
    text-align: right;
}

[dir='rtl'] .product__row {
    flex-direction: row-reverse;
}

[dir='rtl'] .button-group {
    flex-direction: row-reverse;
}

[dir='rtl'] .cart-controls {
    flex-direction: row-reverse;
}
</style>
