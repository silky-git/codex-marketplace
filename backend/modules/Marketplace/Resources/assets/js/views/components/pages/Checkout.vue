<template>
    <div>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == true" class="home_sec">
                <loading />
            </div>
        </transition>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == false" class="home_sec mt-10 pt-8">
                <transition name="slide-fade" mode="out-in">
                    <div class="notFound container" v-if="finishorder == true">
                        <div
                            class="w-full flex flex-col justify-center text-center items-center h-full"
                        >
                            <img
                                class="my-4"
                                src="/../../../../../public/images/order_done.png"
                            />
                            Your order has een confirmed successfully, you can
                            track your order from your profile
                            <div
                                class="w-full flex items-center justify-center my-2"
                            >
                                <button
                                    @click="goToHome()"
                                    class="p-2.5 site_shadow px-12 my-4 ml-2 text-sm font-medium main_color_text bg-white rounded border main_border_color"
                                >
                                    Back to home
                                </button>
                            </div>
                        </div>
                    </div>
                </transition>
                <div class="found my-4" v-if="finishorder == false">
                    <div
                        class="container grid grid-cols-1 sm:grid-cols-3 gap-6"
                    >
                        <div
                            class="order_items order-2 sm:order-1 sm:col-span-2 px-4"
                        >
                            <nav class="mb-12 hidden sm:flex justify-center">
                                <ol class="flex">
                                    <li
                                        @click="step = 1"
                                        class="relative w-[150px] text-center text-sm font-light italic after:content-[''] after:absolute after:left-[50%] after:top-[200%] after:w-5 after:h-5 after:bg-blue-500 after:rounded-full after:z-50"
                                    >
                                        Contact
                                    </li>
                                    <li
                                        @click="step = 2"
                                        :class="[
                                            step == 2 || step == 3
                                                ? classOne
                                                : classTwo,
                                        ]"
                                    >
                                        Address
                                    </li>
                                    <li
                                        @click="!no_Adress ? (step = 3) : ''"
                                        :disabled="no_Adress"
                                        :class="[
                                            step == 3 ? classOne : classTwo,
                                        ]"
                                    >
                                        Payment
                                    </li>
                                </ol>
                            </nav>
                            <transition name="slide-fade" mode="out-in">
                                <div class="checkoutStepOne" v-if="step == 1">
                                    <div class="my-2 font-bold">
                                        Contact Information
                                    </div>
                                    <div
                                        class="bg-white rounded site_shadow p-5 my-4"
                                    >
                                        <form>
                                            <div
                                                class="grid grid-cols-1 sm:grid-cols-2 gap-4"
                                            >
                                                <div class="mb-6">
                                                    <label
                                                        for="text"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                                        >Name*</label
                                                    >
                                                    <input
                                                        type="text"
                                                        id="text"
                                                        disabled
                                                        :value="
                                                            Contact_info.name
                                                        "
                                                        class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                                        required=""
                                                    />
                                                </div>
                                                <div class="mb-6">
                                                    <label
                                                        for="email*"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                                        >Email*</label
                                                    >
                                                    <input
                                                        type="email"
                                                        id="email"
                                                        disabled
                                                        :value="
                                                            Contact_info.email
                                                        "
                                                        class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                                        required=""
                                                    />
                                                </div>
                                                <div class="mb-6">
                                                    <label
                                                        for="phone"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                                        >Phone number*</label
                                                    >
                                                    <input
                                                        type="phone"
                                                        id="phone"
                                                        disabled
                                                        :value="
                                                            Contact_info.phone
                                                        "
                                                        class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                                        required=""
                                                    />
                                                </div>
                                                <div class="mb-6">
                                                    <label
                                                        for="Commercialregistrationn*"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                                        >Commercial registration
                                                        no.</label
                                                    >
                                                    <input
                                                        type="text"
                                                        disabled
                                                        :value="
                                                            Contact_info.commercial_registration_number
                                                        "
                                                        id="Commercialregistrationn"
                                                        class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                                        required=""
                                                    />
                                                </div>
                                                <div class="mb-6">
                                                    <label
                                                        for="Municipal"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                                        >Municipal license
                                                        no.</label
                                                    >
                                                    <input
                                                        type="text"
                                                        id="Municipal"
                                                        class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                                        required=""
                                                    />
                                                </div>
                                                <div class="mb-6">
                                                    <label
                                                        for="Tax"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                                        >Tax no.</label
                                                    >
                                                    <input
                                                        type="text"
                                                        id="Tax"
                                                        disabled
                                                        :value="
                                                            Contact_info.tax_number
                                                        "
                                                        class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                                        required=""
                                                    />
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </transition>
                            <transition name="slide-fade" mode="out-in">
                                <div class="checkoutStepTwo" v-if="step == 2">
                                    <div class="flex justify-between my-2 p-2">
                                        <div class="font-bold">Address</div>
                                        <div class="flex">
                                            <span
                                                class="mx-2 text-red-500 text-xs flex"
                                                v-if="no_Adress"
                                            >
                                                <span> add your address </span>
                                                <svg
                                                    class="w-4 h-4 mx-1"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M17 8l4 4m0 0l-4 4m4-4H3"
                                                    ></path>
                                                </svg>
                                            </span>
                                            <span
                                                class="main_color_text underline cursor-pointer"
                                                @click="goToAddress_book()"
                                            >
                                                Address book
                                            </span>
                                        </div>
                                    </div>

                                    <div
                                        class="bg-white rounded site_shadow p-5 my-4"
                                    >
                                        <form>
                                            <div
                                                class="grid grid-cols-1 sm:grid-cols-2 gap-4"
                                            >
                                                <div>
                                                    <div class="mb-6">
                                                        <label
                                                            for="text"
                                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                                            >Country*</label
                                                        >
                                                        <input
                                                            type="text"
                                                            id="text"
                                                            disabled
                                                            :value="
                                                                selectedAdress.neighborhood
                                                            "
                                                            class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                                            required=""
                                                        />
                                                    </div>
                                                    <div class="mb-6">
                                                        <label
                                                            for="Neighborhood*"
                                                            disabled
                                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                                            >Neighborhood*</label
                                                        >
                                                        <input
                                                            type="text"
                                                            disabled
                                                            :value="
                                                                selectedAdress.neighborhood
                                                            "
                                                            id="Neighborhood"
                                                            class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                                            required=""
                                                        />
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="mb-6">
                                                        <label
                                                            for="city"
                                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                                            >City*</label
                                                        >
                                                        <input
                                                            type="text"
                                                            id="city"
                                                            disabled
                                                            :value="
                                                                selectedAdress.city
                                                            "
                                                            class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                                            required=""
                                                        />
                                                    </div>
                                                    <div class="mb-6">
                                                        <label
                                                            for="street"
                                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                                            >Street</label
                                                        >
                                                        <input
                                                            type="text"
                                                            id="phone"
                                                            disabled
                                                            :value="
                                                                selectedAdress.street
                                                            "
                                                            class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                                            required=""
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-6">
                                                <label
                                                    for="Addressline1"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                                    >Address line1*</label
                                                >
                                                <input
                                                    type="text"
                                                    id="Addressline1"
                                                    :value="
                                                        selectedAdress.line1
                                                    "
                                                    disabled
                                                    class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                                    required=""
                                                />
                                            </div>
                                            <div class="mb-6">
                                                <label
                                                    for="Addressline2"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                                    >Address line2*</label
                                                >
                                                <input
                                                    type="text"
                                                    id="Addressline2"
                                                    disabled
                                                    :value="
                                                        selectedAdress.line2
                                                    "
                                                    class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                                    required=""
                                                />
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </transition>
                            <transition name="slide-fade" mode="out-in">
                                <div class="checkoutStepThree" v-if="step == 3">
                                    <div class="my-2 font-bold">
                                        Payment Methods
                                    </div>
                                    <div
                                        class="bg-white rounded site_shadow p-5 my-4"
                                    >
                                        <div
                                            class="chooseAdress grid grid-cols-12 mb-4"
                                        >
                                            <div
                                                class="col-span-1 flex items-start justify-center"
                                            >
                                                <input
                                                    id="default-adress-1"
                                                    type="radio"
                                                    value="cash"
                                                    v-model="selectedmethod"
                                                    name="payment"
                                                    class="w-4 my-4 mr-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                                />
                                            </div>

                                            <div class="payment col-span-11">
                                                <div
                                                    class="flex justify-between items-center"
                                                >
                                                    <div>Cash On Delivery</div>
                                                    <div>
                                                        <img
                                                            class="max-h-12"
                                                            src="/../../../../../public/images/bi_cash.png"
                                                        />
                                                    </div>
                                                </div>
                                                <div
                                                    class="h-0.5 my-7 bg-black-300 w-full"
                                                ></div>
                                            </div>
                                            <div
                                                class="col-span-1 flex items-start justify-center"
                                            >
                                                <input
                                                    id="default-adress-1"
                                                    type="radio"
                                                    value="visa"
                                                    v-model="selectedmethod"
                                                    name="payment"
                                                    class="w-4 my-4 mr-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                                />
                                            </div>
                                            <div class="payment col-span-11">
                                                <div
                                                    class="flex justify-between items-center"
                                                >
                                                    <div>Debit/Credit Card</div>
                                                    <div class="flex">
                                                        <img
                                                            class="max-h-12 w-14"
                                                            src="/../../../../../public/images/visa.png"
                                                        />
                                                        <img
                                                            class="max-h-12 w-14"
                                                            src="/../../../../../public/images/mastercard.png"
                                                        />
                                                        <img
                                                            class="max-h-12 w-14"
                                                            src="/../../../../../public/images/paypal.png"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </transition>
                            <div
                                class="my-4 w-full flex items-end justify-center"
                            >
                                <button
                                    v-if="step == 1"
                                    @click="step = 2"
                                    type="submit"
                                    class="p-2.5 w-1/2 site_shadow px-12 ml-2 text-sm font-medium text-white main_color_bg rounded border main_border_color"
                                >
                                    Continue
                                </button>
                                <button
                                    v-if="step == 2"
                                    :disabled="no_Adress"
                                    @click="step = 3"
                                    type="submit"
                                    :class="[
                                        no_Adress
                                            ? ' bg-schemePrimary-gray'
                                            : ' main_color_bg  border main_border_color',
                                    ]"
                                    class="p-2.5 w-1/2 site_shadow px-12 ml-2 text-sm font-medium text-white rounded"
                                >
                                    Continue
                                </button>
                                <button
                                    v-if="step == 3 && itemAdded == false"
                                    @click="
                                        makeOrder();
                                        itemAdded = true;
                                    "
                                    type="submit"
                                    class="p-2.5 w-1/2 site_shadow px-12 ml-2 text-sm font-medium text-white main_color_bg rounded border main_border_color"
                                >
                                    Place Order
                                </button>
                                <button
                                    disabled
                                    v-if="itemAdded == true"
                                    type="button"
                                    class="p-2.5 w-1/2 site_shadow px-12 ml-2 text-sm font-medium text-white main_color_bg rounded border main_border_color"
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
                        <div class="Order_Summary order-1 sm:order-2">
                            <div class="font-bold text-3xl mb-7">
                                Order Summary
                            </div>
                            <div class="bg-white rounded site_shadow p-5">
                                <div
                                    v-for="item in getCart.items"
                                    :key="item.id"
                                    class="grid grid-cols-3 gap-4 rounded site_shadow mb-2 py-3 px-2"
                                >
                                    <div
                                        class="grid col-span-2 grid-cols-2 gap-2"
                                    >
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
                                            >{{ item.price }} SR</span
                                        >
                                    </div>
                                </div>
                                <div class="h-0.5 bg-black-300 w-full"></div>
                                <div class="flex justify-between px-3 my-4">
                                    <span>Subtotal</span>
                                    <span class=""
                                        >{{ getCart.subtotal.toFixed(2) }} SR</span
                                    >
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
                                    <span class=""
                                        >{{ getCart.shipping.toFixed(2) }} SR</span
                                    >
                                </div>
                                <div
                                    class="h-0.5 my-7 bg-black-300 w-full"
                                ></div>
                                <div class="flex justify-between px-3 mt-7">
                                    <span class="text-lg font-bold">Total</span>
                                    <span class="main_color_text text-lg"
                                        >{{ (getCart.total + getCart.tax ).toFixed(2)}} SR</span
                                    >
                                </div>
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
    name: "checkout",
    data() {
        return {
            isloading: true,
            itemAdded: false,
            foundItem: true,
            finishorder: false,
            step: 1,
            baseurl: "",
            CartUrl: "",
            getCart: [],
            Company_contact_info_url: "",
            Contact_info: {},
            classOne:
                "relative w-[150px] text-center text-sm font-light italic before:content-[''] before:absolute before:left-[-50%] before:top-[calc(200%+0.5rem)] before:w-full before:h-1 before:bg-blue-500 after:content-[''] after:absolute after:left-[50%] after:top-[200%] after:w-5 after:h-5 after:bg-blue-500 after:rounded-full after:z-50",
            classTwo:
                "relative w-[150px] text-center text-sm font-light italic before:content-[''] before:absolute before:left-[-50%] before:top-[calc(200%+0.5rem)] before:w-full before:h-1 before:bg-gray-300 after:content-[''] after:absolute after:left-[50%] after:top-[200%] after:w-5 after:h-5 after:bg-gray-300 after:rounded-full after:z-50",
            addressUrl: "",
            getAdress: [],
            selectedAdress: "",
            address_id: "",
            selectedmethod: "cash",
            orderUrl: "",
            no_Adress: false,

        };
    },
    mounted() {
        this.getQueryVariable();

        this.loadPage();
        if (localStorage.step) {
            this.step = localStorage.step;
        }

        this.checkUrl();
        this.getCartUrl();
        this.getCompany_contact_info_url();
        this.getAdrsessUrl();
        this.getOrderUrl();
        this.getCartItems();
    },
    components: {
        Carousel,
        Slide,
        loading,
    },
    methods: {
        goToHome() {
            let url = window.location.href;
            let base = url.indexOf("/marketplace");
            let baseUrl = url.substring(0, base) + "/marketplace/";
            window.location.href = baseUrl;
        },
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        getCartUrl() {
            let url = window.location.href;
            let getUrl = url.replace("order/checkout", "cart");

            this.CartUrl = getUrl;
        },
        getCartItems() {
            axios.get(`${this.CartUrl}`).then((response) => {
                this.getCart = response.data;
                this.getContact_info();
            });
        },
        getCompany_contact_info_url() {
            let url = window.location.href;
            let getUrl = url.replace("order/checkout", "company-contact-info");

            this.Company_contact_info_url = getUrl;
        },
        getContact_info() {
            axios.get(`${this.Company_contact_info_url}`).then((response) => {
                this.Contact_info = response.data.data;
                this.getAllAdresess();
            });
        },
        goToAddress_book() {
            window.location.href = `${this.baseurl}address-book`;
        },
        getAdrsessUrl() {
            let url = window.location.href;
            let getUrl = url.replace("order/checkout", "addresses");

            this.addressUrl = getUrl;
        },
        getOrderUrl() {
            let url = window.location.href;
            let getUrl = url.replace("order/checkout", "orders");

            this.orderUrl = getUrl;
        },
        getAllAdresess() {
            axios.get(`${this.addressUrl}`).then((response) => {
                this.getAdress = response.data.data;
                if (localStorage.getItem("adress")) {
                    this.selectedAdress = JSON.parse(
                        localStorage.getItem("adress")
                    );
                    this.address_id = localStorage.getItem("adress_id");
                } else if (response.data.data.length > 0) {
                    this.selectedAdress = response.data.data[0];
                    this.address_id = response.data.data[0].id;
                } else {
                    this.no_Adress = true;
                }


                this.endloadPage();
            });
        },
        makeOrder() {
            let formData = new FormData();
            formData.append("address_id", this.address_id);
            formData.append("payment_method", this.selectedmethod);

            axios.post(`${this.orderUrl}`, formData).then(() => {
                this.finishorder = true;
                this.step = 1;

                localStorage.removeItem("item_count");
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
        checkUrl() {
            if (localStorage.getItem("url")) {
                if (localStorage.getItem("url") != this.baseurl) {
                    localStorage.clear();
                    console.log("cleard");
                } else {
                    console.log("same");
                }
            }
        },
    },
    watch: {
        step(newName) {
            localStorage.step = newName;
        },
    },
};
</script>
<style></style>
