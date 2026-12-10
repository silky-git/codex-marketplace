<template>
    <div class="">
        <Modal>
            <div class=" w-28 h-28 flex justify-center items-center">
                <div class="flex w-12 h-12 ">
                    <div class="relative">
                        <!-- Outer Ring-->
                        <div class="w-12 h-12 rounded-full absolute
                    border-8 border-dashed border-gray-200"></div>

                        <!-- Inner Ring -->
                        <div class="w-12 h-12 rounded-full animate-spin absolute
                    border-8 border-dashed border-yellow-300 border-t-transparent"></div>
                    </div>
                </div>
            </div>
        </Modal>
    </div>
</template>

<script>
import Modal from "./../partials/ModalComponent";
export default {
    name: 'LoadingModel',
    components: {
        Modal,
    },
    data() {
        return {

        };
    },

    mounted() {

    },

    methods: {

    },
};
</script>

<style lang="scss" scoped></style>
