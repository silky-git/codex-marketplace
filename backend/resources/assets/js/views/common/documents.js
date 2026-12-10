/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */
require("./../../bootstrap");
import Vue from "vue";

import DashboardPlugin from "./../../plugins/dashboard-plugin";
import { addDays, format } from "date-fns";
import { setPromiseTimeout, getQueryVariable } from "./../../plugins/functions";

import Global from "./../../mixins/global";

import Form from "./../../plugins/form";
import BulkAction from "./../../plugins/bulk-action";

// plugin setup
Vue.use(DashboardPlugin);

const app = new Vue({
    el: "#main-body",

    mixins: [Global],

    data: function () {
        return {
            TEST: [],
            form: new Form("document"),
            bulk_action: new BulkAction("documents"),
            totals: {
                sub: 0,
                item_discount: "",
                discount: "",
                discount_text: false,
                taxes: [],
                total: 0,
                total_before_tax: 0,
                first_tax: 0,
            },
            transaction: [],
            edit: {
                status: false,
                currency: false,
                items: 0,
            },
            colspan: 6,
            discount: false,
            tax: false,
            discounts: [],
            tax_id: [],
            items: [],
            selected_items: [],
            taxes: [],
            page_loaded: false,
            currencies: [],
            min_due_date: false,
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
            dropdown_visible: true,
            dynamic_taxes: [],
            show_discount: false,
            show_discount_text: true,
            delete_discount: false,
            regex_condition: ["..", ".,", ",.", ",,"],
            email_template: false,
            send_to: false,
            add_total_tax: false,
        };
    },

    mounted() {
        this.form.discount_type = "percentage";

        if (
            document.getElementById("items") != null &&
            document.getElementById("items").rows
        ) {
            this.colspan =
                document.getElementById("items").rows[0].cells.length - 1;
        }

        if (!this.edit.status) {
            this.dropdown_visible = false;
        }

        this.currency_symbol.rate = this.form.currency_rate;

        if (company_currency_code) {
            let default_currency_symbol = null;

            for (let symbol of this.currencies) {
                if (symbol.code == company_currency_code) {
                    default_currency_symbol = symbol.symbol;
                }
            }

            this.currency_symbol.symbol = default_currency_symbol;
        }

        if (document_app_env == "production") {
            this.onFormCapture();
        }

        //check url have document_id param
        let document_id = getQueryVariable("document_id");
        if (document_id && this.form.items) {
            this.$nextTick(() => {
                this.triggerInputChange();
            });
        }
    },

    methods: {
        onRefFocus(ref) {
            let index = this.form.items.length - 1;

            this.$refs["items-" + index + "-" + ref][0].focus();
        },
        onCalculateTotal() {
            let global_discount = parseFloat(this.form.discount);
            let total_discount = 0;
            let line_item_discount_total = 0;
            let sub_total = 0;
            let totals_taxes = [];
            let grand_total = 0;
            let items_amount = this.calculateTotalBeforeDiscountAndTax();

            // items calculate
            this.items.forEach(function (item, index) {
                item.total = item.grand_total = item.price * item.quantity;

                let item_discounted_total = items_amount[index];

                let line_discount_amount = item.total - item_discounted_total;

                // Apply line & total discount to item
                if (global_discount) {
                    if (this.form.discount_type === "percentage") {
                        if (global_discount > 100) {
                            global_discount = 100;
                        }

                        total_discount +=
                            (item_discounted_total / 100) * global_discount;
                        item_discounted_total -=
                            (item_discounted_total / 100) * global_discount;
                    } else {
                        total_discount +=
                            (items_amount[index] /
                                (items_amount["total"] / 100)) *
                            (global_discount / 100);
                        item_discounted_total -=
                            (items_amount[index] /
                                (items_amount["total"] / 100)) *
                            (global_discount / 100);
                    }
                }

                // set item total
                if (item.discount || global_discount) {
                    item.grand_total = item_discounted_total;
                }

                this.calculateItemTax(
                    item,
                    totals_taxes,
                    total_discount + line_discount_amount
                );

                item.total = item.price * item.quantity;

                // calculate sub, tax, discount all items.
                line_item_discount_total += line_discount_amount;
                sub_total += item.total;
                grand_total += item.grand_total;

                let item_tax_ids = [];

                item.tax_ids.forEach(function (item_tax, item_tax_index) {
                    item_tax_ids.push(item_tax.id);
                });

                this.form.items[index].name = item.name;
                this.form.items[index].description = item.description;
                this.form.items[index].quantity = item.quantity;
                this.form.items[index].price = item.price;
                this.form.items[index].tax_ids = item_tax_ids;
                this.form.items[index].discount = item.discount;
                this.form.items[index].discount_type = item.discount_type;
                this.form.items[index].total = item.total;
            }, this);

            this.totals.item_discount = line_item_discount_total;
            this.totals.discount = total_discount;
            this.totals.sub = sub_total;
            this.totals.total_before_tax = sub_total - total_discount;
            this.totals.taxes = totals_taxes;
            this.totals.total = grand_total;

            this.form.items.forEach(function (form_item, form_index) {
                let item = this.items[form_index];

                for (const [key, value] of Object.entries(item)) {
                    if (
                        key == "add_tax" ||
                        key == "tax_ids" ||
                        key == "add_discount"
                    ) {
                        continue;
                    }

                    if (form_item[key] === undefined) {
                        form_item[key] = value;
                    }
                }
            }, this);
            let document_total_tax_sum = 0;

            if(this.form.document_total_tax.length > 0){
                let selected_doct = this.form.document_total_tax;
                selected_doct.forEach(function (item, index) {
                    let taxes = this.dynamic_taxes;

                    this.total_tax_ids = selected_doct.map(
                        (item) => item.tax_id
                    );
                    this.total_tax_ids = [...new Set(this.total_tax_ids)];
                    let selected_tax = taxes.find((tax) => {
                        console.log("TAX_ID " + tax.id);
                        console.log("ITEM_COL_TID :-", item);
                        return tax.id == item.tax_id;
                    });

                    let price_after_tax = 0;

                    if (selected_tax == undefined || selected_tax.rate == "") {
                        price_after_tax = 0;
                    } else {
                        price_after_tax =
                            (selected_tax.rate * this.totals.total_before_tax) /
                            100;
                    }

                    selected_doct[index].price = price_after_tax;
                }, this);

                this.form.document_total_tax = selected_doct;

                //get sum of price from document_total_tax
                let document_total_tax = this.form.document_total_tax;

                document_total_tax.forEach(function (item, index) {
                    document_total_tax_sum += item.price;
                }, this);
            }
            this.totals.total = this.totals.total + document_total_tax_sum


            this.currencyConversion();
        },

        onCalculateTotalTaxInLoop(id, index){

            // total_tax_ids.forEach(function (item_tax, item_tax_index) {
            //     item_tax_ids.push(item_tax.id);
            // });

            // this.total_tax_ids.push({
            //     id: id
            // });


            // let taxes = this.dynamic_taxes
            // let selected_tax = taxes.find((tax) => tax.id == id)

            // console.log(selected_tax);
            // console.log(id);
            console.log(selected_doct, 'document total tax');

            let selected_doct = this.form.document_total_tax
            selected_doct.forEach(function (item, index) {
                let taxes = this.dynamic_taxes

                this.total_tax_ids = selected_doct.map(item => item.tax_id);
                this.total_tax_ids = [...new Set(this.total_tax_ids)];
                let selected_tax = taxes.find((tax) => {
                    console.log("TAX_ID "+tax.id);
                    console.log("ITEM_COL_TID :-",item)
                    return tax.id == item.tax_id
                })

                let price_after_tax = 0;

                if(selected_tax == undefined || selected_tax.rate == ""){
                    price_after_tax = 0
                }else {
                    price_after_tax = selected_tax.rate * this.totals.total_before_tax / 100
                }

                selected_doct[index].price = price_after_tax
                }, this);

                this.form.document_total_tax = selected_doct

            this.onCalculateTotal();
            this.$nextTick(() => {
                //Create and dispatch a custom input event
                const event = new Event("input", {
                    bubbles: true,
                    cancelable: true,
                });
                if (this.$refs["pre_discount"]) {
                    this.$refs["pre_discount"].dispatchEvent(event);
                }
            });

        },

        // this.form.document_total_tax
        // this.totals.first_tax = first_tax_id.rate * this.totals.total_before_tax / 100

        calculateItemTax(item, totals_taxes, total_discount_amount) {
            let taxes = this.dynamic_taxes;

            if (item.tax_ids) {
                let inclusive_tax_total = 0;
                let price_for_tax = 0;
                let total_tax_amount = 0;
                let inclusives = [];
                let compounds = [];
                let fixed = [];
                let withholding = [];
                let normal = [];

                item.tax_ids.forEach(function (item_tax, item_tax_index) {
                    for (
                        var index_taxes = 0;
                        index_taxes < taxes.length;
                        index_taxes++
                    ) {
                        let tax = taxes[index_taxes];

                        if (item_tax.id != tax.id) {
                            continue;
                        }

                        switch (tax.type) {
                            case "inclusive":
                                inclusives.push({
                                    tax_index: item_tax_index,
                                    tax_id: tax.id,
                                    tax_name: tax.title,
                                    tax_rate: tax.rate,
                                });
                                break;
                            case "compound":
                                compounds.push({
                                    tax_index: item_tax_index,
                                    tax_id: tax.id,
                                    tax_name: tax.title,
                                    tax_rate: tax.rate,
                                });
                                break;
                            case "fixed":
                                fixed.push({
                                    tax_index: item_tax_index,
                                    tax_id: tax.id,
                                    tax_name: tax.title,
                                    tax_rate: tax.rate,
                                });
                                break;
                            case "withholding":
                                withholding.push({
                                    tax_index: item_tax_index,
                                    tax_id: tax.id,
                                    tax_name: tax.title,
                                    tax_rate: tax.rate,
                                });
                                break;
                            default:
                                normal.push({
                                    tax_index: item_tax_index,
                                    tax_id: tax.id,
                                    tax_name: tax.title,
                                    tax_rate: tax.rate,
                                });
                                break;
                        }
                    }
                }, this);

                if (inclusives.length) {
                    inclusives.forEach(function (inclusive) {
                        item.tax_ids[inclusive.tax_index].name =
                            inclusive.tax_name;
                        item.tax_ids[inclusive.tax_index].price =
                            item.grand_total -
                            item.grand_total / (1 + inclusive.tax_rate / 100);

                        inclusive_tax_total +=
                            item.tax_ids[inclusive.tax_index].price;

                        totals_taxes = this.calculateTotalsTax(
                            totals_taxes,
                            inclusive.tax_id,
                            inclusive.tax_name,
                            item.tax_ids[inclusive.tax_index].price
                        );
                    }, this);

                    item.total = parseFloat(
                        item.grand_total - inclusive_tax_total
                    );
                }

                if (fixed.length) {
                    fixed.forEach(function (fixed) {
                        item.tax_ids[fixed.tax_index].name = fixed.tax_name;
                        item.tax_ids[fixed.tax_index].price =
                            fixed.tax_rate * item.quantity;

                        total_tax_amount += item.tax_ids[fixed.tax_index].price;

                        totals_taxes = this.calculateTotalsTax(
                            totals_taxes,
                            fixed.tax_id,
                            fixed.tax_name,
                            item.tax_ids[fixed.tax_index].price
                        );
                    }, this);
                }

                if (inclusives.length) {
                    price_for_tax = item.total;
                } else {
                    price_for_tax = item.grand_total;
                }

                if (normal.length) {
                    normal.forEach(function (normal) {
                        item.tax_ids[normal.tax_index].name = normal.tax_name;
                        item.tax_ids[normal.tax_index].price =
                            price_for_tax * (normal.tax_rate / 100);

                        total_tax_amount +=
                            item.tax_ids[normal.tax_index].price;

                        totals_taxes = this.calculateTotalsTax(
                            totals_taxes,
                            normal.tax_id,
                            normal.tax_name,
                            item.tax_ids[normal.tax_index].price
                        );
                    }, this);
                }

                if (withholding.length) {
                    withholding.forEach(function (withholding) {
                        item.tax_ids[withholding.tax_index].name =
                            withholding.tax_name;
                        item.tax_ids[withholding.tax_index].price = -(
                            price_for_tax *
                            (withholding.tax_rate / 100)
                        );

                        total_tax_amount +=
                            item.tax_ids[withholding.tax_index].price;

                        totals_taxes = this.calculateTotalsTax(
                            totals_taxes,
                            withholding.tax_id,
                            withholding.tax_name,
                            item.tax_ids[withholding.tax_index].price
                        );
                    }, this);
                }

                item.grand_total += total_tax_amount;

                if (compounds.length) {
                    compounds.forEach(function (compound) {
                        item.tax_ids[compound.tax_index].name =
                            compound.tax_name;
                        item.tax_ids[compound.tax_index].price =
                            (item.grand_total / 100) * compound.tax_rate;

                        totals_taxes = this.calculateTotalsTax(
                            totals_taxes,
                            compound.tax_id,
                            compound.tax_name,
                            item.tax_ids[compound.tax_index].price
                        );

                        item.grand_total +=
                            item.tax_ids[compound.tax_index].price;
                    }, this);
                }

                if (inclusives.length) {
                    item.total += total_discount_amount;
                }
            }
        },

        calculateTotalBeforeDiscountAndTax() {
            let amount_before_discount_and_tax = [];
            let total = 0;

            this.items.forEach(function (item, index) {
                let item_total = 0;

                item_total = item.price * item.quantity;

                // item discount calculate.
                if (item.discount) {
                    if (item.discount_type === "percentage") {
                        if (item.discount > 100) {
                            item.discount = 100;
                        }

                        item.discount_amount =
                            item_total * (item.discount / 100);
                    } else {
                        if (parseInt(item.discount) > item_total) {
                            item.discount_amount = item_total;
                        } else {
                            item.discount_amount = parseFloat(item.discount);
                        }
                    }
                } else {
                    item.discount_amount = 0;
                }

                total += item_total - item.discount_amount;
                amount_before_discount_and_tax[index] =
                    item_total - item.discount_amount;
            });

            amount_before_discount_and_tax["total"] = total;

            return amount_before_discount_and_tax;
        },

        calculateTotalsTax(totals_taxes, id, name, price) {
            let total_tax_index = totals_taxes.findIndex((total_tax) => {
                if (total_tax.id === id) {
                    return true;
                }
            }, this);

            if (total_tax_index === -1) {
                totals_taxes.push({
                    id: id,
                    name: name,
                    total: price,
                });
            } else {
                totals_taxes[total_tax_index].total =
                    parseFloat(totals_taxes[total_tax_index].total) +
                    parseFloat(price);
            }

            return totals_taxes;
        },

        onSelectedItem(item) {
            this.onAddItem(item);
        },

        // addItem to list
        onAddItem(payload) {
            let { item, itemType } = payload;
            let inputRef = `${itemType === "newItem" ? "name" : "description"}`; // indication for which input to focus first
            let total = 1 * item.price;
            let item_taxes = [];

            if (item.tax_ids) {
                item.tax_ids.forEach(function (tax_id, index) {
                    if (this.taxes.includes(tax_id)) {
                        this.taxes[tax_id].push(item.id);
                    } else {
                        this.taxes.push(tax_id);
                        this.taxes[tax_id] = [];
                        this.taxes[tax_id].push(item.id);
                    }

                    item_taxes.push({
                        id: tax_id,
                        price: 10,
                    });
                }, this);
            }

            this.form.items.push({
                item_id: item.id,
                name: item.name,
                description: item.description,
                quantity: 1,
                price: item.price,
                tax_ids: item.tax_ids,
                discount: 0,
                total: total,
            });

            this.items.push({
                item_id: item.id,
                name: item.name,
                description: item.description,
                quantity: 1,
                price: item.price,
                add_tax: false,
                tax_ids: item_taxes,
                add_discount: false,
                discount: 0,
                discount_amount: 0,
                total: total,
                // @todo
                // invoice_item_checkbox_sample: [],
            });

            setTimeout(
                function () {
                    this.onRefFocus(inputRef);
                }.bind(this),
                100
            );

            setTimeout(
                function () {
                    this.onCalculateTotal();
                }.bind(this),
                800
            );
        },

        onSelectedTax(item_index) {
            if (!this.tax_id) {
                return;
            }

            let selected_tax;

            this.dynamic_taxes.forEach(function (tax) {
                if (tax.id == this.tax_id) {
                    selected_tax = tax;
                }
            }, this);

            this.items[item_index].tax_ids.push({
                id: selected_tax.id,
                name: selected_tax.title,
                price: 0,
            });

            this.form.items[item_index].tax_ids.push(this.tax_id);

            if (this.taxes.includes(this.tax_id)) {
                this.taxes[this.tax_id].push(this.items[item_index].item_id);
            } else {
                this.taxes[this.tax_id] = [];
                this.taxes[this.tax_id].push(this.items[item_index].item_id);
            }

            this.tax_id = "";
            this.items[item_index].add_tax = false;

            this.onCalculateTotal();
        },

        // remove document item row => row_id = index
        onDeleteItem(index) {
            this.items.splice(index, 1);
            this.form.items.splice(index, 1);

            this.onCalculateTotal();
        },

        onAddLineDiscount(item_index) {
            this.items[item_index].discount_type = "percentage";
            this.items[item_index].add_discount = true;
        },

        onChangeDiscountType(type) {
            this.form.discount_type = type;

            this.onAddTotalDiscount();
            this.onCalculateTotal();
        },

        onChangeLineDiscountType(item_index, type) {
            this.items[item_index].discount_type = type;

            this.onCalculateTotal();
        },

        onAddTotalDiscount() {
            let discount = document.getElementById("pre-discount").value;

            if (this.form.discount_type === "percentage") {
                if (discount < 0) {
                    discount = 0;
                } else if (discount > 100) {
                    discount = 100;
                }
            } else {
                if (discount < 0) {
                    discount = 0;
                } else if (discount > this.totals.sub) {
                    discount = this.totals.sub;
                }
            }

            document.getElementById("pre-discount").value = discount;

            this.form.discount = discount;
            this.discount = false;

            this.onCalculateTotal();
        },

        onDeleteDiscount(item_index) {
            this.items[item_index].add_discount = false;
            this.items[item_index].discount = 0;

            this.onCalculateTotal();
        },

        onAddTax(item_index) {
            this.items[item_index].add_tax = true;
        },

        //DOCTAX_TOTAL:WAL
        addDocumentTotalTax(item_index) {
            this.add_total_tax = true;
            this.form.document_total_tax.push({
                tax_id: "",
                price: 0,
            });

            this.$nextTick(() => {
                //Create and dispatch a custom input event
                const event = new Event("input", {
                    bubbles: true,
                    cancelable: true,
                });
                if (this.$refs["pre_discount"]) {
                    this.$refs["pre_discount"].dispatchEvent(event);
                }
            });
        },

        //DOCTAX_TOTAL:WAL
        removeTotalTax(){
            alert("i am changes")
        },

        //DOCTAX_TOTAL:WAL
        onDeleteDocumentTotTax(index) {
            this.form.document_total_tax.splice(index, 1);
            this.$nextTick(() => {
                //Create and dispatch a custom input event
                const event = new Event("input", {
                    bubbles: true,
                    cancelable: true,
                });
                if (this.$refs["pre_discount"]) {
                    this.$refs["pre_discount"].dispatchEvent(event);
                }
            });
        },

        onAddDiscount() {
            this.show_discount = !this.show_discount;

            if (this.show_discount) {
                this.show_discount_text = false;
                this.delete_discount = true;
            }
        },

        onRemoveDiscountArea() {
            this.show_discount = false;
            this.show_discount_text = true;
            this.discount = false;
            this.delete_discount = false;
        },

        onDeleteTax(item_index, tax_index) {
            if (tax_index == "999") {
                this.items[item_index].add_tax = false;

                return;
            }

            this.items[item_index].tax_ids.splice(tax_index, 1);
            this.form.items[item_index].tax_ids.splice(tax_index, 1);

            this.onCalculateTotal();
        },

        onDeleteTotalTax(item_index) {
            this.form.document_total_tax.splice(item_index, 1);
            console.log(item_index);
            console.log(this.form.document_total_tax);
            this.onCalculateTotal();
        },

        onBindingItemField(item_index, field_name) {
            this.form.items[item_index][field_name] =
                this.items[item_index][field_name];
        },

        async onPayment() {
            let document_id = document.getElementById("document_id").value;

            let payment = {
                modal: false,
                url:
                    url +
                    "/modals/documents/" +
                    document_id +
                    "/transactions/create",
                title: "",
                html: "",
                buttons: {},
            };

            let payment_promise = Promise.resolve(
                window.axios.get(payment.url)
            );

            payment_promise
                .then((response) => {
                    payment.modal = true;
                    payment.title = response.data.data.title;
                    payment.html = response.data.html;
                    payment.buttons = response.data.data.buttons;

                    this.component = Vue.component(
                        "add-new-component",
                        (resolve, reject) => {
                            resolve({
                                template:
                                    '<div id="dynamic-payment-component"><akaunting-modal-add-new modal-dialog-class="max-w-md" modal-position-top :show="payment.modal" @submit="onSubmit" @cancel="onCancel" :buttons="payment.buttons" :title="payment.title" :is_component=true :message="payment.html"></akaunting-modal-add-new></div>',

                                mixins: [Global],

                                data: function () {
                                    return {
                                        form: {},
                                        payment: payment,
                                    };
                                },

                                methods: {
                                    onSubmit(event) {
                                        this.form = event;

                                        this.form.response = {};

                                        this.loading = true;

                                        let data = this.form.data();

                                        FormData.prototype.appendRecursive =
                                            function (data, wrapper = null) {
                                                for (var name in data) {
                                                    if (wrapper) {
                                                        if (
                                                            (typeof data[
                                                                name
                                                            ] == "object" ||
                                                                data[name]
                                                                    .constructor ===
                                                                    Array) &&
                                                            data[
                                                                name
                                                            ] instanceof
                                                                File !=
                                                                true &&
                                                            data[
                                                                name
                                                            ] instanceof
                                                                Blob !=
                                                                true
                                                        ) {
                                                            this.appendRecursive(
                                                                data[name],
                                                                wrapper +
                                                                    "[" +
                                                                    name +
                                                                    "]"
                                                            );
                                                        } else {
                                                            this.append(
                                                                wrapper +
                                                                    "[" +
                                                                    name +
                                                                    "]",
                                                                data[name]
                                                            );
                                                        }
                                                    } else {
                                                        if (
                                                            (typeof data[
                                                                name
                                                            ] == "object" ||
                                                                data[name]
                                                                    .constructor ===
                                                                    Array) &&
                                                            data[
                                                                name
                                                            ] instanceof
                                                                File !=
                                                                true &&
                                                            data[
                                                                name
                                                            ] instanceof
                                                                Blob !=
                                                                true
                                                        ) {
                                                            this.appendRecursive(
                                                                data[name],
                                                                name
                                                            );
                                                        } else {
                                                            this.append(
                                                                name,
                                                                data[name]
                                                            );
                                                        }
                                                    }
                                                }
                                            };

                                        let form_data = new FormData();
                                        form_data.appendRecursive(data);

                                        window
                                            .axios({
                                                method: this.form.method,
                                                url: this.form.action,
                                                data: form_data,
                                                headers: {
                                                    "X-CSRF-TOKEN":
                                                        window.Laravel
                                                            .csrfToken,
                                                    "X-Requested-With":
                                                        "XMLHttpRequest",
                                                    "Content-Type":
                                                        "multipart/form-data",
                                                },
                                            })
                                            .then((response) => {
                                                if (response.data.success) {
                                                    if (
                                                        response.data.redirect
                                                    ) {
                                                        this.form.loading = true;

                                                        window.location.href =
                                                            response.data.redirect;
                                                    }
                                                }

                                                if (response.data.error) {
                                                    this.form.loading = false;

                                                    this.form.response =
                                                        response.data;
                                                }
                                            })
                                            .catch((error) => {
                                                this.form.loading = false;

                                                this.form.onFail(error);

                                                this.method_show_html =
                                                    error.message;
                                            });
                                    },

                                    onCancel() {
                                        this.payment.modal = false;
                                        this.payment.html = null;

                                        let documentClasses =
                                            document.body.classList;

                                        documentClasses.remove(
                                            "overflow-y-hidden",
                                            "overflow-overlay",
                                            "-ml-4"
                                        );
                                    },
                                },
                            });
                        }
                    );
                })
                .catch((error) => {})
                .finally(function () {
                    // always executed
                });
        },

        async onEditPayment(transaction_id) {
            let document_id = document.getElementById("document_id").value;

            let payment = {
                modal: false,
                url:
                    url +
                    "/modals/documents/" +
                    document_id +
                    "/transactions/" +
                    transaction_id +
                    "/edit",
                title: "",
                html: "",
                buttons: {},
            };

            let payment_promise = Promise.resolve(
                window.axios.get(payment.url)
            );

            payment_promise
                .then((response) => {
                    payment.modal = true;
                    payment.title = response.data.data.title;
                    payment.html = response.data.html;
                    payment.buttons = response.data.data.buttons;

                    this.component = Vue.component(
                        "add-new-component",
                        (resolve, reject) => {
                            resolve({
                                template:
                                    '<div id="dynamic-payment-component"><akaunting-modal-add-new modal-dialog-class="max-w-md" modal-position-top :show="payment.modal" @submit="onSubmit" @cancel="onCancel" :buttons="payment.buttons" :title="payment.title" :is_component=true :message="payment.html"></akaunting-modal-add-new></div>',

                                mixins: [Global],

                                data: function () {
                                    return {
                                        form: {},
                                        payment: payment,
                                    };
                                },

                                methods: {
                                    onSubmit(event) {
                                        this.form = event;

                                        this.form.response = {};

                                        this.loading = true;

                                        let data = this.form.data();

                                        FormData.prototype.appendRecursive =
                                            function (data, wrapper = null) {
                                                for (var name in data) {
                                                    if (wrapper) {
                                                        if (
                                                            (typeof data[
                                                                name
                                                            ] == "object" ||
                                                                data[name]
                                                                    .constructor ===
                                                                    Array) &&
                                                            data[
                                                                name
                                                            ] instanceof
                                                                File !=
                                                                true &&
                                                            data[
                                                                name
                                                            ] instanceof
                                                                Blob !=
                                                                true
                                                        ) {
                                                            this.appendRecursive(
                                                                data[name],
                                                                wrapper +
                                                                    "[" +
                                                                    name +
                                                                    "]"
                                                            );
                                                        } else {
                                                            this.append(
                                                                wrapper +
                                                                    "[" +
                                                                    name +
                                                                    "]",
                                                                data[name]
                                                            );
                                                        }
                                                    } else {
                                                        if (
                                                            (typeof data[
                                                                name
                                                            ] == "object" ||
                                                                data[name]
                                                                    .constructor ===
                                                                    Array) &&
                                                            data[
                                                                name
                                                            ] instanceof
                                                                File !=
                                                                true &&
                                                            data[
                                                                name
                                                            ] instanceof
                                                                Blob !=
                                                                true
                                                        ) {
                                                            this.appendRecursive(
                                                                data[name],
                                                                name
                                                            );
                                                        } else {
                                                            this.append(
                                                                name,
                                                                data[name]
                                                            );
                                                        }
                                                    }
                                                }
                                            };

                                        let form_data = new FormData();
                                        form_data.appendRecursive(data);

                                        window
                                            .axios({
                                                method: this.form.method,
                                                url: this.form.action,
                                                data: form_data,
                                                headers: {
                                                    "X-CSRF-TOKEN":
                                                        window.Laravel
                                                            .csrfToken,
                                                    "X-Requested-With":
                                                        "XMLHttpRequest",
                                                    "Content-Type":
                                                        "multipart/form-data",
                                                },
                                            })
                                            .then((response) => {
                                                if (response.data.success) {
                                                    if (
                                                        response.data.redirect
                                                    ) {
                                                        this.form.loading = true;

                                                        window.location.href =
                                                            response.data.redirect;
                                                    }
                                                }

                                                if (response.data.error) {
                                                    this.form.loading = false;

                                                    this.form.response =
                                                        response.data;
                                                }
                                            })
                                            .catch((error) => {
                                                this.form.loading = false;

                                                this.form.onFail(error);

                                                this.method_show_html =
                                                    error.message;
                                            });
                                    },

                                    onCancel() {
                                        this.payment.modal = false;
                                        this.payment.html = null;

                                        let documentClasses =
                                            document.body.classList;

                                        documentClasses.remove(
                                            "overflow-y-hidden",
                                            "overflow-overlay",
                                            "-ml-4"
                                        );
                                    },
                                },
                            });
                        }
                    );
                })
                .catch((error) => {})
                .finally(function () {
                    // always executed
                });
        },

        async onEmail(route) {
            let email = {
                modal: false,
                route: route,
                title: "",
                html: "",
                buttons: {},
            };

            let email_promise = Promise.resolve(window.axios.get(email.route));

            if (this.email_template) {
                email_promise = Promise.resolve(
                    window.axios.get(email.route, {
                        params: {
                            email_template: this.email_template,
                        },
                    })
                );
            }

            this.email_template = false;

            email_promise
                .then((response) => {
                    email.modal = true;
                    email.title = response.data.data.title;
                    email.html = response.data.html;
                    email.buttons = response.data.data.buttons;

                    this.component = Vue.component(
                        "add-new-component",
                        (resolve, reject) => {
                            resolve({
                                template:
                                    '<div id="dynamic-email-component"><akaunting-modal-add-new modal-dialog-class="max-w-screen-md" :show="email.modal" @submit="onSubmit" @cancel="onCancel" :buttons="email.buttons" :title="email.title" :is_component=true :message="email.html"></akaunting-modal-add-new></div>',

                                mixins: [Global],

                                data: function () {
                                    return {
                                        form: {},
                                        email: email,
                                    };
                                },

                                methods: {
                                    onSubmit(event) {
                                        this.$emit("submit", event);
                                        event.submit();
                                    },

                                    onCancel() {
                                        this.email.modal = false;
                                        this.email.html = null;

                                        let documentClasses =
                                            document.body.classList;

                                        documentClasses.remove(
                                            "overflow-y-hidden",
                                            "overflow-overlay",
                                            "-ml-4"
                                        );
                                    },
                                },
                            });
                        }
                    );
                })
                .catch((error) => {})
                .finally(function () {
                    // always executed
                });
        },

        onEmailViaTemplate(route, template) {
            this.email_template = template;

            this.onEmail(route);
        },

        // Change currency get money
        onChangeCurrency(currency_code) {
            if (this.edit.status && this.edit.currency <= 2) {
                this.edit.currency++;
                return;
            }

            if (!this.currencies.length) {
                let currency_promise = Promise.resolve(
                    window.axios.get(url + "/settings/currencies")
                );

                currency_promise
                    .then((response) => {
                        if (response.data.success) {
                            this.currencies = response.data.data;
                        }
                    })
                    .catch((error) => {
                        this.onChangeCurrency(currency_code);
                    });
            }

            this.currencies.forEach(function (currency, index) {
                if (currency_code == currency.code) {
                    this.currency = currency;

                    this.form.currency_code = currency.code;
                    this.form.currency_rate = currency.rate;

                    this.currencyConversion();
                }

                if (company_currency_code == currency.code) {
                    this.currency_symbol = currency;
                }
            }, this);
        },

        setDueMinDate(date) {
            this.min_due_date = date;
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

        onBeforeUnload() {
            window.onbeforeunload = function () {
                return "Are you sure you want to leave this page";
            };
        },

        onFormCapture() {
            let form_html = document.querySelector("form");

            if (form_html && form_html.getAttribute("id") == "document") {
                form_html
                    .querySelectorAll(
                        'input, textarea, select, ul, li, a, [type="button"]'
                    )
                    .forEach((element) => {
                        element.addEventListener("click", () => {
                            this.onBeforeUnload();
                        });
                    });

                form_html
                    .querySelectorAll('[type="submit"]')
                    .forEach((submit) => {
                        submit.addEventListener("click", () => {
                            window.onbeforeunload = null;
                        });
                    });
            }
        },

        onChangeRecurringDate() {
            let started_at = new Date(this.form.recurring_started_at);
            let due_at = format(
                addDays(started_at, this.form.payment_terms),
                "YYYY-MM-DD"
            );

            this.form.due_at = due_at;
        },

        onSubmitViaSendEmail() {
            this.form["senddocument"] = true;
            this.send_to = true;

            this.onSubmit();
        },

        triggerInputChange() {
            // this function is used to trigger input event on quantity field to update the total amount purchase order and sales order
            if (this.form.items.length) {
                //Create and dispatch a custom input event
                const event = new Event("input", {
                    bubbles: true,
                    cancelable: true,
                });
                this.$refs["items-0-quantity"][0].dispatchEvent(event);
            }
        },
    },

    created() {
        this.form.items = [];

        this.total_tax_ids = []
        // this.onDocumentTotalTax();
        //DOCTAX_TOTAL:WAL
        this.form.document_total_tax = [];

        this.addDocumentTotalTax();
        //DOCTAX_TOTAL:WAL END

        if (typeof document_items !== "undefined" && document_items) {
            this.edit.status = true;
            this.edit.currency = 1;

            document_items.forEach(function (item) {
                // form set item
                this.form.items.push({
                    item_id: item.item_id,
                    name: item.name,
                    description:
                        item.description === null ? "" : item.description,
                    quantity: item.quantity,
                    price: item.price,
                    tax_ids: item.tax_ids,
                    discount: item.discount_rate,
                    discount_type: item.discount_type,
                    total: item.total,
                });

                if (item.tax_ids) {
                    item.tax_ids.forEach(function (tax_id, index) {
                        if (this.taxes.includes(tax_id)) {
                            this.taxes[tax_id].push(item.id);
                        } else {
                            this.taxes.push(tax_id);

                            this.taxes[tax_id] = [];

                            this.taxes[tax_id].push(item.id);
                        }
                    }, this);
                }

                let item_taxes = [];

                item.taxes.forEach(function (item_tax) {
                    item_taxes.push({
                        id: item_tax.tax_id,
                        name: item_tax.name,
                        price: item_tax.amount,
                    });
                });

                this.items.push({
                    item_id: item.item_id,
                    name: item.name,
                    description:
                        item.description === null ? "" : item.description,
                    quantity: item.quantity,
                    price: item.price,
                    add_tax: false,
                    tax_ids: item_taxes,
                    add_discount: item.discount_rate ? true : false,
                    discount: item.discount_rate,
                    discount_type: item.discount_type,
                    total: item.total,
                    // @todo
                    // invoice_item_checkbox_sample: [],
                });
            }, this);

            this.items.forEach(function (item) {
                item.tax_ids.forEach(function (tax) {
                    let total_tax_index = this.totals.taxes.findIndex(
                        (total_tax) => {
                            if (total_tax.id === tax.id) {
                                return true;
                            }
                        },
                        this
                    );

                    if (total_tax_index === -1) {
                        this.totals.taxes.push({
                            id: tax.id,
                            name: tax.name,
                            total: tax.price,
                        });
                    } else {
                        this.totals.taxes[total_tax_index].total =
                            parseFloat(
                                this.totals.taxes[total_tax_index].total
                            ) + parseFloat(tax.price);
                    }
                }, this);
            }, this);
        }

        if (typeof document_currencies !== "undefined" && document_currencies) {
            this.currencies = document_currencies;

            this.currencies.forEach(function (currency, index) {
                if (document_default_currency == currency.code) {
                    this.currency = currency;

                    this.form.currency_code = currency.code;
                }
            }, this);
        }

        if (typeof document_taxes !== "undefined" && document_taxes) {
            this.dynamic_taxes = document_taxes;
        }

        if (getQueryVariable("senddocument")) {
            // clear query string
            let uri = window.location.toString();

            if (uri.indexOf("?") > 0) {
                let clean_uri = uri.substring(0, uri.indexOf("?"));

                window.history.replaceState({}, document.title, clean_uri);
            }

            let email_route =
                document.getElementById("senddocument_route").value;

            this.onEmail(email_route);
        }

        this.page_loaded = true;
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
