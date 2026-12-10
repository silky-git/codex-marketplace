/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require("./../../bootstrap");

import Vue from "vue";

import Form from "./../../plugins/form";
import Swiper, { Navigation, Pagination, Autoplay } from "swiper";
import Global from './../../mixins/global';
import DashboardPlugin from './../../plugins/dashboard-plugin';
// Vue.use(DashboardPlugin);
import AkauntingSelect from "./../../components/AkauntingSelect";
import AkauntingDate from './../../components/AkauntingDate.vue'
import AkauntingRadioGroup from "./../../components/AkauntingRadioGroup";
// import DashboardPlugin from "./../../plugins/dashboard-plugin";
import VueDatetimeJs from 'vue-datetime-js';
Vue.use(DashboardPlugin);

const login = new Vue({
    el: "#app",
    mixins: [
        Global
    ],
    components: {
        AkauntingSelect,
        AkauntingDate,
        AkauntingRadioGroup,
        datePicker: VueDatetimeJs,
    },
    data: function () {
        return {
            form: new Form("auth"),
            openLangSwitcher: false,
            error: {"status": false, "message": ""},

            step: 1,
            loginMap : false,
            loginMapSrc: false,
            geoLocation: {},
            cities:[],
             loginSlider: {
                elements: document.getElementsByClassName("login-slide"),
                currentIndex: 0,
                canvaUpdate: (data) => {
                    let canva = document.getElementById("login-slider-canva");
                    canva.innerHTML = data;
                },
                next: (index) => {
                    if (index <= this.loginSlider.elements.length) {
                        this.loginSlider.currentIndex = index;
                        this.loginSlider.canvaUpdate(
                            this.loginSlider.elements[index].innerHTML
                        );
                        this.loginSlider.animateChanges();
                    } else {
                        this.loginCanva();
                    }
                },
                animateChanges: () => {
                    let canva = document.getElementById("login-slider-canva");
                    if (canva.classList.contains("fade-in-text")) {
                        canva.classList.remove("fade-in-text");
                    }

                    setTimeout(() => {
                        canva.classList.add("fade-in-text");
                    }, 10);
                },
            },

        };
    },

    mounted() {
 Swiper.use([Navigation, Pagination, Autoplay]);

        new Swiper(".swiper-container", {
            loop: true,
            speed: 1000,
            allowTouchMove: true,
            autoplay: {
                delay: 3000,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
        });

        this.checkNotify();
        this.loginCanva();
    },
    watch: {
    // "form.date":(newval){
    //     if (newval){
    //         return newval.toLocaleDateString('en');
    //     }
    // }
    },
    methods: {
        steper(value){
            this.step = Math.min(Math.max(this.step + value, 1), 3);

            switch(this.step) {
                case 2:
                    this.getLocation();
                    this.stepOneValidation();
                    break;
                case 3:

                    this.stepTwoValidation();
                    break;
              }

        },

        stepOneValidation(){
            if(this.step == 2){
                if ( this.form.cr_name && this.form.cr_expire_date) {

                    if (this.form.vat == 'Exists') {
                        // validate vat_number being 15 digits starting with 3 and ending with 3
                        if (this.form.vat_number && this.form.vat_number.length == 15 && this.form.vat_number.match(/^[3][0-9]+[3]$/) != null){
                            this.step = 2
                            this.error.status = false;

                        }else{
                            this.step = 1
                            this.error.status = true;
                            this.error.message = '<span> Please make sure all fields are filled with VAT number being 15 digits starting with 3 and ending with 3 </span>';
                        }
                    } else {
                        this.step = 2
                        this.error.status = false;
                    }
                }else{
                    this.step = 1
                    this.error.status = true;
                    this.error.message = '<span> Please make sure all fields are filled and CR Number is 10 digits long</span>';
                    
                }
            }

        },
        stepTwoValidation(){
            if (this.step == 3){
                // validate store_name, city, street are all characters
                if (this.form.store_name && this.form.city && this.form.street && (this.form.phone.length == 9) && (this.form.phone.match(/^[0-9]+$/) != null) && (this.form.store_name.match(/^[^\d]+$/ ) != null) && (this.form.city.match(/^[^\d]+$/ ) != null) ) {
                    this.step = 3
                    this.error.status = false;
                } else {
                    // show error message
                    this.error.status = true;
                    this.step = 2

                    if (!this.form.store_name || !this.form.city || !this.form.street || !this.form.phone || (this.form.phone.length != 9)) {
                        this.error.message = '<span> Please fill in all fields, and make sure phone number is 9 digits long </span>';
                        return
                    }

                    if ((this.form.store_name.match(/^[^\d]+$/ ) != null) || (this.form.city.match(/^[^\d]+$/ ) != null) ){
                        this.error.message = "<span> Please make sure store name and city doesn't contain numbers </span>";
                    }
                }
            }
        },

        onSubmit() {
            this.form.submit();
        },
        onChangeCountry() {
            this.resetCities()

            let countryId = this.form.country_id;
            if(! countryId) {
                return this.resetCities()
            }

            // url = 'country/' + countryId +'/cities';
            let promis = Promise.resolve(axios.get(url + '/marketplace/countries/' + countryId +'/cities'));

            promis.then(response => {
                    if (response.data) {
                        this.cities = response.data.data
                    }
                })
                .catch(error => {
                    this.resetCities()
                });
        },
        resetCities() {
            this.cities = []
            this.form.category_id = ''
        },

        // Check Default set notify > store / update action
        checkNotify: function () {
            if (!flash_notification) {
                return false;
            }

            flash_notification.forEach((notify) => {
                let type = notify.level;

                this.$notify({
                    message: notify.message,
                    timeout: 5000,
                    icon: "",
                    type,
                });
            });
        },

        // Check login slider
        loginCanva() {

            if(this.loginSlider.elements.length == 0) {
                return false;
            }

            this.loginSlider.canvaUpdate(
                this.loginSlider.elements[0].innerHTML
            );
            this.loginSlider.currentIndex = 0;
            this.loginSlider.animateChanges();
        },

        /**
         * Submits language form
         * @params {string} - Form ID
         * @params {string} - Selected Language key
         * @return {void} - void
         */
        submitLangForm(id, selectedLanguageKey) {
            let langInput = document.getElementById(
                "auth_layout_language_form_input"
            );
            langInput.value = selectedLanguageKey;
            let form = document.getElementById(id);
            form.submit();
        },

        /**
         * Signup second step geolocation
         * Geolocation support
         * @return {void} - void
         */
        getLocation() {
            if (navigator.geolocation) {
                const successCallback = (position) => {
                    this.showPosition(position).then(() => {
                        if(!this.loginMap){
                            this.ShowLocation();
                        }
                    })
                };
                const errorCallback = (error) => {
                    console.log(error);
                };
                navigator.geolocation.getCurrentPosition(successCallback, errorCallback);
            } else {
                // alert("Geolocation is not supported by this browser.");
            }
        },

        showPosition(position) {
            return new Promise((resolve, reject) => {
                this.geoLocation["latitude"] = position.coords.latitude;
                this.geoLocation["longitude"] = position.coords.longitude;

                // Create the Google Maps iframe URL with the latitude and longitude values
                var mapUrl = "https://maps.google.com/maps?q=" + this.geoLocation.latitude +  "," + this.geoLocation.longitude + "&output=embed";

                // Set the iframe source to the Google Maps URL
                var mapIframe = document.getElementById("map-iframe");
                mapIframe.src = mapUrl;
                this.loginMapSrc = mapUrl;

                // Check if the Google Maps page times out
                var timeout = setTimeout(() => {
                    reject(new Error("Page Timed Out."));
                }, 5000); // Set the timeout duration (in milliseconds) as needed

                // Resolve the promise when the iframe loads successfully
                mapIframe.onload = () => {
                    clearTimeout(timeout);
                    resolve();
                };
            });
        },


        ShowLocation() {
            // Retrieve the street name and city using the provided service
            axios.get(`https://geocode.maps.co/reverse?lat=${this.geoLocation.latitude}&lon=${this.geoLocation.longitude}`).then(response => {
                  // city and street name
                  var city = response.data.address.city;
                  var streetName = response.data.address.road
      
                  this.form.street = streetName;
                  this.form.city = city;

                  this.loginMap = true;
      
              })
              .catch(error => {
                console.error('Error:', error);
              });
          }
    },
});
