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
 import category from "./components/pages/Category";
 // plugin setup

 const app = new Vue({
     el: "#app",

     mixins: [Global],
     components: {
         category,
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
