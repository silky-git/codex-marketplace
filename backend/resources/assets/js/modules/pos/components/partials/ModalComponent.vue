<template>
    <div class="relative z-10" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div
                    class="relative transform overflow-hidden rounded-md bg-white shadow-lg transition-all sm:my-8">
                    <!-- Content -->
                    <slot></slot>
                    <!-- Content Ends -->
                    <!-- Close Button -->
                    <!-- <button v-if="showCancelButton" type="button" @click="$emit('closeModalComponent', false)"
                        class="bg-gray-100 rounded-full p-2 absolute top-3 right-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-3 h-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>

                    </button> -->
                    <!-- Close Button Ends -->
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    props:{
        showCancelButton: {
            type: Boolean,
            required: false,
            default: true
        }
    },
    data() {
        return {

        }
    },
}
</script>
