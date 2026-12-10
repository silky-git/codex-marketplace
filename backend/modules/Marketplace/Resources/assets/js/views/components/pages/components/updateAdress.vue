<template>
    <div>
        <div class="h-full">
            <svg
                @click="toggleModal()"
                class="w-6 h-6 mx-3 edit_color_text cursor-pointer"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                ></path>
            </svg>
        </div>
        <div
            class="fixed z-10 top-16 sm:top-0 w-full left-0"
            :class="[hidden ? 'hidden' : '']"
            id="modal"
        >
            <div
                class="flex items-center justify-center min-height-100vh pt-4 px-4 pb-20 text-center sm:block sm:p-0"
            >
                <div class="fixed inset-0 transition-opacity">
                    <div class="absolute inset-0 bg-gray-900 opacity-75" />
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                    >&#8203;</span
                >
                <div
                    class="inline-block align-center bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle w-full sm:max-w-2xl sm:w-full"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="modal-headline"
                >
                    <div class="p-4">
                        <div
                            class="flex my-4 items-center justify-center text-xl font-bold"
                        >
                            Edit address
                        </div>
                        <form class="overflow-y-scroll dialog_h">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <div class="mb-6">
                                        <label
                                            for="text"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                            >Country*</label
                                        >
                                        <input
                                            type="text"
                                            id="text"
                                            v-model="adress.neighborhood"
                                            class="peer shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                            required
                                        />
                                        <p class="invisible peer-invalid:visible text-red-700 font-light">
                                            required input
                                        </p>
                                    </div>
                                    <div class="mb-6">
                                        <label
                                            for="Neighborhood*"
                                            disabled
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                            >Neighborhood*</label
                                        >
                                        <input
                                            type="text"
                                            id="Neighborhood"
                                            v-model="adress.neighborhood"
                                            class="peer shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                            required
                                        />
                                        <p class="invisible peer-invalid:visible text-red-700 font-light">
                                            required input
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <div class="mb-6">
                                        <label
                                            for="city"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                            >City*</label
                                        >
                                        <input
                                            type="text"
                                            id="city"
                                            v-model="adress.city"
                                            class="peer shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                            required
                                        />
                                        <p class="invisible peer-invalid:visible text-red-700 font-light">
                                            required input
                                        </p>
                                    </div>
                                    <div class="mb-6">
                                        <label
                                            for="street"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                            >Street</label
                                        >
                                        <input
                                            type="text"
                                            id="phone"
                                            v-model="adress.street"
                                            class="peer shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                            required
                                        />
                                        <p class="invisible peer-invalid:visible text-red-700 font-light">
                                            required input
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-6">
                                <label
                                    for="Addressline1"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                    >Address line1*</label
                                >
                                <input
                                    type="text"
                                    id="Addressline1"
                                    v-model="adress.line1"
                                    class="peer shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                    required
                                />
                                <p class="invisible peer-invalid:visible text-red-700 font-light">
                                    required input
                                </p>
                            </div>
                            <div class="mb-6">
                                <label
                                    for="Addressline2"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300"
                                    >Address line2*</label
                                >
                                <input
                                    type="text"
                                    id="Addressline2"
                                    v-model="adress.line2"
                                    class="peer shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                    required
                                />
                                <p class="invisible peer-invalid:visible text-red-700 font-light">
                                    required input
                                </p>
                            </div>
                        </form>
                    </div>
                    <div class="bg-gray-200 px-4 py-3 text-right">
                        <button
                            type="button"
                            class="py-2 px-4 bg-gray-500 text-white rounded hover:bg-gray-700 mr-2"
                            @click="toggleModal()"
                        >
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button
                            type="button"
                            @click="newadress(); ubdateadress();"
                            class="py-2 px-4 main_color_bg text-white rounded mr-2"
                        >
                            <i class="fas fa-plus"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "update_adress",

    props: {
        adress: {
            type: Object,
            default: {},
        },
    },
    data() {
        return {
            baseurl: "",
            hidden: true,
            addressUrl: "",
            updatedadress: {
                city_id: "",
                neighborhood: "",
                street: "",
                line1: "",
                line2: "",
            },
        };
    },
    methods: {
        getAdrsessUrl() {
            let url = window.location.href;
            let getUrl = url.replace("address-book", "addresses");

            this.addressUrl = getUrl;
        },
        toggleModal() {
            this.hidden = !this.hidden;
        },
        newadress() {
            this.updatedadress.city_id = "2";
            this.updatedadress.neighborhood = this.adress.neighborhood;
            this.updatedadress.street = this.adress.street;
            this.updatedadress.line1 = this.adress.line1;
            this.updatedadress.line2 = this.adress.line2;
        },
        ubdateadress() {
            axios
                .put(`${this.addressUrl}/${this.adress.id}`, this.updatedadress)
                .then(() => {
                    this.toggleModal();
                    this.$emit("update-adresses", "update");
                });
        },
    },
    mounted() {
        this.getAdrsessUrl();
    },
};
</script>
