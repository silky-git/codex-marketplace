/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */
require("../../../../../resources/assets/js/bootstrap.js");
import Vue from "vue";
import DashboardPlugin from "../../../../../resources/assets/js/plugins/dashboard-plugin.js";
import { addDays, format } from "date-fns";
import { setPromiseTimeout, getQueryVariable } from "../../../../../resources/assets/js/plugins/functions.js";
import Global from "../../../../../resources/assets/js/mixins/global.js";
import Form from "../../../../../resources/assets/js/plugins/form.js";
import BulkAction from "../../../../../resources/assets/js/plugins/bulk-action.js";

// plugin setup
Vue.use(DashboardPlugin);

const app = new Vue({
    el: "#main-body",

    mixins: [Global],


    data: function () {
        return {
            form: new Form("variant"),
            bulk_action: new BulkAction("variants"),
        };
    },
    mounted: function () {
        if (
            ((this.form.items = []),
            this.form.method && this.onAddItem(),
            "undefined" != typeof variant_items && variant_items)
        ) {
            var e = [];
            variant_items.forEach(function (t) {
                e.push({ name: t.name });
            }),
                (this.form.items = e);
        }
    },
    methods: {
        onAddItem: function () {
            var e = [];
            Object.keys(this.form.item_backup[0]).forEach(function (t) {
                e[t] = "";
            }),
                this.form.items.push(Object.assign({}, e));
        },
        onDeleteItem: function (e) {
            this.form.items.splice(e, 1);
        },
    },

})
