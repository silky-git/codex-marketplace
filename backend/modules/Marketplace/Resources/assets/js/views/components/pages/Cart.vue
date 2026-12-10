<template>
    <div>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == true" class="home_sec">
                <loading />
            </div>
        </transition>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == false" class="home_sec mt-10 pt-8">
                <div class="notFound container" v-if="getCart.item_count == 0">
                    <div
                        class="w-full flex flex-col justify-center items-center h-full"
                    >
                        <img src="/../../../../../public/images/cart.png" />
                        Your cart is empty, browse our products and add some to
                        cart
                        <div
                            class="w-full flex items-center justify-center my-2"
                        >
                            <button
                                @click="goToHome()"
                                class="p-2.5 site_shadow px-12 ml-2 text-sm font-medium main_color_text bg-white rounded border main_border_color"
                            >
                                Back to home
                            </button>
                        </div>
                    </div>
                </div>
                <div class="found mb-4" v-if="getCart.item_count > 0">
                    <div
                        class="container flex justify-center items-center text-4xl font-bold my-10"
                    >
                        Cart ({{ getCart.item_count }} items)
                    </div>
                    <div
                        class="container grid grid-cols-1 sm:grid-cols-3 gap-6"
                    >
                        <div
                            class="order_items sm:col-span-2 bg-white rounded site_shadow px-4 order-2 sm:order-1"
                        >
                            <div v-for="item in getCart.items" :key="item.id">
                                <product
                                    :item="item"
                                    :CartUrl="CartUrl"
                                    @update-quantity-plus="getItemsPlus"
                                    @update-quantity-subtruct="getItemsSubtruct"
                                    @remove-quantity="removeItem"
                                />
                            </div>
                        </div>
                        <div
                            v-if="add == true"
                            class="Order_Summary sm:order_sammary_h bg-white rounded site_shadow p-5 order-1 sm:order-2"
                        >
                            <img
                                class="mx-auto w-80"
                                src="/../../../../../../public/images/shoppingloader.gif"
                                alt=""
                            />
                        </div>
                        <div
                            v-if="add == false"
                            class="Order_Summary sm:order_sammary_h bg-white rounded site_shadow p-5 order-1 sm:order-2"
                        >
                            <div class="font-bold text-3xl mb-7">
                                Order Summary
                            </div>
                            <div class="flex justify-between px-3 my-4">
                                <span>Subtotal</span>
                                <span class="">{{ getCart.subtotal.toFixed(2) }} SR</span>
                            </div>
                            <div class="flex justify-between px-3 my-4">
                                <span>TAX</span>
                                <span class="">{{ getCart.tax .toFixed(2)}} SR</span>
                            </div>
                            <div class="flex justify-between px-3 my-4">
                                <span>Discount</span>
                                <span class="">{{ getCart.discount.toFixed(2) }} SR</span>
                            </div>
                            <div class="flex justify-between px-3 my-4">
                                <span>Shipping</span>
                                <span class="">{{ getCart.shipping.toFixed(2) }} SR</span>
                            </div>
                            <div class="h-0.5 my-7 bg-black-300 w-full"></div>
                            <div class="flex justify-between px-3 mt-7">
                                <span class="text-lg font-bold">Total</span>
                                <span class="main_color_text text-lg"
                                    >{{ (getCart.total + getCart.tax ).toFixed(2)}} SR</span
                                >
                            </div>
                            <div
                                class="mt-14 w-full sm:flex items-end justify-center hidden"
                            >
                                <button
                                    type="submit"
                                    @click="goToCheckout()"
                                    class="p-2.5 w-3/4 site_shadow px-12 ml-2 text-sm font-medium text-white main_color_bg rounded border main_border_color"
                                >
                                    Proceed to checkout
                                </button>
                            </div>
                            <div
                                class="my-5 w-full sm:flex items-end justify-center hidden"
                            >
                                <button
                                    @click="goToHome()"
                                    class="p-2.5 w-3/4 site_shadow px-12 ml-2 text-sm font-medium main_color_text bg-white rounded border main_border_color"
                                >
                                    Continue shopping
                                </button>
                            </div>
                        </div>
                    </div>
                    <div
                        class="mt-20 w-full flex items-end justify-center sm:hidden"
                    >
                        <button
                            @click="goToCheckout()"
                            type="submit"
                            class="p-2.5 w-3/4 site_shadow px-12 ml-2 text-sm font-medium text-white main_color_bg rounded border main_border_color"
                        >
                            Proceed to checkout
                        </button>
                    </div>
                    <div
                        class="my-5 w-full flex items-end justify-center sm:hidden"
                    >
                        <button
                            @click="goToHome()"
                            class="p-2.5 w-3/4 site_shadow px-12 ml-2 text-sm font-medium main_color_text bg-white rounded border main_border_color"
                        >
                            Continue shopping
                        </button>
                    </div>
                </div>
            </div>
        </transition>
    </div>
