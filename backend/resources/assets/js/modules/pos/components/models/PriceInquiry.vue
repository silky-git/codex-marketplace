<template>
    <div class="">
        <Modal
            @closeModalComponent="
                (value) => this.$emit('closePriceInquiryComponent', value)
            "
        >
            <div
                class="relative p-4 w-96 h-90 dark:bg-schemePrimary-black dark:text-white"
            >
                <h1
                    class="text-3xl font-bold text-center my-2 mb-4 mx-auto capitalize"
                >
                    {{
                        translations.Price_Inquiry
                            ? translations.Price_Inquiry
                            : "Price Inquiry"
                    }}
                </h1>
                <div class="mx-auto px-5">

                        <div>
                            <div class="relative" v-if="!productFound">
                                <label
                                    class="text-sm block mb-2 text-start"
                                    for="sku"
                                >
                                    {{
                                        translations.Enter_or_scan_SKU_of_the_product
                                            ? translations.Enter_or_scan_SKU_of_the_product
                                            : "Enter or scan SKU of the product"
                                    }}
                                </label>
                                <input
                                    type="text"
                                    id="barcode"
                                    v-model="barcode"
                                    required
                                    class="w-full text-center p-2 border text-sm border-gray-200 rounded-md shadow-sm dark:bg-black dark:text-white"
                                    :placeholder="
                                        translations.enter_barcode
                                            ? translations.enter_barcode
                                            : 'Enter Barcode'
                                    "
                                />
                            </div>
                            <div v-if="productFound" class="flex">
                              <div class="w-1/4 flex items-center">
                                <img :src="product.img" class="h-26 m-auto" alt="products image" />
                              </div>
                              <div class="w-3/4 flex flex-col text-start items-start px-2">
                                <span>{{ product.name }}</span>
                                <span class="text-sm text-gray-300">{{ product.barcode }}</span>
                                <span>{{ product.sale_price_with_tax }}</span>
                              </div>
                            </div>
                            <button
                            v-if="productFound"
                                type="button"
                                @click="
                                productFound = false
                                "
                                class="w-full mt-6 mb-2 inline-flex capitalize justify-center gap-2 px-5 py-2 font-medium text-white bg-schemeSecondary-green rounded-md"
                            >
                                {{
                                    translations.Again
                                        ? translations.Again
                                        : "Again"
                                }}
                            </button>
                            <button
                            v-if="!productFound"
                                type="button"
                                @click="
                                getPriceInquiry()
                                "
                                class="w-full mt-6 mb-2 inline-flex capitalize justify-center gap-2 px-5 py-2 font-medium text-white bg-schemeSecondary-green rounded-md"
                            >
                                {{
                                    translations.ShowPrice
                                        ? translations.ShowPrice
                                        : "Show Price"
                                }}
                            </button>
                            <button
                                type="button"
                                @click="
                                    $emit('closePriceInquiryComponent', false)
                                "
                                class="w-full inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-schemePrimary-blue hover:text-white hover:bg-schemePrimary-blue dark:border-white dark:text-white rounded-md"
                            >
                                {{
                                    translations.cancel
                                        ? translations.cancel
                                        : "cancel"
                                }}
                            </button>
                        </div>

                </div>
            </div>
        </Modal>
    </div>
</template>
<script>
import Modal from "./../partials/ModalComponent";
import toastNotify from "./../../mixins/notification.js";
export default {
    props: {
        companyId: { type: Number | String, required: true },
        currentWarehouse: { type: Number | String, required: true },
        translations: {
            type: Object,
            default: () => {
                return {};
            },
        },
    },
    components: {
        Modal,
    },
    data() {
        return {
            barcode: "",
            openReturnProducts: false,
            product: {},
            productFound: false,
        };
    },
    created() {},
    methods: {
        async getPriceInquiry() {

            await axios
                .get(`/${this.companyId}/pos/items/barcode?barcode=${this.barcode}&location_id=${this.currentWarehouse}`, {

                })
                .then((response) => {
                   this.product = response.data;
                   this.productFound = true,
                   console.log(response.data);
                })
                .catch((error) => {

                    return toastNotify( this.translations.no_products ? this.translations.no_products : "No Products", "error");
                });
        },

    },
};
</script>
