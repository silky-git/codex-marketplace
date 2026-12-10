<template>
    <div>
        <div class="flex mb-4">
            <h1 class="flex items-center mb-4 font-bold w-1/4">
                <span class="text-schemePrimary-blue cursor-pointer mx-1">
                    <router-link to="/kpi/tenants"> Tenants </router-link>
                </span>
            </h1>
            <button
                @click="showSignup = !showSignup"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition mx-2 whitespace-nowrap shadow-sm">
                {{ showSignup ? 'Close Form' : 'Create a Seller' }}
            </button>

            <Dropdown :label="'Top Categories'" :options="topCategories" class="mx-3" @changeFilter="changeTopCategory"
                :default_option="defaultOptions.top_categories"></Dropdown>
            <Dropdown :label="'Categories'" :options="categories" class="mx-3" @changeFilter="changeCategory"
                :default_option="defaultOptions.categories"></Dropdown>
            <!-- <Dropdown :label="'Locations'" @changeFilter="changeLocation" :options="locations"></Dropdown> -->
            <TimeRange class="mx-2" :default_option="defaultOptions.time" @changeFilter="rangeTime"></TimeRange>
            <DateRange class="mx-2" :default_option="defaultOptions.date_range.hasOwnProperty('from') || typeof(defaultOptions.date_range) == 'Object' ? defaultOptions.date_range : { from: null, to: null }" @changeFilter="rangeDate" />
        </div>

        <transition name="slide-fade">
            <div v-if="showSignup" class="w-full mb-8 border-2 border-blue-100 rounded-xl overflow-hidden shadow-lg bg-white">
                <div class="flex justify-between items-center bg-gray-50 px-4 py-2 border-b">
                    <span class="font-bold text-gray-700">Vendor Registration</span>
                    <button @click="showSignup = false" class="text-gray-400 hover:text-red-700 font-bold text-xl">&times;</button>
                </div>
                <iframe
                    src="https://hub.indeal.dev/auth/signup"
                    width="100%"
                    height="800px"
                    frameborder="0">
                </iframe>
            </div>
        </transition>

        <div class="w-full">
            <transition name="slide-fade" mode="out-in">
                <VendorsDataTable v-if="getVendors_management" :vendors_management="getVendors_management.data">
                </VendorsDataTable>

            </transition>
            <div class="w-full flex items-center justify-end p-4 gap-2">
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
</template>

<script>
import VendorsDataTable from "../components/VendorsDataTable";
import Dropdown from "../components/Dropdown.vue";
import DateRange from "../components/DateRangeDropdown.vue";
import TimeRange from "../components/TimeRange.vue";

import { mapGetters, mapActions } from "vuex";
export default {
    name: "kpi-tenants",
    props: ['categories', 'topCategories', 'locations', 'defaultOptions'],
    components: {
        VendorsDataTable,
        Dropdown,
        DateRange,
        TimeRange
    },
    computed: {
        ...mapGetters("Dashboard", [

            "getVendors_management",
            "getCurrent_page",
            "getLast_page",
        ]),
    },
    data() {
        return {
            showSignup: false,
            selected_page: null,
            is_loading: false,
            query: {
                page: 1,
                BASE_URL: url,
                start_date: moment().startOf('month').format('YYYY-MM-DD'),
                end_date: moment().format('YYYY-MM-DD'),
                location_id: null,
                category: null,
                topCategory: null,
                start_time: '00:00',
                end_time: '23:00',
            },
        };
    },
    created() {
        this.is_loading = true;
        this.fetchCharts(this.query).then(() => {
            this.is_loading = false;
        });

    },
    watch: {
        defaultOptions: {
            immediate: true,
            handler(value) {
                this.query.category = value.categories.id ? value.categories.id : null;
                this.query.topCategory = value.top_categories.id ? value.top_categories.id : null;
                this.query.start_date = value.date_range.hasOwnProperty('from') || typeof(value.date_range) == 'Object' ? value.date_range.from : null;
                this.query.end_date = value.date_range.hasOwnProperty('from') || typeof(value.date_range) == 'Object' ? value.date_range.to : null;
                this.query.start_time = value.time ? value.time.from : null;
                this.query.end_time = value.time ? value.time.to : null;
                this.fetchFilterdData();
            },
        },
    },
    methods: {
        ...mapActions("Dashboard", ["fetchCharts", "date"]),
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
        changeCategory(category) {
            this.query.category = category;
            this.fetchFilterdData();
        },
        changeTopCategory(topCategory) {
            this.query.topCategory = topCategory;
            this.fetchFilterdData();
        },
        changeLocation(location_id) {
            this.query.location_id = location_id;
            this.fetchFilterdData();
        },
        fetchFilterdData() {
            this.is_loading = true;
            setTimeout(() => {
                this.fetchCharts(this.query).then(() => {
                    this.is_loading = false;
                });
            }, 100);
        },
    },
};
</script>

<style lang="scss" scoped></style>
