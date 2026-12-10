<template>
    <div class="mt-2">
        <div v-for="item in getReports" :key="item.id">
            <div class="border-b-2 border-gray-200 pb-2">
                <h2 class="lg:text-lg font-medium text-black">
                    {{ item.name }}
                </h2>
            </div>
            <div class="grid sm:grid-cols-6 gap-10 my-3.5">
                <div
                    v-for="report in item.reports"
                    :key="report.id"
                    class="flex justify-between sm:col-span-3 p-1 group"
                >
                    <div class="">
                        <div class="flex gap-2">
                            <span
                                class="material-icons-outlined text-5xl transform transition-all hover:scale-125 text-black-400"
                            >
                                {{ report.icon }}
                            </span>
                            <div class="ltr:ml-2 rtl:mr-2">
                                <h2 class="mb-1">
                                    <span
                                        class="to-black group-hover:bg-full-2 bg-no-repeat bg-0-2 bg-0-full bg-gradient-to-b from-transparent transition-backgroundSize"
                                    >
                                    <router-link :to="`/common/erp-reports/${report.id}`">
                                        {{ report.name }}
                                    </router-link>

                                    </span>
                                </h2>
                                <span class="text-black-400 text-sm">
                                    {{ report.description }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div
                        class="flex items-start ltr:space-x-2 rtl:space-x-reverse"
                    >
                        <span
                            id="reports-pin-12"
                            wire:click="changeStatus('12')"
                            class="text-lg transform rotate-45 transition-all material-icons-outlined hover:scale-125"
                            >push_pin
                        </span>
                        <div class="relative">
                            <button
                                type="button"
                                data-dropdown-toggle="widget-0-12"
                                override="class"
                                class="flex"
                            >
                                <span
                                    class="w-8 h-8 flex items-center justify-center px-2 py-2 rtl:mr-4 hover:bg-gray-100 rounded-xl text-purple text-sm font-medium leading-6"
                                    ><span class="material-icons"
                                        >more_vert</span
                                    ></span
                                >
                            </button>
                            <div
                                id="widget-0-12"
                                class="absolute right-0 mt-3 py-2 bg-white rounded-md border border-gray-200 shadow-xl z-20 hidden"
                                style="left: auto; min-width: 10rem"
                            >
                                <a
                                    href="http://accounting-2.test/1/common/reports/12/edit"
                                    class="w-full flex items-center text-purple px-2 h-9 leading-9 whitespace-nowrap"
                                    ><span
                                        class="w-full h-full flex items-center rounded-md px-2 text-sm font-normal hover:bg-lilac-100"
                                    >
                                        Edit
                                    </span></a
                                >
                                <a
                                    href="http://accounting-2.test/1/common/reports/12/duplicate"
                                    class="w-full flex items-center text-purple px-2 h-9 leading-9 whitespace-nowrap"
                                    ><span
                                        class="w-full h-full flex items-center rounded-md px-2 text-sm font-normal hover:bg-lilac-100"
                                    >
                                        Duplicate
                                    </span></a
                                >
                                <button
                                    type="button"
                                    class="w-full flex items-center text-purple px-2 h-9 leading-9 whitespace-nowrap"
                                >
                                    <span
                                        class="w-full h-full flex items-center rounded-md px-2 text-sm hover:bg-lilac-100"
                                    >
                                        Delete
                                    </span>
                                    <input
                                        type="hidden"
                                        name="delete-reports-12"
                                        id="delete-reports-12"
                                        value=""
                                        placeholder="Enter "
                                        required="required"
                                        data-field="delete"
                                        data-action="http://accounting-2.test/1/common/reports/12"
                                        data-title="Delete Report"
                                        data-message="Confirm delete <strong>Journal Entries</strong> report?"
                                        data-cancel="Cancel"
                                        data-delete="Delete"
                                    />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
export default {
    name: "App",
    methods: {
        ...mapActions(["fetchReports"]),
    },
    created() {
        this.fetchReports();
    },
    computed: {
        ...mapGetters(["getReports"]),
    },
    
};
</script>
