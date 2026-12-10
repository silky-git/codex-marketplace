<template>
    <div>
        <div class="flex flex-col w-48 h-screen p-3 duration-300 side shadow">
            <div class="space-y-3">
                <div class="grid grid-cols-1">
                    <div class="py-2">
                        <img class="mx-auto w-32" src="public/img/Silky_Systems_Logo_Original.png" alt="" />
                    </div>
                    <div @click.prevent="page = 'profile'">
                        <router-link to="/kpi/profile">
                                <div class="flex items-center gap-2.5 p-3 mb-3.5 rounded-xl"
                                style="background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .12);">
                                <!-- <img
                                class="rounded"
                                src="public/img/user_kpi.png"
                                alt=""
                            /> -->
                                <div class="flex flex-col gap-1 px-8">
                                    <span class="text-white text-xs">{{ user_name }}</span>
                                    <span class="text-white text-xs">Admin</span>
                                    <span class="text-schemeSecondary-green text-xs">online</span>
                                </div>
                            </div>
                        </router-link>
                    </div>


                </div>

                <div class="flex-1">
                    <ul class="pt-2 pb-4 space-y-1 text-sm">
                        <li @click.prevent="page = 'Dashboard'" :class="[
                            page == 'Dashboard'
                                ? 'custom-gradient-class'
                                : '',
                        ]" class="rounded-md cursor-pointer hover:bg-white/10 hover:border hover:border-white/20 hover:rounded-xl">
                            <router-link to="/kpi/dashboard">
                                <div class="flex items-center p-2 space-x-3 rounded-xl">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-6 h-6 text-white">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z">
                                        </path>
                                    </svg>

                                    <span class="text-white">Dashboard</span>
                                </div>
                            </router-link>
                        </li>
                        <li @click.prevent="page = 'Tenants'" :class="[
                            page == 'Tenants'
                                ? ' custom-gradient-class'
                                : '',
                        ]" class="rounded-md cursor-pointer hover:bg-white/10 hover:border hover:border-white/20 hover:rounded-xl">
                            <router-link to="/kpi/tenants">
                                <div class="flex items-center p-2 space-x-3 rounded-xl">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-6 h-6 text-white">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z">
                                        </path>
                                    </svg>

                                    <span class="text-white">Tenants</span>
                                </div>
                            </router-link>
                        </li>
                        <li @click.prevent="page = 'Registers'" :class="[
                            page == 'Registers'
                                ? ' custom-gradient-class'
                                : '',
                        ]" class="rounded-md cursor-pointer hover:bg-white/10 hover:border hover:border-white/20 hover:rounded-xl">
                            <router-link to="/kpi/registers">
                                <div class="flex items-center p-2 space-x-3 rounded-xl">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="1.5"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z">
                                        </path>
                                    </svg>
                                    <span class="text-white">Registers</span>
                                </div>
                            </router-link>
                        </li>
                        <li @click.prevent="page = 'Inventory'" :class="[
                            page == 'Inventory'
                                ? ' custom-gradient-class'
                                : '',
                        ]" class="rounded-md cursor-pointer hover:bg-white/10 hover:border hover:border-white/20 hover:rounded-xl">
                            <router-link to="/kpi/inventory">
                                <div class="flex items-center p-2 space-x-3 rounded-xl">

                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="1.5"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z">
                                        </path>
                                    </svg>
                                    <span class="text-white">Inventory</span>
                                </div>
                            </router-link>
                        </li>

                        <li @click.prevent="page = 'Items'" :class="[
                            page == 'Items'
                                ? ' custom-gradient-class'
                                : '',
                        ]" class="rounded-md cursor-pointer hover:bg-white/10 hover:border hover:border-white/20 hover:rounded-xl">
                            <router-link to="/kpi/Items">
                                <div class="flex items-center p-2 space-x-3 rounded-xl">

                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="1.5"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z">
                                        </path>
                                    </svg>

                                    <span class="text-white">Items</span>
                                </div>
                            </router-link>
                        </li>
                        <li v-if="isAdmin" @click.prevent="page = 'Users'" :class="[
                            page == 'Users'
                                ? ' custom-gradient-class'
                                : '',
                        ]" class="rounded-md cursor-pointer hover:bg-white/10 hover:border hover:border-white/20 hover:rounded-xl">
                            <router-link to="/kpi/users">
                                <div class="flex items-center p-2 space-x-3 rounded-xl">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="1.5"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path id="secondary"
                                            d="M9,15h6a5,5,0,0,1,5,5v0a1,1,0,0,1-1,1H5a1,1,0,0,1-1-1v0a5,5,0,0,1,5-5Z"
                                            style="fill: none; stroke: rgb(255,255,255); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;">
                                        </path>
                                        <circle id="primary" cx="12" cy="7" r="4"
                                            style="fill: none; stroke: rgb(255,255,255); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;">
                                        </circle>
                                    </svg>
                                    <span class="text-white">Users</span>
                                </div>
                            </router-link>
                        </li>
                        </li>
                        </li>
                        <li @click.prevent="page = 'Settings'" :class="[
                            page == 'Settings'
                                ? ' custom-gradient-class'
                                : '',
                        ]" class="rounded-md cursor-pointer hover:bg-white/10 hover:border hover:border-white/20 hover:rounded-xl">
                            <router-link to="/kpi/settings">
                                <div class="flex items-center p-2 space-x-3 rounded-xl">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="1.5"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span class="text-white">Settings</span>
                                </div>
                            </router-link>
                        </li>

                        <li @click.prevent="page = 'Subscriptions'" :class="[
                            page == 'Subscriptions'
                                ? ' custom-gradient-class'
                                : '',
                        ]" class="rounded-md cursor-pointer hover:bg-white/10 hover:border hover:border-white/20 hover:rounded-xl">
                            <router-link to="/kpi/subscriptions">
                                <div class="flex items-center p-2 space-x-3 rounded-xl">
                                    <svg id='Subscription_24' width='24' height='24' viewBox='0 0 24 24' class="w-6 h-6 text-white" xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink'><rect width='24' height='24' stroke='none' fill='#000000' opacity='0'/>
                                    <g transform="matrix(0.4 0 0 0.4 12 12)" >
                                    <path style="stroke: none; stroke-width: 1; stroke-dasharray: none; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 1;" transform=" translate(-25, -25.5)" d="M 0.00390625 3 L 0.00390625 35 L 2 35 L 2 5 L 45 5 L 45 3 Z M 4 7 L 4.042969 38.957031 L 30.050781 39 C 30.554688 44.035156 34.835938 48 40 48 C 45.5 48 50 43.5 50 38 C 50 35.765625 49.25 33.707031 48 32.035156 L 48 7 Z M 6 9 L 46 9 L 46 11.34375 C 44.964844 12.246094 30.3125 25.019531 29.042969 26.125 C 27.921875 27.101563 26.78125 27.296875 26.175781 27.296875 C 25.570313 27.296875 24.433594 27.097656 23.3125 26.125 C 22.007813 24.988281 6.453125 11.433594 6.003906 11.042969 Z M 6.007813 13.699219 C 7.710938 15.179688 12.722656 19.550781 17.273438 23.515625 L 6.03125 32.40625 Z M 46 13.996094 L 46 30.027344 C 44.324219 28.761719 42.25 28 40 28 C 34.835938 28 30.554688 31.964844 30.050781 37 L 6.039063 36.960938 L 6.039063 34.953125 L 18.808594 24.851563 C 19.84375 25.757813 21.757813 27.421875 22 27.632813 C 23.523438 28.960938 25.140625 29.296875 26.175781 29.296875 C 27.210938 29.296875 28.828125 28.960938 30.355469 27.632813 C 31.539063 26.601563 43.179688 16.453125 46 13.996094 Z M 40 30 C 44.398438 30 48 33.601563 48 38 C 48 42.398438 44.398438 46 40 46 C 35.601563 46 32 42.398438 32 38 C 32 33.601563 35.601563 30 40 30 Z M 40.046875 32 C 39.761719 32 39.335938 32.140625 39.195313 32.421875 C 39.054688 32.566406 38.984375 32.777344 38.984375 33.058594 L 38.984375 37.019531 L 35.023438 37.019531 C 34.742188 37.019531 34.386719 37.089844 34.246094 37.375 L 34.175781 37.445313 C 33.894531 37.871094 33.960938 38.507813 34.457031 38.859375 C 34.597656 39 34.8125 39.070313 35.09375 39.070313 L 39.054688 39.070313 L 39.054688 43.03125 C 39.054688 43.597656 39.480469 44.019531 40.046875 44.019531 C 40.609375 44.019531 41.03125 43.597656 41.03125 43.03125 L 41.03125 39.070313 L 44.996094 39.070313 C 45.558594 39.070313 45.984375 38.644531 45.984375 38.078125 C 45.984375 37.515625 45.558594 37.09375 44.996094 37.09375 L 40.964844 37.019531 L 40.964844 33.0625 C 40.964844 32.496094 40.539063 32.070313 40.046875 32 Z" stroke-linecap="round" />
                                    </g>
                                    </svg>
                                    <span class="text-white">Subscriptions</span>
                                </div>
                            </router-link>
                        </li>
                    </ul>
                        <div class="fixed bottom-0 w-full pb-3 ">
                        <div class="rounded-md cursor-pointer ">
                            <button
                        @click="logout()"
                        class="flex items-center justify-center w-40 p-2 space-x-3 rounded-xl text-white transition-colors
                            hover:![background:rgba(255,255,255,.20)] hover:![border-color:rgba(255,255,255,.30)]"
                            style="background: rgba(255, 255, 255, .10); border: 1px solid rgba(255, 255, 255, .14);">
                                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9">
                                    </path>
                                </svg>
                                <span class="text-sm">Logout</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";

