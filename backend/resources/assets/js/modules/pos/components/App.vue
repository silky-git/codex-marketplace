<template>
    <div
        :class="[
            disabledProductCard ? 'prevent-select' : '',
            dark ? 'dark' : 'light bg-pos',
        ]"
        class="h-screen w-screen flex justify-center dark:bg-black"
        style="overflow: hidden"
    >
        <!-- start mobile layout -->
        <div
            class="h-full w-full overflow-hidden dark:bg-black block lg:hidden relative"
        >
            <!-- open menu -->
            <div
                class="flex h-8 px-2 bg-white dark:bg-schemePrimary-black dark:text-white z-10"
            >
                <div class="flex items-center justify-start w-1/2">
                    <svg
                        @click="openMenuForMobile = !openMenuForMobile"
                        fill="none"
                        class="w-6 h-6"
                        stroke="currentColor"
                        stroke-width="1.5"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"
                        ></path>
                    </svg>
                </div>
                <!-- open order -->
                <div class="flex items-center justify-end w-1/2">
                    <svg
                        v-if="!openOrderScreenModile"
                        @click="openOrderScreenModile = true"
                        fill="none"
                        class="w-6 h-6"
                        stroke="currentColor"
                        stroke-width="1.5"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"
                        ></path>
                    </svg>
                    <span
                        @click="openOrderScreenModile = false"
                        v-if="openOrderScreenModile"
                        class="text-schemePrimary-blue flex cursor-pointer"
                    >
                        <svg
                            data-slot="icon"
                            fill="none"
                            class="w-6 h-6 mx-2"
                            stroke-width="1.5"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15.75 19.5 8.25 12l7.5-7.5"
                            ></path>
                        </svg>
                        Back
                    </span>
                </div>
            </div>

            <menuSection
                v-if="openMenuForMobile"
                :scanMode="scanMode"
                :productsManagementScreen="productsManagementScreen"
                :shiftTimer="shiftTimer"
                @closeRegister="closeRegister"
                :translations="translations"
                :topcategory="topcategory"
                @goToScanMode="
                    scanMode = true;
                    productsManagementScreen = false;
                    ordersScreen = false;
                "
                @goToMenu="
                    scanMode = false;
                    productsManagementScreen = false;
                    ordersScreen = false;
                    editTable = false;
                "
                @goToOrders="
                    scanMode = false;
                    productsManagementScreen = false;
                    ordersScreen = true;
                "
                @openSupport="openSupport = !openSupport"
                @openPriceInquiry="openPriceInquiry = !openPriceInquiry"
                @openShiftEvent="openCancelShift = !openCancelShift"
                @openReturnEvent="openReturnProducts = !openReturnProducts"
                @openSuspendEvent="openSuspend = !openSuspend"
                @openManageItem="productsManagementScreen = true"
                @unselectTable="
                    orderPaymentCompleted();
                    reset_table();
                "
                @openTablesSection="openTablesSection"
                class="dark:bg-black z-50 absolute ltr:left-0 rtl:right-0"
            />
            <div class="overlay" v-if="openMenuForMobile"></div>
            <productsSection
                v-if="!openOrderScreenModile && !productsManagementScreen"
                :currentlang="currentlang"
                :companyId="companyId"
                :currency="currency"
                :scanMode="scanMode"
                :locations="warehouses"
                :default-warehouse="defaultWarehouseId"
                :orders="orders[currentOrderIndex].orders"
                :translations="translations"
                @keyword="(value) => (query.keyword = value)"
                @selectWarehouse="selectWarehouse"
                @productEvent="addProduct"
                @productModifiers="showProductModifiers"
                @RemoveAllProductsScan="RemoveAllProductsScan"
                @searchScan="searchScan"
                @openAddManual="openaAddManual = true"
                @increaseProductOrder="increaseProductOrder"
                @decreaseProductOrder="decreaseProductOrder"
                @removeProductOrder="removeProductOrder"
                @setCategoryID="setCategoryID"
                @selectBundle="showBundle"
                @openProductModifiersComponent="
                    (value) => (openModifiers = value)
                "
            />
            <infinite-loading
                v-if="!openOrderScreenModile && !productsManagementScreen"
                spinner="waveDots"
                :identifier="infiniteId"
                @distance="1"
                @infinite="fetchItems"
            >
                <div slot="no-more"></div>
                <div slot="no-results"></div>
            </infinite-loading>
            <div
                v-if="productsManagementScreen && !openOrderScreenModile"
                class="w-full"
            >
                <productsManagement
                    :currentlang="currentlang"
                    :companyId="companyId"
                    :currency="currency"
                    :locations="warehouses"
                    :default-warehouse="defaultWarehouseId"
                    :translations="translations"
                    @keyword="(value) => (query.keyword = value)"
                    @selectWarehouse="selectWarehouse"
                />
            </div>
            <ordersSection
                v-if="openOrderScreenModile"
                :currentlang="currentlang"
                :companyId="companyId"
                :currency="currency"
                :userName="userName"
                :companyName="companyName"
                :scanMode="scanMode"
                :inputs="inputs"
                :currentTax="currentTax"
                :currentSubTotal="currentSubTotal"
                :currentGrandTotal="currentGrandTotal"
                :orders="orders[currentOrderIndex].orders"
                :customer="orders[currentOrderIndex].customer"
                :DiscountPercentage="DiscountPercentage"
                :currentDiscount="currentDiscount"
                :isPaying="isPaying"
                :paymentScan="paymentScan"
                :translations="translations"
                :topcategory="topcategory"
                :order_finished="order_finished"
                :table_number="String(table_number)"
                @enablePaymentScan="(value) => (paymentScan = value)"
                @choose_payment_method="
                    (value) => (selectedPaymentType = value)
                "
                @makePayment="makePayment"
                @MakeAndOpenPendingOrder="MakeAndOpenPendingOrder"
                @increaseProductOrder="increaseProductOrder"
                @decreaseProductOrder="decreaseProductOrder"
                @removeProductOrder="removeProductOrder"
                @makeDiscount="applyDiscount"
                @changeDiscount="(value) => (discount = value)"
                @proceedToPayment="proceedToPayment"
                @discountTypePercentage="
                    (value) => (DiscountPercentage = value)
                "
                @openChangeCustomers="
                    openChangeCustomers = !openChangeCustomers
                "
                @openAddCustomer="openAddCustomer = !openAddCustomer"
                @select_order_type="selectOrderType"
                @changeProductOrderQuantity="changeProductOrderQuantity"
                @clear_order="
                    orderPaymentCompleted();
                    reset_table();
                "
                @openNoteBox="openNotes = !openNote"
            />
        </div>
        <!-- end mobile layout -->
        <!-- start layout -->
        <div
            class="hidden lg:block h-full w-full overflow-hidden dark:bg-black"
        >
            <div class="h-full w-full flex" v-on:mouseup="endDragging()">
                <!-- left section start -->
                <menuSection
                    @closeRegister="closeRegister"
                    :scanMode="scanMode"
                    :productsManagementScreen="productsManagementScreen"
                    :ordersScreen="ordersScreen"
                    :translations="translations"
                    :topcategory="topcategory"
                    @goToScanMode="
                        scanMode = true;
                        productsManagementScreen = false;
                        ordersScreen = false;
                    "
                    @goToMenu="
                        scanMode = false;
                        productsManagementScreen = false;
                        ordersScreen = false;
                        editTable = false;
                    "
                    @goToOrders="
                        scanMode = false;
                        productsManagementScreen = false;
                        ordersScreen = true;
                    "
                    @openSupport="openSupport = !openSupport"
                    @openPriceInquiry="openPriceInquiry = !openPriceInquiry"
                    @openShiftEvent="openCancelShift = !openCancelShift"
                    @openReturnEvent="openReturnProducts = !openReturnProducts"
                    @openSuspendEvent="openSuspend = !openSuspend"
                    @openTablesSection="openTablesSection"
                    @openManageItem="
                        productsManagementScreen = true;
                        ordersScreen = false;
                    "
                    @unselectTable="
                        orderPaymentCompleted();
                        reset_table();
                    "
                    class="dark:bg-black"
                />

                <!-- left section Ends -->
                <!-- middle section start -->
                <div
                    v-if="!productsManagementScreen && !ordersScreen"
                    class="flex flex-col mx-6 overflow-hidden dark:bg-black relative"
                    :style="{ width: `${dividerPosition}%` }"
                >
                    <productsSection
                        v-if="section == 'product'"
                        :currentlang="currentlang"
                        :companyId="companyId"
                        :currency="currency"
                        :scanMode="scanMode"
                        :locations="warehouses"
                        :default-warehouse="defaultWarehouseId"
                        :orders="orders[currentOrderIndex].orders"
                        :translations="translations"
                        :ticket_url="ticket_url"
                        @keyword="(value) => (query.keyword = value)"
                        @selectWarehouse="selectWarehouse"
                        @productEvent="addProduct"
                        @productModifiers="showProductModifiers"
                        @RemoveAllProductsScan="RemoveAllProductsScan"
                        @searchScan="searchScan"
                        @openAddManual="openaAddManual = true"
                        @increaseProductOrder="increaseProductOrder"
                        @decreaseProductOrder="decreaseProductOrder"
                        @removeProductOrder="removeProductOrder"
                        @setCategoryID="setCategoryID"
                        @selectBundle="showBundle"
                        @openProductModifiersComponent="
                            (value) => (openModifiers = value)
                        "
                    />
                    <tableSection
                        v-if="section == 'table'"
                        @select_order_type="selectOrderType"
                        @close_table_section="section = 'product'"
                        :editTable="editTable"
                    />
                    <!-- Content -->
                    <infinite-loading
                        spinner="waveDots"
                        :identifier="infiniteId"
                        @distance="1"
                        @infinite="fetchItems"
                        class="absolute top-1/2 right-1/2"
                    >
                        <div slot="no-more"></div>
                        <div slot="no-results"></div>
                    </infinite-loading>
                    <!-- Content Ends -->
                </div>
                <!-- middle section end -->
                <!-- Start Divider -->
                <div
                    class="divider h-full"
                    v-if="!productsManagementScreen && !ordersScreen"
                    :style="{ left: `${dividerPosition}%` }"
                    v-on:mousedown="startDragging()"
                >
                    <div class="tooltiptext">drag</div>
                    <div class="dragging-img">
                        <img src="public/images/dargging.png" alt="" />
                    </div>
                </div>
                <!-- End Divider -->
                <!-- right section start -->
                <div
                    v-if="!productsManagementScreen && !ordersScreen"
                    class="h-full mb-2 rounded px-1 shadow relative"
                    :class="dark ? 'bg-black' : ' bg-pos'"
                    :style="{ width: `${100 - dividerPosition}%` }"
                >
                    <ordersSection
                        :currentlang="currentlang"
                        :companyId="companyId"
                        :currency="currency"
                        :userName="userName"
                        :companyName="companyName"
                        :scanMode="scanMode"
                        :inputs="inputs"
                        :currentTax="currentTax"
                        :currentSubTotal="currentSubTotal"
                        :currentGrandTotal="currentGrandTotal"
                        :orders="orders[currentOrderIndex].orders"
                        :customer="orders[currentOrderIndex].customer"
                        :DiscountPercentage="DiscountPercentage"
                        :currentDiscount="currentDiscount"
                        :isPaying="isPaying"
                        :paymentScan="paymentScan"
                        :translations="translations"
                        :topcategory="topcategory"
                        :order_finished="order_finished"
                        :table_number="String(table_number)"
                        :tableNumber="tableNumber"
                        @enablePaymentScan="(value) => (paymentScan = value)"
                        @choose_payment_method="
                            (value) => (selectedPaymentType = value)
                        "
                        @makePayment="makePayment"
                        @MakeAndOpenPendingOrder="MakeAndOpenPendingOrder"
                        @increaseProductOrder="increaseProductOrder"
                        @decreaseProductOrder="decreaseProductOrder"
                        @removeProductOrder="removeProductOrder"
                        @makeDiscount="applyDiscount"
                        @changeDiscount="(value) => (discount = value)"
                        @proceedToPayment="proceedToPayment"
                        @discountTypePercentage="
                            (value) => (DiscountPercentage = value)
                        "
                        @openChangeCustomers="
                            openChangeCustomers = !openChangeCustomers
                        "
                        @openAddCustomer="openAddCustomer = !openAddCustomer"
                        @openTablesSection="openTablesSection"
                        @select_order_type="selectOrderType"
                        @changeProductOrderQuantity="changeProductOrderQuantity"
                        @clear_order="
                            orderPaymentCompleted();
                            reset_table();
                        "
                        @openNoteBox="openNotes = !openNote"
                    />
                </div>
                <!-- right section Ends -->
                <!-- products management section -->
                <div v-if="productsManagementScreen" class="w-full">
                    <productsManagement
                        :currentlang="currentlang"
                        :companyId="companyId"
                        :currency="currency"
                        :locations="warehouses"
                        :item_categories="item_categories"
                        :item_taxes="item_taxes"
                        :item_units="item_units"
                        :default-warehouse="defaultWarehouseId"
                        :translations="translations"
                        @keyword="(value) => (query.keyword = value)"
                        @selectWarehouse="selectWarehouse"
                    />
                </div>
                <div v-if="ordersScreen" class="w-full">
                    <ordersTableSction
                        :currentlang="currentlang"
                        :companyId="companyId"
                        :currency="currency"
                        :locations="warehouses"
                        :default-warehouse="defaultWarehouseId"
                        :translations="translations"
                        @show_this_order_invoice="show_this_order_invoice"
                        @show_this_order_return="show_this_order_return"
                        @retrieveOrderItem="retrieveSuspendId"
                        @openPaymentToAddPaid="open_payment_to_add_paid"
                    ></ordersTableSction>
                </div>
            </div>
        </div>
        <!-- end layout -->
        <!-- start models components -->
        <AddManual
            v-if="openaAddManual"
            @AddManual="searchScan"
            :translations="translations"
            @closeAddManual="(value) => (this.openaAddManual = value)"
        />
        <Bundle
            v-if="openBundle"
            :data="Bundle_item"
            :currency="currency"
            :translations="translations"
            @productEvent="addProduct"
            @closeBundle="(value) => (this.openBundle = value)"
        />
        <LoadingModel v-if="openLoading" />
        <Support
            v-if="openSupport"
            :translations="translations"
            @closeSupport="(value) => (this.openSupport = value)"
        />
        <!-- Payment Component -->
        <Payments
            v-if="openPayment"
            :companyName="companyName"
            :companyId="companyId"
            :currency="currency"
            :currentDiscount="currentDiscount"
            :translations="translations"
            :currentOrder="orders[currentOrderIndex]"
            :currentGrandTotal="currentGrandTotal"
            :currentWarehouse="currentWarehouse"
            :paylink="paylink"
            :order_options="order_options"
            :discountRate="discountRate"
            :topcategory="topcategory"
            :PENDING_ORDER_ID="PENDING_ORDER_ID"
            :newPaidPartialOrder="newPaidPartialOrder"
            :ORDER_ID="ORDER_ID"
            :notes="cart_notes"
            @removeOrder="removeProductOrder"
            @closePaymentComponent="(value) => (this.openPayment = value)"
            @orderPaymentCompleted="orderPaymentCompleted"
            @reset_table="reset_table"
            :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
        />
        <!-- Payment Component Ends -->
        <PendingOrderInvoice
            v-if="openPendingOrderInvoice"
            :companyName="companyName"
            :companyId="companyId"
            :currency="currency"
            :currentDiscount="currentDiscount"
            :translations="translations"
            :currentOrder="orders[currentOrderIndex]"
            :currentGrandTotal="currentGrandTotal"
            :currentWarehouse="currentWarehouse"
            :paylink="paylink"
            :discountRate="discountRate"
            @removeOrder="removeProductOrder"
            @closePindengOrderComponent="
                (value) => (this.openPendingOrderInvoice = value)
            "
            @reset_table="reset_table"
            :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
        />
        <!-- Cancel Shift Component -->
        <CancelShift
            v-if="openCancelShift"
            :companyName="companyName"
            :companyId="companyId"
            :currency="currency"
            :currentlang="currentlang"
            :translations="translations"
            :shouldClose="shouldClose"
            :shiftPeriodsEnabled="shiftPeriodsEnabled"
            @closeCancelShiftComponent="
                (value) => (this.openCancelShift = value)
            "
            :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
        />
        <!-- Cancel Shift Component Ends -->
        <!-- Sell Returns Component -->
        <ReturnPermission
            v-if="openReturnProducts"
            :companyName="companyName"
            :companyId="companyId"
            :order_invoice_number="show_order_invoice_number"
            :currency="currency"
            :currentWarehouse="currentWarehouse"
            :translations="translations"
            @closePermissionComponent="
                (value) => (this.openReturnProducts = value)
            "
            :currentlang="currentlang"
            :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
        />
        <!-- Sell Returns Component Ends -->
        <!-- Price Inquiry Component -->
        <PriceInquiry
            v-if="openPriceInquiry"
            :translations="translations"
            :currentWarehouse="currentWarehouse"
            :companyId="companyId"
            @closePriceInquiryComponent="
                (value) => (this.openPriceInquiry = value)
            "
            :currentlang="currentlang"
            :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
        />
        <!-- Price Inquiry Component Ends -->
        <!-- show Order Component -->
        <showOrder
            v-if="openShowOrder"
            :translations="translations"
            :currentWarehouse="currentWarehouse"
            :companyId="companyId"
            :order_id="show_order_id"
            :document_type="show_order_type"
            @closeShowOrderComponent="(value) => (this.openShowOrder = value)"
            :currentlang="currentlang"
            :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
        />
        <!-- show Order Component Ends -->
        <!-- Change Customers Component -->
        <ChangeCustomers
            v-if="openChangeCustomers"
            :companyName="companyName"
            :companyId="companyId"
            :customers="customers"
            :setCurrentCustomer="orders[currentOrderIndex].customer"
            :translations="translations"
            :currentlang="currentlang"
            @updateCurrentCustomer="
                (customer) => {
                    orders[currentOrderIndex].customer = customer;
                }
            "
            :currency="currency"
            @closeChangeCustomersComponent="
                (value) => (this.openChangeCustomers = value)
            "
            :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
        />
        <!-- Change Customers Component Ends -->
        <!-- Add Customer Component -->
        <AddCustomer
            v-if="openAddCustomer"
            :companyName="companyName"
            :companyId="companyId"
            :translations="translations"
            :currency="currency"
            @closeAddCustomerComponent="
                (value) => (this.openAddCustomer = value)
            "
            :isCustomerActive="isOrderCustomerActive"
            @assignNewCustomerData="assignNewCustomer"
            :currentlang="currentlang"
            :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
            :currencies="currencies"
            :hideTruffleWorkflow="true"
        />
        <!-- Add Customer Component Ends -->
        <!-- Add Suspend Component -->
        <Suspend
            v-if="openSuspend"
            :companyName="companyName"
            :companyId="companyId"
            :currency="currency"
            :suspend="suspend"
            :translations="translations"
            :currentOrder="orders[currentOrderIndex]"
            :currentlang="currentlang"
            @closeComponent="(value) => (this.openSuspend = value)"
            @notes="(value) => (this.notesSuspend = value)"
            @addSuspendItem="addSuspendItem"
            @retrieveId="retrieveSuspendId"
            :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
        />
        <!-- Add Suspend Component Ends -->
        <!-- Product Modifiers Component -->
        <ProductModifiers
            v-if="openModifiers"
            :translations="translations"
            :Product="ProductModifiers"
            :currency="currency"
            @addToCart="addProduct"
            @closeProductModifiersComponent="(value) => (openModifiers = value)"
            :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
        />
        <!-- Product Modifiers Component Ends -->
         <Notes
            v-if="openNotes"
            :cart_notes="cart_notes"
            @closeNotes="(value) => (openNotes = value)"
            @addNotes="(value) => (cart_notes = value)"
         />
        <!-- end models components -->
    </div>
