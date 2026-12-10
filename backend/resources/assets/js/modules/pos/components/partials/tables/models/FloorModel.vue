<template>
    <div class="">
        <Modal @closeModalComponent="$emit('taggleModel', false)">
            <div class="p-4">
                <div class="w-full flex justify-between">
                    <div class="font-semibold text-black text-lg">
                        Create Floor
                    </div>
                    <span
                        :disabled="isCreating"
                        @click="isCreating ? '' : $emit('taggleModel', false)"
                        class="cursor-pointer self-end"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewBox="0 0 16 16"
                            fill="none"
                        >
                            <path
                                d="M0.38913 0.423723C0.638613 0.175078 0.976798 0.0354158 1.3294 0.0354158C1.682 0.0354158 2.02019 0.175078 2.26967 0.423723L7.98226 6.12423L13.6948 0.423723C13.8575 0.248946 14.0643 0.121178 14.2936 0.0538803C14.5229 -0.0134178 14.7662 -0.0177541 14.9977 0.0413279C15.2293 0.10041 15.4406 0.220723 15.6094 0.389591C15.7782 0.558459 15.8982 0.76963 15.9568 1.00085C16.0161 1.23167 16.012 1.47415 15.9448 1.70282C15.8777 1.93148 15.7501 2.13787 15.5754 2.30029L9.8628 8.00079L15.5754 13.7013C15.7505 13.8636 15.8786 14.07 15.946 14.2988C16.0134 14.5276 16.0178 14.7704 15.9586 15.0014C15.8994 15.2325 15.7788 15.4434 15.6096 15.6118C15.4404 15.7802 15.2287 15.9 14.997 15.9585C14.7657 16.0176 14.5227 16.0135 14.2936 15.9465C14.0644 15.8796 13.8576 15.7522 13.6948 15.5779L7.98226 9.87735L2.26967 15.5779C2.01729 15.8123 1.68366 15.9399 1.33893 15.934C0.99419 15.928 0.665185 15.789 0.421064 15.546C0.177581 15.3024 0.0382165 14.9741 0.0322613 14.6301C0.0263062 14.2861 0.154225 13.9531 0.38913 13.7013L6.10172 8.00079L0.38913 2.30029C0.139958 2.05133 0 1.71386 0 1.362C0 1.01015 0.139958 0.672678 0.38913 0.423723Z"
                                fill="#888585"
                            />
                        </svg>
                    </span>
                </div>
                <div
                    class="text-stone-900 text-center text-base font-semibold mt-6"
                >
                    <div class="relative">
                        <label class="text-sm block mb-2 text-start" for="name">
                            Name
                        </label>
                        <input
                            type="text"
                            id="name"
                            v-model="name"
                            required
                            class="w-full text-center p-2 border text-sm border-gray-200 rounded-md shadow-sm dark:bg-black dark:text-white"
                            placeholder="
                               Name
                            "
                        />
                    </div>
                </div>
                <div
                    class="text-center text-lg gap-2 font-semibold w-full flex justify-between items-center mt-10 py-3 px-2"
                >
                    <button
                        type="button"
                        :disabled="isCreating"
                        @click="$emit('taggleModel', false)"
                        class="inline-flex w-40 capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-schemePrimary-blue bg-white dark:border-white dark:text-white rounded-md"
                    >
                        Cancel
                    </button>
                    <button
                        type="button"
                        :disabled="isCreating"
                        @click="CreateNewFloor()"
                        class="inline-flex w-40 capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-white bg-schemePrimary-blue dark:border-white dark:text-white rounded-md"
                    >
                        <span v-if="!isCreating"> Create </span>

                        <!-- Loader -->
                        <div
                            v-if="isCreating"
                            class="m-auto inline-flex justify-center"
                            role="status"
                        >
                            <svg
                                class="inline mr-2 w-6 h-6 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                                viewBox="0 0 100 101"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                    fill="currentColor"
                                />
                                <path
                                    d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                    fill="currentFill"
                                />
                            </svg>
                            <span class="sr-only">Loading...</span>
                        </div>
                        <!-- Loader Ends -->
                    </button>
                </div>
            </div>
        </Modal>
    </div>
</template>
<script>
import Modal from "../../ModalComponent.vue";
import toastNotify from "../../../../mixins/notification.js";
import { mapActions } from "vuex";
export default {
    props: {},
    components: {
        Modal,
    },
    data() {
        return {
            name: "",
            isCreating: false,
        };
    },
    created() {},
    methods: {
        ...mapActions(["CreateFloor"]),
        CreateNewFloor() {
            this.isCreating = true;
            this.CreateFloor(this.name)
                .then(() => {
                    this.isCreating = false;
                    toastNotify("Floor Created Successfuly !", "success");
                    this.$emit("taggleModel", false);
                })
                .catch((error) => {
                    this.isCreating = false;
                    if (
                        error.response &&
                        error.response.data &&
                        error.response.data.errors &&
                        Object.keys(error.response.data.errors).length > 0
                    ) {
                        const errorMessages = Object.values(
                            error.response.data.errors
                        ).join("<br>");
                        toastNotify(errorMessages, "error");
                    } else if (
                        error.response &&
                        error.response.data &&
                        error.response.data.message
                    ) {
                        toastNotify(error.response.data.message, "error");
                    } else {
                        toastNotify("Something went wrong", "error");
                    }
                });
        },
    },
};
</script>
