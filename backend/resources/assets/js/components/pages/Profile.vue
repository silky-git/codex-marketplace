<template>
    <div>
        <Loading v-if="is_loading"/>
        <div v-else class="mb-4 px-8">
        <div class="text-schemePrimary-blue text-lg my-2 mx-1 font-semibold">
            Edit User Profile
        </div>
        <div class="w-full m-2 p-4 bg-white rounded-lg shadow">
            <div class="flex justify-start border-b border-gray-300 pb-4">
                <svg
                    class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"
                    ></path>
                </svg>
                <span class="text-lg font-semibold mx-2">
                    Personal Details
                </span>
            </div>
            <div class="grid grid-cols-5 mt-4">
                <div class="col-span-3">
                    <div class="font-semibold my-2 text-schemePrimary-blue">
                        <label for="name"
                        :class="[
                            currentlang == 'ar-SA'
                                ? 'text-right'
                                : 'text-left',
                        ]"
                            class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue ">
                            Name
                        </label>
                    </div>
                    <input
                        v-model="getProfile.data.name"
                        type="text"
                        id="name"
                        class="rounded-md my-2 mx-1 w-full"
                    />
                    <div class="font-semibold my-2 text-schemePrimary-blue">
                        <label for="email"
                        :class="[
                            currentlang == 'ar-SA'
                                ? 'text-right'
                                : 'text-left',
                        ]"
                            class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue ">
                            Email
                        </label>
                    </div>
                    <input
                        v-model="getProfile.data.email"
                        type="text"
                        class="rounded-md my-2 mx-1 w-full"
                    />
                </div>
                <!-- <div class="col-span-2">
                    <div class="flex justify-center mt-8">
                        <div class="rounded-lg shadow-xl bg-gray-50 lg:w-1/2">
                            <div class="m-4">
                                <div
                                    class="flex items-center justify-center w-full"
                                >
                                    <label
                                        class="flex flex-col w-full h-32 border-4 border-dashed hover:bg-gray-100 hover:border-gray-300"
                                    >
                                        <div
                                            class="flex flex-col items-center justify-center pt-7"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-12 h-12 text-gray-400 group-hover:text-gray-600"
                                                viewBox="0 0 20 20"
                                                fill="currentColor"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                            <p
                                                class="pt-1 text-sm tracking-wider text-gray-400 group-hover:text-gray-600"
                                            >
                                                Select a photo
                                            </p>
                                        </div>
                                        <input type="file" class="opacity-0" />
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
        <div class="w-full m-2 p-4 bg-white rounded-lg shadow">
            <div class="flex justify-start border-b border-gray-300 pb-4">
                <svg
                    class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"
                    ></path>
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                    ></path>
                </svg>
                <span class="text-lg mx-2 font-semibold"> Preferences </span>
            </div>
            <div class="grid grid-cols-5 mt-4">
                <div class="col-span-3">
                    <!-- <div class="font-semibold my-2 text-schemePrimary-blue">
                        Default Date Filter
                    </div> -->
                    <!-- <select
                        id="dateFilter"
                        v-model="selectedDate"
                        v-on:change="print"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    >
                        <option disabled selected  value="''">Choose default date filter</option>
                     
                        <option v-for="option in dateOptions" v-bind:selected="isSelected(option)" v-bind:value="option">{{ option }}</option>

                    </select> -->
                    <div class="font-semibold my-2 text-schemePrimary-blue">
                        Language
                    </div>
                    <select
                        id="language"
                        v-model="selectedLang"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    >
                        <option disabled selected  value="''">Choose language Page</option>
                        <option
                            v-for="(lang, index) in language"
                            :key="language[index]"
                            :value="lang.value"
                        >
                            {{ lang.name }}
                        </option>
                    </select>
                </div>
            </div>
        </div>
        <div class=" flex justify-end my-2">
            <button type="button" class=" inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium text-white bg-schemeSecondary-green rounded-md" @click="onEditProfile"> Save</button>
        </div>
        <changePassword/>
    </div>

    </div>
</template>

<script>
import changePassword from '../components/changePassword.vue';
import Loading from "../components/LoadingComponent.vue";
import { mapGetters, mapActions } from "vuex";
export default {
    name: "Profile",
    props: {
        currentlang: { type: String, default: "" },
    },
    components: {
        changePassword,
        Loading,
    },
    computed: {
        ...mapGetters("Profile", [

            "getProfile",

        ]),
    },
    data() {
        return {
            is_loading: false,
            language: [
                {name: 'English', value: 'en-GB'},
                // {name: 'Arabic', value: 'ar-SA'},
            ],
            selectedLang:'',
            BASE_URL: url,
            selectedDate: 'yesterday',
            dateOptions: ['month', 'last_month', 'yesterday', 'today']
        };
    },

    mounted() {
        this.is_loading = true;
        this.fetchProfile(this.BASE_URL).then(()=> {
            this.is_loading = false;
        });

    },

    methods: {
        ...mapActions("Profile", ["fetchProfile" , "EditProfile"]),
        onEditProfile(){
            this.EditProfile({
                BASE_URL : this.BASE_URL,
                name: this.getProfile.data.name,
                email: this.getProfile.data.email,
                language : this.selectedLang,
                date: this.selectedDate,
            })
        },

        isSelected(option) {
            return option === this.selectedDate
        },

        print(){
            console.log(this.selectedDate);
        }

    },
};
</script>

<style lang="scss" scoped></style>
