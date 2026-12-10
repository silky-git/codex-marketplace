<template>
    <div>
        <div
            class="container w-full py-7 text-2xl font-bold flex justify-between items-center"
        >
            <h1>{{ random_category.name }}</h1>
            <div class="flex justify-end">
                <button
                    class="p-2.5 site_shadow px-12 ml-2 text-sm font-medium main_color_text bg-white rounded border main_border_color focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                >
                    View all
                </button>
            </div>
        </div>
        <div class="hidden sm:block">
            <carousel
                class="category_carousel"
                :paginationPadding="0"
                :paginationColor="'#C6C6C6'"
                :scrollPerPage="true"
                :loop="true"
                :paginationActiveColor="'#021da5'"
                :perPage="5.5"
                :autoplay="true"
                :touchDrag="true"
                :centerMode="true"
                :navigationEnabled="true"
                :navigationNextLabel="next"
                :navigationPrevLabel="prev"
                :speed="1500"
            >
                <slide
                    v-for="item in random_category.sub_categories"
                    :key="item.name"
                >
                    <div
                        class="cursor-pointer category_card flex flex-col items-center justify-center site_shadow bg-white p-2 rounded mx-4"
                        @click="products = item.products"
                    >
                        <div
                            class="flex flex-col items-center justify-center bg-gray-200 rounded-full w-40 h-40 p-2"
                        >
                            <img
                                class="max-h-32 w-28 growCard"
                                :src="item.image"
                                alt=""
                            />
                        </div>
                        <div
                            class="flex flex-col items-center text-center justify-center my-2"
                        >
                            <span class="text-2xl font-bold text-center">{{
                                item.name
                            }}</span>
                        </div>
                    </div>
                </slide>
            </carousel>
        </div>
        <div class="block sm:hidden">
            <carousel
                class="category_carousel"
                :paginationPadding="0"
                :paginationColor="'#C6C6C6'"
                :scrollPerPage="true"
                :loop="true"
                :paginationActiveColor="'#021da5'"
                :perPage="3.5"
                :autoplay="true"
                :touchDrag="true"
                :centerMode="true"
            >
                <slide
                    v-for="item in random_category.sub_categories"
                    :key="item.name"
                >
                    <div
                        class="cursor-pointer flex flex-col items-center justify-center site_shadow bg-white p-2 rounded mx-4"
                        @click="products = item.products"
                    >
                        <div
                            class="flex flex-col items-center justify-center bg-gray-200 rounded-full w-24 h-24 p-2"
                        >
                            <img
                                class="max-h-28 w-16 growCard"
                                :src="item.image"
                                alt=""
                            />
                        </div>
                        <div
                            class="flex flex-col h-7 items-center text-center justify-center my-3"
                        >
                            <span class="font-bold text-center">{{
                                item.name
                            }}</span>
                        </div>
                    </div>
                </slide>
            </carousel>
        </div>
        <div
            class="container w-full py-7 grid grid-cols-2 md:grid-cols-4 gap-2"
        >
            <productCard v-for="item in products" :key="item.id" :item="item" />
        </div>
    </div>
</template>
<script>
import productCard from "./productCard.vue";

export default {
    name: "random_category",
    components: {
        productCard,
    },
    data() {
        return {
            baseurl: "",
            random_category: {},
            products: [],
            items: [],
            quantity: 1,
            itemAdded: false,
            next : `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>`,
            prev : `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path></svg>`,
        };
    },
    methods: {
        fetch_random_category_product() {
            axios
                .get(`${this.baseurl}random-category-product`)
                .then((response) => {
                    this.random_category = response.data.data;
                    this.products = response.data.data.products;
                });
        },
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
    },
    mounted() {
        this.getQueryVariable();
        this.fetch_random_category_product();
    },
};
</script>
