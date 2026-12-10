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
import AkauntingModalAddNew from "../../../../../resources/assets/js/components/AkauntingModalAddNew.vue";
import Money from "../../../../../resources/assets/js/components/AkauntingMoney.vue";

// plugin setup
Vue.use(DashboardPlugin);

const app = new Vue({
    el: "#main-body",

    mixins: [Global],

    components: { AkauntingModalAddNew, Money },

    data: function () {
        return {
            form: new Form("journal-entry"),
            bulk_action: new BulkAction("journal-entries"),
            sub_total: {
                debit: 0,
                credit: 0,
                debit_formatted: "",
                credit_formatted: "",
            },
            grand_total: {
                debit: 0,
                credit: 0,
                debit_formatted: "",
                credit_formatted: "",
            },
            color: { credit: "", debit: "" },
            journal_button: !0,
        };
    },
    created: function () {
        if (
            ((this.form.items = []),
            this.form.method && this.onAddItem(),
            "undefined" != typeof journal_items && journal_items)
        ) {
            var e = [],
                t = this.currency.code;
            journal_items.forEach(function (n) {
                e.push({
                    id: n.id,
                    currency: t,
                    debit: n.debit ? n.debit : "",
                    credit: n.credit ? n.credit : "",
                    account_id: n.account_id.toString(),
                    notes: n.notes ? n.notes.toString() : n.notes,
                });
            }),
                (this.form.items = e);
        }
    },
    mounted: function () {
        this.onCalculateJournal();
    },
    methods: {
        onCalculateJournal: function () {
            var e = 0,
                t = 0,
                n = 0,
                i = 0;
            this.form.items.forEach(function (r) {
                (e += parseFloat(r.debit)),
                    (t += parseFloat(r.credit)),
                    (n = parseFloat(r.debit)),
                    (i = parseFloat(r.credit)),
                    (r.has_debit = !1),
                    (r.has_credit = !1),
                    n > 0 && ((r.has_debit = !0), (r.has_credit = !1)),
                    i > 0 && ((r.has_debit = !1), (r.has_credit = !0));
            }, this),
                (e = parseFloat(e.toFixed(2))),
                (t = parseFloat(t.toFixed(2))),
                e > t
                    ? ((this.journal_button = !0),
                      (this.grand_total.credit = t - e),
                      (this.grand_total.credit_formatted = t - e),
                      this.grand_total.debit != e &&
                          ((this.grand_total.debit = e),
                          (this.grand_total.debit_formatted = e)),
                      (this.color.credit = "rgb(242, 222, 222)"),
                      (this.color.debit = "rgb(208, 233, 198)"))
                    : e < t
                    ? ((this.journal_button = !0),
                      (this.grand_total.debit = e - t),
                      (this.grand_total.debit_formatted = e - t),
                      this.grand_total.credit != t &&
                          ((this.grand_total.credit = t),
                          (this.grand_total.credit_formatted = t)),
                      (this.color.credit = "rgb(208, 233, 198)"),
                      (this.color.debit = "rgb(242, 222, 222)"))
                    : e == t &&
                      ((this.journal_button = !1),
                      this.grand_total.debit != e &&
                          ((this.grand_total.debit = e),
                          (this.grand_total.debit_formatted = e)),
                      this.grand_total.credit != t &&
                          ((this.grand_total.credit = t),
                          (this.grand_total.credit_formatted = t)),
                      (this.color.credit = "rgb(208, 233, 198)"),
                      (this.color.debit = "rgb(208, 233, 198)")),
                this.sub_total.debit != e &&
                    ((this.sub_total.debit_formatted = e),
                    (this.sub_total.debit = e)),
                this.sub_total.credit != t &&
                    ((this.sub_total.credit_formatted = t),
                    (this.sub_total.credit = t));
        },
        onAddItem: function () {
            var e = this.form.currency_code;
            this.form.items.push(
                Object.assign(
                    {},
                    {
                        id: 0,
                        account_id: "",
                        notes: null,
                        credit: 0,
                        debit: 0,
                        currency: e,
                        has_credit: !1,
                        has_debit: !1,
                    }
                )
            ),
                this.$forceUpdate();
        },
        onDeleteItem: function (e) {
            this.form.items.splice(e, 1),
                this.onCalculateJournal(),
                this.$forceUpdate();
        },
    },


})
