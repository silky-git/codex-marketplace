<template>
    <div class="overflow-hidden">
        <!-- Categories -->
        <div @click="handleSelect()"
            class="rounded-xl p-2 flex flex-col z-10 justify-center mx-auto font-semibold w-24 cursor-pointer"
            :class="[activeId == category.id ? 'bg-blue-200 text-schemePrimary-blue' : 'hover:bg-blue-200 dark:bg-schemePrimary-black dark:text-white hover:text-schemePrimary-blue bg-white']"
           >
            <img v-bind:src="category.image_url" class="h-12 w-12 m-auto" />
            <p class="text-xs overflow-auto mt-1 mx-auto">{{ category.name }}</p>
        </div>
        <!-- Categories Ends -->
    </div>
</template>
<script>
import Global from './../../mixins/global';
export default {
    mixins: [
        Global
    ],
    props: {
        category: { type: Object, required: true },
        activeId: { type: String | Number, required: true, default: "" },
    },
    data() {
        return {

        }
    },
    methods: {
        // On click handler
        handleSelect() {
            if (this.category.children && this.category.children.length > 0) {
                this.$emit('selectedItem', this.category)
            } else {
                this.$emit('selectCategory', this.category)
                this.$emit("CategoryId",this.category.id);
            }
        }
    }
}
</script>
