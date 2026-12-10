<template>
    <div>
        <div class="w-full px-2 mx-auto">
            <!--Card-->
            <div
                id="recipients"
                class="p-8 mt-6 bg-white rounded shadow lg:mt-0"
            >
                <!-- title -->
                <div class="flex justify-between">
                    <h1 class="mb-4 font-bold text-schemePrimary-blue">
                        Cash Registers
                    </h1>
                    <button class="mb-4 font-bold text-schemePrimary-blue" @click="exportCsv">
                            Export CSV
                    </button>
                </div>
                <!-- table -->

                <div class="relative w-full overflow-x-auto">
                    <table class="w-full text-sm text-left" id="vendor_table">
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
                                            header == 'Status'
                                                ? ' justify-end'
                                                : '',
                                        ]"
                                        class="flex items-center"
                                    >
                                        {{ header }}
                                        <span
                                            v-if="
                                                header != 'Status' &&
                                                header != 'Location' &&
                                                header != 'Category'
                                            "
                                            @click="sortDataBy(values, header)"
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
                                v-for="(value, index) in cash_register_table"
                                :key="index"
                                class="bg-white border-b cursor-pointer dark:bg-gray-800 dark:border-gray-700"
                            >
                                <td
                                    scope="row"
                                    class="px-6 py-4 font-medium text-black whitespace-nowrap dark:text-white"
                                >
                                    <span
                                        :class="indexColor()"
                                        class="p-2 mr-2 rounded-md"
                                    >
                                        {{
                                            (
                                                "000" + (index + 1).toString()
                                            ).substr(-3)
                                        }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">{{ value.company_name ? value.company_name : '---' }}</td>
                                <td class="px-6 py-4">{{ "OLD TOWN" }}</td>
                                <td class="px-6 py-4">{{ value.user_name ? value.user_name : '---' }}</td>
                                <td class="px-6 py-4"> <CurrencySymbol size="sm" class="mr-1"/>{{ value.total ? value.total : '---' }}</td>
                                <td class="px-6 py-4 whitespace-pre-wrap">{{ value.start_date ? value.start_date : '---' }}</td>
                                <td class="px-6 py-4 whitespace-pre-wrap">{{ value.end_date ? value.end_date : '---' }}</td>

                                <td class="px-6 py-4 text-right">
                                    <span
                                        :class="[
                                            value.status == 'open'
                                                ? 'bg-green-100  text-schemeSecondary-green dark:bg-green-900 dark:text-green-300'
                                                : 'bg-red-100 text-red  dark:bg-red-900 dark:text-red-300',
                                        ]"
                                        class="p-2 mr-2 text-xs font-semibold rounded-md"
                                    >
                                        {{ value.status }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <!--/Card-->
        </div>
    </div>
</template>

<script>
import CurrencySymbol from "../../components/elements/CurrencySymbol.vue";
export default {
    name: "RegistersTable",
    components: {
    CurrencySymbol
    },
    props:{
        cash_register_table: {
            type: Object | Array,
            default() {
                return [];
            },
        }
    },
    data() {
        return {
            sortby: "",
            headers: [
                "Tenant",
                "Location",
                "User Name",
                "Total",
                "Start Date",
                "End Date",
                "Status",
                // "Status",
            ],
            values: [
                {
                    id: '1',
                    Tenant: "Tim Hortons",
                    Location: "Riyadh",
                    Category: "Beverages",
                    Sales: 9448,
                    UPT: "2",
                    Invoices: 265,
                    ASP: "2",
                    Status: "Active",
                },
                {
                    id: '2',
                    Tenant: "Manuel",
                    Location: "Riyadh",
                    Category: "Supermarkets",
                    Sales: 2651,
                    UPT: "2",
                    Invoices: 33,
                    ASP: "2",
                    Status: "Inactive",
                },
                {
                    id: '3',
                    Tenant: "Costa Coffee",
                    Location: "Jeddah",
                    Category: "Coffe",
                    Sales: 5118,
                    UPT: "2",
                    Invoices: 2651,
                    ASP: "2",
                    Status: "Active",
                },
                {
                    id: '4',
                    Tenant: "Zara",
                    Location: "Riyadh",
                    Category: "Clothes",
                    Sales: 647,
                    UPT: "2",
                    Invoices: 516,
                    ASP: "2",
                    Status: "Inactive",
                },
                {
                    id: '5',
                    Tenant: "Costa Coffee",
                    Location: "Jeddah",
                    Category: "Coffe",
                    Sales: 616,
                    UPT: "2",
                    Invoices: 616,
                    ASP: "2",
                    Status: "Active",
                },
                {
                    id: '6',
                    Tenant: "Zara",
                    Location: "Dammam",
                    Category: "Clothes",
                    Sales: 647,
                    UPT: "2",
                    Invoices: 647,
                    ASP: "2",
                    Status: "Inactive",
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
        routerLinkToDetails(id , warehouse_id){
            this.$router.push({ path: `/kpi/tenants/details/${id}/${warehouse_id}` });
        },
        sortDataBy(data, byKey) {
            let sortedData;
            switch (byKey) {
                case "Tenant":
                    sortedData = data.sort(function (a, b) {
                        let x = a.Tenant.toLowerCase();
                        let y = b.Tenant.toLowerCase();
                        if (x > y) {
                            return 1;
                        }
                        if (x < y) {
                            return -1;
                        }
                        return 0;
                    });
                    break;
                case "UPT":
                    sortedData = data.sort(function (a, b) {
                        let x = a.UPT.toLowerCase();
                        let y = b.UPT.toLowerCase();
                        if (x > y) {
                            return 1;
                        }
                        if (x < y) {
                            return -1;
                        }
                        return 0;
                    });
                    break;
                case "ASP":
                    sortedData = data.sort(function (a, b) {
                        let x = a.UPT.toLowerCase();
                        let y = b.UPT.toLowerCase();
                        if (x > y) {
                            return 1;
                        }
                        if (x < y) {
                            return -1;
                        }
                        return 0;
                    });
                    break;
                case "Sales":
                    sortedData = data.sort(function (a, b) {
                        return a.Sales - b.Sales;
                    });
                    break;
                    case "Invoices":
                    sortedData = data.sort(function (a, b) {
                        return a.Invoices - b.Invoices;
                    });
                    break;
                default:
                    return 0;
            }
            this.values = sortedData;
        },
        exportCsv() {
            const csv = [];
            const table = document.querySelector("#vendor_table");
            const headerCells = table.querySelectorAll("#vendor_table thead th");
            const headerRowText = Array.from(headerCells).map((cell) => `"${cell.innerText}"`);
            csv.push(headerRowText.join(","));

            const rows = table.querySelectorAll("#vendor_table tbody tr");
            for (const row of rows) {
                const cells = row.querySelectorAll("td");
                const rowText = Array.from(cells).map((cell) => {
                    const cellValue = cell.innerText;
                    // Wrap cell value in double quotes if it contains commas or decimals
                    return /\d[\d,.]*\.\d/.test(cellValue) ? `"${cellValue}"` : `"${cellValue}"`; // Added quotes for all cells
                });
                csv.push(rowText.join(","));
            }

            // Add UTF-8 BOM to the CSV to ensure proper encoding
            const csvContent = "\uFEFF" + csv.join("\n"); // "\uFEFF" is the BOM for UTF-8
            const encodedUri = "data:text/csv;charset=utf-8," + encodeURIComponent(csvContent); // Use encodeURIComponent for proper encoding
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "data.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    },
};
</script>

<style lang="scss" scoped>
th {
    color: #809fb8;
}
</style>
