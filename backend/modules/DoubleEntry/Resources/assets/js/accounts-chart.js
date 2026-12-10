/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */
require("../../../../../resources/assets/js/bootstrap");
import DashboardPlugin from "../../../../../resources/assets/js/plugins/dashboard-plugin";

import Vue from "vue";

import Global from "../../../../../resources/assets/js/mixins/global";
import Form from "../../../../../resources/assets/js/plugins/form";
import BulkAction from "../../../../../resources/assets/js/plugins/bulk-action";

// plugin setup
Vue.use(DashboardPlugin);

const app = new Vue({
    el: "#app",

    mixins: [Global],

    data: function data() {
        let bulkActionInstance = new BulkAction("chart-of-account");
        bulkActionInstance.select_all = {};
        bulkActionInstance.selected_grouped = {};
        return {
          accountsBasedTypes: null,
          form: new Form("chart-of-account"),
          bulk_action: bulkActionInstance
        };
      },
      methods: {
        onSelectAll: function onSelectAll(e) {
          this.bulk_action.selectAll(e);
        },
        onSelect: function onSelect(e) {
          this.bulk_action.select(e);
        },
        updateParentAccounts: function updateParentAccounts(e) {
          "" !== e && (void 0 !== JSON.parse(this.form.accounts)[e] ? this.form.parent_account_id ? this.form.parent_account_id = null : this.accountsBasedTypes = JSON.parse(this.form.accounts)[e] : this.accountsBasedTypes = []);
        }
      },
      computed: {
        isSubAccount: function isSubAccount() {
          return parseInt(this.form.is_sub_account);
        }
      }
});
