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

    data: function () {
        return { form: new Form("transfer-order"), bulk_action: new BulkAction("transfer-orders"), items: !1, options: { destination_warehouse: {},source_bin_location: {},destination_bin_location:{}, item_id: {}, item_quantity: null, batches:{}, batch_id: {} }, transfer_button: !0 };
    },
    mounted: function () {
        if (((this.form.items = []), this.form.method && this.onAddItem(), "undefined" != typeof variant_items && variant_items)) {
            var e = [];
            variant_items.forEach(function (t) {
                e.push({ item_id: t.item_id, item_quantity: t.item_quantity, transfer_quantity: t.transfer_quantit, batches: t.batches, batch_id: t.batch_id,
                });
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
        onChangeType: function () {
            var e = this;
            if(this.form.source_warehouse_id == ""){
                return ;
            }
            this.form.source_bin_location = ""
            this.form.destination_bin_location = ""
            this.form.destination_warehouse_id = ""

            axios.get(url + "/inventory/getSourceItem", { params: { warehouse_id: this.form.source_warehouse_id } }).then(function (t) {
                (e.options.item_id = t.data.data.items), (e.options.destination_warehouse = t.data.data.destination_warehouses),(e.options.destination_bin_location = []),(e.options.source_bin_location = t.data.data.binLocation), "" === e.form.source_warehouse_id ? (e.items = !1) : (e.items = !0);

            });
        },
        onChangeBinLocationType: function () {
            var e = this;
            if(this.form.source_bin_location == ""){
                return ;
            }
            axios.get(url + "/inventory/getSourceItem", { params: { warehouse_id: this.form.source_warehouse_id, binLocation: this.form.source_bin_location } }).then(function (t) {
                (e.options.item_id = t.data.data.items),"" === e.form.source_warehouse_id && "" === e.form.source_bin_location ? (e.items = !1) : (e.items = !0);
            }).catch(function (e) {});
        },
        onChangeBinLocationDestinationType: function () {
            var e = this;
            if(this.form.destination_warehouse_id == ""){
                return ;
            }
            axios.get(url + "/inventory/items/getBinLocations/"+this.form.destination_warehouse_id).then(function (t) {
                (e.options.destination_bin_location = t.data)
            }).catch(function (e) {});
        },
        onChangeItemQuantity: function (e) {
            var t = this;
            if ( this.form.items[e].item_id == ""){
                return ;
            }
            t.form.items[e].batch_id = "";
            axios.get(url + "/inventory/getItemQuantity", { params: { warehouse_id: this.form.source_warehouse_id, item_id: this.form.items[e].item_id , binLocation: this.form.source_bin_location} }).then(function (n) {
                t.form.items[e].item_quantity = n.data.data;
                (t.options.batch_id = n.data.batches);
            });
        },
        onChangeQuantity: function (e) {
            this.form.items[e].transfer_quantity <= 0 || this.form.items[e].transfer_quantity > this.form.items[e].item_quantity
                ? 1 != window.negative_stock && ((this.transfer_button = !0), this.form.errors.set("items." + e + ".transfer_quantity", { 0: "The transfer quantity can't exceed the item quantity" }))
                : (this.transfer_button = !1);
        },
    },
})
