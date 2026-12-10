<template>
    <main class="page">
        <div class="container-index">
            <!-- banner -->
            <section class="intro-slider-container mb-3">
                <div class="intro-slider swiper-carousel swiper-1">
                    <div v-swiper:swiper1="carouselSetting1">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div
                                    class="intro-slide swiper-lazy"
                                    :data-background="
                                        '/images/home/sliders/image-1.png'
                                    "
                                    :style="{
                                        backgroundImage:
                                            'url(/images/home/sliders/image-1.png)'
                                    }"
                                ></div>
                            </div>
                            <div class="swiper-slide">
                                <div
                                    class="intro-slide swiper-lazy"
                                    :data-background="
                                        '/images/home/sliders/image-2.png'
                                    "
                                    :style="{
                                        backgroundImage:
                                            'url(/images/home/sliders/image-2.png)'
                                    }"
                                ></div>
                            </div>
                            <div class="swiper-slide">
                                <div
                                    class="intro-slide swiper-lazy"
                                    :data-background="
                                        '/images/home/sliders/new-image-3.png'
                                    "
                                    :style="{
                                        backgroundImage:
                                            'url(/images/home/sliders/new-image-3.png)'
                                    }"
                                ></div>
                            </div>
                        </div>
                    </div>

                    <div class="intro-overlay"></div>

                    <!-- Fixed Content -->
                    <div class="intro-fixed-content">
                        <div class="intro-text-block">
                            <h1 class="intro-title">
                                {{ $t('heroTitleA') }}<br />
                                <span class="intro-highlight">{{
                                    $t('heroTitleB')
                                }}</span>
                            </h1>
                            <h3 class="intro-subtitle">{{ $t('heroSub') }}</h3>
                            <div class="intro-buttons">
                                <nuxt-link
                                    class="btn btn-primary-slide"
                                    to="/pages/shop"
                                    >{{ $t('exploreProduct') }}</nuxt-link
                                >
                                <nuxt-link
                                    class="btn btn-secondary-slide"
                                    to="/pages/vendors"
                                    >{{ $t('browseVendors') }}</nuxt-link
                                >
                            </div>
                            <!-- <div class="chips-wrapper">
                <button class="chip" :class="{active:!activeCat}" @click="activeCat=null">{{ $t('category') }}: All</button>
                <button v-for="c in categories" :key="c.id"
                  class="chip" :class="{active:activeCat===c.id}"
                  @click="activeCat=c.id">
                  {{ c.name }}
                </button>
              </div> -->
                        </div>
                    </div>

                    <!-- Navigation Controls -->
                    <div class="swiper-nav nav-rounded">
                        <div class="swiper-prev">
                            <i class="icon-angle-left"></i>
                        </div>
                        <div class="swiper-next">
                            <i class="icon-angle-right"></i>
                        </div>
                    </div>
                    <div class="swiper-dots swiper-dots-inner"></div>
                </div>
            </section>

            <!-- Featured Categories Section -->
            <section class="featured-categories-section">
                <h2 class="featured-categories-title">
                    {{ $t('featuredCategories') }}
                </h2>
                <div
                    v-if="
                        featuredCategoriesFromAPI &&
                            featuredCategoriesFromAPI.length > 0
                    "
                    class="category-swiper-container"
                >
                    <div
                        v-swiper:swiperCategories="carouselSettingCategories"
                        class="swiper-carousel swiper-container-category"
                        @mouseenter="pauseSwiper('swiperCategories')"
                        @mouseleave="resumeSwiper('swiperCategories')"
                    >
                        <div class="swiper-wrapper">
                            <div
                                v-for="(cat, index) in displayCategories"
                                :key="'cat-' + cat.id + '-' + index"
                                class="swiper-slide"
                            >
                                <div
                                    class="category-slide-card"
                                    :style="{
                                        backgroundImage: cat.image
                                            ? `url(${cat.image})`
                                            : 'none',
                                        backgroundColor: cat.image
                                            ? 'transparent'
                                            : '#f5f5f5'
                                    }"
                                    @click="
                                        $router.push(
                                            `/pages/shop?category_id=${cat.id}`
                                        )
                                    "
                                >
                                    <div class="category-overlay"></div>
                                    <span
                                        v-if="cat.is_featured"
                                        class="category-badge"
                                        >{{ $t('saudiMade') }}</span
                                    >
                                    <div class="category-content">
                                        <h3 class="category-title">
                                            {{ cat.name }}
                                        </h3>
                                        <p
                                            v-if="cat.description"
                                            class="category-description"
                                        >
                                            {{ cat.description }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-nav nav-rounded">
                        <div class="swiper-prev category-swiper-prev">
                            <i class="icon-angle-left"></i>
                        </div>
                        <div class="swiper-next category-swiper-next">
                            <i class="icon-angle-right"></i>
                        </div>
                    </div>
                </div>

                <div
                    v-else-if="loadingCategories"
                    style="display:flex;justify-content:center;align-items:center;min-height:400px;"
                >
                    <div
                        class="spinner-border"
                        role="status"
                        style="width:3rem;height:3rem;"
                    >
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>

                <div v-else class="card">
                    <div class="empty">
                        <div class="empty__icon">∅</div>
                        <div
                            style="font-weight:900;color:var(--text);margin-bottom:6px;"
                        >
                            {{ $t('emptyTitle') }}
                        </div>
                        <div>{{ $t('emptyHint') }}</div>
                    </div>
                </div>
            </section>

            <!-- Featured Vendors Section -->
            <section class="featured-vendors-section">
                <h2 class="featured-vendors-title">
                    {{ $t('featuredVendors') || 'Featured Vendors' }}
                </h2>
                <div
                    v-if="featuredVendors && featuredVendors.length > 0"
                    class="vendor-swiper-container"
                >
                    <div
                        v-swiper:swiperVendors="carouselSettingVendors"
                        class="swiper-carousel swiper-container-vendor"
                        @mouseenter="pauseSwiper('swiperVendors')"
                        @mouseleave="resumeSwiper('swiperVendors')"
                    >
                        <div class="swiper-wrapper">
                            <div
                                v-for="(vendor, index) in displayVendors"
                                :key="'vendor-' + vendor.id + '-' + index"
                                class="swiper-slide"
                            >
                                <div
                                    class="vendor-slide-card"
                                    @click="
                                        $router.push(
                                            `/pages/vendor-store?vendor=${vendor.id}`
                                        )
                                    "
                                >
                                    <div class="vendor-circle">
                                        <img
                                            v-if="vendor.image || vendor.logo"
                                            :src="vendor.image || vendor.logo"
                                            :alt="
                                                vendor.name ||
                                                    vendor.company_name
                                            "
                                            class="vendor-image"
                                        />
                                        <div v-else class="vendor-placeholder">
                                            {{
                                                (
                                                    vendor.name ||
                                                    vendor.company_name ||
                                                    'V'
                                                )
                                                    .charAt(0)
                                                    .toUpperCase()
                                            }}
                                        </div>
                                    </div>
                                    <p class="vendor-name">
                                        {{ vendor.name || vendor.company_name }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-nav nav-rounded">
                        <div class="swiper-prev vendor-swiper-prev">
                            <i class="icon-angle-left"></i>
                        </div>
                        <div class="swiper-next vendor-swiper-next">
                            <i class="icon-angle-right"></i>
                        </div>
                    </div>
                </div>
                <div
                    v-else-if="loadingVendors"
                    style="display:flex;justify-content:center;align-items:center;min-height:250px;"
                >
                    <div
                        class="spinner-border"
                        role="status"
                        style="width:3rem;height:3rem;"
                    >
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
                <div v-else class="card">
                    <div class="empty">
                        <div class="empty__icon">∅</div>
                        <div
                            style="font-weight:900;color:var(--text);margin-bottom:6px;"
                        >
                            {{ $t('emptyTitle') }}
                        </div>
                        <div>{{ $t('emptyHint') }}</div>
                    </div>
                </div>
            </section>

            <!-- Polymer Items Section -->
            <!-- <div
                style="display:flex;align-items:center;justify-content:space-between;gap:12px;"
            >
                <h2 style="margin:0;font-size:18px;font-weight:900;">
                    Polymer Items
                </h2>
                <nuxt-link
                    class="btn btn--secondary btn--sm"
                    to="/pages/shop"
                    >{{ $t('viewAll') }}</nuxt-link
                >
            </div>

            <div style="height:12px"></div>
            <div v-if="polymerItems.length" class="grid grid--products">
                <silky-product-card
                    v-for="p in polymerItems"
                    :key="p.id"
                    :product="p"
                    :categories="categories"
                />
            </div>
            <div v-else class="card">
                <div class="empty">
                    <div class="empty__icon">∅</div>
                    <div
                        style="font-weight:900;color:var(--text);margin-bottom:6px;"
                    >
                        {{ $t('emptyTitle') }}
                    </div>
                    <div>{{ $t('emptyHint') }}</div>
                </div>
            </div> -->

            <!-- Polymer Vendors Section -->
            <!-- <h2
                style="margin:0;font-size:18px;font-weight:900;margin-bottom:18px;"
            >
                Polymer Vendors
            </h2>
            <div v-if="vendors.length" class="vendors-carousel">
                <swiper :options="swiperOptions" class="swiper-container">
                    <swiper-slide v-for="v in vendors" :key="v.id">
                        <div class="vendor-circle">
                            <img
                                v-if="v.image"
                                :src="v.image"
                                :alt="v.name"
                                class="vendor-image"
                            />
                            <div v-else class="vendor-placeholder">
                                {{ v.name.charAt(0) }}
                            </div>
                        </div>
                        <p class="vendor-name">{{ v.name }}</p>
                    </swiper-slide>
                    <div class="swiper-button-prev" slot="button-prev"></div>
                    <div class="swiper-button-next" slot="button-next"></div>
                </swiper>
            </div>
            <div v-else class="card">
                <div class="empty">
                    <div class="empty__icon">∅</div>
                    <div
                        style="font-weight:900;color:var(--text);margin-bottom:6px;"
                    >
                        {{ $t('emptyTitle') }}
                    </div>
                    <div>{{ $t('emptyHint') }}</div>
                </div>
            </div> -->

            <!-- <div style="height:36px"></div> -->

            <!-- Featured Products Section -->
            <div
                style="display:flex;align-items:center;justify-content:space-between;gap:12px;"
            >
                <h2 style="margin:0;font-size:18px;font-weight:900;">
                    {{ $t('featured') }}
                </h2>
                <nuxt-link
                    class="btn btn--secondary btn--sm"
                    to="/pages/shop"
                    >{{ $t('viewAll') }}</nuxt-link
                >
            </div>

            <div style="height:12px"></div>
            <div v-if="!loading && list.length" class="grid grid--products">
                <silky-product-card
                    v-for="p in list"
                    :key="p.id"
                    :product="p"
                    :categories="categories"
                />
            </div>
            <div v-else-if="!loading && !list.length" class="card">
                <div class="empty">
                    <div class="empty__icon">∅</div>
                    <div
                        style="font-weight:900;color:var(--text);margin-bottom:6px;"
                    >
                        {{ $t('emptyTitle') }}
                    </div>
                    <div>{{ $t('emptyHint') }}</div>
                </div>
            </div>
            <div
                v-else
                style="display:flex;justify-content:center;align-items:center;min-height:400px;"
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
import { mapActions, mapGetters } from 'vuex';
import SilkyProductCard from '~/components/silky/ProductCard';
import Carousel from '~/components/elements/Carousel';
import Repository, { publicApiUrl } from '~/repositories/repository.js';

export default {
    name: 'home',
    components: {
        SilkyProductCard,
        Carousel
    },
    data() {
        return {
            activeCat: null,
            products: [],
            vendors: [],
            polymerItems: [],
            featuredCategoriesFromAPI: [],
            featuredVendors: [],
            loading: false,
            loadingCategories: false,
            loadingVendors: false,
            carouselSetting1: {
                slidesPerView: 1,
                loop: true,
                loopAdditionalSlides: 1,
                spaceBetween: 0,
                watchSlidesProgress: true,
                watchSlidesVisibility: true,
                preloadImages: false,
                lazy: {
                    loadPrevNext: true,
                    loadPrevNextAmount: 2
                },
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false
                },
                speed: 500,
                pagination: {
                    clickable: true,
                    el: '.swiper-dots'
                },
                navigation: {
                    nextEl: '.swiper-next',
                    prevEl: '.swiper-prev'
                },
                breakpoints: {
                    320: {
                        slidesPerView: 1
                    },
                    480: {
                        slidesPerView: 1
                    },
                    768: {
                        slidesPerView: 1
                    },
                    1024: {
                        slidesPerView: 1
                    },
                    1200: {
                        slidesPerView: 1
                    }
                }
            },
            carouselSettingCategories: {
                slidesPerView: 'auto',
                loop: true,
                spaceBetween: 24,
                autoplay: {
                    delay: 2500,
                    disableOnInteraction: false
                },
                speed: 500,
                navigation: {
                    nextEl: '.category-swiper-next',
                    prevEl: '.category-swiper-prev'
                }
            },
            carouselSettingVendors: {
                slidesPerView: 'auto',
                loop: true,
                spaceBetween: 20,
                autoplay: {
                    delay: 2200,
                    disableOnInteraction: false
                },
                speed: 500,
                navigation: {
                    nextEl: '.vendor-swiper-next',
                    prevEl: '.vendor-swiper-prev'
                }
            }
        };
    },
    computed: {
        list() {
            const filtered = this.activeCat
                ? this.products.filter(p => p.category_name === this.activeCat)
                : this.products;
            return filtered.slice(0, 18);
        },
        displayCategories() {
            // Duplicate items if less than 10 for smooth looping
            if (this.featuredCategoriesFromAPI.length === 0) return [];
            if (this.featuredCategoriesFromAPI.length < 10) {
                return [
                    ...this.featuredCategoriesFromAPI,
                    ...this.featuredCategoriesFromAPI,
                    ...this.featuredCategoriesFromAPI
                ];
            }
            return this.featuredCategoriesFromAPI;
        },
        displayVendors() {
            // Duplicate items if less than 10 for smooth looping
            if (this.featuredVendors.length === 0) return [];
            if (this.featuredVendors.length < 10) {
                return [
                    ...this.featuredVendors,
                    ...this.featuredVendors,
                    ...this.featuredVendors
                ];
            }
            return this.featuredVendors;
        },
        ...mapGetters('categories', ['categories'])
    },
    created() {
        this.getProducts();
        this.getVendors();
        this.getPolymerItems();
        this.getFeaturedCategories();
        this.getFeaturedVendors();
        this.fetchCart();
        this.fetchWishlist();
        this.fetchAddresses();
        this.fetchCategories();
    },
    methods: {
        ...mapActions('cart', ['fetchCart']),
        ...mapActions('wishlist2', ['fetchWishlist']),
        ...mapActions('addresses', ['fetchAddresses']),
        ...mapActions('categories', ['fetchCategories']),
        pauseSwiper(name) {
            if (
                this[name] &&
                this[name].autoplay &&
                this[name].autoplay.running
            ) {
                this[name].autoplay.stop();
            }
        },
        resumeSwiper(name) {
            if (this[name] && this[name].autoplay) {
                this[name].autoplay.start();
            }
        },

        async getProducts() {
            this.loading = true;
            try {
                const response = await Repository.get(
                    `${publicApiUrl}/api/marketplace/products`,
                    {
                        params: {
                            is_featured: 1,
                            per_page: 12,
                            category_name: this.activeCat
                        }
                    }
                );

                const productsData =
                    response.data?.data?.products?.data ||
                    response.data?.products ||
                    response.data?.data ||
                    [];

                this.products = productsData;
                console.log('Loaded featured products:', this.products);
            } catch (error) {
                console.error('Error loading products:', error);
            } finally {
                this.loading = false;
            }
        },

        async getVendors() {
            try {
                const response = await Repository.get(
                    `${publicApiUrl}/api/marketplace/vendors`,
                    {
                        params: {
                            per_page: 100
                        }
                    }
                );
                // Filter vendors by company_category = 'polymer' on the frontend
                const allVendors = response.data.data?.vendors || [];
                this.vendors = allVendors
                    .filter(v => v.company_category === 'polymer')
                    .slice(0, 6);
            } catch (error) {
                console.error('Error loading vendors:', error);
            }
        },

        async getPolymerItems() {
            try {
                const response = await Repository.get(
                    `${publicApiUrl}/api/marketplace/products`,
                    {
                        params: {
                            per_page: 100
                        }
                    }
                );
                const allProducts = response.data.data.products.data || [];
                this.polymerItems = allProducts
                    .filter(p => p.category_name === 'Polymer')
                    .slice(0, 12);
                console.log('Loaded polymer items:', this.polymerItems);
            } catch (error) {
                console.error('Error loading polymer items:', error);
            }
        },

        async getFeaturedCategories() {
            this.loadingCategories = true;
            try {
                const response = await Repository.get(
                    `${publicApiUrl}/api/marketplace/categories-lists?is_featured=1`
                );

                let categoriesData = [];

                if (response.data) {
                    if (Array.isArray(response.data)) {
                        categoriesData = response.data;
                    } else if (response.data.data) {
                        if (Array.isArray(response.data.data)) {
                            categoriesData = response.data.data;
                        } else if (
                            response.data.data.categories &&
                            Array.isArray(response.data.data.categories)
                        ) {
                            categoriesData = response.data.data.categories;
                        }
                    }
                }

                this.featuredCategoriesFromAPI = categoriesData;
                console.log(
                    'Loaded featured categories:',
                    this.featuredCategoriesFromAPI
                );
                console.log(
                    'Categories count:',
                    this.featuredCategoriesFromAPI.length
                );
            } catch (error) {
                console.error('Error loading featured categories:', error);
                this.featuredCategoriesFromAPI = [];
            } finally {
                this.loadingCategories = false;
            }
        },

        async getFeaturedVendors() {
            this.loadingVendors = true;
            try {
                const response = await Repository.get(
                    `${publicApiUrl}/api/marketplace/vendors?is_featured=1`
                );

                let vendorsData = [];

                if (response.data) {
                    if (Array.isArray(response.data)) {
                        vendorsData = response.data;
                    } else if (response.data.data) {
                        if (Array.isArray(response.data.data)) {
                            vendorsData = response.data.data;
                        } else if (
                            response.data.data.vendors &&
                            Array.isArray(response.data.data.vendors)
                        ) {
                            vendorsData = response.data.data.vendors;
                        }
                    }
                }

                this.featuredVendors = vendorsData;
                console.log('Loaded featured vendors:', this.featuredVendors);
                console.log('Vendors count:', this.featuredVendors.length);
            } catch (error) {
                console.error('Error loading featured vendors:', error);
                this.featuredVendors = [];
            } finally {
                this.loadingVendors = false;
            }
        }
    },
    watch: {
        activeCat() {
            this.getProducts();
        }
    }
};
</script>

<style>
.page {
    padding: 0;
}

.container-index {
    max-width: 1500px;
    width: 100%;
    margin: 0 auto;

    @media (min-width: 480px) {
        padding: 0 40px;
    }

    @media (min-width: 768px) {
        padding: 0 30px;
    }

    @media (min-width: 992px) {
        padding: 0 30px;
    }

    @media (min-width: 1200px) {
        padding: 0 30px;
    }

    @media (min-width: 1620px) {
        padding: 0 10px;
    }
}

/* Banner Slider Styles */
.intro-slider-container {
    width: 100vw;
    position: relative;
    left: 50%;
    right: auto;
    margin-left: -50vw;
    margin-right: 0;
    margin-bottom: 48px;
}

[dir='rtl'] .intro-slider-container {
    right: 50%;
    left: auto;
    margin-right: -50vw;
    margin-left: 0;
}

.intro-slider {
    position: relative;
    height: 280px;
    overflow: hidden;
    background: #f5f5f5;

    @media (min-width: 480px) {
        height: 275px;
    }

    @media (min-width: 576px) {
        height: 300px;
    }

    @media (min-width: 768px) {
        height: 400px;
    }

    @media (min-width: 1200px) {
        /* height: 500px; */
        max-height: 400px;
    }
}

.intro-slide {
    height: 100%;
    background-size: cover;
    background-position: center right;
    display: flex;
    align-items: center;
    position: relative;
    background-repeat: no-repeat;
}

[dir='rtl'] .intro-slide {
    background-position: center left;
}

.swiper-carousel .swiper-slide {
    height: 100%;
}

.swiper-carousel .swiper-wrapper {
    height: 100%;
}

.intro-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(
            90deg,
            rgba(45, 45, 85, 0.18) 0%,
            rgba(45, 45, 85, 0.08) 50%,
            rgba(45, 45, 85, 0.18) 100%
        ),
        linear-gradient(
            180deg,
            rgba(45, 45, 85, 0.2) 0%,
            rgba(45, 45, 85, 0.7) 50%,
            rgba(45, 45, 85, 1) 100%
        );
    z-index: 2;
    pointer-events: none;
}

