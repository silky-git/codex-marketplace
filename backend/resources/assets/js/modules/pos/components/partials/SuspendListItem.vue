<template>
    <div>
        <!-- Loader -->
        <div v-if="isLoading && isProcessed == data.id">
            <div role="status">
                <svg
                    class="inline w-6 h-6 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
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
        </div>
        <!-- Loader Ends -->
        <!-- Suspend List Item Component -->
        <div
            v-if="!isLoading"
            class="grid grid-cols-2 h-24 p-4 md:pr-2 text-sm font-semibold w-full bg-slate-100 shadow rounded-md my-2"
        >
            <!-- Details -->
            <div class="inline-flex flex-col">

                <p class="font-bold capitalize my-auto text-left">{{ data.invoice_number }}</p>
                <p
                        v-if="data.table_number"
                        class="font-semibold text-xs text-gray-400 capitalize my-auto text-left"
                    >
                        Table Number :
                        {{ data.table_number }}
                        </p>
                <p
                    class="font-semibold text-xs text-gray-400 capitalize my-auto text-left"
                >
                    {{
                        `${translations.suspends.products}`
                            ? `${translations.suspends.products}`
                            : "Products"
                    }}
                    {{ data.items.length }}
                </p>
                <p
                    class="font-semibold text-xs text-gray-400 capitalize my-auto text-left"
                >
                    {{ data.issued_at }}
                </p>
            </div>
            <div class="flex flex-col items-end justify-between">
                <div class="flex justify-end w-1/2">
                    <span class="text-schemePrimary-blue my-auto mx-4"
                        >{{
                            `${parseFloat(data.total).toFixed(
                                currency.precision
                            )}
                    ${currency.code ? currency.code : currency.symbol}`
                        }}
                    </span>
                    <button
                        type="button"
                        @click="$emit('removeItem', data.id)"
                        :disabled="isLoading && isProcessed == data.id"
                        class="my-auto flex bg-red-100 text-red-500 p-2 rounded w-1/6"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-3 w-3 m-auto"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                            />
                        </svg>
                    </button>
                </div>
                <div class="inline-flex w-full justify-end">
                    <button
                        @click="retrieve()"
                        type="button"
                        class="p-1 rounded inline-flex justify-center bg-schemePrimary-blue text-white my-auto w-1/4 capitalize"
                    >
                        {{
                            translations.suspends.retrieve
                                ? translations.suspends.retrieve
                                : "Retrieve"
                        }}
                    </button>
                </div>
            </div>
            <!-- Details Ends -->
        </div>
        <!-- Suspend List Item Component Ends -->
    </div>
</template>
<script>
import Modal from "../partials/ModalComponent";
import { mapActions } from "vuex";
export default {
    props: {
        data: { type: Object, required: true },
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
        isLoading: { type: Boolean, required: false, default: false },
        isProcessed: { type: String | Number, required: false, default: "" },
    },
    data() {
        return {
            authenticating: false,
        };
    },
    components: {
        Modal,
    },
    methods: {
        ...mapActions(["fetchPendingOrder", ]),
        authenticate() {
            this.authenticating = true;
        },
        retrieve() {
            this.$emit("retrieveItem", this.data);
        },
    },
};
</script>
