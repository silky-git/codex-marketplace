<template>
    <div class="relative z-10 py-10 overflow-hidden rounded-lg shadow-2xl bg-body ltr:pl-10 rtl:pr-10">
        <div class="pr-10">
            <WizardSteps :active_state="active"></WizardSteps>
        </div>

        <div modal-container class="flex flex-col justify-between" style="height:565px;">
            <div v-if="pageLoad"
                class="absolute top-0 bottom-0 left-0 right-0 z-50 flex items-center justify-center w-full h-full bg-white rounded-lg">
                <span class="text-lg material-icons form-spin animate-spin text-9xl">data_usage</span>
            </div>

            <div class="flex flex-col mt-6 lg:flex-row">
                <div class="w-full mt-3 lg:w-1/2 ltr:pr-10 rtl:pl-10">
                    <div class="grid sm:grid-cols-6">
                        <h1 class="mb-2 sm:col-span-6 text-black-300">
                            {{ translations.finish.recommended_apps }}
                        </h1>
                        <div v-for="(item, index) in modules" :key="index" class="mb-6 sm:col-span-6">
                            <a :href="`#`" class="flex items-center">
                                <div class="w-1/4">
                                    <!-- <img v-for="(file, indis) in item.files" :key="indis" v-if="file.media_type == 'image' && file.pivot.zone == 'thumbnail'"
                                    :src="file.path_string"
                                    :alt="item.name"
                                    class="object-cover rounded-lg"
                                    /> -->
                                    <img :src="item.image" :alt="item.name" class="object-cover rounded-lg" />
                                </div>
                                <div class="w-3/4 ltr:pl-8 rtl:pr-8">
                                    <span class="font-medium">{{ item.name }}</span>
                                    <div class="h-10 my-2 text-sm text-black-300 line-clamp-2"
                                        v-html="item.description"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="lg:hidden">
                        <base-button
                            class="relative flex items-center justify-center px-5 py-3 mx-auto mt-5 text-base font-semibold text-white rounded-md btn disabled:opacity-50 bg-schemeSecondary-green hover:bg-schemeTertiary-green hover:bg-gray-100"
                            @click="finish()">
                            {{ translations.finish.create_first_invoice }}
                        </base-button>
                    </div>
                </div>

                <div class="relative right-0 hidden w-1/2 mt-3 ltr:pl-10 rtl:pr-10 lg:flex lg:flex-col">
                    <div class="p-6 rounded-tl-lg rounded-bl-lg bg-schemePrimary-blue">
                        <div class="w-48 text-2xl font-semibold leading-9 text-white rtl:float-left rtl:text-left">
                            {{ translations.finish.apps_managing }}
                        </div>
                        <div style="width:372px; height:372px;"></div>
                        <img :src="image_src" class="absolute top-0 right-2" alt="" />
                    </div>
                    <base-button
                        class="relative flex items-center justify-center px-5 py-3 m-auto text-base font-semibold bg-white rounded-md rounded-lg disabled:opacity-50 bottom-48 hover:bg-gray-100 text-schemePrimary-blue btn-default"
                        @click="finish()">
                        {{ translations.finish.create_first_invoice }}
                    </base-button>
                </div>

            </div>
        </div>
    </div>
</template>

<script>
import WizardSteps from "./Steps.vue";

export default {
    name: "Finish",

    components: {
        WizardSteps
    },

    props: {
        modules: {
            type: [Object, Array],
        },

        translations: {
            type: [Object, Array],
        },

        pageLoad: {
            type: [Boolean, String]
        }
    },

    data() {
        return {
            active: 3,
            route_url: url,
            image_src: app_url + "/public/img/wizard-modules.png",
        };
    },

    created() {
        window.axios({
            method: "PATCH",
            url: url + "/wizard/finish",
        })
            .then((response) => {
            })
            .catch((error) => {
                this.$notify({
                    message: this.translations.finish.error_message,
                    timeout: 1000,
                    icon: "",
                    type: 0
                });

                this.prev();
            });
    },

    methods: {
        prev() {
            if (this.active-- > 2);

            this.$router.push("/wizard/taxes");
        },

        finish() {
            window.location.href = url + "/sales/invoices/create";
        },
    },
};
</script>

<style scoped>
@media only screen and (max-width: 991px) {
    [modal-container] {
        height: 100% !important;
    }
}
</style>
