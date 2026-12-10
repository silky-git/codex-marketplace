<template>
    <div>
        <div class="flex mb-4">
            <h1 class="flex items-center mb-4 font-bold w-1/4">
                <span class="text-schemePrimary-blue cursor-pointer mx-1">
                    <router-link to="/kpi/subscriptions"> Subscriptions </router-link>
                </span>
                <span v-if="vendorName">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-4 h-4 mx-1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"></path>
                    </svg>
                </span>
                <span v-if="vendorName" class="mx-1">
                    {{ vendorName ? vendorName : "" }}
                </span>
            </h1>
                <Dropdown
                        class="mx-2"
                        :label="'Tenant'"
                        :options="Tenants"
                        @changeFilter="changeTenant"
                        :default_option="defaultOptions.tenant"
                    ></Dropdown>
        </div>

        <div class="w-full">
            <transition name="slide-fade" mode="out-in">
                <SubscriptionsDataTable :subscriptions="getSubscriptions" />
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
import Dropdown from "../components/Dropdown.vue";
import { mapGetters, mapActions, mapState } from "vuex";
import DateRange from "../components/DateRangeDropdown.vue";
import TimeRange from "../components/TimeRange.vue";
import SubscriptionsDataTable from "../components/SubscriptionsDataTable.vue";

export default {
    name: "kpi-tenants",
    props: {
        topCategories: {
            type: Array,
            default: [],
        },
        categories: {
            type: Array,
            default: [],
        },
        locations: {
            type: Array,
            default: [],
        },
        defaultOptions: {
            type: Object,
            default: {},
        },
        Tenants: {
            type: Array,
            default: [],
        },
    },
    components: {
        SubscriptionsDataTable,
        Dropdown,
        DateRange,
        TimeRange,
    },
    computed: {
        ...mapGetters("Subscriptions", [
            "getSubscriptions",
            "getCurrent_page",
            "getLast_page",
        ]),
        ...mapState("Dashboard", ['date']),
    },
    data() {
        return {
            selected_page: null,
            vendorName: "", // Temporary to disable error in console
            query: {
                page: 1,
                tenant_id: this.$route.params.item_id,
                BASE_URL: url,
                start_date: this.$route.query.start_date,
                end_date: this.$route.query.end_date,
                category: this.$route.query.category,
                topCategory: this.$route.query.topCategory,
                start_time: this.$route.query.start_time,
                end_time: this.$route.query.end_time,
            },
        };
    },

    mounted() {
        this.fetchSubscriptions(this.query);
    },


    methods: {
        ...mapActions("Subscriptions", ["fetchSubscriptions"]),
        paginate() {
            this.query.page = this.selected_page;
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
        fetchFilterdData() {
            this.fetchSubscriptions(this.query);
        },
    },
    watch: {},
};
</script>

<style lang="scss" scoped></style>
