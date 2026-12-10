<template>
    <v-app app>
        <v-container>
            <v-app-bar color="#fff" class="appBar" height="80">
                <v-row>
                    <v-col cols="3">
                        <v-toolbar-title>
                            <v-img
                                src="../../../../public/img/Assets/Logo_nav.png"
                                width="80%"
                            >
                            </v-img>
                        </v-toolbar-title>
                    </v-col>
                    <v-col cols="6" class="OrderAndCart">
                        <v-text-field
                            outlined
                            label="Search for products, vendors,..."
                            v-model.trim="search"
                            hide-details
                            prepend-inner-icon="mdi-magnify"
                            class="mx-2"
                        ></v-text-field>
                        <v-btn depressed color="#021DA5" dark height="55">
                            Search
                        </v-btn>
                    </v-col>
                    <v-col cols="3" class="OrderAndCart">
                        <span>Order</span>
                        <span>Cart</span>
                    </v-col>
                </v-row>
            </v-app-bar>
            <div class="mainHeader">
                <v-img src="../../../../public/img/Assets/header.png"></v-img>
            </div>
        </v-container>
        <v-main class="#F5F5F5">
            <v-container>
                <v-row>
                    <template>
                        <v-col cols="12">
                            <div class="category_title_warpper">
                                <span>Categories</span>
                            </div>
                        </v-col>

                        <v-col cols="12">
                            <v-sheet class="mt-5 mx-auto" flat>
                                <v-slide-group show-arrows center-active>
                                    <template v-slot:next>
                                        <span v-text="'>'"> </span>
                                    </template>
                                    <template v-slot:prev>
                                        <span v-text="'<'"> </span>
                                    </template>
                                    <v-slide-item
                                        v-for="(slide, i) in slides"
                                        :key="i"
                                    >
                                        <v-card class="ma-4" flat>
                                            <v-card-title>
                                                <div class="img_category">
                                                    <v-img
                                                        width="130"
                                                        src="
                                                            ../../../../public/img/Assets/cat1.png
                                                        "
                                                    ></v-img>
                                                </div>
                                            </v-card-title>
                                            <v-card-text
                                                class="d-flex justify-center"
                                            >
                                                <h2>{{ slide.title }}</h2>
                                            </v-card-text>
                                        </v-card>
                                    </v-slide-item>
                                </v-slide-group>
                            </v-sheet>
                        </v-col>
                        <v-col cols="12">
                            <div class="category_title_warpper">
                                <span>Vendors</span>
                            </div>
                        </v-col>
                        <v-col cols="12">
                            <div class="vendors_tem">

                                <v-img
                                    src="../../../../public/img/Assets/v2.png"
                                    width="150"
                                    class="mx-2"
                                >
                                </v-img>
                                <v-img
                                    src="../../../../public/img/Assets/v3.png"
                                    width="150"
                                    class="mx-2"
                                >
                                </v-img>
                                <v-img
                                    src="../../../../public/img/Assets/v4.png"
                                    width="150"
                                    class="mx-2"
                                >
                                </v-img>
                                <v-img
                                    src="../../../../public/img/Assets/v5.png"
                                    width="150"
                                    class="mx-2"
                                >
                                </v-img>
                                <v-img
                                    src="../../../../public/img/Assets/v1.png"
                                    width="150"
                                    class="mx-2"
                                >
                                </v-img>
                                <v-img
                                    src="../../../../public/img/Assets/v2.png"
                                    width="150"
                                    class="mx-2"
                                >
                                </v-img>
                                <v-img
                                    src="../../../../public/img/Assets/v3.png"
                                    width="150"
                                    class="mx-2"
                                >
                                </v-img>
                                <v-img
                                    src="../../../../public/img/Assets/v4.png"
                                    width="150"
                                    class="mx-2"
                                >
                                </v-img>
                                <v-img
                                    src="../../../../public/img/Assets/v5.png"
                                    width="150"
                                    class="mx-2"
                                >
                                </v-img>
                            </div>
                        </v-col>
                        <v-col cols="12">
                            <div class="category_title_warpper">
                                <span>Filter</span>
                            </div>
                        </v-col>
                        <v-col cols="12">
                            <div class="category_title_warpper">
                                <span>Filter</span>
                            </div>
                        </v-col>
                    </template>

                </v-row>
            </v-container>
        </v-main>
    </v-app>
</template>
<script>
export default {
    name: "home_test",
    data() {
        return {
            search: "",
            slides: [
                {
                    title: "Clothes",
                    image: "cat1.png",
                },
                {
                    title: "Clothes",
                    image: "cat1.png",
                },
                {
                    title: "Clothes",
                    image: "cat1.png",
                },
                {
                    title: "Clothes",
                    image: "cat1.png",
                },
                {
                    title: "Clothes",
                    image: "cat1.png",
                },
                {
                    title: "Clothes",
                    image: "cat1.png",
                },
                {
                    title: "Clothes",
                    image: "cat1.png",
                },
                {
                    title: "Clothes",
                    image: "cat1.png",
                },
            ],
        };
    },
    methods: {},
};
</script>
<style lang="scss">
.OrderAndCart {
    display: flex;
    justify-content: space-around;
    align-items: center;
    color: #021da5;
}
.img_category {
    padding: 10px;
    background-color: #f5f5f5;
    border-radius: 50%;
}
.appBar {
    z-index: 10000;
    border-radius: 0px 0px 20px 20px !important;
}
.mainHeader {
    margin-top: -15px;
}

.category_title_warpper {
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: "IBM Plex Sans", sans-serif;
    font-style: normal;
    font-weight: 500;
    font-size: 40px;
    line-height: 47px;
}
.vendors_tem {
    padding: 15px;
    background-color: #fff;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    overflow-x: scroll;

}
</style>
