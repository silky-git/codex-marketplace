<template>
    <div>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == true" class="home_sec">
                <loading />
            </div>
        </transition>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == false" class="home_sec">
                <img class="w-screen  hidden md:block -z-10" src="/../../../../../public/images/header.png"
                    alt="header" />
                    <img class="w-screen  block md:hidden -z-10" src="/../../../../../public/images/HeaderMobile.png"
                    alt="header" />

                <div class="grid grid-cols-4 w-full py-7 container">
                    <h1 class="text-xl sm:text-4xl font-bold col-start-2 col-span-2 flex justify-center items-center">
                        Categories
                    </h1>
                    <div class="flex justify-end">
                        <button @click="goToCategories()"
                            class="p-2.5 site_shadow sm:px-12 ml-2 text-sm font-medium main_color_text bg-white rounded border main_border_color focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            View all
                        </button>
                    </div>
                </div>
                <category_carousel :categories="getCategories" />

                <div class="grid grid-cols-4 w-full py-7 container">
                    <h1 class="text-xl sm:text-4xl font-bold col-start-2 col-span-2 flex justify-center items-center">
                        Vendors
                    </h1>
                    <div class="flex justify-end">
                        <button @click="goToVendors()"
                            class="p-2.5 site_shadow sm:px-12 ml-2 text-sm font-medium main_color_text bg-white rounded border main_border_color focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            View all
                        </button>
                    </div>
                </div>
                <vendors_carousel :vendors="getVendors" />
                <filterProduct class="hidden sm:block" />
                <div
                    class="container w-full mt-6 py-7 text-base sm:text-2xl font-bold flex justify-between items-center">
                    <h1>Featured Items</h1>
                    <div class="flex justify-end">
                        <button @click="goTofeatured_products()"
                            class="p-2.5 site_shadow sm:px-12 ml-2 text-sm font-medium main_color_text bg-white rounded border main_border_color focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            View all
                        </button>
                    </div>
                </div>
                <products :products="getFeaturedProducts" />

                <div class="py-5">
                    <random_category />
                </div>
            </div>
        </transition>
    </div>
</template>

<script>
import { Carousel, Slide } from "vue-carousel";
import category_carousel from "./components/category_carousel.vue";
import vendors_carousel from "./components/vendors_carousel.vue";
import products from "./components/products.vue";
import random_category from "./components/random_category.vue";
import filterProduct from "./components/filter.vue";
import loading from "./components/loading.vue";
export default {
    name: "home",
    data() {
        return {
            isloading: true,
            baseurl: "",
            getCategories: [],
            getVendors: [],
            getFeaturedProducts: [],
        };
    },
    methods: {
        fetchData() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
            axios.get(`${this.baseurl}n-home`).then((response) => {
                this.getCategories = response.data.main_category;
                this.getVendors = response.data.vendors;
                this.getFeaturedProducts = response.data.featured_items;
                this.endloadPage();
            });
        },
        goToVendors() {
            window.location.href = this.baseurl + `all-vendors`;
        },
        goToCategories() {
            window.location.href = this.baseurl + `all-categories`;
        },
        goTofeatured_products() {
            window.location.href = this.baseurl + `products`;
        },
        loadPage() {
            let countItems = document.querySelector("#countItems");
            let countItemsPhone = document.querySelector("#countItemsPhone");
            if (countItems) {
                countItems.innerHTML = localStorage.getItem("item_count")
                ? localStorage.getItem("item_count")
                : 0;
            }
            if (countItemsPhone) {
                countItemsPhone.innerHTML = localStorage.getItem("item_count")
                ? localStorage.getItem("item_count")
                : 0;
            }
        },
        endloadPage() {
            this.isloading = false;
        },
    },
    mounted() {
        this.fetchData();
        this.loadPage();
        // this.getQueryVariable();

    },
    components: {
        category_carousel,
        vendors_carousel,
        products,
        random_category,
        filterProduct,
        loading,
        Carousel,
        Slide,
    },
};
</script>
<style>
.fade-enter {
    transform: translateY(-70px);
    opacity: 0;
}

.fade-enter-active,
.fade-leave-activ {
    transition: all 0.8s ease;
}

.fade-leave {
    transform: translateY(70px);
    opacity: 0;
}
</style>
