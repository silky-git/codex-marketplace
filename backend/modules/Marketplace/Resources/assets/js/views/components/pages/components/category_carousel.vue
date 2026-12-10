<template>
    <div class="px-3">
        <div class=" hidden sm:block">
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
                <slide v-for="item in categories" :key="item.id">
                    <div
                        class="flex flex-col  category_card items-center justify-center site_shadow bg-white p-2 rounded mx-4"
                    >
                        <div
                        @click="goToCategory(item.id) "
                            class="flex flex-col items-center cursor-pointer justify-center bg-gray-200 rounded-full w-40 h-40 p-2"
                        >
                            <img class="max-h-32 w-28 growCard"  :src="item.image" alt="" />
                        </div>
                        <div class="flex flex-col items-center justify-center my-2">
                            <span @click="goToCategory(item.id) " class="text-2xl text-center cursor-pointer font-bold">{{ item.name }}</span>
                        </div>
                    </div>
                </slide>
            </carousel>
        </div>
        <div class=" block sm:hidden">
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
                <slide v-for="item in categories" :key="item.id">
                    <div
                        class="flex flex-col  items-center justify-center site_shadow bg-white p-2 rounded mx-4"
                    >
                        <div
                        class="flex flex-col items-center justify-center bg-gray-200 rounded-full w-24 h-24  p-2"
                        >
                            <img class="max-h-28 w-16 growCard" :src="item.image" alt="" />
                        </div>
                        <div class="flex flex-col h-7 items-center text-center justify-center my-3">
                            <span  @click="goToCategory(item.id) "  class=" text-center font-bold">{{ item.name }}</span>
                        </div>
                    </div>
                </slide>
            </carousel>
        </div>
    </div>
</template>
<script>
export default {
    name: "category_carousel",

    props: {
        categories: {
            type: Array,
            default: [],
        },
    },

    data() {
        return {
            baseurl: "",
            next : `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>`,
            prev : `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path></svg>`,
        };
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        goToCategory(id) {
            window.location.href =
                this.baseurl + `category/${id}`;
        },
    },
    mounted() {
        this.getQueryVariable();
    }
};
</script>
