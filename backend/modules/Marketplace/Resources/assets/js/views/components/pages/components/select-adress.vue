<template>
    <div>
        <div class="h-full flex justify-end">
            <span
                class="p-2 flex productAddress rounded"
                @click="toggleModal()"
            >
                <span class="mx-2"> Delivery to </span>
                <svg
                    class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                    ></path>
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                    ></path>
                </svg>
            </span>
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
                            class="flex my-4 items-center justify-center text-xl font-bold main_color_bg text-white rounded p-3"
                        >
                            Select Address
                        </div>
                        <div
                            class="chooseAdress grid grid-cols-12 mb-4 productSingleAdress rounded py-2"
                            v-for="item in getAdress"
                            :key="item.id"
                        >
                            <div
                                class="col-span-2 sm:col-span-1 flex items-center justify-center"
                            >
                                <input
                                    id="default-adress-1"
                                    type="radio"
                                    :value="item.id"
                                    v-model="selectedAdress"
                                    @change="$emit('update-adresses', selectedAdress)"
                                    name="adress"
                                    class="w-4 my-4 mr-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                />
                            </div>
                            <div
                                class="Adress col-span-10 sm:col-span-11 grid grid-cols-3"
                            >
                                <div
                                    class="col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-x-4"
                                >
                                    <div>
                                        <div>
                                            <span class="font-bold"
                                                >Country:</span
                                            >
                                            <span>{{ item.neighborhood }}</span>
                                        </div>
                                        <div>
                                            <span class="font-bold"
                                                >Neighborhood:</span
                                            >
                                            <span>{{ item.neighborhood }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div>
                                            <span class="font-bold">City:</span>
                                            <span>{{
                                                item.city ? item.city : "---"
                                            }}</span>
                                        </div>
                                        <div>
                                            <span class="font-bold"
                                                >Street:</span
                                            >
                                            <span>{{ item.street }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-span-3">
                                    <div>{{ item.line1 }}</div>
                                    <div>{{ item.line2 }}</div>
                                </div>
                            </div>
                        </div>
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
                            class="py-2 px-4 main_color_bg text-white rounded mr-2"
                            @click="toggleModal()"
                        >
                            <i class="fas fa-plus"></i> Select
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
            type: String,
            default: '',
        },
    },
    data() {
        return {
            baseurl: "",
            hidden: true,
            addressUrl: "",
            getAdress: [],
            selectedAdress: "",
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
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        toggleModal() {
            this.hidden = !this.hidden;
        },
        getAllAdresess() {
            axios.get(`${this.baseurl}addresses`).then((response) => {
                this.getAdress = response.data.data;
                if (
                    localStorage.getItem("adress_id") &&
                    response.data.data.length > 0
                ) {
                    this.selectedAdress = localStorage.getItem("adress_id");
                } else if (response.data.data.length > 0) {
                    this.selectedAdress = response.data.data[0].id;
                } else {
                    localStorage.removeItem("adress_id");
                    localStorage.removeItem("adress");
                    this.endloadPage();
                }
                console.log(this.getAdress);
            });
        },
    },
    mounted() {
        this.getQueryVariable();
        this.getAllAdresess();
    },
};
</script>