</template>
<script>
import axios from "axios";
import { mapGetters, mapActions } from "vuex";

// layout
import menuSection from "./layout/menuSection.vue";
import ordersSection from "./layout/orderSection.vue";
import productsSection from "./layout/productsSection.vue";
import tableSection from "./layout/tableSection.vue";
import productsManagement from "./layout/productsManagement.vue";
import ordersTableSction from "./layout/ordersTableSction.vue";
// models
import LoadingModel from "./models/LoadingModel.vue";
import AddCustomer from "./models/AddCustomer.vue";
import AddManual from "./models/AddManual.vue";
import Bundle from "./models/Bundle.vue";
import CancelShift from "./models/CancelShift.vue";
import ChangeCustomers from "./models/ChangeCustomers.vue";
import showOrder from "./models/showOrder.vue";
import Payments from "./models/Payments.vue";
import PriceInquiry from "./models/PriceInquiry.vue";
import ProductModifiers from "./models/ProductModifiers.vue";
import ReturnPermission from "./models/ReturnPermission.vue";
import Support from "./models/Support.vue";
import PendingOrderInvoice from "./models/PendingOrderInvoice.vue";
import Notes from "./models/Notes.vue";
// partials
import ProductCard from "./partials/ProductCard.vue";
import Suspend from "./partials/Suspend.vue";

