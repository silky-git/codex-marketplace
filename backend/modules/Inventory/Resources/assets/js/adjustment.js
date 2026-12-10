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
            form: new Form("adjustment"),
            bulk_action: new BulkAction("adjustments"),
            items: !1,
            warehouse_id: "",
            bin_location: "",
            options: {item_id: {},bin_location: {},to_warehouses: {},to_bin_location: {}},
            adjustment_button: !0
        }
    }, mounted: function () {
        if(  "undefined" != typeof warehouses && warehouses){
            this.options.to_warehouses = warehouses
        }
        if (this.form.items = [], this.form.method && this.onAddItem(), "undefined" != typeof adjustment_items && adjustment_items) {
            var e = [];
            adjustment_items.forEach((function (t) {
                e.push({
                    item_id: t.item_id,
                    item_quantity: t.item_quantity,
                    adjusted_quantity: t.adjusted_quantity
                })
            })), this.form.items = e
        }
    }, methods: {
        onChangeType: function () {
            var e = this;
            if(this.form.warehouse_id == ""){
                return ;
            }
            this.form.bin_locations = null
            this.form.to_warehouse_id = null
            this.form.to_bin_location = null
            axios.get(url + "/inventory/items/getBinLocations/"+this.form.warehouse_id).then(function (t) {
                (e.options.bin_location = t.data)
            }).catch(function (e) {});
            axios.get(url + "/inventory/getItems", {params: {warehouse_id: this.form.warehouse_id,bin_location:this.form.bin_location}}).then((function (t) {
                e.options.item_id = t.data.data, "" === e.form.warehouse_id ? e.items = !1 : e.items = !0
            }))
        },

        onChangeBinLocationType: function(){
            var e = this;
            if(this.form.bin_location == ""){
                return ;
            }
            axios.get(url + "/inventory/getItems", {params: {warehouse_id: this.form.warehouse_id, bin_location:this.form.bin_location}}).then((function (t) {
                e.options.item_id = t.data.data, "" === e.form.warehouse_id ? e.items = !1 : e.items = !0
            }))
        },
        onDistinationWarehouseChange: function(){
            var e = this;
            if(this.form.to_warehouse_id == ""){
                return ;
            }

            axios.get(url + "/inventory/items/getBinLocations/"+this.form.to_warehouse_id).then(function (t) {
                (e.options.to_bin_location = t.data)
            }).catch(function (e) {});
        },
        onChangeItemQuantity: function (e) {
            var t = this;
            axios.get(url + "/inventory/getQuantity", {
                params: {
                    warehouse_id: this.form.warehouse_id,
                    item_id: this.form.items[e].item_id,
                    bin_location: this.form.bin_location
                }
            }).then((function (n) {
                t.form.items[e].item_quantity = n.data.data
            }))
        }, onChangeNewQuantity: function (e) {
            this.form.items[e].new_quantity = this.form.items[e].item_quantity - this.form.items[e].adjusted_quantity, this.form.items[e].adjusted_quantity <= 0 || this.form.items[e].adjusted_quantity > this.form.items[e].item_quantity ? 1 != window.negative_stock && (this.adjustment_button = !0, this.form.errors.set("items." + e + ".adjusted_quantity", {0: "Number must be less than Item Quantity"})) : this.adjustment_button = !1
        }, onAddItem: function () {
            var e = [];
            Object.keys(this.form.item_backup[0]).forEach((function (t) {
                e[t] = ""
            })), this.form.items.push(Object.assign({}, e))
        }, onDeleteItem: function (e) {
            this.form.items.splice(e, 1)
        }
    }
})