</template>

<script>
import { Carousel, Slide } from "vue-carousel";
import loading from "./components/loading.vue";
import product from "./components/product_in_cart.vue";
export default {
    name: "cart",
    data() {
        return {
            isloading: true,
            baseurl: "",
            CartUrl: "",
            getCart: [],
            subtract: false,
            add: false,
            updatedProducts: [],
        };
    },
    mounted() {
        this.loadPage();
        this.getQueryVariable();
        this.getCartUrl();
        this.getCartItems();
    },
    components: {
        Carousel,
        Slide,
        loading,
        product,
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        getCartUrl() {
            let url = window.location.href;
            let getUrl = url.replace("my-cart", "cart");

            this.CartUrl = getUrl;
        },
        getCartItems() {
            this.add = true;
            this.subtract = true;
            axios.get(`${this.CartUrl}`).then((response) => {
                this.getCart = response.data;
                this.add = false;
                this.subtract = false;
                this.endloadPage();
            });
        },
        getItemsPlus(product) {
            const index = this.updatedProducts.findIndex(
                (object) => object.item_id === product.id
            );
            if (index === -1) {
                this.updatedProducts.push({
                    item_id: product.id,
                    item_quantity: product.quantity,
                });
                this.getCart.subtotal += product.price;
                this.getCart.total += product.price;
                for ( var i = 0; i < product.tax_data.length; i++) {
                      this.getCart.tax += product.tax_data[i].rate * product.price /100;
                }
            } else {
                this.updatedProducts[index].item_quantity = product.quantity;
                this.getCart.subtotal += product.price;
                this.getCart.total += product.price;
                for ( var i = 0; i < product.tax_data.length; i++) {
                      this.getCart.tax += product.tax_data[i].rate * product.price /100;
                }
            }

            console.log("Products", this.updatedProducts);
        },
        getItemsSubtruct(product) {
            const index = this.updatedProducts.findIndex(
                (object) => object.item_id === product.id
            );
            if (index === -1) {
                this.updatedProducts.push({
                    item_id: product.id,
                    item_quantity: product.quantity,
                });
                this.getCart.subtotal -= product.price;
                this.getCart.total -= product.price;
                for ( var i = 0; i < product.tax_data.length; i++) {
                      this.getCart.tax -= product.tax_data[i].rate * product.price /100;
                }
            } else {
                this.updatedProducts[index].item_quantity = product.quantity;
                this.getCart.subtotal -= product.price;
                this.getCart.total -= product.price;
                for ( var i = 0; i < product.tax_data.length; i++) {
                      this.getCart.tax -= product.tax_data[i].rate * product.price /100;
                }
            }

            console.log("Products", this.updatedProducts);
        },
        removeItem(product) {
            this.getCart.items = this.getCart.items.filter(
                (object) => object.id != product.id
            );
            const total = product.quantity * product.price;
            for ( var i = 0; i < product.tax_data.length; i++) {
                      this.getCart.tax -= product.tax_data[i].rate * product.quantity * product.price /100;
                }
            this.getCart.subtotal -= total;
            this.getCart.total -= total;
            let countItems = document.querySelector("#countItems");
            let countItemsPhone = document.querySelector("#countItemsPhone");
            const item_count = localStorage.getItem("item_count") - 1;
            countItems.innerHTML = localStorage.getItem("item_count") - 1;
            countItemsPhone.innerHTML = localStorage.getItem("item_count") - 1;
            localStorage.setItem("item_count", item_count);
        },
        goToHome() {
            let baseUrl = url + "/marketplace/";
            window.location.href = baseUrl;
        },
        goToCheckout() {
            if (this.updatedProducts.length > 0) {
                let formData = new FormData();
                formData.append(
                    "items[]",
                    JSON.stringify(this.updatedProducts)
                );

                axios
                    .post(`${this.baseurl}cart/update-cart-products`, formData)
                    .then(() => {
                        window.location.href = `${this.baseurl}order/checkout`;
                        console.log("Checkout");
                    });
            } else {
                window.location.href = `${this.baseurl}order/checkout`;
            }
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
