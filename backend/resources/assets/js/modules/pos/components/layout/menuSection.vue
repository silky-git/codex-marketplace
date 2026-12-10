<template>
    <aside
        class="flex flex-col bg-white h-screen scrollbar overflow-y-scroll overflow-x-hidden w-max p-2 space-y-3 dark:bg-schemePrimary-black dark:text-white"
    >
        <!-- Title -->
        <div class="inline-flex justify-center w-44 md:w-28">
            <img
                src="public/img/ss_logo_silkysys.png"
                class="h-20 w-20 m-auto"
                alt="silky systems"
            />
        </div>
        <!-- Title Ends -->
        <!-- <div class="p-2">
            <p>{{ formattedTime }}</p>
        </div> -->
        <!-- menu -->
        <div class="flex flex-col justify-between h-full">
            <div class="space-y-3 flex flex-col" >
                <div
                    class="flex items-center rounded hover-button py-2 cursor-pointer"
                    :class="[
                        scanMode || ordersScreen || productsManagementScreen
                            ? ''
                            : 'mode',
                    ]"
                    v-show="checkPermissions('ReadPosMain')"
                    @click="$emit('goToMenu'); $emit('unselectTable');"
                >
                    <span class="flex items-center justify-center w-1/4 px-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor"
                            class="bi bi-border-all w-5 h-5 text-schemePrimary-blue dark:text-white"
                            viewBox="0 0 16 16"
                            id="IconChangeColor"
                        >
                            <path
                                d="M0 0h16v16H0V0zm1 1v6.5h6.5V1H1zm7.5 0v6.5H15V1H8.5zM15 8.5H8.5V15H15V8.5zM7.5 15V8.5H1V15h6.5z"
                                id="mainIconPathAttribute"
                            ></path>
                        </svg>
                    </span>
                    <span
                        class="px-1 text-schemePrimary-blue dark:text-white flex items-center w-3/4 text-xs"
                    >
                        {{ translations.Products_menu ? translations.Products_menu : "Menu View" }}
                    </span>
                </div>
                <div
                    class="flex items-center justify-center rounded hover-button py-2 cursor-pointer"
                    v-if="topcategory == 'F&B'"
                    v-show="checkPermissions('ReadPosTable')"
                    @click="$emit('unselectTable'); $emit('openTablesSection', true, true); "
                >
                    <span class="flex items-center justify-center w-1/4 px-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5 text-schemePrimary-blue dark:text-white"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <path
                                d="M13 10.975C15.5493 10.8917 17.6867 10.5167 19.412 9.85C21.1373 9.18333 22 8.4 22 7.5C22.0007 6.53333 21.03 5.70833 19.088 5.025C17.146 4.34167 14.7833 4 12 4C9.23333 4 6.875 4.34167 4.925 5.025C2.975 5.70833 2 6.53333 2 7.5L13 10.975ZM13 10.975V14.5V15H13.5L13 10.975ZM6.73852 19.5L7.96424 16.4357L7.96425 16.4357L7.96562 16.4322C8.0796 16.1409 8.25768 15.9184 8.50502 15.7512C8.75237 15.584 9.02884 15.4995 9.3492 15.5H9.35H11H11.5V15V10.975V10.4911L11.0163 10.4753C8.50272 10.3931 6.42449 10.024 4.76721 9.38361C3.93223 9.06097 3.34917 8.72553 2.98244 8.3924C2.6231 8.06597 2.4998 7.77057 2.5 7.50037V7.5C2.5 7.20756 2.64058 6.88795 3.05422 6.53794C3.47525 6.18169 4.14182 5.82926 5.09036 5.49687C6.97262 4.83727 9.27177 4.5 12 4.5C14.7454 4.5 17.0484 4.83739 18.922 5.49665C19.8665 5.82897 20.5298 6.18123 20.9487 6.53723C21.36 6.88686 21.5002 7.20648 21.5 7.49966V7.5C21.5 7.77029 21.3765 8.06583 21.0169 8.39234C20.65 8.72551 20.0668 9.06097 19.2318 9.38361C17.5745 10.024 15.4966 10.3931 12.9837 10.4753L12.5 10.4911V10.975V15V15.5H13H14.65C14.9498 15.5 15.2255 15.5826 15.4879 15.7555C15.7432 15.9237 15.9224 16.1452 16.0342 16.4318L16.0342 16.4318L16.0358 16.4357L17.2615 19.5H16.3385L15.2642 16.8143L15.1385 16.5H14.8H9.2H8.86148L8.73576 16.8143L7.66148 19.5H6.73852ZM11 14.5V10.975L7.5 16.25C7.65 15.8667 7.89167 15.5623 8.225 15.337C8.55833 15.1117 8.93333 14.9993 9.35 15H10.5H11V14.5ZM19.9975 7.91922L20.6425 7.5L19.9975 7.08078C19.2498 6.59478 18.1244 6.22159 16.672 5.93449C15.2035 5.64422 13.6458 5.5 12 5.5C10.3542 5.5 8.79648 5.64422 7.32804 5.93449C5.87564 6.22159 4.7502 6.59478 4.00251 7.08078L3.35755 7.5L4.00251 7.91922C4.7502 8.40522 5.87564 8.77841 7.32804 9.06551C8.79648 9.35578 10.3542 9.5 12 9.5C13.6458 9.5 15.2035 9.35578 16.672 9.06551C18.1244 8.77841 19.2498 8.40522 19.9975 7.91922Z"
                                stroke="#021DA5"
                            />
                        </svg>
                    </span>
                    <span
                        class="px-1 text-schemePrimary-blue dark:text-white flex items-center w-3/4 text-xs whitespace-nowrap"
                    >
                        Tables View
                    </span>
                </div>
                <div
                    class="flex items-center justify-center rounded hover-button py-2 cursor-pointer"
                    :class="[scanMode ? 'mode' : '']"
                    @click="$emit('goToScanMode')"
                    v-show="checkPermissions('ReadPosScanMode')"
                >
                    <span class="flex items-center justify-center w-1/4 px-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor"
                            class="bi bi-upc-scan w-5 h-5 text-schemePrimary-blue dark:text-white"
                            viewBox="0 0 16 16"
                            id="IconChangeColor"
                        >
                            <path
                                d="M1.5 1a.5.5 0 0 0-.5.5v3a.5.5 0 0 1-1 0v-3A1.5 1.5 0 0 1 1.5 0h3a.5.5 0 0 1 0 1h-3zM11 .5a.5.5 0 0 1 .5-.5h3A1.5 1.5 0 0 1 16 1.5v3a.5.5 0 0 1-1 0v-3a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 1-.5-.5zM.5 11a.5.5 0 0 1 .5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 1 0 1h-3A1.5 1.5 0 0 1 0 14.5v-3a.5.5 0 0 1 .5-.5zm15 0a.5.5 0 0 1 .5.5v3a1.5 1.5 0 0 1-1.5 1.5h-3a.5.5 0 0 1 0-1h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 1 .5-.5zM3 4.5a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0v-7zm2 0a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0v-7zm2 0a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0v-7zm2 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-7zm3 0a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0v-7z"
                                id="mainIconPathAttribute"
                            ></path>
                        </svg>
                    </span>
                    <span
                        class="px-1 text-schemePrimary-blue dark:text-white flex items-center w-3/4 text-xs whitespace-nowrap"
                    >
                        {{
                            translations.Scanner_mode
                                ? translations.Scanner_mode
                                : "Scan Mode"
                        }}
                    </span>
                </div>
                <div
                    class="flex items-center rounded hover-button py-2 cursor-pointer"
                    :class="[ordersScreen ? 'mode' : '']"
                    @click="$emit('goToOrders')"
                    v-show="checkPermissions('ReadPosOrders')"

                >
                    <span class="flex items-center justify-center w-1/4 px-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 18 18"
                            class="bi bi-border-all w-4 h-4 text-schemePrimary-blue dark:text-white"
                        >
                            <g clip-path="url(#clip0_113_6703)">
                                <path
                                    d="M7.875 4.5V5.625H4.5V4.5H7.875ZM4.5 7.875V6.75H7.875V7.875H4.5ZM4.5 10.125V9H6.75V10.125H4.5ZM3.375 4.5V5.625H2.25V4.5H3.375ZM3.375 6.75V7.875H2.25V6.75H3.375ZM2.25 10.125V9H3.375V10.125H2.25ZM1.125 1.125V16.875H6.75V18H0V0H9.7998L14.625 4.8252V6.75H13.5V5.625H9V1.125H1.125ZM10.125 1.9248V4.5H12.7002L10.125 1.9248ZM15.75 9H18V18H7.875V9H10.125V7.875H11.25V9H14.625V7.875H15.75V9ZM16.875 16.875V12.375H9V16.875H16.875ZM16.875 11.25V10.125H9V11.25H16.875Z"
                                    fill="#021DA5"
                                />
                            </g>
                            <defs>
                                <clipPath id="clip0_113_6703">
                                    <rect width="16" height="16" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </span>
                    <span
                        class="px-1 text-schemePrimary-blue dark:text-white flex items-center w-3/4 text-xs whitespace-nowrap"
                    >
                        {{
                            translations.orders_View ? translations.orders_View : "Orders View"
                        }}
                    </span>
                </div>
                <div
                    class="flex items-center justify-center rounded hover-button py-2 cursor-pointer"
                    @click="$emit('openSuspendEvent')"
                    v-show="checkPermissions('ReadPosSuspend')"

                >
                    <span class="flex items-center justify-center w-1/4 px-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor"
                            class="bi bi-pause w-5 h-5 text-schemePrimary-blue dark:text-white"
                            viewBox="0 0 16 16"
                            id="IconChangeColor"
                        >
                            <path
                                d="M6 3.5a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-1 0V4a.5.5 0 0 1 .5-.5zm4 0a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-1 0V4a.5.5 0 0 1 .5-.5z"
                                id="mainIconPathAttribute"
                            ></path>
                        </svg>
                    </span>
                    <span
                        class="px-1 capitalize text-schemePrimary-blue dark:text-white flex items-center w-3/4 text-xs whitespace-nowrap"
                    >
                        {{
                            translations.suspends_Orders
                                ? translations.suspends_Orders
                                : "suspends"
                        }}
                    </span>
                </div>
                <div
                    class="flex items-center justify-center rounded hover-button py-2 cursor-pointer"
                    @click="$emit('openPriceInquiry')"
                    v-show="checkPermissions('ReadPosPriceInquiry')"

                >
                    <span class="flex items-center justify-center w-1/4 px-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor"
                            class="bi bi-tags w-5 h-5 text-schemePrimary-blue dark:text-white"
                            viewBox="0 0 16 16"
                            id="IconChangeColor"
                            transform="rotate(90)"
                        >
                            <path
                                d="M3 2v4.586l7 7L14.586 9l-7-7H3zM2 2a1 1 0 0 1 1-1h4.586a1 1 0 0 1 .707.293l7 7a1 1 0 0 1 0 1.414l-4.586 4.586a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 2 6.586V2z"
                                id="mainIconPathAttribute"
                            ></path>
                            <path
                                d="M5.5 5a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1zm0 1a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zM1 7.086a1 1 0 0 0 .293.707L8.75 15.25l-.043.043a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 0 7.586V3a1 1 0 0 1 1-1v5.086z"
                                id="mainIconPathAttribute"
                            ></path>
                        </svg>
                    </span>
                    <span
                        class="px-1 text-schemePrimary-blue dark:text-white flex items-center w-3/4 text-xs whitespace-nowrap"
                    >
                        {{
                            translations.Price_Inquiry
                                ? translations.Price_Inquiry
                                : "Price Inquiry"
                        }}
                    </span>
                </div>
                <div
                    class="flex items-center justify-center rounded hover-button py-2 cursor-pointer"
                    @click="$emit('openReturnEvent')"
                    v-show="checkPermissions('ReadPosApiReturnOrders')"

                >
                    <span class="flex items-center justify-center w-1/4 px-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="w-5 h-5 text-schemePrimary-blue dark:text-white"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4.266 16.06a8.923 8.923 0 0 0 3.915 3.978a8.706 8.706 0 0 0 5.471.832a8.796 8.796 0 0 0 4.887-2.64a9.067 9.067 0 0 0 2.388-5.079a9.137 9.137 0 0 0-1.044-5.53a8.904 8.904 0 0 0-4.068-3.815a8.7 8.7 0 0 0-5.5-.608c-1.85.401-3.367 1.313-4.62 2.755a7.62 7.62 0 0 0-1.22 1.781"
                            />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m8.931 7.813l-5.04.907L3 3.59"
                            />
                        </svg>
                    </span>
                    <span
                        class="px-1 text-schemePrimary-blue dark:text-white flex items-center w-3/4 text-xs whitespace-nowrap"
                    >
                        {{
                            translations.sell_returns.title
                                ? translations.sell_returns.title
                                : "sell returns"
                        }}
                    </span>
                </div>
                <div
                    class="flex items-center justify-center rounded hover-button py-2 cursor-pointer"
                    :class="[productsManagementScreen ? 'mode' : '']"
                    @click="$emit('openManageItem')"
                    v-show="checkPermissions('ReadPosManageItem')"

                >
                    <span class="flex items-center justify-center w-1/4 px-2">
                        <svg
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                            class="w-5 h-5 text-schemePrimary-blue dark:text-white"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"
                            ></path>
                        </svg>
                    </span>
                    <span
                        class="px-1 text-schemePrimary-blue dark:text-white flex items-center w-3/4 text-xs whitespace-nowrap"
                    >
                    {{
                            translations.items_View
                                ? translations.items_View
                                : "Items View"
                        }}

                    </span>
                </div>
                <div
                    class="flex items-center justify-center rounded hover-button py-2 cursor-pointer"
                    @click="$emit('openSupport')"
                    v-show="checkPermissions('ReadPosSupport')"
                >
                    <span class="flex items-center justify-center w-1/4 px-2">
                        <svg
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                            class="w-5 h-5 text-schemePrimary-blue dark:text-white"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M20.25 3.75v4.5m0-4.5h-4.5m4.5 0l-6 6m3 12c-8.284 0-15-6.716-15-15V4.5A2.25 2.25 0 014.5 2.25h1.372c.516 0 .966.351 1.091.852l1.106 4.423c.11.44-.054.902-.417 1.173l-1.293.97a1.062 1.062 0 00-.38 1.21 12.035 12.035 0 007.143 7.143c.441.162.928-.004 1.21-.38l.97-1.293a1.125 1.125 0 011.173-.417l4.423 1.106c.5.125.852.575.852 1.091V19.5a2.25 2.25 0 01-2.25 2.25h-2.25z"
                            ></path>
                        </svg>
                    </span>
                    <span
                        class="px-1 text-schemePrimary-blue dark:text-white flex items-center w-3/4 text-xs whitespace-nowrap"
                    >
                         Contact Us
                    </span>
                </div>
            </div>

            <div class="mb-6">
                <div
                    class="dark-mode-btn flex justify-center items-center my-3 rounded-lg shadow overflow-hidden"
                >
                    <span
                        class="px-4 py-2 w-full cursor-pointer"
                        :class="[
                            dark
                                ? 'dark:bg-black dark:text-white'
                                : 'bg-schemeSecondary-green text-white',
                        ]"
                        @click="toggleDarkMode(false)"
                    >
                        <svg
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            class="w-4 h-4"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"
                            ></path>
                        </svg>
                    </span>
                    <span
                        class="px-4 py-2 w-full cursor-pointer"
                        :class="[
                            dark ? 'bg-schemeSecondary-green text-white' : '',
                        ]"
                        @click="toggleDarkMode(true)"
                    >
                        <svg
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            class="w-4 h-4"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"
                            ></path>
                        </svg>
                    </span>
                </div>
                <div
                    class="flex items-center justify-center rounded py-2 cursor-pointer"
                    v-if="shift_periods_enabled"
                >
                    <!-- Shift remaining timer -->
                    <span class="flex items-center justify-center w-1/4 px-2">
                        {{ formattedTime }}
                    </span>
                </div>

                <div
                    class="flex items-center justify-center rounded py-2 bg-pos cursor-pointer"
                    @click="$emit('openShiftEvent')"
                >
                    <span class="flex items-center justify-center w-1/4 px-2">
                        <svg
                            fill="none"
                            stroke="currentColor"
                            class="w-5 h-5 text-schemePrimary-red"
                            stroke-width="1.5"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 18L18 6M6 6l12 12"
                            ></path>
                        </svg>
                    </span>

                    <span
                        class="px-1 flex items-center w-3/4 text-sm text-schemePrimary-red whitespace-nowrap"
                    >
                        {{
                            translations.close_shift.title
                                ? translations.close_shift.title
                                : "Close Shift"
                        }}
                    </span>
                </div>
            </div>
        </div>
    </aside>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
