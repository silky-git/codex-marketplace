<template>
    <div>
        <div class="flex mb-4 border border-gray-300 rounded-3xl px-4 py-5 bg-white mx-2" id="filter">
            <div class="flex items-center justify-center w-24 font-bold">
            <span class="mx-1 text-lg cursor-pointer text-[#343434]">
                Filter by:
            </span>
        </div>
            <div class="flex flex-wrap items-center justify-end w-full">
                <div class="flex flex-wrap">
                    <Dropdown
                        :label="'Top Categories'"
                        :options="topCategories"
                        @changeFilter="changeTopCategory"
                        class="mx-2"
                        :default_option="defaultOptions.top_categories"
                    ></Dropdown>
                    <Dropdown
                        :label="'Categories'"
                        :options="categories"
                        @changeFilter="changeCategory"
                        class="mx-2"
                        :default_option="defaultOptions.categories"
                    ></Dropdown>
                    <Dropdown
                        class="mx-2"
                        :label="'Tenant'"
                        :options="Tenants"
                        @changeFilter="changeTenant"
                        :default_option="defaultOptions.tenant"
                    ></Dropdown>
                    <!-- <Dropdown
                        class="mx-2"
                        :label="'Locations'"
                        :options="locations"
                        @changeFilter="changeLocation"
                    ></Dropdown> -->

                    <TimeRange
                        class="mx-2"
                        :default_option="
                            defaultOptions.time
                                ? defaultOptions.time
                                : { from: '00:00', to: '23:00' }
                        "
                        @changeFilter="rangeTime"
                    >
                    </TimeRange>
                    <DateRange
                        class="mx-2"
                        :default_option="
                            defaultOptions.date_range.hasOwnProperty('from') ||
                            typeof defaultOptions.date_range == 'Object'
                                ? defaultOptions.date_range
                                : { from: null, to: null }
                        "
                        @changeFilter="rangeDate"
                    />
                    <Print-button @clickEvent="printPdf" />
                </div>
                <!-- <div class="grid w-full grid-cols-2 pt-1">
                    <div class="flex justify-end">
                        <TimeRange class="mx-2"></TimeRange>
                        <DateRange @changeFilter="rangeDate" />
                    </div>
                    <div class="flex justify-end">
                        <button v-on:click="printPdf" class="mx-2"> Print Page</button>
                    </div>
                </div> -->
            </div>
        </div>
        <SubscriptionAlert :days="showPendingSubscriptionsDays"  />
        <Loading v-if="is_loading" />
        <div v-else id="content">
            <div class="w-full px-2 mb-8">
                <div
                    class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-1 xl:grid-cols-12"
                >
                    <div
                        class="flex items-center justify-center w-full p-1 bg-white rounded-2xl shadow lg:col-span-4"
                    >
                        <splineArea
                            v-if="getTotal_sales && !is_loading"
                            :total_sales="getTotal_sales"
                            :is_loading="is_loading"
                        />
                    </div>
                    <div
                        class="flex items-center justify-center w-full px-4 py-5 bg-white rounded-2xl shadow lg:col-span-4"
                    >
                        <div class="w-full">
                            <h3 class="mb-2 text-xl font-medium text-[#343434]">Top 5 Sold Items Quantity by Date</h3>
                            <StackedChart
                                v-if="getTop5Items && !is_loading"
                                :series="getTop5Items"
                                :is_loading="is_loading"
                                title="Top 5 Sold Items Quantity by Date"
                                :start_from="query.start_date"
                                :end_to="query.end_date"
                            />
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-center w-full p-1 bg-white rounded-2xl shadow lg:col-span-4"
                    >
                        <PieChart
                            v-if="getCount_shifts && !is_loading"
                            :series="getCount_shifts"
                            :is_loading="is_loading"
                        />
                        <!-- <singleLine v-if="getTop_sales" :top_sales="getTop_sales"
                            :top_sold_item_range="getTop_sold_item_range" /> -->
                    </div>

                    <div
                        class="flex items-center justify-center w-full px-4 py-5 bg-white rounded-2xl shadow lg:col-span-6"
                    >
                        <div class="w-full">
                            <lineChart
                                v-if="!is_loading"
                                :invoice_numbers="
                                    invoice_numbersList.invoice_numbers
                                "
                                :categories="invoice_numbersList.categories"
                            />
                        </div>
                    </div>
                    <div
                        class="flex items-center justify-center w-full px-4 py-5 bg-white rounded-2xl shadow lg:col-span-6"
                    >
                        <div class="w-full">
                            <bar
                                v-if="getTop_sellers && !is_loading"
                                :current="getTop_sellers.current"
                                :past="getTop_sellers.past"
                                :stores="getTop_sellers.stores"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full">
                <VendorsDataTable
                    v-if="getVendors_management"
                    :vendors_management="getVendors_management.data"
                    :filtersObj="query"
                >
                </VendorsDataTable>
                <div class="flex items-center justify-end w-full gap-2 p-4">
                    <span>page</span>
                    <span class="w-16 h-7" v-if="getCurrent_page">
                        <select
                            @change="paginate()"
                            v-model="selected_page"
                            id="pagination"
                            class="h-7 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        >
                            <option
                                v-for="(page, index) in getLast_page"
                                :key="index"
                                :value="page"
                                :selected="getCurrent_page == page"
                            >
                                {{ page }}
                            </option>
                        </select>
                    </span>
                    <span>of {{ getLast_page }}</span>
                </div>
            </div>

             <div class="w-full">
                <MonthlyBreakDown
                    v-if="getMonthly_break_down"
                    :vendors_management="getMonthly_break_down.data ?? []"
                    :filtersObj="query"
                >
                </MonthlyBreakDown>
                <div class="flex items-center justify-end w-full gap-2 p-4">
                    <span>page</span>
                    <span class="w-16 h-7" v-if="getMnCurrent_page">
                        <select
                            @change="paginate()"
                            v-model="mn_selected_page"
                            id="pagination"
                            class="h-7 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        >
                            <option
                                v-for="(mn_page, index) in getMnLast_page"
                                :key="index"
                                :value="mn_page"
                                :selected="getMnLast_page == mn_page_page"
                            >
                                {{ mn_page }}
                            </option>
                        </select>
                    </span>
                    <span>of {{ getMnLast_page }}</span>
                </div>
            </div>

        </div>
    </div>