.intro-fixed-content {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 3;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding: 20px 10px;

    @media (min-width: 480px) {
        padding: 24px 65px;
    }

    @media (min-width: 576px) {
        padding: 28px 80px;
    }

    @media (min-width: 768px) {
        padding: 30px 80px;
    }

    @media (min-width: 1200px) {
        padding: 40px 150px;
    }

    @media (min-width: 1300px) {
        padding: 40px 150px;
        margin: 40px 130px;
    }

    .intro-buttons,
    .chips-wrapper,
    .btn-primary-slide,
    .btn-secondary-slide,
    .chip {
        pointer-events: auto;
    }
}

.intro-content-wrapper {
    position: relative;
    z-index: 2;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding: 60px 160px;

    @media (max-width: 1200px) {
        padding: 60px 60px;
    }

    @media (max-width: 1024px) {
        padding: 50px 50px;
    }

    @media (max-width: 768px) {
        padding: 40px 30px;
    }

    @media (max-width: 480px) {
        padding: 30px 20px;
    }
}

.intro-text-block {
    /* max-width: 600px; */
    animation: slideInLeft 0.7s ease-out forwards;
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-40px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.intro-subtitle {
    font-size: 12px;
    font-weight: 400;
    color: rgba(255, 255, 255, 0.95);
    margin: 0 0 20px 0;
    line-height: 1.6;
    /* max-width: 600px; */

    @media (min-width: 480px) {
        font-size: 15px;
        margin-bottom: 10px;
    }

    @media (min-width: 576px) {
        font-size: 17px;
        margin-bottom: 24px;
    }

    @media (min-width: 768px) {
        font-size: 16px;
        margin-bottom: 28px;
    }

    @media (min-width: 1200px) {
        font-size: 18px;
        margin-bottom: 32px;
    }
}

.intro-title {
    font-size: 20px;
    /* font-weight: 700; */
    line-height: 1.5;
    margin: 0 0 16px;
    color: #ffffff;
    letter-spacing: 0;

    @media (min-width: 480px) {
        font-size: 26px;
        margin-bottom: 18px;
    }

    @media (min-width: 576px) {
        font-size: 28px;
        margin-bottom: 20px;
    }

    @media (min-width: 768px) {
        font-size: 36px;
        margin-bottom: 22px;
    }

    @media (min-width: 1200px) {
        font-size: 48px;
        margin-bottom: 28px;
    }
}

.intro-highlight {
    display: block;
    color: #5dd9e8;
    /* font-weight: 700; */
}

[dir='rtl'] .intro-highlight {
    text-align: right;
}

[dir='rtl'] .intro-title {
    text-align: right;
}

.intro-buttons {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    align-items: center;

    @media (min-width: 480px) {
        gap: 14px;
    }

    @media (min-width: 576px) {
        gap: 16px;
    }

    @media (min-width: 768px) {
        gap: 16px;
    }

    @media (min-width: 1200px) {
        gap: 18px;
    }
}

.btn-primary-slide,
.btn-secondary-slide {
    padding: 10px 24px;
    border-radius: 2px;
    font-weight: 600;
    font-size: 12px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.25s ease;
    cursor: pointer;
    white-space: nowrap;
    position: relative;
    letter-spacing: 0.3px;

    @media (min-width: 480px) {
        padding: 11px 26px;
        font-size: 13px;
    }

    @media (min-width: 576px) {
        padding: 12px 28px;
        font-size: 13px;
    }

    @media (min-width: 768px) {
        padding: 12px 30px;
        font-size: 14px;
    }

    @media (min-width: 1200px) {
        padding: 14px 32px;
        font-size: 15px;
    }
}

.btn-primary-slide {
    background: #29265f;
    color: white !important;
    border: 2px solid white;
    box-shadow: none;

    &:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: white;
        transform: translateY(-2px);
    }

    &:active {
        transform: translateY(0);
    }
}

