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
            form: new Form("operator"),
            bulk_action: new BulkAction("operators"),
            operator_companies: [],
        };
    },

    mounted: function () {

        this.operator_companies = window.operator_companies;
        
        if (window.selected_operator_companies){

            this.form.operator_companies = window.selected_operator_companies.map((item) => item.toString()).filter(Boolean);
        }
    }

});
