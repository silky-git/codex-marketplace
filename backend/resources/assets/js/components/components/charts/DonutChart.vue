<template>
    <apexchart type="donut" :options="chartOptions" :series="chartSeries" />
  </template>

  <script>
  import VueApexCharts from 'vue-apexcharts';

  export default {
    name: 'DonutChart',
    components: {
      apexchart: VueApexCharts
    },
    props: {
      chartOptions: {
        type: Object,
        required: true
      },
      chartSeries: {
        type: Array,
        required: true
      }
    }
  };
  </script>
