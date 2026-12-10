<template>
    <div v-if="!is_loading" class="w-full p-4">
        <apexchart type="pie" :options="chartOptions" :series="chartSeries" />
    </div>
</template>

<script>
import VueApexCharts from "vue-apexcharts";

export default {
    name: "PieChart",
    components: {
        apexchart: VueApexCharts,
    },
    props: {
        series: {
            type: Array,
            required: false,
        },
        is_loading: {
            type: Boolean,
            default: false,
        },
    },
    data() {
        return {
            chartSeries: this.series.map((item) => item.y) || [],
            chartOptions: {
                chart: {
                    width: 350,
                    height: 350,
                    type: "pie",
                },
                title: {
                    text: "Number of Shifts by Status",
                    align: "left",
                    offsetY: -6,
                    style: {
                    fontSize: '20px',
                    fontWeight: '500',
                    color: '#343434',
                  },
                    },
                labels: this.series.map((item) => item.x) || [],
                colors: ['#3347AB', '#6677C9'],
                responsive: [
                    {
                        breakpoint: 480,
                        options: {
                            chart: {
                                width: 200,
                            },
                            legend: {
                                position: "bottom",
                            },
                        },
                    },
                ],
            },
            mounted() {
                //get y values from series , if empty set to []
            },
        };
    },
};
</script>
