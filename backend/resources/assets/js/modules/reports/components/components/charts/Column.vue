<template>
    <div v-if="ready">
        <apexchart
            type="bar"
            height="350"
            :options="chartOptions"
            :series="series"
        ></apexchart>
    </div>
</template>

<script>
import VueApexCharts from "vue-apexcharts";
export default {
    name: "Bar",
    props: ["chartData"],
    components: {
        apexchart: VueApexCharts,
    },
    data() {
        return {
            ready: true,
            series: [
                {
                    name: "Inflation",
                    data: [],
                },
            ],
            chartOptions: {
                chart: {
                    height: 350,
                    type: "bar",
                },
                plotOptions: {
                    bar: {
                        borderRadius: 10,
                        dataLabels: {
                            position: "top", // top, center, bottom
                        },
                    },
                },
                dataLabels: {
                    enabled: true,
                    formatter: function (val) {
                        return Number(val).toFixed(2);
                    },
                    style: {
                        fontSize: "12px",
                        colors: ["#304758"],
                        marginTop: "-20px",
                    },
                },

                xaxis: {
                    categories: [],
                    position: "bottom",
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false,
                    },
                    crosshairs: {
                        fill: {
                            type: "gradient",
                            gradient: {
                                colorFrom: "#D8E3F0",
                                colorTo: "#BED1E6",
                                stops: [0, 100],
                                opacityFrom: 0.4,
                                opacityTo: 0.5,
                            },
                        },
                    },
                    tooltip: {
                        enabled: true,
                    },
                },
            },
        };
    },
    mounted() {
        this.ready = false;
        this.chartOptions.xaxis.categories = this.chartData.categories;
        this.series[0].data = this.chartData.series;
        setTimeout(() => {
            this.ready = true;
        }, 1000);
    },
};
</script>
