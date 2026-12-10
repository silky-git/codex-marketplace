<template>
    <div>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == true" class="home_sec">
                <loading />
            </div>
        </transition>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == false" class="home_sec mt-10 pt-8">
                <div class="grid grid-cols-4 w-full py-7 container">
                    <h1
                        class="text-xl sm:text-4xl font-bold col-start-2 col-span-2 flex justify-center items-center"
                    >
                        Products
                    </h1>
                    <div class="flex justify-end">
                        <mobileFilter
                            @update-products="getSearch = $event"
                            class="block sm:hidden"
                        />
                    </div>
                </div>

                <div class="container w-full py-7 grid grid-cols-4 gap-2">
                    <aside_filter
                        @update-products="getSearch = $event"
                        class="hidden sm:block"
                    />
                    <div
                        class="col-span-4 sm:col-span-3 w-full py-7 grid grid-cols-2 sm:grid-cols-3 gap-2 gap-y-3"
                    >
                        <productCard
                            v-for="item in getFeaturedProducts"
                            :key="item.id"
                            :item="item"
                        />
                    </div>
                </div>
                <div class="flex items-center justify-center my-4">
                    <paginate
                        v-model="page"
                        :page-count="1"
                        :margin-pages="2"
                        :click-handler="changePage"
                        :prev-text="'<'"
                        :next-text="'>'"
                        :container-class="'inline-flex -space-x-px'"
                        :prev-class="'py-2 px-3  text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700'"
                        :next-class="'py-2 px-3  text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700'"
                        :page-class="' p-0 flex items-center justify-center  text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700'"
                        :page-link-class="'py-2 px-3 block w-full'"
                        :break-view-class="'py-2 px-3  hover:text-gray-500 hover:bg-white border hover:border-gray-300 hover:cursor-default'"
                        :active-class="' p-0 flex items-center justify-center  text-blue-600 bg-blue-50 border border-gray-300 hover:bg-blue-100 hover:text-blue-700 dark:border-gray-700 dark:bg-gray-700 dark:text-white'"
                    >
                        <span slot="breakViewContent">
                            <svg
                                class="w-6 h-6 hover:cursor-default"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"
                                ></path>
                            </svg>
                        </span>
                    </paginate>
                </div>
            </div>
        </transition>
    </div>
</template>

<script>
import { Carousel, Slide } from "vue-carousel";
import products_carousel from "./components/products_carousel.vue";
import aside_filter from "./components/aside_filter.vue";
import mobileFilter from "./components/mobileFilter.vue";
import loading from "./components/loading.vue";
import productCard from "./components/productCard.vue";
import Paginate from "vuejs-paginate";
export default {
    name: "items",
    data() {
        return {
            isloading: true,
            foundItem: false,
            quantity: 0,
            baseurl: "",
            items: [],
            quantity: 1,
            getFeaturedProducts: [],
            page: 1,
            total_pages: 0,
        };
    },
    mounted() {
        this.loadPage();
        this.getQueryVariable();
        this.fetch_featured_products();
    },
    components: {
        products_carousel,
        Carousel,
        Slide,
        aside_filter,
        mobileFilter,
        loading,
        productCard,
        Paginate,
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },

        goToHome() {
            let baseUrl = url + "/marketplace/";
            window.location.href = baseUrl;
        },
        fetch_featured_products() {
            let page = this.page;
            axios
                .get(`${this.baseurl}featured-products?page=${page}`)
                .then((response) => {
                    this.getFeaturedProducts = response.data.data;
                    this.total_pages = response.data;
                    this.endloadPage();
                });
        },

        loadPage() {
            this.isloading = true;
            let countItems = document.querySelector("#countItems");
            let countItemsPhone = document.querySelector("#countItemsPhone");
            countItems.innerHTML = localStorage.getItem("item_count")
                ? localStorage.getItem("item_count")
                : 0;
            countItemsPhone.innerHTML = localStorage.getItem("item_count")
                ? localStorage.getItem("item_count")
                : 0;
        },
        endloadPage() {
            this.isloading = false;
        },
        changePage() {
            let page = this.page;
            axios
                .get(`${this.baseurl}featured-products?page=${page}`)
                .then((response) => {
                    this.getFeaturedProducts = response.data.data;
                });
        },
    },
};
</script>
<style>


</style>
