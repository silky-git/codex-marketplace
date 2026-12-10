/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require("../../../../../resources/assets/js/bootstrap");

import Vue from "vue";

import DashboardPlugin from "../../../../../resources/assets/js/plugins/dashboard-plugin";

import Global from "../../../../../resources/assets/js/mixins/global";

import Form from "../../../../../resources/assets/js/plugins/form";
import BulkAction from "../../../../../resources/assets/js/plugins/bulk-action";

import axios from "axios";

// plugin setup
Vue.use(DashboardPlugin);

const app = new Vue({
    el: "#main-body",

    mixins: [Global],

    data: function () {
        return {
            form: new Form("item"),
            bulk_action: new BulkAction("items"),
            default_warehouse: "",
            returnable: false,
            selected_variants: [],
            selected_values: [],
            variant_values: [],
            values: [],
            add_variant_disabled: false,
            select_all: [],
            opening_stock_error: [],
            item_button: false,
            regex_condition: ["..", ".,", ",.", ",,"],
            sale_information: false,
            purchase_information: false,
            subcategories: [],
            taxes: [],
            modifiers_groups: [],
            baseUrl: url,
            showBatchNumber: false,
            binlocations: [],
            alternative_items:[],
            group_items: [],
            name: '',
            is_made_in_saudi: false,
        };
    },

    watch: {
        "form.sale_price": function (newVal, oldVal) {
            if (newVal != "" && newVal.search("^(?=.*?[0-9])[0-9.,]+$") !== 0) {
                this.form.sale_price = oldVal;
                return;
            }

            for (let item of this.regex_condition) {
                if (this.form.sale_price.includes(item)) {
                    const removeLastChar = newVal.length - 1;
                    const inputShown = newVal.slice(0, removeLastChar);
                    this.form.sale_price = inputShown;
                }
            }
        },

        "form.purchase_price": function (newVal, oldVal) {
            if (newVal != "" && newVal.search("^(?=.*?[0-9])[0-9.,]+$") !== 0) {
                this.form.purchase_price = oldVal;
                return;
            }

            for (let item of this.regex_condition) {
                if (this.form.purchase_price.includes(item)) {
                    const removeLastChar = newVal.length - 1;
                    const inputShown = newVal.slice(0, removeLastChar);
                    this.form.purchase_price = inputShown;
                }
            }
        },
    },

    mounted: function () {

        if (this.form.is_made_in_saudi === undefined) {
            this.form.is_made_in_saudi = false;
        }

        if (typeof subcategories !== 'undefined' && subcategories) {
            this.subcategories = subcategories;
        }

        if (
            ((this.form.items = []),
            (this.form.group_items = []),
            (this.form.variants = []),
            this.form.method && this.onAddItem(),
            "undefined" != typeof inventory_items && inventory_items)
        ) {
            var e = [];
            inventory_items.forEach(function (t) {
                1 == t.default_warehouse
                    ? (t.default_warehouse = !0)
                    : 0 == t.default_warehouse && (t.default_warehouse = !1),
                    e.push({
                        opening_stock: t.opening_stock,
                        default_opening_stock: t.opening_stock,
                        opening_stock_value: t.opening_stock_value,
                        default_opening_stock_value: t.opening_stock_value,
                        reorder_level: t.reorder_level,
                        binlocations: t.binlocations,
                        reorder_type: t.reorder_type,
                        vendor_id: t.vendor_id,
                        reorder_warehouse_id: t.reorder_warehouse_id,
                        warehouse_id: t.warehouse_id.toString(),
                        vendor_id: t.vendor_id,
                        reorder_quantity: t.reorder_quantity,
                        bin_location_id: t.bin_location_id,
                        default_bin_location_id: t.bin_location_id,
                        default_warehouse: t.default_warehouse,
                        id: t.id,
                    });
            }),
                (this.form.items = e);
            this.taxes = window.taxes;
            this.form.tax_ids = window.selected_tax
                .map((item) => item.tax_id.toString())
                .filter(Boolean);

            this.modifiers_groups = window.modifiers_groups;
            const values = Object.values(window.modifiers_groups_selected);
            this.form.modifiers_group_ids = values.map((value) =>
                value.toString()
            );

            //     this.taxes = window.taxes;
            // const result = {};

            // for (const obj of window.selected_tax) {
            //     result[obj.tax_id.toString()] = obj.tax_name;
            // }

            // this.form.tax_ids = result;
        }
        if ("undefined" != typeof items_group && items_group) {
            var t = [];
            items_group.forEach(function (e) {
                var n = e.item,
                    i = e.inventory_item;
                t.push({
                    item_id: n.id,
                    name: n.name,
                    sku: i.sku,
                    opening_stock: i.opening_stock,
                    opening_stock_value: i.opening_stock_value,
                    variant_id: e.variant_id,
                    variant_value_id: e.variant_value_id,
                    sale_price: n.sale_price,
                    purchase_price: n.purchase_price,
                    reorder_level: i.reorder_level,
                    reorder_type: t.reorder_type,
                    vendor_id: t.vendor_id,
                    reorder_warehouse_id: t.reorder_warehouse_id,
                    binlocations: i.binlocations,
                    bin_location_id: i.bin_location_id,
                    default_bin_location_id: i.bin_location_id,
                    barcode: i.barcode,
                });
            }),
                (this.form.group_items = t);
        }
        this.form.method &&
            ("undefined" != typeof select_variants && select_variants
                ? (select_variants.forEach(function (e) {
                      this.form.variants.push({
                          variant_id: e.variant_id,
                          variant_values: e.variant_value_id,
                      }),
                          this.selected_values.push(e.variant_value_id),
                          this.selected_variants.push({
                              variant_id: e.variant_id,
                              variant_values: e.variant_value_id,
                          });
                  }, this),
                  this.form.variants.forEach(function (e, t) {
                      e.variant_values.forEach(function (e, n) {
                          this.form.variants[t].variant_values[n] = parseInt(e);
                      }, this);
                  }, this))
                : (this.form.variants.push({
                      variant_id: "",
                      variant_values: [],
                  }),
                  this.selected_variants.push({
                      variant_id: "",
                      variant_values: [],
                  }))),
            "" != this.form.sale_price && "" == this.form.purchase_price
                ? ((this.form.sale_information = !0),
                  (this.form.purchase_information = !1),
                  (this.purchase_information = !0))
                : "" == this.form.sale_price && "" != this.form.purchase_price
                ? ((this.form.sale_information = !1),
                  (this.form.purchase_information = !0),
                  (this.sale_information = !0))
                : ((this.form.sale_information = !0),
                  (this.form.purchase_information = !0));
    },

    methods: {
        onAddItem: function () {
            var e = [];
            Object.keys(this.form.item_backup[0]).forEach(function (t) {
                e[t] = "warehouse_id" == t ? "" : 0;
            }),
                this.form.items.push(Object.assign({}, e)),
                1 == this.form.items.length &&
                    (this.form.items[0].default_warehouse = !0);
        },
        onDeleteItem: function (e) {
            this.form.items.splice(e, 1);
        },
        onChangeDefault: function (e) {
            this.form.items.forEach(function (e) {
                e.default_warehouse = 0;
            }),
                (this.form.items[e].default_warehouse = 1);
        },
        onCanReturnable: function (e) {
            (this.form.returnable = 0),
                e.target.checked && (this.form.returnable = 1);
        },
        onCanTrack: function (e) {
            (this.form.track_inventory = 0),
                e.target.checked && (this.form.track_inventory = 1);

            // Create random number and set it to sku and barcode with assuring the page is create page
            if (
                this.form.sku == "" &&
                this.form.barcode == "" &&
                window.location.href.includes("create")
            ) {
                let barcode_prefix = window.barcode_prefix ?? "";
                let random = Math.floor(Math.random() * 1000000000000);
                this.form.sku = barcode_prefix + random;
                this.form.barcode = barcode_prefix + random;
            }
        },

        onIsRawMaterial: function (e) {
            (this.form.is_raw_material = 0),
                e.target.checked && (this.form.is_raw_material = 1);
        },

        onMadeInSaudi: function(e) {
            if (e.target.checked) {
                this.form.is_made_in_saudi = true;
            } else {
                this.form.is_made_in_saudi = false;
            }
        },

        changeCategory: function (e) {
            axios
                .get(`${this.baseUrl}/settings/item/category-data/${e}`)
                .then((response) => {
                    var hasBatches = response.data.has_batches;
                    if (hasBatches == "1") {
                        this.showBatchNumber = true;
                    } else {
                        this.showBatchNumber = false;
                    }
                });
        },
        onCanVariants: function (e) {
            (this.form.add_variants = 0),
                e.target.checked && (this.form.add_variants = 1);
        },
        getVariantsValue: function (e, t) {
            var n = this;
            e &&
                axios
                    .get(
                        window.location.href.split("/inventory/items/create") +
                            "/inventory/item-groups/getVariantValues/" +
                            e
                    )
                    .then(function (i) {
                        (n.selected_variants[t].variant_id = e),
                            (n.selected_variants[t].variant_values =
                                i.data.values);
                    })
                    .catch(function (e) {});
        },
        onAddVariant: function () {
            this.form.variants.push({
                variant_id: "",
                variant_values: [],
            }),
                this.selected_variants.push({
                    variant_id: "",
                    variant_values: [],
                    selected_values: [],
                }),
                this.form.variants.length >= 3
                    ? (this.add_variant_disabled = !0)
                    : (this.add_variant_disabled = !1);
        },
        onDeleteVariant: function (e) {
            this.form.variants.splice(e, 1),
                this.selected_variants.splice(e, 1),
                this.form.variants.length >= 3
                    ? (this.add_variant_disabled = !0)
                    : (this.add_variant_disabled = !1),
                this.form.variants.length > 1
                    ? this.setMultiVariantLines()
                    : 0 == this.form.variants.length &&
                      (this.form.group_items = []);
        },
        eventAll: function (e) {
            var t,
                n = this;
            if (this.select_all[e])
                return (
                    (this.form.variants[e].variant_values = []),
                    void (this.select_all[e] = null)
                );
            for (
                this.select_all[e] = [], t = 0;
                t < this.selected_variants[e].variant_values.length;
                t++
            )
                if (
                    ((this.select_all[e][t] =
                        this.selected_variants[e].variant_values[t].value),
                    this.form.variants.length > 1)
                )
                    this.setMultiVariantLines(e);
                else {
                    var i = (function () {
                        if (n.form.group_items.length > n.select_all[e].length)
                            return { v: void 0 };
                        var i = [],
                            r = n.selected_variants[e].variant_values,
                            o = Object.keys(n.form.item_backup[0]),
                            a = n.form.variants[0].variant_id,
                            itemName = typeof n.form.name === 'object' ? Object.values(n.form.name)[0] || '' : n.form.name;
                        o.forEach(function (propName) {
                            "name" == propName &&
                                this.select_all[e][t].forEach(function (e) {
                                    r.forEach(function (t) {
                                        t.value === e &&
                                            (i[propName] =
                                                itemName + " (" + t.label + ")");
                                    });
                                }),
                                "variant_value_id" == propName &&
                                    this.select_all[e][t].forEach(function (e) {
                                        r.forEach(function (t) {
                                            t.value === e &&
                                                ((i[propName] = []),
                                                (i[propName][0] = t.value));
                                        }),
                                            (i.variant_id = []),
                                            (i.variant_id[0] = a);
                                    });
                        }, n),
                            n.form.group_items.push(Object.assign({}, i));
                    })();
                    if ("object" === so(i)) return i.v;
                }
            this.form.variants[e].variant_values = this.select_all[e];
        },
        onAddVariantValue: function (e, t) {
            if ("" != e)
                if (
                    ((this.selected_values[t] = e),
                    (this.selected_variants[t].selected_values = e),
                    this.form.variants.length > 1)
                )
                    this.setMultiVariantLines(t);
                else {
                    if (this.form.group_items.length > e.length) return;
                    this.setSingleVariantLines(e, t);
                }
        },
        onDeleteVariantValue: function (e) {
            var t = null;
            this.form.group_items.forEach(function (n, i) {
                e == n.variant_value_id && (t = i);
            }),
                1 == this.form.variants.length &&
                    this.form.group_items.splice(t, 1);
        },
        setSingleVariantLines: function (e, t) {
            if (this.selected_variants.length) {
                var n = [],
                    i = this.selected_variants[t].variant_values,
                    r = Object.keys(this.form.item_backup[0]),
                    o = typeof this.form.name === 'object' ? Object.values(this.form.name)[0] || '' : this.form.name,
                    a = this.form.variants[0].variant_id;
                r.forEach(function (t) {
                    "name" == t &&
                        e.forEach(function (e) {
                            i.forEach(function (i) {
                                i.value === e &&
                                    (n[t] = i.label);
                            });
                        }),
                        "variant_value_id" == t &&
                        e.forEach(function (e) {
                            i.forEach(function (i) {
                                i.value === e &&
                                    ((n[t] = []), (n[t][0] = i.value));
                            }),
                            (n.variant_id = []),
                            (n.variant_id[0] = a);
                        });
                });

                if (!this.form.group_items) {
                    this.form.group_items = [];
                }
                this.form.group_items.push(Object.assign({}, n));
            }
        },
        setMultiVariantLines: function () {
            var e = [],
                t = [],
                n = [],
                i = typeof this.form.name === 'object' ? Object.values(this.form.name)[0] || '' : this.form.name;
            this.selected_values.forEach(function (t, n) {
                (e[n] = []),
                    (e[n].total = 1),
                    this.selected_values.forEach(function (t, i) {
                        ((n <= i && 0 !== n) || 0 == n) &&
                            (e[n].total *= t.length);
                    }, this);
        }, this);
                this.selected_values.forEach(function (i, r) {
                    var o = 0;
                    (n[r] = []),
                        (t[r] = e[r].total / i.length),
                        i.forEach(function (e, i) {
                            var a;
                            for (a = 1; a <= t[r]; a++) (n[r][o] = e), o++;
                        }, this);
            }, this);
                n.forEach(function (e, t) {
                    if (0 !== t) {
                        n[t] = [];
                        var i,
                            r = n[0].length / e.length;
                        for (i = 1; i <= r; i++)
                            e.forEach(function (e, i) {
                                n[t].push(e);
                            }, this);
                    }
                }, this);
            var r = [],
                o = [],
                a = [],
                s = this.selected_variants;
            n.forEach(function (e, t) {
                e.forEach(function (e, n) {
                    r[n] || (r[n] = []),
                        (r[n][t] = e),
                        s.forEach(function (t) {
                            t.variant_values.forEach(function (t) {
                                o[n] || (o[n] = []),
                                    t.value == e &&
                                        (o[n].length
                                            ? (o[n] += " - " + t.label)
                                            : (o[n] += t.label));
                            }, this);
                        }, this);
                }, this);
            }, this);

            s.forEach(function (e, t) {
                a[t] = e.variant_id;
            });

            if (!this.form.group_items) {
                this.form.group_items = [];
            }
            var l,
                u = [];
            for (l = 0; l < r.length; l++)
                (u.name = o[l]),
                    (u.variant_value_id = r[l]),
                    (u.variant_id = a),
                    this.form.group_items.push(Object.assign({}, u));
        },
        onChangeOpeningStockValue: function (e, t) {
            var n;
            this.form.items[e].default_opening_stock_value ==
            this.form.items[e].default_opening_stock
                ? (this.form.items[e].opening_stock =
                      this.form.items[e].opening_stock_value)
                : this.form.items[e].default_opening_stock_value ==
                  this.form.items[e].opening_stock_value
                ? ((this.form.items[e].opening_stock =
                      this.form.items[e].default_opening_stock),
                  (this.opening_stock_error[e] = !1),
                  (this.item_button = !1))
                : parseFloat(this.form.items[e].default_opening_stock_value) >
                  parseFloat(this.form.items[e].opening_stock_value)
                ? ((n =
                      this.form.items[e].default_opening_stock_value -
                      this.form.items[e].opening_stock_value) >
                      this.form.items[e].opening_stock && 0 == t
                      ? ((this.opening_stock_error[e] = !0),
                        (this.item_button = !0),
                        this.form.errors.set("items." + e + ".opening_stock", {
                            0: text_can_not_negative,
                        }))
                      : ((this.opening_stock_error[e] = !1),
                        (this.item_button = !1)),
                  (this.form.items[e].opening_stock =
                      this.form.items[e].default_opening_stock - n))
                : parseFloat(this.form.items[e].default_opening_stock_value) <
                      parseFloat(this.form.items[e].opening_stock_value) &&
                  ((n =
                      this.form.items[e].opening_stock_value -
                      this.form.items[e].default_opening_stock_value),
                  (this.form.items[e].opening_stock =
                      this.form.items[e].default_opening_stock + n),
                  (this.opening_stock_error[e] = !1),
                  (this.item_button = !1));
        },
        onInformation: function (e, t) {
            e.target.checked
                ? "sale" == t
                    ? ((this.sale_information = !1),
                      (this.form.sale_price = ""),
                      (this.form.purchase_information = !0))
                    : ((this.purchase_information = !1),
                      (this.form.purchase_price = ""))
                : "sale" == t
                ? (this.form.purchase_information ||
                      ((this.purchase_information = !1),
                      (this.form.purchase_information = !0)),
                  (this.sale_information = !0))
                : (this.form.sale_information ||
                      ((this.sale_information = !1),
                      (this.form.sale_information = !0)),
                  (this.purchase_information = !0));
            if (e.target.checked == false) {
                this.form.purchase_price =
                    t == "purchase" ? "" : this.form.purchase_price;
                this.form.sale_price = t == "sale" ? "" : this.form.sale_price;
            }
        },
        onType: function (e) {},
        onChangeParentCategory(subcategoriesUrl) {
            this.resetSubCategories();

            let parentId = this.form.parent_category_id;
            if (!parentId) {
                return this.resetSubCategories();
            }

            url = subcategoriesUrl + "/" + parentId;
            let promis = Promise.resolve(axios.get(url));

            promis
                .then((response) => {
                    if (response.data) {
                        this.subcategories = response.data.data;
                    }
                })
                .catch((error) => {
                    this.resetSubCategories();
                });
        },

        onChangeSubCategory: function (baseUrl, selectedId) {
            if (!selectedId) return;

            const url = baseUrl + '/' + selectedId;

            axios.get(url)
                .then(response => {
                    if (response.data && response.data.data) {
                        this.alternative_items = response.data.data;
                    }
                })
                .catch(error => {
                });
        },
        resetSubCategories() {
            this.subcategories = [];
            this.form.marketplace_category_id = "";
        },
        removeTaxElement(e) {
            //if form.tax_ids is empty then return empty array else unset e value from form.tax_ids
            this.$nextTick(function () {
                this.form.tax_ids = this.form.tax_ids.length
                    ? this.form.tax_ids.filter((item) => item !== e)
                    : [];
            });
        },
        removeModifierGroupElement(e) {
            this.$nextTick(function () {
                this.form.modifiers_group_ids = this.form.modifiers_group_ids
                    .length
                    ? this.form.modifiers_group_ids.filter((item) => item !== e)
                    : [];
            });
        },

        async OnClickExhibitionItemDeclaration() {
            // Show initial confirmation dialog
            const result = await Swal.fire({
                title:
                    window.are_confirm
                        .replace(/&lt;/g, "<")
                        .replace(/&gt;/g, ">")
                        .replace(/&#039;/g, "'") ?? "Confirm Declaration",
                html:
                    window.are_confirm_2nd_msg
                        .replace(/&lt;/g, "<")
                        .replace(/&gt;/g, ">")
                        .replace(/&#039;/g, "'") ??
                    "Are you sure you want to finalize the declaration for all items?" +
                        "<br><br><span style='color:red'> Once done, you won't be able to make any sales .</span>",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: window.yes_sure ?? "Yes, I am sure!",
                allowOutsideClick: false,
                allowEscapeKey: false,
                onBeforeOpen: () => {
                    Swal.showLoading();
                },
            });

            if (result.isConfirmed) {
                // Show progress bar
                Swal.fire({
                    title:
                        window.sending_request
                            .replace(/&lt;/g, "<")
                            .replace(/&gt;/g, ">")
                            .replace(/&#039;/g, "'") ?? "Sending Request",
                    html:
                        window.please_wait
                            .replace(/&lt;/g, "<")
                            .replace(/&gt;/g, ">")
                            .replace(/&#039;/g, "'") ?? "Please wait...",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                        // Simulate an asynchronous operation, replace this with your actual API call
                        this.sendRequest().then((response) => {
                            console.log("Request sent", response.data);
                            let data = response.data;
                            // check status of response and show message accordingly
                            if (data.success) {
                                Swal.fire({
                                    title:
                                        window.success
                                            .replace(/&lt;/g, "<")
                                            .replace(/&gt;/g, ">")
                                            .replace(/&#039;/g, "'") ??
                                        "Success",
                                    text:
                                        window.declaration_sent_successfully
                                            .replace(/&lt;/g, "<")
                                            .replace(/&gt;/g, ">")
                                            .replace(/&#039;/g, "'") ??
                                        "Items declaration has been finalized successfully.",
                                    icon: "success",
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                });
                            } else {
                                Swal.fire({
                                    title:
                                        window.error
                                            .replace(/&lt;/g, "<")
                                            .replace(/&gt;/g, ">")
                                            .replace(/&#039;/g, "'") ?? "Error",
                                    text:
                                        data.message
                                            .replace(/&lt;/g, "<")
                                            .replace(/&gt;/g, ">")
                                            .replace(/&#039;/g, "'") ??
                                        "Something went wrong, please try again later.",
                                    icon: "error",
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    customClass: {
                                        container: "small-popup",
                                    },
                                });
                            }
                        });
                    },
                });
            }
        },

        sendRequest() {
            //send request to https://acc.stage.silkysystems.com/147/exhibitions/items-declaration-all
            return axios.get(
                window.url + "/exhibitions/items-declaration-all",
                {
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json",
                    },
                }
            );
        },

        onWarehouseChange: function (e, t) {
            var n = this;
            n.form.items[t].bin_location_id = "";
            e &&
                setTimeout(() => {
                    axios
                        .get(
                            `${this.baseUrl}/inventory/items/getBinLocations/${e}`
                        )
                        .then((response) => {
                            console.log(response);
                            n.form.items[t].warehouse_id = e;
                            n.form.items[t].binlocations = response.data;
                        })
                        .catch(function (e) {});
                }, 250);
        },
        onChangereorder_type(event, index) {
            this.$set(this.form.items, index, {
                ...this.form.items[index],
                reorder_type: null,
                // Optionally reset dependent fields
                vendor_id: "",
                reorder_warehouse_id: "",
            });
            this.$set(this.form.items, index, {
                ...this.form.items[index],
                reorder_type: event,
                // Optionally reset dependent fields
                vendor_id: "",
                reorder_warehouse_id: "",
            });
        },
        // This function is used to get children of selected modifiers group
        // onSelectModifierGroup(e) {
        //     const baseurl = window.location.href;

        //     if (baseurl.includes("inventory/items/create")) {

        //         url = window.location.href.split("/inventory/items/create") + "/inventory/modifiers-group/children";

        //     } else if (baseurl.includes("inventory/items/edit")) {

        //         url = window.location.href.split("/inventory/items/edit") + "/inventory/modifiers-group/children";
        //     }

        //     // let promise = Promise.resolve(axios.get(url));
        //     // send ajax request to get children of selected modifiers group as array
        //     let promise = Promise.resolve(axios.post(url, {"id": e}));

        //     promise.then((response) => {
        //             if (response.data) {
        //                 // this.form.modifiers_ids = response.data.data;
        //                 console.log(response.data);
        //             }
        //         })
        //         .catch((error) => {
        //             // this.resetSubCategories();
        //         });
        // },

        onMadeInSaudi: function(e) {
            if (e.target.checked) {
                this.form.is_made_in_saudi = true;
            } else {
                this.form.is_made_in_saudi = false;
            }
        },
    },
});