// plugin
import toastNotify from "../mixins/notification.js";
import { Money } from "v-money";
import InfiniteLoading from "vue-infinite-loading";
import DashboardPlugin from "./../../../plugins/dashboard-plugin";
import Global from "./../mixins/global";

export default {
    mixins: [Global],
    props: {
        companyName: { type: String, default: "" },
        companyId: { type: Number | String, required: true },
        userName: { type: String, default: "" },
        currentlang: { type: String, default: "" },
        permissions: { type: Object, default: {}},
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
        useBarcodeScanner: {
            type: Boolean,
            default: false,
        },
        inventoryIntegration: {
            type: Boolean,
            default: true,
        },
        warehouse: {
            type: Object,
            default: function () {
                return { id: null, name: "" };
            },
        },
        warehouses: {
            type: Object,
            default: function () {
                return {};
            },
        },
        item_categories: {
            type: Object,
            default: function () {
                return {};
            },
        },
        item_taxes: {
            type: Object,
            default: function () {
                return {};
            },
        },
        item_units: {
            type: Object,
            default: function () {
                return {};
            },
        },
        defaultWarehouseId: {
            type: [Number, String],
            default: function () {
                return "";
            },
        },
        paylink: {
            type: String,
            required: true,
        },
        topcategory: {
            type: String,
            default: function () {
                return "";
            },
        },
        notAllowedNegativeStock: {
            type: Boolean,
            default: false,
        },
        ticket_url: {
            type: String,
            default: function () {
                return "";
            },
        },
    },
    components: {
        DashboardPlugin,
        menuSection,
        productsSection,
        ordersSection,
        tableSection,
        ordersTableSction,
        ProductCard,
        ProductModifiers,
        Payments,
        PendingOrderInvoice,
        CancelShift,
        ChangeCustomers,
        AddCustomer,
        ReturnPermission,
        Suspend,
        PriceInquiry,
        Money,
        InfiniteLoading,
        AddManual,
        showOrder,
        Bundle,
        Support,
        LoadingModel,
        productsManagement,
        Notes,
    },
    data() {
        return {
            section: "product",
            tableNumber: "",
            productsManagementScreen: false,
            openOrderScreenModile: false,
            openMenuForMobile: false,
            ordersScreen: false,
            order_options: {},
            table_number: "",
            pickup_time: null,
            delivery_address: null,
            openLoading: false,
            mobileScreen: "products",
            orders: [],
            Bundle_item: {},
            currentOrderIndex: 0,
            customers: [],
            searchItems: "",
            discount: 0,
            currentSubTotal: 0,
            currentDiscount: 0,
            currentGrandTotal: 0,
            savedDiscountIndex: {},
            openPayment: false,
            openPendingOrderInvoice: false,
            openChangeCustomers: false,
            openCancelShift: false,
            openShowOrder: false,
            show_order_id: null,
            show_order_type: 'pos-order',
            show_order_invoice_number: null,
            openReturnProducts: false,
            openAddCustomer: false,
            openSuspend: false,
            openaAddManual: false,
            openSupport: false,
            openPriceInquiry: false,
            openModifiers: false,
            openBundle: false,
            notesSuspend: "",
            retrieveItemId: "",
            suspend: { isLoading: false },
            dividerPosition: 70,
            dragging: false,
            disabledProductCard: false,
            currencies: null,
            currentTax: 0,
            currentWarehouse: null,
            DiscountPercentage: true,
            scanMode: false,
            editTable: false,
            selectedPaymentType: "",
            selectedInput: "",
            isPaying: false,
            inputs: {
                remaining: "0",
                totalDue: "0",
                change: "0",
                paid: "0",
                splitCash: "0",
                splitCredit: "0",
            },
            itemsCache: [],
            paymentScan: false,
            ProductModifiers: {},
            discountRate: 0,

            // Shift status and should close the register
            shiftTimer: null,
            shouldClose: false,
            shiftPeriodsEnabled: false,

            // pendeing order
            order_finished: false,
            PENDING_ORDER_ID: null,
            order_number: null,

            // partial ordering
            newPaidPartialOrder: false,
            ORDER_ID: null,
            openNotes: false,
            cart_notes: "",
        };
    },
    watch: {
        orders: {
            deep: true,
            handler() {
                this.$store.commit("setOrders", this.orders);
            },
        },
        discount() {
            if (this.discount.toString().includes(".")) {
                // Check currency precision
                let discountArray = this.discount.toString().split(".");
                if (discountArray[1].length > this.currency.precision) {
                    let trimmedArray = discountArray[1]
                        .split("")
                        .filter((value, index, arr) => {
                            return index < parseInt(this.currency.precision);
                        });
                    let trimmedRemainder = trimmedArray.join("");
                    return (this.discount = parseFloat(
                        discountArray[0] + "." + trimmedRemainder
                    ));
                }
            }
        },
        currentOrderIndex(oldVal, newVal) {
            this.applyDiscount();
            this.calculateTotals();
            this.discount = this.savedDiscountIndex[this.currentOrderIndex]
                ? this.savedDiscountIndex[this.currentOrderIndex]
                : 0;
            this.$store.commit("setCurrentOrderIndex", this.currentOrderIndex);
        },
        selectedPaymentType(value = "") {
            let price = 0;

            for (
                let index = 0;
                index < this.orders[this.currentOrderIndex].orders.length;
                index++
            ) {
                let eachOrder =
                    this.orders[this.currentOrderIndex].orders[index];
                price += eachOrder.quantity * eachOrder.sale_price_with_tax;
            }
            let total_price = parseFloat(this.currentGrandTotal);

            switch (this.selectedPaymentType) {
                case "cash":
                    this.inputs.splitCash = total_price.toFixed(
                        this.currency.precision
                    );
                    this.inputs.splitCredit = 0;

                    break;

                case "credit-card":
                    this.inputs.splitCredit = total_price.toFixed(
                        this.currency.precision
                    );
                    this.inputs.splitCash = 0;
                    break;

                default:
                    this.inputs.splitCash = 0;
                    this.inputs.splitCredit = 0;
                    break;
            }
        },
        "inputs.splitCash"() {
            let price = 0;
            for (
                let index = 0;
                index < this.orders[this.currentOrderIndex].orders.length;
                index++
            ) {
                let eachOrder =
                    this.orders[this.currentOrderIndex].orders[index];
                price += eachOrder.quantity * eachOrder.sale_price_with_tax;
            }

            this.inputs.totalDue = this.currentGrandTotal;
            this.inputs.change = this.inputs.remaining = 0;
            let split =
                parseFloat(this.inputs.splitCash) +
                parseFloat(this.inputs.splitCredit);
            if (this.inputs.totalDue <= split) {
                this.inputs.change = split - this.inputs.totalDue;
            }
            if (this.inputs.totalDue > split) {
                this.inputs.remaining = parseFloat(
                    this.inputs.totalDue - split
                );
            }
            return this.inputs;
        },
        "inputs.splitCredit"() {
            let price = 0;
            for (
                let index = 0;
                index < this.orders[this.currentOrderIndex].orders.length;
                index++
            ) {
                let eachOrder =
                    this.orders[this.currentOrderIndex].orders[index];
                price += eachOrder.quantity * eachOrder.sale_price_with_tax;
            }
            this.inputs.totalDue = this.currentGrandTotal;
            this.inputs.change = this.inputs.remaining = 0;
            let split =
                parseFloat(this.inputs.splitCash) +
                parseFloat(this.inputs.splitCredit);
            if (this.inputs.totalDue <= split) {
                this.inputs.change = split - this.inputs.totalDue;
            }
            if (this.inputs.totalDue > split) {
                this.inputs.remaining = parseFloat(
                    this.inputs.totalDue - split
                );
            }
            return this.inputs;
        },
    },
    created() {
        this.createPermissions(this.permissions);
        this.fetchCustomers();
        this.createOrder(true);
        if (window.innerWidth <= 1024) {
            this.dividerPosition = 65;
        }
        if (Object.keys(this.$store.getters.getSavedDiscountIndex).length > 0) {
            for (const key in this.$store.getters.getSavedDiscountIndex) {
                if (
                    Object.hasOwnProperty.call(
                        this.$store.getters.getSavedDiscountIndex,
                        key
                    )
                ) {
                    this.savedDiscountIndex[key] =
                        this.$store.getters.getSavedDiscountIndex[key];
                }
            }
        }
        this.getCurrencies();
    },

    computed: {
        isOrderCustomerActive() {
            return this.orders[this.currentOrderIndex].customer &&
                this.orders[this.currentOrderIndex].customer.id
                ? true
                : false;
        },
    },
    methods: {
        ...mapActions(["CreatePendingOrder","createPermissions"]),
        reset_table() {
            if (this.topcategory == "F&B") {
                if (
                    this.order_options.order_type == "eat_in" ||
                    this.tableNumber != ""
                ) {
                    this.order_options = {};
                    this.tableNumber = "";
                    this.table_number = "";
                    this.section = "table";
                }
            } else {
                this.section = "product";
            }
        },
        check_resturant() {
            if (this.topcategory == "F&B") {
                this.section = "table";
            } else {
                this.section = "product";
            }
        },
        openTablesSection(tableSction, edit) {
            if (tableSction) {
                this.section = "table";
                if (edit) {
                    this.editTable = true;
                } else {
                    this.editTable = false;
                }
            } else {
                this.section = "product";
            }
        },
        selectOrderType(item) {
            this.order_options = item;
            if (item.order_type == "eat_in") {
                this.tableNumber = item.table_number;
            }
        },
        showBundle(data) {
            this.Bundle_item = data;
            this.openBundle = true;
        },
        // Get Customers
        async fetchCustomers() {
            await axios
                .get(`${this.companyId}/pos/customers`)
                .then((response) => {
                    this.customers = response.data;

                    return;
                })
                .catch((error) => console.log("error", error));
        },
        // for sku mode
        makePayment(print = false) {
            if (
                !["cash", "credit-card", "split"].includes(
                    this.selectedPaymentType
                )
            )
                return toastNotify(
                    `${this.translations.valid_payment_type_is_required}`
                        ? `${this.translations.valid_payment_type_is_required}`
                        : "A valid payment type is required",
                    "error"
                );
            else if (
                this.selectedPaymentType === "split" &&
                (!this.inputs.splitCash || this.inputs.splitCash == "0")
            )
                return toastNotify(
                    `${this.translations.cash_amount_is_required}`
                        ? `${this.translations.cash_amount_is_required}`
                        : "Cash amount is required !",
                    "error"
                );
            else if (
                this.selectedPaymentType === "split" &&
                (!this.inputs.splitCredit || this.inputs.splitCredit == "0")
            )
                return toastNotify(
                    `${this.translations.cash_amount_is_required}`
                        ? `${this.translations.cash_amount_is_required}`
                        : "Cash amount is required !",
                    "error"
                );
            else if (this.inputs.remaining != 0)
                return toastNotify(
                    `${this.translations.remainder_should_be_zero}`
                        ? `${this.translations.remainder_should_be_zero}`
                        : "remainder should be zero" +
                              `${this.inputs.remaining}`,
                    "error"
                );
            else {
                this.isPaying = true;
                let itemsOrder = [];
                let order = this.orders[this.currentOrderIndex];
                let customer = order.customer;
                for (let index = 0; index < order.orders.length; index++) {
                    let eachOrder = order.orders[index];
                    //
                    itemsOrder.push({
                        item_id: eachOrder.id,
                        quantity: eachOrder.quantity,
                        price: eachOrder.sale_price,
                        name: eachOrder.name,
                        description: null,
                        warehouse_id:
                            this.currentWarehouse != 0
                                ? this.currentWarehouse
                                : null,
                        tax_ids: eachOrder.tax_ids,
                        item_type: eachOrder.item_type,
                    });
                }
                let date = new Date();
                let payments = [];
                if (this.selectedPaymentType === "split") {
                    payments = [
                        {
                            type: "credit-card",
                            amount: this.inputs.splitCredit,
                        },
                        {
                            type: "cash",
                            amount: this.inputs.splitCash,
                        },
                    ];
                } else {
                    let inputsSplit =
                        this.selectedPaymentType === "credit-card"
                            ? this.inputs.splitCredit
                            : this.inputs.splitCash;
                    payments = [
                        {
                            type: this.selectedPaymentType,
                            amount: inputsSplit,
                        },
                    ];
                }
                let PENDING_ORDER_ID = {};
                if (this.PENDING_ORDER_ID != null) {
                    PENDING_ORDER_ID = {
                        PENDING_ORDER_ID: this.PENDING_ORDER_ID,
                    };
                }
                let data = {
                    type: "pos-order",
                    company_id: this.companyId,
                    status: "processed",
                    options:
                        this.topcategory == "F&B" ? this.order_options : "",
                    issued_at: `${date.getFullYear()}-${
                        date.getMonth() + 1
                    }-${date.getDate()} ${date.getHours()}:${date.getMinutes()}:${date.getSeconds()}`,
                    due_at: `${date.getFullYear()}-${
                        date.getMonth() + 1
                    }-${date.getDate()} ${date.getHours()}:${date.getMinutes()}:${date.getSeconds()}`,
                    items: itemsOrder,
                    payments: payments,
                    contact_name: customer.name,
                    customer_id: customer.id ? customer.id : null,
                    change: this.inputs.change,
                    discount: this.currentDiscount,
                    discount_type: "normal",
                    ...PENDING_ORDER_ID,
                };
                if (order.orders.length > 0) {
                    axios
                        .post(`${this.companyId}/pos/orders`, data)
                        .then((response) => {
                            if (response.data.success) {
                                for (
                                    let index = 0;
                                    index < order.orders.length;
                                    index++
                                ) {
                                    this.removeOrder(order.orders[index].id);
                                }
                                this.orderId = response.data.data.id;
                                this.orderNumber =
                                    response.data.data.document_number;
                                this.totalAmount = response.data.data.amount;
                                this.orderDate = response.data.data.order_date;
                                this.shareUrl = response.data.data.share_url;
                                this.orderPaymentCompleted();
                                this.paymentScan = false;
                                this.isPaying = false;
                                this.order_finished = true;
                                setTimeout(() => {
                                    this.order_finished = false;
                                }, 3000);
                                this.selectedPaymentType = "";
                                if (print) {
                                    this.printReceipt(this.orderId);
                                }
                                return toastNotify(
                                    this.translations.success_add
                                        ? this.translations.success_add
                                        : "Successfully added",
                                    "success"
                                );
                            } else {
                                this.isPaying = false;
                                this.paymentScan = false;
                                this.selectedPaymentType = "";
                                return toastNotify(
                                    this.translations.something_went_wrong
                                        ? this.translations.something_went_wrong
                                        : "Something went wrong",
                                    "error"
                                );
                            }
                        })
                        .catch((error) =>
                            console.log(
                                `${this.translations.something_went_wrong}`
                                    ? `${this.translations.something_went_wrong}`
                                    : "Something went wrong",
                                error
                            )
                        );
                } else {
                    this.isPaying = false;
                    this.paymentScan = false;
                    this.selectedPaymentType = "";
                    return toastNotify(
                        this.translations.no_products_selected
                            ? this.translations.no_products_selected
                            : "Products are not selected !",
                        "error"
                    );
                }
            }
        },
        // Create Order
        createOrder(setCurrent = false) {
            let date = new Date();
            let template = {
                time: date.toLocaleTimeString(),
                date: `${date.getFullYear()}-${date.getMonth()}-${date.getDate()}`,
                orders: [],
                customer: {},
            };
            this.orders.push(template);

            if (setCurrent) {
                this.currentOrderIndex = this.currentOrderIndex =
                    this.orders.length - 1;
            }

            this.calculateTotals();
        },

        // Delete Order
        removeOrder(index) {
            this.orders.splice(index, 1);
            if (this.orders.length < 1) {
                this.createOrder(true);
            } else {
                this.currentOrderIndex = this.orders.length - 1;
            }

            if (this.savedDiscountIndex.hasOwnProperty(index)) {
                delete this.savedDiscountIndex[index];
            }

            this.calculateTotals();
        },
        //RemoveAllProductsScan
        RemoveAllProductsScan() {
            this.orders[this.currentOrderIndex].orders = [];
            (this.selectedPaymentType = ""), (this.paymentScan = false);
            this.calculateTotals();
        },
        // show product modifiers
        showProductModifiers(data) {
            this.ProductModifiers = { ...data };
        },

        // retrieve pending order
        retrievePendingOrder(data) {},
        // Add Product
        addProduct(data, quantity = 1) {
            // 1) check if there was current order
            if (this.orders[this.currentOrderIndex] !== undefined) {
                // 2) check if this product in the cart
                let findItemArray = this.orders[
                    this.currentOrderIndex
                ].orders.filter((item) => {
                    return (
                        item.id == data.id &&
                        item.itmIdStr == data.itmIdStr &&
                        item.componentsNAme == data.componentsNAme &&
                        item.item_components_ids == data.item_components_ids
                    );
                });
                // 3) if product found in the cart
                if (findItemArray.length == 1) {
                    // 4) get product index to Increase quantity
                    let itemIndex = this.orders[
                        this.currentOrderIndex
                    ].orders.findIndex((object) => {
                        return (
                            object.id == findItemArray[0].id &&
                            object.itmIdStr === findItemArray[0].itmIdStr &&
                            object.modifiersNames ==
                                findItemArray[0].modifiersNames &&
                            object.componentsNAme ==
                                findItemArray[0].componentsNAme &&
                            object.item_components_ids ==
                                findItemArray[0].item_components_ids
                        );
                    });

                    if (this.notAllowedNegativeStock) {
                        if (
                            data.stock_level >=
                            this.orders[this.currentOrderIndex].orders[
                                itemIndex
                            ].quantity +
                                quantity
                        ) {
                            // 5) Increase product quantity
                            this.orders[this.currentOrderIndex].orders[
                                itemIndex
                            ].quantity += quantity;
                        } else {
                            toastNotify("Product out of stock !", "error");
                        }
                    } else {
                        // 5) Increase product quantity
                        this.orders[this.currentOrderIndex].orders[
                            itemIndex
                        ].quantity += quantity;
                    }
                } else {
                    if (this.notAllowedNegativeStock) {
                        if (data.stock_level >= quantity) {
                            // 6) if product not in cart Add a new product with quantity of 1
                            let template = { ...data, quantity: quantity };
                            this.orders[this.currentOrderIndex].orders.push(
                                template
                            );
                        } else {
                            toastNotify("Product out of stock !", "error");
                        }
                    } else {
                        // 6) if product not in cart Add a new product with quantity of 1
                        let template = { ...data, quantity: quantity };
                        this.orders[this.currentOrderIndex].orders.push(
                            template
                        );
                    }
                }
            } else {
                if (this.notAllowedNegativeStock) {
                    if (data.stock_level >= quantity) {
                        // 7) if no order yet Create new order and add product
                        this.createOrder(true);
                        let template = {
                            ...data,
                            quantity: quantity,
                        };
                        this.orders[this.currentOrderIndex].orders.push(
                            template
                        );
                    } else {
                        toastNotify("Product out of stock !", "error");
                    }
                } else {
                    // 7) if no order yet Create new order and add product
                    this.createOrder(true);
                    let template = {
                        ...data,
                        quantity: quantity,
                    };
                    this.orders[this.currentOrderIndex].orders.push(template);
                }
            }

            this.calculateTotals();
            this.applyDiscount();
        },
        // Increase Product Order
        increaseProductOrder(product) {
            let itemIndex = this.orders[
                this.currentOrderIndex
            ].orders.findIndex((object) => {
                return (
                    object.id == product.id &&
                    object.itmIdStr == product.itmIdStr &&
                    object.modifiersNames == product.modifiersNames &&
                    object.componentsNAme == product.componentsNAme &&
                    object.item_components_ids == product.item_components_ids
                );
            });
            if (this.notAllowedNegativeStock) {
                if (
                    product.stock_level >
                    this.orders[this.currentOrderIndex].orders[itemIndex]
                        .quantity
                ) {
                    this.orders[this.currentOrderIndex].orders[
                        itemIndex
                    ].quantity += 1;
                } else {
                    toastNotify(
                        `stock level only available ${product.stock_level} !`,
                        "error"
                    );
                }
            } else {
                this.orders[this.currentOrderIndex].orders[
                    itemIndex
                ].quantity += 1;
            }

            this.calculateTotals();
            this.applyDiscount();
        },

        // Decrease Product Order
        decreaseProductOrder(product) {
            let itemIndex = this.orders[
                this.currentOrderIndex
            ].orders.findIndex((object) => {
                return (
                    object.id == product.id &&
                    object.itmIdStr == product.itmIdStr &&
                    object.modifiersNames == product.modifiersNames &&
                    object.componentsNAme == product.componentsNAme &&
                    object.item_components_ids == product.item_components_ids
                );
            });

            this.orders[this.currentOrderIndex].orders[itemIndex].quantity -= 1;
            if (
                this.orders[this.currentOrderIndex].orders[itemIndex].quantity <
                1
            ) {
                this.removeProductOrder(
                    this.orders[this.currentOrderIndex].orders[itemIndex].id
                );
            }
            this.calculateTotals();
            this.applyDiscount();
        },

        // change  Product Order quantity input
        changeProductOrderQuantity(product) {
            let itemIndex = this.orders[
                this.currentOrderIndex
            ].orders.findIndex((object) => {
                return (
                    object.id == product.id &&
                    object.itmIdStr == product.itmIdStr &&
                    object.modifiersNames == product.modifiersNames &&
                    object.componentsNAme == product.componentsNAme &&
                    object.item_components_ids == product.item_components_ids
                );
            });
            if (this.notAllowedNegativeStock) {
                if (
                    product.stock_level >
                    this.orders[this.currentOrderIndex].orders[itemIndex]
                        .quantity
                ) {
                    this.orders[this.currentOrderIndex].orders[
                        itemIndex
                    ].quantity = product.quantity;
                    this.orders[this.currentOrderIndex].orders[
                        itemIndex
                    ].price = product.price;
                    this.orders[this.currentOrderIndex].orders[
                        itemIndex
                    ].sale_price = product.price;
                } else {
                    this.orders[this.currentOrderIndex].orders[
                        itemIndex
                    ].quantity = product.stock_level;
                    this.orders[this.currentOrderIndex].orders[
                        itemIndex
                    ].price = product.price;
                    this.orders[this.currentOrderIndex].orders[
                        itemIndex
                    ].sale_price = product.price;
                    toastNotify(
                        `stock level only available ${product.stock_level} !`,
                        "error"
                    );
                }
            } else {
                this.orders[this.currentOrderIndex].orders[itemIndex].quantity =
                    product.quantity;
                this.orders[this.currentOrderIndex].orders[itemIndex].price =
                    product.price;
                this.orders[this.currentOrderIndex].orders[
                    itemIndex
                ].sale_price = product.price;
            }

            this.calculateTotals();
            this.applyDiscount();
        },
        // Remove Product Order
        removeProductOrder(product) {
            let itemIndex = this.orders[
                this.currentOrderIndex
            ].orders.findIndex((object) => {
                return (
                    object.id == product.id &&
                    object.itmIdStr == product.itmIdStr &&
                    object.modifiersNames == product.modifiersNames &&
                    object.componentsNAme == product.componentsNAme &&
                    object.item_components_ids == product.item_components_ids
                );
            });

            this.orders[this.currentOrderIndex].orders.splice(itemIndex, 1);

            this.calculateTotals();
            this.applyDiscount();
        },

        // Apply discount
        // Calculate discount in Percentage
        applyDiscountPercentage() {
            if (parseFloat(this.discount) !== NaN) {
                if (
                    parseInt((this.discount * this.currentSubTotal) / 100) >
                    this.currentSubTotal
                ) {
                    this.savedDiscountIndex[this.currentOrderIndex] =
                        this.currentSubTotal;
                } else {
                    this.savedDiscountIndex[this.currentOrderIndex] =
                        (this.discount * this.currentSubTotal) / 100;
                }
            } else {
                this.savedDiscountIndex[this.currentOrderIndex] = 0;
            }
        },
        // Calculate discount in Fixed
        applyDiscountFixed() {
            if (parseFloat(this.discount) !== NaN) {
                if (parseInt(this.discount) > this.currentSubTotal) {
                    this.savedDiscountIndex[this.currentOrderIndex] =
                        this.currentSubTotal;
                } else {
                    this.savedDiscountIndex[this.currentOrderIndex] =
                        parseFloat(this.discount);
                }
            } else {
                this.savedDiscountIndex[this.currentOrderIndex] = 0;
            }
        },
        applyDiscount() {
            if (this.DiscountPercentage === true) {
                this.applyDiscountPercentage();
            } else {
                this.applyDiscountFixed();
            }
            this.calculateTotals();
        },

        // Calculate Order
        calculateTotals() {
            let curOrders = this.orders[this.currentOrderIndex];
            let subTotal = 0;
            let discount = this.savedDiscountIndex[this.currentOrderIndex]
                ? this.savedDiscountIndex[this.currentOrderIndex]
                : 0;
            let vat = 0;
            let total = 0;
            let totalPrice = 0;
            let DiscountTypePercentage = this.DiscountPercentage;
            let discountPercentage;
            let items = curOrders.orders;

            items.forEach((item) => {
                // calculate subtotal
                subTotal +=
                    (item.price / (1 + item.inclusive_tax_percentage / 100)) *
                    item.quantity;
                totalPrice +=
                    (item.price / (1 + item.inclusive_tax_percentage / 100)) *
                    item.quantity;
            });

            // calculate discount
            // TODO: add discount type (fixed or percentage)
            if (DiscountTypePercentage == true) {
                discountPercentage =
                    this.discount / 100 <= 1 ? this.discount / 100 : 1;
            } else {
                if (this.discount > subTotal) {
                    discountPercentage = 1;
                } else {
                    discountPercentage = this.discount / subTotal;
                }
            }

            // calculate TAX
            items.forEach((item) => {
                if (item.item_type != "bundle") {
                    item.taxes.forEach((tax) => {
                        // vat += (tax.tax.rate / 100) * ( item.price  * item.quantity - discount);
                        if (discountPercentage > 0) {
                            let price = item.sale_price
                                ? item.sale_price /
                                  (1 + item.inclusive_tax_percentage / 100)
                                : item.price /
                                  (1 + item.inclusive_tax_percentage / 100);
                            vat +=
                                (tax.tax.rate / 100) *
                                ((price - price * discountPercentage) *
                                    item.quantity);
                        } else {
                            vat +=
                                (tax.tax.rate / 100) *
                                ((item.sale_price
                                    ? item.sale_price /
                                      (1 + item.inclusive_tax_percentage / 100)
                                    : item.price /
                                      (1 +
                                          item.inclusive_tax_percentage /
                                              100)) *
                                    item.quantity);
                        }
                    });
                }
                // This will calculate the tax for modifiers
                if (item.hasOwnProperty("item_modifiers_ids")) {
                    item.item_modifiers_ids.forEach((modifier) => {
                        modifier.taxes.forEach((tax) => {
                            if (discountPercentage > 0) {
                                vat +=
                                    (tax.rate / 100) *
                                    (modifier.price -
                                        modifier.price * discountPercentage) *
                                    modifier.quantity *
                                    item.quantity;
                            } else {
                                vat +=
                                    (tax.rate / 100) *
                                    (modifier.price * modifier.quantity) *
                                    item.quantity;
                            }
                        });
                    });
                }
            });

            // calculate total
            total = totalPrice - discount + vat;
            this.discountRate = discountPercentage * 100;

            this.currentSubTotal = subTotal;
            this.currentDiscount = discount;
            this.currentTax = vat;
            this.currentGrandTotal = total > 0 ? total : 0;
        },

        // Open payment / Proceed to payment
        proceedToPayment() {
            if (this.orders[this.currentOrderIndex].orders.length > 0) {
                this.openPayment = true;
                return;
            } else {
                toastNotify(
                    this.translations.no_products_selected
                        ? this.translations.no_products_selected
                        : "Products are not selected !",
                    "error"
                );
            }
        },

        // add Order to Suspend
        MakeAndOpenPendingOrder() {
            if (this.orders[this.currentOrderIndex].orders.length > 0) {
                this.openLoading = true;
                let itemsOrder = [];
                let order_number = {};
                if (this.order_number) {
                    order_number = {
                        order_number: this.order_number,
                    };
                }
                let customer = this.orders[this.currentOrderIndex].customer;
                for (
                    let index = 0;
                    index < this.orders[this.currentOrderIndex].orders.length;
                    index++
                ) {
                    let eachOrder =
                        this.orders[this.currentOrderIndex].orders[index];
                    itemsOrder.push({
                        item_id: eachOrder.id,
                        quantity: eachOrder.quantity,
                        price:
                            eachOrder.price /
                            (1 + eachOrder.inclusive_tax_percentage / 100),
                        discount: 0,
                        discount_type: "percentage",
                        name: eachOrder.name,
                        description: null,
                        warehouse_id:
                            this.currentWarehouse != 0
                                ? this.currentWarehouse
                                : null,
                        tax_ids: eachOrder.tax_ids,
                        item_type: eachOrder.item_type,
                    });
                }
                let date = new Date();
                let data = {
                    type: "pos-order",
                    options:
                        this.topcategory == "F&B" ? this.order_options : "",
                    company_id: this.companyId,
                    status: "pending",
                    issued_at: `${date.getFullYear()}-${
                        date.getMonth() + 1
                    }-${date.getDate()} ${date.getHours()}:${date.getMinutes()}:${date.getSeconds()}`,
                    due_at: `${date.getFullYear()}-${
                        date.getMonth() + 1
                    }-${date.getDate()} ${date.getHours()}:${date.getMinutes()}:${date.getSeconds()}`,
                    items: itemsOrder,
                    payments: [
                        {
                            type: "cash",
                            amount: 0,
                        },
                    ],
                    contact_name: customer.name,
                    customer_id: customer.id,
                    notes: this.notesSuspend,
                    pending_order_id: this.PENDING_ORDER_ID,
                    change: 0,
                    ...order_number,
                };
                this.CreatePendingOrder(data).then(() => {
                    this.openLoading = false;
                    this.openPendingOrderInvoice = true;
                    this.orders[this.currentOrderIndex].orders = [];
                    this.order_options = {};
                    this.order_finished = true;
                    setTimeout(() => {
                        this.order_finished = false;
                        this.PENDING_ORDER_ID = null;
                        this.order_number = null;
                    }, 3000);
                    this.calculateTotals();
                });
            } else {
                return toastNotify(
                    this.translations.no_products_selected
                        ? this.translations.no_products_selected
                        : "Products are not selected !",
                    "error"
                );
            }
        },
        async addSuspendItem() {
            let itemsOrder = [];
            let customer = this.orders[this.currentOrderIndex].customer;
            for (
                let index = 0;
                index < this.orders[this.currentOrderIndex].orders.length;
                index++
            ) {
                let eachOrder =
                    this.orders[this.currentOrderIndex].orders[index];
                itemsOrder.push({
                    item_id: eachOrder.id,
                    quantity: eachOrder.quantity,
                    price: eachOrder.price,
                    discount: 0,
                    discount_type: "percentage",
                    name: eachOrder.name,
                    description: null,
                    warehouse_id: null,
                    tax_ids: eachOrder.tax_ids,
                    item_type: eachOrder.item_type,
                });
            }
            let date = new Date();
            let data = {
                type: "pos-order",
                company_id: this.companyId,
                status: "suspend",
                issued_at: `${date.getFullYear()}-${
                    date.getMonth() + 1
                }-${date.getDate()} ${date.getHours()}:${date.getMinutes()}:${date.getSeconds()}`,
                due_at: `${date.getFullYear()}-${
                    date.getMonth() + 1
                }-${date.getDate()} ${date.getHours()}:${date.getMinutes()}:${date.getSeconds()}`,
                items: itemsOrder,
                payments: [
                    {
                        type: "cash",
                        amount: 0,
                    },
                ],
                contact_name: customer.name,
                customer_id: customer.id,
                notes: this.notesSuspend,
                change: 0,
            };

            if (this.orders[this.currentOrderIndex].orders.length > 0) {
                this.suspend.isLoading = true;
                await axios
                    .post(`${this.companyId}/pos/orders`, data)
                    .then((response) => {
                        toastNotify(
                            this.translations.suspends.suspend_added,
                            "success"
                        );
                        this.removeProductOrder(
                            this.orders[this.currentOrderIndex].orders
                        );
                        this.orders = [];
                        this.createOrder(true);
                        this.suspend.isLoading = false;
                        this.openSuspend = false;
                    })
                    .catch((error) => console.log("error", error));
            } else {
                this.suspend.isLoading = false;
                toastNotify(
                    this.translations.suspends.products_are_not_selected,
                    "error"
                );
            }
        },
        retrieveSuspendId(data) {
            console.log("retrieveSuspendId", data);
            this.PENDING_ORDER_ID = data.id;
            this.order_number = data.invoice_number;
            this.tableNumber = data.table_number;
            this.section = "product";
            this.ordersScreen = false;
            this.productsManagementScreen = false;
            this.table_number = data.table_number;
            this.orders = [];
            this.order_options = data.order_options;
            this.createOrder(true);
            this.orders[this.currentOrderIndex].customer.name = data.customer;
            this.orders[this.currentOrderIndex].customer.id = data.customer_id;

            data.items.forEach((element) => {
                if (data.id == element.document_id) {
                    element.id = element.item_id;
                    let product = {
                        ...element,
                        itmIdStr: element.item_modifiers_ids.sort().toString(),
                        modifiersNames: [].sort().toString(),
                    };
                    this.addProduct(product, element.quantity);
                }
            });
            this.calculateTotals();
            this.openSuspend = false;
            this.ordersScreen = false;
        },

        /**
         * Assign new customer data to existing customers array and selected on default
         * @param {any} event - Event from add customer component
         * @returns {void}
         */
        assignNewCustomer(data) {
            this.customers.push(data);
            this.orders[this.currentOrderIndex].customer = data;
        },

        /**
         * Triggers when order payment is successfull
         * @param {any} event - Event from payment component
         * @returns {void}
         */
        orderPaymentCompleted(event) {
            this.orders = [];
            this.currentDiscount = 0;
            this.discount = 0;
            this.savedDiscountIndex = {};
            this.createOrder(true);
            this.PENDING_ORDER_ID = null;
            this.order_number = null;
            this.RemoveAllProductsScan();
            this.order_finished = true;
            this.cart_notes = '';
            setTimeout(() => {
                this.order_finished = false;
            }, 3000);
            this.fetchItems();
        },
        /**
         * Dragging. Expand and minimize order card
         * @param {any} event - Event from drag
         */
        handleDragging(event) {
            const percentage = (event.pageX / window.innerWidth) * 100;
            if (window.innerWidth <= 1024) {
                if (percentage <= 65 && percentage >= 48.65) {
                    this.dividerPosition = percentage.toFixed(2);
                }
            } else {
                if (percentage <= 70 && percentage >= 48.65) {
                    this.dividerPosition = percentage.toFixed(2);
                }
            }
        },
        startDragging() {
            document.addEventListener("mousemove", this.handleDragging),
                (this.disabledProductCard = true);
        },
        endDragging() {
            document.removeEventListener("mousemove", this.handleDragging);
            this.disabledProductCard = false;
        },

        async getCurrencies() {
            await axios
                .get(`${this.companyId}/settings/currencies`)
                .then((response) => {
                    this.currencies = response.data.data
                        ? response.data.data
                        : 0;
                    this.currencies = this.currencies.sort((a, b) => {
                        return a.id - b.id;
                    });
                })
                .catch((error) => console.log("error", error));
        },
        selectWarehouse(event) {
            this.currentWarehouse = event;
        },
        searchScan(barcode, event, target = {}) {
            let cache = [];

            // Prevent tab key from lossing focus off the input
            if (event.which == 9) {
                event.preventDefault();
            }

            if (this.itemsCache.length > 0) {
                cache = this.itemsCache.filter(
                    (item) => item.barcode == barcode
                );
            }

            if (cache.length == 0) {
                axios
                    .get(
                        `${this.companyId}/pos/items/barcode?barcode=${barcode}&location_id=${this.currentWarehouse}`
                    )
                    .then((response) => {
                        const scannedItem = response.data;
                        let item_modifiers_ids = [];
                        let modifiers = scannedItem.modifiers;
                        modifiers.forEach((element) => {
                            element.options.forEach((opt) => {
                                if (opt.is_default) {
                                    item_modifiers_ids.push(opt.id);
                                }
                            });
                        });
                        let product = {
                            ...scannedItem,
                            itmIdStr: item_modifiers_ids.sort().toString(),
                            modifiersNames: [].sort().toString(),
                        };
                        if (scannedItem) {
                            this.addProduct(product);
                            this.itemsCache.push(product);
                            toastNotify(
                                this.translations.product_added
                                    ? this.translations.product_added
                                    : "Product added",
                                "success"
                            );
                        } else {
                            return toastNotify(
                                this.translations.no_products
                                    ? this.translations.no_products
                                    : "No Products",
                                "error"
                            );
                        }
                    })
                    .catch((error) => {
                        return toastNotify(
                            this.translations.no_products
                                ? this.translations.no_products
                                : "No Products",
                            "error"
                        );
                    });
            } else {
                let item_modifiers_ids = [];
                let modifiers = cache[0].modifiers;
                modifiers.forEach((element) => {
                    element.options.forEach((opt) => {
                        if (opt.is_default) {
                            item_modifiers_ids.push(opt.id);
                        }
                    });
                });
                let product = {
                    ...cache[0],
                    itmIdStr: item_modifiers_ids.sort().toString(),
                    modifiersNames: [].sort().toString(),
                };
                this.addProduct(product);
                toastNotify(
                    this.translations.product_added
                        ? this.translations.product_added
                        : "Product added",
                    "success"
                );
            }

            target.value = "";
        },

        printReceipt(orderId) {
            window.open(`${this.companyId}/pos/receipts/${orderId}/print`);
        },
        closeRegister(shouldClose, shiftPeriodsEnabled) {
            this.openCancelShift =
                shouldClose && shiftPeriodsEnabled ? true : false;
            this.shouldClose = shouldClose;
            this.shiftPeriodsEnabled = shiftPeriodsEnabled;
        },
        show_this_order_invoice(item) {
            this.show_order_id = item.id;
            this.show_order_type = item.type || 'pos-order';
            this.openShowOrder = true;
        },
        show_this_order_return(invoice_number) {
            this.show_order_invoice_number = invoice_number;
            this.openReturnProducts = true;
        },
        open_payment_to_add_paid(item){
            this.newPaidPartialOrder = true;
            this.ORDER_ID = item.id;
            this.currentGrandTotal = item.due_amount;
            this.openPayment= true;
        }
    },

    mounted() {
        this.check_resturant();
    },
};
</script>

