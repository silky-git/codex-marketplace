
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
            form: new Form("rackForm"),
            bulk_action: new BulkAction('racks'),
            zones: [],
            warehouse_id: "",
            zone_id: "",
            baseUrl: url,
            initialLoadComplete: false, // Flag to track completion of initial load
        };
    },
    mixins: [Global],

    mounted: function () {
        if (typeof rack !== 'undefined' && rack) {
            this.warehouse_id = rack.warehouse_id;
            this.zone_id = rack.zone_id;
        }
    },
    methods: {
        onWarehouseChange: function () {
            var n = this;
            if (n.initialLoadComplete) { // Check if the initial load is complete
                n.zone_id = "";
            }
            setTimeout(() => {
                axios
                    .get(
                        `${this.baseUrl}/warehouse/${n.form.warehouse_id}/zones`
                    )
                    .then((response) => {
                        console.log(response);
                        n.zones = response.data;
                        this.initialLoadComplete = true;
                    })
                    .catch(function (e) { });
            }, 250);
        },
    }
});
