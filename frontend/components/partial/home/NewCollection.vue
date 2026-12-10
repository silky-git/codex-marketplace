<template>
    <div class="container new new-arrivals">
        <div class="heading heading-flex mb-3">
            <div class="heading-left">
                <h2 class="title">{{ $t('ecommerce.TopSellers') }}</h2>
            </div>

            <div class="heading-right">
            </div>
        </div>
        <div class="tab-content tab-content-carousel just-action-icons-sm">
            <div class="tab-pane p-0 fade show active" id="new-all">
                <div class="swiper-carousel carousel-with-shadow swiper-1">
                    <div class="mb-0" v-swiper:swiper1="carouselSetting1">
                        <div class="swiper-wrapper">
                            <div
                                class="swiper-slide"
                                v-for="(product, index) in products"
                                :key="index"
                            >
                            
                                <product-nine :product="product"></product-nine>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-nav nav-side">
                        <div class="swiper-prev">
                            <i class="icon-angle-left"></i>
                        </div>
                        <div class="swiper-next">
                            <i class="icon-angle-right"></i>
                        </div>
                    </div>
                    <div class="swiper-dots mt-2"></div>
                </div>
            </div>
          </div>
    </div>
</template>
<script>
import Tabs from '~/components/elements/Tabs';
import ProductNine from '~/components/elements/products/ProductOne';
import { carouselSetting1 } from '~/utilities/carousel';

export default {
    components: {
        Tabs,
        ProductNine
    },
    props: {
        products: Array
    },
    data: function() {
        return {
            carouselSetting1: {
                ...carouselSetting1,
                slidesPerView: 5,
                navigation: {
                    nextEl: '.new .swiper-1 .swiper-next',
                    prevEl: '.new .swiper-1 .swiper-prev'
                },
                pagination: {
                    el: '.new .swiper-1 .swiper-dots',
                    clickable: true
                }
            },
            carouselSetting2: {
                ...carouselSetting1,
                slidesPerView: 5,
                navigation: {
                    nextEl: '.new .swiper-2 .swiper-next',
                    prevEl: '.new .swiper-2 .swiper-prev'
                }
            },
            carouselSetting3: {
                ...carouselSetting1,
                slidesPerView: 5,
                navigation: {
                    nextEl: '.new .swiper-3 .swiper-next',
                    prevEl: '.new .swiper-3 .swiper-prev'
                }
            },
            carouselSetting4: {
                ...carouselSetting1,
                slidesPerView: 5,
                navigation: {
                    nextEl: '.new .swiper-4 .swiper-next',
                    prevEl: '.new .swiper-4 .swiper-prev'
                }
            },
            carouselSetting5: {
                ...carouselSetting1,
                slidesPerView: 5,
                navigation: {
                    nextEl: '.new .swiper-5 .swiper-next',
                    prevEl: '.new .swiper-5 .swiper-prev'
                }
            }
        };
    },
    
};
</script>