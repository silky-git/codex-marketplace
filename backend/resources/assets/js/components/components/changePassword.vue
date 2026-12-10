<template>
    <div>
        <div class="w-full m-2 p-4 bg-white rounded-lg shadow">
            <div class="flex justify-start border-b border-gray-300 pb-4">
                <span class="text-lg font-semibold"> Change Password </span>
            </div>
            <div class="grid grid-cols-5 mt-4">
                <div class="col-span-3">
                    <div class="font-semibold my-2 text-schemePrimary-blue">
                        Current Password
                    </div>
                    <div class="relative">
                        <input
                            placeholder=""
                            v-model="CurrentPassword"
                            :type="showCurrentPassword ? 'text' : 'password'"
                            class="text-md block px-3 py-2 rounded-lg w-full bg-white border-2 border-gray-300 placeholder-gray-600 shadow-md focus:placeholder-gray-500 focus:bg-white focus:border-gray-600 focus:outline-none"
                        />
                        <div
                            class="absolute top-2 cursor-pointer  right-0 pr-3 flex items-center"
                        >
                        <svg class="h-6 w-6 text-gray-700" @click="showCurrentPassword = !showCurrentPassword" v-if="showCurrentPassword" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          </svg>

                          <svg class="h-6 w-6 text-gray-700" @click="showCurrentPassword = !showCurrentPassword" v-else fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
                          </svg>
                        </div>
                    </div>
                    <div class="font-semibold my-2 text-schemePrimary-blue">
                        New Password
                    </div>
                    <div class="relative">
                        <input
                            placeholder=""
                            :type="showNewPassword ? 'text' : 'password'"
                            v-model="NewPassword"
                            class="text-md block px-3 py-2 rounded-lg w-full bg-white border-2 border-gray-300 placeholder-gray-600 shadow-md focus:placeholder-gray-500 focus:bg-white focus:border-gray-600 focus:outline-none"
                        />
                        <div
                            class="absolute top-2 cursor-pointer  right-0 pr-3 flex items-center"
                        >
                        <svg class="h-6 w-6 text-gray-700" @click="showNewPassword = !showNewPassword" v-if="showNewPassword" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          </svg>

                          <svg class="h-6 w-6 text-gray-700" @click="showNewPassword = !showNewPassword" v-else fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
                          </svg>
                        </div>
                    </div>
                    <div class="font-semibold my-2 text-schemePrimary-blue">
                        Confirm New Password
                    </div>
                    <div class="relative">
                        <input
                            placeholder=""
                            v-model="ConfirmNewPassword"
                            :type="showConfirmNewPassword ? 'text' : 'password'"
                            class="text-md block px-3 py-2 rounded-lg w-full bg-white border-2 border-gray-300 placeholder-gray-600 shadow-md focus:placeholder-gray-500 focus:bg-white focus:border-gray-600 focus:outline-none"
                        />
                        <div
                            class="absolute top-2 cursor-pointer  right-0 pr-3 flex items-center"
                        >
                        <svg class="h-6 w-6 text-gray-700" @click="showConfirmNewPassword = !showConfirmNewPassword" v-if="showConfirmNewPassword" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          </svg>

                          <svg class="h-6 w-6 text-gray-700" @click="showConfirmNewPassword = !showConfirmNewPassword" v-else fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
                          </svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class=" flex justify-end my-2">
                <button type="button" class=" inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium text-white bg-schemeSecondary-green rounded-md" @click="onEditPassword"> Save</button>
            </div>
        </div>
    </div>
</template>

<script>
import { mapActions } from "vuex";
export default {
    name: "Accounting2ChangePassword",
    components: {
    },
    computed: {
    },
    data() {
        return {
            is_loading: false,
            showCurrentPassword: false,
            showNewPassword: false,
            showConfirmNewPassword: false,
            CurrentPassword:"",
            NewPassword:"",
            ConfirmNewPassword:"",
            BASE_URL: url,
        };
    },
    mounted() {
    },
    methods: {
        ...mapActions("Profile", ["EditChangePassword"]),

        onEditPassword(){
            console.log("onEditPassword:", this.BASE_URL);
            this.EditChangePassword({
                BASE_URL : this.BASE_URL,
                current_password: this.CurrentPassword,
                new_password: this.NewPassword,
                new_confirm_password : this.ConfirmNewPassword,
            })
        },
    },
};
</script>

<style lang="scss" scoped></style>
