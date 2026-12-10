<template>
    <div class="pagination w-full flex justify-end gap-4 items-center px-4">


            <ul class="flex list-none">
                <li @click="changePage('prev')" class="cursor-pointer w-fit h-8 flex justify-center items-center" >
                    <span>&laquo;</span>
                    <span class="mx-1">Back</span>
                </li>

                <li
                    v-if="visiblePages[0] > 1"
                    @click="changePage(1)"
                    :class="{ 'cursor-pointer': currentPage !== 1 }"
                    class="w-8 h-8 flex justify-center items-center"
                >
                    <span>1</span>
                </li>

                <li v-if="visiblePages[0] > 2" class="ellipsis w-8 h-8 flex justify-center items-center">
                    <span>...</span>
                </li>

                <li
                    v-for="page in visiblePages"
                    :key="page"
                    @click="changePage(page)"
                    class="w-8 h-8 flex justify-center items-center"
                    :class="{
                        ' bg-schemePrimary-blue text-white': currentPage === page,
                        'cursor-pointer': currentPage !== page,
                    }"
                >
                    <span>{{ page }}</span>
                </li>

                <li
                    v-if="
                        visiblePages[visiblePages.length - 1] < totalPages - 1
                    "
                    class="ellipsis w-8 h-8 flex justify-center items-center"
                >
                    <span>...</span>
                </li>

                <li
                    v-if="visiblePages[visiblePages.length - 1] < totalPages"
                    @click="changePage(totalPages)"
                    :class="{ 'cursor-pointer': currentPage !== totalPages }"
                    class="w-8 h-8 flex justify-center items-center"
                >
                    <span>{{ totalPages }}</span>
                </li>

                <li @click="changePage('next')" class="cursor-pointer w-fit h-8 flex justify-center items-center">
                    <span class="mx-1">Next</span>
                    <span>&raquo;</span>
                </li>
            </ul>
            <div>
                <label for="itemsPerPage" class="mr-2">Result per page:</label>
                <select
                    v-model="itemsPerPage"
                    @change="handleItemsPerPageChange"
                    id="itemsPerPage"
                    class=" rounded-md"
                >
                    <option
                        v-for="option in perPageOptions"
                        :key="option"
                        :value="option"
                        class="py-2"
                    >
                        {{ option }}
                    </option>
                </select>
            </div>
    </div>
</template>

<script>
export default {
    props: {
        currentPage: {
            type: Number,
            required: true,
        },
        totalPages: {
            type: Number,
            required: true,
        },
        visiblePageCount: {
            type: Number,
            default: 2, // Number of visible page buttons
        },
        itemsPerPage: {
            type: Number,
            required: true,
        },
        perPageOptions: {
            type: Array,
            default: () => [5, 10, 20], // Default per page options
        },
    },
    computed: {
        visiblePages() {
            const startPage = Math.max(
                1,
                this.currentPage - Math.floor(this.visiblePageCount / 2)
            );
            const endPage = Math.min(
                this.totalPages,
                startPage + this.visiblePageCount - 1
            );

            // Generate an array of visible page numbers
            return Array.from(
                { length: endPage - startPage + 1 },
                (_, i) => startPage + i
            );
        },
    },
    methods: {
        changePage(page) {
            if (page === "prev" && this.currentPage > 1) {
                this.$emit("page-change", this.currentPage - 1);
            } else if (page === "next" && this.currentPage < this.totalPages) {
                this.$emit("page-change", this.currentPage + 1);
            } else if (typeof page === "number") {
                this.$emit("page-change", page);
            }
        },
        handleItemsPerPageChange() {
            this.$emit("items-per-page-change", this.itemsPerPage);
        },
    },
};
</script>
<style lang="scss" scoped>
.ellipsis {
    margin-left: 0.5rem /* 8px */;
    margin-right: 0.5rem /* 8px */;
}
.pagination {
    margin-top: 20px;
}

ul {
    display: flex;
}

li {
    margin-left: 0.25rem /* 4px */;
    margin-right: 0.25rem /* 4px */;
    padding: 0.5rem /* 8px */;
    border-width: 1px;
    border-radius: 0.25rem /* 4px */;

    &:hover {
        background-color: rgb(229 231 235);
    }

    &.bg-blue-500 {
        background-color: rgb(2 29 165);
        color: rgb(255 255 255);
    }
}
</style>
