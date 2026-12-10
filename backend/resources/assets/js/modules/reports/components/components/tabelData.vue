<template>
    <div>
        <div class="relative overflow-x-auto w-full rounded-t-md">
            <table
                class="w-full text-sm text-start rounded-t-md"
                id="vendor_table"
            >
                <thead>
                    <tr class="uppercase bg-schemePrimary-blue text-white">
                        <th
                            scope="col"
                            class="px-6 py-3"
                            v-for="(header, index) in headers"
                            :key="index"
                        >
                            <div class="flex items-center">
                                {{ header.title }}
                            </div>
                        </th>
                    </tr>
                </thead>
                <!-- table body -->
                <tbody>
                    <tr
                        v-for="(item, index) in values"
                        :key="index"
                        class="bg-white even:bg-gray-50 border-b dark:bg-gray-800 dark:border-gray-700 cursor-pointer"
                    >
                        <td
                            class="px-6 py-4"
                            v-for="(header, hIndex) in headers"
                            :key="hIndex"
                        >
                            {{ item[header.value] }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>
export default {
    name: "Accounting2Tabel",
    props: ["headers", "values"],
    data() {
        return {

        };
    },
    mounted() {

    },
};
</script>
