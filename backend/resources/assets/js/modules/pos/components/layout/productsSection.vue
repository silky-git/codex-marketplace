<template>
    <div class="dark:bg-black px-1 flex flex-col h-full">
        <div class="headerSection">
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
                <div class="relative w-1/2 px-2" v-if="scanMode == false">
                    <div
                        class="flex absolute inset-y-0 left-0 items-center px-3 pointer-events-none"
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
                        v-model="keyword"
                        @input="$emit('keyword', keyword)"
                        :minlength="3"
                        class="block p-2 pl-10 w-full text-sm text-gray-900 bg-white dark:bg-schemePrimary-black border-0 rounded focus:border-schemePrimary-blue"
                        :placeholder="
                            translations.search_products
                                ? translations.search_products
                                : 'Search for products'
                        "
                        :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
                    />
                </div>
                <!-- Search Ends -->
                <!-- feedback -->
                <div class="w-1/4 relative" v-if="ticket_url">
                    <a :href="ticket_url" target="_blank" rel="noopener noreferrer" class="px-4 z-20 text-xs py-2 absolute -end-8 -rotate-90 bg-schemePrimary-blue text-white rounded-t-md">
                        Feedback
                    </a>
                </div>
                <!-- end feedback -->
            </div>
            <!-- categories -->
            <div class="w-full p-2 categoriesHeight" v-if="scanMode == false">
                <div
                    v-if="selected.id"
                    class="inline-flex gap-2 uppercase text-schemePrimary-blue font-semibold text-sm pt-6 pb-4"
                >
                    <button
                        v-if="selected.id"
                        @click="previousCategory()"
                        class="inline-flex"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="w-3 h-3 my-auto"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15.75 19.5L8.25 12l7.5-7.5"
                            />
                        </svg>
                    </button>
                    <span v-if="selected.id" class="">
                        {{ selected.name }}</span
                    >
                </div>

                <carousel
                    class="category_carousel w-full"
                    :scrollPerPage="true"
                    :paginationEnabled="false"
                    :loop="true"
                    :paginationActiveColor="'#021da5'"
                    :perPage="itemsCategories"
                    :touchDrag="true"
                    :centerMode="true"
                    :navigationEnabled="true"
                    :navigationNextLabel="next"
                    :navigationPrevLabel="prev"
                    :speed="800"
                >
                    <slide
                        v-for="(category, index) in filteredCategories"
                        :key="index"
                    >
                        <Item
                            ref="category"
                            :category="category"
                            :activeId="selectedId"
                            @selectedItem="updateSelected"
                            @selectCategory="updateWithoutParent"
                            @CategoryId="CategoryId"
                        />
                    </slide>
                </carousel>
            </div>
            <!-- End categories -->
            <!-- Scan par codes of prdoucts to add them to order -->
            <div v-if="scanMode == true" class="w-full flex my-2">
                <div class="w-1/5 px-2">
                    <button
                        @click="$emit('RemoveAllProductsScan')"
                        class="px-4 py-2 rounded clear-all-btn"
                    >
                        {{
                            translations.clear_all
                                ? translations.clear_all
                                : "Clear all"
                        }}
                    </button>
                </div>

                <input
                    type="text"
                    class="w-3/5 p-2 text-schemePrimary-blue placeholder:text-schemePrimary-blue dark:placeholder:text-white text-center border-0 dark:bg-black dark:border"
                    :placeholder="
                        translations.scan_barcode
                            ? translations.scan_barcode
                            : 'Scan item barcode to add them to the cart'
                    "
                    :style="dark ? '' : 'background-color: aliceblue'"
                    @keydown.enter="
                        $emit(
                            'searchScan',
                            $event.target.value,
                            $event,
                            $event.target
                        )
                    "
                    @keydown.tab="
                        $emit(
                            'searchScan',
                            $event.target.value,
                            $event,
                            $event.target
                        )
                    "
                />

                <!-- </input> -->
                <div class="w-1/5 px-2 flex justify-end">
                    <button
                        @click="$emit('openAddManual')"
                        class="px-4 py-2 rounded Add-Manual-btn"
                    >
                        {{
                            translations.add_manual
                                ? translations.add_manual
                                : "Add Manual"
                        }}
                    </button>
                </div>
            </div>
            <!-- End Scan par -->
        </div>
        <!-- Content -->
        <div class="content scrollbar overflow-y-scroll pb-10 md:pb-2">
            <!-- default mode -->
            <div
                v-if="scanMode == false"
                class="w-full h-full grid box-border scrollbar overflow-y-scroll grid-cols-2 md:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5"
                :class="{
                    ' gap-3  pb-4': items.length > 0,
                }"
                v-show="items.length > 0"
                @scroll="onScroll"
                ref="items"
            >
                <!-- Product Component -->
                <ProductCard
                    v-for="(product, index) in items"
                    :key="index"
                    :data="product"
                    :currency="currency"
                    @bundle="bundle"
                    @addProductToOrder="addProductToOrder"
                    @sendProductModifiers="showModifiers"
                    :companyId="companyId"
                    :disabledProductCard="disabledProductCard"
                    :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
                />
            </div>
            <div
                v-if="items.length < 1 && !loading && scanMode == false"
                class="p-4 mb-4 text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800"
                role="alert"
            >
                {{
                    translations.no_products
                        ? translations.no_products
                        : "No products found"
                }}
            </div>

            <!-- End default mode -->
            <!-- scan mode -->
            <div
                class="w-full flex flex-col scrollbar overflow-y-scroll"
                v-if="scanMode == true"
            >
                <ScanProductCard
                    v-for="(order, index) in orders"
                    :key="index"
                    :data="order"
                    :currency="currency"
                    @increaseOrder="increase"
                    @decreaseOrder="decrease"
                    @removeOrder="remove"
                    class="mb-2"
                    :class="[currentlang == 'ar-SA' ? '' : '']"
                />
            </div>
            <!-- End scan mode -->
        </div>
        <!-- End Content -->
    </div>