.btn-secondary-slide {
    background: white;
    color: #1a1a2e !important;
    border: 2px solid white;
    box-shadow: none;

    &:hover {
        background: rgba(255, 255, 255, 0.9);
        transform: translateY(-2px);
    }

    &:active {
        transform: translateY(0);
    }
}

.chips-wrapper {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: center;

    @media (min-width: 480px) {
        gap: 9px;
    }

    @media (min-width: 576px) {
        gap: 10px;
    }

    @media (min-width: 768px) {
        gap: 11px;
    }

    @media (min-width: 1200px) {
        gap: 12px;
    }
}

.chip {
    padding: 6px 12px;
    border: 2px solid rgba(255, 255, 255, 0.7);
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.1);
    cursor: pointer;
    font-size: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
    color: white;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);

    @media (min-width: 480px) {
        padding: 6px 13px;
        font-size: 11px;
    }

    @media (min-width: 576px) {
        padding: 7px 14px;
        font-size: 11px;
    }

    @media (min-width: 768px) {
        padding: 8px 16px;
        font-size: 12px;
    }

    @media (min-width: 1200px) {
        padding: 10px 20px;
        font-size: 14px;
    }

    &:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    &.active {
        background: #29265f;
        color: white;
        border-color: #29265f;
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
    }
}

