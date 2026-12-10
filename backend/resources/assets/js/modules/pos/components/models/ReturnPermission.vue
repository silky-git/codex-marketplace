<template>
    <div>
        <Modal @closeModalComponent="(value) => this.$emit('closePermissionComponent', value)" >
            <!-- Permission Screen -->
            <PermissionModal v-if="!openReturnProducts" :companyName="companyName" :companyId="companyId"  :currentlang="currentlang"
                :currency="currency" :translations="translations"
                @closeComponent="() => { this.$emit('closePermissionComponent', false) }"
                @managerAuthenticated="() => { this.openReturnProducts = true }" />
            <!-- End Permission Screen -->

            <!-- Return Products -->
            <ReturnProducts v-if="openReturnProducts" :companyName="companyName" :companyId="companyId"  :currentlang="currentlang"
                :currency="currency" :order_invoice_number="order_invoice_number" :translations="translations" :currentWarehouse="currentWarehouse"
                @closeReturnProductsComponent="(value) => this.$emit('closePermissionComponent', value)" />
            <!-- Return Products End -->
        </Modal>
    </div>
</template>
<script>
import PermissionModal from './../partials/PermissionsModal'
import ReturnProducts from './../partials/ReturnProducts.vue'
import Modal from './../partials/ModalComponent'
export default {
    props: {
        companyName: { type: String, default: "" },
        companyId: { type: String | Number, required: true },
        order_invoice_number: { type: String | Number, required: false },
        currentlang: { type: String, default: "" },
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
        currentWarehouse: { type: String | Number, required: true, default: null},
    },
    components: {
        ReturnProducts,
        PermissionModal,
        Modal
    },
    data() {
        return {
            openReturnProducts: false,
        }
    },
}
</script>
