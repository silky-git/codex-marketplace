<template>
    <div class="">
        <Modal>
            <h1
                class="text-2xl px-6 py-4 text-schemePrimary-black font-bold flex justify-between items-center bg-gray-300 mb-2 mx-auto capitalize"
            >
                <span> New Product </span>
                <span @click="closeModal" class="cursor-pointer">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="22"
                        height="23"
                        viewBox="0 0 22 23"
                        fill="none"
                    >
                        <path
                            d="M0.850871 1.39846C1.18352 1.06693 1.63443 0.880717 2.10456 0.880717C2.5747 0.880717 3.02562 1.06693 3.35826 1.39846L10.975 8.99913L18.5918 1.39846C18.8087 1.16542 19.0845 0.995067 19.3902 0.905336C19.6959 0.815606 20.0203 0.809824 20.329 0.8886C20.6378 0.967376 20.9195 1.12779 21.1446 1.35295C21.3696 1.57811 21.5296 1.85967 21.6078 2.16797C21.6868 2.47572 21.6813 2.79903 21.5918 3.10392C21.5023 3.4088 21.3322 3.68399 21.0992 3.90055L13.4824 11.5012L21.0992 19.1019C21.3327 19.3183 21.5035 19.5935 21.5934 19.8986C21.6833 20.2037 21.6891 20.5273 21.6101 20.8354C21.5312 21.1435 21.3704 21.4247 21.1448 21.6492C20.9192 21.8738 20.637 22.0335 20.3281 22.1115C20.0197 22.1903 19.6957 22.1848 19.3901 22.0955C19.0846 22.0062 18.8088 21.8364 18.5918 21.604L10.975 14.0033L3.35826 21.604C3.02175 21.9165 2.57692 22.0867 2.11727 22.0788C1.65762 22.0709 1.21894 21.8854 0.893449 21.5615C0.568806 21.2367 0.382987 20.7989 0.375046 20.3403C0.367106 19.8816 0.537664 19.4377 0.850871 19.1019L8.46765 11.5012L0.850871 3.90055C0.518641 3.56861 0.332031 3.11864 0.332031 2.6495C0.332031 2.18036 0.518641 1.7304 0.850871 1.39846Z"
                            fill="#888585"
                        />
                    </svg>
                </span>
            </h1>
            <div
                class="relative px-4 dark:bg-schemePrimary-black dark:text-white"
            >
                <div class="mx-auto px-5">
                    <form class="space-y-2 my-6 grid grid-cols-2 gap-2">
                        <!-- name -->
                        <div
                            class="col-span-2 lg:col-span-1 order-2 lg:order-1"
                        >
                            <label
                                for="name"
                                class="block text-start capitalize mb-1 text-sm font-medium text-schemePrimary-black dark:text-white"
                            >
                                Name
                                <span class="text-red ltr:ml-1 rtl:mr-1"
                                    >*</span
                                ></label
                            >
                            <input
                                type="text"
                                class="border border-gray-300 dark:bg-black text-sm rounded-md focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full px-3 py-[0.65rem] mt-2"
                                placeholder="Product name "
                                v-model="item.name"
                                required
                            />
                        </div>
                        <!-- photo -->
                        <div
                            class="col-span-2 lg:col-span-1 flex justify-center lg:justify-start order-1 lg:order-2"
                        >
                            <div class="w-44 flex justify-center items-center">
                                <akaunting-dropzone-file-upload
                                    ref="dropzoneWizard"
                                    class="form-file dropzone-column"
                                    style="height: 8.2rem"
                                    preview-classes="single"
                                    v-model="item.picture"
                                >
                                </akaunting-dropzone-file-upload>
                            </div>
                        </div>
                        <!-- Sales price -->
                        <div class="col-span-2 lg:col-span-1 order-3">
                            <label
                                for="sale_price"
                                class="block text-start capitalize mb-1 text-sm font-medium text-schemePrimary-black dark:text-white"
                            >
                                Sales price
                                <span class="text-red ltr:ml-1 rtl:mr-1"
                                    >*</span
                                ></label
                            >
                            <input
                                type="number"
                                class="border border-gray-300 dark:bg-black text-sm rounded-md focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full px-3 py-[0.65rem] mt-2"
                                placeholder="Sales price"
                                v-model.number="item.sale_price"
                                required
                            />
                        </div>
                        <!-- Purchase price -->
                        <div class="col-span-2 lg:col-span-1 order-4">
                            <label
                                for="name"
                                class="block text-start capitalize mb-1 text-sm font-medium text-schemePrimary-black dark:text-white"
                            >
                                Purchase price
                                <span class="text-red ltr:ml-1 rtl:mr-1"
                                    >*</span
                                ></label
                            >
                            <input
                                type="number"
                                class="border border-gray-300 dark:bg-black text-sm rounded-md focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full px-3 py-[0.65rem] mt-2"
                                placeholder="Purchase price"
                                v-model.number="item.purchase_price"
                                required
                            />
                        </div>
                        <!-- Category -->
                        <div class="col-span-2 lg:col-span-1 order-5">
                            <label
                                for="Category"
                                class="block text-start capitalize mb-1 text-sm font-medium text-schemePrimary-black dark:text-white"
                            >
                                Category
                                <span class="text-red ltr:ml-1 rtl:mr-1"
                                    >*</span
                                ></label
                            >
                            <akaunting-select
                                icon=""
                                title=""
                                placeholder="select category *"
                                name="category_id"
                                :options="item_categories"
                                :disabled="Object.keys(categories).length == 1"
                                no-data-text="general.no_data"
                                :sort-options="false"
                                option_sortable="key"
                                no-matching-data-text="general.no_matching_data"
                                @change="changeCategory"
                            ></akaunting-select>
                        </div>
                        <!-- Tax -->
                        <div class="col-span-2 lg:col-span-1 order-6">
                            <label
                                for="Tax"
                                class="block text-start capitalize mb-1 text-sm font-medium text-schemePrimary-black dark:text-white"
                            >
                                Tax
                            </label>
                            <akaunting-select
                                icon=""
                                title=""
                                multiple
                                placeholder="select Tax"
                                name="location_id"
                                :options="item_taxes"
                                :disabled="Object.keys(item_taxes).length == 1"
                                no-data-text="general.no_data"
                                :sort-options="false"
                                option_sortable="key"
                                no-matching-data-text="general.no_matching_data"
                                @change="changetaxes"
                            ></akaunting-select>
                        </div>
                        <!-- Description -->
                        <div class="col-span-2 order-7">
                            <label
                                for="Description"
                                class="block text-start capitalize mb-1 text-sm font-medium text-schemePrimary-black dark:text-white"
                            >
                                Description
                                <span class="text-red ltr:ml-1 rtl:mr-1"
                                    >*</span
                                ></label
                            >
                            <textarea
                                id="Description"
                                rows="4"
                                class="block p-1 w-full text-sm dark:bg-black rounded-md border border-gray-300 focus:ring-schemePrimary-blue focus:border-schemePrimary-blue mt-1"
                                placeholder="Description"
                                v-model="item.description"
                            ></textarea>
                        </div>
                        <div
                            class="col-span-2 grid grid-cols-1 lg:grid-cols-3 gap-2 order-8"
                        >
                            <!-- SKU -->
                            <div>
                                <label
                                    for="SKU"
                                    class="block text-start capitalize mb-1 text-sm font-medium text-schemePrimary-black dark:text-white"
                                >
                                    SKU
                                    <span class="text-red ltr:ml-1 rtl:mr-1"
                                        >*</span
                                    ></label
                                >
                                <input
                                    type="text"
                                    class="border border-gray-300 dark:bg-black text-sm rounded-md focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full px-3 py-[0.65rem] mt-2"
                                    placeholder="SKU"
                                    v-model="item.sku"
                                    required
                                />
                            </div>
                            <!-- barcode -->
                            <div>
                                <label
                                    for="barcode"
                                    class="block text-start capitalize mb-1 text-sm font-medium text-schemePrimary-black dark:text-white"
                                >
                                    barcode
                                    <span class="text-red ltr:ml-1 rtl:mr-1"
                                        >*</span
                                    ></label
                                >
                                <input
                                    type="text"
                                    class="border border-gray-300 dark:bg-black text-sm rounded-md focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full px-3 py-[0.65rem] mt-2"
                                    placeholder="barcode"
                                    v-model="item.barcode"
                                    required
                                />
                            </div>
                            <!-- unit -->
                            <div>
                                <label
                                    for="unit"
                                    class="block text-start capitalize mb-1 text-sm font-medium text-schemePrimary-black dark:text-white"
                                >
                                    unit
                                    <span class="text-red ltr:ml-1 rtl:mr-1"
                                        >*</span
                                    >
                                </label>
                                <akaunting-select
                                    icon=""
                                    title=""
                                    placeholder="select unit *"
                                    name="item_units"
                                    :options="item_units"
                                    :disabled="
                                        Object.keys(item_units).length == 1
                                    "
                                    no-data-text="general.no_data"
                                    :sort-options="false"
                                    option_sortable="key"
                                    no-matching-data-text="general.no_matching_data"
                                    @change="changeUnit"
                                ></akaunting-select>
                            </div>
                        </div>

                        <!-- Warehouse -->
                        <div
                            v-for="(warehouse, index) in item.items"
                            :key="index"
                            class="col-span-2 grid grid-cols-2 lg:grid-cols-3 gap-2 order-9"
                        >
                            <div class="col-span-2 lg:col-span-1">
                                <div class="flex justify-between">
                                    <label
                                        for="Warehouse"
                                        class="block text-start capitalize mb-1 text-sm font-medium text-schemePrimary-black dark:text-white"
                                    >
                                        Warehouse
                                        <span class="text-red ltr:ml-1 rtl:mr-1"
                                            >*</span
                                        ></label
                                    >
                                    <span class="text-xs">
                                        <input
                                            type="radio"
                                            v-model="
                                                warehouse.default_warehouse
                                            "
                                            value="1"
                                            name="Warehouse"
                                        />
                                        Set as Default
                                    </span>
                                </div>
                                <akaunting-select
                                    icon=""
                                    title=""
                                    placeholder="select Warehouse"
                                    name="item_units"
                                    :options="locations"
                                    :disabled="
                                        Object.keys(locations).length == 1
                                    "
                                    no-data-text="general.no_data"
                                    :sort-options="false"
                                    option_sortable="key"
                                    no-matching-data-text="general.no_matching_data"
                                    @change="
                                        (id) => {
                                            item.items[index].warehouse_id = id;
                                        }
                                    "
                                ></akaunting-select>
                            </div>
                            <!-- Sales price -->
                            <div class="lg:col-span-1">
                                <label
                                    for="Opening_stock"
                                    class="block text-start capitalize mb-1 text-sm font-medium text-schemePrimary-black dark:text-white"
                                >
                                    Opening stock
                                    <span class="text-red ltr:ml-1 rtl:mr-1"
                                        >*</span
                                    ></label
                                >
                                <input
                                    type="number"
                                    class="border border-gray-300 dark:bg-black text-sm rounded-md focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full px-3 py-[0.65rem] mt-2"
                                    placeholder="Opening stock"
                                    v-model.number="
                                        item.items[index].opening_stock
                                    "
                                    required
                                />
                            </div>
                            <!-- Reorder level -->
                            <div class="lg:col-span-1">
                                <label
                                    for="name"
                                    class="block text-start capitalize mb-1 text-sm font-medium text-schemePrimary-black dark:text-white"
                                >
                                    Reorder level
                                </label>
                                <input
                                    type="number"
                                    class="border border-gray-300 dark:bg-black text-sm rounded-md focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full px-3 py-[0.65rem] mt-2"
                                    placeholder="Reorder level"
                                    v-model.number="
                                        item.items[index].reorder_level
                                    "
                                />
                            </div>
                        </div>
                        <div
                            @click="addWarehouse()"
                            class="col-span-2 bg-slate-100 cursor-pointer flex justify-center items-center gap-2 h-10 order-11"
                        >
                            <svg
                                class="h-6 w-6"
                                data-slot="icon"
                                fill="none"
                                stroke-width="1.5"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 4.5v15m7.5-7.5h-15"
                                ></path>
                            </svg>
                            <span> Add warehouse </span>
                        </div>
                    </form>
                    <div class="w-full flex justify-center gap-4 mb-4">
                        <button
                            type="button"
                            @click="closeModal()"
                            class="w-full inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-schemePrimary-blue hover:text-white hover:bg-schemePrimary-blue dark:border-white dark:text-white rounded-md"
                        >
                            {{
                                translations.cancel
                                    ? translations.cancel
                                    : "cancel"
                            }}
                        </button>
                        <button
                            type="button"
                            :disabled="CreateLoading"
                            @click="addProduct()"
                            class="inline-flex w-full capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-white bg-schemePrimary-blue dark:border-white dark:text-white rounded-md"
                        >
                            <span v-if="!CreateLoading"> Add Product </span>
                            <!-- Loader -->
                            <div
                                v-if="CreateLoading"
                                class="m-auto inline-flex justify-center"
                                role="status"
                            >
                                <svg
                                    class="inline mr-2 w-6 h-6 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                                    viewBox="0 0 100 101"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                        fill="currentColor"
                                    />
                                    <path
                                        d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                        fill="currentFill"
                                    />
                                </svg>
                                <span class="sr-only">Loading...</span>
                            </div>
                            <!-- Loader Ends -->
                        </button>
                    </div>
                </div>
            </div>
        </Modal>
    </div>
