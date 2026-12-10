<template>
    <div class="">
        <Modal
            @closeModalComponent="(value) => this.$emit('closeBundle', value)"
        >
            <!-- Permission Screen -->
            <div
                class="relative p-4 w-96 h-90 dark:bg-schemePrimary-black dark:text-white"
            >
                <div class="grid grid-cols-6 rounded border border-slate-200">
                    <div class="col-span-2 justify-center items-center px-4 py-2">
                        <img :src="data.img" alt="" class=" w-24">
                    </div>
                    <div class="col-span-4 gap-2 flex flex-col justify-center">
                        <div class="text-start"> {{data.name}} </div>
                        <div>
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
                                class="px-0 disabled-money text-left banking-price-text"
                                style="height: unset; width: 100%"
                            ></money>
                        </div>
                    </div>
                </div>
                <div class="px-5 font-semibold text-2xl my-4">Items</div>
                <div class="px-5 h-80 overflow-y-scroll scrollbar w-full">

                    <div v-for="item in data.items" :key="item.id" class="my-2 flex justify-between items-center rounded border border-slate-200 p-2">

                        <img
                        :src="item.img"
                        class=" h-16 w-auto rounded"
                        alt="product image"
                        />
                        <span>
                            {{ item.name }}
                        </span>
                    </div>
                </div>
                <button
                    type="button"
                    @click="
                        $emit('closeBundle', false);
                        addProduct();
                    "
                    class="w-full inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium text-white bg-schemeSecondary-green rounded-md"
                >
                    {{
                        `${this.translations.add}`
                            ? `${this.translations.add}`
                            : "Add"
                    }}
                </button>
                <button
                    type="button"
                    @click="$emit('closeBundle', false)"
                    class="w-full inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-schemePrimary-blue hover:text-white hover:bg-schemePrimary-blue dark:border-white dark:text-white rounded-md"
                >
                    {{ translations.cancel ? translations.cancel : "cancel" }}
                </button>
            </div>
        </Modal>
    </div>
</template>
<script>
import Modal from "./../partials/ModalComponent";
import AkauntingMoney from "./../../../../components/AkauntingMoney.vue";
import { Money } from "v-money";
export default {
    components: {
        Modal,
        AkauntingMoney,
        Money,
    },
    props: {
        translations: {
            type: Object,
            default: () => {
                return {};
            },
        },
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
        return {
            sku: "",
            openBundle: false,
            item_modifiers_ids: [],
        };
    },
    created() {},
    methods: {
        addProduct() {
            if (this.data.item_type != "bundle") {
                let modifiers = this.data.modifiers;
                modifiers.forEach((element) => {
                    element.options.forEach((opt) => {
                        if (opt.is_default) {
                            this.item_modifiers_ids.push(opt.id);
                        }
                    });
                });
            }

            let product = {
                ...this.data,
                itmIdStr: this.item_modifiers_ids.sort().toString(),
                modifiersNames: [].sort().toString(),
            };
            this.$emit("productEvent", product);
            this.item_modifiers_ids = [];
        },
    },
};
</script>
