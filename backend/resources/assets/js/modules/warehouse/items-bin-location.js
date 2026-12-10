/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('../../bootstrap');

import Vue from 'vue';

import Form from '../../plugins/form';
import AkauntingSelect from '../../components/AkauntingSelect.vue';
import Global from '../../mixins/global';

new Vue({
    el: '#warehouse-options',
    components: {
        AkauntingSelect
    },
    mixins: [
        Global
    ],
    data() {
        return {
            form: new Form('item'),
            loading: false,
            items: [],
            warehouses: [],
            barcodeType: '',
            binLocations: [],
            textCanNotNegative: '',
            opening_stock_error: []
        }
    },
    mounted() {},
    created() {
        this.loadDefaults();
    },

    watch: {},

    computed: {

    },

    methods: {
        loadDefaults() {
            let items = JSON.parse(document.getElementById("inventory_items").value);
            let activeBinsItems = JSON.parse(document.getElementById("active_bins_items").value);
            this.warehouses = JSON.parse(document.getElementById("warehouses").value);
            this.barcodeType = document.getElementById("barcode_type").value;
            this.binLocations = JSON.parse(document.getElementById("bin_locations").value);
            this.textCanNotNegative = document.getElementById("text_can_not_negative").value;
            items.forEach(element => {
                element.binlocations = [];
                element.binlocation_ids = this.getEachRowSelectedBin((element.warehouse_id) ? element.warehouse_id : 0, activeBinsItems);
            });

            this.form.items = items;
        },

        getEachRowBinLocations(warehouse_id) {
            let output = [];
            let filteredData = this.binLocations.filter((bin) => {
                return bin.warehouse_id == warehouse_id;
            });

            if (filteredData.length > 0) {
                for (let index = 0; index < filteredData.length; index++) {
                    const element = filteredData[index];
                    let template = {};
                    template['id'] = `${element.id}`;
                    template['title'] = `${element.code}`;
                    output.push(template);
                }
            }
            return output;
        },

        getEachRowSelectedBin(warehouse_id, active_bins) {
            let output = [];
            let bins = (typeof active_bins == 'array' || typeof active_bins == 'object') ? active_bins : [];
            let filteredData = bins.filter((bin) => {
                return bin.bin.warehouse_id == warehouse_id;
            });

            if (filteredData.length > 0) {
                for (let index = 0; index < filteredData.length; index++) {
                    const element = filteredData[index];
                    output.push(element.bin.id);
                }
            }
            return output;
        },

        changedWarehouse(row_index) {
            this.form.items.forEach((element, index) => {
                if (index == row_index) {
                    element.binlocations = this.getEachRowBinLocations(element.warehouse_id);
                }
            });
        },
    },
});