/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('../../../../../../resources/assets/js/bootstrap');

import Vue from "vue";
import VueCarousel from "vue-carousel";
Vue.use(VueCarousel);
import Global from '../../../../../../resources/assets/js/mixins/global';
import Home from "./components/pages/Home";
// plugin setup

//  Vue.component('home', require('./../../components/Home.vue').default);

const app = new Vue({
    el: "#app",

    mixins: [Global],
    components: {
        Home,
        carousel: VueCarousel.Carousel,
        slide: VueCarousel.Slide,
    },
    data: function () {
        return {};
    },
    created() {
    },
    methods: {
        //
    },
});
