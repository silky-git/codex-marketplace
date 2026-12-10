<template>
    <div>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == true" class="home_sec">
                <loading />
            </div>
        </transition>
        <transition name="fade" mode="out-in">
        <div v-if="isloading == false" class="home_sec mt-10 pt-8">
            <div
                class="container flex justify-center items-center text-4xl font-bold my-10"
            >
                Categories
            </div>
            <category_carousel :categories="getCategories" />
            <div class="py-5" v-for="item in CategoriesSubs" :key="item.id">
                <random_categorySubs :subs="item" />
            </div>
        </div>
    </transition>
    </div>
</template>

<script>
import { Carousel, Slide } from "vue-carousel";
import category_carousel from "./components/category_carousel.vue";
import random_categorySubs from "./components/random_categorySubs.vue";
import loading from "./components/loading.vue";

export default {
    name: "categories",
    data() {
        return {
            isloading: true,
            baseurl: "",
            getCategories: [],
            CategoriesSubs: [],
        };
    },
    mounted() {
        this.loadPage();
        this.getQueryVariable();
        this.fetch_Categories();

    },
    components: {
        category_carousel,
        random_categorySubs,
        loading,
        Carousel,
        Slide,
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        fetch_Categories() {
            axios.get(`${this.baseurl}categories`).then((response) => {
                this.getCategories = response.data.data;
                this.fetch_CategoriesSubs();
            });
        },
        fetch_CategoriesSubs() {
            axios
                .get(`${this.baseurl}random-categories-subs`)
                .then((response) => {
                    this.CategoriesSubs = response.data.data;
                    this.endloadPage();
                });
        },
        loadPage() {
            this.isloading = true;
            let countItems = document.querySelector("#countItems");
            let countItemsPhone = document.querySelector("#countItemsPhone");
            countItems.innerHTML = localStorage.getItem("item_count")
                ? localStorage.getItem("item_count")
                : 0;
            countItemsPhone.innerHTML = localStorage.getItem("item_count")
                ? localStorage.getItem("item_count")
                : 0;
        },
        endloadPage(){
            this.isloading = false
        }
    },
};
</script>
<style></style>
