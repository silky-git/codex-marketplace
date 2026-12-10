<template>
    <div>
        <carousel
            class="bg-white bg-opacity-60"
            :autoplay="true"
            :per-page="7"
            :scrollPerPage="false"
            v-bind:loop="true"
            :paginationEnabled="false"
        >
            <slide v-for="item in vendors" :key="item.id">
                <div class="mx-2 sm:mx-3 h-full flex justify-center items-center">
                    <img
                    @click="goToVendor(item.id)"
                    v-if="item.image"
                    class="cursor-pointer max-h-16 sm:max-h-24 my-3 "
                    :src="item.image"
                    alt=""
                />
                <img
                    @click="goToVendor(item.id)"
                    v-else
                    class="cursor-pointer max-h-16 sm:max-h-24 my-3 "
                    src="/../../../../../../public/images/Vendor.png"
                    alt=""
                />
                </div>
            </slide>
        </carousel>
    </div>
</template>
<script>
export default {
    name: "vendors_carousel",

    props: {
        vendors: {
            type: Array,
            default: [],
        },
    },

    data() {
        return {
            baseurl: "",
        };
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        goToVendor(id) {
            window.location.href = this.baseurl + `vendor/${id}/items`;
        },
    },
    mounted() {
        this.getQueryVariable();
    },
};
</script>
