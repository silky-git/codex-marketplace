import Vue from 'vue';
import VueToast from 'vue-toast-notification';
import 'vue-toast-notification/dist/theme-sugar.css';
Vue.use(VueToast, {
    // One of the options
    position: document.dir == 'rtl' ? 'top-left' : 'top-right',
    duration: 5000
})

/**
 * Opens Toast (Notification)
 * @param {String} message - Notification message
 * @param {String} type -  Notification Type i.e success, info, warning, error, default
 * @returns {void} Toast
 */
const toastNotify = (msg, ntype = 'success') => {
    Vue.$toast.open({
        message: msg,
        type: ntype
    });
}

export default toastNotify;
