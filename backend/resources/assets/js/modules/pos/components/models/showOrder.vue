<template>
    <div class="">
        <Modal
            @closeModalComponent="
                (value) => this.$emit('closeShowOrderComponent', value)
            "
        >
            <div
                :class="[
                    'relative p-4 dark:bg-schemePrimary-black dark:text-white',
                    document_type === 'credit-note' ? 'w-[900px]' : 'w-fit'
                ]"
            >
                <h1
                    class="text-3xl font-bold text-center my-2 mb-4 mx-auto capitalize"
                >
                    {{
                        translations.order_invoice
                            ? translations.order_invoice
                            : "Order Invoice"
                    }}
                </h1>
                <div class="px-5">
                    <iframe v-if="!isLoadingInvoice"
                        :class="[
                            'shadow-lg border rounded-xl overflow-hidden',
                            document_type === 'credit-note' ? 'w-[850px] h-[700px]' : 'w-80 h-[420px]'
                        ]"
                        :srcdoc="invoiceHtml" id="order_invoice" frameborder="0"></iframe>
                    <!-- Loader -->
                    <div v-if="isLoadingInvoice" class="flex justify-center items-center p-4 m-auto">
                        <div role="status">
                            <svg class="inline w-10 h-10 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                                viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                    fill="currentColor" />
                                <path
                                    d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                    fill="currentFill" />
                            </svg>
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                    <!-- Loader Ends -->
                </div>
                <div class="mx-auto px-5">
                    <div>
                        <button
                            type="button"
                            :disabled="isLoadingInvoice"
                            @click="printReceipt()"
                            class="w-full mt-6 mb-2 inline-flex capitalize justify-center gap-2 px-5 py-2 font-medium text-white bg-schemeSecondary-green rounded-md"
                        >
                            {{
                                translations.print_receipt
                                    ? translations.print_receipt
                                    : "Print"
                            }}
                        </button>
                        <button
                            type="button"
                            @click="$emit('closeShowOrderComponent', false)"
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
        order_id: { type: Number | String, required: true},
        document_type: { type: String, default: 'pos-order' },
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
            invoiceHtml: {},
            productFound: false,
            isLoadingInvoice:false,
        };
    },
    created() {
        this.showOrder();
    },
    methods: {
        async showOrder() {
            this.isLoadingInvoice = true;
            try {
                let response;
                if (this.document_type === 'credit-note') {
                    response = await axios.get(`/${this.companyId}/credit-debit-notes/credit-notes/${this.order_id}/print`);
                    
                    let htmlContent = response.data;
                    htmlContent = htmlContent.replace(/window\.print\(\s*\)\s*;?/gi, '');
                    this.invoiceHtml = htmlContent;
                } else {
                    response = await axios.get(`/${this.companyId}/pos/receipts/${this.order_id}`);
                    this.invoiceHtml = response.data;
                }
            } catch (error) {
                toastNotify(
                    this.translations.no_products
                        ? this.translations.no_products
                        : "No orders yet available",
                    "error"
                );
            } finally {
                this.isLoadingInvoice = false;
            }
        },
        printReceipt() {
            if (!this.isLoadingInvoice){
            document.getElementById("order_invoice").contentWindow.print();
            }
        },


    },
};
</script>

