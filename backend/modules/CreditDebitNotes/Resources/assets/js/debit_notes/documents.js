/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */
require("./../../../../../../resources/assets/js/bootstrap");
import Vue from "vue";

import DashboardPlugin from "./../../../../../../resources/assets/js/plugins/dashboard-plugin";
import { addDays, format } from "date-fns";
import {
    setPromiseTimeout,
    getQueryVariable,
} from "./../../../../../../resources/assets/js/plugins/functions";

import Global from "./../../../../../../resources/assets/js/mixins/global";

import Form from "./../../../../../../resources/assets/js/plugins/form";
import BulkAction from "./../../../../../../resources/assets/js/plugins/bulk-action";

// plugin setup
Vue.use(DashboardPlugin);

const app = new Vue({
    el: "#main-body",
    mixins: [Global],
    data: function () {
        return {
            form: new Form("document"),
            bulk_action: new BulkAction("credit-debit-notes::debit-notes"),
            totals: {
                sub: 0,
                item_discount: "",
                discount: "",
                discount_text: !1,
                taxes: [],
                total: 0,
            },
            transaction: [],
            edit: { status: !1, currency: !1, items: 0 },
            colspan: 6,
            discount: !1,
            tax: !1,
            discounts: [],
            tax_id: [],
            items: [],
            selected_items: [],
            taxes: [],
            page_loaded: !1,
            currencies: [],
            min_due_date: !1,
            currency_symbol: {
                name: "US Dollar",
                code: "USD",
                rate: 1,
                precision: 2,
                symbol: "$",
                symbol_first: 1,
                decimal_mark: ".",
                thousands_separator: ",",
            },
            dropdown_visible: !0,
            dynamic_taxes: [],
            show_discount: !1,
            show_discount_text: !0,
            delete_discount: !1,
            regex_condition: ["..", ".,", ",.", ",,"],
            email_template: !1,
            bills: void 0,
            send_to: false,
        };
    },
    mounted: function () {
        if (
            ((this.form.discount_type = "percentage"),
            null != document.getElementById("items") &&
                document.getElementById("items").rows &&
                (this.colspan =
                    document.getElementById("items").rows[0].cells.length - 1),
            this.edit.status || (this.dropdown_visible = !1),
            (this.currency_symbol.rate = this.form.currency_rate))
        ) {
            if (company_currency_code) {
                let default_currency_symbol = null;

                for (let symbol of this.currencies) {
                    if (symbol.code == company_currency_code) {
                        default_currency_symbol = symbol.symbol;
                    }
                }

                this.currency_symbol.symbol = default_currency_symbol;
            }
        }
        "production" == document_app_env && this.onFormCapture();
    },
    methods: {
        onRefFocus: function (e) {
            var t = this.form.items.length - 1;
            this.$refs["items-" + t + "-" + e][0].focus();
        },
        onCalculateTotal: function () {
            var e = parseFloat(this.form.discount),
                t = 0,
                n = 0,
                i = 0,
                r = [],
                o = 0,
                a = this.calculateTotalBeforeDiscountAndTax();
            this.items.forEach(function (s, l) {
                s.total = s.grand_total = s.price * s.quantity;
                var u = a[l],
                    c = s.total - u;
                e &&
                    ("percentage" === this.form.discount_type
                        ? (e > 100 && (e = 100),
                          (t += (u / 100) * e),
                          (u -= (u / 100) * e))
                        : ((t += (a[l] / (a.total / 100)) * (e / 100)),
                          (u -= (a[l] / (a.total / 100)) * (e / 100)))),
                    (s.discount || e) && (s.grand_total = u),
                    this.calculateItemTax(s, r, t + c),
                    (s.total = s.price * s.quantity),
                    (n += c),
                    (i += s.total),
                    (o += s.grand_total),
                    (this.form.items[l].name = s.name),
                    (this.form.items[l].description = s.description),
                    (this.form.items[l].quantity = s.quantity),
                    (this.form.items[l].price = s.price),
                    (this.form.items[l].discount = s.discount),
                    (this.form.items[l].discount_type = s.discount_type),
                    (this.form.items[l].total = s.total);
            }, this),
                (this.totals.item_discount = n),
                (this.totals.discount = t),
                (this.totals.sub = i),
                (this.totals.taxes = r),
                (this.totals.total = o),
                this.form.items.forEach(function (e, t) {
                    for (
                        var n = this.items[t], i = 0, r = Object.entries(n);
                        i < r.length;
                        i++
                    ) {
                        var o = vo(r[i], 2),
                            a = o[0],
                            s = o[1];
                        "add_tax" != a &&
                            "tax_ids" != a &&
                            "add_discount" != a &&
                            void 0 === e[a] &&
                            (e[a] = s);
                    }
                }, this),
                this.currencyConversion();
        },
        calculateItemTax: function (e, t, n) {
            var i = this.dynamic_taxes;
            if (e.tax_ids) {
                var r = 0,
                    o = 0,
                    a = 0,
                    s = [],
                    l = [],
                    u = [],
                    c = [],
                    d = [];
                e.tax_ids.forEach(function (e, t) {
                    for (var n = 0; n < i.length; n++) {
                        var r = i[n];
                        if (e.id == r.id)
                            switch (r.type) {
                                case "inclusive":
                                    s.push({
                                        tax_index: t,
                                        tax_id: r.id,
                                        tax_name: r.title,
                                        tax_rate: r.rate,
                                    });
                                    break;
                                case "compound":
                                    l.push({
                                        tax_index: t,
                                        tax_id: r.id,
                                        tax_name: r.title,
                                        tax_rate: r.rate,
                                    });
                                    break;
                                case "fixed":
                                    u.push({
                                        tax_index: t,
                                        tax_id: r.id,
                                        tax_name: r.title,
                                        tax_rate: r.rate,
                                    });
                                    break;
                                case "withholding":
                                    c.push({
                                        tax_index: t,
                                        tax_id: r.id,
                                        tax_name: r.title,
                                        tax_rate: r.rate,
                                    });
                                    break;
                                default:
                                    d.push({
                                        tax_index: t,
                                        tax_id: r.id,
                                        tax_name: r.title,
                                        tax_rate: r.rate,
                                    });
                            }
                    }
                }, this),
                    s.length &&
                        (s.forEach(function (n) {
                            (e.tax_ids[n.tax_index].price =
                                e.grand_total -
                                e.grand_total / (1 + n.tax_rate / 100)),
                                (r += e.tax_ids[n.tax_index].price),
                                (t = this.calculateTotalsTax(
                                    t,
                                    n.tax_id,
                                    n.tax_name,
                                    e.tax_ids[n.tax_index].price
                                ));
                        }, this),
                        (e.total = parseFloat(e.grand_total - r))),
                    u.length &&
                        u.forEach(function (n) {
                            (e.tax_ids[n.tax_index].price =
                                n.tax_rate * e.quantity),
                                (a += e.tax_ids[n.tax_index].price),
                                (t = this.calculateTotalsTax(
                                    t,
                                    n.tax_id,
                                    n.tax_name,
                                    e.tax_ids[n.tax_index].price
                                ));
                        }, this),
                    (o = s.length ? e.total : e.grand_total),
                    d.length &&
                        d.forEach(function (n) {
                            (e.tax_ids[n.tax_index].price =
                                o * (n.tax_rate / 100)),
                                (a += e.tax_ids[n.tax_index].price),
                                (t = this.calculateTotalsTax(
                                    t,
                                    n.tax_id,
                                    n.tax_name,
                                    e.tax_ids[n.tax_index].price
                                ));
                        }, this),
                    c.length &&
                        c.forEach(function (n) {
                            (e.tax_ids[n.tax_index].price =
                                -o * (n.tax_rate / 100)),
                                (a += e.tax_ids[n.tax_index].price),
                                (t = this.calculateTotalsTax(
                                    t,
                                    n.tax_id,
                                    n.tax_name,
                                    e.tax_ids[n.tax_index].price
                                ));
                        }, this),
                    (e.grand_total += a),
                    l.length &&
                        l.forEach(function (n) {
                            (e.tax_ids[n.tax_index].price =
                                (e.grand_total / 100) * n.tax_rate),
                                (t = this.calculateTotalsTax(
                                    t,
                                    n.tax_id,
                                    n.tax_name,
                                    e.tax_ids[n.tax_index].price
                                )),
                                (e.grand_total += e.tax_ids[n.tax_index].price);
                        }, this),
                    s.length && (e.total += n);
            }
        },
        calculateTotalBeforeDiscountAndTax: function () {
            var e = [],
                t = 0;
            return (
                this.items.forEach(function (n, i) {
                    var r;
                    (r = n.price * n.quantity),
                        n.discount
                            ? "percentage" === n.discount_type
                                ? (n.discount > 100 && (n.discount = 100),
                                  (n.discount_amount = r * (n.discount / 100)))
                                : parseInt(n.discount) > r
                                ? (n.discount_amount = r)
                                : (n.discount_amount = parseFloat(n.discount))
                            : (n.discount_amount = 0),
                        (t += r - n.discount_amount),
                        (e[i] = r - n.discount_amount);
                }),
                (e.total = t),
                e
            );
        },
        calculateTotalsTax: function (e, t, n, i) {
            var r = e.findIndex(function (e) {
                if (e.id === t) return !0;
            }, this);
            return (
                -1 === r
                    ? e.push({ id: t, name: n, total: i })
                    : (e[r].total = parseFloat(e[r].total) + parseFloat(i)),
                e
            );
        },
        onSelectedItem: function (e) {
            this.onAddItem(e);
        },
        onAddItem: function (e) {
            var t = e.item,
                n = e.itemType,
                i = "".concat("newItem" === n ? "name" : "description"),
                r = 1 * t.price,
                o = [];
            t.tax_ids &&
                t.tax_ids.forEach(function (e, n) {
                    this.taxes.includes(e) ||
                        (this.taxes.push(e), (this.taxes[e] = [])),
                        this.taxes[e].push(t.id),
                        o.push({ id: e, price: 10 });
                }, this),
                this.form.items.push({
                    item_id: t.id,
                    name: t.name,
                    description: t.description,
                    quantity: 1,
                    price: t.price,
                    tax_ids: t.tax_ids,
                    discount: 0,
                    total: r,
                }),
                this.items.push({
                    item_id: t.id,
                    name: t.name,
                    description: t.description,
                    quantity: 1,
                    price: t.price,
                    add_tax: !1,
                    tax_ids: o,
                    add_discount: !1,
                    discount: 0,
                    discount_amount: 0,
                    total: r,
                }),
                setTimeout(
                    function () {
                        this.onRefFocus(i);
                    }.bind(this),
                    100
                ),
                setTimeout(
                    function () {
                        this.onCalculateTotal();
                    }.bind(this),
                    800
                );
        },
        onSelectedTax: function (e) {
            var t;
            this.tax_id &&
                (this.dynamic_taxes.forEach(function (e) {
                    e.id == this.tax_id && (t = e);
                }, this),
                this.items[e].tax_ids.push({
                    id: t.id,
                    name: t.title,
                    price: 0,
                }),
                this.form.items[e].tax_ids.push(this.tax_id),
                this.taxes.includes(this.tax_id) ||
                    (this.taxes[this.tax_id] = []),
                this.taxes[this.tax_id].push(this.items[e].item_id),
                (this.tax_id = ""),
                this.onCalculateTotal());
        },
        onDeleteItem: function (e) {
            this.items.splice(e, 1),
                this.form.items.splice(e, 1),
                this.onCalculateTotal();
        },
        onAddLineDiscount: function (e) {
            (this.items[e].discount_type = "percentage"),
                (this.items[e].add_discount = !0);
        },
        onChangeDiscountType: function (e) {
            (this.form.discount_type = e),
                this.onAddTotalDiscount(),
                this.onCalculateTotal();
        },
        onChangeLineDiscountType: function (e, t) {
            (this.items[e].discount_type = t), this.onCalculateTotal();
        },
        onAddTotalDiscount: function () {
            var e = document.getElementById("pre-discount").value;
            "percentage" === this.form.discount_type
                ? e < 0
                    ? (e = 0)
                    : e > 100 && (e = 100)
                : e < 0
                ? (e = 0)
                : e > this.totals.sub && (e = this.totals.sub),
                (document.getElementById("pre-discount").value = e),
                (this.form.discount = e),
                (this.discount = !1),
                this.onCalculateTotal();
        },
        onDeleteDiscount: function (e) {
            (this.items[e].add_discount = !1),
                (this.items[e].discount = 0),
                this.onCalculateTotal();
        },
        onAddTax: function (e) {
            this.items[e].add_tax = !0;
        },
        onAddDiscount: function () {
            (this.show_discount = !this.show_discount),
                this.show_discount &&
                    ((this.show_discount_text = !1),
                    (this.delete_discount = !0));
        },
        onRemoveDiscountArea: function () {
            (this.show_discount = !1),
                (this.show_discount_text = !0),
                (this.discount = !1),
                (this.delete_discount = !1);
        },
        onDeleteTax: function (e, t) {
            "999" != t
                ? (this.items[e].tax_ids.splice(t, 1),
                  this.form.items[e].tax_ids.splice(t, 1),
                  this.onCalculateTotal())
                : (this.items[e].add_tax = !1);
        },
        onBindingItemField: function (e, t) {
            this.form.items[e][t] = this.items[e][t];
        },
        onEmail: function (e) {
            var i = this;
            return mo(
                t().mark(function r() {
                    var o, a;
                    return t().wrap(function (t) {
                        for (;;)
                            switch ((t.prev = t.next)) {
                                case 0:
                                    (o = {
                                        modal: !1,
                                        route: e,
                                        title: "",
                                        html: "",
                                        buttons: {},
                                    }),
                                        (a = Promise.resolve(
                                            window.axios.get(o.route)
                                        )),
                                        i.email_template &&
                                            (a = Promise.resolve(
                                                window.axios.get(o.route, {
                                                    params: {
                                                        email_template:
                                                            i.email_template,
                                                    },
                                                })
                                            )),
                                        (i.email_template = !1),
                                        a
                                            .then(function (e) {
                                                (o.modal = !0),
                                                    (o.title =
                                                        e.data.data.title),
                                                    (o.html = e.data.html),
                                                    (o.buttons =
                                                        e.data.data.buttons),
                                                    (i.component =
                                                        n.default.component(
                                                            "add-new-component",
                                                            function (e, t) {
                                                                e({
                                                                    template:
                                                                        '<div id="dynamic-email-component"><akaunting-modal-add-new modal-dialog-class="max-w-screen-md" :show="email.modal" @submit="onSubmit" @cancel="onCancel" :buttons="email.buttons" :title="email.title" :is_component=true :message="email.html"></akaunting-modal-add-new></div>',
                                                                    mixins: [
                                                                        io.Z,
                                                                    ],
                                                                    data: function () {
                                                                        return {
                                                                            form: {},
                                                                            email: o,
                                                                        };
                                                                    },
                                                                    methods: {
                                                                        onSubmit:
                                                                            function (
                                                                                e
                                                                            ) {
                                                                                this.$emit(
                                                                                    "submit",
                                                                                    e
                                                                                ),
                                                                                    e.submit();
                                                                            },
                                                                        onCancel:
                                                                            function () {
                                                                                (this.email.modal =
                                                                                    !1),
                                                                                    (this.email.html =
                                                                                        null),
                                                                                    document.body.classList.remove(
                                                                                        "overflow-y-hidden",
                                                                                        "overflow-overlay",
                                                                                        "-ml-4"
                                                                                    );
                                                                            },
                                                                    },
                                                                });
                                                            }
                                                        ));
                                            })
                                            .catch(function (e) {})
                                            .finally(function () {});
                                case 5:
                                case "end":
                                    return t.stop();
                            }
                    }, r);
                })
            )();
        },
        onChangeCurrency: function (e) {
            var t = this;
            if (this.edit.status && this.edit.currency <= 2)
                this.edit.currency++;
            else {
                if (!this.currencies.length)
                    Promise.resolve(
                        window.axios.get(url + "/settings/currencies")
                    )
                        .then(function (e) {
                            e.data.success && (t.currencies = e.data.data);
                        })
                        .catch(function (n) {
                            t.onChangeCurrency(e);
                        });
                this.currencies.forEach(function (t, n) {
                    e == t.code &&
                        ((this.currency = t),
                        (this.form.currency_code = t.code),
                        (this.form.currency_rate = t.rate),
                        this.currencyConversion()),
                        company_currency_code == t.code &&
                            (this.currency_symbol = t);
                }, this);
            }
        },
        setDueMinDate: function (e) {
            this.min_due_date = e;
        },
        onChangeContactCard: function (e) {
            (this.form.contact_id = e.id),
                (this.form.contact_name = e.title
                    ? e.title
                    : e.display_name
                    ? e.display_name
                    : e.name),
                (this.form.contact_email = e.email ? e.email : ""),
                (this.form.contact_tax_number = e.tax_number
                    ? e.tax_number
                    : ""),
                (this.form.contact_phone = e.phone ? e.phone : ""),
                (this.form.contact_address = e.address ? e.address : "");
            var t = e.currency_code ? e.currency_code : this.form.currency_code;
            this.onChangeCurrency(t), this.fetchBills(e.id);
        },
        fetchBills: function (e) {
            var t = this;
            e &&
                e !== parseInt(this.form.original_contact_id) &&
                ((this.form.bill_id = null),
                (this.form.original_contact_id = e),
                axios
                    .get(
                        url +
                            "/credit-debit-notes/vendors/".concat(
                                e,
                                "/bills?status[]=received&status[]=partial&status[]=paid"
                            )
                    )
                    .then(function (e) {
                        t.bills = e.data;
                    })
                    .catch(function (e) {
                        console.log(
                            "Error while getting vendor's bills",
                            (function (e) {
                                for (var t = 1; t < arguments.length; t++) {
                                    var n =
                                        null != arguments[t]
                                            ? arguments[t]
                                            : {};
                                    t % 2
                                        ? ho(Object(n), !0).forEach(function (
                                              t
                                          ) {
                                              fo(e, t, n[t]);
                                          })
                                        : Object.getOwnPropertyDescriptors
                                        ? Object.defineProperties(
                                              e,
                                              Object.getOwnPropertyDescriptors(
                                                  n
                                              )
                                          )
                                        : ho(Object(n)).forEach(function (t) {
                                              Object.defineProperty(
                                                  e,
                                                  t,
                                                  Object.getOwnPropertyDescriptor(
                                                      n,
                                                      t
                                                  )
                                              );
                                          });
                                }
                                return e;
                            })({}, e)
                        );
                    }));
        },
        currencyConversion() {
            setTimeout(() => {
                if (document.querySelectorAll(".js-conversion-input")) {
                    let currency_input = document.querySelectorAll(
                        ".js-conversion-input"
                    );

                    for (let input of currency_input) {
                        input.setAttribute("size", input.value.length);
                    }
                }
            }, 250);
        },
        onBeforeUnload: function () {
            window.onbeforeunload = function () {
                return "Are you sure you want to leave this page";
            };
        },
        onFormCapture: function () {
            var e = this,
                t = document.querySelector("form");
            t &&
                "document" == t.getAttribute("id") &&
                (t
                    .querySelectorAll(
                        'input, textarea, select, ul, li, a, [type="button"]'
                    )
                    .forEach(function (t) {
                        t.addEventListener("click", function () {
                            e.onBeforeUnload();
                        });
                    }),
                t.querySelectorAll('[type="submit"]').forEach(function (e) {
                    e.addEventListener("click", function () {
                        window.onbeforeunload = null;
                    });
                }));
        },
        onRefund: function () {
            var e = this;
            return mo(
                t().mark(function i() {
                    var r, o;
                    return t().wrap(function (t) {
                        for (;;)
                            switch ((t.prev = t.next)) {
                                case 0:
                                    (r =
                                        document.getElementById(
                                            "document_id"
                                        ).value),
                                        (o = {
                                            modal: !1,
                                            url:
                                                url +
                                                "/credit-debit-notes/modals/debit-notes/" +
                                                r +
                                                "/refund-transactions/create",
                                            title: "",
                                            html: "",
                                            buttons: {},
                                        }),
                                        Promise.resolve(
                                            window.axios.get(o.url)
                                        ).then(function (t) {
                                            (o.modal = !0),
                                                (o.title = t.data.data.title),
                                                (o.html = t.data.html),
                                                (o.buttons =
                                                    t.data.data.buttons),
                                                (e.component =
                                                    n.default.component(
                                                        "add-new-component",
                                                        function (e, t) {
                                                            e({
                                                                template:
                                                                    '<div id="dynamic-use-credits-component"><akaunting-modal-add-new modal-dialog-class="modal-md" :show="refund.modal" @submit="onSubmit" @cancel="onCancel" :buttons="refund.buttons" :title="refund.title" :is_component=true :message="refund.html"></akaunting-modal-add-new></div>',
                                                                components: {
                                                                    AkauntingModalAddNew:
                                                                        uo.Z,
                                                                },
                                                                data: function () {
                                                                    return {
                                                                        form: {},
                                                                        refund: o,
                                                                    };
                                                                },
                                                                methods: {
                                                                    onSubmit:
                                                                        function (
                                                                            e
                                                                        ) {
                                                                            var t =
                                                                                this;
                                                                            (this.form =
                                                                                e),
                                                                                (this.form.response =
                                                                                    {}),
                                                                                (this.loading =
                                                                                    !0);
                                                                            var n =
                                                                                this.form.data();
                                                                            FormData.prototype.appendRecursive =
                                                                                function (
                                                                                    e
                                                                                ) {
                                                                                    var t =
                                                                                        arguments.length >
                                                                                            1 &&
                                                                                        void 0 !==
                                                                                            arguments[1]
                                                                                            ? arguments[1]
                                                                                            : null;
                                                                                    for (var n in e)
                                                                                        t
                                                                                            ? "object" ==
                                                                                                  co(
                                                                                                      e[
                                                                                                          n
                                                                                                      ]
                                                                                                  ) ||
                                                                                              e[
                                                                                                  n
                                                                                              ]
                                                                                                  .constructor ===
                                                                                                  Array
                                                                                                ? this.appendRecursive(
                                                                                                      e[
                                                                                                          n
                                                                                                      ],
                                                                                                      t +
                                                                                                          "[" +
                                                                                                          n +
                                                                                                          "]"
                                                                                                  )
                                                                                                : this.append(
                                                                                                      t +
                                                                                                          "[" +
                                                                                                          n +
                                                                                                          "]",
                                                                                                      e[
                                                                                                          n
                                                                                                      ]
                                                                                                  )
                                                                                            : "object" ==
                                                                                                  co(
                                                                                                      e[
                                                                                                          n
                                                                                                      ]
                                                                                                  ) ||
                                                                                              e[
                                                                                                  n
                                                                                              ]
                                                                                                  .constructor ===
                                                                                                  Array
                                                                                            ? this.appendRecursive(
                                                                                                  e[
                                                                                                      n
                                                                                                  ],
                                                                                                  n
                                                                                              )
                                                                                            : this.append(
                                                                                                  n,
                                                                                                  e[
                                                                                                      n
                                                                                                  ]
                                                                                              );
                                                                                };
                                                                            var i =
                                                                                new FormData();
                                                                            i.appendRecursive(
                                                                                n
                                                                            ),
                                                                                window
                                                                                    .axios(
                                                                                        {
                                                                                            method: this
                                                                                                .form
                                                                                                .method,
                                                                                            url: this
                                                                                                .form
                                                                                                .action,
                                                                                            data: i,
                                                                                            headers:
                                                                                                {
                                                                                                    "X-CSRF-TOKEN":
                                                                                                        window
                                                                                                            .Laravel
                                                                                                            .csrfToken,
                                                                                                    "X-Requested-With":
                                                                                                        "XMLHttpRequest",
                                                                                                    "Content-Type":
                                                                                                        "multipart/form-data",
                                                                                                },
                                                                                        }
                                                                                    )
                                                                                    .then(
                                                                                        function (
                                                                                            e
                                                                                        ) {
                                                                                            e
                                                                                                .data
                                                                                                .success &&
                                                                                                e
                                                                                                    .data
                                                                                                    .redirect &&
                                                                                                ((t.form.loading =
                                                                                                    !0),
                                                                                                (window.location.href =
                                                                                                    e.data.redirect)),
                                                                                                e
                                                                                                    .data
                                                                                                    .error &&
                                                                                                    ((t.form.loading =
                                                                                                        !1),
                                                                                                    (t.form.response =
                                                                                                        e.data));
                                                                                        }
                                                                                    )
                                                                                    .catch(
                                                                                        function (
                                                                                            e
                                                                                        ) {
                                                                                            (t.form.loading =
                                                                                                !1),
                                                                                                t.form.onFail(
                                                                                                    e
                                                                                                ),
                                                                                                (t.method_show_html =
                                                                                                    e.message);
                                                                                        }
                                                                                    );
                                                                        },
                                                                    onCancel:
                                                                        function () {
                                                                            (this.refund.modal =
                                                                                !1),
                                                                                (this.refund.html =
                                                                                    null),
                                                                                document.body.classList.remove(
                                                                                    "modal-open"
                                                                                );
                                                                        },
                                                                },
                                                            });
                                                        }
                                                    ));
                                        });
                                case 4:
                                case "end":
                                    return t.stop();
                            }
                    }, i);
                })
            )();
        },
        onSubmitViaSendEmail: function () {
            (this.form.senddocument = !0), this.onSubmit();
        },
        onChangeBillID: function (e) {
            if (!e) {
                return;
            }

            var self = this;
            axios
                .get(url + "/credit-debit-notes/purchases/bills/" + e + "/items")
                .then(function (response) {
                    console.log("API Response:", response);
                    self.items = [];
                    response.data.bill.items.forEach(function (item) {
                        item.id = item.item_id;
                        self.onAddItem({ item: item });
                    });
                })
                .catch(function (error) {
                    console.log("API Error:", error);
                });
        },
    },
    created: function () {
        if (
            ((this.form.items = []),
            "undefined" != typeof document_items &&
                document_items &&
                ((this.edit.status = !0),
                (this.edit.currency = 1),
                document_items.forEach(function (e) {
                    this.form.items.push({
                        item_id: e.item_id,
                        name: e.name,
                        description:
                            null === e.description ? "" : e.description,
                        quantity: e.quantity,
                        price: e.price.toFixed(2),
                        tax_ids: e.tax_ids,
                        discount: e.discount_rate,
                        discount_type: e.discount_type,
                        total: e.total.toFixed(2),
                    }),
                        e.tax_ids &&
                            e.tax_ids.forEach(function (t, n) {
                                this.taxes.includes(t) ||
                                    (this.taxes.push(t), (this.taxes[t] = [])),
                                    this.taxes[t].push(e.id);
                            }, this);
                    var t = [];
                    e.taxes.forEach(function (e) {
                        t.push({
                            id: e.tax_id,
                            name: e.name,
                            price: e.amount.toFixed(2),
                        });
                    }),
                        this.items.push({
                            item_id: e.item_id,
                            name: e.name,
                            description:
                                null === e.description ? "" : e.description,
                            quantity: e.quantity,
                            price: e.price.toFixed(2),
                            add_tax: !1,
                            tax_ids: t,
                            add_discount: !!e.discount_rate,
                            discount: e.discount_rate,
                            discount_type: e.discount_type,
                            total: e.total.toFixed(2),
                        });
                }, this),
                this.items.forEach(function (e) {
                    e.tax_ids.forEach(function (e) {
                        var t = this.totals.taxes.findIndex(function (t) {
                            if (t.id === e.id) return !0;
                        }, this);
                        -1 === t
                            ? this.totals.taxes.push({
                                  id: e.id,
                                  name: e.name,
                                  total: e.price,
                              })
                            : (this.totals.taxes[t].total =
                                  parseFloat(this.totals.taxes[t].total) +
                                  parseFloat(e.price));
                    }, this);
                }, this)),
            "undefined" != typeof document_currencies &&
                document_currencies &&
                ((this.currencies = document_currencies),
                this.currencies.forEach(function (e, t) {
                    document_default_currency == e.code &&
                        ((this.currency = e),
                        (this.form.currency_code = e.code));
                }, this)),
            "undefined" != typeof document_taxes &&
                document_taxes &&
                (this.dynamic_taxes = document_taxes),
            (function (e) {
                for (
                    var t = window.location.search.substring(1).split("&"),
                        n = 0;
                    n < t.length;
                    n++
                ) {
                    var i = t[n].split("=");
                    if (i[0] == e) return i[1];
                }
                return !1;
            })("senddocument"))
        ) {
            var e = window.location.toString();
            if (e.indexOf("?") > 0) {
                var t = e.substring(0, e.indexOf("?"));
                window.history.replaceState({}, document.title, t);
            }
            var n = document.getElementById("senddocument_route").value;
            this.onEmail(n);
        }
        this.page_loaded = !0;
    },
    watch: {
        "form.discount": function (newVal, oldVal) {
            if (newVal != "" && newVal.search("^(?=.*?[0-9])[0-9.,]+$") !== 0) {
                this.form.discount = oldVal;
                this.form.discount = this.form.discount.replace(",", ".");

                return;
            }

            for (let item of this.regex_condition) {
                if (this.form.discount.includes(item)) {
                    const removeLastChar = newVal.length - 1;
                    const inputShown = newVal.slice(0, removeLastChar);

                    this.form.discount = inputShown;
                }
            }

            this.form.discount = this.form.discount.replace(",", ".");
        },

        "form.loading": function (newVal, oldVal) {
            if (!newVal) {
                this.send_to = false;
            }
        },
    },
});