</template>

<script>
import Dropdown from "../components/Dropdown.vue";
import Loading from "../components/LoadingComponent.vue";
import DateRange from "../components/DateRangeDropdown.vue";
import TimeRange from "../components/TimeRange.vue";
import PrintButton from "../buttons/PrintButton.vue";
import bar from "../components/charts/bar.vue";
import splineArea from "../components/charts/splineArea.vue";
import lineChart from "../components/charts/lines.vue";
import singleLine from "../components/charts/singleLine.vue";
import PieChart from "../components/charts/PieChart.vue";
import VendorsDataTable from "../components/VendorsDataTable";
import MonthlyBreakDown from "../components/MonthlyBreakDown";

import StackedChart from "../components/charts/StackedChart.vue";

import SubscriptionAlert from "../SubscriptionAlert.vue";

import { mapGetters, mapActions } from "vuex";

export default {
    name: "kpi-dashboard",
    components: {
        Dropdown,
        PrintButton,
        VendorsDataTable,
        bar,
        splineArea,
        lineChart,
        singleLine,
        DateRange,
        TimeRange,
        Loading,
        StackedChart,
        PieChart,
        MonthlyBreakDown,
        SubscriptionAlert
    },
    props: [
        "categories",
        "topCategories",
        "locations",
        "Tenants",
        "Shows",
        "defaultOptions",
        "showSubscriptionsMessage",
        "showPendingSubscriptionsDays",
    ],
    props: {
        categories: {
            type: Array,
            default: [],
        },
        topCategories: {
            type: Array,
            default: [],
        },
        locations: {
            type: Array,
            default: [],
        },
        Tenants: {
            type: Array,
            default: [],
        },
        Shows: {
            type: Array,
            default: [],
        },
        defaultOptions: {
            type: Object,
            default() {
                return {
                    tenant: {
                        id: null,
                    },
                    category: {
                        id: null,
                    },
                    topCategory: {
                        id: null,
                    },
                    date_range: {
                        from: moment().startOf("month").format("YYYY-MM-DD"),
                        to: moment().format("YYYY-MM-DD"),
                    },
                    time: {
                        from: "00:00",
                        to: "23:00",
                    },
                };
            },
        },
        showPendingSubscriptionsDays: {
            type: Number,
            default: 0,
        },
    },
    data() {
        return {
            is_loading: false,
            StartDate: "",
            EndDate: "",
            selected_page: null,
            mn_selected_page: null,
            query: {
                page: 1,
                BASE_URL: url,
                start_date: moment().startOf("month").format("YYYY-MM-DD"),
                end_date: moment().format("YYYY-MM-DD"),
                tenant_id: null,
                location_id: null,
                category: null,
                topCategory: null,
                start_time: "00:00",
                end_time: "23:00",
                mn_page: 1,
            },
            top_sold_item_range_categories: [],
        };
    },
    computed: {
        ...mapGetters("Dashboard", [
            "invoice_numbersList",
            "getTotal_sales",
            "getTop_sales",
            "getTop_sold_item_range",
            "getTop_sellers",
            "getVendors_management",
            "getCurrent_page",
            "getLast_page",
            "getTop5Items",
            "getCount_shifts",
            "getMonthly_break_down",
            "getMnCurrent_page",
            "getMnLast_page",
        ]),
    },
    watch: {
        defaultOptions: {
            immediate: true,
            handler(value) {
                this.query.tenant_id = value.tenant.id ? value.tenant.id : null;
                this.query.category = value.categories.id
                    ? value.categories.id
                    : null;
                this.query.topCategory = value.top_categories.id
                    ? value.top_categories.id
                    : null;
                this.query.start_date =
                    value.date_range.hasOwnProperty("from") ||
                    typeof value.date_range == "Object"
                        ? value.date_range.from
                        : null;
                this.query.end_date =
                    value.date_range.hasOwnProperty("from") ||
                    typeof value.date_range == "Object"
                        ? value.date_range.to
                        : null;
                this.query.start_time = value.time ? value.time.from : null;
                this.query.end_time = value.time ? value.time.to : null;
                this.is_loading = true;
                this.fetchData();
            },
        },
    },
    created() {
        this.is_loading = true;

        this.fetchCharts(this.query).then(() => {
            this.is_loading = false;
        });
    },
    methods: {
        ...mapActions("Dashboard", ["fetchCharts", "set_date"]),
        fetchData() {
            this.is_loading = true;
            setTimeout(() => {
                this.fetchCharts(this.query).then(() => {
                    this.is_loading = false;
                });
            }, 1000);
        },
        paginate() {
            this.query.page = this.selected_page;
            this.query.mn_page = this.mn_selected_page;
            this.fetchFilterdData();
        },
        rangeDate(start_date, end_date) {
            this.query.start_date = start_date;
            this.query.end_date = end_date;

            let date = {
                start_date: this.query.start_date,
                end_date: this.query.end_date,
                start_time: this.query.start_time,
                end_time: this.query.end_time,
            };
            this.set_date(date);

            this.fetchFilterdData();
        },
        rangeTime(start_time, end_time) {
            this.query.start_time = start_time;
            this.query.end_time = end_time;
            this.fetchFilterdData();
        },
        changeLocation(location_id) {
            this.query.location_id = location_id;
            this.fetchFilterdData();
        },
        changeTenant(tenant_id) {
            this.query.tenant_id = tenant_id;
            this.fetchFilterdData();
        },
        changeCategory(category) {
            this.query.category = category;
            this.fetchFilterdData();
        },
        changeTopCategory(topCategory) {
            this.query.topCategory = topCategory;
            this.fetchFilterdData();
        },
        fetchFilterdData() {
            this.is_loading = true;
            this.fetchCharts(this.query).then(() => {
                this.is_loading = false;
            });
        },
        printPdf() {
            window.print();
        },
    },
};
</script>

<style lang="scss" scoped></style>
