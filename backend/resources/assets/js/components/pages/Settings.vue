<template>
    <div>
        <Loading v-if="is_loading" />
        <div v-else class="mb-4 px-8 w-2/3">
            <div class="text-schemePrimary-blue text-lg my-2 mx-1 font-semibold">
                Settings
            </div>
            <div class="w-full m-2 p-4 bg-white rounded-lg shadow">
                <div class="flex justify-start border-b border-gray-300 pb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z">
                        </path>
                    </svg>
                    <span class="text-lg font-semibold mx-2">
                        Default Settings
                    </span>
                </div>
                <div class="grid grid-cols-12 mt-4 mx-8">
                    <div class="col-span-6">
                        <label for="top_categories"
                            class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue ">
                            Top Categories
                        </label>
                        <Dropdown @changeFilter="(value) => (top_categories = value)" :label="'Top Categories'" value=""
                            :options="topCategories" class="mx-2" :default_option="defaultOptions.top_categories">
                        </Dropdown>

                        <label for="categories" class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue ">
                            Categories
                        </label>
                        <Dropdown @changeFilter="(value) => (categories = value)" :label="'Categories'"
                            :options="Categories" class="mx-2" :default_option="defaultOptions.categories"></Dropdown>
                    </div>

                    <div class="col-span-6">
                        <label for="tenant" class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue ">
                            Tenant
                        </label>
                        <Dropdown @changeFilter="(value) => (tenant = value)" class="mx-2" :label="'Tenant'"
                            :options="Tenants" :default_option="defaultOptions.tenant"></Dropdown>

                        <label for="time" class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue ">
                            Time
                        </label>

                        <TimeRange @changeFilter="(value) => (time = value)" :default_option="defaultOptions.time"
                            class="mx-2 pt-1"></TimeRange>
                    </div>

                    <div class="col-span-12">

                        <label for="date_range" class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue ">
                            Date Range
                        </label>
                        <DateRange @changeFilter="setDate" :default_option="defaultOptions.date_range" class="mx-2 pt-1" />
                    </div>
                </div>
                <div class=" flex justify-end my-2 mt-4">
                    <save-button @clickEvent="onEditSettings" />
                </div>
            </div>

        </div>

    </div>
</template>

<script>
import Dropdown from "../components/Dropdown.vue";
import Loading from "../components/LoadingComponent.vue";
import DateRange from "../components/DateRangeDropdown.vue";
import TimeRange from "../components/TimeRange.vue";
import SaveButton from "../buttons/SaveButton.vue";
import { mapGetters, mapActions } from "vuex";

export default {
    name: "Settings",
    props: {
    },
    components: {
        Dropdown,
        DateRange,
        TimeRange,
        SaveButton,
        Loading,
    },
    computed: {
        ...mapGetters("Settings", []),
    },
    props: {
        Categories: {
            type: Array,
            default: [],
        },
        topCategories: {
            type: Array,
            default: [],
        },
        Tenants: {
            type: Array,
            default: [],
        },
        currentlang: {
            type: String,
            default: ""
        },
        defaultOptions: {
            type: Object,
        }
    },
    data() {
        return {
            is_loading: false,
            BASE_URL: url,
            top_categories: '',
            categories: '',
            tenant: '',
            time: '',
            date_range: {},
        };
    },

    mounted() {
        this.is_loading = false;
    },
    watch: {
        defaultOptions: {
            immediate: true,
            handler(value) {
                this.top_categories = this.defaultOptions.top_categories.id ? this.defaultOptions.top_categories.id : null;
                this.categories = this.defaultOptions.categories.id ? this.defaultOptions.categories.id : null;
                this.tenant = this.defaultOptions.tenant.id ? this.defaultOptions.tenant.id : null;
                this.time = this.defaultOptions.time ? this.defaultOptions.time : null;
                this.date_range = this.defaultOptions.date_range.hasOwnProperty('from') || typeof (this.defaultOptions.date_range) == 'Object' ? this.defaultOptions.date_range : null;

            },
        },
    },
    methods: {
        ...mapActions("Settings", ["EditSettings"]),
        setDate(start, end) {
            this.date_range = {
                from: start,
                to: end
            }
        },
        onEditSettings() {
            this.EditSettings({
                BASE_URL: this.BASE_URL,
                top_categories: this.top_categories,
                categories: this.categories,
                tenant: this.tenant,
                time: this.time,
                date_range: this.date_range,
            })
        },
    },
};
</script>

<style lang="scss" scoped></style>
