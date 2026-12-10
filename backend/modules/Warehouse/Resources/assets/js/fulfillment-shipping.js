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
            items: [],
        };
    },
    mixins: [Global],
    watch: {
        form: {
            deep: true,
            handler() {

            }
        },
        'form.type' () {}
    },
    created() {
        this.loadForm();
    },
    computed: {},
    methods: {
        /**
         * Load form on page load
         * @returns {void}
         */
        loadForm() {
            let old_fulfillment_data = JSON.parse(document.getElementById('fulfillment_data').value);
            let fulfillment_data = (['object', 'array'].includes(typeof old_fulfillment_data)) ? old_fulfillment_data : [];
            this.user_id = document.getElementById('user_id').value;
            this.user_name = document.getElementById('user_name').value;
            this.items = fulfillment_data.items;
            this.form['items'] = this.transformAllItems(fulfillment_data.pack_units);
            this.form['comments'] = this.loadAllComments(fulfillment_data.comments);
            if (fulfillment_data.tracking_number !== null) {
                this.form['tracking_number'] = fulfillment_data.tracking_number;
            }
            if (fulfillment_data.carrier !== null) {
                this.form['carrier'] = fulfillment_data.carrier;
            }
            if (fulfillment_data.delivery_type !== null) {
                this.form['delivery_type'] = fulfillment_data.delivery_type;
            }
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
         * Returns transformed form items
         * @param {Array} comments
         * @return items
         */
        transformAllItems(items) {
            return items.map((item) => {
                return {
                    ...item,
                    totalQuantity: item.items.reduce((total, currentItem) => { return total + currentItem.quantity }, 0)
                }
            });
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

        }
    }

});