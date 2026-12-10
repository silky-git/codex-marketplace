<template>
    <div class="dropdown cart-dropdown">
        <nuxt-link to="/pages/cart" class="dropdown-toggle">
            <div class="icon">
                <i class="icon-shopping-cart"></i>
                <span class="cart-count">{{ getQty }}</span>
            </div>
            <p class="text-white">{{ $t('ecommerce.cart') }}</p>
        </nuxt-link>

        <div
            class="dropdown-menu dropdown-menu-right"
            v-if="cart.length > 0"
            key="hasCart"
        >
            <div class="dropdown-cart-products">
                <div
                    class="d-flex align-items-center my-2"
                    v-for="(product, index) in cart"
                    :key="index"
                >
                    <a
                        href="#"
                        class="mx-2"
                        title="Remove Product"
                        @click.prevent="deleteItem(product)"
                    >
                        <i class="icon-close"></i>
                    </a>
                    <figure class="">
                        <nuxt-link
                            :to="'/product/default/' + product.id"
                            class="product-image mx-2"
                        >
                            <img
                                v-lazy="product.picture"
                                alt="Product"
                                :width="60"
                                :height="60"
                            />
                        </nuxt-link>
                    </figure>
                    <div class="d-flex flex-column align-items-end w-100">
                        <h4 class="product-title">
                            <nuxt-link :to="'/product/default/' + product.id">{{
                                product.name
                            }}</nuxt-link>
                        </h4>

                        <span class="cart-product-info">
                            <span class="cart-product-qty">{{
                                product.qty
                            }}</span>
                            x ${{
                                product.sale_price
                                    ? product.sale_price.toFixed(2)
                                    : product.price.toFixed(2)
                            }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <span>{{ $t('ecommerce.total') }}</span>

                <span class="cart-total-price"
                    ><CurrencySymbol /> {{ getTotal.toFixed(2) }}</span
                >
            </div>

            <div class="dropdown-cart-action">
                <nuxt-link to="/pages/cart" class="btn btn-primary">{{
                    $t('ecommerce.cart')
                }}</nuxt-link>
                <nuxt-link
                    to="/shop/checkout"
                    class="btn btn-outline-primary-2"
                >
                    <span>{{ $t('ecommerce.checkout') }}</span>
                    <i class="icon-long-arrow-right mx-2"></i>
                </nuxt-link>
            </div>
        </div>
        <div class="dropdown-menu dropdown-menu-right" v-else key="noCart">
            <p class="text-center">{{ $t('CartEmpty') }}</p>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from 'vuex';
import Repository, { baseUrl } from '~/repositories/repository';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    data: function() {
        return {
            baseUrl: baseUrl,
            cart: []
        };
    },
    components: {
        CurrencySymbol
    },
    computed: {
        ...mapGetters('cart', ['cartList', 'getTotal', 'getQty'])
    },
    methods: {
        ...mapActions('cart', ['fetchCart']),
        deleteItem(product) {
            Repository.delete(
                `${baseUrl}/api/marketplace/cart/${product.id}`
            ).then(() => {
                this.fetchCart();
            });
        }
    },
    watch: {
        cartList(newval) {
            this.cart = newval;
        }
    }
};
</script>
