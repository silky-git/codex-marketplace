<template>
    <div>
        <div
            class="w-full py-7 text-4xl font-bold flex justify-center items-center"
        >
            <h1>Filter</h1>
        </div>
        <div
            class="container site_shadow w-full py-7 bg-white grid grid-cols-8 rounded"
        >
            <div class="flex pl-7 justify-start items-center text-lg font-bold">
                <span>Filter by</span>
            </div>

            <div class="col-span-6 grid grid-cols-3">
                <div class="mx-2">
                    <select
                        id="vendors"
                        name="company_id"
                        placeholder="Vendors"
                        v-model="vendor_id"
                        class="bg-white border main_border_color text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    >
                    <option class="text-gray-400" value="" disabled selected>Vendors</option>
                        <option
                            v-for="item in getVendors"
                            :key="item.id"
                            :value="item.id"
                        >
                            {{ item.name }}
                        </option>
                    </select>
                </div>
                <div class="mx-2">
                    <select
                        id="Categories"
                        placeholder="Categories"
                        name="marketplace_category_id"
                        v-model="category_id"
                        @change="sub, fetch_SubCategories(category_id)"
                        class="bg-white border main_border_color text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    >
                    <option class="text-gray-400" value="" disabled selected>Categories</option>
                        <option
                            v-for="item in getCategories"
                            :key="item.id"
                            :value="item.id"
                        >
                            {{ item.name }}
                        </option>
                    </select>
                </div>
                <div class="mx-2">
                    <select
                        id="subCategories"
                        v-model="subCategory_id"
                        placeholder="subCategories"
                        class="bg-white border main_border_color text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    >
                    <option class="text-gray-400" value="" disabled selected>Sub Categories</option>
                        <option
                            v-for="item in getSubCategories"
                            :key="item.id"
                            :value="item.id"
                        >
                            {{ item.name }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="pl-1 pr-7 w-full">
                <button
                    type="submit"
                    @click="goToSearch(vendor_id , subCategory_id)"
                    class="p-2.5 ml-2 w-full invisible sm:visible  text-sm font-medium text-white main_color_bg rounded border main_border_color focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                >
                    Search
                </button>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "filterProduct",

    data() {
        return {
            discount: "",
            url: "",
            Product_Name: "",
            Vendor_Name: "",
            Price: 0,
            baseurl: "",
            getVendors: [],

            getCategories: [],
            getSubCategories: [],
            vendor_id: "",
            category_id: "",
            subCategory_id: "",
            disabled: true,
        };
    },
    computed: {
        sub() {
            if (this.category_id != "Parent Category") {
                this.disabled = false;
            }
        },
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        goToSearch(vendor_id, subCategory_id) {
            window.location.href =
                this.baseurl + `search?company_id=${vendor_id}&marketplace_category_id=${subCategory_id}`;
        },
        fetch_Vendors() {
            axios.get(`${this.baseurl}vendors`).then((response) => {
                this.getVendors = response.data.data;
            });
        },
        fetch_Categories() {
            axios.get(`${this.baseurl}categories`).then((response) => {
                this.getCategories = response.data.data;
            });
        },
        fetch_SubCategories(parentCategoryId) {
            axios
                .get(`${this.baseurl}subcategories/${parentCategoryId}`)
                .then((response) => {
                    this.getSubCategories = response.data.data;
                });
        },
    },
    mounted() {
        this.getQueryVariable();
        this.fetch_Categories();
        this.fetch_Vendors();
    },
    watch: {
        category_id(newQuestion) {
            if (newQuestion != "") {
                this.disabled = true;
            }
        },
    },
};
</script>
