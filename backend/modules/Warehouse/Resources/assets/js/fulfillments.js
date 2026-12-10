require("../../../../../resources/assets/js/bootstrap");
import Vue from "vue";
import DashboardPlugin from "../../../../../resources/assets/js/plugins/dashboard-plugin";
import Global from "../../../../../resources/assets/js/mixins/global";
import Form from "../../../../../resources/assets/js/plugins/form";
import BulkAction from "../../../../../resources/assets/js/plugins/bulk-action";
// plugin setup
Vue.use(DashboardPlugin);
const app = new Vue({
    el: "#app",
    data: function() {
        return {
            form: new Form("fulfillment"),
            bulk_action: new BulkAction('fulfillments'),
            user_id: null,
            user_name: '',
            filter_tray_status: false,
            barcode: '',
            barcode_error: '',
            barcode_success: '',
            barcode_loading: false,
            filter_item_tray_status: {
                name: false,
                prepare_date: false,
                assigned_user: false,
                status: false,
                create_date: false,
            },
            filter_item_values: {
                name: '',
                prepare_date: '',
                assigned_user: '',
                status: '',
                create_date: '',
            },
            filter_custom: {
                prep_tray: false,
                prep_date_from: '',
                prep_date_to: '',
            },
            dateTypes: ['today', 'this_week', 'this_month', 'this_year'],
        };
    },
    mixins: [Global],
    watch: {
        form: {
            deep: true,
            handler() {

            }
        },
        filter_custom: {
            deep: true,
            handler() {
                if (this.filter_custom.prep_tray && this.dateTypes.includes(this.filter_item_values.prepare_date)) {
                    return this.filter_item_values.prepare_date = "";
                }
            }
        },
        filter_item_values: {
            deep: true,
            handler() {
                if (this.dateTypes.includes(this.filter_item_values.prepare_date)) {
                    return this.filter_custom = {
                        prep_tray: false,
                        prep_date_from: '',
                        prep_date_to: '',
                    };
                }
            }
        },
        barcode_error() {

        },
        barcode_success() {

        },
    },
    computed: {
        getFilterCount() {
            let count = 0;
            if (this.filter_item_values.name.trim().length > 0) count++;
            if (this.filter_item_values.prepare_date.trim().length > 0) count++;
            if (this.filter_custom.prep_tray) count++;
            if (this.filter_item_values.assigned_user.trim().length > 0) count++;
            if (this.filter_item_values.status.trim().length > 0) count++;
            if (this.filter_item_values.create_date.trim().length > 0) count++;
            return count;
        }
    },
    created() {
        this.loadForm();
    },
    methods: {
        selectStatusFilter(route, key, value) {
            this.goToRoute(this.addToQueryString(route, key, value));
        },

        toggleFilterTray() {
            if (this.filter_tray_status == true) {
                this.filter_item_tray_status = {
                    name: false,
                    prepare_date: false,
                    assigned_user: false,
                    status: false,
                    create_date: false,
                };
            }
            return this.filter_tray_status = !this.filter_tray_status;
        },

        toggleFilterItemTrayStatus(item_ref) {
            return this.filter_item_tray_status[item_ref] = !this.filter_item_tray_status[item_ref];
        },

        createFilterQueryString() {
            let string = '?';
            if (this.filter_item_values.name) string += `name=${this.filter_item_values.name}&`;
            if (this.dateTypes.includes(this.filter_item_values.prepare_date)) string += `prepare_date=${this.filter_item_values.prepare_date}&`;
            if (this.filter_custom.prep_tray && this.createPrepareDateString().trim().length > 0) string += `prepare_date=${this.createPrepareDateString()}&`;
            if (this.filter_item_values.assigned_user) string += `assigned_user=${this.filter_item_values.assigned_user}&`;
            if (this.filter_item_values.status) string += `status=${this.filter_item_values.status}&`;
            if (this.filter_item_values.create_date) string += `create_date=${this.filter_item_values.create_date}`;

            return string;
        },

        createPrepareDateString() {
            let string = "";
            if (this.filter_custom.prep_date_from.trim().length > 0) {
                string += `${this.filter_custom.prep_date_from}$$`
            }
            if (this.filter_custom.prep_date_to.trim().length > 0) {
                string += (string.trim().length > 0) ?
                    `${this.filter_custom.prep_date_to}` :
                    `&&${this.filter_custom.prep_date_to}`;
            }

            return string;
        },

        applyFilter() {
            let urlArray = window.location.href.split("?");
            return (urlArray.length > 1) ?
                this.goToRoute(`${urlArray[0]}${this.createFilterQueryString()}`) :
                this.goToRoute(`${window.location.href}${this.createFilterQueryString()}`);
        },

        updateCheckboxFilters(ref, value) {
            if (this.filter_item_values[ref] == value) return this.filter_item_values[ref] = "";
            return this.filter_item_values[ref] = value;
        },

        clearFilter(filter_value) {
            if (filter_value == 'all') {
                let urlArray = window.location.href.split("?");
                this.goToRoute(`${urlArray[0]}`);
            } else {
                this.filter_item_values[filter_value] = "";
                this.applyFilter();
            }
        },
        /**
         * Adds query parameters to url
         * @param {String} route 
         * @param {String} key 
         * @param {String} value 
         * @returns url
         */
        addToQueryString(route, key, value) {
            let url = new URL(route);
            url.searchParams.set(key, value);
            return url;
        },
        /**
         * Redirects to url
         * @param {String} route 
         * @returns {void}
         */
        goToRoute(route) {
            window.location.href = route;
        },
        /**
         * Load form on page load
         * @returns {void}
         */
        loadForm() {
            if (document.getElementById('fulfillment_data') !== null) {
                let old_fulfillment_data = JSON.parse(document.getElementById('fulfillment_data').value);
                let fulfillment_data = (['object', 'array'].includes(typeof old_fulfillment_data)) ? old_fulfillment_data : [];
                this.user_id = document.getElementById('user_id').value;
                this.user_name = document.getElementById('user_name').value;
                this.form['items'] = this.loadAllItems(fulfillment_data.items);
                this.form['comments'] = this.loadAllComments(fulfillment_data.comments);
            }

            if (window.location.href.split("?").length > 1) {
                const queryString = window.location.search;
                const urlParams = new URLSearchParams(queryString);
                if (urlParams.has('name')) {
                    this.filter_item_values.name = urlParams.get('name');
                }
                if (urlParams.has('assigned_user')) {
                    this.filter_item_values.assigned_user = urlParams.get('assigned_user');
                }
                if (urlParams.has('status')) {
                    this.filter_item_values.status = urlParams.get('status');
                }
                if (urlParams.has('create_date')) {
                    this.filter_item_values.create_date = urlParams.get('create_date');
                }
                if (urlParams.has('prepare_date')) {
                    if (this.dateTypes.includes(urlParams.get('prepare_date'))) {
                        this.filter_item_values.prepare_date = urlParams.get('prepare_date');
                    } else {
                        this.filter_custom.prep_tray = true;
                        let splitDate = urlParams.get('prepare_date').split('$$');
                        this.filter_custom.prep_date_from = (splitDate[0]) ? splitDate[0] : '';
                        this.filter_custom.prep_date_to = (splitDate[1]) ? splitDate[1] : '';
                    }
                }
            }
        },

        /**
         * Returns transformed form items
         * @param {Array} items
         * @return items
         */
        loadAllItems(items) {
            return items.map((item) => {
                return {
                    ...item,
                    'picked': (item.quantity == item.picked_quantity) ? true : false,
                    'issue': (item.status == "issue") ? true : false,
                }
            });
        },
        /**
         * Returns transformed form comments
         * @param {Array} comments
         * @return items
         */
        loadAllComments(comments) {
            return comments.map((comment) => {
                return {
                    ...comment,
                    'commented_author': (comment.user && comment.user.name) ? comment.user.name : '',
                }
            });
        },
        /**
         * Updates Row Quantity
         * @param {String|Number} row_index 
         * @returns void
         */
        onChangeQuantity(row_index) {
            if (this.form.items[row_index].picked_quantity >
                this.form.items[row_index].quantity) {
                this.form.items[row_index].picked_quantity = this.form.items[row_index].quantity;
            }
            if (this.form.items[row_index].picked_quantity < 0) {
                this.form.items[row_index].picked_quantity = 0;
            }
            if (this.form.items[row_index].picked_quantity ==
                this.form.items[row_index].quantity) {
                this.form.items[row_index].picked = true;
            }
            return;
        },

        /**
         * Add a new comment
         */
        onAddComment() {
            let template = {
                comment: "",
                commented_author: this.user_name,
                commented_by: this.user_id
            };

            this.form.comments.push(template);

            return;
        },
        onRemoveComment() {

        },

        /**
         * Scan Barcode 
         * @returns 
         */
        async scanBarcode() {
            if (this.barcode.trim().length === 0) {
                return this.barcode_error = "Barcode is required";
            }
            this.barcode_loading = true
            if (this.updateItemsOnScan(this.barcode) == true) {
                // Quantity increased by one
                this.barcode = "";
                this.barcode_success = "Quantity Increased";
            } else {
                // Error Message (Item not found)
                this.barcode_error = "Item not found / Cannot be added";
            }
            this.clearBarcodeAlerts(1000);
            return;
        },

        clearBarcodeAlerts(time_in_sec = 2000) {
            setTimeout(() => {
                this.barcode_error = '';
                this.barcode_success = '';
                this.barcode_loading = false;
            }, time_in_sec);
        },

        /**
         * Updates item picked quantity from barcode
         * @param {String} barcode 
         * @returns {Boolean} 
         */
        updateItemsOnScan(barcode) {
            let result = false;
            for (let index = 0; index < this.form.items.length; index++) {
                const element = this.form.items[index];
                if (barcode == element.barcode) {
                    if (element.quantity > element.picked_quantity) {
                        this.form.items[index].picked_quantity += 1;
                        result = true;
                    }
                }
            }
            return result;
        }
    }

});