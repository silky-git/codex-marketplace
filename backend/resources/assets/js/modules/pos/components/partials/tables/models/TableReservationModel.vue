<template>
    <div class="">
        <Modal @closeModalComponent="$emit('taggleModel', false)">
            <div
                class="justify-end items-center content-start flex-wrap bg-white flex flex-col px-10 pt-3 pb-10 rounded-2xl"
            >
                <span
                    @click="$emit('taggleModel', false)"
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

                <TableCard :apply_edit="false" :table_details="table" />
                <div
                    class="items-stretch self-stretch flex justify-between gap-4 mt-6"
                >
                    <div
                        @click="ReserveType = 'later'"
                        :class="[
                            ReserveType == 'later'
                                ? 'text-white text-center w-40 font-medium whitespace-nowrap justify-center items-stretch shadow-sm bg-schemePrimary-blue grow p-3 rounded-lg'
                                : 'text-slate-500 text-center w-40 font-semibold whitespace-nowrap justify-center items-stretch border shadow-sm bg-slate-100 grow px-2 py-3 rounded-lg border-solid border-zinc-200 cursor-pointer',
                        ]"
                    >
                        Reserve for later
                    </div>
                    <div
                        @click="ReserveType = 'now'"
                        :class="[
                            ReserveType == 'now'
                                ? 'text-white text-center w-40 font-medium whitespace-nowrap justify-center items-stretch shadow-sm bg-schemePrimary-blue grow p-3 rounded-lg'
                                : 'text-slate-500 text-center w-40 font-semibold whitespace-nowrap justify-center items-stretch border shadow-sm bg-slate-100 grow px-2 py-3 rounded-lg border-solid border-zinc-200 cursor-pointer',
                        ]"
                    >
                        Reserve now
                    </div>
                </div>
                <div
                    class="text-stone-900 text-center text-base font-semibold self-stretch mt-4"
                >
                    <div class="relative">
                        <label class="text-sm block mb-2 text-start" for="name">
                            Name
                        </label>
                        <input
                            type="text"
                            id="name"
                            v-model="payload.customer_name"
                            required
                            class="w-full text-center p-2 border text-sm border-gray-200 rounded-md shadow-sm dark:bg-black dark:text-white"
                            placeholder="
                               Name
                            "
                        />
                    </div>
                </div>

                <div
                    class="justify-between items-center self-stretch flex gap-5 my-4"
                >
                    <div
                        class="text-stone-900 text-center text-base font-semibold grow whitespace-nowrap my-auto"
                    >
                        Number of guests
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
                            @click="
                                payload.no_of_chair < table.no_of_chair
                                    ? payload.no_of_chair++
                                    : payload.no_of_chair
                            "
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
                <div class="space-y-2 flex flex-col w-full">
                    <label class="text-sm block mb-2 text-start"> Date </label>
                    <date-picker
                        v-model="payload.reservation_date"
                        valueType="format"
                        :disabled="ReserveType == 'now'"
                    ></date-picker>
                    <label class="text-sm block mb-2 text-start"> Time </label>
                    <input
                        type="time"
                        v-model="payload.reservation_time"
                        :disabled="ReserveType == 'now'"
                        id="appt"
                        name="appt"
                        class="bg-white h-10 border border-gray-300 rounded-md py-2 px-4 leading-tight focus:outline-none focus:border-blue-500"
                    />
                    <label class="text-sm block mb-2 text-start">
                        Phone number
                    </label>
                    <div class="relative w-full">
                        <div
                            class="absolute inset-y-0 end-0 flex items-center pe-3.5 pointer-events-none"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="21"
                                viewBox="0 0 20 21"
                                fill="none"
                            >
                                <path
                                    d="M18.3087 15.7748C18.3087 16.0748 18.242 16.3832 18.1003 16.6832C17.9587 16.9832 17.7753 17.2665 17.5337 17.5332C17.1253 17.9832 16.6753 18.3082 16.167 18.5165C15.667 18.7248 15.1253 18.8332 14.542 18.8332C13.692 18.8332 12.7837 18.6332 11.8253 18.2248C10.867 17.8165 9.90866 17.2665 8.95866 16.5748C8.00033 15.8748 7.09199 15.0998 6.22533 14.2415C5.36699 13.3748 4.59199 12.4665 3.90033 11.5165C3.21699 10.5665 2.66699 9.6165 2.26699 8.67484C1.86699 7.72484 1.66699 6.8165 1.66699 5.94984C1.66699 5.38317 1.76699 4.8415 1.96699 4.3415C2.16699 3.83317 2.48366 3.3665 2.92533 2.94984C3.45866 2.42484 4.04199 2.1665 4.65866 2.1665C4.89199 2.1665 5.12533 2.2165 5.33366 2.3165C5.55033 2.4165 5.74199 2.5665 5.89199 2.78317L7.82533 5.50817C7.97533 5.7165 8.08366 5.90817 8.15866 6.0915C8.23366 6.2665 8.27533 6.4415 8.27533 6.59984C8.27533 6.79984 8.21699 6.99984 8.10033 7.1915C7.99199 7.38317 7.83366 7.58317 7.63366 7.78317L7.00033 8.4415C6.90866 8.53317 6.86699 8.6415 6.86699 8.77484C6.86699 8.8415 6.87533 8.89984 6.89199 8.9665C6.91699 9.03317 6.94199 9.08317 6.95866 9.13317C7.10866 9.40817 7.36699 9.7665 7.73366 10.1998C8.10866 10.6332 8.50866 11.0748 8.94199 11.5165C9.39199 11.9582 9.82533 12.3665 10.267 12.7415C10.7003 13.1082 11.0587 13.3582 11.342 13.5082C11.3837 13.5248 11.4337 13.5498 11.492 13.5748C11.5587 13.5998 11.6253 13.6082 11.7003 13.6082C11.842 13.6082 11.9503 13.5582 12.042 13.4665L12.6753 12.8415C12.8837 12.6332 13.0837 12.4748 13.2753 12.3748C13.467 12.2582 13.6587 12.1998 13.867 12.1998C14.0253 12.1998 14.192 12.2332 14.3753 12.3082C14.5587 12.3832 14.7503 12.4915 14.9587 12.6332L17.717 14.5915C17.9337 14.7415 18.0837 14.9165 18.1753 15.1248C18.2587 15.3332 18.3087 15.5415 18.3087 15.7748Z"
                                    stroke="#868686"
                                    stroke-width="1.5"
                                    stroke-miterlimit="10"
                                />
                            </svg>
                        </div>
                        <input
                            type="text"
                            placeholder="Phone number"
                            class="bg-white h-10 border border-gray-300 rounded-md py-2 px-4 leading-tight focus:outline-none focus:border-blue-500 w-full"
                            v-model="payload.customer_phone"
                        />
                    </div>
                </div>
                <div
                    @click="startOrder()"
                    :disabled="isCreating"
                    class="text-white cursor-pointer text-center text-lg font-semibold whitespace-nowrap justify-center items-center shadow-sm bg-schemePrimary-blue self-stretch mt-10 px-16 py-3 rounded-lg"
                >
                    <span v-if="!isCreating"> Take Order </span>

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
                </div>
            </div>
        </Modal>
    </div>
