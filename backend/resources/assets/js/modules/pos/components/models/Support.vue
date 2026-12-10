<template>
    <div class="">
        <Modal
            @closeModalComponent="(value) => this.$emit('closeSupport', value)"
        >
            <!-- Permission Screen -->
            <div
                class="relative p-4 w-96 h-90 dark:bg-schemePrimary-black dark:text-white"
            >
                <h1
                    class="text-3xl font-bold text-center my-2 mx-auto capitalize"
                >
                    Support Number
                </h1>
                <div class="mx-auto px-5">
                    <div class="relative space-y-2 my-6">
                        <div class="flex justify-start items-center gap-4">
                            <span>
                                <svg
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg"
                                    aria-hidden="true"
                                    class="w-6 h-6 text-schemePrimary-blue"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M20.25 3.75v4.5m0-4.5h-4.5m4.5 0l-6 6m3 12c-8.284 0-15-6.716-15-15V4.5A2.25 2.25 0 014.5 2.25h1.372c.516 0 .966.351 1.091.852l1.106 4.423c.11.44-.054.902-.417 1.173l-1.293.97a1.062 1.062 0 00-.38 1.21 12.035 12.035 0 007.143 7.143c.441.162.928-.004 1.21-.38l.97-1.293a1.125 1.125 0 011.173-.417l4.423 1.106c.5.125.852.575.852 1.091V19.5a2.25 2.25 0 01-2.25 2.25h-2.25z"
                                    ></path>
                                </svg>
                            </span>
                            <span> +966 9200 35 122 </span>
                        </div>
                        <div class="flex justify-start items-center gap-4">
                            <span>
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-6 h-6 text-schemePrimary-blue bi bi-whatsapp"
                                    fill="currentColor"
                                    viewBox="0 0 16 16"
                                >
                                    <path
                                        d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"
                                    />
                                </svg>
                            </span>
                            <span> +966 593 87 0864 </span>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="$emit('closeSupport', false)"
                        class="w-full inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-white bg-schemePrimary-blue dark:border-white dark:text-white rounded-md"
                    >
                        {{
                            translations.cancel ? translations.cancel : "cancel"
                        }}
                    </button>
                </div>
            </div>
        </Modal>
    </div>
</template>
<script>
import Modal from "./../partials/ModalComponent";
export default {
    props: {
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
            sku: "",
            openSupport: false,
        };
    },
    created() {},
    methods: {},
};
</script>
