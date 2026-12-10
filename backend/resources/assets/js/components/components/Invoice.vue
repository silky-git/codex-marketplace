<template>
    <div class="">
        <Modal
            @closeModalComponent="(value) => this.$emit('closeInvoice', value)"
        >
            <!-- Permission Screen -->
            <div class="relative p-4 w-96 h-90 overflow-hidden" style="height: 37rem;" >
                <span
                @click="$emit('closeInvoice', false)"
                class=" absolute top-0 right-0 rounded-full w-8 h-8 flex items-center justify-center bg-black-900 cursor-pointer z-50">
                    <svg fill="none" stroke="black" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-6 h-6 text-black">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                      </svg>
                </span>
                <h1
                    class="text-3xl font-bold text-center my-2 mx-auto capitalize"
                >
                    Invoice
                </h1>
                <div class="mx-auto px-5 h-full">
                    <LoadingComponent v-if="isLoading" />
                    <div class="h-full">
                        <iframe v-if="invoiceHtml"
                            class="h-full overflow-y-auto scrollbar scrollbar-hidden-x w-full shadow-lg border rounded-xl"
                            :srcdoc="invoiceHtml" frameborder="0">
                        </iframe>
                    </div>

                </div>
            </div>
        </Modal>
    </div>
</template>
<script>
import Modal from "./ModalComponent";
import LoadingComponent from "./LoadingComponent";
import axios from "axios";

export default {
    props: {
        id: {
            type: Number,
            required: true,
        },
    },
    components: {
        Modal,
        LoadingComponent,
    },
    data() {
        return {
            sku: "",
            openInvoice: false,
            invoiceHtml: "",
            isLoading : false,
        };
    },
    created() {
        this.getReceipt();
    },
    methods: {
        getReceipt() {
            this.isLoading = true;
            axios.get(`/kpi/receipt/${this.id}`).then((response) => {
                    this.invoiceHtml = response.data;
                    this.isLoading = false;
                })
                .catch((error) => {
                    console.log(error);
                    this.isLoading = false;
                });
        },

    },
};
</script>