.swiper-nav {
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    transform: translateY(-50%);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 12px;
    z-index: 10;
    pointer-events: none;

    @media (min-width: 480px) {
        padding: 0 14px;
    }

    @media (min-width: 576px) {
        padding: 0 16px;
    }

    @media (min-width: 768px) {
        padding: 0 75px;
    }

    @media (min-width: 1200px) {
        padding: 0 24px;
    }
}

.nav-rounded {
    position: absolute;
    top: 50%;
    /* left: 0;
    right: 0; */
    transform: translateY(-50%);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 12px;
    z-index: 10;
    pointer-events: none;

    @media (min-width: 480px) {
        padding: 0 14px;
    }

    @media (min-width: 576px) {
        padding: 0 16px;
    }

    @media (min-width: 768px) {
        padding: 0 20px;
    }

    @media (min-width: 1200px) {
        padding: 0 24px;
    }

    .swiper-prev,
    .swiper-next {
        position: relative;
        width: 38px;
        height: 38px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        color: #29265f;
        font-size: 16px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        flex-shrink: 0;
        pointer-events: auto;

        @media (min-width: 480px) {
            width: 40px;
            height: 40px;
            font-size: 17px;
        }

        @media (min-width: 576px) {
            width: 42px;
            height: 42px;
            font-size: 18px;
        }

        @media (min-width: 768px) {
            width: 46px;
            height: 46px;
            font-size: 20px;
        }

        @media (min-width: 1200px) {
            width: 50px;
            height: 50px;
            font-size: 22px;
        }

        &:hover {
            background: #29265f;
            color: white;
            transform: scale(1.12);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.4);
        }

        &:active {
            transform: scale(0.98);
        }
    }
}