<style>
.height-custom {
    height: 50%;
}

@media (min-width: 640px) {
    .custom-product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (min-width: 1024px) {
    .custom-product-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (min-width: 1440px) {
    .custom-product-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}

@media (min-width: 1536px) {
    .custom-product-grid {
        grid-template-columns: repeat(5, minmax(0, 1fr));
    }
}

@media (min-height: 876px) {
    .height-custom {
        height: 53%;
    }
}

@media (min-height: 900px) {
    .height-custom {
        height: 57%;
    }
}

@media (min-height: 1000px) {
    .height-custom {
        height: 60%;
    }
}

.divider {
    width: 10px;
    background: #fff;
    transform: translateX(-3px);
    top: 0;
    cursor: ew-resize;
    padding-top: 70px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 200px;
    z-index: 1;
}

.divider:hover {
    background: #021da5;
    transition: 0.3s;
}

.divider img {
    width: 50px;
}

.dragging-img {
    width: 50px;
}

.divider:hover .tooltiptext {
    visibility: visible;
}

.divider .tooltiptext {
    visibility: hidden;
    width: 80px;
    background-color: black;
    color: #fff;
    text-align: center;
    border-radius: 6px;
    padding: 5px 0;
    z-index: 1;
    margin-left: -60px;
}

.prevent-select {
    -webkit-user-select: none;
    /* Safari */
    -ms-user-select: none;
    /* IE 10 and IE 11 */
    user-select: none;
    /* Standard syntax */
}

.arabic {
    direction: rtl;
}

.english {
    direction: ltr;
}

.total-width {
    width: 92%;
    margin: 0 4%;
}

.items_h {
    height: calc(100vh - 5rem);
}

.Add-Manual-btn {
    background: #11e3ab;
    color: white;
}

.clear-all-btn {
    background: rgba(237, 62, 62, 0.05);
    color: #ee0000;
}

.bg-pos {
    background-color: #f8f9fd;
}

.overlay {
    display: initial;
    position: fixed;
    top: 32px;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 1;
    background-color: rgba(0, 0, 0, 0.5);
}
</style>
