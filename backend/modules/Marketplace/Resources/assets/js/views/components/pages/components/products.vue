<template>
    <div class="flex justify-center">
        <div
            class="container w-full  py-7 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-2"
        >
            <productCard v-for="item in products" :key="item.id" :item="item" />
        </div>
    </div>
</template>
<script>
import productCard from "./productCard.vue";
export default {
    name: "products",
    props: {
        products: {
            type: Array,
            default: [],
        },
    },
    components: {
        productCard,
    },
    data() {
        return {

        };
    },
    methods: {

    },
    mounted() {

    },
};
</script>
