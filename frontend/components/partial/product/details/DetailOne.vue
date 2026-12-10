<template>
    <div class="product-details" v-if="product">
        <div class="card__pad">
            <!-- Tags -->
            <div
                style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 16px;"
            >
                <span class="tag" v-if="product.badge">{{
                    product.badge
                }}</span>
                <span class="tag verified" v-if="product.is_verified">{{
                    $t('verified')
                }}</span>
            </div>

            <!-- Title -->
            <h1
                style="margin: 10px 0 8px; font-size: 26px; letter-spacing: -0.3px;"
            >
                {{ product.name }}
            </h1>

            <!-- Vendor, MOQ, Lead Time -->
            <div
                class="product-meta"
                style="color: var(--sub); font-size: 13px;"
            >
                <span v-if="product.company_name">
                    {{ $t('vendor') }}:
                    <strong>
                        <nuxt-link
                            :to="`/pages/shop?company_id=${product.company_id}`"
                            style="color: inherit; text-decoration: none;"
                        >
                            {{ product.company_name }}
                        </nuxt-link>
                    </strong>
                </span>
                <template v-if="product.moq">
                    &bull; {{ $t('moq') || 'MOQ' }}: {{ product.moq }}</template
                >
                <template v-if="product.lead_time">
                    &bull; {{ $t('lead') || 'Lead' }}:
                    {{ product.lead_time }}</template
                >
                <template v-if="product.unit">
                    &bull; {{ $t('ecommerce.unit') || 'Unit' }}:
                    {{ product.unit }}</template
                >
            </div>

            <!-- Price and Actions Row -->
            <div
                class="price-actions-row"
                style="margin-top: 16px; display: flex; justify-content: space-between; gap: 12px; align-items: center; flex-wrap: wrap;"
            >
                <div
                    v-if="product.sale_price"
                    class="product-price"
                    style="font-size: 22px; font-weight: 900;"
                >
                    <CurrencySymbol />
                    {{ formatPrice(product.sale_price || product.price) }}
                </div>

                <div
                    class="product-actions"
                    style="display: flex; gap: 10px; flex-wrap: wrap;"
                >
                    <button
                        class="btn btn--secondary btn--sm"
                        @click="openAddressModal"
                        title="Select Delivery Address"
                    >
                        {{ $t('selectAddress') || 'Select Address' }}
                    </button>

                    <button
                        class="btn btn--secondary btn--sm"
                        @click="openQuotationModal"
                        title="Request Quotation"
                    >
                        {{ $t('ecommerce.requestForQuotation') || 'RFQ' }}
                    </button>

                    <button
                        class="btn btn--ghost btn--sm"
                        @click.prevent="addWishlistAndRedirect"
                        v-if="
                            product &&
                                product.is_fav !== true &&
                                !wishlist_loading
                        "
                        title="Add to Wishlist"
                    >
                        ♡ {{ $t('ecommerce.wishlist') || 'Wishlist' }}
                    </button>
                    <button
                        v-else-if="
                            product &&
                                product.is_fav !== true &&
                                wishlist_loading
                        "
                        class="btn btn--ghost btn--sm"
                        disabled
                    >
                        <span
                            class="spinner-border spinner-border-sm"
                            role="status"
                            aria-hidden="true"
                        ></span>
                    </button>
                    <button
                        class="btn btn--ghost btn--sm"
                        @click.prevent="goToWishlist"
                        v-else-if="product && product.is_fav === true"
                        title="Go to Wishlist"
                    >
                        ♡ {{ $t('ecommerce.goToWishlist') || 'Go to Wishlist' }}
                    </button>
                </div>
            </div>

            <!-- Quantity and Add to Cart -->
            <div
                class="quantity-row"
                style="margin-top: 18px; display: flex; gap: 12px; align-items: center; justify-content: space-between; flex-wrap: wrap;"
            >
                <div style="display: flex; align-items: center; gap: 8px;">
                    <label
                        style="font-weight: 600; color: var(--text); white-space: nowrap;"
                    >
                        {{ $t('ecommerce.quantity') || 'Quantity' }}:
                    </label>
                    <quantity-input
                        :product="product"
                        :cartProduct="false"
                        @change-qty="changeQty"
                    ></quantity-input>
                </div>

                <button
                    class="btn btn--primary"
                    style="min-width: 180px; height: 44px; font-size: 14px;"
                    v-if="
                        product.stock > 0 && !btn_loading && product.sale_price
                    "
                    @click.prevent="addCart(0)"
                    title="Add to Cart"
                >
                    {{ $t('ecommerce.addToCart') || 'Add to Cart' }}
                </button>
                <button
                    v-else-if="product.stock > 0 && btn_loading"
                    class="btn btn--primary"
                    style="min-width: 180px; height: 44px; font-size: 14px;"
                    disabled
                >
                    <span
                        class="spinner-border spinner-border-sm"
                        role="status"
                        aria-hidden="true"
                    ></span>
                </button>
            </div>

            <!-- Address Selection Modal -->
            <modal
                name="address-selection-modal"
                class="v--modal-box v--modal"
                :width="600"
                :height="'auto'"
                :adaptive="true"
                :scrollable="true"
                classes="address-modal"
            >
                <div class="modal__panel" style="margin: 0; width: 100%;">
                    <div class="modal__head">
                        <div>
                            <h3 style="margin: 0; font-size: 18px;">
                                {{
                                    $t('selectAddressTitle') || 'Select Address'
                                }}
                            </h3>
                            <p
                                style="margin: 6px 0 0; color: #6B7280; font-size: 12px;"
                            >
                                {{
                                    $t('addressSub') ||
                                        'Choose your delivery address'
                                }}
                            </p>
                        </div>
                        <button
                            class="x"
                            @click="closeAddressModal"
                            aria-label="Close"
                        >
                            ×
                        </button>
                    </div>

                    <div class="modal__body">
                        <div
                            v-for="address in getAddresses"
                            :key="address.id"
                            class="card"
                            style="margin-bottom: 10px; padding: 12px; border-radius: 16px;"
                            :style="{
                                borderColor:
                                    addressID === address.id
                                        ? 'rgba(36,91,255,.45)'
                                        : '#E5E7EB',
                                background:
                                    addressID === address.id
                                        ? '#EEF2FF'
                                        : '#fff'
                            }"
                        >
                            <div
                                style="display: flex; justify-content: space-between; gap: 10px; align-items: flex-start; flex-wrap: wrap;"
                            >
                                <div style="flex: 1;">
                                    <div style="font-weight: 900;">
                                        {{ address.address }}
                                    </div>
                                    <div
                                        style="color: #6B7280; font-size: 12px; margin-top: 4px;"
                                    >
                                        {{ address.city_name
                                        }}<span v-if="address.state"
                                            >, {{ address.state }}</span
                                        >
                                        • {{ address.country_name }}
                                    </div>
                                </div>
                                <button
                                    class="btn btn--secondary btn--sm"
                                    @click="
                                        selectAddress(address);
                                        closeAddressModal();
                                    "
                                >
                                    {{ $t('select') || 'Select' }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="modal__foot">
                        <button
                            class="btn btn--ghost"
                            @click="closeAddressModal"
                        >
                            {{ $t('cancel') || 'Cancel' }}
                        </button>
                        <button
                            class="btn btn--primary"
                            @click="closeAddressModal"
                        >
                            {{ $t('done') || 'Done' }}
                        </button>
                    </div>
                </div>
            </modal>

            <!-- Message Vendor Button -->
            <!-- <div style="margin-top: 18px;">
                <nuxt-link
                    :to="
                        '/chat-vendor?vendor_id=' +
                            product.company_id +
                            '&product_id=' +
                            product.id +
                            '&product_name=' +
                            encodeURIComponent(product.name) +
                            '&product_image=' +
                            encodeURIComponent(product.picture) +
                            '&product_price=' +
                            product.sale_price
                    "
                    class="btn btn--primary btn--block"
                    title="Message Vendor"
                >
                    <i class="icon-facebook-messenger"></i> {{ $t('messageVendor') || 'Message Vendor' }}
                </nuxt-link>
            </div> -->

            <!-- Description/Specs -->
            <div
                style="margin-top: 18px; color: var(--sub); font-size: 13px; line-height: 1.8;"
            >
                <div
                    style="font-weight: 900; color: var(--text); margin-bottom: 6px;"
                >
                    {{ $t('description') || 'Description' }}
                </div>
                <p
                    class="product_description"
                    v-html="product.description || 'No description available'"
                ></p>
            </div>
        </div>

        <!-- Request Quotation Modal -->
        <modal
            name="request-quotation-modal"
            :width="760"
            :height="'auto'"
            :adaptive="true"
            :scrollable="true"
            classes="rfq-modal"
            @before-open="beforeOpenModal"
        >
            <request-quotation-modal
                :product="product"
                @close="closeQuotationModal"
                @quotation-requested="onQuotationRequested"
            />
        </modal>
    </div>
</template>
<!-- </a>
                            <nuxt-link
                                to="/shop/wishlist"
                                class="btn-product btn-wishlist added-to-wishlist"
                                title="Wishlist"
                                v-else
                                key="inWishlist"
                            >
                                <span>Go to Wishlist</span>
                            </nuxt-link>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
    </div>
</template> -->
<script>
import { VueSlideToggle } from 'vue-slide-toggle';
import { mapActions, mapGetters } from 'vuex';
import DropdownMenu from '~/components/elements/products/DropdownMenu.vue';
import QuantityInput from '~/components/elements/QuantityInput';
import Repository, { baseUrl } from '~/repositories/repository.js';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';
import RequestQuotationModal from '~/components/elements/modals/RequestQuotationModal.vue';

export default {
    components: {
        VueSlideToggle,
        QuantityInput,
        DropdownMenu,
        CurrencySymbol,
        RequestQuotationModal
    },
    props: {
        product: {
            type: Object
        },
        loading: Boolean
    },
    data: function() {
        return {
            baseUrl: baseUrl,
            btn_loading: false,
            wishlist_loading: false,
            variationGroup: [],
            selectableGroup: [],
            sizeArray: [],
            colorArray: [],
            selectedVariant: {
                color: null,
                colorName: null,
                price: null,
                size: null
            },
            maxPrice: 0,
            minPrice: 99999,
            qty: 1,
            qty2: 1,
            addressID: null
        };
    },
    watch: {
        product: {
            handler(newProduct) {
                if (newProduct) {
                    const minQty =
                        newProduct.minimum_quantity || newProduct.moq || 1;
                    this.qty = minQty;
                }
            },
            immediate: true
        }
    },
    computed: {
        // ...mapGetters('wishlist', ['getQty']),
        // ...mapGetters('compare', ['isInCompare']),
        ...mapGetters('addresses', ['getAddresses']),
        ...mapGetters('login', ['isAuthenticated']),
        showClear: function() {
            return this.selectedVariant.color || this.selectedVariant.size
                ? true
                : false;
        },
        showVariationPrice: function() {
            return this.selectedVariant.color && this.selectedVariant.size
                ? true
                : false;
        },
        isCartSticy: function() {
            return this.$route.path.includes('/product');
        }
    },
    created: function() {
        // Fetch addresses on component creation
        this.fetchAddresses();
        // let min = this.minPrice;
        // let max = this.maxPrice;
        // this.variationGroup = this.product.variants.reduce((acc, cur) => {
        //     cur.size.map(item => {
        //         acc.push({
        //             color: cur.color,
        //             colorName: cur.color_name,
        //             size: item.name,
        //             price: cur.price
        //         });
        //     });
        //     if (min > cur.price) min = cur.price;
        //     if (max < cur.price) max = cur.price;
        //     return acc;
        // }, []);
        // if (this.product.variants.length == 0) {
        //     min = this.product.sale_price
        //         ? this.product.sale_price
        //         : this.product.price;
        //     max = this.product.price;
        // }
        // this.minPrice = min;
        // this.maxPrice = max;
        // this.refreshSelectableGroup();
    },
    methods: {
        ...mapActions('wishlist2', ['addToWishlist', 'fetchWishlist']),
        ...mapActions('cart', ['fetchCart', 'addToCart']),
        ...mapActions('addresses', ['fetchAddresses']),
        // ...mapActions('compare', ['addToCompare']),
        selectAddress(item) {
            this.addressID = item.id;
        },
        refreshSelectableGroup: function() {
            let tempArray = [...this.variationGroup];
            if (this.selectedVariant.color) {
                tempArray = this.variationGroup.reduce((acc, cur) => {
                    if (this.selectedVariant.color !== cur.color) {
                        return acc;
                    }
                    return [...acc, cur];
                }, []);
            }

            this.sizeArray = tempArray.reduce((acc, cur) => {
                if (acc.findIndex(item => item.size == cur.size) !== -1)
                    return acc;
                return [...acc, cur];
            }, []);

            tempArray = [...this.variationGroup];
            if (this.selectedVariant.size) {
                tempArray = this.variationGroup.reduce((acc, cur) => {
                    if (this.selectedVariant.size !== cur.size) {
                        return acc;
                    }
                    return [...acc, cur];
                }, []);
            }

            this.colorArray = this.product.variants.reduce((acc, cur) => {
                if (
                    tempArray.findIndex(item => item.color == cur.color) == -1
                ) {
                    return [
                        ...acc,
                        {
                            color: cur.color,
                            colorName: cur.color_name,
                            price: cur.price,
                            disabled: true
                        }
                    ];
                }
                return [
                    ...acc,
                    {
                        color: cur.color,
                        colorName: cur.color_name,
                        price: cur.price,
                        disabled: false
                    }
                ];
            }, []);
        },
        selectColor: function(item) {
            if (item.color == this.selectedVariant.color) {
                this.selectedVariant = {
                    ...this.selectedVariant,
                    color: null,
                    colorName: null,
                    price: item.price
                };
            } else {
                this.selectedVariant = {
                    ...this.selectedVariant,
                    color: item.color,
                    colorName: item.colorName,
                    price: item.price
                };
            }
            this.refreshSelectableGroup();
        },
        selectSize: function() {
            if (this.selectedVariant.size == 'null') {
                this.selectedVariant = { ...this.selectedVariant, size: null };
            }
            this.refreshSelectableGroup();
        },
        changeQty: function(current) {
            this.qty = current;
        },
        changeQty2: function(current) {
            this.qty2 = current;
        },
        clearSelection: function() {
            this.selectedVariant = {
                ...this.selectedVariant,
                color: null,
                colorName: null,
                size: null
            };
            this.refreshSelectableGroup();
        },

        addWishlistAndRedirect() {
            if (!this.isAuthenticated) {
                this.$vToastify.info('Please login to add items to wishlist');
                this.$router.push({
                    path: '/pages/login',
                    query: { redirect: this.$route.fullPath }
                });
                return;
            }
            if (!this.product || !this.product.id) {
                this.$vToastify.error('Product not ready');
                return;
            }

            this.wishlist_loading = true;
            this.addToWishlist(this.product)
                .then(() => {
                    this.$emit('wishlist-updated', true);

                    this.fetchWishlist();
                    this.$vToastify.success('Added to Wishlist!');
                })
                .catch(() => {
                    this.$vToastify.error('Something went wrong!');
                })
                .finally(() => {
                    this.wishlist_loading = false;
                });
        },

        goToWishlist() {
            if (this.$router && typeof this.$router.push === 'function') {
                this.$router.push('/shop/wishlist');
            } else {
                this.$vToastify.error('Navigation failed.');
            }
        },

        addCart: function(index = 0) {
            this.btn_loading = true;
            let quantity = index == 0 ? this.qty : this.qty2;

            // Enforce min/max constraints
            const minQty =
                this.product.minimum_quantity || this.product.moq || 1;
            const maxQty =
                this.product.maximum_quantity || this.product.stock || 999;

            if (quantity < minQty) {
                quantity = minQty;
                this.$vToastify.warning(`Minimum quantity is ${minQty}`);
            } else if (quantity > maxQty) {
                quantity = maxQty;
                this.$vToastify.warning(`Maximum quantity is ${maxQty}`);
            }

            this.addToCart({
                product: this.product,
                quantity: quantity,
                addressId: this.isAuthenticated ? this.addressID : null
            })
                .then(() => {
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

        openQuotationModal() {
            this.$modal.show('request-quotation-modal');
        },

        closeQuotationModal() {
            this.$modal.hide('request-quotation-modal');
        },

        beforeOpenModal(event) {
            if (!this.isAuthenticated) {
                this.$vToastify.info('Please login to request for quotation');
                this.$router.push({
                    path: '/pages/login',
                    query: { redirect: this.$route.fullPath }
                });
                return;
            }
            // Optional: Handle modal opening
            console.log('Opening quotation modal', event);
        },

        openAddressModal() {
            this.$modal.show('address-selection-modal');
        },

        closeAddressModal() {
            this.$modal.hide('address-selection-modal');
        },

        onQuotationRequested() {
            this.$emit('quotation-requested');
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
.product_description {
    min-height: auto;
    margin: 0;
    line-height: 1.6;
}

.product-details {
    width: 100%;
}

.btn {
    height: 40px;
    padding: 0 14px;
    border-radius: 12px;
    border: 1px solid transparent;
    background: transparent;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    font-weight: 800;
    font-size: 13px;
    transition: all 0.2s;
    font-family: inherit;
}

.btn--primary {
    background: #29265f;
    color: #fff;
}

.btn--primary:hover {
    background: #3e3c6f;
}

.btn--secondary {
    border-color: rgba(62, 60, 111, 0.35);
    color: #29265f;
    background: #fff;
}

.btn--secondary:hover {
    background: #eef2ff;
}

.btn--ghost {
    background: #f3f4f6;
    color: #111827;
    border-color: #e5e7eb;
}

.btn--ghost:hover {
    background: #e9eef5;
}

.btn--sm {
    height: 34px;
    font-size: 12px;
    border-radius: 10px;
    padding: 0 12px;
}

.modal {
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: rgba(11, 18, 32, 0.35);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 24px;
}

.modal.open {
    display: flex;
}

.modal__panel {
    width: 100%;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 20px;
    box-shadow: 0 14px 30px rgba(15, 23, 42, 0.16);
    overflow: hidden;
    max-height: 80vh;
    display: flex;
    flex-direction: column;
}

.modal__head {
    padding: 18px 18px 12px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    flex-shrink: 0;
}

.modal__head h3 {
    margin: 0;
    font-size: 18px;
}

.modal__head p {
    margin: 6px 0 0;
    color: #6b7280;
    font-size: 12px;
}

.modal__body {
    padding: 0 18px 18px;
    overflow-y: auto;
    flex: 1;
}

.modal__foot {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 18px 18px;
    border-top: 1px solid #e5e7eb;
    background: #fff;
    flex-shrink: 0;
}

.x {
    border: 0;
    background: transparent;
    color: #6b7280;
    font-size: 20px;
    cursor: pointer;
    padding: 0;
}

.card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
}

ul {
    padding-right: 40px !important;
    list-style: disc !important;
}

/* RTL Support */
[dir='rtl'] .product-meta {
    direction: rtl;
    text-align: right;
}

[dir='rtl'] .price-actions-row {
    flex-direction: row-reverse;
}

[dir='rtl'] .product-price {
    direction: ltr;
    text-align: right;
}

[dir='rtl'] .product-actions {
    flex-direction: row-reverse;
}

[dir='rtl'] .quantity-row {
    direction: rtl;
}

[dir='rtl'] .modal__head {
    direction: rtl;
}

[dir='rtl'] .modal__head h3,
[dir='rtl'] .modal__head p {
    text-align: right;
}

[dir='rtl'] .modal__foot {
    flex-direction: row-reverse;
}

[dir='rtl'] .modal__body {
    direction: rtl;
}

[dir='rtl'] .card > div {
    direction: rtl;
    text-align: right;
}
</style>
