<template>
    <div class="">
        <Modal @closeModalComponent="(value) => this.$emit('closeComponent', value)
            ">
            <!-- Loader -->
            <div v-if="!isLoaded" class="flex justify-center p-4 dark:bg-schemePrimary-black dark:text-white">
                <div role="status">
                    <svg class="inline w-10 h-10 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                        viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                            fill="currentColor" />
                        <path
                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                            fill="currentFill" />
                    </svg>
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
            <!-- Loader Ends -->
            <div v-if="isLoaded" class="dark:bg-schemePrimary-black dark:text-white p-1">
                <div class="!w-[45rem] h-[30rem] space-y-2 p-3 mb-4 relative dark:bg-schemePrimary-black dark:text-white">
                    <div class="w-full h-full overflow-hidden p-2 dark:bg-schemePrimary-black dark:text-white" dir="ltr">
                        <!-- RHS -->
                        <div
                            class="w-full full h-full p-4 overflow-y-auto scrollbar dark:bg-schemePrimary-black dark:text-white">
                            <!-- Title -->
                            <p
                                class="font-bold text-center mb-3 text-lg text-schemePrimary-blue dark:text-white capitalize">
                                {{
                                    translations.suspends.suspends_list
                                    ? translations.suspends.suspends_list
                                    : "suspends list "
                                }}
                            </p>

                            <!-- Title Ends -->

                            <!-- Search -->
                            <div class="relative w-1/2 mx-auto">
                                <div class="flex absolute inset-y-0 left-0 items-center px-3 pointer-events-none">
                                    <svg aria-hidden="true" class="w-5 h-5 text-schemePrimary-blue dark:text-white"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="search" id="default-search" v-model="searchTerm" @input="filterOrders"
                                    class="block border-gray-300 p-2 text-center w-full text-sm text-gray-900 bg-white dark:bg-schemePrimary-black rounded focus:border-schemePrimary-blue"
                                    placeholder="
                                        search... .
                                    " :class="[
                                        currentlang == 'ar-SA' ? 'arabic' : '',
                                    ]" />
                            </div>
                            <!-- Search Ends -->
                            <div class="h-5/6 overflow-y-auto scrollbar dark:bg-schemePrimary-black dark:text-white">
                                <SuspendItem v-for="(item, index) in filterOrders" :key="index" :data="item"
                                    :isLoading="isRemovingSuspend" :isProcessed="processedSuspenseId" :currency="currency"
                                    :translations="translations" @removeItem="removeSuspendItem" @retrieveItem="(value) => $emit('retrieveId', value)
                                        " />
                            </div>
                        </div>
                        <!-- RHS Ends -->
                    </div>
                    <!-- LHS Ends -->
                </div>
                <div class="w-full px-40">
                    <button type="button" @click="$emit('closeComponent', false)"
                        class="w-full inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-schemePrimary-blue hover:text-white hover:bg-schemePrimary-blue dark:border-white dark:text-white rounded-md">
                        {{
                            translations.cancel ? translations.cancel : "cancel"
                        }}
                    </button>
                </div>
            </div>
        </Modal>
    </div>
</template>
<script>
import CancelShiftLineItem from "./CancelShiftLineItem";
import SuspendItem from "./SuspendListItem.vue";
import Modal from "./ModalComponent";
import toastNotify from "../../mixins/notification.js";
import { mapActions, mapGetters } from "vuex";
export default {
    components: {
        CancelShiftLineItem,
        SuspendItem,
        Modal,
    },
    props: {
        companyName: { type: String, default: "" },
        companyId: { type: String | Number, required: true },
        currentOrder: { type: Object, required: true, default: {} },
        currentlang: { type: String, default: "" },
        currency: {
            type: Object,
            default: function () {
                return {
                    decimal_mark: ".",
                    precision: 2,
                    symbol: "$",
                    symbol_first: 1,
                    thousands_separator: ",",
                };
            },
        },
        translations: {
            type: Object,
            default: function () {
                return {};
            },
        },
        suspend: { type: Object, required: true, default: {} },
    },
    data() {
        return {
            isLoaded: false,
            searchTerm: "",
            items: [],
            ordersItem: {
                time: new Date()
                    .toISOString()
                    .replace("T", " ")
                    .substring(0, 19),
            },
            isAddingSuspend: false,
            isRemovingSuspend: false,
            processedSuspenseId: "",
            filteredOrders: [],
        };
    },
    computed: {
        ...mapGetters(["getPendingOrders"]),
        filterOrders() {
            const searchTermLower = this.searchTerm.toLowerCase();
            //when not empty getPendingOrders then filter by search term like by invoice number, table number and issued 
            //at

            // Check if getPendingOrders is not  empty
            if (this.getPendingOrders.length > 0) {
                // Filter orders based on search term
                return this.getPendingOrders.filter((order) => {
                    console.log(order);
                    const invoiceNumberLower = order.invoice_number.toLowerCase();
                    //if order.table number is null or number then convert to string
                    const tableNumber = order.table_number == null ? "" : order.table_number.toString();
                    const tableNumberLower = tableNumber.toLowerCase();
                    const issuedAtLower = order.issued_at.toLowerCase();

                    return (
                        invoiceNumberLower.includes(searchTermLower) ||
                        tableNumberLower.includes(searchTermLower) ||
                        issuedAtLower.includes(searchTermLower)
                    );
                });
            } else {
                // If getPendingOrders is empty, return an empty array
                return [];
            }
        },
    },
    created() {
        this.fetchSuspendsList();
    },
    mounted() { },
    methods: {
        ...mapActions(["fetchPendingOrders", "DeletePendingOrder"]),

        async fetchSuspendsList() {
            this.isLoaded = false;
            this.fetchPendingOrders()
                .then((response) => {
                    this.isLoaded = true;
                })
                .finally(() => {
                    this.filteredOrders = this.getPendingOrders;
                    this.isLoaded = true;
                });
        },
        removeSuspendItem(suspendId) {
            this.isRemovingSuspend = true;
            this.processedSuspenseId = suspendId;
            this.DeletePendingOrder(suspendId).then(() => {
                toastNotify(
                    `${this.translations.suspends.suspend_has_been_deleted}`
                        ? `${this.translations.suspends.suspend_has_been_deleted}`
                        : "Suspend has been deleted",
                    "success"
                );

                this.isRemovingSuspend = false;
                this.processedSuspenseId = "";
            });
        },
    },
};
</script>
