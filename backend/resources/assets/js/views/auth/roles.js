/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('../../bootstrap');

import Vue from 'vue';

import DashboardPlugin from '../../plugins/dashboard-plugin';

import Global from '../../mixins/global';

import Form from '../../plugins/form';
import BulkAction from '../../plugins/bulk-action';

// plugin setup
Vue.use(DashboardPlugin);

const app = new Vue({
    el: '#app',

    mixins: [
        Global
    ],

    data: function () {
        return {
            form: new Form('role'),
            bulk_action: new BulkAction('roles'),
            permissions: {
                'all': allPermissions ? JSON.parse(allPermissions) : [],
                'read': readPermissions ? JSON.parse(readPermissions) : [],
                'create': createPermissions ? JSON.parse(createPermissions) : [],
                'update': updatePermissions ? JSON.parse(updatePermissions) : [],
                'delete': deletePermissions ? JSON.parse(deletePermissions) : [],
                'read_admin_panel': readAdminPortal,
                'read_client_portal': readClientPortal,
            },
            tab: 'read',
        }
    },
    mounted() {
        if (rolePermissions) {
            this.form.permissions = JSON.parse(rolePermissions)
        }

        if (typeof this.form.permissions !== 'undefined' && !this.form.permissions.length) {
            this.form.permissions = [];
        }
    },
    methods: {
        permissionSelectAll() {
            console.log('Select All');

            if (this.permissions.all.length) {
                this.permissions.all.forEach(function (value) {
                    this.setFormPermission(value);
                }, this);
            }
        },
        permissionUnselectAll() {
            console.log('Deselect All');

            this.form.permissions = [];
        },

        select(type) {
            console.log(type);
            let values = this.permissions[type];
            if (values.length) {
                values.forEach(function (value) {
                    this.setFormPermission(value);
                }, this);
            }
        },
        fullAccess(event, ids) {
            ids = JSON.parse(ids);
            let id = event.target.id;
            for (let key in ids) {
                if (ids.hasOwnProperty(key)) {
                    let checkbox = document.getElementById('permissions-' + `${key}`);

                    if (document.getElementById(id).checked) {
                        checkbox.checked = true;
                        this.setFormPermission(Number(key));

                    } else {
                        checkbox.checked = false;
                        this.unsetFormPermission(Number(key));
                    }
                }
            }
        },
        unselect(type) {
            let values = this.permissions[type];
            if (values.length) {
                for (let i = 0; i < values.length; i++) {
                    let index = this.form.permissions.indexOf(values[i]);
                    if (index > -1) {
                        this.form.permissions.splice(index, 1);
                    }
                }
            }
        },
        setFormPermission(permission) {
            if (this.form.permissions.includes(permission)) {
                return;
            }

            if ((this.permissions.read_admin_panel == permission) || (this.permissions.read_client_portal == permission)) {
                if (this.permissions.read_admin_panel == permission && this.form.permissions.includes(this.permissions.read_client_portal)) {
                    return;
                } else if (this.permissions.read_client_portal == permission && this.form.permissions.includes(this.permissions.read_admin_panel)) {
                    return;
                }

                this.form.permissions.push(permission);

                return;
            }

            this.form.permissions.push(permission);
        },
        unsetFormPermission(permission) {

            if ((this.permissions.read_admin_panel == permission) || (this.permissions.read_client_portal == permission)) {
                if (this.permissions.read_admin_panel == permission && this.form.permissions.includes(this.permissions.read_client_portal)) {
                    return;
                } else if (this.permissions.read_client_portal == permission && this.form.permissions.includes(this.permissions.read_admin_panel)) {
                    return;
                }

                let index = this.form.permissions.indexOf(permission);
                if (index > -1) {
                    this.form.permissions.splice(index, 1);
                }
                return;
            }

            let index = this.form.permissions.indexOf(permission);
            if (index > -1) {
                this.form.permissions.splice(index, 1);
            }
        },
        setTab(tab) {
            this.tab = tab
        }
    }
});
