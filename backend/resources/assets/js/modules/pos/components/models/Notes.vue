<template>
    <div class="">
        <Modal>
            <!-- Permission Screen -->
            <div
                class="relative p-4 w-96 dark:bg-schemePrimary-black dark:text-white"
            >
                <div class="p-4 border rounded-md">
                    <h1
                        class="text-3xl font-bold text-center my-2 mx-auto capitalize"
                    >
                        Add Note
                    </h1>
                    <div class="w-full">
                        <textarea
                            id="message"
                            rows="6"
                            class="block p-4 w-full text-sm bg-gray-50 dark:bg-black rounded-md focus:ring-schemePrimary-blue focus:border-schemePrimary-blue"
                            v-model="notes"
                        ></textarea>
                    </div>
                    <div class="w-full flex justify-center items-center gap-8">
                        <button
                            type="button"
                            @click="$emit('closeNotes', false)"
                            class="w-1/3 capitalize text-center my-2 px-5 py-2 font-medium text-schemePrimary-blue border border-schemePrimary-blue rounded-md"
                        >
                            cancel
                        </button>
                        <button
                            type="button"
                            @click="
                                $emit('addNotes', notes);
                                $emit('closeNotes', false);
                            "
                            class="w-1/3 capitalize text-center my-2 px-5 py-2 font-medium text-white bg-schemePrimary-blue rounded-md"
                        >
                            Add
                        </button>
                    </div>
                </div>
            </div>
        </Modal>
    </div>
</template>
<script>
import Modal from "./../partials/ModalComponent";
export default {
    components: {
        Modal,
    },
    props:['cart_notes'],
    data() {
        return {
            notes: "",
        };
    },
    mounted() {
        this.notes = this.cart_notes;
    },
};
</script>
