<template>
    <div id="chart">
        <apexchart
            type="pie"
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
            series: [25, 15, 44, 55, 41, 17],
            chartOptions: {
                chart: {
                    width: "100%",
                    type: "pie",
                },
                labels: [
                    "Monday",
                    "Tuesday",
                    "Wednesday",
                    "Thursday",
                    "Friday",
                    "Saturday",
                ],
                theme: {
                    monochrome: {
                        enabled: true,
                    },
                },
                plotOptions: {
                    pie: {
                        dataLabels: {
                            offset: -5,
                        },
                    },
                },
                title: {
                    text: "Monochrome Pie",
                },
                dataLabels: {
                    formatter(val, opts) {
                        const name = opts.w.globals.labels[opts.seriesIndex];
                        return [name, val.toFixed(1) + "%"];
                    },
                },
                legend: {
                    show: false,
                },
            },
        };
    },
    mounted() {
        // this.ready = false;
        // this.chartOptions.xaxis.categories = this.chartData.categories;
        // this.series[0].data = this.chartData.series;
        // setTimeout(() => {
        //     this.ready = true;
        // }, 1000);
    },
};
</script>
