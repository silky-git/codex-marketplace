/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require("./../../bootstrap");

import Vue from "vue";

import DashboardPlugin from "./../../plugins/dashboard-plugin";

import Global from "./../../mixins/global";

import Form from "./../../plugins/form";
import BulkAction from "./../../plugins/bulk-action";

// plugin setup
Vue.use(DashboardPlugin);

const app = new Vue({
    el: "#main-body",

    mixins: [Global],

    data: function () {
        return {
            form: new Form("transaction"),
            bulk_action: new BulkAction("transactions"),
        };
    },

    mounted() {
        //cost center related
        if (
            ((this.form.items = []),
            this.form.method ,
            "undefined" != typeof cost_ledger && cost_ledger)
        ) {
            var items = [];
            cost_ledger.forEach((t) => {
                items.push({
                    cost_center_id: t.cost_center_id,
                    precentage: t.precentage,
                    amount: t.entry_type == "income" ? t.credit : t.debit,
                });
            }),
                (this.form.items = items);
        }
    },

    methods: {
        async onEmail(route) {
            let email = {
                modal: false,
                route: route,
                title: "",
                html: "",
                buttons: {},
            };

            let email_promise = Promise.resolve(window.axios.get(email.route));

            email_promise
                .then((response) => {
                    email.modal = true;
                    email.title = response.data.data.title;
                    email.html = response.data.html;
                    email.buttons = response.data.data.buttons;

                    this.component = Vue.component(
                        "add-new-component",
                        (resolve, reject) => {
                            resolve({
                                template:
                                    '<div id="dynamic-email-component"><akaunting-modal-add-new modal-dialog-class="max-w-screen-md" :show="email.modal" @submit="onSubmit" @cancel="onCancel" :buttons="email.buttons" :title="email.title" :is_component=true :message="email.html"></akaunting-modal-add-new></div>',

                                mixins: [Global],

                                data: function () {
                                    return {
                                        form: {},
                                        email: email,
                                    };
                                },

                                methods: {
                                    onSubmit(event) {
                                        this.$emit("submit", event);

                                        event.submit();
                                    },

                                    onCancel() {
                                        this.email.modal = false;
                                        this.email.html = null;

                                        let documentClasses =
                                            document.body.classList;

                                        documentClasses.remove(
                                            "overflow-y-hidden",
                                            "overflow-overlay",
                                            "-ml-4"
                                        );
                                    },
                                },
                            });
                        }
                    );
                })
                .catch((error) => {})
                .finally(function () {
                    // always executed
                });
        },
        onAddCostCenter() {
            this.form.items.push({
                cost_center_id: "",
                precentage: "",
                amount: "",
            });
        },
        onDeleteAddCostCenter(index) {
            this.form.items.splice(index, 1);
        },

        onCalculateTotal(event, index, field) {
            let amount = this.form.amount;
            if (event.target.value) {
                let precents = event.target.value / 100;
                if (field == "precentage") {
                    this.form.items[index].amount = this.form.amount
                        ? parseFloat(amount * precents).toFixed(2)
                        : 0;
                } else {
                    this.form.items[index].precentage = this.form.amount
                        ? parseFloat(event.target.value / amount).toFixed(2)
                        : 0;
                }
            }
        },
    },
});
