<template>
    <div class="">
        <div class="space-y-4 p-6 dark:bg-black dark:text-white">
                <!-- Loader -->
                <div v-if="isLoading">
                    <div role="status" class="dark:bg-black dark:text-white">
                        <svg class="inline w-6 h-6 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                            viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                fill="currentColor" />
                            <path
                                d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                fill="currentFill" />
                        </svg>
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>

            <div v-if="!isLoading" class="space-y-4 px-2 w-80 dark:bg-black dark:text-white" >
                <!-- Header -->
                <div class="space-y-4 w-full">
                    <h1
                        class="font-bold text-schemePrimary-blue dark:text-white capitalize text-2xl pb-1 text-center mb-1">
                        {{ (translations.permissions.title) ? translations.permissions.title :'permissions '}}</h1>
                </div>
                <!-- Header Ends -->

                <div class="p-4">
                    <!-- Card -->
                    <div class="flex flex-col space-y-3 pb-5">
                        <div class="space-y-3">
                            <div class="">
                                <span v-if="authError" class="block mb-2 text-sm font-bold text-schemePrimary-red ">{{ (translations.permissions.invalid_credentials) ? translations.permissions.invalid_credentials : 'invalid credentials '}}</span>
                                <label for="manager"
                                :class="[
                                        currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                    ]"
                                    class="block mb-2 text-sm font-bold text-schemePrimary-blue dark:text-white">{{ (translations.permissions.manager) ? translations.permissions.manager : 'manager '}}</label>
                                <select
                                    v-model="email" name="email" dir="ltr"
                                    class="bg-gray-50 w-full border border-gray-300 text-sm rounded p-2 focus:ring-schemePrimary-blue focus:border-schemePrimary-blue focus:border-opacity-5">
                                    <!-- <option selected>Select Manager</option> -->
                                    <option v-for="manager in managers" :key="manager.email" v-text="manager.email"></option>
                                </select>
                            </div>
                            <div class="">
                                <label for="tax_number"
                                :class="[
                                        currentlang == 'ar-SA'
                                            ? 'text-right'
                                            : 'text-left',
                                    ]"
                                    class="block capitalize mb-2 text-sm font-bold text-schemePrimary-blue dark:text-white"> {{ (translations.permissions.password) ? translations.permissions.password :'password '}}
                                </label>
                                <input
                                    v-model="password" type="password" name="password"
                                    class="bg-gray-50 border border-gray-300  text-sm rounded focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full p-2 focus:border-opacity-5"
                                    :placeholder=" (translations.permissions.enter_manager_password) ? translations.permissions.enter_manager_password :'Enter manager password '">
                            </div>
                        </div>
                    </div>
                    <!-- Card Ends -->

                    <!-- Buttons -->
                    <div class="grid grid-cols-2 gap-6">
                        <button type="button" @click="$emit('closeComponent', false)"
                            class="px-6 py-1 capitalize rounded font-semibold shadow-sm border border-schemePrimary-blue dark:border-white dark:text-white hover:text-white hover:bg-schemePrimary-blue text-schemePrimary-blue">
                            {{ (translations.back)? translations.back
                            :'go back'}}
                        </button>
                        <button
                        @click="authenticate"
                            class="px-6 py-1 rounded font-semibold bg-schemeSecondary-green text-white capitalize">
                            <span v-if="!isProcessing">
                                {{ (translations.continue)? translations.continue
                                :'continue'}}
                            </span>
                        <span v-if="isProcessing"><svg role="status" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg"
                                class="inline mr-2 w-4 h-4 text-gray-200 animate-spin dark:text-gray-600"><path
                                d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                fill="currentColor"></path>
                                <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                fill="#1C64F2"></path></svg>
                        </span>
                        </button>
                    </div>
                    <!-- Buttons Ends -->
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import axios from 'axios';

export default {
    props: {
        companyName: { type: String, default: "" },
        companyId: { type: String | Number, required: false },
        currentlang: { type: String, default: "" },
        currency: {
            type: Object,
            default: function () {
                return {
                    decimal_mark: ".",
                    precision: 2,
                    symbol: "$",
                    symbol_first: 1,
                    thousands_separator: ",",
                };
            },
        },
        translations: {
            type: Object,
            default: function () {
                return {};
            },
        },
    },
    data() {
        return {
            managers: [],
            email: null,
            password: null,
            authError: null,
            isLoading: true,
            isProcessing: false,
        }
    },
    created() {
        this.shouldValidate()
        axios.get(url + '/pos/managers').then((response) => {
            this.managers = response.data
            this.isLoading = false
        });
},
    methods: {
        authenticate() {
            this.isProcessing = true;
            axios.post(url + '/pos/managers', {
                email: this.email,
                password: this.password,
            }, {
                'X-CSRF-TOKEN': window.Laravel.csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'multipart/form-data'
            })
            .then((response)=> {
                this.isProcessing = false;
                this.$emit('managerAuthenticated')
            }).catch(() => {
                this.isProcessing = false;
                this.authError = true
            })
        },
        shouldValidate() {
            axios.get(url + '/pos/managers/should-validate')
            .then(res => {
                this.$emit('managerAuthenticated')
            })
        }
    }
}
</script>
