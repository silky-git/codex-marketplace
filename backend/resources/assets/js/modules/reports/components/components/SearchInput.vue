<template>
    <div>
        <form @submit.prevent="SearchEmit">
            <label
                for="default-search"
                class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white"
                >Search</label
            >
            <div class="relative rounded-lg overflow-hidden">
                <div
                    class="absolute inset-y-0 end-0 flex items-center bg-schemePrimary-blue h-full p-3 pointer-events-none"
                >
                    <svg
                        class="w-4 h-4  text-white dark:text-gray-400"
                        aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 20 20"
                    >
                        <path
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"
                        />
                    </svg>
                </div>
                <input
                    v-model="keyword"
                    type="search"
                    id="default-search"
                    class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="Search........"
                    required
                />
            </div>
        </form>
    </div>
</template>

<script>
export default {
    name: "Accounting2SearchInput",

    data() {
        return {
            keyword: "",
        };
    },

    mounted() {},

    methods: {
        SearchEmit() {
            this.$emit("SearchEmit", this.keyword);
        },
    },
};
</script>

<style lang="scss" scoped></style>
