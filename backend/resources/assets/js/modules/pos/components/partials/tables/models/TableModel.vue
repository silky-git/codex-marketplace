<template>
    <div class="">
        <Modal @closeModalComponent="$emit('taggleModel', false)">
            <div
                v-if="deleteTable"
                class="bg-white flex max-w-[390px] flex-col px-10 p-3 rounded-2xl"
            >
                <div class="font-semibold text-black text-lg">Delete Table</div>
                <div class="font-semibold my-4 text-black text-lg">
                    Are you sure you want to delete Table ?
                </div>
                <div
                    class="text-center text-lg font-semibold w-full flex justify-between items-center gap-2 py-3"
                >
                    <button
                        type="button"
                        @click="deleteTable = false"
                        :disabled="isDeleting"
                        class="w-40 capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-white bg-schemePrimary-blue dark:border-white dark:text-white rounded-md"
                    >
                        Cancel
                    </button>
                    <button
                        type="button"
                        @click="RemoveTable()"
                        :disabled="isDeleting"
                        class="w-40 capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-red-400 text-red-400 bg-white dark:border-white dark:text-white rounded-md"
                    >
                        <span v-if="!isDeleting"> Yes, delete </span>
                        <!-- Loader -->
                        <div
                            v-if="isDeleting"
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
            <div
                v-else
                class="bg-white flex max-w-[390px] flex-col px-10 pt-3 pb-10 rounded-2xl"
            >
                <div class="w-full flex justify-between items-center p-2 mb-2">
                    <div class="font-semibold text-black text-lg">
                        {{
                            actionType == "create"
                                ? "Create Table"
                                : "Edit Table"
                        }}
                    </div>
                    <span
                        @click="
                            isCreating || isEditing
                                ? ''
                                : $emit('taggleModel', false)
                        "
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
                <div class="w-full flex justify-between items-center p-2 mb-2">
                    <div class="font-semibold text-black text-lg">
                        Choose floor
                    </div>
                    <akaunting-select
                        class="w-1/3 ml-4 py-2 my-auto capitalize dark:bg-black font-semibold text-base rounded text-schemePrimary-blue inline-flex gap-3"
                        icon=""
                        title=""
                        :value="payload.floor_id ?? ''"
                        placeholder="Floor"
                        name="location_id"
                        :options="getFloors"
                        no-data-text="general.no_data"
                        :sort-options="false"
                        option_sortable="key"
                        no-matching-data-text="general.no_matching_data"
                        @change="changeFloor"
                    ></akaunting-select>
                </div>
                <TableCard
                    class="mx-auto"
                    :apply_edit="false"
                    :table_details="{
                        table_number: payload.code,
                        table_status: 'Available',
                        date: '12-5-2023  5:25 pm',

                        order_number: '64',
                    }"
                />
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
                            v-model="payload.code"
                            required
                            class="w-full text-center p-2 border text-sm border-gray-200 rounded-md shadow-sm dark:bg-black dark:text-white"
                            placeholder="
                               Name
                            "
                        />
                    </div>
                </div>
                <div class="flex flex-col items-center gap-5 my-6">
                    <div
                        class="text-stone-900 text-center text-base font-semibold whitespace-nowrap"
                    >
                        Chairs Number
                    </div>
                    <div class="inline-flex gap-3">
                        <button
                            @click="
                                payload.no_of_chair > 1
                                    ? payload.no_of_chair--
                                    : payload.no_of_chair
                            "
                            class="p-1 rounded inline-flex justify-center text-schemePrimary-blue border border-schemePrimary-blue my-auto"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M18 12H6"
                                />
                            </svg>
                        </button>
                        <span
                            class="text-stone-900 text-center text-sm whitespace-nowrap bg-blue-800 bg-opacity-10 aspect-[2.392857142857143] justify-center items-stretch h-[30px] px-2.5 py-2 rounded-md"
                            >{{ payload.no_of_chair }}</span
                        >
                        <button
                            @click="payload.no_of_chair++"
                            class="p-1 rounded inline-flex justify-center bg-schemePrimary-blue text-white my-auto"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
                <!-- create table btn -->
                <div
                    v-if="actionType == 'create'"
                    class="text-center text-lg font-semibold w-full flex justify-between gap-2 items-center mt-10 py-3"
                >
                    <button
                        type="button"
                        @click="$emit('taggleModel', false)"
                        class="inline-flex w-40 capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-schemePrimary-blue bg-white dark:border-white dark:text-white rounded-md"
                    >
                        Cancel
                    </button>
                    <button
                        type="button"
                        @click="CreateNewTable()"
                        :disabled="isCreating"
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
                <!-- edit table btn -->
                <div
                    v-else
                    class="text-center text-lg font-semibold w-full flex gap-2 justify-between items-center mt-10 py-3"
                >
                    <button
                        type="button"
                        @click="deleteTable = true"
                        class="inline-flex capitalize w-40 justify-center my-2 gap-2 px-5 py-2 font-medium border border-red-400 text-red-400 bg-white dark:border-white dark:text-white rounded-md"
                    >
                        Delete
                    </button>
                    <button
                        type="button"
                        @click="EditTable()"
                        :disabled="isEditing"
                        class="inline-flex capitalize w-40 justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-white bg-schemePrimary-blue dark:border-white dark:text-white rounded-md"
                    >
                        <span v-if="!isEditing"> Save </span>
                        <!-- Loader -->
                        <div
                            v-if="isEditing"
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
import { mapActions, mapGetters } from "vuex";
import AkauntingSelect from "./../../../../../../components/AkauntingSelect";
import toastNotify from "../../../../mixins/notification.js";
import Modal from "../../ModalComponent.vue";
import TableCard from "../TableCard.vue";
export default {
    props: ["actionType", "table"],
    components: {
        Modal,
        TableCard,
        AkauntingSelect,
    },
    data() {
        return {
            name: "",
            payload: {
                no_of_chair: 1,
                floor_id: null,
                code: "",
            },
            deleteTable: false,
            isCreating: false,
            isEditing: false,
            isDeleting: false,
        };
    },
    computed: {
        ...mapGetters(["getFloors"]),
    },
    created() {
        if (this.actionType != "create") {
            this.payload.code = this.table.table_number;
            this.payload.floor_id = this.table.floor_id;
            this.payload.no_of_chair = this.table.no_of_chair;
            this.payload.id = this.table.id;
        }
    },
    methods: {
        ...mapActions(["CreateTable", "UpdateTable", "DeleteTable"]),
        changeFloor(id) {
            this.payload.floor_id = id;
        },
        CreateNewTable() {
            this.isCreating = true;
            this.CreateTable(this.payload)
                .then(() => {
                    this.isCreating = false;
                    toastNotify("Table Created Successfuly !", "success");
                    this.$emit("taggleModel", false);
                })
                .catch((error) => {
                    this.isCreating = false;
                    if (
                        error.response &&
                        error.response.data &&
                        error.response.data.errors
                    ) {
                        const errorMessages = Object.values(
                            error.response.data.errors
                        ).flatMap((messageArray) => messageArray.join("<br>"));
                        toastNotify(errorMessages.join("<br>"), "error");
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
        EditTable() {
            this.isEditing = true;
            this.UpdateTable(this.payload)
                .then(() => {
                    this.isEditing = false;
                    toastNotify("Table Updated Successfuly !", "success");
                    this.$emit("taggleModel", false);
                })
                .catch((error) => {
                    this.isEditing = false;
                    if (
                        error.response &&
                        error.response.data &&
                        error.response.data.errors
                    ) {
                        const errorMessages = Object.values(
                            error.response.data.errors
                        ).flatMap((messageArray) => messageArray.join("<br>"));
                        toastNotify(errorMessages.join("<br>"), "error");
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
        RemoveTable() {
            this.isDeleting = true;
            this.DeleteTable(this.table.id)
                .then(() => {
                    this.isDeleting = false;
                    toastNotify("Table Removed Successfuly !", "success");
                    this.$emit("taggleModel", false);
                })
                .catch(() => {
                    toastNotify("error !", "error");
                });
        },
    },
};
</script>