[dir='rtl'] .swiper-nav {
    direction: ltr;
}

.swiper-dots {
    position: absolute;
    bottom: 16px;
    left: 50%;
    transform: translateX(-50%);
    display: flex !important;
    gap: 7px;
    z-index: 10;
    width: auto !important;
    justify-content: center;

    @media (min-width: 480px) {
        bottom: 18px;
        gap: 8px;
    }

    @media (min-width: 576px) {
        bottom: 20px;
        gap: 9px;
    }

    @media (min-width: 768px) {
        bottom: 24px;
        gap: 10px;
    }

    @media (min-width: 1200px) {
        bottom: 32px;
        gap: 12px;
    }
}

.swiper-dots-inner {
    .swiper-pagination-bullet {
        width: 7px;
        height: 7px;
        background: rgba(255, 255, 255, 0.6) !important;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);

        @media (min-width: 480px) {
            width: 8px;
            height: 8px;
        }

        @media (min-width: 576px) {
            width: 8px;
            height: 8px;
        }

        @media (min-width: 768px) {
            width: 9px;
            height: 9px;
        }

        @media (min-width: 1200px) {
            width: 10px;
            height: 10px;
        }

        &:hover {
            background: rgba(255, 255, 255, 0.85) !important;
            transform: scale(1.15);
        }

        &.swiper-pagination-bullet-active {
            background: white !important;
            width: 32px;
            border-radius: 5px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
        }
    }
}