export default {
    name: "Accounting2SideBar",
    props: {
        isOpen: {
            type: Boolean,
            default: false,
        },
    },
    data() {
        return {
            page: "",
            user_name: document.querySelector("meta[name='user']").getAttribute('content'),
            pages: ["Dashboard", "Tenants", "Registers", "Inventory", "Items","Subscriptions"],
        };
    },

    created() {
        this.getCurrentURL();
    },

    computed: {
        ...mapGetters("Common", ["isAdmin"]),
    },

    methods: {
        getCurrentURL() {
            this.pageURL = window.location.href;
            if (this.pageURL.includes("dashboard")) {
                this.page = "Dashboard";
            } else if (this.pageURL.includes("Tenants")) {
                this.page = "Tenants";
            } else if (this.pageURL.includes("registers")) {
                this.page = "Registers";
            } else if (this.pageURL.includes("Inventory")) {
                this.page = "Inventory";
            } else if (this.pageURL.includes("Items")) {
                this.page = "Items";
            }
        },
        logout() {
            axios.post(url + '/kpi/logout')
                .then(response => {
                    // handle successful logout
                    if (response.status) window.location.replace(url + "/kpi/login");
                })
                .catch(error => {
                    // handle error
                });
        }
    },
};
</script>

<style lang="scss" scoped>
.side {
    position: fixed;
    top: 0;
    background: linear-gradient(180deg, #2330a8 0%, #141b63 60%, #11174f 100%);

      }

      .custom-gradient-class {
    background: linear-gradient(90deg, #2dd4bf47, #2dd4bf1a) !important;
    border: 1px solid !important;
    border-color: #2dd4bf59 !important;
    box-shadow: 0 2px 8px #2dd4bf26 !important;
    border-radius:  12px !important;
        }
</style>
