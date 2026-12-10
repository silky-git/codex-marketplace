/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require("./bootstrap");

import axios from "axios";
import Vue from "vue";
import VueRouter from "vue-router";
import VueApexCharts from "vue-apexcharts";
import App from "./components/App.vue";
import store from "./store/index.js";
// pages
import Profile from "./components/pages/Profile.vue";
import Dashboard from "./components/pages/Dashboard.vue";
import Inventory from "./components/pages/Inventory.vue";
import Settings from "./components/pages/Settings.vue";
import Tenants from "./components/pages/Tenants.vue";
import Vendor from "./components/pages/Vendor.vue";
import Registers from "./components/pages/Registers.vue";
import TenantsItems from "./components/pages/TenantsItems.vue";
import Items from "./components/pages/Items.vue";
import Users from "./components/pages/Users.vue";
import UserCreate from "./components/pages/UserCreate.vue";
import Subscriptions from "./components/pages/Subscriptions.vue";


Vue.use(VueApexCharts);
Vue.use(VueRouter);
Vue.component("apexchart", VueApexCharts);
var global_path = new URL(url).protocol + "//" + window.location.host;
var base_path = url.replace(global_path, "");

const router = new VueRouter({
    mode: "history",
    base: base_path,
    routes: [
        {
            path: "/kpi",
            name: "kpi",
            component: Dashboard,
        },
        {
            path: "/kpi/profile",
            name: "Profile",
            component: Profile,
        },
        {
            path: "/kpi/dashboard",
            name: "Dashboard",
            component: Dashboard,
        },
        {
            path: "/kpi/registers",
            name: "Registers",
            component: Registers,
        },
        {
            path: "/kpi/tenants",
            name: "Tenants",
            component: Tenants,
        },
        {
            path: "/kpi/tenants/details/:item_id",
            component: Vendor,
            name: "Vendor",
            props: true,
        },
        {
            path: "/kpi/inventory",
            name: "Inventory",
            component: Inventory,
        },
        {
            path: "/kpi/items",
            name: "TenantsItems",
            component: TenantsItems,
        },
        {
            path: "/kpi/items/:tenant_id",
            name: "items",
            component: Items,
        },
        {
            path: "/kpi/subscriptions",
            name: "Subscriptions",
            component: Subscriptions,
        },
        {
            path: "/kpi/settings",
            name: "Settings",
            component: Settings,
        },
        {
            path: "/kpi/users",
            name: "Users",
            component: Users,
        },{
            path: "/kpi/users/create",
            name: "UserCreate",
            component: UserCreate,
        },

        {
            path: "/kpi/users/edit/:id",
            name: "UpdateCreate",
            component: UserCreate,
        }
    ],
    linkActiveClass: "active",
    scrollBehavior: (to, from, savedPosition) => {
        if (savedPosition) {
            return savedPosition;
        }

        if (to.hash) {
            return { selector: to.hash };
        }

        return { x: 0, y: 0 };
    },
});

new Vue({
    el: "#kpi",
    router,
    store,
    render: (h) => h(App),
});
