<template>
    <div>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == true" class="home_sec">
                <loading />
            </div>
        </transition>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == false" class="home_sec">
                <div class="notFound container" v-if="foundItem == false">
                    <div class="w-full flex items-center justify-end my-2">
                        <button
                            @click="goToHome()"
                            class="p-2.5 site_shadow px-12 ml-2 text-sm font-medium main_color_text bg-white rounded border main_border_color"
                        >
                            Continue shopping
                        </button>
                    </div>
                    <div class="w-full flex justify-center items-center h-full">
                        No results founded for
                        <span class="mx-2 main_color_text font-bold text-lg"
                            >“ {{ searchKeywords }} ”</span
                        >
                    </div>
                </div>
                <div class="found" v-if="foundItem == true">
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
                    <div
                        class="container site_shadow w-full hidden py-7 bg-white sm:grid grid-cols-8 rounded"
                    >
                        <div
                            class="flex pl-7 justify-start items-center text-lg font-bold"
                        >
                            <span>Vendor</span>
                        </div>

                        <div class="col-span-6 grid grid-cols-3">
                            <div class="mx-2">
                                <select
                                    id="countries"
                                    class="bg-white border main_border_color text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                >
                                    <option selected>Country</option>
                                </select>
                            </div>
                            <div class="mx-2">
                                <select
                                    id="countries"
                                    class="bg-white border main_border_color text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                >
                                    <option selected>City</option>
                                </select>
                            </div>
                            <div class="mx-2">
                                <select
                                    id="countries"
                                    class="bg-white border main_border_color text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                >
                                    <option selected>Vendor</option>
                                </select>
                            </div>
                        </div>

                        <div class="pl-1 pr-7 w-full">
                            <button
                                type="submit"
                                class="p-2.5 ml-2 w-full text-sm font-medium text-white main_color_bg rounded border main_border_color focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                            >
                                Search
                            </button>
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
                                v-for="item in getSearch"
                                :key="item.id"
                                :item="item"
                            />
                        </div>
                    </div>

                    <div
                        class="container w-full py-7 text-2xl font-bold flex justify-center items-center"
                    >
                        <h1>Similar Products</h1>
                    </div>
                    <products_carousel
                        class="my-4"
                        :products="similarProducts"
                    />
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
import productCard from "./components/productCard.vue";
import loading from "./components/loading.vue";

export default {
    name: "search",
    data() {
        return {
            isloading: true,
            variant: "",
            price: "",
            foundItem: false,
            SearchUrl: "",
            similarProductUrl: "",
            getSearch: {},
            similarProducts: [],
            quantity: 0,
            baseurl: "",
            searchKeywords: "",
            items: [],
            quantity: 1,
        };
    },
    mounted() {
        this.loadPage();
        this.getlast();
        this.getQueryVariable();
        this.getSearchUrl();
        this.fetch_Search();
    },
    components: {
        products_carousel,
        Carousel,
        Slide,
        aside_filter,
        mobileFilter,
        productCard,
        loading,
    },
    methods: {
        getSearchUrl() {
            let url = window.location.href;
            let getUrl = url.replace("search", "items");
            this.SearchUrl = getUrl;
        },
        fetch_Search() {
            axios.get(`${this.SearchUrl}`).then((response) => {
                this.getSearch = response.data.data;
                if (response.data.data.length > 0) {
                    this.foundItem = true;
                    this.getSimilarProducts(response.data.data[0].id);
                } else {
                    this.endloadPage();
                }
            });
        },
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },

        getSimilarProducts(id) {
            let similarProductUrl = `${this.baseurl}similar-products/${id}`;
            axios.get(`${similarProductUrl}`).then((response) => {
                this.similarProducts = response.data.data;
                this.endloadPage();
            });
        },
        goToHome() {
            let url = window.location.href;
            let base = url.indexOf("/marketplace");
            let baseUrl = url.substring(0, base) + "/marketplace/";
            window.location.href = baseUrl;
        },
        getlast() {
            const url = window.location.href;

            const lastSegment = url.split("=").pop();
            this.searchKeywords = lastSegment;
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
    },
};
</script>
<style></style>
