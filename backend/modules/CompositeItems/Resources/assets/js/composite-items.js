
require("../../../../../resources/assets/js/bootstrap");
import Vue from "vue";
import DashboardPlugin from "../../../../../resources/assets/js/plugins/dashboard-plugin";
import Global from "../../../../../resources/assets/js/mixins/global";
import Form from "../../../../../resources/assets/js/plugins/form";
import BulkAction from "../../../../../resources/assets/js/plugins/bulk-action";
import {DatePicker, Tooltip} from 'element-ui';
// plugin setup
Vue.use(DashboardPlugin);
Vue.use(DatePicker, Tooltip);

const app = new Vue({
    el: "#app",
    mixins: [Global],
    components: {
        [DatePicker.name]: DatePicker,
        [Tooltip.name]: Tooltip,
    },
    data: function () {
        return {
            form: new Form("composite-item"),
            bulk_action: new BulkAction("composite-items"),
            regex_condition: ["..", ".,", ",.", ",,"],
            warehouses: [],
            test: "",
            returnable: !1,
            sale_information: !1,
            purchase_information: !1,
            modifiers_groups: [],
        }
    },
    watch: {
        "form.sale_price": function (e, t) {
            if ("" == e || 0 === e.search("^(?=.*?[0-9])[0-9.,]+$")) {
                var n, i = so(this.regex_condition);
                try {
                    for (i.s(); !(n = i.n()).done;) {
                        var r = n.value;
                        if (this.form.sale_price.includes(r)) {
                            var o = e.length - 1,
                                a = e.slice(0, o);
                            this.form.sale_price = a
                        }
                    }
                } catch (e) {
                    i.e(e)
                } finally {
                    i.f()
                }
            } else this.form.sale_price = t
        },
        "form.purchase_price": function (e, t) {
            if ("" == e || 0 === e.search("^(?=.*?[0-9])[0-9.,]+$")) {
                var n, i = so(this.regex_condition);
                try {
                    for (i.s(); !(n = i.n()).done;) {
                        var r = n.value;
                        if (this.form.purchase_price.includes(r)) {
                            var o = e.length - 1,
                                a = e.slice(0, o);
                            this.form.purchase_price = a
                        }
                    }
                } catch (e) {
                    i.e(e)
                } finally {
                    i.f()
                }
            } else this.form.purchase_price = t
        },
        "form.barcode": function (e, t) {
            if (1 == window.barcode_type) {
                if ("" != e && 0 !== e.search("^(?=.*?[0-9])[0-9.,]+$")) return void (this.form.barcode = t);
                var n, i = so(this.regex_condition);
                try {
                    for (i.s(); !(n = i.n()).done;) {
                        var r = n.value;
                        if (this.form.barcode.includes(r)) {
                            var o = e.length - 1,
                                a = e.slice(0, o);
                            this.form.barcode = a
                        }
                    }
                } catch (e) {
                    i.e(e)
                } finally {
                    i.f()
                }
            }
        }
    },
    mounted: function () {
        if (null == this.form.track_inventory && (this.form.track_inventory = !1), this.form.items = [], this.form.method && this.onAddItem(), "undefined" != typeof composite_items && composite_items) {
            var e = [];
            composite_items.forEach((function (t) {
                t.warehouse_id ? e.push({
                    item_id: t.item_id,
                    quantity: t.quantity,
                    warehouse_id: t.warehouse_id.toString()
                }) : e.push({
                    item_id: t.item_id,
                    quantity: t.quantity
                })
            })), this.form.items = e
        }
        "" != this.form.sale_price && "" == this.form.purchase_price ? (this.form.sale_information = !0, this.form.purchase_information = !1, this.purchase_information = !0) : "" == this.form.sale_price && "" != this.form.purchase_price ? (this.form.sale_information = !1, this.form.purchase_information = !0, this.sale_information = !0) : (this.form.sale_information = !0, this.form.purchase_information = !0)
        this.modifiers_groups = window.modifiers_groups;
        const values = Object.values(window.modifiers_groups_selected);
        this.form.modifiers_group_ids = values.map((value) =>
            value.toString()
        );
    },
    methods: {
        onAddItem: function () {
            var e = [];
            Object.keys(this.form.item_backup[0]).forEach((function (t) {
                e[t] = ""
            })), this.form.items.push(Object.assign({}, e))
        },
        onDeleteItem: function (e) {
            this.form.items.splice(e, 1)
        },
        onCanTrack: function (e) {
            this.form.track_inventory = 0, e.target.checked && (this.form.track_inventory = 1)
        },
        onCanReturnable: function (e) {
            this.form.returnable = 0, e.target.checked && (this.form.returnable = 1)
        },
        onSelectItem: function (e) {
            var t = this;
            axios.get(url + "/composite-items/onSelectItem", {
                params: {
                    index: e,
                    items: this.form.items,
                    item_id: this.form.items[e].item_id
                }
            }).then((function (e) {
                t.warehouses = e.data.data
            }))
        },
        onInformation: function (e, t) {
            e.target.checked ? "sale" == t ? (this.sale_information = !1, this.form.sale_price = "", this.form.purchase_information = !0) : (this.purchase_information = !1, this.form.purchase_price = "") : "sale" == t ? (this.form.purchase_information || (this.purchase_information = !1, this.form.purchase_information = !0), this.sale_information = !0) : (this.form.sale_information || (this.sale_information = !1, this.form.sale_information = !0), this.purchase_information = !0)
        },
        onType: function (e) { }
    }
})