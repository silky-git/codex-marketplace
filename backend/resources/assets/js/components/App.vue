<template>
    <div class="flex h-screen">
        <div class="w-52" id="sidebar">
            <SideBar :isOpen="isOpen" />
        </div>
        <div v-if="is_loading" class="p-4 ml-2 w-full overflow-x-hidden">
            <Loading  />
        </div>
        <div v-else class="p-4 ml-2 w-full overflow-x-hidden content-bg" style="background-color: #EEF0F4;">
            <transition name="fade" mode="out-in">
                <router-view
                    :categories="business_categoriesList"
                    :topCategories="business_topCategoriesList"
                    :locations="locationsList"
                    :Tenants="tenantsList"
                    :Shows="Shows"
                    :defaultOptions="default_optionsList"
                    :showPendingSubscriptionsDays="pendingDaysSubscription"
                ></router-view>
            </transition>
        </div>
    </div>
</template>
<script>
import SideBar from "./layout/sideBar.vue";
import Loading from "./components/LoadingComponent.vue";
import { mapGetters, mapActions } from "vuex";
export default {
    components: {
        SideBar,
        Loading,
    },
    data() {
        return {
            url: url,
            isOpen: false,
            is_loading: true,
            Shows: [
                { name: "Show 1", id: 1 },
                { name: "Show 2", id: 2 },
                { name: "Show 3", id: 3 },
                { name: "Show 4", id: 4 },
                { name: "Show 5", id: 5 },
                { name: "Show 6", id: 6 },
            ],
        };
    },

    mounted() {},
    computed: {
        ...mapGetters("Common", [
            "tenantsList",
            "business_categoriesList",
            "locationsList",
            "business_topCategoriesList",
            "default_optionsList",
            'pendingDaysSubscription',
        ]),
    },
    methods: {
        ...mapActions("Common", ["fetchCommonFilters"]),
    },
    created() {
        this.is_loading = true;
        this.fetchCommonFilters(this.url).then(() => (this.is_loading = false));
    },

    watch: {},
};
</script>
<style lang="scss">
.fade-enter {
    transform: translateY(-70px);
    opacity: 0;
}
.fade-enter-active,
.fade-leave-activ {
    transition: all 0.8s ease;
}
.fade-leave {
    transform: translateY(70px);
    opacity: 0;
}
.slide-fade-enter {
    transform: translateX(10px);
    opacity: 0;
}
.slide-fade-enter-active,
.slide-fade-leave-activ {
    transition: all 0.8s ease;
}
.slide-fade-leave {
    transform: translateX(-10px);
    opacity: 0;
}
.slide-fade-move {
    transition: transform 0.5 ease-in;
}

.dataTables_wrapper select,
.dataTables_wrapper .dataTables_filter input {
    color: #4a5568;
    /*text-gray-700*/
    padding-left: 1rem;
    /*pl-4*/
    padding-right: 1rem;
    /*pl-4*/
    padding-top: 0.5rem;
    /*pl-2*/
    padding-bottom: 0.5rem;
    /*pl-2*/
    line-height: 1.25;
    /*leading-tight*/
    border-width: 2px;
    /*border-2*/
    border-radius: 0.25rem;
    border-color: #edf2f7;
    /*border-gray-200*/
    background-color: #edf2f7;
    /*bg-gray-200*/
}

/*Row Hover*/
table.dataTable.hover tbody tr:hover,
table.dataTable.display tbody tr:hover {
    background-color: #ebf4ff;
    /*bg-indigo-100*/
}

/*Pagination Buttons*/
.dataTables_wrapper .dataTables_paginate .paginate_button {
    font-weight: 700;
    /*font-bold*/
    border-radius: 0.25rem;
    /*rounded*/
    border: 1px solid transparent;
    /*border border-transparent*/
}

/*Pagination Buttons - Current selected */
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    color: #fff !important;
    /*text-white*/
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    /*shadow*/
    font-weight: 700;
    /*font-bold*/
    border-radius: 0.25rem;
    /*rounded*/
    background: #667eea !important;
    /*bg-indigo-500*/
    border: 1px solid transparent;
    /*border border-transparent*/
}

/*Pagination Buttons - Hover */
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    color: #fff !important;
    /*text-white*/
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    /*shadow*/
    font-weight: 700;
    /*font-bold*/
    border-radius: 0.25rem;
    /*rounded*/
    background: #667eea !important;
    /*bg-indigo-500*/
    border: 1px solid transparent;
    /*border border-transparent*/
}

/*Add padding to bottom border */
table.dataTable.no-footer {
    border-bottom: 1px solid #e2e8f0;
    /*border-b-1 border-gray-300*/
    margin-top: 0.75em;
    margin-bottom: 0.75em;
}

/*Change colour of responsive icon*/
table.dataTable.dtr-inline.collapsed > tbody > tr > td:first-child:before,
table.dataTable.dtr-inline.collapsed > tbody > tr > th:first-child:before {
    background-color: #667eea !important;
    /*bg-indigo-500*/
}

@media print {
    #sidebar {
        display: none;
    }
    #filter {
        display: none;
    }
    table {
        width: 100%;
        table-layout: fixed;
    }
}

.content-bg {
    background: radial-gradient(1100px 700px at 10% 0%, #0ec1911a, transparent 55%),
                radial-gradient(900px 600px at 90% 10%, #021da514, transparent 55%),
                #E9F3F3;
}
</style>
