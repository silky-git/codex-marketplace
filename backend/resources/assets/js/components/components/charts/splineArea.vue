<template>
    <div>
        <div v-if="!is_loading" class="sales-box">
      <div class="total-sales-title">
        Total Sales
      </div>
      <div class="total-sales-value">
        <CurrencySymbol size="lg"  />
        <span class="bold-sales-value">{{ total_sales.toLocaleString("en-US") }}</span>
      </div>
    </div>

    <apexchart
      type="area"
      height="380"
      width="380"
      v-if="!is_loading"
      :options="chartOptions"
      :series="series"
    ></apexchart>
  </div>
</template>


<script>
import VueApexCharts from "vue-apexcharts";
import CurrencySymbol from "../../../components/elements/CurrencySymbol.vue"
export default {
    name: "SplineArea",
    components: {
        apexchart: VueApexCharts,
        CurrencySymbol,
    },
    props: {
        total_sales: {
            type: Number,
            default: 0,
        },
        is_loading: {
            type: Boolean,
            default: false,
        },
    },
    data() {
        return {
            svgIcon: "",
            series: [
                {
                    name: "sales amount",
                    data: [31, 40, 28, 51, 42, 109, 100],
                    color: "#31CAA1",
                },
            ],
            chartOptions: {
                chart: {
                    height: 200,
                    type: "area",
                    zoom: { enabled: false },
                    toolbar: {
                        show: false,
                        tools: { download: false },
                    },
                    events: {
                        click: true,
                        mouseMove: false,
                    },
                },
                dataLabels: { enabled: false },
                stroke: { curve: "smooth" },
                xaxis: {
                    show: true,
                    labels: {
                        show: true,
                    },
                    title: {
                text: 'Days of week'
                    },
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false,
                    },
                },
                yaxis: {
                    show: true,
                    labels: {
                        show: true,
                    },
                    title: {
                text: 'Sales Amount'
                    },
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false,
                    },
                },
                title: {
                    text: "",
                },
                subtitle: {
                    text: "",
                },
                tooltip: {
                    x: {
                        format: "dd/MM/yy HH:mm",
                    },
                },
            },
        };
    },
};

</script>

<style lang="scss" scoped>

.sales-box {
  margin-left: 1.8rem;
}

@media (min-width: 1500px) {
  .sales-box {
    margin-left: 0;
  }
}

@media (max-width: 1279px) {
  .sales-box {
    margin-left: 0;
  }
}
.total-sales-title {
    font-size: 20px;
    font-weight: 500;
    color: #343434;
}

.total-sales-value {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 34px;
}

.bold-sales-value {
    font-weight: bold;
    color: #343434;
    font-size: 38px;
}


</style>
