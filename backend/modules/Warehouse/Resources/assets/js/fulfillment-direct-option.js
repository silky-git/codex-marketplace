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
            document: null,
            items: [],
            delivery_type: '',
        };
    },
    mixins: [Global],
    watch: {
        form: {
            deep: true,
            handler() {

            }
        },
        delivery_type() {
            this.form.delivery_type = this.delivery_type;
        }
    },
    created() {
        this.loadForm();
        if (this.canAddNewPack) {
            this.createNewPack();
        }
    },
    computed: {
        canAddNewPack() {
            let result = false;
            if (this.form.items.length < 1) {
                result = true
            }
            if (this.form.items.length > 0 &&
                this.form.items[this.form.items.length - 1].is_packed == true) {
                result = true;
            }
            if (this.checkAllPacked()) {
                result = false;
            };
            return result;
        },
        canPacksBeSaved() {
            if (this.form.items.length < 1) return false;
            let total_quantity = this.items.reduce((sum, current) =>
                sum + current.picked_quantity, 0);

            let total_packed = 0
            for (let index = 0; index < this.form.items.length; index++) {
                const element = this.form.items[index];
                total_packed += element.items.reduce((sum, current) => sum + current.packed_quantity, 0);
            }

            return (total_packed == total_quantity) ? true : false;
        }
    },
    methods: {
        // Load documents
        loadForm() {
            let raw_document = document.getElementById('document-details');
            this.document = (raw_document !== null) ? JSON.parse(raw_document.value) : null;
            this.items = (this.document !== null) ? this.document.items : [];
            this.form['document_id'] = (this.document !== null) ? this.document.id : null;
            this.form['items'] = [];
            this.form['carrier'] = '';
            this.form['delivery_type'] = '';
            this.form['tracking_number'] = '';
            this.form['warehouse'] = this.document.source_warehouse_id;
        },

        // Creates new fulfillment pack
        createNewPack() {
            let template = {
                height: 0,
                width: 0,
                length: 0,
                weight: 0,
                name: 'pack-',
                uom: '',
                is_fragile: 0,
                is_packed: 0,
                show_properties: false,
                items: this.transformNewItems()
            };

            this.form.items.push(template);
        },
        // Transform New Row Items
        transformNewItems() {
            let newItemsArray = this.items.map((item) => {
                return {
                    id: item.id,
                    name: item.name,
                    picked_quantity: item.quantity,
                    allowed_quantity: item.quantity,
                    packed_quantity: 0
                }
            });

            // Check previous rows
            if (this.form.items.length > 0) {
                for (let newItemIndex = 0; newItemIndex < newItemsArray.length; newItemIndex++) {
                    const newItem = newItemsArray[newItemIndex];
                    let total_packed_quantity = 0;

                    for (let index = 0; index < this.form.items.length; index++) {
                        const element = this.form.items[index];
                        if (element.items) {
                            let all_similar_items = element.items.filter((item) => {
                                return item.id == newItem.id
                            });

                            let packed_quantity = all_similar_items.reduce(function(sum, current) {
                                let digit = (current.packed_quantity && !isNaN(parseInt(current.packed_quantity))) ? parseInt(current.packed_quantity) : 0;
                                return sum + digit;
                            }, 0);

                            total_packed_quantity += packed_quantity;
                        }
                    }

                    if (total_packed_quantity == newItem.picked_quantity) {
                        newItemsArray[newItemIndex].allowed_quantity = 0;
                    } else if (total_packed_quantity < newItem.picked_quantity) {
                        newItemsArray[newItemIndex].allowed_quantity = newItem.picked_quantity - total_packed_quantity;
                    }
                }
            }

            return newItemsArray;

        },

        // Toggles row extra options visibility
        showVisibility(index) {
            this.form.items[index].show_properties = !this.form.items[index].show_properties;
        },
        // Deletes Pack
        removePack(index) {
            this.form.items.splice(index, 1);
        },
        // Checks the packed quantity on each item row
        checkPackedQuantity(cur_item_index, row_index) {
            let { allowed_quantity, packed_quantity } = this.form.items[row_index].items[cur_item_index];
            if (packed_quantity > allowed_quantity) {
                return this.form.items[row_index].items[cur_item_index].packed_quantity = allowed_quantity;
            } else {
                return this.form.items[row_index].items[cur_item_index].packed_quantity = parseInt(this.form.items[row_index].items[cur_item_index].packed_quantity);
            }
        },

        // Check if Pack/Box can be packed
        checkIsPacked(event) {
            let index = parseInt(event.target.attributes['data-index'].value);
            let { name, uom } = this.form.items[index];

            if (name.trim().length === 0) {
                document.getElementById(`${index}_is_packed`).checked = false;
                return this.form.items[index].is_packed = 0;
            }
            if (uom.trim().length === 0) {
                document.getElementById(`${index}_is_packed`).checked = false;
                return this.form.items[index].is_packed = 0;
            }
            return this.form.items[index].is_packed = 1;
        },

        // Check if all items have been packed
        checkAllPacked() {
            let result = this.transformNewItems().reduce(function(sum, current) {
                let digit = (current.allowed_quantity && !isNaN(parseInt(current.allowed_quantity))) ? parseInt(current.allowed_quantity) : 0;
                return sum + digit;
            }, 0);

            return (result < 1) ? true : false;
        },
        // Change is_fragile state
        isFragile(event) {
            let index = parseInt(event.target.attributes['data-index'].value);
            if (event.target.checked) {
                this.form.items[index].is_fragile = 1;
            } else {
                this.form.items[index].is_fragile = 0;
            }
        },
    }
});
