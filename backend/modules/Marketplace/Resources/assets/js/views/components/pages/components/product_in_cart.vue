<template>
    <div>
        <div
            class="grid grid-cols-4 gap-4 py-5 px-2 border-b-2 mb-2 border-black-200"
        >
            <div class="flex justify-ceter items-center p-2">
                <img
                    v-if="item.picture"
                    class="max-h-28 w-20"
                    :src="item.picture"
                />
                <img
                    class="max-h-28 w-20"
                    v-else
                    src="/../../../../../../public/images/Product.png"
                    alt=""
                />
            </div>

            <div class="col-span-2">
                <div class="sm:text-3xl text-base mb-2">
                    {{ item.name }}
                </div>
                <div class="text-black-300 text-sm sm:text-base">
                    {{ item.vendor_name ? item.vendor_name : "vendor_name" }}
                </div>
                <div
                    class="flex flex-row h-10 w-full rounded-lg relative bg-transparent mt-3"
                >
                    <button
                        @click="
                            {
                                {
                                    item.quantity > 1
                                        ? --item.quantity
                                        : delete_item(item);
                                }
                            }
                            itemQuantitySubtruct(item);
                        "
                        class="h-full w-11 main_color rounded-l border main_border_color cursor-pointer"
                    >
                        <span class="m-auto text-base sm:text-2xl font-thin"
                            >−</span
                        >
                    </button>

                    <span
                        class="w-14 h-full border-y main_border_color flex items-center justify-center"
                    >
                        {{ item.quantity }}
                    </span>
                    <button
                        @click="
                            ++item.quantity;
                            itemQuantityPlus(item);
                        "
                        class="text-sm font-medium discount_bg _text bg-white border h-full w-11 main_border_color rounded-r cursor-pointer"
                    >
                        <span class="m-auto text-base sm:text-2xl font-thin"
                            >+</span
                        >
                    </button>
                </div>
            </div>

            <div class="flex flex-col justify-between">
                <div class="w-full flex justify-end">
                    <button
                        @click="delete_item(item)"
                        class="p-2.5 site_shadow px-2 sm:px-4 ml-2 text-xs font-medium text-white bg-red rounded border border-red"
                    >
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
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                            ></path>
                        </svg>
                    </button>
                </div>
                <div
                    class="font-bold flex items-end justify-end w-full text-sm sm:text-lg"
                >
                    {{ item.price }} SR
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "productInCart",
    props: {
        item: {
            type: Object,
            default: {},
        },
        CartUrl: {
            type: String,
            default: "",
        },
    },
    data() {
        return {
            baseurl: "",
            subtract: false,
            add: false,
        };
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        itemQuantityPlus(item) {
            this.$emit("update-quantity-plus", item);
        },
        itemQuantitySubtruct(item) {
            this.$emit("update-quantity-subtruct", item);
        },
        delete_item(item) {
            axios.delete(`${this.CartUrl}/${item.id}`).then(() => {
                this.$emit("remove-quantity", item);
            });
        },
    },
    mounted() {
        this.getQueryVariable();
    },
};
</script>
