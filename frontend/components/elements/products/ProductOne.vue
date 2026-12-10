<template>
    <div class="product product-2">
        <figure class="product-media">
            <span class="product-label label-circle label-new">New</span>
            <span
                class="product-label label-circle label-out"
                v-if="product.stock <= 0"
                >Out Of Stock</span
            >

            <nuxt-link :to="'/product/default/' + product.id">
                <img
                    v-lazy="product.picture"
                    alt="Product"
                    :width="50"
                    :height="50"
                    class="product-image"
                />
            </nuxt-link>
            <div class="product-action-vertical">
                <nuxt-link
                    to="/shop/wishlist"
                    class="btn-product-icon btn-wishlist added-to-wishlist"
                    v-if="product.is_fav"
                    key="inWishlist"
                >
                    <span>go to wishlist</span>
                </nuxt-link>
                <a
                    href="javascript:;"
                    class="btn-product-icon btn-wishlist"
                    v-else
                    key="notInWishlist"
                >
                    <span>add to wishlist</span>
                </a>
            </div>
        </figure>

        <div class="product-body">
            <h3 class="product-title">
                <nuxt-link :to="'/product/default/' + product.id">{{
                    product.name
                }}</nuxt-link>
            </h3>

            <div class="product-price" key="outPrice">
                <span class=""
                    ><CurrencySymbol />
                    {{ product.sale_price.toFixed(2) }}</span
                >
            </div>
        </div>
    </div>
</template>
<script>
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';
import { publicApiUrl } from '~/repositories/repository';

export default {
    props: {
        product: Object
    },
    components: {
        CurrencySymbol
    },
    data: function() {
        return {
            publicApiUrl: publicApiUrl
        };
    }
};
</script>
