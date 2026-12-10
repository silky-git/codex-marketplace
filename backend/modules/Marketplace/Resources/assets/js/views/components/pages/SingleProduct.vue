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
                                    :href="baseurl+'vendor/'+getProduct.vendor_id+'/items'"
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
                                    {{
                                        getProduct.vendor_name
                                            ? getProduct.vendor_name
                                            : "vendor_name"
                                    }}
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
                                    :href="baseurl+'category/'+getProduct.category_id"
                                        class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 md:ml-2 dark:text-gray-400 dark:hover:text-white"
                                    >
                                        {{
                                            getProduct.category_name
                                                ? getProduct.category_name
                                                : "category_name"
                                        }}
                                    </a>
                                </div>
                            </li>
                            <li aria-current="page">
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
                                    <span
                                        class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400"
                                    >
                                        {{
                                            getProduct.name
                                                ? getProduct.name
                                                : "name"
                                        }}
                                    </span>
                                </div>
                            </li>
                        </ol>
                    </nav>
                </div>
                <div
                    class="container w-full grid grid-cols-1 md:grid-cols-2 gap-6"
                >
                    <div
                        class="bg-white p-5 flex justify-center items-center sm:producr_Variant rounded site_shadow"
                    >
                        <img
                            v-if="getProduct.picture"
                            class="max-h-72 w-40"
                            :src="getProduct.picture"
                            alt=""
                        />
                        <img
                            class="max-h-72 w-40"
                            v-else
                            src="/../../../../../public/images/Product.png"
                            alt=""
                        />
                    </div>
                    <div
                        class="bg-white producr_Variant rounded site_shadow p-7"
                    >
                        <div class="flex justify-between items-center">
                            <div class="name">
                                <div class="font-bold text-3xl">
                                    {{
                                        getProduct.name
                                            ? getProduct.name
                                            : "name"
                                    }}
                                </div>
                                <div class="text-sm mt-4">
                                    Provided by :
                                    {{
                                        getProduct.vendor_name
                                            ? getProduct.vendor_name
                                            : "vendor_name"
                                    }}
                                </div>
                            </div>
                            <div class="price">
                                <span
                                    class="my-1 font-bold main_color_text text-lg"
                                    >{{
                                        price ? price : getProduct.price
                                    }}
                                    SR</span
                                >
                            </div>
                        </div>
                        <div class="my-7">
                            {{
                                getProduct.description
                                    ? getProduct.description
                                    : "description"
                            }}
                        </div>
                        <div v-if="getProduct.variants">
                            <div v-if="getProduct.variants.length > 1">
                                <div
                                    class="my-5 font-bold main_color_text text-lg"
                                >
                                    Variants
                                </div>
                                <div
                                    class="variant grid grid-cols-2 sm:grid-cols-3 gap-3"
                                >
                                    <span
                                        v-for="v in getProduct.variants"
                                        :key="v.variant.name"
                                        @click="
                                            variant = v.variant.item_id;
                                            item_id = v.variant.item_id;
                                            price = v.variant.price;
                                        "
                                        :class="[
                                            variant === v.variant.item_id
                                                ? 'main_color_bg text-white'
                                                : ' ',
                                        ]"
                                        class="rounded cursor-pointer text-center border main_border text-xs font-normal p-2 sm:p-5"
                                    >
                                        {{ v.variant.name }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <selectAddress @update-adresses="selected_address = $event"/>
                        <div
                            v-if="!isVendor"
                            class="grid grid-cols-2 gap-2 my-5 py-2"
                        >
                            <div class="h-10 w-37">
                                <label
                                    for="custom-input-number"
                                    class="w-full text-sm font-semibold"
                                    >Quantity
                                </label>
                                <div
                                    class="flex flex-row h-10 w-full rounded-lg relative bg-transparent mt-3"
                                >
                                    <button
                                        @click="subtractQuantity()"
                                        class="h-full w-20 main_color rounded-l border main_border_color cursor-pointer"
                                    >
                                        <span class="m-auto text-2xl font-thin"
                                            >−</span
                                        >
                                    </button>
                                    <span
                                        class="w-14 h-full flex items-center justify-center"
                                    >
                                        {{ quantity }}
                                    </span>
                                    <button
                                        @click="addQuantity()"
                                        class="text-sm font-medium discount_bg _text bg-white border h-full w-20 rounded-r cursor-pointer"
                                    >
                                        <span class="m-auto text-2xl font-thin"
                                            >+</span
                                        >
                                    </button>
                                </div>
                            </div>
                            <div
                                class="h-20 w-full hidden sm:flex items-end justify-center"
                            >
                                <button
                                    type="submit"
                                    v-if="itemAdded == false"
                                    @click="addToCart(item_id, quantity)"
                                    class="p-2.5 text-sm flex items-center justify-center font-medium w-full text-white main_color_bg rounded border main_border_color"
                                >
                                    <svg
                                        class="h-6 w-6 mx-3"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <circle cx="9" cy="21" r="1" />
                                        <circle cx="20" cy="21" r="1" />
                                        <path
                                            d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"
                                        />
                                    </svg>
                                    Add to cart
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

                    <div class="w-full block sm:hidden my-3">
                        <div
                            v-if="!isVendor"
                            class="w-full block sm:hidden my-3"
                        >
                            <button
                                v-if="itemAdded == false"
                                type="submit"
                                @click="addToCart(item_id, quantity)"
                                class="p-2.5 text-sm flex items-center justify-center font-medium w-full text-white main_color_bg rounded border main_border_color"
                            >
                                <svg
                                    class="h-6 w-6 mx-3"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <circle cx="9" cy="21" r="1" />
                                    <circle cx="20" cy="21" r="1" />
                                    <path
                                        d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"
                                    />
                                </svg>
                                Add to cart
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
                <div
                    class="container w-full py-7 text-2xl font-bold hidden sm:flex justify-center items-center"
                >
                    <h1>Similar Products</h1>
                </div>
                <products_carousel
                    :products="similarProducts"
                    class="hidden my-4 sm:block"
                />
            </div>
        </transition>
    </div>
</template>

<script>
import { Carousel, Slide } from "vue-carousel";
import products_carousel from "./components/products_carousel.vue";
import selectAddress from "./components/select-adress.vue";
import loading from "./components/loading.vue";
export default {
    name: "singleProduct",

    props: ["isVendor"],
    components: {
        products_carousel,
        loading,
        selectAddress,
        Carousel,
        Slide,
    },
    data() {
        return {
            isloading: true,
            variant: "",
            item_id: "",
            price: "",
            ProductUrl: "",
            similarProductUrl: "",
            getProduct: {},
            similarProducts: [],
            quantity: 1,
            baseurl: "",
            items: [],
            itemAdded: false,
            selected_address: '',
        };
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        getProductUrl() {
            let url = window.location.href;
            let getUrl = url.replace("product", "single-item");

            this.ProductUrl = getUrl;
        },
        getSimilarProductsUrl() {
            let url = window.location.href;
            let getUrl = url.replace("product", "similar-products");

            this.similarProductUrl = getUrl.slice(0, getUrl.length - 2);
        },
        fetch_Product() {
            axios.get(`${this.ProductUrl}`).then((response) => {
                this.getProduct = response.data.data;
                this.fetch_similarProducts();
            });
        },
        select_default_variant() {
            if (this.getProduct.variants.length > 0) {
                this.item_id = this.getProduct.variants[0].variant.item_id;
                this.variant = this.getProduct.variants[0].variant.item_id;
                this.price = this.getProduct.variants[0].variant.price;
            } else {
                this.item_id = this.getProduct.id;
                this.price = this.getProduct.price;
            }

        },
        fetch_similarProducts() {
            axios
                .get(`${this.similarProductUrl}`)
                .then((response) => {
                    this.similarProducts = response.data.data;
                    this.select_default_variant();
                    this.endloadPage();
                })
                .catch((error) => {
                    this.select_default_variant();
                    this.endloadPage();
                });
        },
        addQuantity() {
            this.quantity += 1;
        },
        subtractQuantity() {
            if (this.quantity > 1) {
                this.quantity -= 1;
            }
        },
        addToCart(id, quantity) {
            this.itemAdded = true;
            let formData = new FormData();

            formData.append("item_id", id);
            formData.append("item_quantity", quantity);
            formData.append("selected_address", this.selected_address);

            axios.post(`${this.baseurl}cart`, formData).then((res) => {
                this.itemAdded = false;
                let countItems = document.querySelector('#countItems');
                let countItemsPhone = document.querySelector('#countItemsPhone');
                countItems.innerHTML = res.data.item_count;
                countItemsPhone.innerHTML = res.data.item_count;
                localStorage.setItem("item_count" , res.data.item_count);
            });
        },
        loadPage() {
            this.isloading = true;
            let countItems = document.querySelector("#countItems");
            let countItemsPhone = document.querySelector("#countItemsPhone");
            if(countItems){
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
        // goToVendor(id) {
        //     window.location.href = this.baseurl + `all-vendors`;
        // },
        // goToCategory() {
        //     window.location.href = this.baseurl + `all-categories`;
        // },
    },
    mounted() {
        this.loadPage();
        this.getQueryVariable();
        this.getProductUrl();
        this.getSimilarProductsUrl();
        this.fetch_Product();
    },
};
</script>
<style></style>
