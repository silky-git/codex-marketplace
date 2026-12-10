<template>
    <div class="scrollbar overflow-y-scroll h-screen">
        <!-- models -->
        <!-- end models -->
        <div class="header-section">
            <div class="my-2 flex justify-between items-center pl-4 pr-8">
                <span class="text-3xl font-semibold">{{
                            translations.Orders_Screen
                                ? translations.Orders_Screen
                                : "Orders Screen"
                        }}</span>
                <!-- start filters  -->
                <div class="flex justify-end items-center">
                    <!-- <akaunting-select
                        class="ml-4 py-2 my-auto capitalize dark:bg-black font-semibold text-base rounded text-schemePrimary-blue inline-flex gap-3"
                        icon=""
                        title=""
                        placeholder="please select location"
                        name="location_id"
                        :options="locations"
                        :value="defaultWarehouse"
                        :disabled="Object.keys(locations).length == 1"
                        no-data-text="general.no_data"
                        :sort-options="false"
                        option_sortable="key"
                        no-matching-data-text="general.no_matching_data"
                        @change="changeWarehouse"
                    ></akaunting-select> -->
                    <TimeRange
                        class="mx-2"
                        :default_option="{ from: '00:00', to: '23:00' }"
                        @changeFilter="rangeTime"
                    >
                    </TimeRange>
                    <DateRange
                        class="mx-2"
                        :default_option="{ from: null, to: null }"
                        @changeFilter="rangeDate"
                    />
                    <span
                        @click="clearFilters()"
                        class="rounded-lg py-2 px-4 text-schemePrimary-blue bg-schemeSecondary-blue cursor-pointer bg-opacity-5"
                    >
                    {{
                            translations.Clear
                                ? translations.Clear
                                : "Clear"
                        }}
                        
                    </span>
                </div>
                <!-- end filters  -->
            </div>
        </div>
        <div class="w-full pl-4 pr-8 py-10">
            <div class="flex justify-start items-center py-2">
                <span class="text-xl font-semibold w-1/4">  {{
                            translations.All_Orders
                                ? translations.All_Orders
                                : "All Orders"
                        }} </span>
                <div class="flex w-1/2 gap-4">
                    <!-- Search call api in watch -->
                    <div class="relative w-full px-4">
                        <div
                            class="flex absolute inset-y-0 left-3 items-center px-3 pointer-events-none"
                        >
                            <svg
                                aria-hidden="true"
                                class="w-5 h-5 text-schemePrimary-blue dark:text-white"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                ></path>
                            </svg>
                        </div>
                        <input
                            type="search"
                            id="default-search"
                            v-model="queryParam.keyword"
                            @input="SearchItem"
                            :minlength="3"
                            class="block p-2 pl-10 w-full text-sm text-gray-900 bg-white dark:bg-schemePrimary-black border-0 rounded-md focus:border-schemePrimary-blue"
                            placeholder="
                            Search by Order number , Customer name
                        "
                            :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
                        />
                    </div>

                    <!-- <span
                        class="px-4 py-2 text-center text-sm rounded-lg cursor-pointer text-white bg-schemePrimary-blue"
                        @click="SearchItem()"
                    >
                        Search
                    </span> -->

                    <!-- Search Ends -->
                </div>
            </div>
            <!-- table -->

            <div class="relative overflow-x-auto w-full">
                <!-- <pre>{{ translations }}</pre> -->
                <table class="w-full text-sm text-left" id="items">
                    <thead
                        class="text-xs text-gray-700 uppercase bg-white dark:bg-gray-700 dark:text-gray-400"
                    >
                        <tr>
                            <th
                                scope="col"
                                v-for="(header, index) in tableHeaders"
                                :key="index"
                            >
                                <div
                                    class="flex items-center px-4 py-4 justify-center"
                                >
                                    <span>
                                        {{ translations[header.field]
                                            ? translations[header.field]
                                            : header.title }}
                                    </span>
                                    <span
                                        v-if="header.sortable"
                                        class="mx-2 flex flex-col items-center justify-center"
                                    >
                                        <!-- caret-up -->
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 320 512"
                                            class="w-4 h-4 cursor-pointer"
                                            @click="sortBy(header.field, 'asc')"
                                        >
                                            <path
                                                d="M288.7 352H31.3c-17.8 0-26.7-21.5-14.1-34.1l128.7-128.7c7.8-7.8 20.5-7.8 28.3 0l128.7 128.7c12.6 12.6 3.7 34.1-14.1 34.1z"
                                            />
                                        </svg>
                                        <!-- caret-down -->
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 320 512"
                                            class="w-4 h-4 cursor-pointer -mt-2"
                                            @click="
                                                sortBy(header.field, 'desc')
                                            "
                                        >
                                            <path
                                                d="M31.3 192h257.3c17.8 0 26.7 21.5 14.1 34.1L174.1 354.8c-7.8 7.8-20.5 7.8-28.3 0L17.2 226.1C4.6 213.5 13.5 192 31.3 192z"
                                            />
                                        </svg>
                                    </span>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody v-if="IsLoading" class="h-full">
                        <tr class="animate-pulse w-full">
                            <td colspan="8">
                                <div
                                    class="h-4 bg-gray-200 mt-3 mb-6 rounded"
                                ></div>
                                <div class="h-4 bg-gray-300 mb-6 rounded"></div>
                                <div class="h-4 bg-gray-200 mb-6 rounded"></div>
                                <div class="h-4 bg-gray-300 mb-6 rounded"></div>
                                <div class="h-4 bg-gray-200 mb-6 rounded"></div>
                                <div class="h-4 bg-gray-300 mb-6 rounded"></div>
                                <div class="h-4 bg-gray-200 mb-6 rounded"></div>
                                <div class="h-4 bg-gray-300 mb-6 rounded"></div>
                                <div class="h-4 bg-gray-200 mb-6 rounded"></div>
                                <div class="h-4 bg-gray-300 mb-6 rounded"></div>
                                <div class="h-4 bg-gray-200 mb-6 rounded"></div>
                                <div class="h-4 bg-gray-300 mb-6 rounded"></div>
                                <div class="h-4 bg-gray-200 mb-6 rounded"></div>
                            </td>
                        </tr>
                    </tbody>

                    <!-- table body -->
                    <tbody v-if="!IsLoading" class="h-full">
                        <tr
                            v-for="item in getPosOrders"
                            :key="item.id"
                            class="bg-white"
                        >
                            <td class="px-6 py-4">
                                {{ item.document_number }}
                            </td>
                            <td class="px-6 py-4">
                                {{ item.contact_name }}
                            </td>
                            <td class="px-6 py-4">
                                {{ formatDate(item.issued_at) }}
                            </td>
                            <td class="px-6 py-4 capitalize">
                                {{ item.order_type ? item.order_type : "---" }}
                            </td>
                            <td class="px-6 py-4">
                                <ul class="!list-disc">
                                    <li
                                        v-for="method in item.payment_methods"
                                        :key="method"
                                    >
                                        {{ method }}
                                    </li>
                                </ul>
                            </td>

                            <td class="px-6 py-4">{{ item.amount }}</td>
                            <td class="px-6 py-4">
                                <div
                                    v-if="item.status == 'processed'"
                                    class="justify-center px-4 py-2 text-sm text-center text-emerald-700 font-semibold whitespace-nowrap bg-teal-400 bg-opacity-10 rounded-[100px]"
                                >
                                    Completed
                                </div>
                                <div
                                    v-else-if="
                                        item.status == 'pending' ||
                                        item.status == 'suspend'
                                    "
                                    class="justify-center px-4 py-2 text-sm text-center text-[#EE0000] font-semibold whitespace-nowrap bg-[#ffa0a0] bg-opacity-10 rounded-[100px]"
                                >
                                    Suspend
                                </div>
                                <div
                                    v-else-if="item.status == 'partial'"
                                    class="justify-center px-4 py-2 text-sm text-center text-[#F39C11] font-semibold whitespace-nowrap bg-[#F39C11] bg-opacity-10 rounded-[100px] capitalize"
                                >
                                    {{ item.status }}
                                </div>
                                <div
                                    v-else-if="item.type == 'credit-note' && item.status == 'paid'"
                                    class="justify-center px-4 py-2 text-sm text-center text-schemePrimary-blue font-semibold whitespace-nowrap bg-schemePrimary-blue bg-opacity-5 rounded-[100px]"
                                >
                                    {{ translations.Refunded ? translations.Refunded : 'Refunded' }}
                                </div>

                                <div
                                    v-else
                                    class="justify-center px-4 py-2 text-sm text-center text-schemePrimary-blue font-semibold whitespace-nowrap bg-schemePrimary-blue bg-opacity-5 rounded-[100px] capitalize"
                                >
                                    {{ item.status }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-start gap-5">
                                    <div
                                        @click="
                                            $emit(
                                                'show_this_order_invoice',
                                                item
                                            )
                                        "
                                        @mouseover="showViewTooltip(item.id)"
                                        @mouseleave="hideViewTooltip(item.id)"
                                        class="flex relative flex-col justify-center items-center px-2.5 h-10 w-10 rounded-lg aspect-square bg-schemePrimary-blue bg-opacity-5 text-schemePrimary-blue cursor-pointer"
                                    >
                                        <div
                                            class="absolute span_toltip z-10 -top-10 inline-block px-3 py-2 text-xs text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-sm opacity-1 tooltip dark:bg-gray-700"
                                            :ref="'View' + item.id"
                                        >
                                            View
                                            <div
                                                class="tooltip-arrow"
                                                data-popper-arrow
                                            ></div>
                                        </div>
                                        <svg
                                            data-slot="icon"
                                            fill="none"
                                            stroke-width="1.5"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg"
                                            aria-hidden="true"
                                            class="w-6 h-6"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"
                                            ></path>
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"
                                            ></path>
                                        </svg>
                                    </div>
                                    <div
                                        v-if="item.status != 'pending' && !isFullyReturned(item)"
                                        @click="
                                            $emit(
                                                'show_this_order_return',
                                                item.document_number
                                            )
                                        "
                                        @mouseover="showReturnTooltip(item.id)"
                                        @mouseleave="hideReturnTooltip(item.id)"
                                        class="flex relative flex-col justify-center items-center px-2.5 h-10 w-10 rounded-lg aspect-square bg-schemePrimary-blue bg-opacity-5 cursor-pointer"
                                    >
                                        <div
                                            class="absolute span_toltip z-10 -top-10 inline-block px-3 py-2 text-xs text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-sm opacity-1 tooltip dark:bg-gray-700"
                                            :ref="'Return' + item.id"
                                        >
                                            Return
                                            <div
                                                class="tooltip-arrow"
                                                data-popper-arrow
                                            ></div>
                                        </div>
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.5"
                                            stroke="currentColor"
                                            class="w-6 h-6 text-schemePrimary-blue dark:text-white"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M4.266 16.06a8.923 8.923 0 0 0 3.915 3.978a8.706 8.706 0 0 0 5.471.832a8.796 8.796 0 0 0 4.887-2.64a9.067 9.067 0 0 0 2.388-5.079a9.137 9.137 0 0 0-1.044-5.53a8.904 8.904 0 0 0-4.068-3.815a8.7 8.7 0 0 0-5.5-.608c-1.85.401-3.367 1.313-4.62 2.755a7.62 7.62 0 0 0-1.22 1.781"
                                            />
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="m8.931 7.813l-5.04.907L3 3.59"
                                            />
                                        </svg>
                                    </div>
                                    <div
                                        v-if="item.status == 'pending'"
                                        @click="
                                            $emit('retrieveOrderItem', item)
                                        "
                                        @mouseover="
                                            showRetrieveTooltip(item.id)
                                        "
                                        @mouseleave="
                                            hideRetrieveTooltip(item.id)
                                        "
                                        class="flex relative flex-col justify-center items-center px-2.5 h-10 w-10 rounded-lg aspect-square bg-schemePrimary-blue bg-opacity-5 cursor-pointer"
                                    >
                                        <div
                                            class="absolute span_toltip z-10 -top-10 inline-block px-3 py-2 text-xs text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-sm opacity-1 tooltip dark:bg-gray-700"
                                            :ref="'Retrieve' + item.id"
                                        >
                                            Retrieve
                                            <div
                                                class="tooltip-arrow"
                                                data-popper-arrow
                                            ></div>
                                        </div>
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="24"
                                            height="24"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                        >
                                            <g
                                                clip-path="url(#clip0_528_18602)"
                                            >
                                                <path
                                                    d="M12.995 3C8.02 3 4 7.03 4 12H1L4.895 15.895L4.965 16.04L9 12H6C6 8.135 9.135 5 13 5C16.865 5 20 8.135 20 12C20 15.865 16.865 19 13 19C11.065 19 9.32 18.21 8.055 16.945L6.64 18.36C8.265 19.99 10.51 21 12.995 21C17.97 21 22 16.97 22 12C22 7.03 17.97 3 12.995 3ZM12 8V13L16.28 15.54L17 14.325L13.5 12.25V8H12Z"
                                                    fill="#021DA5"
                                                />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_528_18602">
                                                    <rect
                                                        width="24"
                                                        height="24"
                                                        fill="white"
                                                    />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <div
                                        v-if="item.status == 'partial'"
                                        @click="
                                            $emit('openPaymentToAddPaid', {
                                                due_amount: item.due_amount,
                                                id: item.id,
                                            })
                                        "
                                        @mouseover="showPartialTooltip(item.id)"
                                        @mouseleave="
                                            hidePartialTooltip(item.id)
                                        "
                                        class="flex relative flex-col justify-center items-center px-2.5 h-10 w-10 rounded-lg aspect-square bg-schemePrimary-blue bg-opacity-5 cursor-pointer"
                                    >
                                        <div
                                            class="absolute span_toltip z-10 -top-10 inline-block px-3 py-2 text-xs text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-sm opacity-1 tooltip dark:bg-gray-700"
                                            :ref="'Partial' + item.id"
                                        >
                                            Add Payment
                                            <div
                                                class="tooltip-arrow"
                                                data-popper-arrow
                                            ></div>
                                        </div>
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="24"
                                            height="24"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                        >
                                            <g
                                                clip-path="url(#clip0_256_14149)"
                                            >
                                                <path
                                                    d="M23.02 8.78994C22.43 8.24994 21.66 7.97994 20.85 8.00994C20.05 8.04994 19.31 8.39994 18.76 8.98994L15.54 12.5199C14.99 11.6099 13.99 10.9999 12.85 10.9999H3.99999C1.78999 10.9999 -7.62939e-06 12.7899 -7.62939e-06 14.9999V19.9999C-7.62939e-06 22.2099 1.78999 23.9999 3.99999 23.9999H8.95999C11.81 23.9999 14.53 22.7799 16.43 20.6499L23.24 13.0099C24.33 11.7799 24.23 9.88994 23.02 8.77994V8.78994ZM21.75 11.6899L14.94 19.3299C13.42 21.0299 11.25 22.0099 8.96999 22.0099H3.99999C2.89999 22.0099 1.99999 21.1099 1.99999 20.0099V15.0099C1.99999 13.9099 2.89999 13.0099 3.99999 13.0099H12.86C13.49 13.0099 14 13.5199 14 14.1499C14 14.7099 13.58 15.1999 13.02 15.2799L7.85999 16.0199C7.30999 16.0999 6.92999 16.5999 7.00999 17.1499C7.08999 17.6999 7.59999 18.0799 8.13999 17.9999L13.3 17.2599C14.48 17.0899 15.43 16.2699 15.81 15.1999L20.24 10.3399C20.42 10.1399 20.67 10.0199 20.94 10.0099C21.21 10.0099 21.47 10.0899 21.67 10.2699C22.08 10.6399 22.11 11.2799 21.74 11.6899H21.75Z"
                                                    fill="#021DA5"
                                                />
                                                <path
                                                    d="M9 9.99999H9.38C10.83 9.99999 12 8.81999 12 7.37999C12 6.08999 11.08 4.99999 9.81 4.78999L6.53 4.23999C6.23 4.18999 6.01 3.92999 6.01 3.61999C6.01 3.27999 6.29 2.99999 6.63 2.99999H9.27C9.63 2.99999 9.96 3.18999 10.14 3.49999C10.41 3.97999 11.02 4.13999 11.51 3.85999C11.99 3.57999 12.15 2.96999 11.87 2.48999C11.34 1.56999 10.34 0.98999 9.27 0.98999H9C9 0.43999 8.55 -0.0100098 8 -0.0100098C7.45 -0.0100098 7 0.43999 7 0.98999H6.62C5.17 0.98999 4 2.16999 4 3.60999C4 4.89999 4.92 5.98999 6.19 6.19999L9.47 6.74999C9.77 6.79999 9.99 7.05999 9.99 7.36999C9.99 7.70999 9.71 7.98999 9.37 7.98999H6.73C6.37 7.98999 6.04 7.79999 5.86 7.48999C5.58 7.00999 4.97 6.84999 4.49 7.12999C4.01 7.40999 3.85 8.01999 4.13 8.49999C4.66 9.41999 5.66 9.99999 6.73 9.99999H7C7 10.55 7.45 11 8 11C8.55 11 9 10.55 9 9.99999Z"
                                                    fill="#021DA5"
                                                />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_256_14149">
                                                    <rect
                                                        width="24"
                                                        height="24"
                                                        fill="white"
                                                    />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="pagination-wrapper flex justify-end px-10 py-8">
                    <pagination
                        v-if="!IsLoading"
                        :current-page="Number(getPosOrdersCurrentPage)"
                        :total-pages="Number(getPosOrdersLastPage)"
                        :visible-page-count="5"
                        @page-change="handlePageChange"
                    ></pagination>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
// import AkauntingSelect from "./../../../../components/AkauntingSelect";
import DateRange from "../../../../components/components/DateRangeDropdown.vue";
import TimeRange from "../../../../components/components/TimeRange.vue";
import Global from "./../../mixins/global";
import Pagination from "../partials/Pagination.vue";
export default {
    name: "Accounting2ProductsManagement",
    components: {
        // AkauntingSelect,
        DateRange,
        TimeRange,
        Pagination,
    },
    data() {
        return {
            IsLoading: false,
            product: {},
            queryParam: {
                page: 1,
                keyword: "",
            },
            tableHeaders: [
                {
                    title: "Order Number",
                    field: "document_number",
                    sortable: true,
                },
                {
                    title: "Customer Name",
                    field: "contact_name",
                    sortable: true,
                },
                { title: "Order Date", field: "issued_at", sortable: true },
                { title: "Order Type", field: "order_type", sortable: true },
                {
                    title: "Payment Method",
                    field: "payment_methods",
                    sortable: true,
                },
                { title: "Total", field: "amount", sortable: true },
                { title: "Status", field: "status", sortable: true },
                { title: "Action", field: "action" ,sortable: false },
            ],
            hoveredViewItem: null,
            hoveredReturnItem: null,
            hoveredRetrieveItem: null,
            hoveredPartialItem: null,
        };
    },
    computed: {
        ...mapGetters([
            "getPosOrders",
            "getPosOrdersLastPage",
            "getPosOrdersCurrentPage",
        ]),
        
    },
    mixins: [Global],
    props: {
        companyId: { type: Number | String, required: true },
        translations: {
            type: Object,
            default: function () {
                return {};
            },
        },
        currentlang: { type: String, default: "" },
        locations: {
            type: Object,
            default: function () {
                return {};
            },
        },
        defaultWarehouse: {
            type: [Number, String],
            default: function () {
                return 1;
            },
        },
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
    },
    created() {
        this.fetchOrders();
    },
    methods: {
        ...mapActions(["fetchPosOrders"]),
        fetchOrders() {
            this.IsLoading = true;
            this.fetchPosOrders(this.queryParam).then(
                () => (this.IsLoading = false)
            );
        },

        SearchItem() {
            this.fetchOrders();
        },
        // changeWarehouse(event) {
        //     this.query.location_id = event;
        //     this.fetchOrders();
        // },
        handlePageChange(page) {
            // Handle page change logic, e.g., fetch data for the new page
            this.queryParam.page = page;
            this.fetchOrders();
        },
        formatDate(dateString) {
            const date = new Date(dateString);
            const year = date.getUTCFullYear();
            const month = String(date.getUTCMonth() + 1).padStart(2, "0");
            const day = String(date.getUTCDate()).padStart(2, "0");
            const hours = String(date.getUTCHours()).padStart(2, "0");
            const minutes = String(date.getUTCMinutes()).padStart(2, "0");
            const seconds = String(date.getUTCSeconds()).padStart(2, "0");
            return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
        },
        rangeDate(start_date, end_date) {
            this.queryParam.start_date = start_date;
            this.queryParam.end_date = end_date;
            this.fetchOrders();
        },
        rangeTime(start_time, end_time) {
            this.queryParam.start_time = start_time;
            this.queryParam.end_time = end_time;
            this.fetchOrders();
        },
        clearFilters() {
            this.queryParam.start_date = "";
            this.queryParam.end_date = "";
            this.queryParam.start_time = "";
            this.queryParam.end_time = "";
            this.queryParam.sort_by = "";
            this.queryParam.sort_type = "";
            this.queryParam.keyword = "";
            this.fetchOrders();
        },
        sortBy(sort_by, sort_type) {
            this.queryParam.sort_by = sort_by;
            this.queryParam.sort_type = sort_type;
            this.fetchOrders();
        },
        showViewTooltip(index) {
            this.hoveredViewItem = index;
        },
        hideViewTooltip() {
            this.hoveredViewItem = null;
        },
        showReturnTooltip(index) {
            this.hoveredReturnItem = index;
        },
        hideReturnTooltip() {
            this.hoveredReturnItem = null;
        },
        showRetrieveTooltip(index) {
            this.hoveredRetrieveItem = index;
        },
        hideRetrieveTooltip() {
            this.hoveredRetrieveItem = null;
        },
        showPartialTooltip(index) {
            this.hoveredPartialItem = index;
        },
        hidePartialTooltip() {
            this.hoveredPartialItem = null;
        },
        isFullyReturned(item) {
            if (item.type === 'credit-note') {
                return true;
            }
            if (!Array.isArray(item.items) || item.items.length === 0) {
                return false;
            }
           const totalOriginalQty = item.items.reduce((sum, orderItem) => {
                return sum + Number(orderItem.quantity || 0);
            }, 0);
            const totalReturnedQty = item.items.reduce((sum, orderItem) => {
                return sum + Number(orderItem.returned_qty || 0);
            }, 0);

            console.log('[ReturnCheck] Order', item.document_number, {
                type: item.type,
                totalOriginal: totalOriginalQty,
                totalReturned: totalReturnedQty,
                isFullyReturned: totalReturnedQty >= totalOriginalQty && totalOriginalQty > 0,
                items: item.items.map(it => ({
                    id: it.id,
                    name: it.name,
                    qty: it.quantity,
                    returned: it.returned_qty
                }))
            });
            return totalReturnedQty >= totalOriginalQty && totalOriginalQty > 0;
        },
    },
    watch: {
        hoveredViewItem(newValue, oldValue) {
            if (oldValue !== null) {
                this.$refs["View" + oldValue][0].style.display = "none";
            }
            if (newValue !== null) {
                this.$refs["View" + newValue][0].style.display = "inline";
            }
        },
        hoveredReturnItem(newValue, oldValue) {
            if (oldValue !== null) {
                this.$refs["Return" + oldValue][0].style.display = "none";
            }
            if (newValue !== null) {
                this.$refs["Return" + newValue][0].style.display = "inline";
            }
        },
        hoveredRetrieveItem(newValue, oldValue) {
            if (oldValue !== null) {
                this.$refs["Retrieve" + oldValue][0].style.display = "none";
            }
            if (newValue !== null) {
                this.$refs["Retrieve" + newValue][0].style.display = "inline";
            }
        },
        hoveredPartialItem(newValue, oldValue) {
            if (oldValue !== null) {
                this.$refs["Partial" + oldValue][0].style.display = "none";
            }
            if (newValue !== null) {
                this.$refs["Partial" + newValue][0].style.display = "inline";
            }
        },
    },
};
</script>

<style lang="scss" scoped>
table {
    border-collapse: separate;
    border-spacing: 0;
    min-width: 350px;
}
table tr th,
table tr td {
    border-bottom: 1px solid #e4e4ef;
}

table tr th {
    background: #ececec;
    border-top: 1px solid #e4e4ef;
}
table tr td {
    background: #fff;
    height: 64px;
    /* Add the following styles to enable word wrapping */
    white-space: normal; /* Allow text to wrap */
    word-wrap: break-word; /* Break words when they exceed the width */
}
/* top-left border-radius */
table tr:first-child th:first-child {
    border-top-left-radius: 6px;
}

/* top-right border-radius */
table tr:first-child th:last-child {
    border-top-right-radius: 6px;
}

/* bottom-left border-radius */
table tr:last-child td:first-child {
    border-bottom-left-radius: 6px;
}

/* bottom-right border-radius */
table tr:last-child td:last-child {
    border-bottom-right-radius: 6px;
}
.span_toltip {
    display: none;
}
</style>
