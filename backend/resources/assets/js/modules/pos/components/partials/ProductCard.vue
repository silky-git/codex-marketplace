<template>
    <!-- Product Component -->
    <div class="h-56 flex justify-start w-full rounded" :key="data.id">
        <button
            :disabled="disabledProductCard"
            type="button"
            class="shadow bg-white dark:bg-schemePrimary-black flex flex-col space-y-2 relative rounded w-full"
        >
            <!-- Price -->
            <div class="text-white flex justify-end items-start w-full mb-2">
                <span
                    v-if="data.has_modifiers || data.components"
                    class="w-2/5 flex p-2"
                >
                    <span
                        v-if="data.has_modifiers || data.components.length > 0"
                        class="border-b-2 border-schemeSecondary-green w-4 h-4 mx-2"
                        @click="$emit('sendProductModifiers', data)"
                    >
                        <svg
                            fill="none"
                            stroke="currentColor"
                            class="text-schemeSecondary-green w-4 h-4"
                            stroke-width="2"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"
                            ></path>
                        </svg>
                    </span>
                </span>
                <span v-if="data.item_type == 'bundle'" class="w-2/5 flex">
                    <img src="public/img/Bundle.png" alt="" />
                </span>
                <span
                    v-if="data.item_type != 'bundle' && !data.has_modifiers"
                    class="w-2/5 flex"
                >
                </span>
                <span
                    class="uppercase text-sm font-bold px-2 w-3/5 rounded-tr rounded-bl bg-schemePrimary-blue"
                >
                    <!-- {{ `${data.price} ${currency.code? currency.code: currency.symbol}` }} -->
                    <!-- <akaunting-money :col="''" :masked="true" name="amount" title="" :currency="currency"
                        :dynamic-currency="currency" :value="data.price" :row-input="false"
                        :money-class="'text-right input-price'"></akaunting-money> -->
                    <money
                        name="total_amount"
                        :value="
                            data.item_type == 'bundle'
                                ? data.price
                                : data.sale_price_with_tax
                        "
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
                        class="px-0 disabled-money text-right banking-price-text"
                        style="height: unset; width: 100%"
                    ></money>
                </span>
            </div>
            <!-- Price Ends -->
            <!-- Image -->
            <div
                class="flex justify-center w-full"
                @click="
                    data.has_modifiers
                        ? $emit('sendProductModifiers', data)
                        : addProduct()
                "
            >
                <img
                    :src="data.img"
                    class="h-24 w-auto m-auto"
                    alt="product image"
                />
            </div>

            <!-- Image Ends -->
            <!-- Details -->
            <div
                class="py-1 px-2 w-full text-base flex-col justify-center"
                @click="
                    data.has_modifiers
                        ? $emit('sendProductModifiers', data)
                        : addProduct()
                "
            >
                <div
                    class="font-bold capitalize text-black dark:text-white text-center h-6 overflow-hidden whitespace-nowrap text-overflow-ellipsis"
                >
                    {{ data.name }}
                </div>
                <div
                    class="capitalize h-5 text-sm text-gray-400 text-center w-full my-1 overflow-hidden whitespace-nowrap text-overflow-ellipsis"
                >
                    {{ data.barcode ? truncatedBarcode(data.barcode) : "  " }}
                </div>
            </div>
            <!-- Details End -->
        </button>
    </div>
    <!-- Product Component Ends -->
</template>
<script>
import AkauntingMoney from "./../../../../components/AkauntingMoney.vue";
import { Money } from "v-money";

export default {
    components: {
        AkauntingMoney,
        Money,
    },
    props: {
        data: { type: Object, required: true },
        companyId: { type: String | Number, required: true },
        disabledProductCard: { type: Boolean, default: false },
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
        return {
            item_modifiers_ids: [],
        };
    },
    methods: {
        truncatedBarcode(barcode) {
            if (barcode.length <= 22) {
                return barcode;
            } else {
                return barcode.slice(0, 11) + "..." + barcode.slice(-11);
            }
        },
        addProduct() {
            if (this.data.item_type == "bundle") {
                this.$emit("bundle", this.data);
            } else {
                let modifiers = this.data.modifiers;
                modifiers.forEach((element) => {
                    element.options.forEach((opt) => {
                        if (opt.is_default) {
                            this.item_modifiers_ids.push(opt.id);
                        }
                    });
                });

                let product = {
                    ...this.data,
                    itmIdStr: this.item_modifiers_ids.sort().toString(),
                    modifiersNames: [].sort().toString(),
                };
                // console.log(product);
                this.$emit("addProductToOrder", product);
                this.item_modifiers_ids = [];
            }
        },
    },
};
</script>
<style>
.bundle {
    transform: rotate(-45deg);
}
</style>
