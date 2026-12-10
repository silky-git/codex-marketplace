<template>
    <div>
        <div class="flex px-2 mb-4" id="filter">
            <h1 class="flex items-center mb-4 font-bold w-52">
                <span class="mx-1 text-lg cursor-pointer text-schemePrimary-blue">
                    Filter by:
                </span>
            </h1>
            <div class="flex flex-wrap items-center justify-end w-full">
                <div class="flex flex-wrap">
                    <Dropdown :label="'Top Categories'" :options="topCategories" @changeFilter="changeTopCategories"
                        class="mx-2" :default_option="defaultOptions.top_categories"></Dropdown>
                    <Dropdown :label="'Categories'" :options="categories" @changeFilter="changeCategories" class="mx-2"
                        :default_option="defaultOptions.categories"></Dropdown>
                    <Dropdown class="mx-2" :label="'Tenant'" :options="Tenants" @changeFilter="changeTenant"
                        :default_option="defaultOptions.tenant"></Dropdown>
                    <!-- <Dropdown
                        class="mx-2"
                        :label="'Locations'"
                        :options="locations"
                        @changeFilter="changeLocation"
                    ></Dropdown> -->

                    <TimeRange class="mx-2" :default_option="defaultOptions.time" @changeFilter="rangeTime">
                    </TimeRange>
                    <DateRange class="mx-2"
                    :default_option="defaultOptions.date_range.hasOwnProperty('from') || typeof(defaultOptions.date_range) == 'Object' ? defaultOptions.date_range : { from: null, to: null }"
                        @changeFilter="rangeDate" />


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
        <div v-else>
            <div class="w-full px-2 mb-8">
                <div class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-1 xl:grid-cols-2">
                    <div class="flex items-center justify-center w-full px-4 py-5 bg-white rounded-lg shadow">
                        <div class="w-full">
                            <!-- <donut-chart v-if="getQuantity_items" :chartOptions="getQuantity_items.chartOptions" :chartSeries="getQuantity_items.chartSeries" /> -->
                            <bar v-if="getTop_items" :current="getTop_items_byAmount.current"
                                :stores="getTop_items_byAmount.stores" :subtitle="'Top 10 sold items by amount'" :yLabel="'Amount'"  />
                        </div>
                    </div>
                    <div class="flex items-center justify-center w-full px-4 py-5 bg-white rounded-lg shadow">
                        <div class="w-full">
                            <bar v-if="getTop_items" :current="getTop_items.current" :stores="getTop_items.stores"
                                :subtitle="'Top 10 sold items by quantity'" :yLabel="'Quantity'" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full">
                <InventoriesDataTable v-if="getInventory_reports" :inventory_reports="getInventory_reports.data">
                </InventoriesDataTable>
                <div class="flex items-center justify-end w-full gap-2 p-4">
                    <span>page</span>
                    <span class="w-16 h-7" v-if="getCurrent_page">
                        <select @change="paginate()" v-model="selected_page" id="pagination"
                            class="h-7 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option v-for="(page, index) in getLast_page" :key="index" :value="page"
                                :selected="getCurrent_page == page">
                                {{ page }}
                            </option>
                        </select>
                    </span>
                    <span>of {{ getLast_page }}</span>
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
import InventoriesDataTable from "../components/InventoriesDataTable";
import DonutChart from '../components/charts/DonutChart.vue';
import { mapGetters, mapActions } from "vuex";
import SubscriptionAlert from "../SubscriptionAlert.vue";
export default {
    name: "kpi-inventory",
    components: {
        Dropdown,
        PrintButton,
        InventoriesDataTable,
        bar,
        splineArea,
        lineChart,
        singleLine,
        DateRange,
        TimeRange,
        Loading,
        DonutChart,
        SubscriptionAlert,
    },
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
                return {}
            }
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
            query: {
                page: 1,
                BASE_URL: url,
                start_date: moment().startOf('month').format('YYYY-MM-DD'),
                end_date: moment().format('YYYY-MM-DD'),
                tenant_id: null,
                location_id: null,
                category: null,
                topCategory: null,
                start_time: '00:00',
                end_time: '23:00',
            }
        };
    },
    computed: {
        ...mapGetters("Inventory", [
            "getTop_items",
            "getQuantity_items",
            "getInventory_reports",
            "getCurrent_page",
            "getLast_page",
            "getTop_items_byAmount"
        ]),
    },

    watch: {
        defaultOptions: {
            immediate: true,
            handler(value) {
                this.query.tenant_id = value.tenant.id ? value.tenant.id : null;
                this.query.category = value.categories.id ? value.categories.id : null;
                this.query.topCategory = value.top_categories.id ? value.top_categories.id : null;
                this.query.start_date = value.date_range.hasOwnProperty('from') || typeof( value.date_range) == 'Object' ? value.date_range.from : null;
                this.query.end_date =  value.date_range.hasOwnProperty('from') || typeof( value.date_range) == 'Object' ? value.date_range.to : null;
                this.query.start_time = value.time ? value.time.from : null;
                this.query.end_time = value.time ? value.time.to : null;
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
        ...mapActions("Inventory", ["fetchCharts"]),
        fetchData() {
            this.is_loading = true;
            setTimeout(() => {
                this.fetchCharts(this.query).then(() => {
                    this.is_loading = false;
                });
            }, 100);
        },
        paginate() {
            this.query.page = this.selected_page;
            this.fetchFilterdData();
        },
        rangeDate(start_date, end_date) {
            this.query.start_date = start_date;
            this.query.end_date = end_date;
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
        changeCategories(category) {

            this.query.category = category;
            this.fetchFilterdData();
        },

        changeTopCategories(topCategory) {

            this.query.topCategory = topCategory;
            this.fetchFilterdData();
        },
        fetchFilterdData() {
            this.is_loading = true;
            this.fetchCharts(this.query).then(() => {
                this.is_loading = false;
            })
        },
        printPdf() {
            window.print();
        },
    },
};
</script>

<style lang="scss" scoped></style>
