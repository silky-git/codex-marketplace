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
            form: new Form("pay-calendar"),
            bulk_action: new BulkAction("pay-calendars"),
            field: { pay_day: !1, pay_day_mode: !1 },
            options: { pay_day_modes: null },
            original_type: "",
        };
    },
    mounted: function () {
        "undefined" != typeof default_data &&
            default_data &&
            ((this.original_type = default_data.type || ""),
            (this.form.pay_day = default_data.pay_day || ""),
            (this.form.pay_day_mode = default_data.pay_day_mode || "")),
            this.updateFieldsVisibility();
    },
    methods: {
        onSubmit: function () {
            this.form.submit();
        },
        onChangeType: function (e) {
            var t = this;
            if (
                ("monthly" !== e &&
                    ((this.form.pay_day = ""),
                    (this.form.pay_day_mode = "")),
                this.updateFieldsVisibility(),
                e)
            ) {
                if (e === this.original_type) return;
                (this.original_type = e),
                    axios
                        .get(url + "/payroll/getType", {
                            params: { type: e },
                        })
                        .then(function (e) {
                            t.options.pay_day_modes = e.data.data;
                        });
            }
        },
        onChangePayDayMode: function (e) {
            "specific_day" !== e && (this.form.pay_day = ""),
                this.updateFieldsVisibility();
        },
        updateFieldsVisibility: function () {
            (this.field.pay_day =
                "specific_day" === this.form.pay_day_mode),
                (this.field.pay_day_mode = this.form.type);
        },
    },
})
