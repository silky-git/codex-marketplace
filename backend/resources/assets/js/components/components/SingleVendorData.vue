<template>
    <div>
        <div class="w-full mx-auto px-2">
            <!--Card-->
            <div
                id="recipients"
                class="p-8 mt-6 lg:mt-0 rounded shadow bg-white"
            >
                <!-- title -->
                <h1 class="text-schemePrimary-blue font-bold mb-4">
                    {{ vendorName ? vendorName : "Store" }} Orders
                </h1>
                <!-- table -->

                <div class="relative overflow-x-auto w-full">
                    <table class="w-full text-sm text-left">
                        <thead
                            class="text-xs text-gray-700 uppercase bg-white dark:bg-gray-700 dark:text-gray-400"
                        >
                            <tr>
                                <th scope="col" class="px-6 py-3">
                                    <svg
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg"
                                        aria-hidden="true"
                                        class="w-6 h-6"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5l-3.9 19.5m-2.1-19.5l-3.9 19.5"
                                        ></path>
                                    </svg>
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3"
                                    v-for="(header, index) in headers"
                                    :key="index"
                                >
                                    <div
                                        :class="[
                                            header == 'Invoice'
                                                ? ' justify-end'
                                                : '',
                                        ]"
                                        class="flex items-center"
                                    >
                                        {{ header }}
                                        <span
                                            v-if="
                                                header != 'Date' &&
                                                header != 'Time' &&
                                                header != 'Invoice'
                                            "
                                            ><svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-3 h-3 ml-1"
                                                aria-hidden="true"
                                                fill="currentColor"
                                                viewBox="0 0 320 512"
                                            >
                                                <path
                                                    d="M27.66 224h264.7c24.6 0 36.89-29.78 19.54-47.12l-132.3-136.8c-5.406-5.406-12.47-8.107-19.53-8.107c-7.055 0-14.09 2.701-19.45 8.107L8.119 176.9C-9.229 194.2 3.055 224 27.66 224zM292.3 288H27.66c-24.6 0-36.89 29.77-19.54 47.12l132.5 136.8C145.9 477.3 152.1 480 160 480c7.053 0 14.12-2.703 19.53-8.109l132.3-136.8C329.2 317.8 316.9 288 292.3 288z"
                                                /></svg>
                                        </span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <!-- table body -->
                        <tbody>
                            <tr
                                v-for="(value, index) in vendor"
                                :key="index"
                                class="bg-white border-b dark:bg-gray-800 dark:border-gray-700"
                            >
                                <td
                                    scope="row"
                                    class="px-6 py-4 font-medium text-black whitespace-nowrap dark:text-white"
                                >
                                    <span
                                        :class="indexColor()"
                                        class="mr-2 p-2 rounded-md"
                                    >
                                        {{
                                            (
                                                "000" + (index + 1).toString()
                                            ).substr(-3)
                                        }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">{{ value.order_number }}</td>
                                <td class="px-6 py-4">{{ value.date }}</td>
                                <td class="px-6 py-4">{{ value.time }}</td>
                                <td class="px-6 py-4">{{ value.total_sales }}</td>
                                <td class="px-6 py-4 text-right">
                                    <span
                                    @click="openInvoice=true; invoiceId=value.id" 
                                        class="bg-indigo-100 text-indigo-800 text-xs font-semibold mr-2 p-2 rounded-md cursor-pointer"
                                    >
                                        View
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <!--/Card-->
            <Invoice
            v-if="openInvoice"
            @closeInvoice="(value) => (this.openInvoice = value)"
            :id="invoiceId"
            />
        </div>
    </div>
</template>

<script>
import Invoice from './Invoice.vue'
export default {
    name: "VendorsDataTable",
    components:{
        Invoice,
    },
    props: {
        vendor: {
            type: Array,
            default() {
                return [];
            },
        },
    },
    data() {
        return {
            openInvoice: false ,
            headers: ["Order no.", "Date", "Time", "Price", "Invoice"],
            values: [
                {
                    OrderNo: "15148",
                    Date: "12/12/2012",
                    Time: "21:53:02",
                    Price: 55856,
                },
                {
                    OrderNo: "4849",
                    Date: "12/12/2012",
                    Time: "21:53:02",
                    Price: 67956,
                },
                {
                    OrderNo: "9948",
                    Date: "12/12/2012",
                    Time: "21:53:02",
                    Price: 468,
                },
                {
                    OrderNo: "84884",
                    Date: "12/12/2012",
                    Time: "21:53:02",
                    Price: 9448,
                },
            ],
            indexes: [
                "bg-blue-100 text-blue-800",
                "bg-gray-100 text-gray-800",
                "bg-red-100 text-red-800",
                "bg-green-100 text-green-800",
                "bg-yellow-100 text-yellow-800",
                "bg-indigo-100 text-indigo-800",
                "bg-purple-100 text-purple-800",
                "bg-pink-100 text-pink-800",
            ],
            invoiceId: "",
            vendorName: "", // Temporary to avoid console errors
        };
    },
    computed: {},
    mounted() {},

    methods: {
        indexColor() {
            return this.indexes[
                Math.floor(Math.random() * this.indexes.length)
            ];
        },
    },
};
</script>

<style lang="scss" scoped>
th {
    color: #809fb8;
}
</style>
