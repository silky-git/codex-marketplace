<template>
    <!-- Product Order Component -->
    <div
        class="rounded flex h-24">
        <!-- Image box -->
        <div class="w-2/6 flex justify-center">
            <img :src="item.image" class="h-26 w-3/4 m-auto" alt="image" />
        </div>
        <!-- Image box ends -->
        <!-- Details -->
        <div class="p-2 md:pr-4 grid text-sm font-semibold w-full">
            <div class="inline-flex justify-between">
                <span class="font-semibold capitalize my-auto">{{ item.name }}</span>
                <div class="inline-flex gap-3">
                    <span class="text-schemePrimary-blue my-auto">{{ `${item.price }
                    ${currency.code? currency.code: currency.symbol}`}} </span>
                </div>
            </div>
            <div class="inline-flex justify-between"><span class="my-auto capitalize font-normal text-gray-400">{{ item.barcode }}</span></div>
            <div class="inline-flex justify-between">
                <span class="my-auto capitalize text-gray-400">{{ this.translations.sell_returns.qty ? this.translations.sell_returns.qty : "Qty:" }} {{ item.quantity }}</span>
                <div class="inline-flex gap-3">
                    <button @click="$emit('decreaseOrder', item); decrease(item)"
                        class="p-1 rounded inline-flex justify-center text-schemePrimary-blue border border-schemePrimary-blue my-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" />
                        </svg>
                    </button>
                    <span class="font-bold my-auto">{{ quantity }}</span>
                    <button @click="$emit('increaseOrder', item); increase(item)"
                        class="p-1 rounded inline-flex justify-center bg-schemePrimary-blue text-white my-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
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
export default {
    props: {
        item: { type: Object, required: true },
        element: { type: Number, required: true },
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
    },
    data() {
        return {
            quantity: 0,
        }
    },
  methods:{
    increase(item){
        this.quantity = item.refundqty
    },
    decrease(item){
        this.quantity = item.refundqty
    }
  }
}
</script>
