<template>
    <div class="light:bg-pos dark:bg-black dark:text-white p-0">
        <div class="bg-white dark:bg-black rounded mb-1">
            <div ref="customerBox">
                <!-- Name Details -->
                <div
                    class="flex justify-between text-sm mb-1 lg:text-base uppercase font-bold text-schemePrimary-blue dark:text-white"
                    :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
                >
                    <span>{{ companyName }}</span>
                    <span>{{ userName }}</span>
                </div>
                <!-- Name Details Ends -->
                <!-- Select Customer -->
                <div class="w-full">
                    <div class="relative cursor-pointer w-full">
                        <span
                            class="absolute inset-y-0 flex items-center left-2 text-schemePrimary-blue"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="w-6 h-6"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"
                                />
                            </svg>
                        </span>
                        <button
                            type="button"
                            @click.prevent="$emit('openChangeCustomers')"
                            class="w-full p-2 pl-8 flex justify-between text-sm border border-gray-100 focus:ring-0 rounded shadow-sm disabled:bg-white cursor-pointer"
                        >
                            {{
                                customer.name
                                    ? customer.name
                                    : translations.walk_in_customer
                                      ? translations.walk_in_customer
                                      : "Walk-in Customer"
                            }}

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="w-6 h-6 my-auto mr-12"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M19.5 8.25l-7.5 7.5-7.5-7.5"
                                />
                            </svg>
                        </button>
                        <button
                            type="button"
                            @click="$emit('openAddCustomer')"
                            class="absolute inset-y-0 inline-flex items-center right-0 text-white p-3 bg-schemePrimary-blue rounded-tr-md rounded-br-md"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="w-6 h-6"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 6v12m6-6H6"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
                <!-- Select Customer Ends -->
            </div>
            <div v-if="topcategory == 'F&B'">
                <div class="flex justify-center gap-2 p-1">
                    <span
                        class="p-2 w-1/4 text-center text-sm rounded-lg cursor-pointer"
                        :class="[
                            order_type == 'eat_in'
                                ? 'text-white bg-schemePrimary-blue '
                                : 'bg-indigo-50 dark:bg-schemePrimary-blue',
                        ]"
                        @click="
                            order_type = 'eat_in';
                            $emit('openTablesSection', true, false);
                            matchHeight();
                        "
                    >
                        Eat in
                    </span>
                    <span
                        class="p-2 w-1/4 text-center text-sm rounded-lg cursor-pointer"
                        :class="[
                            order_type == 'pickup'
                                ? 'text-white bg-schemePrimary-blue '
                                : 'bg-indigo-50 dark:bg-schemePrimary-blue',
                        ]"
                        @click="
                            order_type = 'pickup';
                            $emit('openTablesSection', false, false);
                            matchHeight();
                        "
                    >
                        Pickup
                    </span>
                    <span
                        class="p-2 w-1/4 text-center text-sm rounded-lg cursor-pointer"
                        :class="[
                            order_type == 'delivery'
                                ? 'text-white bg-schemePrimary-blue '
                                : 'bg-indigo-50 dark:bg-schemePrimary-blue',
                        ]"
                        @click="
                            order_type = 'delivery';
                            $emit('openTablesSection', false, false);
                            matchHeight();
                        "
                    >
                        Delivery
                    </span>
                    <span
                        @click="
                            $emit('changeDiscount', 0);
                            applyDiscount();
                            $emit('clear_order');
                        "
                        class="p-2 w-1/4 text-center text-sm rounded-lg cursor-pointer text-red-500 bg-red-50"
                    >
                        Clear Order
                    </span>
                </div>
                <div class="p-2">
                    <div
                        v-if="order_type == 'eat_in'"
                        class="w-full flex justify-between"
                    >
                        <div
                            class="flex items-center justify-center rounded hover-button py-2 cursor-pointer"
                        >
                            <span class="flex items-center justify-center px-2">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="text-schemePrimary-blue dark:text-white"
                                    viewBox="0 0 24 24"
                                    width="16"
                                    height="16"
                                    fill="none"
                                >
                                    <path
                                        d="M13 10.975C15.5493 10.8917 17.6867 10.5167 19.412 9.85C21.1373 9.18333 22 8.4 22 7.5C22.0007 6.53333 21.03 5.70833 19.088 5.025C17.146 4.34167 14.7833 4 12 4C9.23333 4 6.875 4.34167 4.925 5.025C2.975 5.70833 2 6.53333 2 7.5L13 10.975ZM13 10.975V14.5V15H13.5L13 10.975ZM6.73852 19.5L7.96424 16.4357L7.96425 16.4357L7.96562 16.4322C8.0796 16.1409 8.25768 15.9184 8.50502 15.7512C8.75237 15.584 9.02884 15.4995 9.3492 15.5H9.35H11H11.5V15V10.975V10.4911L11.0163 10.4753C8.50272 10.3931 6.42449 10.024 4.76721 9.38361C3.93223 9.06097 3.34917 8.72553 2.98244 8.3924C2.6231 8.06597 2.4998 7.77057 2.5 7.50037V7.5C2.5 7.20756 2.64058 6.88795 3.05422 6.53794C3.47525 6.18169 4.14182 5.82926 5.09036 5.49687C6.97262 4.83727 9.27177 4.5 12 4.5C14.7454 4.5 17.0484 4.83739 18.922 5.49665C19.8665 5.82897 20.5298 6.18123 20.9487 6.53723C21.36 6.88686 21.5002 7.20648 21.5 7.49966V7.5C21.5 7.77029 21.3765 8.06583 21.0169 8.39234C20.65 8.72551 20.0668 9.06097 19.2318 9.38361C17.5745 10.024 15.4966 10.3931 12.9837 10.4753L12.5 10.4911V10.975V15V15.5H13H14.65C14.9498 15.5 15.2255 15.5826 15.4879 15.7555C15.7432 15.9237 15.9224 16.1452 16.0342 16.4318L16.0342 16.4318L16.0358 16.4357L17.2615 19.5H16.3385L15.2642 16.8143L15.1385 16.5H14.8H9.2H8.86148L8.73576 16.8143L7.66148 19.5H6.73852ZM11 14.5V10.975L7.5 16.25C7.65 15.8667 7.89167 15.5623 8.225 15.337C8.55833 15.1117 8.93333 14.9993 9.35 15H10.5H11V14.5ZM19.9975 7.91922L20.6425 7.5L19.9975 7.08078C19.2498 6.59478 18.1244 6.22159 16.672 5.93449C15.2035 5.64422 13.6458 5.5 12 5.5C10.3542 5.5 8.79648 5.64422 7.32804 5.93449C5.87564 6.22159 4.7502 6.59478 4.00251 7.08078L3.35755 7.5L4.00251 7.91922C4.7502 8.40522 5.87564 8.77841 7.32804 9.06551C8.79648 9.35578 10.3542 9.5 12 9.5C13.6458 9.5 15.2035 9.35578 16.672 9.06551C18.1244 8.77841 19.2498 8.40522 19.9975 7.91922Z"
                                        stroke="#021DA5"
                                    />
                                </svg>
                            </span>
                            <span
                                class="px-1 dark:text-white flex items-start text-sm whitespace-nowrap"
                            >
                                {{ tableNumber }}
                            </span>
                        </div>
                        <div
                            @click="
                                order_type = 'eat_in';
                                $emit('openTablesSection', true, false);
                                matchHeight();
                            "
                            class="text-schemePrimary-blue text-xs font-semibold cursor-pointer"
                        >
                            <span> All tables </span>
                        </div>
                    </div>
                    <input
                        v-if="order_type == 'pickup'"
                        v-model="pickup_time"
                        class="w-full block p-2.5 text-center text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-black rounded-lg border border-gray-300 focus:ring-schemePrimary-blue"
                        type="datetime-local"
                        id="pickup_input"
                        name="pickup_input"
                        @change="
                            $emit('select_order_type', {
                                order_type: order_type,
                                pickup_time: convertDateTime(pickup_time),
                            })
                        "
                    />
                    <textarea
                        v-if="order_type == 'delivery'"
                        id="delivery_address"
                        rows="3"
                        v-model="delivery_address"
                        @change="
                            $emit('select_order_type', {
                                order_type: order_type,
                                delivery_address: delivery_address,
                            })
                        "
                        class="block p-2 w-full text-sm text-gray-900 bg-gray-50 dark:bg-black dark:text-white border border-t-0 border-r-0 border-l-0 border-gray-300"
                        placeholder="
                        Delivery Address
                        "
                    ></textarea>
                </div>
            </div>
            <div
                class="flex flex-col justify-between h-full light:bg-pos dark:bg-black"
            >
                <!-- Orders List -->
                <div
                    class="rounded overflow-y-scroll text-center p-1 scrollbar space-y-4 bg-white dark:bg-black my-1"
                    ref="orderBox"
                    :style="{
                        height: `calc(100vh - ${filterSectionHeight}px)`,
                    }"
                    v-if="scanMode == false"
                >
                    <!-- Product Order Component -->
                    <OrderCard
                        v-for="(order, index) in orders"
                        :key="index"
                        :data="order"
                        :currency="currency"
                        @increaseOrder="increase"
                        @decreaseOrder="decrease"
                        @changeQuantityOrder="changeQuantity"
                        @removeOrder="remove"
                        :class="[currentlang == 'ar-SA' ? '' : '']"
                    />
                    <!-- Product Order Component Ends -->
                </div>
                <!-- Orders List Ends -->
                <!-- Totals defualt mode -->
                <div
                    v-if="scanMode == false"
                    ref="totalBox"
                    class="rounded p-4 md:mt-8 shadow grid bg-white dark:bg-black w-full h-fit mb-2 dark:text-white"
                    :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
                >
                    <div
                        class="flex justify-between text-base lg:text-lg w-full"
                    >
                        <span class="capitalize font-semibold">{{
                            translations.total_due
                                ? translations.total_due
                                : "total due"
                        }}</span>

                        <span
                            class="text-schemePrimary-blue dark:text-white font-semibold text-left"
                        >
                            <money
                                name="current_sub_total"
                                :value="currentSubTotal"
                                v-bind="{
                                    decimal: currency.decimal_mark,
                                    thousands: currency.thousands_separator,
                                    prefix: currency.symbol_first
                                        ? currency.symbol
                                        : '',
                                    suffix: !currency.symbol_first
                                        ? currency.symbol
                                        : '',
                                    precision: parseInt(currency.precision),
                                    masked: true,
                                }"
                                masked
                                disabled
                                class="p-0 disabled-money capitalize banking-price-text"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-left'
                                        : 'text-right',
                                ]"
                                style="height: unset; width: 120px"
                            ></money>
                        </span>
                    </div>
                    <!-- Start Discount componenet defualt mode -->
                    <div>
                        <span class="capitalize font-bold">{{
                            translations.apply
                                ? translations.apply
                                : "apply discount"
                        }}</span>
                    </div>
                    <div
                        class="relative w-full flex"
                        :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
                    >
                        <div class="w-2/6 py-1 text-sm flex items-center">
                            <div
                                class="w-full flex justify-between rounded-lg items-center"
                            >
                                <span
                                    class="p-1 w-1/2 text-center rounded-lg cursor-pointer"
                                    :class="[
                                        DiscountPercentage
                                            ? 'text-white bg-schemePrimary-blue'
                                            : 'bg-indigo-50 dark:bg-schemePrimary-blue',
                                    ]"
                                    @click="
                                        $emit('discountTypePercentage', true);
                                        $emit('changeDiscount', discount);
                                        applyDiscount();
                                    "
                                >
                                    %
                                </span>
                                <span
                                    @click="
                                        $emit('discountTypePercentage', false);
                                        $emit('changeDiscount', discount);
                                        applyDiscount();
                                    "
                                    class="p-1 w-1/2 text-center rounded-lg cursor-pointer"
                                    :class="[
                                        !DiscountPercentage
                                            ? 'text-white bg-schemePrimary-blue'
                                            : 'bg-indigo-50 dark:bg-schemePrimary-blue',
                                    ]"
                                >
                                    {{ this.currency.symbol }}
                                </span>
                            </div>
                        </div>
                        <div class="w-4/6 p-1">
                            <input
                                type="number"
                                v-model="discount"
                                class="w-full block p-2.5 text-center text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-black rounded-lg border border-gray-300 focus:ring-schemePrimary-blue"
                                :placeholder="
                                    translations.discount_amount
                                        ? translations.discount_amount
                                        : 'discount amount'
                                "
                                min="0"
                                oninput="
                                    if (!/^(\d*\.)?\d+$/.test(value)) value = ''; // Validate against regex
                                "
                                @input="
                                    $emit('changeDiscount', discount);
                                    applyDiscount();
                                "
                            />
                        </div>
                    </div>
                    <!-- End Discount componenet defualt mode-->
                    <div
                        class="flex justify-between w-full mb-1 text-sm lg:text-base"
                        :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
                    >
                        <span class="capitalize">{{
                            translations.discount
                                ? translations.discount
                                : "discount"
                        }}</span>
                        <span class="">
                            <money
                                name="current_discount"
                                :value="currentDiscount"
                                v-bind="{
                                    decimal: currency.decimal_mark,
                                    thousands: currency.thousands_separator,
                                    prefix: currency.symbol_first
                                        ? currency.symbol
                                        : '',
                                    suffix: !currency.symbol_first
                                        ? currency.symbol
                                        : '',
                                    precision: parseInt(currency.precision),
                                    masked: true,
                                }"
                                masked
                                disabled
                                class="p-0 disabled-money banking-price-text"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-left'
                                        : 'text-right',
                                ]"
                                style="height: unset; width: 120px"
                            ></money>
                        </span>
                    </div>

                    <div
                        class="flex justify-between w-full mb-1 text-sm lg:text-base"
                        :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
                    >
                        <span class="capitalize">{{
                            this.translations.tax
                                ? this.translations.tax
                                : "VAT"
                        }}</span>
                        <span class="">
                            <money
                                name="tax"
                                :value="this.currentTax"
                                v-bind="{
                                    decimal: currency.decimal_mark,
                                    thousands: currency.thousands_separator,
                                    prefix: currency.symbol_first
                                        ? currency.symbol
                                        : '',
                                    suffix: !currency.symbol_first
                                        ? currency.symbol
                                        : '',
                                    precision: parseInt(currency.precision),
                                    masked: true,
                                }"
                                masked
                                disabled
                                class="p-0 disabled-money banking-price-text"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-left'
                                        : 'text-right',
                                ]"
                                style="height: unset; width: 120px"
                            ></money>
                        </span>
                    </div>

                    <hr class="border-schemePrimary-blue w-full" />
                    <div
                        class="flex justify-between w-full text-base lg:text-xl text-schemePrimary-blue dark:text-white font-semibold"
                        :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
                    >
                        <span class="capitalize font-bold">{{
                            translations.total ? translations.total : "Total"
                        }}</span>
                        <span class="">
                            <money
                                name="current_grand_total"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-left'
                                        : 'text-right',
                                ]"
                                :value="currentGrandTotal"
                                v-bind="{
                                    decimal: currency.decimal_mark,
                                    thousands: currency.thousands_separator,
                                    prefix: currency.symbol_first
                                        ? currency.symbol
                                        : '',
                                    suffix: !currency.symbol_first
                                        ? currency.symbol
                                        : '',
                                    precision: parseInt(currency.precision),
                                    masked: true,
                                }"
                                masked
                                disabled
                                class="p-0 disabled-money banking-price-text"
                                style="height: unset; width: 120px"
                            ></money>
                        </span>
                    </div>
                    <!-- payment btn defualt -->
                    <div class="grid grid-cols-12 gap-2">
                        <!-- suspend btn -->
                        <button
                            type="button"
                            class="w-full col-span-2 flex justify-center gap-3 bg-white font-medium rounded text-white"
                            @click="$emit('openNoteBox')"
                        >
                            <span class="my-auto">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="44"
                                    height="44"
                                    viewBox="0 0 44 44"
                                    fill="none"
                                >
                                    <rect
                                        x="0.5"
                                        y="0.5"
                                        width="43"
                                        height="43"
                                        rx="3.5"
                                        stroke="#11E3AB"
                                    />
                                    <path
                                        d="M29.0303 15.0207V24.0207H24.0303V29.0207H15.0303V15.0207H29.0303ZM29.0303 13.0207H15.0303C13.9303 13.0207 13.0303 13.9207 13.0303 15.0207V29.0207C13.0303 30.1207 13.9303 31.0207 15.0303 31.0207H25.0303L31.0303 25.0207V15.0207C31.0303 13.9207 30.1303 13.0207 29.0303 13.0207ZM22.0303 24.0207H17.0303V22.0207H22.0303V24.0207ZM27.0303 20.0207H17.0303V18.0207H27.0303V20.0207Z"
                                        fill="#11E3AB"
                                    />
                                </svg>
                            </span>
                        </button>
                        <button
                            type="button"
                            class="w-full col-span-2 py-2 flex justify-center gap-3 bg-pendind font-medium rounded text-white"
                            @click="$emit('MakeAndOpenPendingOrder')"
                        >
                            <span class="my-auto">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                >
                                    <path
                                        d="M9 14.95V8.95H11V14.95H9ZM13 14.95V8.95H15V14.95H13ZM12 22.95C10.2 22.95 8.5125 22.5375 6.9375 21.7125C5.3625 20.8875 4.05 19.7333 3 18.25V20.95H1V14.95H7V16.95H4.55C5.4 18.2 6.47917 19.1792 7.7875 19.8875C9.09583 20.5958 10.5 20.95 12 20.95C13.9167 20.95 15.6542 20.4 17.2125 19.3C18.7708 18.2 19.8667 16.7417 20.5 14.925L22.45 15.375C21.7 17.6417 20.3667 19.4708 18.45 20.8625C16.5333 22.2542 14.3833 22.95 12 22.95ZM1.05 10.95C1.16667 9.83333 1.43333 8.7625 1.85 7.7375C2.26667 6.7125 2.84167 5.76667 3.575 4.9L5 6.325C4.46667 7.00833 4.03333 7.7375 3.7 8.5125C3.36667 9.2875 3.15833 10.1 3.075 10.95H1.05ZM6.4 4.925L4.975 3.5C5.85833 2.76667 6.80833 2.1875 7.825 1.7625C8.84167 1.3375 9.9 1.08333 11 1V3C10.15 3.08333 9.34167 3.29167 8.575 3.625C7.80833 3.95833 7.08333 4.39167 6.4 4.925ZM17.625 4.925C16.9417 4.39167 16.2125 3.95833 15.4375 3.625C14.6625 3.29167 13.85 3.08333 13 3V1C14.1167 1.1 15.1875 1.35833 16.2125 1.775C17.2375 2.19167 18.1833 2.76667 19.05 3.5L17.625 4.925ZM20.95 10.95C20.8667 10.1 20.6583 9.2875 20.325 8.5125C19.9917 7.7375 19.5583 7.00833 19.025 6.325L20.45 4.9C21.1833 5.76667 21.7583 6.7125 22.175 7.7375C22.5917 8.7625 22.85 9.83333 22.95 10.95H20.95Z"
                                        fill="white"
                                    />
                                </svg>
                            </span>
                        </button>

                        <button
                            type="button"
                            class="w-full col-span-8 py-2 flex justify-center gap-3 bg-schemePrimary-blue font-medium rounded text-white"
                            @click="$emit('proceedToPayment')"
                        >
                            <span class="my-auto">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                                    />
                                </svg>
                            </span>
                            <span class="my-auto capitalize">{{
                                translations.payment
                                    ? translations.payment
                                    : "Payment"
                            }}</span>
                        </button>
                    </div>
                </div>
                <!-- Totals End defualt mode -->
            </div>
        </div>
        <!-- Totals Due for scan -->
        <div
            v-if="scanMode == true && paymentScan == false"
            class="mt-2 dark:bg-black"
            :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
        >
            <div class="flex justify-between text-base lg:text-lg w-full">
                <span class="capitalize font-semibold">{{
                    translations.total_due
                        ? translations.total_due
                        : "total due"
                }}</span>

                <span class="text-schemePrimary-blue font-semibold text-left">
                    <money
                        name="current_sub_total"
                        :value="currentSubTotal"
                        v-bind="{
                            decimal: currency.decimal_mark,
                            thousands: currency.thousands_separator,
                            prefix: currency.symbol_first
                                ? currency.symbol
                                : '',
                            suffix: !currency.symbol_first
                                ? currency.symbol
                                : '',
                            precision: parseInt(currency.precision),
                            masked: true,
                        }"
                        masked
                        disabled
                        class="px-0 disabled-money banking-price-text"
                        :class="[
                            currentlang == 'ar-SA' ? 'text-left' : 'text-right',
                        ]"
                        style="height: unset; width: 120px"
                    ></money>
                </span>
            </div>
            <!-- Start Discount componenet scan mode -->
            <div>
                <span class="capitalize font-bold">{{
                    translations.apply ? translations.apply : "apply discount"
                }}</span>
            </div>
            <div
                class="relative w-full flex"
                :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
            >
                <div class="w-2/6 py-1 text-sm flex items-center">
                    <div
                        class="w-full flex justify-between rounded-lg items-center"
                    >
                        <span
                            class="p-1 w-1/2 text-center rounded-lg cursor-pointer"
                            :class="[
                                DiscountPercentage
                                    ? 'text-white bg-schemePrimary-blue '
                                    : 'bg-indigo-50 dark:bg-schemePrimary-blue',
                            ]"
                            @click="
                                $emit('discountTypePercentage', true);
                                $emit('changeDiscount', discount);
                                applyDiscount();
                            "
                        >
                            %
                        </span>
                        <span
                            @click="
                                $emit('discountTypePercentage', false);
                                $emit('changeDiscount', discount);
                                applyDiscount();
                            "
                            class="p-1 w-1/2 text-center rounded-lg cursor-pointer"
                            :class="[
                                !DiscountPercentage
                                    ? 'text-white bg-schemePrimary-blue '
                                    : 'bg-indigo-50 dark:bg-schemePrimary-blue',
                            ]"
                        >
                            {{ this.currency.symbol }}
                        </span>
                    </div>
                </div>
                <div class="w-4/6 p-1">
                    <input
                        type="number"
                        v-model="discount"
                        class="w-full block p-2.5 text-center text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-black rounded-lg border border-gray-300 focus:ring-schemePrimary-blue"
                        :placeholder="
                            translations.discount_amount
                                ? translations.discount_amount
                                : 'discount amount'
                        "
                        min="0"
                        oninput="
                            if (!/^(\d*\.)?\d+$/.test(value)) value = ''; // Validate against regex
                        "
                        @input="
                            $emit('changeDiscount', discount);
                            applyDiscount();
                        "
                    />
                </div>
            </div>
            <!-- End Discount componenet scan mode -->
        </div>

        <!-- Payment Component for scan -->
        <div v-if="scanMode == true && paymentScan == true">
            <div
                class="mt-6 p-2 text-schemePrimary-blue dark:bg-black dark:text-white"
                :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
            >
                {{
                    translations.choose_payment_method
                        ? translations.choose_payment_method
                        : "Choose payment method"
                }}
            </div>
            <select
                id="paymentMethod"
                v-model="selectedPaymentType"
                @change="$emit('choose_payment_method', selectedPaymentType)"
                class="bg-gray-50 my-4 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
            >
                <option value="cash" class="capitalize">
                    {{ translations.cash ? translations.cash : "cash" }}
                </option>
                <option value="credit-card" class="capitalize">
                    {{ translations.card ? translations.card : "card" }}
                </option>
                <option value="split" class="capitalize">
                    {{ translations.split ? translations.split : "split" }}
                </option>
            </select>
            <div class="my-2" :class="[currentlang == 'ar-SA' ? 'arabic' : '']">
                <div
                    v-if="
                        selectedPaymentType == 'split' ||
                        selectedPaymentType == 'credit-card' ||
                        selectedPaymentType == 'cash'
                    "
                >
                    <div
                        v-if="
                            selectedPaymentType == 'split' ||
                            selectedPaymentType == 'cash'
                        "
                        class="flex items-center gap-2 px-2"
                    >
                        <span
                            class="text-schemePrimary-blue font-semibold w-1/4 capitalize"
                        >
                            {{
                                translations.cash ? translations.cash : "cash"
                            }}</span
                        >
                        <input
                            type="text"
                            id="cashSplit"
                            @click="selectedInput = 'splitCash'"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                            v-model="inputs.splitCash"
                            v-bind:readonly="inputs.totalDue == 0"
                            class="bg-white border capitalize border-r-schemePrimary-blue text-gray-900 text-sm rounded-lg block w-3/4 p-2.5"
                            placeholder="0.00  SR"
                            required
                        />
                    </div>
                    <div
                        v-if="
                            selectedPaymentType == 'split' ||
                            selectedPaymentType == 'credit-card'
                        "
                        class="flex items-center gap-2 my-1 px-2"
                    >
                        <span
                            class="text-schemePrimary-blue capitalize font-semibold w-1/4"
                        >
                            {{
                                translations.card ? translations.card : "card"
                            }}</span
                        >
                        <input
                            type="text"
                            @click="selectedInput = 'splitCredit'"
                            id="CreditSplit"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                            v-model="inputs.splitCredit"
                            v-bind:readonly="inputs.totalDue == 0"
                            class="bg-white border border-r-schemePrimary-blue text-gray-900 text-sm rounded-lg block w-3/4 p-2.5"
                            placeholder="0.00  SR"
                            required
                        />
                    </div>
                </div>
            </div>
            <div
                class="flex items-center justify-between gap-2 px-2 py-1"
                :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
            ></div>
            <div
                class="flex items-center justify-between gap-2 px-2 py-1"
                :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
            >
                <span
                    class="text-schemePrimary-blue capitalize dark:text-white text-center font-semibold"
                >
                    {{
                        translations.total_due
                            ? translations.total_due
                            : "total due"
                    }}</span
                >
                <span>
                    <span class="font-semibold text-left">
                        <money
                            name="current_sub_total"
                            :value="inputs.totalDue"
                            v-bind="{
                                decimal: currency.decimal_mark,
                                thousands: currency.thousands_separator,
                                prefix: currency.symbol_first
                                    ? currency.symbol
                                    : '',
                                suffix: !currency.symbol_first
                                    ? currency.symbol
                                    : '',
                                precision: parseInt(currency.precision),
                                masked: true,
                            }"
                            masked
                            disabled
                            class="px-0 disabled-money banking-price-text"
                            :class="[
                                currentlang == 'ar-SA'
                                    ? 'text-left'
                                    : 'text-right',
                            ]"
                            style="height: unset; width: 120px"
                        ></money>
                    </span>
                </span>
            </div>

            <div
                class="flex items-center justify-between gap-2 px-2 py-1"
                :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
            >
                <span
                    class="text-schemePrimary-blue capitalize dark:text-white text-center font-semibold"
                >
                    {{
                        translations.remaining
                            ? translations.remaining
                            : "remaining"
                    }}</span
                >
                <span>
                    <span class="font-semibold text-left">
                        <money
                            name="current_sub_total"
                            :value="inputs.remaining"
                            v-bind="{
                                decimal: currency.decimal_mark,
                                thousands: currency.thousands_separator,
                                prefix: currency.symbol_first
                                    ? currency.symbol
                                    : '',
                                suffix: !currency.symbol_first
                                    ? currency.symbol
                                    : '',
                                precision: parseInt(currency.precision),
                                masked: true,
                            }"
                            masked
                            disabled
                            class="px-0 disabled-money capitalize banking-price-text"
                            :class="[
                                currentlang == 'ar-SA'
                                    ? 'text-left'
                                    : 'text-right',
                            ]"
                            style="height: unset; width: 120px"
                        ></money>
                    </span>
                </span>
            </div>
            <div
                class="flex items-center justify-between gap-2 px-2 py-1"
                :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
            >
                <span
                    class="text-schemePrimary-blue capitalize text-center font-semibold"
                >
                    {{
                        translations.change ? translations.change : "change"
                    }}</span
                >
                <span>
                    <span class="font-semibold text-left">
                        <money
                            name="current_sub_total"
                            :value="inputs.change"
                            v-bind="{
                                decimal: currency.decimal_mark,
                                thousands: currency.thousands_separator,
                                prefix: currency.symbol_first
                                    ? currency.symbol
                                    : '',
                                suffix: !currency.symbol_first
                                    ? currency.symbol
                                    : '',
                                precision: parseInt(currency.precision),
                                masked: true,
                            }"
                            masked
                            disabled
                            class="px-0 disabled-money banking-price-text"
                            :class="[
                                currentlang == 'ar-SA'
                                    ? 'text-left'
                                    : 'text-right',
                            ]"
                            style="height: unset; width: 120px"
                        ></money>
                    </span>
                </span>
            </div>
        </div>
        <!-- discount, tax, and total for scan-->
        <div
            v-if="scanMode == true"
            class="rounded p-4 shadow grid bg-white dark:bg-black dark:text-white w-full"
        >
            <div
                class="flex justify-between w-full mb-1 text-sm lg:text-base"
                :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
                v-if="paymentScan == false"
            >
                <span class="capitalize">{{
                    translations.discount ? translations.discount : "discount"
                }}</span>
                <span class="">
                    <money
                        name="current_discount"
                        :value="currentDiscount"
                        v-bind="{
                            decimal: currency.decimal_mark,
                            thousands: currency.thousands_separator,
                            prefix: currency.symbol_first
                                ? currency.symbol
                                : '',
                            suffix: !currency.symbol_first
                                ? currency.symbol
                                : '',
                            precision: parseInt(currency.precision),
                            masked: true,
                        }"
                        masked
                        disabled
                        class="px-0 disabled-money banking-price-text"
                        :class="[
                            currentlang == 'ar-SA' ? 'text-left' : 'text-right',
                        ]"
                        style="height: unset; width: 120px"
                    ></money>
                </span>
            </div>

            <!-- TAX -->

            <div
                v-if="paymentScan == false"
                class="flex justify-between w-full mb-1 text-sm lg:text-base"
                :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
            >
                <span class="capitalize">{{
                    translations.tax ? translations.tax : "VAT"
                }}</span>
                <span class="">
                    <money
                        name="tax"
                        :value="this.currentTax"
                        v-bind="{
                            decimal: currency.decimal_mark,
                            thousands: currency.thousands_separator,
                            prefix: currency.symbol_first
                                ? currency.symbol
                                : '',
                            suffix: !currency.symbol_first
                                ? currency.symbol
                                : '',
                            precision: parseInt(currency.precision),
                            masked: true,
                        }"
                        masked
                        disabled
                        class="px-0 disabled-money banking-price-text"
                        :class="[
                            currentlang == 'ar-SA' ? 'text-left' : 'text-right',
                        ]"
                        style="height: unset; width: 120px"
                    ></money>
                </span>
            </div>

            <hr
                class="border-schemePrimary-blue w-full"
                v-if="paymentScan == false"
            />
            <div
                class="flex justify-between w-full text-base lg:text-xl text-schemePrimary-blue font-semibold"
                v-if="paymentScan == false"
                :class="[currentlang == 'ar-SA' ? 'arabic' : '']"
            >
                <span class="capitalize font-bold">{{
                    translations.total ? translations.total : "Total"
                }}</span>
                <span class="">
                    <money
                        name="current_grand_total"
                        :class="[
                            currentlang == 'ar-SA' ? 'text-left' : 'text-right',
                        ]"
                        :value="currentGrandTotal"
                        v-bind="{
                            decimal: currency.decimal_mark,
                            thousands: currency.thousands_separator,
                            prefix: currency.symbol_first
                                ? currency.symbol
                                : '',
                            suffix: !currency.symbol_first
                                ? currency.symbol
                                : '',
                            precision: parseInt(currency.precision),
                            masked: true,
                        }"
                        masked
                        disabled
                        class="px-0 disabled-money banking-price-text"
                        style="height: unset; width: 120px"
                    ></money>
                </span>
            </div>
            <div class="grid grid-cols-12 gap-2">
                <button
                    type="button"
                    class="w-full col-span-2 flex justify-center gap-3 bg-white font-medium rounded text-white"
                    @click="$emit('openNoteBox')"
                >
                    <span class="my-auto">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="44"
                            height="44"
                            viewBox="0 0 44 44"
                            fill="none"
                        >
                            <rect
                                x="0.5"
                                y="0.5"
                                width="43"
                                height="43"
                                rx="3.5"
                                stroke="#11E3AB"
                            />
                            <path
                                d="M29.0303 15.0207V24.0207H24.0303V29.0207H15.0303V15.0207H29.0303ZM29.0303 13.0207H15.0303C13.9303 13.0207 13.0303 13.9207 13.0303 15.0207V29.0207C13.0303 30.1207 13.9303 31.0207 15.0303 31.0207H25.0303L31.0303 25.0207V15.0207C31.0303 13.9207 30.1303 13.0207 29.0303 13.0207ZM22.0303 24.0207H17.0303V22.0207H22.0303V24.0207ZM27.0303 20.0207H17.0303V18.0207H27.0303V20.0207Z"
                                fill="#11E3AB"
                            />
                        </svg>
                    </span>
                </button>
                <!-- suspend btn -->
                <button
                    type="button"
                    class="w-full col-span-2 py-2 flex justify-center gap-3 bg-pendind font-medium rounded text-white"
                    @click="$emit('MakeAndOpenPendingOrder')"
                >
                    <span class="my-auto">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="32"
                            height="32"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <path
                                d="M9 14.95V8.95H11V14.95H9ZM13 14.95V8.95H15V14.95H13ZM12 22.95C10.2 22.95 8.5125 22.5375 6.9375 21.7125C5.3625 20.8875 4.05 19.7333 3 18.25V20.95H1V14.95H7V16.95H4.55C5.4 18.2 6.47917 19.1792 7.7875 19.8875C9.09583 20.5958 10.5 20.95 12 20.95C13.9167 20.95 15.6542 20.4 17.2125 19.3C18.7708 18.2 19.8667 16.7417 20.5 14.925L22.45 15.375C21.7 17.6417 20.3667 19.4708 18.45 20.8625C16.5333 22.2542 14.3833 22.95 12 22.95ZM1.05 10.95C1.16667 9.83333 1.43333 8.7625 1.85 7.7375C2.26667 6.7125 2.84167 5.76667 3.575 4.9L5 6.325C4.46667 7.00833 4.03333 7.7375 3.7 8.5125C3.36667 9.2875 3.15833 10.1 3.075 10.95H1.05ZM6.4 4.925L4.975 3.5C5.85833 2.76667 6.80833 2.1875 7.825 1.7625C8.84167 1.3375 9.9 1.08333 11 1V3C10.15 3.08333 9.34167 3.29167 8.575 3.625C7.80833 3.95833 7.08333 4.39167 6.4 4.925ZM17.625 4.925C16.9417 4.39167 16.2125 3.95833 15.4375 3.625C14.6625 3.29167 13.85 3.08333 13 3V1C14.1167 1.1 15.1875 1.35833 16.2125 1.775C17.2375 2.19167 18.1833 2.76667 19.05 3.5L17.625 4.925ZM20.95 10.95C20.8667 10.1 20.6583 9.2875 20.325 8.5125C19.9917 7.7375 19.5583 7.00833 19.025 6.325L20.45 4.9C21.1833 5.76667 21.7583 6.7125 22.175 7.7375C22.5917 8.7625 22.85 9.83333 22.95 10.95H20.95Z"
                                fill="white"
                            />
                        </svg>
                    </span>
                </button>

                <button
                    v-if="paymentScan == false"
                    type="button"
                    class="w-full col-span-8 py-2 flex justify-center gap-3 bg-schemePrimary-blue font-medium rounded text-white"
                    @click="proceedToPaymentScan()"
                >
                    <span class="my-auto">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                            />
                        </svg>
                    </span>
                    <span class="my-auto capitalize">{{
                        translations.payment ? translations.payment : "Payment"
                    }}</span>
                </button>
            </div>
            <button
                v-if="paymentScan == true"
                type="button"
                @click="$emit('makePayment')"
                class="w-full mb-1 inline-flex justify-center gap-2 px-5 py-2 font-medium text-white bg-schemePrimary-blue rounded-md capitalize"
                :disabled="isPaying"
            >
                <span v-if="!isPaying" class="m-auto">
                    {{
                        translations.payment_confirmed
                            ? translations.payment_confirmed
                            : "Confirm Payment"
                    }}
                </span>
                <!-- Loader -->
                <div
                    v-if="isPaying"
                    class="m-auto inline-flex justify-center"
                    role="status"
                >
                    <svg
                        class="inline mr-2 w-6 h-6 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                        viewBox="0 0 100 101"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                            fill="currentColor"
                        />
                        <path
                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                            fill="currentFill"
                        />
                    </svg>
                    <span class="sr-only">Loading...</span>
                </div>
                <!-- Loader Ends -->
            </button>

            <!-- Pay and open print -->
            <button
                v-if="paymentScan == true"
                type="button"
                @click="$emit('makePayment', true)"
                class="w-full mb-1 inline-flex justify-center gap-2 px-5 py-2 font-medium text-white bg-schemeSecondary-green rounded-md capitalize"
                :disabled="isPaying"
            >
                <span v-if="!isPaying" class="m-auto">
                    {{
                        translations.pay_and_print
                            ? translations.pay_and_print
                            : "Confirm & Print"
                    }}
                </span>
                <!-- Loader -->
                <div
                    v-if="isPaying"
                    class="m-auto inline-flex justify-center"
                    role="status"
                >
                    <svg
                        class="inline mr-2 w-6 h-6 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                        viewBox="0 0 100 101"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                            fill="currentColor"
                        />
                        <path
                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                            fill="currentFill"
                        />
                    </svg>
                    <span class="sr-only">Loading...</span>
                </div>
                <!-- Loader Ends -->
            </button>

            <button
                v-if="paymentScan == true"
                type="button"
                @click="$emit('enablePaymentScan', false)"
                :disabled="isPaying"
                class="w-full py-2 flex justify-center gap-3 border border-schemePrimary-blue font-medium rounded text-schemePrimary-blue"
            >
                <span class="my-auto capitalize">
                    {{ translations.cancel ? translations.cancel : "Cancel" }}
                </span>
            </button>
        </div>
        <!-- end Payment Component for scan -->
        <!--end-->
    </div>
