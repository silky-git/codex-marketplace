<template>
    <div>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == true" class="home_sec">
                <loading />
            </div>
        </transition>
        <transition name="fade" mode="out-in">
            <div v-if="isloading == false" class="home_sec mt-10 pt-8">
                <div class="bg-white rounded site_shadow p-5 my-4 container">
                    <div class="my-4 flex justify-between items-center p-3">
                        <div class="font-bold sm:text-lg">Address Book</div>
                        <addAdress @update-adresses="getAllAdresess()" />
                    </div>
                    <div
                        class="chooseAdress grid grid-cols-12 mb-4 productSingleAdress rounded py-2"
                        v-for="item in getAdress"
                        :key="item.id"
                    >
                        <div class="col-span-1 flex items-center justify-center">
                            <input
                                id="default-adress-1"
                                type="radio"
                                :value="item.id"
                                v-model="selectedAdress"
                                @change="
                                    choosenAdress(item.id);
                                    storeAdressObj(item);
                                "
                                name="adress"
                                class="w-4 my-4 mr-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                            />
                        </div>
                        <div class="Adress col-span-11 grid grid-cols-3">
                            <div
                                class="col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-x-4"
                            >
                                <div>
                                    <div>
                                        <span class="font-bold">Country:</span>
                                        <span>{{ item.neighborhood }}</span>
                                    </div>
                                    <div>
                                        <span class="font-bold">Neighborhood:</span>
                                        <span>{{ item.neighborhood }}</span>
                                    </div>
                                </div>
                                <div>
                                    <div>
                                        <span class="font-bold">City:</span>
                                        <span>{{
                                            item.city ? item.city : "---"
                                        }}</span>
                                    </div>
                                    <div>
                                        <span class="font-bold">Street:</span>
                                        <span>{{ item.street }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1 flex justify-end">
                                <update_adress
                                    @update-adresses="getAllAdresess()"
                                    :adress="item"
                                />
                                <delete_adress
                                    @update-adresses="getAllAdresess()"
                                    :adress="item"
                                />
                            </div>
                            <div class="col-span-3">
                                <div>{{ item.line1 }}</div>
                                <div>{{ item.line2 }}</div>
                            </div>

                        </div>
                    </div>
                    <div class="h-14 flex justify-center items-center">
                        <button
                            type="submit"
                            @click="gocheckout()"
                            class="p-2.5 w-full sm:w-3/4 ml-2 text-sm font-medium text-white main_color_bg rounded border main_border_color focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        >
                            save
                        </button>
                    </div>
                </div>
            </div>
       </transition>
    </div>
</template>

<script>
import { Carousel, Slide } from "vue-carousel";
import addAdress from "./components/addAdress.vue";
import update_adress from "./components/updateAdress.vue";
import delete_adress from "./components/deleteAdress.vue";
import loading from "./components/loading.vue";
export default {
    name: "AddressBook",
    data() {
        return {
            isloading: true,
            baseurl: "",
            addressUrl: "",
            getAdress: [],
            selectedAdress: "",
        };
    },
    mounted() {
        this.getQueryVariable();
        this.loadPage();
        this.getAdrsessUrl();
        this.getAllAdresess();
    },
    components: {
        Carousel,
        Slide,
        addAdress,
        update_adress,
        delete_adress,
        loading,
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        getAdrsessUrl() {
            let url = window.location.href;
            let getUrl = url.replace("address-book", "addresses");

            this.addressUrl = getUrl;
        },
        getAllAdresess() {
            this.loadPage();
            axios.get(`${this.addressUrl}`).then((response) => {
                this.getAdress = response.data.data;
                if (
                    localStorage.getItem("adress_id") &&
                    response.data.data.length > 0
                ) {
                    this.selectedAdress = localStorage.getItem("adress_id");
                } else if (response.data.data.length > 0) {
                    this.selectedAdress = response.data.data[0].id;
                } else {
                    localStorage.removeItem("adress_id");
                    localStorage.removeItem("adress");
                    this.endloadPage();
                }
                this.endloadPage();
            });
        },
        addAdress() {
            let formData = new FormData();

            formData.append("items[]", JSON.stringify(this.items));
            axios.post(`${this.addressUrl}`, formData).then(() => {
            });
        },
        choosenAdress(id) {
            localStorage.setItem("adress_id", id);
        },
        storeAdressObj(obi) {
            localStorage.setItem("adress", JSON.stringify(obi));
            localStorage.setItem("url", this.baseurl);
        },
        loadPage() {
            this.isloading = true;
        },
        endloadPage() {
            this.isloading = false;
        },
        gocheckout() {
            let url = window.location.href;
            let getUrl = url.replace("address-book", "order/checkout");
            window.location.href = getUrl;
        },
    },
};
</script>
<style></style>
