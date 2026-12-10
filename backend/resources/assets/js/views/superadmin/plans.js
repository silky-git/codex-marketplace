require("./../../bootstrap");

import Vue from "vue";

import DashboardPlugin from "./../../plugins/dashboard-plugin";

import Global from "./../../mixins/global";

import Form from "./../../plugins/form";
import BulkAction from "./../../plugins/bulk-action";

// plugin setup
Vue.use(DashboardPlugin);
const app = new Vue({
    el: "#app",

    mixins: [Global],
    data: function () {
        return {
            form: new Form("plan"),
            bulk_action: new BulkAction("plans"),
        };
    },
});
