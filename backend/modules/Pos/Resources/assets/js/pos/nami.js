/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */
require("../../../../../../resources/assets/js/bootstrap");

import Vue from "vue";
import DashboardPlugin from "../../../../../../resources/assets/js/plugins/dashboard-plugin";

import Global from "../../../../../../resources/assets/js/mixins/global";
import Form from "../../../../../../resources/assets/js/plugins/form";
Vue.use(DashboardPlugin);

import NamiPaymentGatewayService from "../../../../../../resources/assets/js/modules/pos/services/NamiPaymentGatewayService.js";

const app = new Vue({
    el: "#app",

    mixins: [Global],
    components: {},

    data: function () {
        return {
            form: new Form("setting"),
        };
    },
    created() {},
    mounted() {
        console.log("mounted");
        // Trigger an event or perform some action after the page has loaded
        this.$nextTick(() => {
            this.handleCheckboxChange();
        });
    },
    methods: {
        handleCheckboxChange() {
            // Perform initial action when the page loads

            // get window.enable_nami_integration value remove string quote and convert to boolean
            this.$set(this.form, "enable_nami", window.enable_nami_integration);
        },

        async onSubmit() {
            const namiService = new NamiPaymentGatewayService();
            console.log("onSubmit", this.form);

            //if nami is enable the check the connection from namiservice
            if (this.form.enable_nami) {
                try {
                    const isConnected = await namiService.checkConnection({
                        ip: this.form.terminal_ip_address,
                        port: this.form.terminal_port,
                    });
                    
                    this.form.submit();
                } catch (error) {
                    console.log("error", error);
                    this.$notify({
                        type: "danger",
                        title: "Error",
                        message: "Connection failed. Please check your IP and Port.",
                    });
                    return;
                }
            }else{
                this.form.submit();
            }
        },
    },
});
