/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./../../bootstrap');

import Vue from 'vue';

import DashboardPlugin from './../../plugins/dashboard-plugin';

import Global from './../../mixins/global';

import Form from './../../plugins/form';
import BulkAction from './../../plugins/bulk-action';

// plugin setup
Vue.use(DashboardPlugin);

const app = new Vue({
    el: '#app',

    mixins: [Global],

    data: function () {
        return {
            form: new Form('user'),
            bulk_action: new BulkAction('users'),
            show_password: false,
            devices: []
        };
    },

    mounted() {
        this.form.password = '';
        this.form.devices = window.currentUserDevices ?? [];
        this.devices = window.currentUserDevices ?? [];
    },

    methods: {
        onChangePassword(event) {
            if (this.show_password == false) {
                event.target.closest('.grid-rows-3').classList.replace('grid-rows-3', 'grid-rows-4');
                event.target.closest('.grid-rows-4').nextElementSibling.classList.replace('grid-rows-3', 'grid-rows-4');

                this.show_password = true;
            } else {
                event.target.closest('.grid-rows-4').classList.replace('grid-rows-4', 'grid-rows-3');
                event.target.closest('.grid-rows-3').nextElementSibling.classList.replace('grid-rows-4', 'grid-rows-3');

                this.show_password = false;
            }
        },

        onDeleteDevice(index) {
            this.devices.splice(index, 1);
            this.form.devices = [...this.devices];
        },

        onAddDevice() {

            // Define a new device object
            let newDevice = {
                device_type: '',
                device_id: ''
            };

            // Ensure form.devices exists before pushing
            if (!Array.isArray(this.devices)) {
                this.devices = []; // Reinitialize if undefined
            }
            this.devices.push(newDevice);
            this.form.devices = [...this.devices];
        },

    }
});
