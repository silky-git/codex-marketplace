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
            form: new Form("item-group"),
            bulk_action: new BulkAction("items-groups"),
            selected_variants: [],
            variant_values: [],
            selected_values: [],
            values: [],
            add_variant_disabled: !1,
            select_all: [],
            subcategories: [],
            selected_modifiers: [],
            modifier_values: [],
            selected_modifier_values: [],
            add_modifier_disabled: !1,
            selected_sideItems: [],
            sideItem_values: [],
            selected_sideItem_values: [],
            add_sideItem_disabled: !1,
        };
    },

    mounted: function () {
        if (subcategories) {
            this.subcategories = subcategories;
        }

        if (
            ((this.form.items = []),
            (this.form.variants = []),
            (this.form.modifiers = []),
            (this.form.sideItems = []),
            "undefined" != typeof items_group && items_group)
        ) {
            var e = [];
            items_group.forEach(function (t) {
                var n = t.item,
                    i = t.inventory_item;
                e.push({
                    item_id: n.id,
                    name: n.name,
                    sku: i.sku,
                    opening_stock: i.opening_stock,
                    opening_stock_value: i.opening_stock_value,
                    variant_id: t.variant_id,
                    variant_value_id: t.variant_value_id,
                    modifier_id: t.modifier_id,
                    modifier_value_id: t.modifier_value_id,
                    sideItem_id: t.sideItem_id,
                    sideItem_value_id: t.sideItem_value_id,
                    sale_price: n.sale_price,
                    purchase_price: n.purchase_price,
                    reorder_level: i.reorder_level,
                    warehouse_id: i.warehouse_id,
                    barcode: i.barcode,
                });
            }),
                (this.form.items = e);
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
                  })));

        this.form.method &&
            ("undefined" != typeof select_modifiers && select_modifiers
                ? (select_modifiers.forEach(function (e) {
                      console.log(e);
                      this.form.modifiers.push({
                          modifier_id: e.modifier_id,
                          modifier_values: e.modifier_value_id,
                      }),
                          this.selected_modifier_values.push(
                              e.modifier_value_id
                          ),
                          this.selected_modifiers.push({
                              modifier_id: e.modifier_id,
                              modifier_values: e.modifier_value_id,
                          });
                  }, this),
                  this.form.modifiers.forEach(function (e, t) {
                      e.modifier_values.forEach(function (e, n) {
                          this.form.modifiers[t].modifier_values[n] =
                              parseInt(e);
                      }, this);
                  }, this))
                : (this.form.modifiers.push({
                      modifier_id: "",
                      modifier_values: [],
                  }),
                  this.selected_modifiers.push({
                      modifier_id: "",
                      modifier_values: [],
                  })));

        this.form.method &&
            ("undefined" != typeof select_sideItems && select_sideItems
                ? (select_sideItems.forEach(function (e) {
                      this.form.sideItems.push({
                          sideItem_id: e.sideItem_id,
                          sideItem_values: e.sideItem_value_id,
                      }),
                          this.selected_sideItem_values.push(
                              e.sideItem_value_id
                          ),
                          this.selected_sideItems.push({
                              sideItem_id: e.sideItem_id,
                              sideItem_values: e.sideItem_value_id,
                          });
                  }, this),
                  this.form.sideItems.forEach(function (e, t) {
                      e.sideItem_values.forEach(function (e, n) {
                          this.form.sideItems[t].sideItem_values[n] =
                              parseInt(e);
                      }, this);
                  }, this))
                : (this.form.sideItems.push({
                      sideItem_id: "",
                      sideItem_values: [],
                  }),
                  this.selected_sideItems.push({
                      sideItem_id: "",
                      sideItem_values: [],
                  })));
    },
    methods: {
        getVariantsValue: function (e, t) {
            var n = this;
            e &&
                axios
                    .get(url + "/inventory/item-groups/getVariantValues/" + e)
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
            var t = this;
            this.form.variants.splice(e, 1),
                this.selected_variants.splice(e, 1),
                this.form.variants.length >= 3
                    ? (this.add_variant_disabled = !0)
                    : (this.add_variant_disabled = !1),
                this.$nextTick(function () {
                    t.form.variants.length > 1
                        ? t.setMultiVariantLines()
                        : 0 == t.form.variants.length && (t.form.items = []);
                });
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
                (this.select_all[e][t] =
                    this.selected_variants[e].variant_values[t].value),
                    this.$nextTick(function () {
                        if (n.form.variants.length > 1)
                            n.setMultiVariantLines(e);
                        else {
                            if (n.form.items.length > n.select_all[e].length)
                                return;
                            var i = [],
                                r = n.selected_variants[e].variant_values,
                                o = Object.keys(n.form.item_backup[0]),
                                a = n.form.variants[0].variant_id;
                            o.forEach(function (n) {
                                "name" == n &&
                                    this.select_all[e][t].forEach(function (e) {
                                        r.forEach(function (t) {
                                            t.value === e &&
                                                (i[n] =
                                                    name +
                                                    " (" +
                                                    t.label +
                                                    ")");
                                        });
                                    }),
                                    "variant_value_id" == n &&
                                        this.select_all[e][t].forEach(function (
                                            e
                                        ) {
                                            r.forEach(function (t) {
                                                t.value === e &&
                                                    ((i[n] = []),
                                                    (i[n][0] = t.value));
                                            }),
                                                (i.variant_id = []),
                                                (i.variant_id[0] = a);
                                        });
                            }, n),
                                n.form.items.push(Object.assign({}, i));
                        }
                    });
            this.form.variants[e].variant_values = this.select_all[e];
        },
        onAddVariantValue: function (e, t) {
            var n = this;
            "" != e &&
                ((this.selected_values[t] = e),
                (this.selected_variants[t].selected_values = e),
                this.$nextTick(function () {
                    if (n.form.variants.length > 1) n.setMultiVariantLines(t);
                    else {
                        if (n.form.items.length > e.length) return;
                        n.setSingleVariantLines(e, t);
                    }
                }));
        },
        onDeleteVariantValue: function (e) {
            var t = this,
                n = null;
            this.form.items.forEach(function (t, i) {
                e == t.variant_value_id && (n = i);
            }),
                this.$nextTick(function () {
                    1 == t.form.variants.length && t.form.items.splice(n, 1);
                });
        },
        setSingleVariantLines: function (e, t) {
            if (this.selected_variants.length) {
                var n = [],
                    i = this.selected_variants[t].variant_values,
                    r = Object.keys(this.form.item_backup[0]),
                    o = this.form.name,
                    a = this.form.variants[0].variant_id;
                r.forEach(function (t) {
                    "name" == t &&
                        e.forEach(function (e) {
                            i.forEach(function (i) {
                                i.value === e &&
                                    (n[t] = o + " (" + i.label + ")");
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
                }),
                    this.form.items.push(Object.assign({}, n));
            }
        },
        setMultiVariantLines: function () {
            var e = [],
                t = [],
                n = [],
                i = this.form.name;
            this.selected_values.forEach(function (t, n) {
                (e[n] = []),
                    (e[n].total = 1),
                    this.selected_values.forEach(function (t, i) {
                        ((n <= i && 0 !== n) || 0 == n) &&
                            (e[n].total *= t.length);
                    }, this);
            }, this),
                this.selected_values.forEach(function (i, r) {
                    var o = 0;
                    (n[r] = []),
                        (t[r] = e[r].total / i.length),
                        i.forEach(function (e, i) {
                            var a;
                            for (a = 1; a <= t[r]; a++) (n[r][o] = e), o++;
                        }, this);
                }, this),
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
            }, this),
                s.forEach(function (e, t) {
                    a[t] = e.variant_id;
                }),
                (this.form.items = []);
            var l,
                u = [];
            for (l = 0; l < r.length; l++)
                (u.name = i + " (" + o[l] + ")"),
                    (u.variant_value_id = r[l]),
                    (u.variant_id = a),
                    this.form.items.push(Object.assign({}, u));
        },

        onChangeParentCategory(subcategoriesUrl) {
            this.resetSubCategories();

            let parentId = this.form.parent_category_id;
            if (!parentId) {
                return this.resetSubCategories();
            }

            let catUrl = subcategoriesUrl + "/" + parentId;
            let promis = Promise.resolve(axios.get(catUrl));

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
        resetSubCategories() {
            this.subcategories = [];
            this.form.marketplace_category_id = "";
        },

        // modifiers methods
        getModifiersValue: function (e, t) {
            var n = this;
            e &&
                axios
                    .get(url + "/inventory/item-groups/getModifierValues/" + e)
                    .then(function (i) {
                        (n.selected_modifiers[t].modifier_id = e),
                            (n.selected_modifiers[t].modifier_values =
                                i.data.values);
                    })
                    .catch(function (e) {});
        },
        onAddModifier: function () {
            this.form.modifiers.push({
                modifier_id: "",
                modifier_values: [],
            }),
                this.selected_modifiers.push({
                    modifier_id: "",
                    modifier_values: [],
                    selected_modifier_values: [],
                }),
                this.form.modifiers.length >= 3
                    ? (this.add_modifier_disabled = !0)
                    : (this.add_modifier_disabled = !1);
        },
        setMultiModifierLines: function () {
            var e = [],
                t = [],
                n = [],
                i = this.form.name;
            this.selected_modifier_values.forEach(function (t, n) {
                (e[n] = []),
                    (e[n].total = 1),
                    this.selected_modifier_values.forEach(function (t, i) {
                        ((n <= i && 0 !== n) || 0 == n) &&
                            (e[n].total *= t.length);
                    }, this);
            }, this),
                this.selected_modifier_values.forEach(function (i, r) {
                    var o = 0;
                    (n[r] = []),
                        (t[r] = e[r].total / i.length),
                        i.forEach(function (e, i) {
                            var a;
                            for (a = 1; a <= t[r]; a++) (n[r][o] = e), o++;
                        }, this);
                }, this),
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
                s = this.selected_modifiers;
            n.forEach(function (e, t) {
                e.forEach(function (e, n) {
                    r[n] || (r[n] = []),
                        (r[n][t] = e),
                        s.forEach(function (t) {
                            t.modifier_values.forEach(function (t) {
                                o[n] || (o[n] = []),
                                    t.value == e &&
                                        (o[n].length
                                            ? (o[n] += " - " + t.label)
                                            : (o[n] += t.label));
                            }, this);
                        }, this);
                }, this);
            }, this),
                s.forEach(function (e, t) {
                    a[t] = e.modifier_id;
                }),
                (this.form.items = []);
            var l,
                u = [];
            for (l = 0; l < r.length; l++)
                (u.name = i + " (" + o[l] + ")"),
                    (u.modifier_value_id = r[l]),
                    (u.modifier_id = a),
                    this.form.items.push(Object.assign({}, u));
        },
        onAddModifierValue: function (e, t) {
            var n = this;
            "" != e &&
                ((this.selected_modifier_values[t] = e),
                (this.selected_modifiers[t].selected_modifier_values = e),
                this.$nextTick(function () {
                    if (n.form.modifiers.length > 1) n.setMultiModifierLines(t);
                    else {
                        if (n.form.items.length > e.length) return;
                        n.setSingleModifierLines(e, t);
                    }
                }));
        },
        setSingleModifierLines: function (e, t) {
            if (this.selected_modifiers.length) {
                var n = [],
                    i = this.selected_modifiers[t].modifier_values,
                    r = Object.keys(this.form.item_backup[0]),
                    o = this.form.name,
                    a = this.form.modifiers[0].modifier_id;
                r.forEach(function (t) {
                    "name" == t &&
                        e.forEach(function (e) {
                            i.forEach(function (i) {
                                i.value === e &&
                                    (n[t] = o + " (" + i.label + ")");
                            });
                        }),
                        "modifier_value_id" == t &&
                            e.forEach(function (e) {
                                i.forEach(function (i) {
                                    i.value === e &&
                                        ((n[t] = []), (n[t][0] = i.value));
                                }),
                                    (n.modifier_id = []),
                                    (n.modifier_id[0] = a);
                            });
                }),
                    this.form.items.push(Object.assign({}, n));
            }
        },

        //side items methods
        getSideItemsValue: function (e, t) {
            var n = this;
            e &&
                axios
                    .get(url + "/inventory/item-groups/getSideItemValues/" + e)
                    .then(function (i) {
                        (n.selected_sideItems[t].sideItem_id = e),
                            (n.selected_sideItems[t].sideItem_values =
                                i.data.values);
                    })
                    .catch(function (e) {});
        },
        onAddSideItem: function () {
            this.form.sideItems.push({
                sideItem_id: "",
                sideItem_values: [],
            }),
                this.selected_sideItems.push({
                    sideItem_id: "",
                    sideItem_values: [],
                    selected_sideItem_values: [],
                }),
                this.form.sideItems.length >= 3
                    ? (this.add_sideItem_disabled = !0)
                    : (this.add_sideItem_disabled = !1);
        },
        onDeleteSideItem: function (e) {
            var t = this;
            this.form.sideItems.splice(e, 1),
                this.selected_sideItems.splice(e, 1),
                this.form.sideItems.length >= 3
                    ? (this.add_sideItem_disabled = !0)
                    : (this.add_sideItem_disabled = !1),
                this.$nextTick(function () {
                    t.form.sideItems.length > 1
                        ? t.setMultiSideItemLines()
                        : 0 == t.form.sideItems.length && (t.form.items = []);
                });
        },
        setMultiSideItemLines: function () {
            var e = [],
                t = [],
                n = [],
                i = this.form.name;
            this.selected_sideItem_values.forEach(function (t, n) {
                (e[n] = []),
                    (e[n].total = 1),
                    this.selected_sideItem_values.forEach(function (t, i) {
                        ((n <= i && 0 !== n) || 0 == n) &&
                            (e[n].total *= t.length);
                    }, this);
            }, this),
                this.selected_sideItem_values.forEach(function (i, r) {
                    var o = 0;
                    (n[r] = []),
                        (t[r] = e[r].total / i.length),
                        i.forEach(function (e, i) {
                            var a;
                            for (a = 1; a <= t[r]; a++) (n[r][o] = e), o++;
                        }, this);
                }, this),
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
                s = this.selected_sideItems;
            n.forEach(function (e, t) {
                e.forEach(function (e, n) {
                    r[n] || (r[n] = []),
                        (r[n][t] = e),
                        s.forEach(function (t) {
                            t.sideItem_values.forEach(function (t) {
                                o[n] || (o[n] = []),
                                    t.value == e &&
                                        (o[n].length
                                            ? (o[n] += " - " + t.label)
                                            : (o[n] += t.label));
                            }, this);
                        }, this);
                }, this);
            }, this),
                s.forEach(function (e, t) {
                    a[t] = e.sideItem_id;
                }),
                (this.form.items = []);
            var l,
                u = [];
            for (l = 0; l < r.length; l++)
                (u.name = i + " (" + o[l] + ")"),
                    (u.sideItem_value_id = r[l]),
                    (u.sideItem_id = a),
                    this.form.items.push(Object.assign({}, u));
        },
        onAddSideItemValue: function (e, t) {
            var n = this;
            "" != e &&
                ((this.selected_sideItem_values[t] = e),
                (this.selected_sideItems[t].selected_sideItem_values = e),
                this.$nextTick(function () {
                    if (n.form.sideItems.length > 1) n.setMultiSideItemLines(t);
                    else {
                        if (n.form.items.length > e.length) return;
                        n.setSingleSideItemLines(e, t);
                    }
                }));
        },
        setSingleSideItemLines: function (e, t) {
            if (this.selected_sideItems.length) {
                var n = [],
                    i = this.selected_sideItems[t].sideItem_values,
                    r = Object.keys(this.form.item_backup[0]),
                    o = this.form.name,
                    a = this.form.sideItems[0].sideItem_id;
                r.forEach(function (t) {
                    "name" == t &&
                        e.forEach(function (e) {
                            i.forEach(function (i) {
                                i.value === e &&
                                    (n[t] = o + " (" + i.label + ")");
                            });
                        }),
                        "sideItem_value_id" == t &&
                            e.forEach(function (e) {
                                i.forEach(function (i) {
                                    i.value === e &&
                                        ((n[t] = []), (n[t][0] = i.value));
                                }),
                                    (n.sideItem_id = []),
                                    (n.sideItem_id[0] = a);
                            });
                }),
                    this.form.items.push(Object.assign({}, n));
            }
        },
    },
});