</template>
<script>
import { mapActions } from "vuex";
import Modal from "../../ModalComponent.vue";
import TableCard from "../TableCard.vue";
import DatePicker from "vue2-datepicker";
import toastNotify from "../../../../mixins/notification.js";
import "vue2-datepicker/index.css";
export default {
    props: ["table"],
    components: {
        Modal,
        TableCard,
        DatePicker,
    },
    data() {
        return {
            ReserveType: "later",
            isCreating: false,
            payload: {
                id: this.table.id,
                no_of_chair: 1,
                floor_id: this.table.floor_id,
                code: this.table.name,
                customer_name: "",
                customer_phone: "",
                reservation_time: null,
                reservation_date: null,
            },
        };
    },
    created() {
        this.payload.code = this.table.table_number;
        this.payload.floor_id = this.table.floor_id;
        this.payload.id = this.table.id;
    },
    methods: {
        ...mapActions(["ReserveTableForLater"]),
        startOrder() {
            if (this.ReserveType == "now") {
                this.$emit("selectTable");
                this.$emit("taggleModel", false);
            } else {
                this.isCreating = true;
                this.ReserveTableForLater(this.payload)
                    .then(() => {
                        this.isCreating = false;
                        toastNotify("Table Reserved Successfuly !", "success");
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
            }
        },
    },
};
</script>
<style>
.mx-datepicker {
    width: 100% !important;
}
.mx-input {
    padding-top: 0.5rem !important;
    padding-bottom: 0.5rem !important;
    padding-left: 1rem !important;
    padding-right: 1rem !important;
    line-height: 1.25 !important;
    height: 2.5rem !important;
    width: 100% !important;
}
</style>
