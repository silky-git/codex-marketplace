<template>
    <div>
        <div class="flex mb-4">
            <h1 class="flex items-center mb-4 font-bold w-1/4">
                <span class="text-schemePrimary-blue cursor-pointer mx-1">
                    <router-link to="/kpi/Items"> Items </router-link>
                </span>
            </h1>
            <Dropdown
                :label="'Top Categories'"
                :options="topCategories"
                class="mx-3"
                @changeFilter="changeTopCategory"
            ></Dropdown>
            <Dropdown
                :label="'Categories'"
                :options="categories"
                class="mx-3"
                @changeFilter="changeCategory"
            ></Dropdown>
        </div>

        <div class="w-full">
            <transition name="slide-fade" mode="out-in">
                <TenantsItemsTable
                v-if="getTenantsItems"
                :TenantsItems="getTenantsItems"
            ></TenantsItemsTable>

            </transition>
            <div class="w-full flex items-center justify-end p-4 gap-2">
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
    </div>
</template>

<script>
import TenantsItemsTable from "../components/TenantsItemsTable.vue";
import Dropdown from "../components/Dropdown.vue";
import { mapGetters, mapActions } from "vuex";
export default {
    name: "kpi-items",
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
    },
    components: {
        TenantsItemsTable,
        Dropdown,
    },
    computed: {
        ...mapGetters("Dashboard", [
            "getTenantsItems",
            "getCurrent_page",
            "getLast_page",
        ]),
    },
    data() {
        return {
            selected_page: null,
            query: {
                page: 1,
                BASE_URL: url,
                location_id: null,
            },
        };
    },

    mounted() {
        this.fetchTenantsItems(this.query);
    },

    methods: {
        ...mapActions("Dashboard", ["fetchTenantsItems"]),

        paginate() {
            this.query.page = this.selected_page;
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
            this.fetchTenantsItems(this.query);
        },
    },
    watch: {},
};
</script>

<style lang="scss" scoped></style>
