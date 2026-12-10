<template>
    <div class="dark:bg-black px-1 flex flex-col h-full">
        <TableReservationModel
            v-if="openTableReservation"
            :table="SelectedTable"
            @selectTable="SelectTableNumberForOrderNow"
            @taggleModel="(value) => (openTableReservation = value)"
        />
        <FloorModel
            v-if="openFloorModel"
            @taggleModel="(value) => (openFloorModel = value)"
        />
        <TableModel
            v-if="openTableModel"
            :actionType="actionType"
            :table="SelectedTable"
            @taggleModel="(value) => (openTableModel = value)"
        />
        <div class="headerSection">
            <div class="my-2 flex justify-between items-center">
                <div class="flex gap-2">
                    <akaunting-select
                        class=" ml-4 py-2 my-auto capitalize dark:bg-black font-semibold text-base rounded text-schemePrimary-blue inline-flex gap-3"
                        icon=""
                        title=""
                        placeholder="Floor"
                        name="location_id"
                        :options="getFloors"
                        no-data-text="general.no_data"
                        :sort-options="false"
                        option_sortable="key"
                        no-matching-data-text="general.no_matching_data"
                        @change="changeFloor"
                    ></akaunting-select>
                    <button
                        type="button"
                        v-if="editTable"
                        @click="
                            openFloorModel = true;
                            actionType = 'create';
                        "
                        class="inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-white bg-schemePrimary-blue dark:border-white dark:text-white rounded-md"
                    >
                        Create Floor
                    </button>
                    <button
                        v-if="editTable"
                        type="button"
                        @click="
                            openTableModel = true;
                            actionType = 'create';
                        "
                        class="inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-white bg-schemePrimary-blue dark:border-white dark:text-white rounded-md"
                    >
                        Create Table
                    </button>
                </div>

                <StatusBar />
            </div>
        </div>
        <div
            v-if="!isLoading"
            class="gap-2 flex p-2 overflow-hidden overflow-y-scroll scrollbar flex-wrap"
        >
            <TableCard
                v-for="table in getTables"
                :key="table.id"
                :apply_edit="editTable"
                :table_details="{
                    table_number: table.name,
                    table_status: table.status,
                    no_of_chair: table.no_of_chair,
                    customer_name: table.customer_name,
                    date: '12-5-2023  5:25 pm',
                    floor_id: table.floor_id,
                    order_number: '64',
                }"
                @taggleModel="
                    openReservationAction({
                        table_number: table.name,
                        table_status: table.status,
                        no_of_chair: table.no_of_chair,
                        customer_name: table.customer_name,
                        date: '12-5-2023  5:25 pm',
                        order_number: '64',
                        id: table.id,
                    })
                "
                @openEditTable="
                    openEditTable({
                        id: table.id,
                        table_number: table.name,
                        table_status: table.status,
                        no_of_chair: table.no_of_chair,
                        floor_id: table.floor_id,
                    })
                "
            />
        </div>
        <div
            v-else
            class="top-0 left-0 w-full flex items-center justify-center bg-black bg-opacity-50 py-10 fixed z-50 min-h-full h-[200px]"
        >
            <svg class="animate-spin h-12 w-12" viewBox="0 0 24 24">
                <circle
                    class="opacity-25"
                    cx="12"
                    cy="12"
                    r="10"
                    stroke="currentColor"
                    stroke-width="4"
                />
                <path
                    class="opacity-75"
                    fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                />
            </svg>
        </div>
    </div>
</template>
<script>
import { mapActions, mapGetters } from "vuex";
import AkauntingSelect from "./../../../../components/AkauntingSelect";
import StatusBar from "../partials/tables/StatusBar.vue";
import TableCard from "../partials/tables/TableCard.vue";
import TableReservationModel from "../partials/tables/models/TableReservationModel.vue";
import FloorModel from "../partials/tables/models/FloorModel.vue";
import TableModel from "../partials/tables/models/TableModel.vue";
export default {
    components: {
        AkauntingSelect,
        StatusBar,
        TableCard,
        TableReservationModel,
        FloorModel,
        TableModel,
    },

    props: ["editTable"],
    data() {
        return {
            openTableReservation: false,
            actionType: "create",
            isLoading: false,
            floors: [],
            openFloorModel: false,
            openTableModel: false,
            SelectedTable: {},
        };
    },
    computed: {
        ...mapGetters(["getFloors", "getTables"]),
    },
    methods: {
        ...mapActions(["FetchTables"]),
        changeFloor(id) {
            this.isLoading = true;
            this.FetchTables(id).then(() => {
                this.isLoading = false;
            });
        },
        openReservationAction(table) {
            this.SelectedTable = table;
            if (table.table_status == "available") {
                this.openTableReservation = true;
            }
        },
        openEditTable(table) {
            this.SelectedTable = table;
            this.actionType = "edit";
            this.openTableModel = true;
        },
        SelectTableNumberForOrderNow() {
            this.$emit("select_order_type", {
                order_type: "eat_in",
                table_number: this.SelectedTable.table_number,
            });
            this.$emit("close_table_section");
        },
    },
    created() {
        this.isLoading = true;
        Promise.all([
            this.$store.dispatch("FetchFloors"),
            this.$store.dispatch("FetchTables"),
        ])
            .then(() => {
                this.isLoading = false;
            })
            .catch((error) => {
                console.error("Error fetching data:", error);
                this.isLoading = false;
            });
    },
};
</script>

<style></style>
