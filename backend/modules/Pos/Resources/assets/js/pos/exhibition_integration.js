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
import VueDatetimeJs from "vue-datetime-js";
let _selected_lang = window.document.documentElement.lang;

const app = new Vue({
    el: "#app",

    mixins: [Global],
    components: {
        datePicker: VueDatetimeJs,
    },

    data: function () {
        return {
            form: new Form("setting"),
            locale: "en", // Change the locale as needed
            dateFormat: "YYYY-MM-DD", // Change the date format as needed
            pickerType: "datetime",
            hijriOptions: {
                adjustment: 0, // Adjustment for Hijri calendar
                hijriLocale: "en", // Hijri calendar locale
                useGlobalFormat: false, // Set to true to use a global format
            },
            localeConfig: {
                hijri: {
                    dow: 6,
                    dir: "rtl",
                    displayFormat: null,
                    lang: {
                        label:
                            (_selected_lang && _selected_lang.toLowerCase()) ===
                            "ar-sa"
                                ? "قمری"
                                : "Label",
                        submit:
                            (_selected_lang && _selected_lang.toLowerCase()) ===
                            "ar-sa"
                                ? "حسنا"
                                : "Submit",
                        cancel:
                            (_selected_lang && _selected_lang.toLowerCase()) ===
                            "ar-sa"
                                ? "إلغاء"
                                : "Cancel",
                        now:
                            (_selected_lang && _selected_lang.toLowerCase()) ===
                            "ar-sa"
                                ? "الآن"
                                : "Now",
                        nextMonth:
                            (_selected_lang && _selected_lang.toLowerCase()) ===
                            "ar-sa"
                                ? "الشهر القادم"
                                : "Next month",
                        prevMonth:
                            (_selected_lang && _selected_lang.toLowerCase()) ===
                            "ar-sa"
                                ? "الشهر السابق"
                                : "Previous month",
                    },
                },
            },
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

            // get window.enable_exhibition_integration value remove string quote and convert to boolean
            let enable_exhibition_integration = JSON.parse(
                window.enable_exhibition_integration
            );
            console.log(enable_exhibition_integration);
            this.$set(
                this.form,
                "enable_exhibition_integration",
                enable_exhibition_integration
            );
        },

        updateDate(value = "") {
            alert("Date changed" + value);
        },

        formatDate() {
            const parsedDate = moment(this.selectedDate);

            this.formattedDate = parsedDate.format("iYYYY-iM-iD");
        },

        customizeDatetimePicker() {
            // Access the datetime picker instance
            const datetimePicker = this.$refs.datetimePicker;

            // Create a custom button
            const customButton = document.createElement("button");
            customButton.textContent = "Custom Button";
            customButton.addEventListener("click", this.customButtonClick);

            // Find the parent element of the default buttons
            const defaultButtonContainer =
                datetimePicker.$el.querySelector(".vdatetime-buttons");

            // Append the custom button before the default buttons
            defaultButtonContainer.insertBefore(
                customButton,
                defaultButtonContainer.firstChild
            );
        },
        customButtonClick() {
            // Handle custom button click event
            console.log("Custom button clicked");
        },
    },
});

// Get the lang attribute value

// Check if the lang attribute is "ar-sa"
if (langAttributeValue.toLowerCase() === "ar-sa") {
    // Change the text content of the button with the text "الآن" in the popup to "now"
    var popup = document.querySelector(".vpd-wrapper.vpd-dir-rtl");
    if (popup) {
        var button = popup.querySelector(".vpd-actions button");
        if (button && button.textContent.trim() === "الآن") {
            button.textContent = "now";
        }
    }
}
