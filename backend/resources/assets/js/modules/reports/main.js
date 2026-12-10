/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require("./../../bootstrap");

import axios from "axios";
import Vue from "vue";
import VueRouter from "vue-router";
import VueApexCharts from "vue-apexcharts";
import store from "./components/store/index.js";
import VueExcelXlsx from "vue-excel-xlsx";
import Form from "./../../plugins/form";
import App from "./components/App.vue";
// pages
import reports from "./components/pages/reports.vue";
import report from "./components/pages/report.vue";
Vue.use(VueApexCharts);
Vue.use(VueRouter);
Vue.use(VueExcelXlsx);
Vue.component("apexchart", VueApexCharts);
var global_path = new URL(url).protocol + "//" + window.location.host;
var base_path = url.replace(global_path, "");

const router = new VueRouter({
    mode: "history",
    base: base_path,
    routes: [
        {
            path: "/common/erp-reports",
            name: "reports",
            component: reports,
        },

        {
            path: "/common/erp-reports/:report_id",
            name: "report",
            component: report,
            props : true,
        },
    ],
    linkActiveClass: "active",
    scrollBehavior: (to, from, savedPosition) => {
        if (savedPosition) {
            return savedPosition;
        }

        if (to.hash) {
            return { selector: to.hash };
        }

        return { x: 0, y: 0 };
    },
});

new Vue({
    el: "#reports",
    store: store,
    router: router,
    components: {
        App,
    },
    data() {
        return {
            //  form: new Form('auth'),
        };
    },
    mounted() {
        console.log("i am loading from reports");
    },
    created() {},

    methods: {},
    // pinia
});
