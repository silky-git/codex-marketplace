<template>
    <div class="product product-2">
        <figure class="product-media">
            <span class="product-label label-circle label-new">New</span>
            <!-- <span class="product-label label-circle label-sale" v-if="product.sale_price">Sale</span>
            <span class="product-label label-circle label-top" v-if="product.top">Top</span> -->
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
                <!-- <img
                v-lazy="product.picture"
                    alt="Product"
                    :width="70"
                    :height="70"
                    class="product-image-hover"
                    v-if="product.sm_pictures[1]"
                /> -->
            </nuxt-link>
            <!-- v-if="product.stock !== 0" -->
            <div class="product-action-vertical" v-if="product">
                <button
                    class="btn-product-icon btn-wishlist"
                    :class="{ 'added-to-wishlist': product.is_fav }"
                    @click.prevent="addWishlist"
                >
                    <i
                        :class="product.is_fav ? 'icon-heart' : 'icon-heart-o'"
                    ></i>
                </button>
            </div>

            <!-- v-if="product.stock !== 0" -->
            <div class="product-action product-action-dark ">
                <!-- <nuxt-link
                    :to="'/product/' + product.id"
                    class="btn-product btn-cart btn-select text-center"
                    
                ></nuxt-link> -->
                <button
                    class="btn-product btn-cart"
                    title="Add To Cart"
                    v-if="!btn_loading"
                    :disabled="product.stock <= 0"
                    @click.prevent="addCart()"
                ></button>
                <span
                    v-if="btn_loading"
                    class="spinner-border spinner-border-sm"
                    role="status"
                    aria-hidden="true"
                ></span>
                <span>
                    |
                </span>
                <button
                    class="btn-product btn-quickview"
                    title="Quick view"
                    @click.prevent="quickView({ product: product })"
                ></button>
            </div>
        </figure>

        <div class="product-body">
            <!-- <div class="product-cat">
                <span v-for="(cat, index) of product.category" :key="index">
                    <nuxt-link
                        :to="{path: '/pages/shop', query: {category: cat.slug}}"
                    >{{ cat.name }}</nuxt-link>
                    {{ index < product.category.length - 1 ? ',' : '' }}
                </span>
            </div> -->
            <h3 class="product-title">
                <nuxt-link :to="'/product/default/' + product.id">{{
                    product.name
                }}</nuxt-link>
            </h3>

            <div class="product-price" key="outPrice">
                <span class="">
                    <CurrencySymbol />{{ product.sale_price.toFixed(2) }}</span
                >
            </div>

            <!-- <template v-else>
                <div class="product-price" v-if="minPrice == maxPrice">${{ minPrice.toFixed(2) }}</div>
                <template v-else>
                    <div class="product-price" v-if="product.variants.length == 0">
                        <span class="new-price">${{ minPrice.toFixed(2) }}</span>
                        <span class="old-price">${{ maxPrice.toFixed(2) }}</span>
                    </div>
                    <div
                        class="product-price"
                        v-else
                    >${{minPrice.toFixed(2)}}&ndash;${{maxPrice.toFixed(2)}}</div>
                </template>
            </template> -->

            <!-- <div class="ratings-container">
                <div class="ratings">
                    <div class="ratings-val" :style="{width: product.ratings * 20 + '%'}"></div>
                    <span class="tooltip-text">{{ product.ratings.toFixed(2) }}</span>
                </div>
                <span class="ratings-text">( {{ product.review }} Reviews )</span>
            </div> -->
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from 'vuex';
import Repository, { publicApiUrl } from '~/repositories/repository';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';
export default {
    props: {
        product: Object
    },

    components: {
        CurrencySymbol
    },

    data: function() {
        return {
            publicApiUrl: publicApiUrl,
            maxPrice: 0,
            minPrice: 99999,
            addressID: null,
            btn_loading: false
        };
    },
    computed: {
        ...mapGetters('cart', ['canAddToCart']),
        ...mapGetters('compare', ['isInCompare']),
        ...mapGetters('addresses', ['getAddresses'])
    },
    created: function() {},
    methods: {
        // ...mapActions('wishlist', ['addToWishlist']),
        ...mapActions('wishlist2', ['addToWishlist', 'fetchWishlist']),
        ...mapActions('compare', ['addToCompare']),
        ...mapActions('cart', ['fetchCart']),

        quickView: function() {
            this.$modal.show(
                () => import('~/components/elements/modals/QuickViewModal'),
                {
                    product: this.product
                },
                { width: '1030', height: 'auto', adaptive: true }
            );
        },
        addWishlist() {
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

        selectAddress(item) {
            this.addressID = item.id;
        },
        async addCart() {
            this.btn_loading = true;
            let data = new FormData();
            data.append('item_id', this.product.id);
            data.append('item_quantity', this.product.minimum_quantity);
            return Repository.post(`${baseUrl}/api/marketplace/cart`, data)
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
        }
    }
};
</script>

<style scoped>
.btn-wishlist.added-to-wishlist::before {
    display: none !important;
    /* content: none !important; */
}
.btn-wishlist i.icon-heart-o::before {
    content: none !important;
    display: none !important;
}
</style>
