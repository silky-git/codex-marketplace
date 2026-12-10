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

   data() {
      return {
         form: new Form("manufacturer"),
         bulk_action: new BulkAction("manufacturer"),
         locale: '',
         selectedItemValue: '',
         item_components: '',
         selectedQuantity: 0,
      }
   },
   mounted() {
      this.locale = locale;
   },
   methods: {
      selectedItemChanged: function (value) {
         if (this.form.item_id != '' && this.form.quantity  != 0) {
            var url = window.location.href.split("/inventory/manufacturers/create") + "/inventory/manufacturers/renderComposedItemData";
            axios.post(url, { item_id: this.form.item_id, quantity: this.form.quantity })
               .then(response => {
                  this.response = response.data;
                  this.item_components = this.response.html;
               })
               .catch(error => {
                  console.error(error);
               });
         }
      },
   },
   created() {
   },
})
