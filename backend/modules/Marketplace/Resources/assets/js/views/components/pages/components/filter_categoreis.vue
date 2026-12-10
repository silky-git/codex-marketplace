<template>
    <div>
        <div
        class="container site_shadow w-full py-7 bg-white grid grid-cols-8 rounded"
    >
        <div
            class="flex pl-7 justify-start items-center text-lg font-bold"
        >
            <span>Vendor</span>
        </div>

        <div class="col-span-6 grid grid-cols-3">
            <div class="mx-2">
                <select
                    id="countries"
                    class="bg-white border main_border_color text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                >
                    <option selected>Country</option>
                </select>
            </div>
            <div class="mx-2">
                <select
                    id="countries"
                    class="bg-white border main_border_color text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                >
                    <option selected>City</option>
                </select>
            </div>
            <div class="mx-2">
                <select
                    id="countries"
                    class="bg-white border main_border_color text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                >
                    <option selected>Vendor</option>
                </select>
            </div>
        </div>

        <div class="pl-1 pr-7 w-full">
            <button
                type="submit"
                class="p-2.5 ml-2 w-full text-sm font-medium text-white main_color_bg rounded border main_border_color focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
            >
                Search
            </button>
        </div>
    </div>
    </div>
</template>
<script>
export default {
    name: "filter_categoreis",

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

    },
    mounted() {
        this.getQueryVariable();

    },
    watch: {

    },
};
</script>
