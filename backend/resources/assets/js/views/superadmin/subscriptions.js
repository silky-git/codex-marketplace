require("../../bootstrap");

import Vue from "vue";

import DashboardPlugin from "../../plugins/dashboard-plugin";

import Global from "../../mixins/global";

import Form from "../../plugins/form";
import BulkAction from "../../plugins/bulk-action";

// plugin setup
Vue.use(DashboardPlugin);
import moment from "moment";

const app = new Vue({
    el: "#app",

    mixins: [Global],
    data: function () {
        return {
            form: new Form("subscriptions"),
            duration: 0,
        };
    },
    created: function () {
        this.form.features = {
            bills: "",
            items: "",
            users: "",
            vendors: "",
            invoices: "",
        };
    },
    methods: {
        onChangePlan(e) {
            let request_url = app_url + "/superAdmin/plan/" + e;
            window.axios
                .get(request_url)
                .then((response) => {
                    let data = response.data;
                    if (data) {
                        this.form.features = {};
                        const obj = JSON.parse(data.features);
                        Object.assign(this.form.features, obj);
                        const deviceLimitsKey = data.device_limits_key; // Replace this with the actual key
                        const deviceLimits =
                            this.form.features[deviceLimitsKey] || [];

                        if (this.form.features[deviceLimitsKey]) {
                            delete this.form.features[deviceLimitsKey];
                        }
                        this.form.device_limits = deviceLimits;
                        this.form.price = data.price;
                        this.form.duration = data.duration;
                    }
                })
                .catch((e) => {
                    console.log(e);
                })
                .finally(function () {
                    // always executed
                });
        },
        setEndDate(e) {
            let endDate = moment(e).add(this.form.duration ?? 1, "M");
            this.form.end_date = endDate.format("YYYY-MM-DD");
        },
    },
    watch: {
        "form.plan_id": function (newVal, oldVal) {
            console.log("value change ")
        },
    },
});
