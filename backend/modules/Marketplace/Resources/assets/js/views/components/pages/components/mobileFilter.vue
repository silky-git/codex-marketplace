<template>
    <div>
        <div class="flex items-center justify-center h-full">
            <button
                class="py-2 px-4 bg-white rounded flex"
                @click="toggleModal()"
            >
                Filter
                <svg
                    class="w-6 h-6 ml-3 main_color_text"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"
                    ></path>
                </svg>
            </button>
        </div>
        <div
            class="fixed z-10 overflow-y-auto bottom-0 w-full left-0"
            :class="[hidden ? 'hidden' : '']"
            id="modal"
        >
            <div
                class="flex items-center justify-center min-height-100vh pt-4 px-4 pb-20 text-center sm:block sm:p-0"
            >
                <div class="fixed inset-0 transition-opacity">
                    <div class="absolute inset-0 bg-gray-900 opacity-75" />
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                    >&#8203;</span
                >
                <div
                    class="inline-block align-center bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle w-full"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="modal-headline"
                >
                    <div
                        class="flex justify-center w-full text-center items-center p-4 text-2xl font-bold"
                    >
                        <span class="mb-2">Filter by</span>
                    </div>
                    <div
                        class="filter_content p-2 overflow-y-scroll filter_dialog"
                    >
                        <div
                            class="flex justify-start items-center text-xl font-bold"
                        >
                            <span class="my-4">Categories</span>
                        </div>
                        <ul class="ml-3">
                            <li
                                v-for="(item, index) in CategoriesSubs"
                                :key="index"
                            >
                                <div class="flex justify-between my-2">
                                    <div>
                                        <input
                                            type="checkbox"
                                            :value="item.id"
                                            id="option"
                                            class="mx-3"
                                        />
                                        <label for="option">
                                            {{ item.parent.name }}
                                        </label>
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
                                <ul
                                    class="ml-7"
                                    v-show="index === chosenExpenseId"
                                >
                                    <li
                                        v-for="sub in item.children"
                                        :key="sub.id"
                                    >
                                        <label>
                                            <input
                                                type="checkbox"
                                                class="subOption mx-3"
                                                :value="sub.id"
                                                v-model="checked"
                                            />
                                            {{ sub.name }}
                                        </label>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                        <div
                            class="flex justify-start items-center text-xl font-bold"
                        >
                            <span class="my-4">Price range</span>
                        </div>
                        <div class="grid grid-cols-2 gap-5 mb-4">
                            <div class="from">
                                <div
                                    class="flex justify-start items-center text-xl"
                                >
                                    From
                                </div>
                                <div
                                    class="h-14 main_border_color border rounded flex items-center justify-center"
                                >
                                    {{ minValue }}
                                </div>
                            </div>
                            <div class="to">
                                <div
                                    class="flex justify-start items-center text-xl"
                                >
                                    To
                                </div>
                                <div
                                    class="h-14 main_border_color border rounded flex items-center justify-center"
                                >
                                    {{ maxValue }}
                                </div>
                            </div>
                        </div>
                        <div class="my-4">
                            <vue-range-slider
                                v-model="sliderValue"
                                @input="priceRange()"
                                :min="0"
                                :max="10000"
                                :step="200"
                                :tooltip-merge="false"
                            />
                        </div>
                    </div>
                    <div class="bg-gray-200 w-full px-4 py-3 text-center">
                        <button
                            type="button"
                            @click="
                                filterApplay();
                                toggleModal();
                            "
                            class="py-2 px-4 w-3/5 mx-auto text-white rounded main_color_bg mr-2"
                        >
                            Apply
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import VueRangeSlider from "vue-range-component";
import "vue-range-component/dist/vue-range-slider.css";
export default {
    name: "mobileFilter",
    components: {
        VueRangeSlider,
    },
    data() {
        return {
            sliderValue: [0, 8000],
            baseurl: "",
            CategoriesSubs: [],
            checked: [],
            filterdProducts: [],
            showSub: "",
            expenseButton: [],
            chosenExpenseId: null,
            hidden: true,
            minValue: 0,
            maxValue: 8000,
        };
    },
    computed: {},
    methods: {
        toggleModal() {
            this.hidden = !this.hidden;
        },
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

        filterApplay() {
            let categories = this.checked
                ? `marketplace_category_id[]=this.checked`
                : null;
            axios
                .get(
                    `${this.baseurl}items-filter?${categories}&price_from=${this.minValue}&price_to=${this.maxValue}`
                )
                .then((response) => {
                    this.filterdProducts = response.data.data;
                    this.$emit("update-products", response.data.data);
                });
        },
        priceRange() {
            this.minValue = this.sliderValue[0];
            this.maxValue = this.sliderValue[1];
        },
    },
    mounted() {
        this.getQueryVariable();
        this.fetch_CategoriesSubs();
    },
    watch: {},
};
</script>
<style>
.track-container {
    width: 100%;
    position: relative;
    cursor: pointer;
    height: 0.5rem;
}

.track,
.track-highlight {
    display: block;
    position: absolute;
    width: 100%;
    height: 0.5rem;
}

.track {
    background-color: #ddd;
}

.track-highlight {
    background-color: #021da5;
    z-index: 2;
}

.track-btn {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    outline: none;
    cursor: pointer;
    display: block;
    position: absolute;
    z-index: 2;
    width: 1.5rem;
    height: 1.5rem;
    top: calc(-50% - 0.25rem);
    margin-left: -1rem;
    border: none;
    border-radius: 50%;
    background-color: #ffffffff;
    -ms-touch-action: pan-x;
    touch-action: pan-x;
    transition: box-shadow 0.3s ease-out, background-color 0.3s ease,
        -webkit-transform 0.3s ease-out;
    transition: transform 0.3s ease-out, box-shadow 0.3s ease-out,
        background-color 0.3s ease;
    transition: transform 0.3s ease-out, box-shadow 0.3s ease-out,
        background-color 0.3s ease, -webkit-transform 0.3s ease-out;
}
</style>
