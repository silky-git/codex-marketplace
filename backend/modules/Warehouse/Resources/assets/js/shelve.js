
require("../../../../../resources/assets/js/bootstrap");
import Vue from "vue";
import DashboardPlugin from "../../../../../resources/assets/js/plugins/dashboard-plugin";
import Global from "../../../../../resources/assets/js/mixins/global";
import Form from "../../../../../resources/assets/js/plugins/form";
import BulkAction from "../../../../../resources/assets/js/plugins/bulk-action";
// plugin setup
Vue.use(DashboardPlugin);
const app = new Vue({
    el: "#app",
    data: function () {
        return {
            form: new Form("shelveForm"),
            bulk_action: new BulkAction('shelves'),
            zones: [],
            racks: [],
            warehouse_id: "",
            zone_id: "",
            baseUrl: url,
            initialLoadComplete: false, // Flag to track initial load
        };
    },
    mixins: [Global],
    mounted: function () {
        if (typeof shelve !== 'undefined' && shelve) {
            this.warehouse_id = shelve.warehouse_id;
            this.zone_id = shelve.zone_id;
            this.rack_id = shelve.rack_id;
        }
    },
    methods: {
        onWarehouseChange: function () {
            var n = this;
            if (n.initialLoadComplete) { // Check if the initial load is complete
                n.zone_id = "";
                n.rack_id = "";
                n.zones = [];
                n.racks = [];
            }
            setTimeout(() => {
                axios
                    .get(
                        `${this.baseUrl}/warehouse/${n.form.warehouse_id}/zones`
                    )
                    .then((response) => {
                        console.log(response);
                        n.zones = response.data;
                        n.initialLoadComplete = true;
                    })
                    .catch(function (e) { });
            }, 250);
        },
        onZoneChange: function () {
            var n = this;
            if (n.initialLoadComplete) { // Check if the initial load is complete
                n.rack_id = "";
                n.racks = [];
            }
            setTimeout(() => {
                axios
                    .get(
                        `${this.baseUrl}/warehouse/zone/${n.form.zone_id}/racks`
                    )
                    .then((response) => {
                        console.log(response);
                        n.racks = response.data;
                        n.initialLoadComplete = true;
                    })
                    .catch(function (e) { });
            }, 250);
        },
    }

});
