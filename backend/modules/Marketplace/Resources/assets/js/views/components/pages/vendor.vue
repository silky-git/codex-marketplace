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
                    class="container flex justify-start items-center text-4xl font-bold my-10"
                >
                    <nav class="flex" aria-label="Breadcrumb">
                        <ol
                            class="inline-flex items-center space-x-1 md:space-x-3"
                        >
                            <li class="inline-flex items-center">
                                <a
                                    href="#"
                                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                                >
                                    <svg
                                        class="w-4 h-4 mr-2"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"
                                        ></path>
                                    </svg>
                                    Vendors
                                </a>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <svg
                                        class="w-6 h-6 text-gray-400"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                            clip-rule="evenodd"
                                        ></path>
                                    </svg>
                                    <a
                                        href="#"
                                        class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 md:ml-2 dark:text-gray-400 dark:hover:text-white"
                                    >
                                        {{
                                            getVendor.name
                                                ? getVendor.name
                                                : "vendor_name"
                                        }}
                                    </a>
                                </div>
                            </li>
                        </ol>
                    </nav>
                </div>
                <div
                    class="bg-white rounded site_shadow p-7 my-5 container grid gap-3 grid-cols-1 sm:grid-cols-5"
                >
                    <div class="vendor_img">
                        <img
                            class="max-h-24 my-3 mx-2"
                            v-if="getVendor.image"
                            :src="getVendor.image"
                            alt=""
                        />
                        <img
                            class="max-h-24 my-3 mx-2"
                            v-else
                            src="/../../../../../public/images/Vendor.png"
                            alt=""
                        />
                    </div>
                    <div class="vendor_details sm:col-span-3">
                        <div class="main_color_text font-bold text-3xl">
                            {{
                                getVendor.name ? getVendor.name : "vendor_name"
                            }}
                        </div>
                        <div>
                            {{
                                getVendor.location
                                    ? getVendor.location
                                    : "vendor_location"
                            }}
                        </div>
                    </div>
                    <div class="vendor_contact">
                        <div class="flex sm:justify-between items-center">
                            <svg
                                class="w-6 h-6"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                                ></path>
                            </svg>
                            <div class="font-bold mr-2 text-xl">
                                {{
                                    getVendor.phone
                                        ? getVendor.phone
                                        : "+26552655558"
                                }}
                            </div>
                        </div>
                        <div class="flex sm:justify-between items-center">
                            <svg
                                class="w-6 h-6"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                ></path>
                            </svg>
                            <div class="font-bold mr-2 text-xl">
                                {{
                                    getVendor.email ? getVendor.email : "email"
                                }}
                            </div>
                        </div>
                        <div
                        v-if="!getVendor.is_contact"
                        class="h-20 w-full flex items-end justify-center">
                            <button
                                type="submit"
                                v-if="itemAdded == false"
                                @click="addToContact()"
                                class="p-2.5 text-sm flex items-center justify-center font-medium w-full text-white main_color_bg rounded border main_border_color"
                            >
                                <svg
                                    class="w-6 h-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                                    ></path>
                                </svg>
                                Add to contacts
                            </button>
                            <button
                                disabled
                                v-if="itemAdded == true"
                                type="button"
                                class="p-2.5 text-sm flex items-center justify-center font-medium w-full text-white main_color_bg rounded border main_border_color"
                            >
                                <svg
                                    role="status"
                                    class="inline mr-3 w-4 h-4 text-white animate-spin"
                                    viewBox="0 0 100 101"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                        fill="#E5E7EB"
                                    />
                                    <path
                                        d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                        fill="currentColor"
                                    />
                                </svg>
                                Loading...
                            </button>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-4 w-full py-7 container">
                    <h1
                        class="text-xl sm:text-4xl font-bold col-start-2 col-span-2 flex justify-center items-center"
                    >
                        Products
                    </h1>
                    <div class="flex justify-end">
                        <mobileFilter
                            @update-products="getVendor.items = $event"
                            class="block sm:hidden"
                        />
                    </div>
                </div>
                <div class="vendor_product">
                    <div class="container w-full py-7 grid grid-cols-4 gap-2">
                        <aside_filter
                            @update-products="getVendor.items = $event"
                            class="hidden sm:block"
                        />
                        <div
                            class="col-span-4 sm:col-span-3 w-full py-7 grid grid-cols-2 sm:grid-cols-3 gap-2 gap-y-3"
                        >
                            <productCard
                                v-for="item in getVendor.items"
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
import { Carousel, Slide } from "vue-carousel";
import aside_filter from "./components/aside_filter.vue";
import mobileFilter from "./components/mobileFilter.vue";
import loading from "./components/loading.vue";
import productCard from "./components/productCard.vue";
export default {
    name: "vendor",
    data() {
        return {
            isloading: true,
            variant: "",
            price: "",
            vendorUrl: "",
            similarProductUrl: "",
            getVendor: {},
            similarProducts: [],
            quantity: 0,
            baseurl: "",
            items: [],
            addToContactURL : "",
            itemAdded: false,
        };
    },
    mounted() {
        this.loadPage();
        this.getQueryVariable();
        this.getVendorUrl();
        this.fetch_Vendor();
    },
    components: {
        Carousel,
        Slide,
        aside_filter,
        mobileFilter,
        loading,
        productCard,
    },
    methods: {
        getVendorUrl() {
            let url = window.location.href;
            let getUrl = url.replace("vendor", "vendors");
            this.vendorUrl = getUrl;
        },
        fetch_Vendor() {
            axios.get(`${this.vendorUrl}`).then((response) => {
                this.getVendor = response.data.data;
                this.endloadPage();
            });
        },
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        goToProduct(id, item_group_id) {
            window.location.href =
                this.baseurl + `product/${id}/${item_group_id}`;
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
        addToContact(){
            this.itemAdded = true;
            let addToContactURL = url + "/sales/customers"
            this.addToContactURL = addToContactURL;
            let formData = new FormData();
            formData.append("name", this.getVendor.name);
            formData.append("customer_company_id", this.getVendor.id);
            formData.append("type", "vendor");
            formData.append("currency_code", "SAR");
            axios.post(`${this.addToContactURL}`, formData).then(() => {
                this.itemAdded = false;
                this.getVendor.is_contact = true;
            });
        }
    },
};
</script>
<style></style>
