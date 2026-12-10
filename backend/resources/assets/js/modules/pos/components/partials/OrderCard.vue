<template>
    <!-- Product Order Component -->
    <div
        class="rounded shadow mb-1 flex dark:bg-schemePrimary-black dark:text-white h-24"
    >
        <!-- Image box -->
        <div class="w-2/6 flex justify-center">
            <img
                :src="data.img"
                class="max-h-24 w-2/4 m-auto"
                alt="products image"
            />
        </div>
        <!-- Image box ends -->
        <!-- Details -->
        <div class="p-2 md:pr-4 grid text-sm font-semibold w-full">
            <div class="inline-flex justify-between">
                <span
                    class="font-semibold text-start capitalize my-auto w-full overflow-hidden text-limit"
                    >{{ data.name }}</span
                >
                <div class="inline-flex gap-3">
                    <button
                        type="button"
                        @click="$emit('removeOrder', data)"
                        class="my-auto flex bg-red-100 text-red-500 p-2 rounded"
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
            </div>
            <div class="inline-flex justify-between">
                <div class="flex flex-col items-start">
                    <span
                        class="my-auto capitalize text-gray-400 w-32 text-xs overflow-hidden text-start whitespace-nowrap text-overflow-ellipsis"
                    >
                        {{ data.modifiersNames ? data.modifiersNames : " " }}
                        {{ data.componentsNAme ? data.componentsNAme : " " }}
                    </span>

                    <span class="text-schemePrimary-blue my-auto pr-2">
                        <div
                            v-if="getAllow_cashier_to_override_sale_price == 1"
                        >
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <input
                                    type="number"
                                    id="price"
                                    v-model="data.price"
                                    @input="validateInput(data.price)"
                                    placeholder="Enter price"
                                    class="focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full pr-7 pl-12 sm:text-sm border-gray-300 rounded-md"
                                />
                                <div
                                    class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none"
                                >
                                    <span class="text-gray-500 sm:text-sm"
                                        >{{ currency.symbol }}</span
                                    >
                                </div>
                            </div>
                        </div>

                        <money
                            v-else
                            name="total_amount"
                            :value="data.price"
                            v-bind="{
                                decimal: currency.decimal_mark,
                                thousands: currency.thousands_separator,
                                prefix: currency.symbol_first
                                    ? currency.symbol
                                    : '',
                                suffix: !currency.symbol_first
                                    ? currency.symbol
                                    : '',
                                precision: parseInt(currency.precision),
                                masked: true,
                            }"
                            masked
                            disabled
                            class="disabled-money"
                            style="height: unset; width: 100%; padding: 0px"
                        ></money>
                    </span>
                </div>
                <div class="inline-flex gap-3">
                    <button
                        @click="$emit('decreaseOrder', data)"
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
                    <!-- <span class="font-bold my-auto">{{ data.quantity }}</span> -->
                    <input
                        class="w-16 text-center border-none"
                        type="number"
                        v-model.number="data.quantity"
                        @input="$emit('changeQuantityOrder', data)"
                    />
                    <button
                        @click="$emit('increaseOrder', data)"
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
        </div>
        <!-- Details Ends -->
    </div>
    <!-- Product Order Component Ends -->
</template>
<script>
import { Money } from "v-money";
import { mapGetters } from "vuex";
export default {
    components: {
        Money,
    },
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
    },
    data() {
        return {};
    },
    computed: {
        ...mapGetters(["getAllow_cashier_to_override_sale_price"]),
    },
    methods: {
        validateInput(value) {
            const floatValue = parseFloat(value.replace(/[^\d.]/g, ""));
            this.data.price = floatValue;
            this.$emit("changeQuantityOrder", this.data);
        },
        truncatedBarcode(barcode) {
            if (barcode.length <= 22) {
                return barcode;
            } else {
                return barcode.slice(0, 11) + "..." + barcode.slice(-11);
            }
        },
    },
};
</script>

<style scoped>
.text-limit {
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2; /* number of lines to show */
    line-clamp: 2;
    -webkit-box-orient: vertical;
}
</style>
