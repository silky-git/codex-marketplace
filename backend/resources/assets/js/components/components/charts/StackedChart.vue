
<template>
    <div v-if="!is_loading">
        <!-- Custom Legend -->
        <div class="mb-4 space-y-1">
  <div
    v-for="(item, index) in series.series"
    :key="index"
    class="flex items-center space-x-2 text-sm cursor-pointer"
    @click="toggleSeries(index)"
  >
    <span
      class="inline-block w-3 h-3 rounded"
      :style="{ backgroundColor: chartOptions.colors[index % chartOptions.colors.length] }"
    ></span>
    <span class="break-all" :title="item.name">
      {{ item.name.length > 50 ? item.name.substring(0, 50) + '...' : item.name }}
    </span>
  </div>
</div>

        <apexchart
           ref="chart"
            type="bar"
            height="350"
            :options="chartOptions"
            :series="localSeries"
        ></apexchart>
</div>
</template>

<script>
import VueApexCharts from "vue-apexcharts";
export default {
    name: "StackedChart",
    props: {
        series: {
            type: Array,
            default() {
                return [];
            },
        },
        title: {
            type: String,
            default: "",
        },
        start_from: {
            type: String,
            default: "",
        },
        end_to: {
            type: String,
            default: "",
        },
        is_loading: {
            type: Boolean,
            default: false,
        },
    },
    data() {
        return {
            localSeries: this.series,
            chartOptions: {
                chart: {
                    type: "bar",
                    height: 350,
                    stacked: true,
                    toolbar: {
                        show: true,
                        tools: {
                            download: false,
                        },
                    },
                    offsetX: -10,
                },
                colors: ['#3347AB', '#3ECDA7', '#788DFD', '#6677C9', '#6DDABD'],

                plotOptions: {
                    bar: {
                        horizontal: true,
                        dataLabels: {
                            total: {
                                enabled: true,
                                offsetX: -40,
                                offsetY: -40,
                                style: {
                                    fontSize: "8px",
                                    fontWeight: 900,
                                },
                            },
                        },
                    },
                },
                stroke: {
                    width: 6,
                    colors: ["#fff"],
                },
                title: {
                text: this.title + " (" + this.start_from + " - " + this.end_to + ")",
                style: {
                    fontSize: '12px',
                },
                 },
                xaxis: {
                    title: {
                    text: "Quantity",
                    },
                    categories: this.series.categories,
                    labels: {
                        formatter: function (val) {
                            return (val/ 1000) + "K";

                        },
                    },
                },
                yaxis: {
                    title: {
                        text: "Month",
                    },
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + " QTY";
                        },
                    },
                },
                fill: {
                    opacity: 1,
                },
                legend: {
                    show: false
                },
            },
        };
    },
    mounted() {
        this.localSeries = this.series.series; // Update the local series
    },
    methods:{
        toggleSeries(index) {
    this.$refs.chart.toggleSeries(this.series.series[index].name);
  }
    }
};
</script>

<style lang="scss" scoped></style>
