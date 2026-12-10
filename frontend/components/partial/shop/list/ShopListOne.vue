<template>
    <div class="products mb-3">
        <p
            class="no-results"
            v-if="products.length === 0 && loaded"
        >No products matching your selection.</p>

        <template v-else>
           
            <div class="row"  key="grid">
                <template v-if="!loaded">
                    <div class="skel-pro" :class="gridClass" v-for="item in fakeArray" :key="item"></div>
                </template>
                <template v-else>
                    <div :class="gridClass" v-for="(product, index) in products" :key="index">
                        <product-nine
                            :product="product"
                            class="w-100"
                            @wishlist-updated="onWishlistUpdate"
                        />

                    </div>
                </template>
            </div>
        </template>
    </div>
</template>
<script>
import ProductNine from '~/components/elements/products/ProductNine';
export default {
    components: {
        ProductNine
    },
    props: {
        products: Array,
        perPage: Number,
        loaded: Boolean
    },
    data() {
        return {
            localProducts: []
        };
    },
    watch: {
        products: {
            immediate: true,
            handler(val) {
                this.localProducts = [...val];
            }
        }
    },
    computed: {
        type: function() {
            return this.$route.params.type;
        },
        gridClass: function() {
                return 'col-6 col-md-4 col-lg-4 col-xl-3';
        },
        fakeArray: function() {
            let temp = [];
            for (let i = 0; i < this.perPage; i++) {
                temp.push(i);
            }
            return temp;
        }
    },
    methods: {
        onWishlistUpdate({ id, is_fav }) {
            const index = this.localProducts.findIndex(p => p.id === id);
            if (index !== -1) {
                this.$set(this.localProducts, index, {
                    ...this.localProducts[index],
                    is_fav
                });
            }
        }
    }
};
</script>