<template>
    <div>
        <apexchart
            type="line"
            height="380"
            :options="chartOptions"
            :series="invoice_numbers"
        ></apexchart>
    </div>
</template>

<script>
import VueApexCharts from "vue-apexcharts";
export default {
    name: "lineChart",
    props: {
        invoice_numbers: {
            type: Array,
            default() {
                return [];
            },
        },
        categories: {
            type: Array,
            default() {
                return [];
            },
        },
    },
    data() {
        return {
            series: [
                {
                    name: "Store name",
                    data: [59, 95, 35, 150, 84, 15, 150, 100, 99],
                    color: "#FF3A29",
                },
                {
                    name: "Store name",
                    data: [100, 41, 35, 100, 10, 62, 30, 200, 148],
                    color: "#4339F2",
                },
                {
                    name: "Store name",
                    data: [20, 51, 200, 41, 30, 87, 200, 30, 150],
                    color: "#34B53A",
                },
            ],
            chartOptions: {
                chart: {
                    height: 200,
                    type: "line",
                    zoom: {
                        enabled: false,
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    curve: "smooth",
                    width: 4,
                },
                title: {
                    text: "Top 10 Stores Invoices Numbers",
                    offsetX: 0,
                    style: {
                        fontSize: "20px",
                        fontWeight: "500",
                        color: "#343434",
                    },
                },
                grid: {
                    row: {
                        colors: ["#f3f3f3", "transparent"], // takes an array which will be repeated on columns
                        opacity: 0.5,
                    },
                },
                xaxis: {
                    categories: this.categories,
                    title: {
                        text: "Months",
                        offsetX: -10,
                    },
                },
                yaxis: {
                    title: {
                        text: "Number of Invoices",
                    },
                    show: true,
                    labels: {
                        show: true,
                    },
                    axisBorder: {
                        show: true,
                    },
                    axisTicks: {
                        show: true,
                    },
                    labels: {
                        formatter: function (val) {
                            return val.toFixed(0);
                        },
                    },
                },
            },
        };
    },

    mounted() {},

    methods: {},
};
</script>

<style lang="scss" scoped></style>
