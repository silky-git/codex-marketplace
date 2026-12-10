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
            form: new Form("binLocation"),
            bulk_action: new BulkAction("binLocations"),
            baseUrl: window.url,
            shelves: [],
            shelves_loaded: false,
        };
    },
    mixins: [Global],

 mounted() {
        if (typeof binLocation !== "undefined" && binLocation) {
            this.form.warehouse_id = binLocation.warehouse_id ?? "";

            const shelveIdString = binLocation.shelve_id ? String(binLocation.shelve_id) : null;

            this.form.shelve_id = shelveIdString;

            this.loadShelvesOnMount(binLocation.warehouse_id, shelveIdString);
        } else {
            this.shelves_loaded = true;
        }
    },

    methods: {
        onChangeWarehouse(warehouseId, selectedShelveId = null) {
            if (!warehouseId) {
                this.shelves = [];
                this.form.shelve_id = null;
                this.shelves_loaded = true;
                return;
            }

            axios
                .get(`${this.baseUrl}/warehouse/warehouses/${warehouseId}/shelves`)
                .then((response) => {
                    this.shelves = response.data.data;
                    this.shelves_loaded = true;
                })
                .catch((error) => {
                    console.error("Error fetching shelves:", error);
                });
        },
    },
});
