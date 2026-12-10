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
                    class="container flex justify-center flex-col items-center text-4xl font-bold my-10"
                >
                    <div>Order #{{ Order.id }}</div>
                    <div class="text-lg font-normal">
                        Placed on {{ Order.created_at.substr(0, 10) }}
                    </div>
                </div>

                <div
                    class="container grid grid-cols-1 sm:grid-cols-3 gap-x-4 mb-4"
                >
                    <div class="col-span-1 sm:col-span-2">
                        <div class="font-bold text-3xl my-7 block sm:hidden">
                            Order Status
                        </div>
                        <div
                            class="bg-white rounded site_shadow p-5 block sm:hidden text-lg"
                        >
                        <orderStatus :Order="Order" />
                        </div>
                        <div class="font-bold text-3xl my-7">Address</div>
                        <div class="bg-white rounded site_shadow p-5">
                            <div class="Adress grid grid-cols-3">
                                <div
                                    class="col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-x-4"
                                >
                                    <div>
                                        <div class="my-3">
                                            <span class="font-bold"
                                                >Country:</span
                                            >
                                            <span>{{
                                                Order.billing_country
                                                    ? Order.billing_country
                                                    : "---"
                                            }}</span>
                                        </div>
                                        <div class="my-3">
                                            <span class="font-bold"
                                                >Neighborhood:</span
                                            >
                                            <span>{{
                                                Order.billing_neighborhood
                                            }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="my-3">
                                            <span class="font-bold">City:</span>
                                            <span>{{
                                                Order.billing_city
                                                    ? Order.billing_city
                                                    : "---"
                                            }}</span>
                                        </div>
                                        <div class="my-3">
                                            <span class="font-bold"
                                                >Street:</span
                                            >
                                            <span>{{
                                                Order.billing_street
                                            }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-span-3">
                                    <div class="my-3">
                                        {{ Order.billing_line1 }}
                                    </div>
                                    <div class="my-3">
                                        {{ Order.billing_line2 }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="font-bold text-3xl my-7">Order Details</div>

                        <div class="bg-white rounded site_shadow p-5 mt-4">
                            <div
                                v-for="item in Order.items"
                                :key="item.id"
                                class="grid grid-cols-3 gap-4 rounded site_shadow mb-2 py-3 px-2"
                            >
                                <div class="grid col-span-2 grid-cols-2 gap-2">
                                    <div
                                        class="w-full flex justify-start items-center p-2"
                                    >
                                        <img
                                            v-if="item.picture"
                                            class="h-16 w-16"
                                            :src="item.picture"
                                        />
                                        <img
                                            class="h-16 w-16"
                                            v-else
                                            src="/../../../../../public/images/Product.png"
                                            alt=""
                                        />
                                    </div>
                                    <div>
                                        <div class="text-sm">
                                            {{ item.name }}
                                        </div>
                                        <div class="text-black-300 text-xs">
                                            {{
                                                item.vendor_name
                                                    ? item.vendor_name
                                                    : "vendor_name"
                                            }}
                                        </div>
                                        <div>Qty: {{ item.quantity }}</div>
                                    </div>
                                </div>
                                <div class="flex justify-end items-end">
                                    <span class=""
                                        >{{ item.billing_price }} SR</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="font-bold text-3xl my-7 hidden sm:block">
                            Order Status
                        </div>
                        <div
                            class="bg-white rounded site_shadow p-5 hidden sm:block text-lg"
                        >
                        <orderStatus :Order="Order" />
                        </div>
                        <div class="font-bold text-3xl my-7">Order Invoice</div>
                        <div class="bg-white rounded site_shadow p-5">
                            <div class="flex justify-between px-3 my-4">
                                <span>Subtotal</span>
                                <span class=""
                                    >{{
                                        Order.billing_subtotal
                                            ? Order.billing_subtotal.toFixed(2)
                                            : "0.00"
                                    }}
                                    SR</span
                                >
                            </div>
                            <div class="flex justify-between px-3 my-4">
                                <span>TAX</span>
                                <span class=""
                                    >{{
                                        Order.TAX
                                            ? Order.TAX.toFixed(2)
                                            : "0.00"
                                    }}
                                    SR</span
                                >
                            </div>
                            <div class="flex justify-between px-3 my-4">
                                <span>Discount</span>
                                <span class="">{{
                                    Order.discount ? Order.discount.toFixed(2) : "0.00"
                                }}
                            SR</span>
                            </div>
                            <div class="flex justify-between px-3 my-4">
                                <span>Shipping</span>
                                <span class=""
                                    >{{
                                        Order.shipping ? Order.shipping.toFixed(2) : "0.00"
                                    }}
                                    SR</span
                                >
                            </div>
                            <div class="h-0.5 my-7 bg-black-300 w-full"></div>
                            <div class="flex justify-between px-3 mt-7">
                                <span class="text-lg font-bold">Total</span>
                                <span class="main_color_text text-lg"
                                    >{{
                                        Order.billing_total
                                            ? Order.billing_total
                                            : "0.00"
                                    }}
                                    SR</span
                                >
                            </div>
                        </div>
                        <div class="font-bold text-3xl my-7">
                            Payment Method
                        </div>
                        <div class="bg-white rounded site_shadow p-5">
                            <img
                                v-if="Order.payment_method == 'visa'"
                                class="max-h-12 w-14"
                                src="/../../../../../public/images/visa.png"
                            />
                            <img
                                v-if="Order.payment_method == 'cash'"
                                class="max-h-12"
                                src="/../../../../../public/images/bi_cash.png"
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
import loading from "./components/loading.vue";
import orderStatus from "./components/order-status.vue";
export default {
    name: "order",
    data() {
        return {
            isloading: true,
            ordersUrl: "",
            Order: {},
        };
    },
    mounted() {
        this.loadPage();
        this.getOrdersUrl();
        this.getOrder();
    },
    components: {
        Carousel,
        Slide,
        loading,
        orderStatus,
    },
    methods: {
        getOrdersUrl() {
            let url = window.location.href;
            let getUrl = url.replace("my-order", "orders");

            this.ordersUrl = getUrl;
        },
        getOrder() {
            axios.get(`${this.ordersUrl}`).then((response) => {
                this.Order = response.data.data;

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
<style>
.circle {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background-color: #d1d5db;
}
.active_circle {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background-color: #11e3ab;
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
}
.circle_line {
    color: #d1d5db;
}
.active_line {
    color: #11e3ab;
}
</style>