</template>
<script>
import Modal from "./../partials/ModalComponent";
import AkauntingSelect from "./../../../../components/AkauntingSelect";
import AkauntingDropzoneFileUpload from "./../../../../components/AkauntingDropzoneFileUpload";
import Global from "./../../mixins/global";
import { mapActions } from "vuex";
import toastNotify from "../../../../mixins/notification.js";
export default {
    mixins: [Global],
    props: {
        translations: {
            type: Object,
            default: () => {
                return {};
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
        locations: {
            type: Object,
            default: function () {
                return {};
            },
        },
    },
    components: {
        Modal,
        AkauntingSelect,
        AkauntingDropzoneFileUpload,
    },
    data() {
        return {
            item: {
                name: "",
                category_id: null,
                tax_ids: [],
                sale_price: null,
                purchase_price: null,
                description: "",
                picture: null,
                sku: "",
                barcode: "",
                unit: null,
                items: [
                    {
                        warehouse_id: null,
                        opening_stock: 0,
                        reorder_level: 0,
                        default_warehouse: 1,
                    },
                ],
            },
            CreateLoading: false,
            image: null,
        };
    },
    created() {},
    methods: {
        ...mapActions(["CreateItem"]),
        closeModal() {
            this.$emit("closeAddItem", false);
        },
        changeCategory(Category) {
            this.item.category_id = Category;
        },
        changetaxes(taxs) {
            this.item.tax_ids = taxs;
        },
        changeUnit(unit) {
            this.item.unit = unit;
        },

        addWarehouse() {
            this.item.items.push({
                warehouse_id: null,
                opening_stock: 0,
                reorder_level: 0,
                default_warehouse: 0,
            });
        },
        addProduct() {
            this.CreateLoading = true;
            this.CreateItem(this.item)
                .then(() => {
                    this.CreateLoading = false;
                    toastNotify("Product Created Successfully!", "success");
                    this.$emit("closeAddItem", false);
                })
                .catch((error) => {
                    this.CreateLoading = false;
                    if (
                        error.response &&
                        error.response.data &&
                        error.response.data.errors
                    ) {
                        const errorMessages = Object.values(
                            error.response.data.errors
                        )
                            .flat()
                            .join("<br>");
                        toastNotify(errorMessages, "error");
                    } else {
                        toastNotify("Something went wrong", "error");
                    }
                });
        },
    },
};
</script>