</template>
<script>
import AkauntingSelect from "./../../../../components/AkauntingSelect";
import ProductCard from "./../partials/ProductCard.vue";
import Item from "./../partials/CategoryItem.vue";
import ScanProductCard from "./../partials/ScanProductCard.vue";
import Global from "./../../mixins/global";
import { Carousel, Slide } from "vue-carousel";
import { mapGetters } from "vuex";

export default {
    components: {
        ProductCard,
        Item,
        ScanProductCard,
        AkauntingSelect,
        Carousel,
        Slide,
    },
    mixins: [Global],
    props: {
        companyId: { type: Number | String, required: true },
        scanMode: { type: Boolean, required: true, default: false },
        translations: {
            type: Object,
            default: function () {
                return {};
            },
        },
        currentlang: { type: String, default: "" },
        dividerPosition: { type: Number | String, default: "" },
        orders: { type: Array, default: [] },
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
        ticket_url: {
            type: String,
            default: function () {
                return "";
            },
        },
    },
    data() {
        return {
            disabledProductCard: false,
            next: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>`,
            prev: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path></svg>`,
            selected: {},
            previousSelected: {},
            selectedId: "", // Using name for demo
            searchAndCategoriesHeight: 0,
            itemsCategories: 3,
        };
    },
    watch: {
        "$store.state.selected_location_id"() {
            this.$emit("change-filter");
            // this.fetchItems({ loaded() { }, complete() { } });
        },
        selected: {
            deep: true,
            handler() {
                this.filteredCategories;
            },
        },
    },
    computed: {
        ...mapGetters(["dark", "items"]),
        filteredCategories: function () {
            if (Object.keys(this.selected).length < 1) {
                return this.categories;
            } else if (
                Object.keys(this.selected).length > 1 &&
                this.selected.children &&
                this.selected.children.length > 0
            ) {
                return this.selected.children;
            }
        },
    },
    methods: {
        showModifiers(data) {
            this.$emit("openProductModifiersComponent", true);
            this.$emit("productModifiers", data);
        },
        previousCategory() {
            this.selected = {};
        },
        // Update Selected Category
        updateSelected(data) {
            this.selected = data;
        },
        // Select Category
        updateWithoutParent(data) {
            this.selectedId = data.id;
            this.query.category_id = data.id;
            this.category_id = data.id;
        },
        CategoryId(id) {
            this.$emit("setCategoryID", id);
        },
        addProductToOrder(product) {
            this.$emit("productEvent", product);
        },
        increase(data) {
            this.$emit("increaseProductOrder", data);
        },
        decrease(data) {
            this.$emit("decreaseProductOrder", data);
        },
        remove(data) {
            this.$emit("removeProductOrder", data);
        },
        changeWarehouse(event) {
            this.query.location_id = event;
            this.selected_location_id = event;
            this.$store.commit("setSelectedLocationId", event);
            this.$emit("selectWarehouse", parseInt(event));
            this.getCategories();
            this.fetchItems();
        },
        bundle(data) {
            this.$emit("selectBundle", data);
        },
        CategoriesCount() {
            if (window.innerWidth < 1024) {
                this.itemsCategories = (window.innerWidth / 100).toFixed(0) - 1;
            } else if (1024 == window.innerWidth ) {
                this.itemsCategories = 5;
            }else if (1024 < window.innerWidth && window.innerWidth  < 1280) {
                this.itemsCategories = 6;
            } else if (1280 <= window.innerWidth && window.innerWidth  < 1536) {
                this.itemsCategories = 8;
            } else if (1536 <= window.innerWidth) {
                this.itemsCategories = 9;
            }
        },
    },

    mounted() {
        this.getCategories();
        this.CategoriesCount();
    },
    created() {
        window.addEventListener("resize", this.CategoriesCount);
    },
    destroyed() {
        window.removeEventListener("resize", this.CategoriesCount);
    },
};
</script>

