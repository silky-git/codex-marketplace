<template>
    <div>
        <div class="cursor-pointer product growCard bg-white mx-1 rounded site_shadow">
            <div>
                <div class="flex justify-start items-center py-2 h-9 mt-4">
                    <span
                        v-if="item.discount != ''"
                        class="discount_bg py-1 px-3 rounded-r"
                    >
                        Up to {{ item.discount }}
                    </span>
                </div>
                <div @click="goToProduct(item.id, item.item_group_id)" class="flex justify-center h-14 sm:h-28  items-center py-2 px-4">
                    <img
                        class="max-h-16 sm:max-h-32 "
                        v-if="item.picture"
                        :src="item.picture"
                        alt=""
                        @click="goToProduct(item.id, item.item_group_id)"
                    />
                    <img
                        class="max-h-14 sm:max-h-24 "
                        v-else
                        src="/../../../../../../public/images/Product.png"
                        alt=""
                        @click="goToProduct(item.id, item.item_group_id)"
                    />
                </div>
                <div
                @click="goToProduct(item.id, item.item_group_id)"
                    class="flex flex-col text-center justify-center items-center py-2 mb-3"
                >
                    <span class="my-1 main_color_text text-center text-sm sm:text-xl">
                        {{ item.name }}
                    </span>
                    <span class="my-1 text-xs sm:text-sm text-gray-400">{{
                        item.vendor_name ? item.vendor_name : "vendor_name"
                    }}</span>
                    <span
                        class="my-1 font-bold main_color_text text-sm sm:text-lg"
                    >
                        {{ item.price }} SR
                    </span>
                </div>

            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "productCard",
    props: {
        item: {
            type: Object,
            default: {},
        },
    },
    data() {
        return {
            discount: "",
            url: "",
            Product_Name: "",
            Vendor_Name: "",
            Price: 0,
            baseurl: "",
            quantity: 1,
            itemAdded: false,
        };
    },
    methods: {
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },
        goToProduct(id, item_group_id) {
            window.location.href =
                this.baseurl + `product/${id}/${item_group_id}`;
        },
    },
    mounted() {
        this.getQueryVariable();
    },
};
</script>