.chips {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 0;
}

.empty {
    text-align: center;
    padding: 48px 24px;
}

.empty__icon {
    font-size: 48px;
    margin-bottom: 16px;
    opacity: 0.5;
}

.vendors-carousel {
    position: relative;
}

.swiper-container {
    position: relative;
}

.swiper-button-prev,
.swiper-button-next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    width: 40px;
    height: 40px;
    background: #29265f;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    transition: all 0.3s;
}

.swiper-button-prev:hover,
.swiper-button-next:hover {
    background: rgba(3, 36, 165, 1);
}

.swiper-button-prev {
    left: -20px;
}

.swiper-button-prev::after {
    content: '‹';
    font-size: 24px;
}

.swiper-button-next {
    right: -20px;
}

.swiper-button-next::after {
    content: '›';
    font-size: 24px;
}

@media (max-width: 768px) {
    .swiper-button-prev,
    .swiper-button-next {
        width: 32px;
        height: 32px;
        font-size: 16px;
    }
}

/* Category Slider Navigation Buttons */
.category-prev,
.category-next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 100;
    width: 40px;
    height: 40px;
    background: #29265f;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    transition: all 0.3s;
    pointer-events: auto;
}

.category-prev:hover,
.category-next:hover {
    background: rgba(3, 36, 165, 1);
    transform: translateY(-50%) scale(1.1);
}

