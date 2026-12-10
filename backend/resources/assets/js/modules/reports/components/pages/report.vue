<template>
    <div>
        <div v-if="!isLoading" class="flex py-4 justify-start flex-col">
            <h2 class="lg:text-2xl font-semibold text-black">
                {{ getReport.name }}
            </h2>
            <div>{{ getReport.table.total }} - Items</div>
        </div>

        <div class="flex py-4 justify-end">
            <DateRange
                class="mx-2"
                :default_option="default_option"
                @changeFilter="rangeDate"
            />

            <div v-if="getReport.warehousesFilter && !isLoading">
                <Dropdown
                    class="mx-6"
                    :options="getReport.warehousesFilter.data"
                    :label="getReport.warehousesFilter.label"
                    @changeFilter="warehouseChange"
                />
            </div>
        </div>
        <div
            v-if="isLoading"
            class="w-full h-screen flex justify-center items-center"
        >
            <LoadingComponent />
        </div>
        <div v-else>
            <div class="grid grid-cols-5 gap-3 mb-2">
                <div v-for="item in getReport.statistics" :key="item.title">
                    <card :title="item.title" :amount="item.amount" />
                </div>
            </div>
            <div
                class="my-4 grid gap-3"
                :class="[
                    getReport.chart.length == 1 ? 'grid-cols-1' : 'grid-cols-2',
                ]"
            >
                <div v-for="chart in getReport.chart" :key="chart.name">
                    <ColumnChart
                        v-if="chart.name == 'ColumnChart'"
                        :chartData="formattedChart(chart)"
                    />
                    <MonochromePieChart
                        v-if="chart.name == 'MonochromePieChart'"
                    />
                    <SplineChart v-if="chart.name == 'SplineChart'" />
                </div>
            </div>

            <div v-if="!isLoading" class="flex py-4 justify-start flex-col">
                <h2 class="lg:text-lg font-medium text-black capitalize">
                    {{ getReport.name }} table view
                </h2>
                <div>{{ getReport.table.total }} - Items</div>
            </div>
            <tabelData :headers="getReport.table.headers" :values="getReport.table.data" />
            <pagination :current-page="Number(query.page)" :total-pages="Number(getReport.table.total_pages)"
                :visible-page-count="5" :items-per-page="query.per_page" :per-page-options="[5, 10, 15, 20,1500]"
                @page-change="handlePageChange" @items-per-page-change="handleItemsPerPageChange"></pagination>
        </div>
    </div>
</template>

<script>
import card from "../components/card.vue";
import pagination from "../components/Pagination.vue";
import MonochromePieChart from "../components/charts/MonochromePie.vue";
import SplineChart from "../components/charts/Spline.vue";
import ColumnChart from "../components/charts/Column.vue";
import SearchInput from "../components/SearchInput.vue";
import ExportToExcel from "../components/ExportToExcel.vue";
import tabelData from "../components/tabelData.vue";
import LoadingComponent from "../components/loading.vue";
import DateRange from "../../../../components/components/DateRangeDropdown.vue";
import { mapActions, mapGetters } from "vuex";
import Dropdown from "../../../../components/components/Dropdown.vue";
export default {
    name: "Accounting2Report",
    components: {
        card,
        pagination,
        MonochromePieChart,
        SplineChart,
        ColumnChart,
        SearchInput,
        ExportToExcel,
        tabelData,
        LoadingComponent,
        DateRange,
        Dropdown,
    },
    data() {
        return {
            id: this.$route.params.report_id,
            search: "",
            isLoading: false,
            default_option: { from: null, to: null },
            query: {
                id: this.$route.params.report_id,
                start_date: moment()
                    .subtract(11, "month")
                    .startOf("month")
                    .format("YYYY-MM-DD"),
                page: 1,
                per_page: 10,
                warehouse_id: "",
                end_date: "",
            },
        };
    },
    methods: {
        ...mapActions(["fetchReport"]),
        rangeDate(start_date, end_date) {
            this.query.start_date = start_date;
            this.query.end_date = end_date;
            this.query.page = 1;
            this.isLoading = true;
            this.fetchReport(this.query).then(() => (this.isLoading = false));
        },
        warehouseChange(warehouse_id) {
            this.query.warehouse_id = warehouse_id;
            this.query.page = 1;
            this.isLoading = true;
            this.fetchReport(this.query).then(() => (this.isLoading = false));
        },
        handlePageChange(page) {
            // Handle page change logic, e.g., fetch data for the new page
            this.query.page = page;
            this.isLoading = true;
            this.fetchReport(this.query).then(() => (this.isLoading = false));
        },
        handleItemsPerPageChange(itemsPerPage) {
            // Handle items per page change logic, e.g., fetch data for the new items per page
            this.query.per_page = itemsPerPage;
            this.query.page = 1;
            this.isLoading = true;
            this.fetchReport(this.query).then(() => (this.isLoading = false));
        },
        SearchEvent(keyword) {
            this.search = keyword;
        },
        formattedChart(chart) {
            return {
                ...chart,
                series: chart.series.map((value) =>
                    parseFloat(value.toFixed(2))
                ),
            };
        },
    },
    created() {
        this.isLoading = true;
        this.fetchReport(this.query).then(() => (this.isLoading = false));
    },
    computed: {
        ...mapGetters(["getReport"]),

    },
};
</script>

<style lang="scss" scoped></style>
