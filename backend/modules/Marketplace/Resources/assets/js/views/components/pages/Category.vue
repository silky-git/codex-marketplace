<template>
    <div>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == true" class="home_sec">
                <loading />
            </div>
        </transition>
        <transition name="fade" mode="out-in">
        <div v-if="isloading == false" class="home_sec mt-10 pt-8">
            <div
                class="container flex justify-center items-center text-4xl font-bold my-10"
            >
                {{ categoryData.name }}
            </div>
            <category_carousel :categories="categoryData.sub_categories" />
            <div>
                <div class="grid grid-cols-4 w-full py-7 container">
                    <h1
                        class="text-xl sm:text-4xl font-bold col-start-2 col-span-2 flex justify-center items-center"
                    >
                        Products
                    </h1>
                    <div class="flex justify-end">
                        <!-- <mobileFilter
                            @update-products="categoryData.products = $event"
                            class="block sm:hidden"
                        /> -->
                    </div>
                </div>

                <filter_categoreis class="hidden sm:block" />
                <div class="container w-full py-7 grid grid-cols-4 gap-2">
                    <!-- <aside_filter
                        @update-products="categoryData.products = $event"
                        class="hidden sm:block"
                    /> -->
                    <div
                        class="col-span-4  w-full py-7 grid grid-cols-2 sm:grid-cols-4 gap-2 gap-y-3"
                    >
                        <productCard
                            v-for="item in categoryData.products"
                            :key="item.id"
                            :item="item"
                        />
                    </div>
                </div>
            </div>
        </div>
    </transition>
    </div>
</template>

<script>
import category_carousel from "./components/category_carousel.vue";
import aside_filter from "./components/aside_filter.vue";
import filter_categoreis from "./components/filter_categoreis.vue";
import mobileFilter from "./components/mobileFilter.vue";
import loading from "./components/loading.vue";
import { Carousel, Slide } from "vue-carousel";
import productCard from "./components/productCard.vue";

export default {
    name: "category",
    data() {
        return {
            items: [],
            quantity: 1,
            ProductUrl: "",
            categoryData: {},
            filterdProducts: [],
            isloading: true,
        };
    },
    mounted() {
        this.loadPage();
        this.getQueryVariable();
        this.getProductUrl();
        this.fetch_Product();
    },
    components: {
        Carousel,
        Slide,
        category_carousel,
        aside_filter,
        mobileFilter,
        filter_categoreis,
        loading,
        productCard,
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        getProductUrl() {
            let url = window.location.href;
            let getUrl = url.replace("category", "single-category");

            this.ProductUrl = getUrl;
        },
        fetch_Product() {
            axios.get(`${this.ProductUrl}`).then((response) => {
                this.categoryData = response.data.data;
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
    },
};
</script>
<style></style>
