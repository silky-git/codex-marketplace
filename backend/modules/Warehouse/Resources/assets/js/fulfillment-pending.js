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
    data: function() {
        return {
            form: new Form("fulfillment"),
            bulk_action: new BulkAction('fulfillments'),
        };
    },
    mixins: [Global],
    created() {
        this.form['status'] = 'ready_picking';
    },
    methods: {

    }

});