<template>
    <div>
        <vue-excel-xlsx
            :data="values"
            :columns="columns"
            :file-name="'ReportSummary'"
            :file-type="'xlsx'"
            :sheet-name="'sheetname'"
            class="px-4 py-2 h-full text-white bg-schemeSecondary-green rounded-md whitespace-nowrap w-fit"
        >
            Export Report
        </vue-excel-xlsx>
    </div>
</template>

<script>
export default {
    name: "Accounting2ExportToExcel",
    props: ["headers", "values"],
    data() {
        return {
            columns: [],
        };
    },

    mounted() {
        this.columns = this.headers.map((header) => {
            return {
                label: header.title,
                field: header.value,
            };
        });
    },

    methods: {},
};
</script>

<style lang="scss" scoped></style>
