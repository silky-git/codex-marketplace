<template>
    <div class="relative">
        <button class="flex items-center justify-between px-5 py-2 h-10 bg-white w-full border border-gray-200 rounded-xl"
            @click="isOptionsExpanded = !isOptionsExpanded" @blur="isOptionsExpanded = false">
            <span class="text-sm mx-1 text-ellipsis overflow-hidden whitespace-nowrap w-20">{{ currentOption.name ?
                currentOption.name : label }}</span>
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"
                class="h-4 w-4 transform transition-transform duration-200 ease-in-out mx-1"
                :class="isOptionsExpanded ? 'rotate-180' : 'rotate-0'">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <transition enter-active-class="transform transition duration-500 ease-custom"
            enter-class="-translate-y-1/2 scale-y-0 opacity-0" enter-to-class="translate-y-0 scale-y-100 opacity-100"
            leave-active-class="transform transition duration-300 ease-custom"
            leave-class="translate-y-0 scale-y-100 opacity-100" leave-to-class="-translate-y-1/2 scale-y-0 opacity-0">
            <ul v-show="isOptionsExpanded"
                class="absolute left-0 top-10 mb-4 bg-white divide-y rounded-lg shadow-lg overflow-hidden w-full z-40 max-h-60 overflow-y-scroll">
                <li class="px-3 py-2 transition-colors duration-300 hover:bg-gray-200 text-xs"
                    @mousedown.prevent="setOption({ name: 'All', id: null })">
                    All
                </li>
                <li v-for="(option, index) in options" :key="index"
                    class="px-3 py-2 transition-colors duration-300 hover:bg-gray-200 text-xs"
                    @mousedown.prevent="setOption(option)">
                    {{ option.name }}
                </li>
            </ul>
        </transition>
    </div>
</template>

<script>
export default {
    name: "Dropdown",

    props: {
        label: {
            type: String,
            default: "",
        },
        options: {
            type: Array,
            default() {
                return []
            }
        },
        default_option: {
            type: Object,
            default() {
                return {}
            }
        }
    },
    data() {
        return {
            isOptionsExpanded: false,
            currentOption: this.default_option,
        };
    },
    watch: {
        default_option: {
            immediate: true,
            handler(value) {
                this.currentOption = value;
            }
        }
    },
    mounted() {
        this.currentOption = this.default_option;
    },

    methods: {
        setOption(option) {
            this.currentOption = option;
            this.isOptionsExpanded = false;
            this.$emit("changeFilter", option.id);
        },
    },
};
</script>

<style lang="scss" scoped>
.ease-custom {
    transition-timing-function: cubic-bezier(0.61, -0.53, 0.43, 1.43);
}
</style>
