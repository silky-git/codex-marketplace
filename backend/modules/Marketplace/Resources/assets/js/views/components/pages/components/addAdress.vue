<template>
    <div>
        <div class="flex items-center justify-center h-full">
            <div @click="toggleModal()" class="main_color_text cursor-pointer">
                Add new address
            </div>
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
                            Add new adress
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
                                            value="Saudi Arabia"
                                            class="peer shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                            disabled
                                        />
                                        <p
                                            class="invisible peer-invalid:visible text-red-700 font-light"
                                        >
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
                                            v-model="neighborhood"
                                            class="peer shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                            required
                                        />
                                        <p
                                            class="invisible peer-invalid:visible text-red-700 font-light"
                                        >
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
                                        <select
                                            id="city"
                                            v-model="city_id"
                                            class="bg-white border main_border_color text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                        >
                                            <option
                                                class="text-gray-400"
                                                value=""
                                                disabled
                                                selected
                                            >
                                                City
                                            </option>
                                            <option
                                                v-for="item in getCity"
                                                :key="item.id"
                                                :value="item.id"
                                            >
                                                {{ item.name }}
                                            </option>
                                        </select>
                                        <p
                                            class="invisible peer-invalid:visible text-red-700 font-light"
                                        >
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
                                            id="street"
                                            v-model="street"
                                            class="peer shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                            required
                                        />
                                        <p
                                            class="invisible peer-invalid:visible text-red-700 font-light"
                                        >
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
                                    v-model="line1"
                                    class="peer shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                    required
                                />
                                <p
                                    class="invisible peer-invalid:visible text-red-700 font-light"
                                >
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
                                    required
                                    v-model="line2"
                                    class="peer shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                />
                                <p
                                    class="invisible peer-invalid:visible text-red-700 font-light"
                                >
                                    required input
                                </p>
                            </div>
                        </form>
                    </div>
                    <div
                        v-if="itemAdded == false"
                        class="bg-gray-200 px-4 py-3 text-right"
                    >
                        <button
                            type="button"
                            class="py-2 px-4 bg-gray-500 text-white rounded hover:bg-gray-700 mr-2"
                            @click="toggleModal()"
                        >
                            <i class="fas fa-times"></i> Cancel
                        </button>

                        <button
                            type="button"
                            v-if="
                                !city_id ||
                                !neighborhood ||
                                !street ||
                                !line1 ||
                                !line2
                            "
                            disabled
                            class="py-2 px-4 bg-gray-500 text-white rounded mr-2"
                        >
                            <i class="fas fa-plus"></i> Add
                        </button>
                        <button
                            type="button"
                            v-else
                            @click="makeadress()"
                            class="py-2 px-4 main_color_bg text-white rounded mr-2"
                        >
                            <i class="fas fa-plus"></i> Add
                        </button>
                    </div>
                    <div
                        v-if="itemAdded == true"
                        class="bg-gray-200 px-4 py-3 text-right"
                    >
                        <button
                            type="button"
                            class="py-2 px-4 bg-gray-500 text-white rounded hover:bg-gray-700 mr-2"
                            @click="toggleModal()"
                        >
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button
                            disabled
                            type="button"
                            class="py-2 px-4 main_color_bg text-white rounded mr-2"
                        >
                            <svg
                                role="status"
                                class="inline mr-3 w-4 h-4 text-white animate-spin"
                                viewBox="0 0 100 101"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                    fill="#E5E7EB"
                                />
                                <path
                                    d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                    fill="currentColor"
                                />
                            </svg>
                            Loading...
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "add_adress",

    data() {
        return {
            baseurl: "",
            hidden: true,
            addressUrl: "",
            city_id: "",
            neighborhood: "",
            street: "",
            line1: "",
            line2: "",
            getCity: [],
            CitesUrl: "",
            itemAdded: false,
        };
    },
    methods: {
        getCitesUrl() {
            let url = window.location.href;
            let base = url.indexOf("/");
            let baseUrl =
                url.substring(0, base) + "/marketplace/countries/1/cities";
            this.CitesUrl = baseUrl;
        },
        getAdrsessUrl() {
            let url = window.location.href;
            let getUrl = url.replace("address-book", "addresses");

            this.addressUrl = getUrl;
        },
        toggleModal() {
            this.hidden = !this.hidden;
        },
        makeadress() {
            this.itemAdded = true;
            let formData = new FormData();
            formData.append("city_id", this.city_id);
            formData.append("neighborhood", this.neighborhood);
            formData.append("street", this.street);
            formData.append("line1", this.line1);
            formData.append("line2", this.line2);
            axios.post(`${this.addressUrl}`, formData).then(() => {
                console.log("adress added");
                this.$emit("update-adresses", "added");
                this.itemAdded = false;
                this.toggleModal();
            });
        },
        fetch_Cities() {
            axios.get(`${this.CitesUrl}`).then((response) => {
                this.getCity = response.data.data;
            });
        },
    },
    mounted() {
        this.getAdrsessUrl();
        this.getCitesUrl();
        this.fetch_Cities();
    },
};
</script>
