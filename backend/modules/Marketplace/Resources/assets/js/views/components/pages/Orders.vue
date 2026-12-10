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
                    <div>Orders</div>
                    <div class="text-lg font-normal">
                        View your order history and check the delivery status
                        for items
                    </div>
                </div>
                <div class="container flex justify-center flex-col">
                    <div
                        v-for="order in Orders"
                        :key="order.id"
                        class="p-4 bg-white mx-1 my-4 grid grid-cols-1 sm:grid-cols-5 gap-3 rounded"
                    >
                        <div class="flex justify-between">
                            <div>
                                <div class="font-bold my-4">
                                    #{{ order.id }}
                                </div>
                                <div>
                                    Placed on
                                    {{ order.created_at.substr(0, 10) }}
                                </div>
                            </div>
                            <span
                                v-if="order.status == 1"
                                class="discount_bg py-1 px-3 h-fit rounded flex sm:hidden"
                            >
                                Ordered
                            </span>
                            <span
                                v-if="order.status == 2"
                                class="discount_bg py-1 px-3 h-fit rounded flex sm:hidden"
                            >
                            Processing
                            </span>
                            <span
                                v-if="order.status == 3"
                                class="discount_bg py-1 px-3 h-fit rounded flex sm:hidden"
                            >
                                On its way
                            </span>
                            <span
                                v-if="order.status == 4"
                                class="discount_bg py-1 px-3 h-fit rounded flex sm:hidden"
                            >
                                Delivered
                            </span>
                        </div>
                        <div
                            class="sm:col-span-3 flex justify-between items-end"
                        >
                            <div class="flex items-end">
                                <div
                                    v-for="item in order.items"
                                    :key="item.id"
                                    class="my-3 mx-4 w-fit flex flex-col justify-center"
                                >
                                    <img
                                        v-if="item.picture"
                                        class="mx-auto w-12 sm:w-20"
                                        :src="item.picture"
                                    />
                                    <img
                                        class="mx-auto w-12 sm:w-20"
                                        v-else
                                        src="/../../../../../public/images/Product.png"
                                        alt=""
                                    />
                                    <div class="my-2 text-xs sm:text-base">
                                        {{ item.name }}
                                    </div>
                                </div>
                            </div>
                            <div
                                class="main_color_text text-xs w-20 sm:text-base flex underline sm:hidden"
                                @click="goToOrder(order.id)"
                            >
                                View details
                            </div>
                        </div>
                        <div>
                            <div
                                class="hidden sm:flex justify-between flex-col items-center h-full py-2"
                            >
                                <span
                                    v-if="order.status == 1"
                                    class="discount_bg py-1 px-3 h-fit rounded  hidden sm:block"
                                >
                                    Ordered
                                </span>
                                <span
                                    v-if="order.status == 2"
                                    class="discount_bg py-1 px-3 h-fit rounded  hidden sm:block"
                                >
                                    Processing
                                </span>
                                <span
                                    v-if="order.status == 3"
                                    class="discount_bg py-1 px-3 h-fit rounded  hidden sm:block"
                                >
                                    On its way
                                </span>
                                <span
                                    v-if="order.status == 4"
                                    class="discount_bg py-1 px-3 h-fit rounded  hidden sm:block"
                                >
                                    Delivered
                                </span>
                                <span
                                    class="main_color_text underline cursor-pointer"
                                    @click="goToOrder(order.id)"
                                >
                                    View details
                                </span>
                            </div>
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
export default {
    name: "orders",
    data() {
        return {
            isloading: true,
            ordersUrl: "",
            Orders: [],
        };
    },
    mounted() {
        this.loadPage();
        this.getQueryVariable();
        this.getOrdersUrl();
        this.getAllOrders();
    },
    components: {
        Carousel,
        Slide,
        loading,
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        goToOrder(id) {
            window.location.href = this.baseurl + `my-order/${id}`;
        },
        getOrdersUrl() {
            let url = window.location.href;
            let getUrl = url.replace("my-orders", "orders");

            this.ordersUrl = getUrl;
        },
        getAllOrders() {
            axios.get(`${this.ordersUrl}`).then((response) => {
                this.Orders = response.data.data;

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
