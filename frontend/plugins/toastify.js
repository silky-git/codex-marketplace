import Vue from 'vue';
import VueToastify from 'vue-toastify';

export default ({ app }) => {
    Vue.use(VueToastify, {}, app.router);
};
