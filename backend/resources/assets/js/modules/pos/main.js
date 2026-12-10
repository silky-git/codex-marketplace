/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./../../bootstrap');

import axios from 'axios';
import Vue from 'vue';
import store from './store/index.js'

import Form from './../../plugins/form';
import App from "./components/App.vue";
import productsSection from './components/layout/productsSection'
import SelectPosBranch from "./components/SelectPosBranch.vue";

new Vue({
    el: '#pos',
    store: store,
    components: {
        App,
        SelectPosBranch,
        productsSection,
    },
    data() {
        return {
            //  form: new Form('auth'),
        }
    },
    mounted() {

    },
    created() {},

    methods: {},
    // pinia
});