.category-prev {
    left: -20px;
}

.category-prev::after {
    content: '‹';
    font-size: 24px;
}

.category-next {
    right: -20px;
}

.category-next::after {
    content: '›';
    font-size: 24px;
}

@media (max-width: 768px) {
    .category-prev,
    .category-next {
        width: 32px;
        height: 32px;
        font-size: 16px;
        left: 10px;
    }

    .category-next {
        right: 10px;
        left: auto;
    }

    .category-prev {
        left: 10px;
    }
}

.vendor-circle {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: linear-gradient(135deg, #29265f);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin: 0 auto 12px;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
}

.vendor-circle:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 16px rgba(3, 36, 165, 0.3);
}

.vendor-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.vendor-placeholder {
    font-size: 64px;
    font-weight: bold;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
}

.vendor-name {
    text-align: center;
    font-size: 14px;
    font-weight: 600;
    color: var(--text);
    margin: 0;
    padding: 0 8px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Polymer Ticker Styles */
.polymer-ticker-container {
    width: 100%;
    background: #2c3e50;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    margin: 24px 0;
}

.polymer-ticker-wrapper {
    padding: 15px 0;
    position: relative;
    overflow: hidden;
}

.polymer-ticker-label {
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    background: #e74c3c;
    color: white;
    padding: 0 25px;
    display: flex;
    align-items: center;
    font-weight: bold;
    font-size: 1.2rem;
    z-index: 10;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.polymer-ticker-wrapper::after {
    content: '';
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
    width: 50px;
    background: linear-gradient(to right, transparent, #2c3e50);
    z-index: 10;
}

.polymer-ticker {
    display: flex;
    animation: ticker 40s linear infinite;
    padding-left: 140px;
}

.polymer-ticker:hover {
    animation-play-state: paused;
}

@keyframes ticker {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

.polymer-ticker-item {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    padding: 0 30px;
    border-right: 1px solid rgba(255, 255, 255, 0.1);
    white-space: nowrap;
}

.polymer-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.polymer-type {
    color: #3498db;
    font-weight: bold;
    font-size: 1.2rem;
}

.polymer-price {
    color: #2ecc71;
    font-size: 1.05rem;
    font-weight: 600;
}

.polymer-date {
    color: #95a5a6;
    font-size: 0.9rem;
}

.polymer-ticker-item:nth-child(odd) .polymer-type {
    color: #e74c3c;
}

.polymer-ticker-item:nth-child(4n) .polymer-type {
    color: #9b59b6;
}

.polymer-ticker-item:nth-child(5n) .polymer-type {
    color: #f39c12;
}

.loading {
    color: #ffffff;
    font-size: 1rem;
    text-align: center;
    padding: 30px;
}

.mb-5 {
    margin-bottom: 3rem;
}

/* Featured Categories Section */
.featured-categories-section {
    margin-bottom: 24px;
}

.category-swiper-container {
    position: relative;
    padding: 0 60px;

    .swiper-carousel {
        overflow: hidden;
    }

    .swiper-slide {
        height: 200px;
        width: 200px !important;
        display: flex;
    }

    @media (max-width: 768px) {
        padding: 0 50px;

        .swiper-slide {
            height: 150px;
            width: 150px !important;
        }
    }

    @media (max-width: 480px) {
        padding: 0 45px;

        .swiper-slide {
            height: 150px;
            width: 150px !important;
        }
    }
}

.featured-categories-title {
    font-size: 18px;
    font-weight: 900;
    letter-spacing: 1px;
    margin: 0 0 24px 0;
    color: var(--text);
    text-transform: uppercase;
}

[dir='rtl'] .featured-categories-title {
    text-align: right;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;

    @media (min-width: 768px) {
        grid-template-columns: repeat(3, 1fr);
    }
}

.category-card {
    position: relative;
    height: 400px;
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    transition: transform 0.3s ease, box-shadow 0.3s ease;

    &:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);

        .category-overlay {
            background: linear-gradient(
                180deg,
                rgba(0, 0, 0, 0.1) 0%,
                rgba(0, 0, 0, 0.8) 100%
            );
        }

        .category-btn {
            background: white;
            color: #29265f;
            border-color: white;
        }
    }
}

.category-slide-card {
    position: relative;
    width: 200px;
    height: 200px;
    margin: 0;
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);

    &:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);

        .category-overlay {
            background: linear-gradient(
                180deg,
                rgba(0, 0, 0, 0.3) 0%,
                rgba(0, 0, 0, 0.8) 100%
            );
        }
    }

    @media (max-width: 768px) {
        width: 150px;
        height: 150px;
    }

    @media (max-width: 480px) {
        width: 150px;
        height: 150px;
    }
}