</template>
<script>
import Global from "./../../mixins/global";
import OrderCard from "./../partials/OrderCard.vue";
import { mapGetters } from "vuex";
import { Money } from "v-money";
export default {
    components: {
        Money,
        OrderCard,
    },
    mixins: [Global],
    props: {
        translations: {
            type: Object,
            default: function () {
                return {};
            },
        },
        table_number: { type: String, default: null },
        tableNumber: { type: String, default: null },
        order_finished: { type: Boolean, required: true, default: false },
        scanMode: { type: Boolean, required: true, default: false },
        companyId: { type: Number | String, required: true },
        companyName: { type: String, default: "" },
        userName: { type: String, default: "" },
        currentlang: { type: String, default: "" },
        orders: { type: Array, default: [] },
        customer: { type: Object, required: true, default: {} },
        inputs: { type: Object, required: true, default: {} },
        isPaying: { type: Boolean, required: true, default: false },
        paymentScan: { type: Boolean, required: true, default: false },
        currentSubTotal: { type: Number, default: 0 },
        currentGrandTotal: { type: Number, default: 0 },
        currentDiscount: { type: Number, default: 0 },
        currentTax: { type: Number, default: 0 },
        translations: {
            type: Object,
            default: function () {
                return {};
            },
        },
        currency: {
            type: Object,
            default: function () {
                return {
                    decimal_mark: ".",
                    precision: 2,
                    symbol: "$",
                    symbol_first: 1,
                    thousands_separator: ",",
                };
            },
        },
        DiscountPercentage: { type: Boolean, required: true, default: false },
        topcategory: {
            type: String,
            default: function () {
                return "";
            },
        },
    },
    data() {
        return {
            discount: null,
            filterSectionHeight: 0,
            selectedPaymentType: "",
            order_type: "eat_in",
            table: this.table_number,
            delivery_address: "",
            pickup_time: "",
        };
    },
    watch: {},
    methods: {
        convertDateTime(inputDateTime) {
            const date = new Date(inputDateTime);

            const year = date.getFullYear();
            const month = (date.getMonth() + 1).toString().padStart(2, "0");
            const day = date.getDate().toString().padStart(2, "0");
            const hours = date.getHours() % 12 || 12;
            const minutes = date.getMinutes().toString().padStart(2, "0");
            const amPm = date.getHours() < 12 ? "AM" : "PM";

            const formattedDateTime = `${year}-${month}-${day} ${hours}:${minutes} ${amPm}`;

            return formattedDateTime;
        },
        increase(data) {
            this.$emit("increaseProductOrder", data);
        },
        decrease(data) {
            this.$emit("decreaseProductOrder", data);
        },
        changeQuantity(data) {
            this.$emit("changeProductOrderQuantity", data);
        },
        remove(data) {
            this.$emit("removeProductOrder", data);
        },
        applyDiscount() {
            this.$emit("makeDiscount");
        },
        matchHeight() {
            if (this.topcategory == "F&B") {
                if (this.order_type == "delivery") {
                    this.filterSectionHeight =
                        this.$refs.customerBox.clientHeight +
                        this.$refs.totalBox.clientHeight +
                        162;
                } else {
                    this.filterSectionHeight =
                        this.$refs.customerBox.clientHeight +
                        this.$refs.totalBox.clientHeight +
                        132;
                }
            } else {
                this.filterSectionHeight =
                    this.$refs.customerBox.clientHeight +
                    this.$refs.totalBox.clientHeight +
                    48;
            }
        },
        // payment scan mode
        proceedToPaymentScan() {
            if (this.orders.length > 0) {
                this.selectedPaymentType = "";
                this.$emit("enablePaymentScan", true);
            } else {
                toastNotify(
                    this.translations.no_products_selected
                        ? this.translations.no_products_selected
                        : "Products are not selected !",
                    "error"
                );
            }
        },
        myEventHandler(e) {
            this.matchHeight();
        },
    },

    mounted() {
        this.matchHeight();
    },
    watch: {
        order_finished(oldValue, newValue) {
            if (oldValue != newValue) {
                this.table = "";
                this.delivery_address = "";
                this.pickup_time = "";
            }
        },
        table_number(newValue) {
            this.table = newValue;
        },
    },
    created() {
        window.addEventListener("resize", this.myEventHandler);
    },
    destroyed() {
        window.removeEventListener("resize", this.myEventHandler);
    },
};
</script>
<style lang="scss"></style>
