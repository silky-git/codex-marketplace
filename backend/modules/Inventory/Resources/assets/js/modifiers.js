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
          form: new Form("modifier"),
          bulk_action: new BulkAction("modifiers"),
          modifiers: [],
          taxes: [],
       }
    },
    mounted: function () {

         if(window.modifiers ){
            this.modifiers = window.modifiers;
            if(window.selected_modifiers){
               this.form.modifiers = window.selected_modifiers.map((item) => item.toString()).filter(Boolean);
            }
         }
         this.taxes = window.taxes;
         this.form.tax_ids = window.selected_tax.map((item) => item.tax_id.toString()).filter(Boolean);

         // this.locale = locale;
         // if (this.form.items = [], this.form.method && this.onAddItem(), "undefined" != typeof modifiers_items && modifiers_items) {
         //    var e = [];
         //    modifiers_items.forEach((function (t) {
         //       e.push({
         //          id: t.id,
         //          name: t.name[locale],
         //          price: t.price,
         //          quantity: t.quantity,
         //          limit: t.limit
         //       })
         //    })), this.form.items = e
         // }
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
         onRadio: function (e, index) {
            this.form.items.forEach((function (t) {
               t.default = 0;
            }));
            this.form.items[index].default = 1;

         },
         removeModifierElement: function (e) {
            //if form.tax_ids is empty then return empty array else unset e value from form.tax_ids
            this.$nextTick(function () {
               this.form.modifiers = this.form.modifiers.length
                     ? this.form.modifiers.filter((item) => item !== e)
                     : [];
            });
         },

         removeTaxElement(e) {
            //if form.tax_ids is empty then return empty array else unset e value from form.tax_ids
            this.$nextTick(function () {
                this.form.tax_ids = this.form.tax_ids.length
                    ? this.form.tax_ids.filter((item) => item !== e)
                    : [];
            });
         },
    },
    created(){

    },
 })