import Global from "../../mixins/global";

export default {
    mixins: [Global],
    props: {
        scanMode: {
            type: Boolean,
            default: false,
        },
        translations: {
            type: Object,
            default: function () {
                return {};
            },
        },
        shiftTimer: {
            type: Date,
            default: function () {
                return new Date();
            },
        },
        productsManagementScreen: {
            type: Boolean,
            default: false,
        },
        topcategory: {
            type: String,
            default: function () {
                return "";
            },
        },
        ordersScreen: {
            type: Boolean,
            default: false,
        },
    },
    components: {},
    computed: {
        ...mapGetters(["dark", "getShouldCloseRegister"]),
        formattedTime() {
            if (this.countdownTime === null) return "00:00:00";

            const hours = Math.floor(this.countdownTime / 3600);
            const minutes = Math.floor((this.countdownTime % 3600) / 60);
            const seconds = this.countdownTime % 60;

            return `${hours.toString().padStart(2, "0")}:${minutes
                .toString()
                .padStart(2, "0")}:${seconds.toString().padStart(2, "0")}`;
        },
    },
    mounted() {
        this.$store.dispatch("fetchShouldCloseRegister").then(() => {
            this.countdownTime = this.timeStringToSeconds(
                this.getShouldCloseRegister.time_left
            );
            this.shift_periods_enabled =
                this.getShouldCloseRegister.shift_periods_enabled;
            this.shouldClose = this.getShouldCloseRegister.status;

            this.$emit(
                "closeRegister",
                this.shouldClose,
                this.shift_periods_enabled
            );
        });
        // this.shiftTimerUpdate();

        // Start the countdown
        setInterval(this.updateCountdown, 1000);
    },
    watch: {},
    data() {
        return {
            timerValue: this.shiftTimer,
            shouldClose: false,
            shift_periods_enabled: false,
            countdownTime: null,
        };
    },
    methods: {
        ...mapActions(["fetchShouldCloseRegister"]),
        timeStringToSeconds(timeString) {
            const [hours, minutes, seconds] = timeString.split(":").map(Number);
            return hours * 3600 + minutes * 60 + seconds;
        },
        updateCountdown() {
            if (!this.shift_periods_enabled) {
                return;
            }
            if (this.countdownTime > 0) {
                this.countdownTime--;
            } else {
                // Countdown has reached 0, you can add any desired behavior here
                // For example, display a message or stop the countdown
                this.shouldClose = true;
                this.$emit(
                    "closeRegister",
                    this.shouldClose,
                    this.shift_periods_enabled
                );
            }
        },
        toggleDarkMode(value) {
            this.$store.commit("setDark", value);
        },

        // shiftTimerUpdate() {
        //     this.shouldClose = this.getShouldCloseRegister.status;
        //     this.shift_periods_enabled = this.getShouldCloseRegister.shift_periods_enabled;

        //     if (!this.shift_periods_enabled) {
        //         return;
        //     }
        //     const [hours, minutes, seconds] = this.getShouldCloseRegister.time_left.split(':')

        //     this.timerValue = new Date();
        //     this.timerValue.setHours(hours);
        //     this.timerValue.setMinutes(minutes);
        //     this.timerValue.setSeconds(seconds);

        //     let intervalId = setInterval(() => {
        //         this.timerValue = new Date(this.timerValue.getTime() - 1000);
        //         if ((this.timerValue.getHours() <= 0 && this.timerValue.getMinutes() <= 0 && this.timerValue.getSeconds() <= 0) || this.shouldClose) {
        //             clearInterval(intervalId);
        //             this.shouldClose = true;

        //             this.$emit('closeRegister', this.shouldClose);
        //         }
        //     }, 1000);
        // },
    },
};
</script>
<style>
.bg-pos {
    background-color: #f8f9fd;
}

.hover-button:hover {
    background-color: rgba(17, 227, 171, 0.1);
}

.mode {
    background-color: rgba(17, 227, 171, 0.1);
}
</style>
