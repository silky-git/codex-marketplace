<template>
    <div>
        <div class="px-1">
            <div class="category_carousel_for_large_width hidden sm:block">
                <carousel
                    :paginationPadding="0"
                    :paginationColor="'#C6C6C6'"
                    :scrollPerPage="true"
                    :loop="true"
                    :paginationActiveColor="'#021da5'"
                    :perPage="4.5"
                    :touchDrag="true"
                    :autoplay="true"
                    :centerMode="true"
                >
                    <slide v-for="item in products" :key="item.id">
                        <productCard :item="item" />
                    </slide>
                </carousel>
            </div>

            <div class="category_carousel_for_small_width block sm:hidden mb-3">
                <carousel
                    :paginationPadding="0"
                    :paginationColor="'#C6C6C6'"
                    :scrollPerPage="true"
                    :autoplay="true"
                    :loop="false"
                    :paginationActiveColor="'#021da5'"
                    :perPage="2.5"
                    :touchDrag="true"
                    :centerMode="true"
                >
                    <slide v-for="item in products" :key="item.id">
                        <productCard :item="item" />
                    </slide>
                </carousel>
            </div>
        </div>
    </div>
</template>
<script>
import productCard from "./productCard.vue";

export default {
    name: "products_carousel",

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
            baseurl: "",
            items: [],
            quantity: 1,
            itemAdded: false,
            next : `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>`,
            prev : `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path></svg>`,
        };
    },
    methods: {},
    mounted() {},
};
</script>
