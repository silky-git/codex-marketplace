<template>
    <div>
        <div class="flex px-2 mb-4" id="filter">
            <h1 class="flex items-center w-24 mb-4 font-bold">
                <span
                    class="mx-1 text-lg cursor-pointer text-schemePrimary-blue"
                >
                    Filter by:
                </span>
            </h1>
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
                    <Dropdown
                        class="mx-2"
                        :label="'Shift Period'"
                        :options="periods"
                        @changeFilter="changeShiftPeriod"
                    >
                    </Dropdown>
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
                    ></TimeRange>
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
        <Loading v-if="is_loading" />

        <div v-else class="w-full px-2 mb-8">
            <div class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-2">
                <!-- open -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div
                        class="py-2 mx-1 text-xl border-b cursor-pointer lg:col-span-2 text-schemePrimary-blue border-schemePrimary-blue"
                    >
                        Open
                    </div>
                    <div class="w-full p-4 bg-white rounded-lg shadow-md">
                        <h1
                            class="flex justify-between text-lg text-schemePrimary-blue"
                        >
                            <span class="font-semibold"> Total </span>
                            <svg
                                class="w-6 h-6"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"
                                ></path>
                            </svg>
                        </h1>
                        <h3 class="m-4 font-semibold">
                            <CurrencySymbol size="md" class="mr-1"/> {{ getCash_register.open.totals }}
                        </h3>
                    </div>
                    <div class="w-full p-4 bg-white rounded-lg shadow-md">
                        <h1
                            class="flex justify-between text-lg text-schemePrimary-blue"
                        >
                            <span class="font-semibold"> Count </span>
                            <svg
                                class="w-6 h-6"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm0 2.25h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V18zm2.498-6.75h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V13.5zm0 2.25h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V18zm2.504-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.65 4.5 4.757V19.5a2.25 2.25 0 002.25 2.25h10.5a2.25 2.25 0 002.25-2.25V4.757c0-1.108-.806-2.057-1.907-2.185A48.507 48.507 0 0012 2.25z"
                                ></path>
                            </svg>
                        </h1>
                        <h3 class="m-4 font-semibold">
                            {{ getCash_register.open.count }}
                        </h3>
                    </div>
                </div>
                <!-- close -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div
                        class="py-2 mx-1 text-xl border-b cursor-pointer lg:col-span-2 text-schemePrimary-blue border-schemePrimary-blue"
                    >
                        Close
                    </div>
                    <div class="w-full p-4 bg-white rounded-lg shadow-md">
                        <h1
                            class="flex justify-between text-lg text-schemePrimary-blue"
                        >
                            <span class="font-semibold"> Total </span>
                            <svg
                                class="w-6 h-6"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"
                                ></path>
                            </svg>
                        </h1>
                        <h3 class="m-4 font-semibold">
                            <CurrencySymbol size="md" class="mr-1" />  {{ getCash_register.close.totals }}
                        </h3>
                    </div>
                    <div class="w-full p-4 bg-white rounded-lg shadow-md">
                        <h1
                            class="flex justify-between text-lg text-schemePrimary-blue"
                        >
                            <span class="font-semibold"> Count </span>
                            <svg
                                class="w-6 h-6"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm0 2.25h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V18zm2.498-6.75h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V13.5zm0 2.25h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V18zm2.504-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.65 4.5 4.757V19.5a2.25 2.25 0 002.25 2.25h10.5a2.25 2.25 0 002.25-2.25V4.757c0-1.108-.806-2.057-1.907-2.185A48.507 48.507 0 0012 2.25z"
                                ></path>
                            </svg>
                        </h1>
                        <h3 class="m-4 font-semibold">
                            {{ getCash_register.close.count }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <RegistersTable
            :cash_register_table="getCash_register_table"
        ></RegistersTable>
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
</template>

<script>
import Dropdown from "../components/Dropdown.vue";
import DateRange from "../components/DateRangeDropdown.vue";
import TimeRange from "../components/TimeRange.vue";
import PrintButton from "../buttons/PrintButton.vue";
import Loading from "../components/LoadingComponent.vue";
import RegistersTable from "../components/RegistersTable";
import { mapGetters, mapActions } from "vuex";
import CurrencySymbol from "../../components/elements/CurrencySymbol.vue";
export default {
    name: "kpi-registers",
    components: {
        Dropdown,
        RegistersTable,
        DateRange,
        TimeRange,
        PrintButton,
        Loading,
        CurrencySymbol
    },
    props: [
        "categories",
        "topCategories",
        "locations",
        "Tenants",
        "Shows",
        "defaultOptions",
        "periods",
    ],
    data() {
        return {
            is_loading: false,
            StartDate: "",
            EndDate: "",
            selected_page: null,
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
            },
        };
    },
    computed: {
        ...mapGetters("Registers", [
            "getCash_register",
            "getCash_register_table",
            "getCurrent_page",
            "getLast_page",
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
                this.fetchData();
            },
        },
    },
    created() {
        this.is_loading = true;
        this.fetchRegisters(this.query).then(() => {
            this.is_loading = false;
        });
    },
    methods: {
        ...mapActions("Registers", ["fetchRegisters"]),
        fetchData() {
            this.is_loading = true;
            setTimeout(() => {
                this.fetchRegisters(this.query).then(() => {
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
        fetchFilterdData() {
            this.is_loading = true;
            this.fetchRegisters(this.query).then(() => {
                this.is_loading = false;
            });
        },
        changeCategory(category) {
            this.query.category = category;
            this.fetchFilterdData();
        },
        changeTopCategory(topCategory) {
            this.query.topCategory = topCategory;
            this.fetchFilterdData();
        },
        changeShiftPeriod(shiftPeriod) {
            this.query.shiftPeriod = shiftPeriod;
            this.fetchFilterdData();
        },
        printPdf() {
            window.print();
        },
    },
};
</script>

<style lang="scss" scoped></style>
