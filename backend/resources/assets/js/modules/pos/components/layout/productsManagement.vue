<template>
    <div class="scrollbar overflow-y-scroll h-screen">
        <!-- models -->
        <EditItem
            v-if="openEditItem"
            :product="product"
            :item_categories="item_categories"
            :item_taxes="item_taxes"
            :locations="locations"
            :item_units="item_units"
            @closeEditItem="
                (value) => {
                    openEditItem = value;
                }
            "
        />
        <AddItem
            v-if="openAddItem"
            :item_units="item_units"
            :item_categories="item_categories"
            :item_taxes="item_taxes"
            :locations="locations"
            @closeAddItem="
                (value) => {
                    openAddItem = value;
                }
            "
        />
        <DeleteItem
            v-if="openDeleteItem"
            :product="product"
            @closeDeleteItem="
                (value) => {
                    openDeleteItem = value;
                }
            "
        />
        <!-- end models -->
        <div class="header-section">
            <div class="my-2 flex justify-start items-center">
                <akaunting-select
                    class="w-1/4 ml-4 py-2 my-auto capitalize dark:bg-black font-semibold text-base rounded text-schemePrimary-blue inline-flex gap-3"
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
                ></akaunting-select>
                <!-- Search -->
                <div class="relative w-1/2 px-4">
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
                        v-model="query.keyword"
                        :minlength="3"
                        class="block p-2 pl-10 w-full text-sm text-gray-900 bg-white dark:bg-schemePrimary-black border-0 rounded-md focus:border-schemePrimary-blue"
                        :placeholder="
                            translations.search_products
                                ? translations.search_products
                                : 'Search for products'
                        "
                        :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
                    />
                </div>
                <div class="w-1/4 px-4">
                    <span
                        class="px-4 py-3 text-center text-sm rounded-lg cursor-pointer text-white bg-schemePrimary-blue"
                        @click="SearchItem()"
                    >
                        {{ translations.Search ?? "Search" }}
                    </span>
                </div>
                <!-- Search Ends -->
            </div>
        </div>
        <div class="w-full pl-4 pr-8 pb-10">
            <div class="flex justify-between items-center py-2">
                <span class="text-3xl font-semibold"> {{ translations.All_Products ?? "All products" }} </span>
                <span 
                    v-show="checkPermissions('CreatePosManageItem')"
                    class="px-4 py-3 text-center text-sm rounded-lg cursor-pointer text-white bg-schemePrimary-blue"
                    @click="createNewProduct()"
                >
                     {{ translations.New_Product ?? "New Product" }}
                </span>
            </div>
            <!-- table -->

            <div class="relative overflow-x-auto w-full">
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
                                <div class="flex items-center px-4 py-4">
                                    {{ translations[header]
                                            ? translations[header]
                                            : header }}                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody v-if="IsLoading" class="h-full">
                        <tr class="animate-pulse w-full">
                            <td colspan="7">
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
                            v-for="item in getItemsManagment"
                            :key="item.id"
                            class="bg-white"
                        >
                            <template v-if="item.item_type == 'item'">
                                <td class="px-6 py-4 ">
                                    <img
                                        class="h-16"
                                        :src="item.img"
                                        :alt="item.name"
                                    />
                                </td>
                                <td class="px-6 py-4 ">
                                    {{ item.name }}
                                </td>
                                <td class="px-6 py-4 ">
                                    {{ item.barcode }}
                                </td>
                                <td class="px-6 py-4 ">
                                    {{ item.stock_level }}
                                </td>
                                <td class="px-6 py-4 ">
                                    {{ item.sale_price_with_tax }}
                                </td>
                                <td class="px-6 py-4 ">
                                    <ul class=" !list-disc">
                                        <li v-for="warehouse in item.warehouse_names" :key="warehouse">
                                            {{ warehouse }}
                                        </li>
                                    </ul>
                                </td>
                                <td class="px-6 py-4 ">
                                    <div class="flex gap-5">
                                        <div
                                            v-show="checkPermissions('DeletePosManageItem')"
                                            @click="DeleteItem(item)"
                                            class="flex flex-col flex-1 justify-center items-center px-2.5 h-10 bg-red-50 rounded-lg aspect-square cursor-pointer"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="18"
                                                height="20"
                                                viewBox="0 0 18 20"
                                                fill="none"
                                            >
                                                <path
                                                    d="M1.5 4.99984H3.16667M3.16667 4.99984H16.5M3.16667 4.99984V16.6665C3.16667 17.1085 3.34226 17.5325 3.65482 17.845C3.96738 18.1576 4.39131 18.3332 4.83333 18.3332H13.1667C13.6087 18.3332 14.0326 18.1576 14.3452 17.845C14.6577 17.5325 14.8333 17.1085 14.8333 16.6665V4.99984H3.16667ZM5.66667 4.99984V3.33317C5.66667 2.89114 5.84226 2.46722 6.15482 2.15466C6.46738 1.8421 6.89131 1.6665 7.33333 1.6665H10.6667C11.1087 1.6665 11.5326 1.8421 11.8452 2.15466C12.1577 2.46722 12.3333 2.89114 12.3333 3.33317V4.99984M7.33333 9.1665V14.1665M10.6667 9.1665V14.1665"
                                                    stroke="#991B1B"
                                                    stroke-width="1.66667"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                />
                                            </svg>
                                        </div>
                                        <div
                                            v-show="checkPermissions('UpdatePosManageItem')"
                                            @click="EditThisItem(item)"
                                            class="flex flex-col flex-1 justify-center items-center px-2.5 h-10 rounded-lg aspect-square bg-blue-800 bg-opacity-10 cursor-pointer"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="20"
                                                height="20"
                                                viewBox="0 0 20 20"
                                                fill="none"
                                            >
                                                <g
                                                    clip-path="url(#clip0_1408_2743)"
                                                >
                                                    <path
                                                        d="M14.166 2.49993C14.3849 2.28106 14.6447 2.10744 14.9307 1.98899C15.2167 1.87054 15.5232 1.80957 15.8327 1.80957C16.1422 1.80957 16.4487 1.87054 16.7347 1.98899C17.0206 2.10744 17.2805 2.28106 17.4993 2.49993C17.7182 2.7188 17.8918 2.97863 18.0103 3.2646C18.1287 3.55057 18.1897 3.85706 18.1897 4.16659C18.1897 4.47612 18.1287 4.78262 18.0103 5.06859C17.8918 5.35455 17.7182 5.61439 17.4993 5.83326L6.24935 17.0833L1.66602 18.3333L2.91602 13.7499L14.166 2.49993Z"
                                                        stroke="#021DA5"
                                                        stroke-width="1.66667"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                    />
                                                </g>
                                                <defs>
                                                    <clipPath
                                                        id="clip0_1408_2743"
                                                    >
                                                        <rect
                                                            width="20"
                                                            height="20"
                                                            fill="white"
                                                        />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                        </div>
                                    </div>
                                </td>
                            </template>
                        </tr>
                    </tbody>
                </table>
                <div class="pagination-wrapper flex justify-end px-10 py-8">
                    <pagination
                        v-if="!IsLoading"
                        :current-page="Number(getItemsManagmentCurrentPage)"
                        :total-pages="Number(getItemsManagmentLastPage)"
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
import AkauntingSelect from "./../../../../components/AkauntingSelect";
import Global from "./../../mixins/global";
import Pagination from "../partials/Pagination.vue";
import EditItem from "../models/EditItem.vue";
import AddItem from "../models/AddItem.vue";
import DeleteItem from "../models/DeleteItem.vue";
export default {
    name: "Accounting2ProductsManagement",
    components: {
        AkauntingSelect,
        Pagination,
        EditItem,
        AddItem,
        DeleteItem,
    },
    data() {
        return {
            IsLoading: false,
            openEditItem: false,
            openAddItem: false,
            openDeleteItem: false,
            product: {},
            query: {
                page: 1,
                keyword: "",
            },
            tableHeaders: [
                "Image",
                "Product name",
                "Barcode",
                "Quantity",
                "Price",
                "Warehouse",
                "action",
            ],
        };
    },
    computed: {
        ...mapGetters([
            "getItemsManagment",
            "getItemsManagmentLastPage",
            "getItemsManagmentCurrentPage",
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
    },
    created() {
        this.fetchItems();
        this.getCategories();
    },

    methods: {
        ...mapActions(["fetchItemsManagmen"]),
        fetchItems() {
            this.IsLoading = true;
            this.fetchItemsManagmen(this.query).then(
                () => (this.IsLoading = false)
            );
        },
        createNewProduct() {
            this.openAddItem = true;
        },
        SearchItem() {
            this.fetchItems();
        },
        changeWarehouse(event) {
            this.query.location_id = event;
            this.fetchItems();
        },
        handlePageChange(page) {
            // Handle page change logic, e.g., fetch data for the new page
            this.query.page = page;
            this.fetchItems();
        },
        EditThisItem(item) {
            this.product = {
                id: item.id,
                name: item.name,
                picture: item.img,
                sale_price: item.sale_price,
                purchase_price: item.purchase_price,
                category: item.category,
                tax_ids: item.tax_ids,
                description: item.description,
                items: item.inventories,
                inventory_item_sku: item.inventory_item_sku,
                barcode: item.barcode,
                unit: item.unit || null,
            };
            
            this.openEditItem = true;
        },
        DeleteItem(item){
            this.product = item;
            this.openDeleteItem = true;
        }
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
</style>
