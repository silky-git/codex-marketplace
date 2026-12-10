<template>
    <div class="">
        <Modal @closeModalComponent="">
            <div class="space-y-2 p-4 h-[40rem]" style="width: 820px">
                <InvoiceReceipt
                    :companyName="companyName"
                    :companyId="companyId"
                    :currency="currency"
                    :invoiceHtml="invoiceHtml"
                    :translations="translations"
                    :orderId="getPendingOrder.id"
                    :isLoadingInvoice="isLoadingInvoice"
                    @newOrderEvent="
                        $emit('closePindengOrderComponent', false);
                        $emit('reset_table');
                    "
                    @printReceipt="printReceipt"
                    :orderNumber="orderNumber"
                    :totalAmount="totalAmount"
                    :orderDate="orderDate"
                    :shareUrl="shareUrl"
                    :route="route"
                />
            </div>
        </Modal>
    </div>
</template>
<script>
import toastNotify from "./../../mixins/notification.js";
import { mapGetters } from "vuex";
import Modal from "./../partials/ModalComponent";
import InvoiceReceipt from "./../partials/Receipt.vue";
export default {
    props: {
        companyName: { type: String, default: "" },
        companyId: { type: String | Number, required: true },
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
        currentOrder: { type: Object, required: true, default: {} },
        currentDiscount: { type: String | Number, required: true },
        currentGrandTotal: { type: String | Number, required: true },
        currentWarehouse: { type: String | Number, required: true },
        paylink: { type: String, required: true },
        discountRate: { type: String | Number, required: true },
    },
    components: {
        Modal,
        InvoiceReceipt,
    },
    data() {
        return {
            isLoadingInvoice: false,
            invoiceHtml: "",
        };
    },
    computed: {
        ...mapGetters(["getPendingOrder"]),
    },
    created() {
        this.getInvoice();
    },
    methods: {
        getInvoice() {
            this.isLoadingInvoice = true;
            axios
                .get(
                    `${this.companyId}/pos/pending-orders/receipts/${this.getPendingOrder.id}`
                )
                .then((response) => {
                    this.invoiceHtml = response.data;
                })
                .finally(() => {
                    this.isLoadingInvoice = false;
                });
        },

        printReceipt(orderId) {
            window.open(`${this.companyId}/pos/receipts/${orderId}/print`);
        },
    },
};
</script>
