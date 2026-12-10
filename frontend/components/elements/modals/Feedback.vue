<template>
    <div class="modal-body m-3">
        <button type="button" class="close" @click="$emit('close')">
            <span aria-hidden="true">
                <i class="icon-close"></i>
            </span>
        </button>

        <div class="form-box">
            <form @submit.prevent="showRate()">
                <div class="px-4 w-100">
                    <star-rating v-model="rating" class=""></star-rating>
                </div>
                <div class="form-group mt-4">
                    
                    <label for="Feedback" class="sr-only"
                        >Enter Your Feedback</label
                    >
                    <textarea
                        name="Feedback"
                        id="Feedback"
                        cols="30"
                        rows="4"
                        class="form-control"
                        required
                        placeholder="Enter Your Feedback *"
                    ></textarea>
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn btn-outline-primary-2">
                        <span>SEND</span>
                        <i class="icon-long-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
<script>
import { StarRating } from 'vue-rate-it';
export default {
    components: {
        StarRating
    },
    data: function() {
        return {
            rating: 0
        };
    },
    methods: {
        showRate() {
            console.log(this.rating);
        }
    }
};
</script>
