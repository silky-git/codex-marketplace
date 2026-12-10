<template>
    <div class="">
        <Modal @closeModalComponent="(value) => this.$emit('closeAddManual', value)">
            <!-- Permission Screen -->
            <div class="relative p-4 w-96 h-90 dark:bg-schemePrimary-black dark:text-white">
                <h1 class="text-3xl font-bold text-center my-2 mx-auto capitalize">
                    {{ `${this.translations.add_product}` ? `${this.translations.add_product}` : "Add Product" }}
                </h1>
                <div class="mx-auto px-5">
                    <form action="w-3/6">
                        <div>
                            <div class="relative space-y-1">
                                <label class="text-sm block mb-4" for="sku">
                                    {{ `${this.translations.search_with_barcode}` ? `${this.translations.search_with_barcode}` : "Search With Barcode" }}
                                </label>
                                <input type="text" id="sku" v-model="sku" required
                                    class="w-full text-center p-2 border text-sm border-gray-200 rounded-sm shadow-sm dark:bg-black dark:text-white"
                                    :placeholder="`${this.translations.enter_barcode}` ? `${this.translations.enter_barcode}` : 'Enter Barcode'" />
                            </div>
                            <button type="button" @click="$emit('closeAddManual', false); $emit('AddManual', sku, $event)"
                                class="w-full inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium text-white bg-schemeSecondary-green rounded-md">
                                {{ `${this.translations.add}` ? `${this.translations.add}` : "Add" }}
                            </button>
                            <button type="button" @click="$emit('closeAddManual', false);"
                                class="w-full inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-schemePrimary-blue hover:text-white hover:bg-schemePrimary-blue dark:border-white dark:text-white rounded-md">
                                {{  translations.cancel ? translations.cancel : "cancel" }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>

    </div>
</template>
<script>

import Modal from './../partials/ModalComponent'
export default {
    props: {
        translations: {
            type: Object,
            default: () => {
                return {}
            }
        },

    },
    components: {
        Modal,
    },
    data() {
        return {
            sku: '',
            openReturnProducts: false,
        }
    },
    created() {

    },
    methods: {

    }
}
</script>