.category-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(
        180deg,
        rgba(0, 0, 0, 0.2) 0%,
        rgba(0, 0, 0, 0.7) 100%
    );
    transition: background 0.3s ease;
}

.category-badge {
    position: absolute;
    top: 10px;
    right: -30px;
    background: #2ecc71;
    color: white;
    padding: 4px 28px;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 1px;
    border-radius: 0;
    z-index: 2;
    transform: rotate(45deg);
    transform-origin: center;
    box-shadow: 0 4px 12px rgba(46, 204, 113, 0.4);
    text-transform: uppercase;
}

[dir='rtl'] .category-badge {
    right: auto;
    left: -30px;
    transform: rotate(-45deg);
}

.category-content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 32px 24px;
    z-index: 2;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

[dir='rtl'] .category-content {
    align-items: flex-start;
}

.category-title {
    font-size: 1.9rem;
    font-weight: 700;
    color: white;
    margin: 0;
    line-height: 1.2;
}

[dir='rtl'] .category-title {
    text-align: right;
}

.category-description {
    font-size: 11px;
    color: rgba(255, 255, 255, 0.9);
    margin: 0;
    line-height: 1.3;
    max-width: 100%;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

[dir='rtl'] .category-description {
    text-align: right;
    max-width: 100%;
}

.category-btn {
    display: inline-block;
    padding: 12px 24px;
    border: 2px solid white;
    background: transparent;
    color: white;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    border-radius: 4px;
    transition: all 0.3s ease;
    align-self: flex-start;
    margin-top: 8px;

    &:hover {
        background: white;
        color: #29265f;
    }
}

[dir='rtl'] .category-btn {
    align-self: flex-start;
}

/* Featured Vendors Section */
.featured-vendors-section {
    margin-bottom: 24px;
}

.vendor-swiper-container {
    position: relative;
    padding: 0 60px;

    .swiper-carousel {
        overflow: hidden;
    }

    .swiper-slide {
        height: auto;
        width: 200px !important;
        display: flex;
        justify-content: center;
    }

    @media (max-width: 768px) {
        padding: 0 50px;
    }
}

.featured-vendors-title {
    font-size: 18px;
    font-weight: 900;
    letter-spacing: 1px;
    margin: 0 0 24px 0;
    color: var(--text);
    text-transform: uppercase;
}

[dir='rtl'] .featured-vendors-title {
    text-align: right;
}

.vendor-slide-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    cursor: pointer;
    transition: transform 0.3s ease;

    &:hover {
        transform: translateY(-4px);

        .vendor-circle {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(3, 36, 165, 0.3);
        }
    }
}

/* Vendor Navigation Buttons */
.vendor-prev,
.vendor-next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 100;
    width: 40px;
    height: 40px;
    background: #29265f;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    transition: all 0.3s;
    pointer-events: auto;
}

.vendor-prev:hover,
.vendor-next:hover {
    background: rgba(3, 36, 165, 1);
    transform: translateY(-50%) scale(1.1);
}

.vendor-prev {
    left: -20px;
}

.vendor-prev::after {
    content: '‹';
    font-size: 24px;
}

.vendor-next {
    right: -20px;
}

.vendor-next::after {
    content: '›';
    font-size: 24px;
}

@media (max-width: 768px) {
    .vendor-prev,
    .vendor-next {
        width: 32px;
        height: 32px;
        font-size: 16px;
        left: 10px;
    }

    .vendor-next {
        right: 10px;
        left: auto;
    }

    .vendor-prev {
        left: 10px;
    }
}
</style>
