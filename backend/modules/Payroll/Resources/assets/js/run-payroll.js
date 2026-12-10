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
            form: new Form("run-payroll"),
            approval_form: new Form("approval_form"),
            bulk_action: new BulkAction("run-payrolls"),
            employee: "",
            benefits: [],
            deductions: [],
        };
    },
    mounted: function () {
        if (
            (this.form.method,
            this.form.method,
            "undefined" != typeof option_items && option_items)
        ) {
            var e = [];
            option_items.forEach(function (t) {
                e.push({
                    show: !1,
                    currency: currency_code,
                    item_id: t.item_id,
                    name: t.name,
                    price: t.price.toFixed(2),
                    quantity: t.quantity,
                    tax_id: t.tax_id,
                    total: t.total.toFixed(2),
                });
            }),
                (this.form.items = e);
        }
    },
    methods: {
        onEmployee: function () {
            var e = document.getElementById("paycalendar_id").value;
            axios
                .get(
                    url + "/payroll/run-payrolls/" + e + "/employee",
                    {}
                )
                .then(function (e) {});
        },
        onBenefit: function () {
            this.benefits.push({ type: "", amount: "" });
        },
        onAddBenefit: function (e) {
            var t = document.getElementById("paycalendar_id").value,
                n = this.benefits[e];
            axios
                .post(
                    url +
                        "/payroll/run-payrolls/" +
                        t +
                        "/variables/benefit",
                    {
                        employee_id: this.employee,
                        type: n.type,
                        amount: n.amount,
                    }
                )
                .then(function (e) {});
        },
        onDeleteBenefit: function (e) {
            this.benefits[e];
            this.benefits.splice(e, 1);
        },
        onDeduction: function () {
            this.deductions.push({ type: "", amount: "" });
        },
        onAddDeduction: function (e) {
            var t = document.getElementById("paycalendar_id").value,
                n = this.deductions[e];
            axios
                .post(
                    url +
                        "/payroll/run-payrolls/" +
                        t +
                        "/variables/deduction",
                    {
                        employee_id: this.employee,
                        type: n.type,
                        amount: n.amount,
                    }
                )
                .then(function (e) {});
        },
        onDeleteDeduction: function (e) {
            this.deductions[e];
            this.deductions.splice(e, 1);
        },
    },
})
