<template>
    <div class="">
        <Modal>
            <div
                class="relative px-4 dark:bg-schemePrimary-black dark:text-white"
            >
                <div class="mx-auto px-5">
                    <div class="text-schemePrimary-black text-center w-full py-8">Are you sure you want to delete {{ product.name }} ?</div>
                    <div class="w-full flex justify-center gap-4 mb-4">
                        <button
                            type="button"
                            @click="closeModal()"
                            class="w-full inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-schemePrimary-blue hover:text-white hover:bg-schemePrimary-blue dark:border-white dark:text-white rounded-md"
                        >
                            {{
                                translations.cancel
                                    ? translations.cancel
                                    : "cancel"
                            }}
                        </button>
                        <button
                            type="button"
                            @click="deleteProduct()"
                            class="w-full inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-white bg-schemePrimary-blue dark:border-white dark:text-white rounded-md"
                        >
                            {{ translations.delete ? translations.delete : "delete" }}
                        </button>
                    </div>
                </div>
            </div>
        </Modal>
    </div>
</template>
<script>
import Modal from "./../partials/ModalComponent";
import Global from "../../mixins/global";
import { mapActions } from "vuex";
import toastNotify from "../../../../mixins/notification.js";
export default {
    mixins: [Global],
    props: {
        translations: {
            type: Object,
            default: () => {
                return {};
            },
        },
        product: {
            type: Object,
            default: () => {
                return {};
            },
        },
    },
    components: {
        Modal,
    },
    methods: {
        ...mapActions(["DeleteItem"]),
        closeModal() {
            this.$emit("closeDeleteItem", false);
        },
        deleteProduct(){
            this.deleteLoading = true;
            this.DeleteItem(this.product.id)
                .then(() => {
                    this.deleteLoading = false;
                    toastNotify("Product deleted Successfuly !", "success");
                    this.$emit("closeDeleteItem", false);
                })
                .catch(() => {
                    toastNotify("error !", "error");
                });
        }
    },
};
</script>
