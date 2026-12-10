<template>
    <apexchart
        v-if="stores.length > 0"
        width="100%"
        type="bar"
        :options="options"
        :series="series"
    ></apexchart>
</template>

<script>
import VueApexCharts from "vue-apexcharts";
export default {
    name: "Bar",
    props: {
        current: {
            type: Object,
            required: true
        },
        past: {
            type: Array,
            default() {
                return [];
            },
        },
        stores: {
            type: Array,
            required: true
        },
        horizontal: {
            type: Boolean,
            default: false,
        },
        subtitle: {
            type: String,
            default: "Top 10 Store",
        },
        yLabel: {
            type: String,
            default: "Amount"
        },
        // 🔥 NEW: Color control props
        color: {
            type: String,
            default: "#05d99a"
        }
    },
    computed: {
  series() {
    return [
      {
        ...this.current,
        color: this.color
      },
      {
        ...this.past,
        color: "#6677C9"
      }
    ];
  },

},
    data() {
        return {
            options: {
                chart: {
                    id: "vuechart-bar",
                    height: 400
                },
                plotOptions: {
                    bar: {
                        horizontal: this.horizontal,
                        columnWidth: "55%",
                        borderRadius: 6,
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    show: true,
                    width: 4,
                    colors: ["transparent"],
                },
                title: {
                    text: "Sales",
                    offsetX: 0,
                    style: {
                        fontSize: "20px",
                        fontWeight: "500",
                        color: "#343434",
                    },
                },
                subtitle: {
                    text: this.subtitle,
                    offsetX: 0,
                    style: {
                        fontSize: "14px",
                        fontWeight: "500",
                    },
                },
                xaxis: {
                    title: {
                        text: "Categories",
                    },
                    categories: [...this.stores],
                      labels: {
                        show: true,
                        rotate: -45,
                        hideOverlappingLabels: false,
                          trim: false,
                          formatter: function(value) {
                        return value.length > 17 ? value.substring(0, 17) + '' : value;
                    }
                    }
                },
                yaxis: {
                    title: {
                        text: this.yLabel,
                    },
                },
                yaxis: {
                    labels: {
                        formatter: (val) => val.toLocaleString(),
                    },
                },

                // optional: format the tooltip values too
                tooltip: {
                    y: {
                        formatter: (val) => val.toLocaleString(),
                    },
                },
            },
        };
    },
    mounted() {
        this.options.xaxis.categories = this.stores;
    }
};
</script>

<style lang="scss" scoped></style>
