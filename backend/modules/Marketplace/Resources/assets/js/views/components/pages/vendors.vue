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
                    class="w-full py-7 mt-7 container text-4xl font-bold col-start-2 col-span-2 flex justify-center items-center"
                >
                    <h1 class="">Vendors</h1>
                </div>
                <div class="my-2">
                    <vendors_carousel :vendors="getVendors" />
                </div>
                <div
                    class="vendor_items my-4"
                    v-for="item in getVendorsItems"
                    :key="item.id"
                >
                    <div class="grid grid-cols-4 w-full py-7 container">
                        <div
                            class="text-4xl font-bold col-start-2 col-span-2 flex justify-center items-center"
                        >
                            <img
                                @click="goToVendor(item.id)"
                                v-if="item.image"
                                class="cursor-pointer max-h-12 w-16 sm:w-33 sm:max-h-24 my-3"
                                :src="item.image"
                                alt=""
                            />
                            <img
                                @click="goToVendor(item.id)"
                                v-else
                                class="cursor-pointer max-h-12 w-16 sm:w-33 sm:max-h-24 my-3"
                                src="/../../../../../public/images/Vendor.png"
                                alt=""
                            />
                        </div>
                        <div class="flex justify-end items-center">
                            <button
                                @click="goToVendor(item.id)"
                                class="p-2.5 site_shadow sm:px-12 ml-2 text-sm font-medium main_color_text bg-white rounded border main_border_color focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                            >
                                View all products
                            </button>
                        </div>
                    </div>
                    <products_carousel :products="item.items" />
                </div>
            </div>
        </transition>
    </div>
</template>

<script>
import { Carousel, Slide } from "vue-carousel";
import vendors_carousel from "./components/vendors_carousel.vue";
import products_carousel from "./components/products_carousel.vue";
import loading from "./components/loading.vue";

export default {
    name: "vendors",
    mounted() {
        this.loadPage();
        this.getQueryVariable();

        this.fetch_Vendors();

    },
    components: {
        Carousel,
        Slide,
        loading,
        vendors_carousel,
        products_carousel,
    },
    data() {
        return {
            isloading: true,
            baseurl: "",
            getVendors: [],
            getVendorsItems: [],
        };
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },

        fetch_Vendors() {
            axios.get(`${this.baseurl}vendors`).then((response) => {
                this.getVendors = response.data.data;
                this.fetch_Vendors_items();
            });
        },
        fetch_Vendors_items() {
            axios.get(`${this.baseurl}vendors/items`).then((response) => {
                this.getVendorsItems = response.data.data;
                this.endloadPage();
            });
        },
        goToVendor(id) {
            window.location.href = this.baseurl + `vendor/${id}/items`;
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
