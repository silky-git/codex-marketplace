<template>
    <div>
        <apexchart
            type="line"
            height="300"
            :options="chartOptions"
            :series="series"
        ></apexchart>
    </div>
</template>

<script>
import VueApexCharts from "vue-apexcharts";
export default {
    name: "singleline",
    props:{
        top_sales: {
            type: Object,
            default: 0,
        },
        top_sold_item_range: {
            type: Object,
            default: 0,
        },
    },
    data() {
        return {
            categories: [],
            series: [
                {
                    name: this.top_sales.item_name.length > 20 ? this.top_sales.item_name.slice(0, 20) + '...' : this.top_sales.item_name,
                    data: [],
                    color: "#FC024D",
                },
            ],
            chartOptions: {
                chart: {
                    height: 800,
                    type: "line",
                    zoom: {
                        enabled: false,
                    },
                    toolbar: {
                        show: true,
                        tools: {
                            download: true
                        }
                    }
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    curve: "smooth",
                    width: 3,
                },
                title: {
                    text: "Top Sold Item",
                    offsetX: 0,
                    style: {
                        fontSize: "20px",
                        fontWeight: "500",
                        color: "#021DA5",
                    },
                },
                subtitle: {
                        text: this.top_sales.quantity.toLocaleString("en-US") + ' Qty' + ' ' + (this.top_sales.item_name.length > 10 ? this.top_sales.item_name.slice(0, 10) + '...' : this.top_sales.item_name),
                        offsetX: 0,
                        align: "left",
                        style: {
                            fontSize: "34px",
                            fontWeight: "500",
                        },
                },                
                grid: {
                    row: {
                        colors: ["#f3f3f3", "transparent"], // takes an array which will be repeated on columns
                        opacity: 0.5,
                    },
                },
                xaxis: {
                    categories: Object.keys(this.top_sold_item_range)
                },
                yaxis: {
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
                        formatter: function(val) {
                            return val.toFixed(0);
                        }
                    }
                },
                selection: {
                    enabled: true
                },
            },
        };
    },

    mounted() {

        //this.top_sold_item_range object push to series.data
        for (const [key, value] of Object.entries(this.top_sold_item_range)) {
            this.series[0].data.push(value);
        }

        this.$forceUpdate();
    },

    methods: {},
    
};
</script>

<style lang="scss" scoped></style>