<style>
.category_carousel .VueCarousel-dot:first-of-type {
    border-top-left-radius: 15px !important;
    border-bottom-left-radius: 15px !important;
}
.category_carousel .VueCarousel-dot:last-of-type {
    border-top-right-radius: 15px !important;
    border-bottom-right-radius: 15px !important;
}
.VueCarousel-dot {
    border-radius: 0px !important;
    margin: 0 !important;
    margin-top: 25px !important;
    width: 25px !important;
}
.VueCarousel-dot--active {
    border-radius: 15px !important;
    margin: 0 !important;
    margin-top: 25px !important;
    width: 25px !important;
}
.VueCarousel-navigation-button[data-v-453ad8cd] {
    position: absolute;
    top: 47% !important;
    transform: translateY(-50%) !important;
    border-radius: 50%;
    padding: 15px !important;
    background-image: linear-gradient(
        to bottom,
        rgba(255, 255, 255, 0.55),
        rgba(255, 255, 255, 0.75)
    ) !important;
    background-color: rgba(255, 255, 255, 0.55) !important;
    backdrop-filter: blur(10px);
    color: #021da5 !important;
    transition-duration: 0.5s;
}
.VueCarousel-navigation-button[data-v-453ad8cd]:hover {
    background-color: #021da5 !important;

    background-image: none !important;
    color: #ffffff !important;
}
.VueCarousel-navigation-next[data-v-453ad8cd] {
    right: -10px !important;
}
.VueCarousel-navigation-next[data-v-453ad8cd]:hover {
    right: -20px !important;
}
.VueCarousel-navigation-prev[data-v-453ad8cd] {
    left: -10px !important;
}
.VueCarousel-navigation-prev[data-v-453ad8cd]:hover {
    left: -20px !important;
}
.headerSection {
    flex: 0 1 auto;
}

.categoriesHeight {
    min-height: 100px !important;
}
</style>
