<template>
    <div class="relative">
        <button class="flex items-center justify-between px-5 py-2 h-10 bg-white w-full border border-gray-200 rounded-xl"
            @click="isOptionsExpanded = !isOptionsExpanded">
            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true"
                class="h-4 w-4 transform transition-transform rot duration-200 ease-in-out mx-1 text-schemeSecondary-green"
                :class="isOptionsExpanded ? '-rotate-12' : 'rotate-0'">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                </path>
            </svg>
            <span class="mx-1 text-sm"> Time </span>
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
            <ul v-show="isOptionsExpanded" @blur="isOptionsExpanded = false"
                class="absolute left-0 top-10 mb-4 bg-white divide-y rounded-lg shadow-lg overflow-hidden w-60 z-40">
                <li class="px-3 py-2 gap-2 grid grid-cols-2">
                    <div class="flex flex-col">
                        <div class="font-semibold my-1">From</div>
                        <input type="time" v-model="from" class="rounded-lg" />
                    </div>
                    <div class="flex flex-col">
                        <div class="font-semibold my-1">To</div>
                        <input type="time" v-model="to" class="rounded-lg" />
                    </div>
                    <div class="col-span-2 flex justify-end gap-2 items-end my-2">
                        <span @mousedown.prevent="(from = '00:00', to = '23:59'); setOption()"
                            class="px-4 py-2 border border-schemePrimary-blue text-schemePrimary-blue rounded-lg cursor-pointer">Reset</span>
                        <span @mousedown.prevent="setOption()"
                            class="px-4 py-2 bg-schemePrimary-blue text-white rounded-lg cursor-pointer">Apply</span>
                    </div>
                </li>
            </ul>
        </transition>
    </div>
</template>

<script>
export default {
    name: "TimeRange",
    props: ['default_option'],
    data() {
        return {
            isOptionsExpanded: false,
            from: null,
            to: null,
        };
    },
    watch: {
        default_option: {
            immediate: true,
            handler(value) {
                if (value != 'undefined') {
                    this.from = value.from;
                    this.to = value.to;
                }

            }
        }
    },
    mounted() { },

    methods: {
        setOption() {

            this.isOptionsExpanded = false;
            this.$emit("changeFilter", this.from, this.to);
        },
    },
};
</script>

<style lang="scss" scoped>
.ease-custom {
    transition-timing-function: cubic-bezier(0.61, -0.53, 0.43, 1.43);
}
</style>
