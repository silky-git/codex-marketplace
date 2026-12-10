/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require("../../../../../resources/assets/js/bootstrap");

import Vue from "vue";

import DashboardPlugin from "../../../../../resources/assets/js/plugins/dashboard-plugin";

import Global from "../../../../../resources/assets/js/mixins/global";

import Form from "../../../../../resources/assets/js/plugins/form";
import BulkAction from "../../../../../resources/assets/js/plugins/bulk-action";

import axios from "axios";

// plugin setup
Vue.use(DashboardPlugin);

const app = new Vue({
    el: "#main-body",

    mixins: [Global],

    data: function () {
        return {
            form: new Form('warehouse'),
            bulk_action: new BulkAction('warehouses'),
            map: null,
            geocoder: null,
            pickup_marker: null,
            initialCoordinates:initialCoordinates ?? [],
        }
    },

    mounted() {
        let lat = this.initialCoordinates[0] ?? '24.759752394698843'
        let lng = this.initialCoordinates[1] ?? '46.707121145831465'
        let latLng = new google.maps.LatLng(lat, lng);
        let mapOptions = {
            center: latLng,
            zoom: 11,
            mapTypeId: google.maps.MapTypeId.ROADMAP,
            streetViewControl: false,
            mapTypeControl: false,
            fullscreenControl: false
        };
        this.map    = new google.maps.Map(document.getElementById("map"), mapOptions)
        this.geocoder = new google.maps.Geocoder();

        this.onAddressSearchChange()
        this.map.addListener('click', (event)=>{
            this.placeMarker(event.latLng)
        })
        this.placeMarker(latLng)
    },
    methods: {
        placeMarker: function placeMarker(coords){
            if(this.pickup_marker){
                this.pickup_marker.setMap(null);
            }
            this.pickup_marker = new google.maps.Marker({
                map: this.map,
                position: coords,
                draggable: true, // You can set this to false if you don't want it to be draggable
                animation: google.maps.Animation.RAISE,
                label: {
                    text: "P",
                    color: "white",
                    fontSize: "15px",
                },
            });
            this.pickup_marker.addListener('dragend', (event)=> {
                this.placeMarker(event.latLng);
            });
            this.updateCoords(coords)
        },
        updateCoords: function (coords){
            this.form.latitude = coords.lat()
            this.form.longitude = coords.lng()
            this.form.coverage_rang = this.form.coverage_rang ?? 10
            this.updateAddress(coords)
        },
        onAddressSearchChange(){
            const input = document.getElementById("search_address");
            const searchBox = new google.maps.places.SearchBox(input);

            // this.map.controls[google.maps.ControlPosition.TOP_LEFT].push(input);

            // Bias the SearchBox results towards the current map's viewport.
            this.map.addListener("bounds_changed", () => {
                searchBox.setBounds(this.map.getBounds());
            });
            this.addressChange(searchBox)
        },
        addressChange(event){
            event.addListener("places_changed", () => {
                const places = event.getPlaces();

                if (places.length == 0) {
                    return;
                }

                // Clear out the old markers.
                if (this.pickup_marker) {
                    this.pickup_marker.setMap(null);
                }

                const selectedPlace = places[0]; // Assuming you want only the first result
                if (!selectedPlace.geometry || !selectedPlace.geometry.location) {
                    return;
                }

                // Update the geoloc and input fields
                let geoloc = {
                    lat: selectedPlace.geometry.location.lat(),
                    lng: selectedPlace.geometry.location.lng(),
                };

                // Create a marker for the selected place.
                this.placeMarker(selectedPlace.geometry.location);


                // Center the map on the selected place
                this.map.setCenter(selectedPlace.geometry.location);
                this.map.setZoom(13);
            });
        },
        updateAddress(coords){

            // push address to select box
            this.geocoder.geocode({
                location: coords
            }).then((response) => {
                if (response.results[1]) {
                    this.form.address = (response.results[1]['formatted_address']);
                } else {
                    this.form.address = (response.results[0]['formatted_address']);
                }
            });

        }
    }
});
