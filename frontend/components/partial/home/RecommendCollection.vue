<template>
    <div class="container for-you">
        <div class="heading heading-flex mb-3">
            <div class="heading-left">
              <h2 class="title">{{ $t('NewArrivals') }}</h2>
            </div>

            <div class="heading-right">
                <nuxt-link to="/pages/shop" class="title-link">
                    {{$t('ecommerce.ViewAllRecommendadion')}}
                    <i class="icon-long-arrow-right"></i>
                </nuxt-link>
            </div>
        </div>

        <div class="products">
            <div class="row justify-content-center">
                <div
                    class="col-6 col-md-4 col-lg-3"
                    v-for="(product, index) in products.slice(0, 8)"
                    :key="index"
                >
                    <product-nine :product="product"></product-nine>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import ProductNine from '~/components/elements/products/ProductNine';

export default {
    components: {
        ProductNine
    },
    props: {
        products: Array
    }
};
</script>