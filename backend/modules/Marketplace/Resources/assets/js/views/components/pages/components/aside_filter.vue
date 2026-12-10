<template>
    <div>
        <div
            class="bg-white hidden sm:block mx-1 rounded site_shadow h-fit p-7 mt-7"
        >
            <div class="flex justify-start items-center text-2xl font-bold">
                <span class="mb-2">Filter</span>
            </div>
            <div class="flex justify-start items-center text-xl font-bold">
                <span class="my-4">Categories</span>
            </div>
            <ul class="ml-3">
                <li v-for="(item, index) in CategoriesSubs" :key="index">
                    <div class="flex justify-between my-2">
                        <div>
                            {{ item.parent.name }}
                        </div>
                        <svg
                            v-if="index === chosenExpenseId"
                            @click="hideInput(index)"
                            class="w-4 h-4 cursor-pointer"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 15l7-7 7 7"
                            ></path>
                        </svg>

                        <svg
                            v-else
                            @click="showInput(index)"
                            class="w-4 h-4 cursor-pointer"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 9l-7 7-7-7"
                            ></path>
                        </svg>
                    </div>
                    <ul class="ml-7" v-show="index === chosenExpenseId">
                        <li v-for="sub in item.children" :key="sub.id">
                            <label>
                                <input
                                    type="checkbox"
                                    class="subOption mx-3"
                                    @change="printclick()"
                                    :value="sub.id"
                                    v-model="checked"
                                />
                                {{ sub.name }}
                            </label>
                        </li>
                    </ul>
                </li>
            </ul>


            <div class="flex justify-start items-center text-xl font-bold">
                <span class="my-4">Price range</span>
            </div>
            <form class="grid grid-cols-2 gap-5 mb-4">
                <div class="from">
                    <div class="flex justify-start items-center text-xl">
                        From
                    </div>
                    <input
                        type="number"
                        id="minValue"
                        name="minValue"
                        required
                        v-model="minValue"
                        @input="priceRangeFromInput()"
                        class="h-14 main_border_color border rounded text-center max-w-full"
                    />
                </div>
                <div class="to">
                    <div class="flex justify-start items-center text-xl">
                        To
                    </div>
                    <input
                        type="number"
                        id="maxValue"
                        name="maxValue"
                        required
                        v-model="maxValue"
                        @input="priceRangeFromInput()"
                        class="h-14 main_border_color border rounded text-center max-w-full"
                    />
                </div>
                <div class="w-full col-span-2 my-4">
                    <vue-range-slider
                        v-model="sliderValue"
                        @input="priceRange()"
                        :min="0"
                        :max="10000"
                        :step="200"
                        :tooltip-merge="false"
                    />
                </div>
            </form>

            <div>
                <button
                    type="submit"
                    v-if="apply == false"
                    @click="filterApplay()"
                    class="p-2.5 w-full ml-2 text-sm font-medium text-white main_color_bg rounded border main_border_color"
                >
                    Apply
                </button>
                <button
                    disabled
                    v-if="apply == true"
                    type="button"
                    class="p-2.5 w-full ml-2 text-sm font-medium text-white main_color_bg rounded border main_border_color"
                >
                    <svg
                        role="status"
                        class="inline mr-3 w-4 h-4 text-white animate-spin"
                        viewBox="0 0 100 101"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                            fill="#E5E7EB"
                        />
                        <path
                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                            fill="currentColor"
                        />
                    </svg>
                    Loading...
                </button>
            </div>
        </div>
    </div>
</template>
<script>
import VueRangeSlider from "vue-range-component";
import "vue-range-component/dist/vue-range-slider.css";
export default {
    name: "aside_filter",
    components: {
        VueRangeSlider,
    },
    data() {
        return {
            apply: false,
            sliderValue: [0, 8000],
            baseurl: "",
            CategoriesSubs: [],
            checked: [],
            filterdProducts: [],
            showSub: "",
            expenseButton: [],
            chosenExpenseId: null,

            minValue: 0,
            maxValue: 8000,
        };
    },
    computed: {},
    methods: {
        showInput(index) {
            this.chosenExpenseId = index;
            // if want to make the button to hide input once clicked back
            // this.chosenExpenseId = this.chosenExpenseId !== index ? index : null;
        },
        hideInput(index) {
            this.chosenExpenseId =
                this.chosenExpenseId !== index ? index : null;
        },
        getQueryVariable() {
            let baseUrl = url + "/marketplace/";
            this.baseurl = baseUrl;
        },

        fetch_CategoriesSubs() {
            axios.get(`${this.baseurl}main-sub-categories`).then((response) => {
                this.CategoriesSubs = response.data.data;
            });
        },
        printclick() {
            console.log(this.checked);
        },
        filterApplay() {
            this.apply = true;
            let categories =
                this.checked.length > 0
                    ? `marketplace_category_id[]=${this.checked}`
                    : "";
            axios
                .get(
                    `${this.baseurl}items-filter?${categories}&price_from=${this.minValue}&price_to=${this.maxValue}`
                )
                .then((response) => {
                    this.filterdProducts = response.data.data;
                    this.$emit("update-products", response.data.data);
                    this.apply = false;
                });
        },
        ///////////////////
        priceRange() {
            this.minValue = this.sliderValue[0];
            this.maxValue = this.sliderValue[1];
        },
        priceRangeFromInput() {
            this.sliderValue[0] = this.minValue;
            this.sliderValue[1] = this.maxValue;
        },
    },
    mounted() {
        this.getQueryVariable();

        this.fetch_CategoriesSubs();
    },
    watch: {},
};
</script>
<style></style>
