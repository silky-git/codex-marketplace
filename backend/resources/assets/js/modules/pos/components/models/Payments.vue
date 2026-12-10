<template>
    <div class=" ">
        <Modal :showCancelButton="false" class="">
            <Alert
                :toggleState="this.alert"
                :content="{
                    title: translations.warehouse_warning
                        ? translations.warehouse_warning
                        : 'The chosen location doesn\'t have some items. Item inventory may be inaccurate!',
                    cancel: translations.cancel
                        ? translations.cancel
                        : 'Cancel',
                    continue: translations.continue
                        ? translations.continue
                        : 'Continue',
                }"
                @alertContinue="alertContinue"
                @alertCancel="alertCancel"
                :translations="translations"
            />
            <div
                v-if="!hasPayed && !this.alert"
                class="space-y-2 dark:bg-black dark:text-white p-6"
            >
                <div
                    v-if="this.itemsNotAvailable"
                    class="rounded-b bg-orange-100 px-4 py-3 text-orange-700"
                >
                    <p class="capitalize">
                        {{
                            translations.warehouse_warning
                                ? translations.warehouse_warning
                                : "The chosen location doesn't have some items. Item inventory may be inaccurate!"
                        }}
                    </p>
                </div>
                <h1
                    class="text-3xl font-bold dark:text-white text-center my-4 mx-auto capitalize"
                >
                    {{
                        translations.payment ? translations.payment : "payment"
                    }}
                </h1>
                <!-- Payment Intro -->
                <div class="flex justify-start">
                    <p
                        class="font-semibold dark:text-white text-schemePrimary-blue"
                    >
                        {{
                            translations.choose_payment_method
                                ? translations.choose_payment_method
                                : "Choose payment method"
                        }}
                    </p>
                </div>
                <!-- Payment Types -->
                <div
                    class="mx-auto h-22 grid gap-6 py-4"
                    :class="[
                        this.paylink == '1' ? 'grid-cols-4' : 'grid-cols-3',
                    ]"
                >
                    <button
                        @click="selectedPaymentType = 'cash'"
                        type="button"
                        class="rounded border border-schemePrimary-blue p-3 flex justify-between"
                        :class="[
                            selectedPaymentType == 'cash'
                                ? 'bg-blue-200 dark:bg-schemePrimary-blue dark:text-white'
                                : 'hover:bg-blue-200 dark:hover:bg-black',
                        ]"
                    >
                        <div class="inline-flex gap-3 my-auto">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="w-6 h-6 my-auto"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"
                                />
                            </svg>
                            <span class="font-semibold capitalize">{{
                                translations.cash ? translations.cash : "cash"
                            }}</span>
                        </div>
                        <div class="my-auto">
                            <input
                                :checked="selectedPaymentType == 'cash'"
                                type="radio"
                                class="border border-schemePrimary-blue text-schemePrimary-blue dark:border-black dark:text-black"
                                disabled
                            />
                        </div>
                    </button>
                    <button
                        @click="selectedPaymentType = 'credit-card'"
                        type="button"
                        class="rounded border border-schemePrimary-blue p-3 flex justify-between"
                        :class="[
                            selectedPaymentType == 'credit-card'
                                ? 'bg-blue-200 dark:bg-schemePrimary-blue dark:text-white'
                                : 'hover:bg-blue-200 dark:hover:bg-black',
                        ]"
                    >
                        <div class="inline-flex gap-3 my-auto">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="w-6 h-6 my-auto"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"
                                />
                            </svg>

                            <span class="font-semibold capitalize">{{
                                translations.card ? translations.card : "card"
                            }}</span>
                        </div>
                        <div class="my-auto">
                            <input
                                :checked="selectedPaymentType == 'credit-card'"
                                type="radio"
                                class="border border-schemePrimary-blue text-schemePrimary-blue dark:border-black dark:text-black"
                                disabled
                            />
                        </div>
                    </button>
                    <button
                        @click="selectedPaymentType = 'split'"
                        type="button"
                        class="rounded border border-schemePrimary-blue p-3 flex justify-between"
                        :class="[
                            selectedPaymentType == 'split'
                                ? 'bg-blue-200 dark:bg-schemePrimary-blue dark:text-white'
                                : 'hover:bg-blue-200 dark:hover:bg-black',
                        ]"
                    >
                        <div class="inline-flex gap-3 my-auto">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="w-6 h-6 my-auto"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"
                                />
                            </svg>
                            <span class="font-semibold capitalize">{{
                                translations.split
                                    ? translations.split
                                    : "split"
                            }}</span>
                        </div>
                        <div class="my-auto">
                            <input
                                :checked="selectedPaymentType == 'split'"
                                type="radio"
                                class="border border-schemePrimary-blue text-schemePrimary-blue dark:border-black dark:text-black"
                                disabled
                            />
                        </div>
                    </button>
                    <div v-if="this.paylink == '1'">
                        <button
                            @click="selectedPaymentType = 'paytabs'"
                            type="button"
                            class="rounded border border-schemePrimary-blue p-3 flex justify-between"
                            :class="[
                                selectedPaymentType == 'paytabs'
                                    ? 'bg-blue-200 dark:bg-schemePrimary-blue dark:text-white'
                                    : 'hover:bg-blue-200 dark:hover:bg-black',
                            ]"
                        >
                            <div class="inline-flex gap-3 my-auto">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.5"
                                    stroke="currentColor"
                                    class="w-6 h-6 my-auto"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"
                                    ></path>
                                </svg>
                                <span class="font-semibold capitalize mx-2">{{
                                    translations.paylink
                                        ? translations.paylink
                                        : "Pay With Link"
                                }}</span>
                            </div>
                            <div class="my-auto">
                                <input
                                    :checked="selectedPaymentType == 'paytabs'"
                                    type="radio"
                                    class="border border-schemePrimary-blue text-schemePrimary-blue dark:border-black dark:text-black"
                                    disabled
                                />
                            </div>
                        </button>
                    </div>
                </div>
                <!-- Payment Types Ends-->

                <!--  Payment Inputs -->
                <div v-if="selectedPaymentType == 'paytabs'">
                    <div class="mx-auto h-22 grid grid-cols-4 gap-6 py-4">
                        <input
                            type="text"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                            class="w-full col-span-3 px-4 py-2 border border-schemePrimary-blue rounded my-auto"
                            v-model="paytabsPhone"
                            placeholder="966xxxxx"
                        />
                        <button
                            @click="sendPayLink()"
                            class="rounded-lg p-2 inline-flex justify-center bg-schemePrimary-blue text-white"
                        >
                            {{ translations.send ? translations.send : "Send" }}
                        </button>
                    </div>
                </div>
                <div
                    v-if="
                        selectedPaymentType == 'split' ||
                        selectedPaymentType == 'credit-card' ||
                        selectedPaymentType == 'cash'
                    "
                    class="my-12 flex justify-center gap-6"
                >
                    <div
                        v-if="
                            selectedPaymentType == 'split' ||
                            selectedPaymentType == 'cash'
                        "
                        class="relative gap-3 flex my-auto"
                    >
                        <label
                            class="text-schemePrimary-blue dark:text-white font-semibold capitalize my-auto"
                            for=""
                            >{{
                                translations.cash ? translations.cash : "cash"
                            }}</label
                        >
                        <input
                            @click="selectedInput = 'splitCash'"
                            type="text"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                            v-model="inputs.splitCash"
                            v-bind:readonly="inputs.totalDue == 0"
                            class="w-full px-4 py-2 border border-schemePrimary-blue rounded my-auto dark:border-white dark:bg-black"
                            placeholder="0.00"
                        />
                    </div>
                    <div
                        v-if="
                            selectedPaymentType == 'split' ||
                            selectedPaymentType == 'credit-card'
                        "
                        class="relative gap-3 flex my-auto"
                    >
                        <label
                            class="text-schemePrimary-blue dark:text-white font-semibold capitalize my-auto"
                            for=""
                            >{{
                                translations.card ? translations.card : "card"
                            }}</label
                        >
                        <input
                            @click="selectedInput = 'splitCredit'"
                            type="text"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                            v-model="inputs.splitCredit"
                            v-bind:readonly="inputs.totalDue == 0"
                            class="w-full px-4 py-2 border border-schemePrimary-blue rounded my-auto dark:border-white dark:bg-black"
                            placeholder="0.00"
                        />
                    </div>
                </div>
                <!--  Payment Inputs Ends -->

                <!-- Spacing -->
                <div class="my-12"></div>
                <!-- Spacing ends -->

                <!-- Computation -->
                <div
                    class="w-full p-3 rounded-lg border-schemePrimary-blue dark:border-white grid grid-cols-2 gap-3"
                >
                    <div class="h-full grid grid-cols-2 gap-4">
                        <div class="relative space-y-1 text-start">
                            <label
                                class="text-schemePrimary-blue dark:text-white font-semibold capitalize"
                                for=""
                            >
                                {{
                                    translations.remaining
                                        ? translations.remaining
                                        : "remaining"
                                }}</label
                            >
                            <p
                                class="text-center rounded border border-schemePrimary-blue dark:border-white p-3"
                            >
                                {{
                                    parseFloat(inputs.remaining).toFixed(
                                        currency.precision
                                    )
                                }}
                            </p>
                        </div>
                        <div class="relative space-y-1 text-start">
                            <label
                                class="text-schemePrimary-blue dark:text-white font-semibold capitalize"
                                for=""
                                >{{
                                    translations.total_due
                                        ? translations.total_due
                                        : "total due"
                                }}</label
                            >
                            <p
                                class="text-center rounded border border-schemePrimary-blue dark:border-white p-3"
                            >
                                {{
                                    parseFloat(inputs.totalDue).toFixed(
                                        currency.precision
                                    )
                                }}
                            </p>
                        </div>
                        <div class="relative space-y-1 text-start">
                            <label
                                class="text-schemePrimary-blue dark:text-white font-semibold capitalize"
                                for=""
                                >{{
                                    translations.change
                                        ? translations.change
                                        : "change"
                                }}</label
                            >
                            <p
                                class="text-center rounded border border-schemePrimary-blue p-3"
                            >
                                {{
                                    parseFloat(inputs.change).toFixed(
                                        currency.precision
                                    )
                                }}
                            </p>
                        </div>
                    </div>
                    <!-- Number Pad -->
                    <Numpad @numpadPressed="updateValueFromNumpad" />
                    <!-- Number Pad Ends -->
                </div>
                <!-- Computation Ends -->

                <!-- Buttons -->
                <div class="grid grid-cols-2 gap-5 pt-8">
                    <button
                        type="button"
                        @click="$emit('closePaymentComponent', false)"
                        class="w-full inline-flex justify-center gap-2 px-5 py-2 capitalize font-medium border border-schemePrimary-blue text-schemePrimary-blue hover:text-white hover:bg-schemePrimary-blue rounded-md"
                        :disabled="isPayingThroughTerminal"
                    >
                        {{
                            translations.cancel ? translations.cancel : "cancel"
                        }}
                    </button>

                    <button
                        v-if="
                            (selectedPaymentType == 'credit-card' ||
                                selectedPaymentType == 'split') &&
                            nami_enabled == '1'
                        "
                        type="button"
                        @click="makeNamiPayment()"
                        class="w-full inline-flex justify-center gap-2 px-5 py-2 font-medium text-white bg-schemePrimary-blue rounded-md capitalize"
                        :disabled="isPaying"
                    >
                        <span
                            v-if="
                                !isPaying &&
                                selectedPaymentType == 'credit-card'
                            "
                            class="m-auto"
                        >
                            {{
                                translations.pay_nami
                                    ? translations.pay_nami
                                    : "pay_nami"
                            }}
                        </span>

                        <span
                            v-if="!isPaying && selectedPaymentType == 'split'"
                            class="m-auto"
                            >{{
                                translations.pay_nami
                                    ? translations.pay_nami +
                                      " & " +
                                      translations.cash
                                    : "Pay NamiPay & Cash"
                            }}</span
                        >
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
                        v-if="selectedPaymentType != 'paytabs'"
                        type="button"
                        @click="makePayment()"
                        class="w-full inline-flex justify-center gap-2 px-5 py-2 font-medium text-white bg-schemeSecondary-green rounded-md capitalize"
                        :disabled="isPaying"
                    >
                        <div
                            v-if="
                                nami_enabled == '1' &&
                                (this.selectedPaymentType == 'credit-card' ||
                                    this.selectedPaymentType == 'split')
                            "
                        >
                            <span
                                v-if="
                                    !isPaying &&
                                    this.selectedPaymentType == 'credit-card'
                                "
                                class="m-auto"
                            >
                                {{
                                    translations.offline_card_payment
                                        ? translations.offline_card_payment
                                        : "Offline Card Payment"
                                }}
                            </span>

                            <span
                                v-else-if="
                                    !isPaying &&
                                    this.selectedPaymentType == 'split'
                                "
                                class="m-auto"
                            >
                                {{
                                    translations.offline_card_payment
                                        ? translations.offline_card_payment +
                                          " & " +
                                          translations.cash +
                                          ""
                                        : "Offline Card Payment & Cash"
                                }}
                            </span>
                        </div>

                        <div v-else>
                            <span v-if="!isPaying" class="m-auto">
                                {{
                                    translations.continue
                                        ? translations.continue
                                        : "continue"
                                }}
                            </span>
                        </div>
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

                    <div v-if="this.paylink == '1'">
                        <button
                            v-if="selectedPaymentType == 'paytabs'"
                            type="button"
                            @click="checkPaytabsPayment()"
                            class="w-full inline-flex justify-center gap-2 px-5 py-2 font-medium text-white bg-schemeSecondary-green rounded-md capitalize"
                            :disabled="isPaying"
                        >
                            <span v-if="!isPaying" class="m-auto">
                                {{
                                    translations.continue
                                        ? translations.continue
                                        : "continue"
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
                    </div>
                </div>
                <!-- Buttons Ends -->
            </div>

            <!-- Invoice print section-->
            <div
                v-if="hasPayed"
                class="space-y-2 p-4 h-[40rem]"
                style="width: 820px"
            >
                <InvoiceReceipt
                    :companyName="companyName"
                    :companyId="companyId"
                    :currency="currency"
                    :invoiceHtml="invoiceHtml"
                    :translations="translations"
                    :orderId="orderId"
                    :isLoadingInvoice="isLoadingInvoice"
                    @newOrderEvent="
                        $emit('closePaymentComponent', false);
                        $emit('reset_table');
                    "
                    @printReceipt="printReceipt"
                    :orderNumber="orderNumber"
                    :totalAmount="totalAmount"
                    :orderDate="orderDate"
                    :shareUrl="shareUrl"
                    :route="route"
                />
            </div>
            <!-- Invoice print end-->
        </Modal>
    </div>
</template>
<script>
import Numpad from "./../partials/NumPad.vue";
import toastNotify from "./../../mixins/notification.js";
import Modal from "./../partials/ModalComponent";
import InvoiceReceipt from "./../partials/Receipt.vue";
import Alert from "./../partials/Alert.vue";
import NamiPaymentGatewayService from "./../../services/NamiPaymentGatewayService.js";
import TransactionStatus from "./../../services/TransactionStatus.js";

export default {
    components: {
        Numpad,
        Modal,
        InvoiceReceipt,
        Alert,
    },
    props: {
        companyName: { type: String, default: "" },
        companyId: { type: String | Number, required: true },
        PENDING_ORDER_ID: { type: String | Number, required: false },
        order_options: { type: Object, required: true },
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
        translations: {
            type: Object,
            default: function () {
                return {};
            },
        },
        currentOrder: { type: Object, required: true, default: {} },
        currentDiscount: { type: String | Number, required: true },
        currentGrandTotal: { type: String | Number, required: true },
        currentWarehouse: { type: String | Number, required: true },
        paylink: { type: String, required: true },
        discountRate: { type: String | Number, required: true },
        topcategory: {
            type: String,
            default: function () {
                return "";
            },
        },
        newPaidPartialOrder: { type: Boolean, required: false, default: false },
        ORDER_ID: { type: String | Number, required: false },
        notes: { type: String, default: "" },
    },
    data() {
        return {
            selectedInput: "",
            inputs: {
                remaining: "0",
                totalDue: "0",
                change: "0",
                splitCash: "0",
                splitCredit: "0",
                paid: "0",
            },
            selectedPaymentType: "",
            isPaying: false,
            hasPayed: false,
            invoiceHtml: "",
            orderId: null,
            orderNumber: null,
            totalAmount: null,
            orderDate: null,
            shareUrl: null,
            route: "receipts",
            isLoadingInvoice: false,
            itemsNotAvailable: false,
            alert: false,
            paytabsPhone: "",
            pay_link: "",
            nami_enabled: window.nami_enabled ?? "0",
            isPayingThroughTerminal: false,
        };
    },
    watch: {
        selectedPaymentType(value = "") {
            let price = 0;

            for (
                let index = 0;
                index < this.currentOrder.orders.length;
                index++
            ) {
                let eachOrder = this.currentOrder.orders[index];
                price += eachOrder.quantity * eachOrder.sale_price_with_tax;
            }
            let total_price = parseFloat(this.currentGrandTotal);

            switch (this.selectedPaymentType) {
                case "cash":
                    this.inputs.splitCash = total_price.toFixed(
                        this.currency.precision
                    );
                    this.inputs.splitCredit = 0;

                    break;

                case "credit-card":
                    this.inputs.splitCredit = total_price.toFixed(
                        this.currency.precision
                    );
                    this.inputs.splitCash = 0;
                    break;

                default:
                    this.inputs.splitCash = 0;
                    this.inputs.splitCredit = 0;
                    break;
            }
        },
        "inputs.splitCash"() {
            let price = 0;
            for (
                let index = 0;
                index < this.currentOrder.orders.length;
                index++
            ) {
                let eachOrder = this.currentOrder.orders[index];
                price += eachOrder.quantity * eachOrder.sale_price_with_tax;
            }

            this.inputs.totalDue = this.currentGrandTotal;
            this.inputs.change = this.inputs.remaining = 0;
            let split =
                parseFloat(this.inputs.splitCash) +
                parseFloat(this.inputs.splitCredit);
            if (this.inputs.totalDue <= split) {
                this.inputs.change = split - this.inputs.totalDue;
            }
            if (this.inputs.totalDue > split) {
                this.inputs.remaining = parseFloat(
                    this.inputs.totalDue - split
                ).toFixed(2);
            }
            return this.inputs;
        },
        "inputs.splitCredit"() {
            let price = 0;
            for (
                let index = 0;
                index < this.currentOrder.orders.length;
                index++
            ) {
                let eachOrder = this.currentOrder.orders[index];
                price += eachOrder.quantity * eachOrder.sale_price_with_tax;
            }
            this.inputs.totalDue = this.currentGrandTotal;
            this.inputs.change = this.inputs.remaining = 0;
            let split =
                parseFloat(this.inputs.splitCash) +
                parseFloat(this.inputs.splitCredit);
            if (this.inputs.totalDue <= split) {
                this.inputs.change = split - this.inputs.totalDue;
            }
            if (this.inputs.totalDue > split) {
                this.inputs.remaining = parseFloat(
                    this.inputs.totalDue - split
                ).toFixed(2);
            }
            return this.inputs;
        },
    },
    methods: {
        // Update Fields/display from number pad
        updateValueFromNumpad(value) {
            const digits = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9"];
            // Validations
            if (!this.selectedInput) return;
            if (this.inputs[this.selectedInput].includes(".") && value == ".")
                return;
            if (this.inputs[this.selectedInput].includes(".")) {
                let inputArray = this.inputs[this.selectedInput].split(".");
                if (
                    inputArray[1].length == this.currency.precision &&
                    digits.includes(value)
                )
                    return;
            }
            // Validations End

            if (digits.includes(value)) {
                this.inputs[this.selectedInput] += value;
                return;
            } else if (value == "Delete") {
                let updatedValue = this.inputs[this.selectedInput]
                    .toString()
                    .slice(0, -1);
                this.inputs[this.selectedInput] = updatedValue;
                return;
            } else if (value == ".") {
                if (!this.inputs[this.selectedInput].includes(".")) {
                    this.inputs[this.selectedInput] =
                        this.inputs[this.selectedInput] + ".";
                }
            } else if (["+10", "+20", "+50", "+100"].includes(value)) {
                let curValue = parseFloat(this.inputs[this.selectedInput]);
                let numpadValue = 10;
                switch (value) {
                    case "+20":
                        numpadValue = 20;
                        break;
                    case "+50":
                        numpadValue = 50;
                        break;
                    case "+100":
                        numpadValue = 100;
                        break;
                    default:
                        numpadValue = 10;
                        break;
                }

                curValue += numpadValue;
                this.inputs[this.selectedInput] = curValue.toString();
                return;
            } else {
            }
        },

        // Make Payment
        makePayment(nami_callback = "") {
            if (
                !["cash", "credit-card", "split"].includes(
                    this.selectedPaymentType
                )
            )
                return toastNotify(
                    `${this.translations.valid_payment_type_is_required}`
                        ? `${this.translations.valid_payment_type_is_required}`
                        : "A valid payment type is required",
                    "error"
                );
            else if (
                this.selectedPaymentType === "split" &&
                (!this.inputs.splitCash || this.inputs.splitCash == "0")
            )
                return toastNotify(
                    `${this.translations.cash_amount_is_required}`
                        ? `${this.translations.cash_amount_is_required}`
                        : "Cash amount is required !",
                    "error"
                );
            else if (
                this.selectedPaymentType === "split" &&
                (!this.inputs.splitCredit || this.inputs.splitCredit == "0")
            )
                return toastNotify(
                    `${this.translations.card_amount_is_required}`
                        ? `${this.translations.card_amount_is_required}`
                        : "Card amount is required !",
                    "error"
                );
            else {
                if (this.newPaidPartialOrder) {
                    //make a new partial order paid
                    let payments = [];
                    if (this.selectedPaymentType === "split") {
                        payments = [
                            {
                                type: "credit-card",
                                amount: this.inputs.splitCredit,
                                mada_callback: null,
                            },
                            {
                                type: "cash",
                                amount: this.inputs.splitCash,
                                mada_callback: null,
                            },
                        ];
                    } else {
                        let inputsSplit =
                            this.selectedPaymentType === "credit-card"
                                ? this.inputs.splitCredit
                                : this.inputs.splitCash;
                        payments = [
                            {
                                type: this.selectedPaymentType,
                                amount: inputsSplit,
                                mada_callback: null,
                            },
                        ];
                    }
                    let data = {
                        payments: payments,
                    };
                    axios
                        .post(
                            `${this.companyId}/pos/orders/store-payment/${this.ORDER_ID}`,
                            data
                        )
                        .then((response) => {
                            if (response.data.success) {
                                this.hasPayed = true;
                                this.orderId = response.data.data.id;
                                this.orderNumber =
                                    response.data.data.document_number;
                                this.totalAmount = response.data.data.amount;
                                this.orderDate = response.data.data.order_date;
                                this.shareUrl = response.data.data.share_url;
                                this.$emit("orderPaymentCompleted");
                                this.getInvoice(this.orderId);
                                // this.$emit('closePaymentComponent', false);
                                return toastNotify(
                                    `${this.translations.success_add}`
                                        ? `${this.translations.success_add}`
                                        : "Successfully added",
                                    "success"
                                );
                            } else {
                                this.isPaying = false;
                                return toastNotify("Error!", "error");
                            }
                        })
                        .catch((error) =>
                            console.log(
                                `${this.translations.something_went_wrong}`
                                    ? `${this.translations.something_went_wrong}`
                                    : "Something went wrong",
                                error
                            )
                        );
                } else {
                    this.isPaying = true;
                    let itemsOrder = [];
                    let order = this.currentOrder;
                    let customer = order.customer;
                    for (let index = 0; index < order.orders.length; index++) {
                        let eachOrder = order.orders[index];
                        //
                        itemsOrder.push({
                            item_id: eachOrder.id,
                            quantity: eachOrder.quantity,
                            price: eachOrder.sale_price
                                ? eachOrder.sale_price
                                : eachOrder.price,
                            name: eachOrder.name,
                            description: null,
                            warehouse_id:
                                this.currentWarehouse != 0
                                    ? this.currentWarehouse
                                    : null,
                            tax_ids: eachOrder.tax_ids,
                            components: eachOrder.components,
                            item_modifiers_ids: eachOrder.item_modifiers_ids,
                            item_type: eachOrder.item_type,
                            barcode: eachOrder.barcode,
                        });
                    }
                    let date = new Date();
                    let payments = [];
                    if (this.selectedPaymentType === "split") {
                        payments = [
                            {
                                type: "credit-card",
                                amount: this.inputs.splitCredit,
                                nami_callback:
                                    nami_callback !== "" ? nami_callback : "",
                            },
                            {
                                type: "cash",
                                amount: this.inputs.splitCash,
                                nami_callback: "",
                            },
                        ];
                    } else {
                        let inputsSplit =
                            this.selectedPaymentType === "credit-card"
                                ? this.inputs.splitCredit
                                : this.inputs.splitCash;
                        payments = [
                            {
                                type: this.selectedPaymentType,
                                amount: inputsSplit,
                                mada_callback:
                                    nami_callback !== "" ? nami_callback : "",
                            },
                        ];
                    }
                    let PENDING_ORDER_ID = {};
                    if (this.PENDING_ORDER_ID != null) {
                        PENDING_ORDER_ID = {
                            PENDING_ORDER_ID: this.PENDING_ORDER_ID,
                        };
                    }
                    let data = {
                        type: "pos-order",
                        company_id: this.companyId,
                        status: "processed",
                        options:
                            this.topcategory == "F&B" ? this.order_options : "",
                        issued_at: `${date.getFullYear()}-${
                            date.getMonth() + 1
                        }-${date.getDate()} ${date.getHours()}:${date.getMinutes()}:${date.getSeconds()}`,
                        due_at: `${date.getFullYear()}-${
                            date.getMonth() + 1
                        }-${date.getDate()} ${date.getHours()}:${date.getMinutes()}:${date.getSeconds()}`,
                        items: itemsOrder,
                        payments: payments,
                        contact_name: customer.name,
                        customer_id: customer.id ? customer.id : null,
                        change: this.inputs.change,
                        discount_type: "percentage",
                        discount: this.discountRate,
                        ...PENDING_ORDER_ID,
                        notes: this.notes,
                        payment_provider: nami_callback !== "" ? "WEB:NAMI" : "WEB",
                    };
                    if (order.orders.length > 0) {
                        axios
                            .post(`${this.companyId}/pos/orders`, data)
                            .then((response) => {
                                if (response.data.success) {
                                    for (
                                        let index = 0;
                                        index < order.orders.length;
                                        index++
                                    ) {
                                        this.$emit(
                                            "removeOrder",
                                            order.orders[index].id
                                        );
                                    }
                                    this.hasPayed = true;
                                    this.orderId = response.data.data.id;
                                    this.orderNumber =
                                        response.data.data.document_number;
                                    this.totalAmount =
                                        response.data.data.amount;
                                    this.orderDate =
                                        response.data.data.order_date;
                                    this.shareUrl =
                                        response.data.data.share_url;
                                    this.$emit("orderPaymentCompleted");
                                    this.getInvoice(this.orderId);
                                    // this.$emit('closePaymentComponent', false);
                                    return toastNotify(
                                        `${this.translations.success_add}`
                                            ? `${this.translations.success_add}`
                                            : "Successfully added",
                                        "success"
                                    );
                                } else {
                                    this.isPaying = false;
                                    return toastNotify("Error!", "error");
                                }
                            })
                            .catch((error) =>
                                console.log(
                                    `${this.translations.something_went_wrong}`
                                        ? `${this.translations.something_went_wrong}`
                                        : "Something went wrong",
                                    error
                                )
                            );
                    } else {
                        this.isPaying = false;
                        return toastNotify(
                            `${this.translations.no_products_selected}`
                                ? `${this.translations.no_products_selected}`
                                : "Products are not selected !",
                            "error"
                        );
                    }
                }
            }
        },

        async makeNamiPayment() {
            const namiService = new NamiPaymentGatewayService();
            this.isPaying = true;
            this.isPayingThroughTerminal = true;

            // console.log(TransactionStatus[0]);

            try {
                this.validatePaymentInputs();

                const connectPayload = {
                    ip: window.nami_terminal_ip ?? "",
                    port: window.nami_terminal_port ?? "",
                };
                const isConnected = await namiService.checkConnection(
                    connectPayload
                );

                if (isConnected) {
                    const transDate = this.createNamiDateFormat();

                    const registerStatus = await this.checkAndRegisterSession(
                        transDate
                    );

                    if (registerStatus) {
                        const purchaseResult = await this.performPurchase(
                            transDate
                        );
                        this.result_res = purchaseResult;
                        this.makePayment([purchaseResult]);
                    }
                }
            } catch (error) {
                toastNotify(error.message || "An error occurred", "error");
            } finally {
                this.isPaying = false;
                this.isPayingThroughTerminal = false;
            }
        },

        validatePaymentInputs() {
            if (
                !["cash", "credit-card", "split"].includes(
                    this.selectedPaymentType
                )
            ) {
                throw new Error(
                    this.translations.valid_payment_type_is_required ||
                        "A valid payment type is required"
                );
            }

            if (
                this.selectedPaymentType === "split" &&
                (!this.inputs.splitCash || this.inputs.splitCash === "0")
            ) {
                throw new Error(
                    this.translations.cash_amount_is_required ||
                        "Cash amount is required!"
                );
            }

            if (
                this.selectedPaymentType === "split" &&
                (!this.inputs.splitCredit || this.inputs.splitCredit === "0")
            ) {
                throw new Error(
                    this.translations.card_amount_is_required ||
                        "Card amount is required!"
                );
            }

            if (this.inputs.remaining !== 0) {
                throw new Error(
                    this.translations.remainder_should_be_zero ||
                        `Remainder should be zero${this.inputs.remaining}`
                );
            }
        },

        createNamiDateFormat() {
            const date = new Date();
            return `${("0" + date.getDate()).slice(-2)}${(
                "0" +
                (date.getMonth() + 1)
            ).slice(-2)}${date.getFullYear().toString().substr(-2)}${(
                "0" + date.getHours()
            ).slice(-2)}${("0" + date.getMinutes()).slice(-2)}${(
                "0" + date.getSeconds()
            ).slice(-2)}`;
        },

        async checkAndRegisterSession(transDate) {
            const namiService = new NamiPaymentGatewayService();
            // const registerStatus =
            //     await namiService.checkRegisterStatusOrStartSession({
            //         cashRegisterNo: window.nami_cash_register_no,
            //         date: transDate,
            //         ecrReferenceNo: window.nami_ecr_reference_no,
            //         txnType: 24,
            //     });

            // if (!registerStatus) {
            const registerPayload = {
                date: transDate,
                ecrReferenceNo: window.nami_ecr_reference_no,
                amount: "001",
                cashBackAmount: "0",
                txnType: 17,
            };

            const registerStatus = await namiService.registerTransaction(
                registerPayload
            );

            console.log("registerStatus", registerStatus);

            // await namiService.checkRegisterStatusOrStartSession({
            //     cashRegisterNo: window.nami_cash_register_no,
            //     date: transDate,
            //     ecrReferenceNo: window.nami_ecr_reference_no,
            //     txnType: 18,
            // });

            // }

            return registerStatus;
        },

        async performPurchase(transDate) {
            const namiService = new NamiPaymentGatewayService();
            const purchasePayload = {
                // cashRegisterNo: window.nami_cash_register_no,
                date: transDate,
                ecrReferenceNo: window.nami_ecr_reference_no,
                amount: (this.inputs.splitCredit * 100).toFixed(0),
                cashBackAmount: "0",
                txnType: 0,
            };

            return await namiService.registerTransaction(purchasePayload, true);
        },

        async sendPayLink() {
            let itemsOrder = [];
            let order = this.currentOrder;
            let customer = order.customer;

            for (let index = 0; index < order.orders.length; index++) {
                let eachOrder = order.orders[index];
                itemsOrder.push({
                    item_id: eachOrder.id,
                    quantity: eachOrder.quantity,
                    price: eachOrder.price,
                    name: eachOrder.name,
                    description: null,
                    warehouse_id:
                        this.currentWarehouse != 0
                            ? this.currentWarehouse
                            : null,
                    tax_ids: eachOrder.tax_ids,
                    components: eachOrder.components,
                    item_type: eachOrder.item_type,
                });
            }

            let date = new Date();

            date = `${date.getFullYear()}-${("0" + date.getMonth() + 1).slice(
                -2
            )}-${("0" + date.getDate()).slice(-2)} ${(
                "0" + date.getHours()
            ).slice(-2)}:${("0" + date.getMinutes()).slice(-2)}:${(
                "0" + date.getSeconds()
            ).slice(-2)}`;
            date = String(date);

            let data = {
                items: itemsOrder,
                payments: [
                    {
                        type: "pay-tabs",
                        amount: this.inputs.remaining,
                    },
                ],
                discount_type: "normal",
                issued_at: date,
                due_at: date,
                customer_id: customer.id ? customer.id : null,
            };

            await axios
                .post(`${this.companyId}/pos/orders/sendpaylink`, data)
                .then((response) => {
                    if (response.data.success) {
                        for (
                            let index = 0;
                            index < order.orders.length;
                            index++
                        ) {
                            this.$emit("removeOrder", order.orders[index].id);
                        }

                        this.orderId = response.data.data.item.id;
                        this.orderNumber =
                            response.data.data.item.document_number;
                        this.totalAmount = response.data.data.item.amount;
                        this.orderDate = response.data.data.item.order_date;
                        this.shareUrl = response.data.data.item.share_url;
                        this.pay_link = response.data.data.item.pay_link;
                    } else {
                        this.isSendingPayLink = false;
                        return toastNotify(
                            this.translations.error
                                ? this.translations.error
                                : "Error",
                            "error"
                        );
                    }
                })
                .catch((error) => console.log(error));

            window.open(this.sendPayLinkWhatsApp(this.paytabsPhone), "_blank");
        },
        sendPayLinkWhatsApp(phone) {
            let rtn = "";

            let message =
                "Dear Customer,%0A%0A Here is the invoice {{invoice_id}} amounting in {{total_amount}} from {{company_name}} on {{invoice_date}},  %0A please click on the link below to process the payment %0A%0A" +
                this.pay_link;
            let replacements = {
                invoice_id: this.orderNumber,
                total_amount: this.totalAmount + " " + this.currency.symbol,
                company_name: this.companyName,
                invoice_date: this.orderDate,
            };
            const result = message.replace(/\{\{([^}]+)\}\}/g, (_, key) => {
                return replacements[key];
            });
            let api_url = "https://api.whatsapp.com/send/";
            api_url += "?phone=" + phone + "";
            api_url += "&text=" + result + "&type=phone_number";
            rtn = api_url;
            return rtn;
        },

        async checkPaytabsPayment() {
            this.isPaying = true;

            await axios
                .get(
                    `${this.companyId}/pos/orders/paylink/status/${this.orderId}`
                )
                .then((response) => {
                    console.log(response.data.success);
                    if (response.data.success) {
                        this.isPaying = false;
                        this.$emit("orderPaymentCompleted");
                        this.getInvoice(this.orderId);

                        this.hasPayed = true;
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.isPaying = false;

                    return toastNotify(
                        this.translations.payment_not_found
                            ? this.translations.payment_not_found
                            : "Payment not found",
                        "error"
                    );
                });

            this.isPaying = false;
        },

        getInvoice(id) {
            this.isLoadingInvoice = true;
            axios
                .get(`${this.companyId}/pos/receipts/${id}`)
                .then((response) => {
                    this.invoiceHtml = response.data;
                })
                .finally(() => {
                    this.isLoadingInvoice = false;
                });
        },

        printReceipt(orderId) {
            if (!this.isLoadingInvoice) {
                var lastOrderElement = document.querySelector("#print-receipt");
                if (lastOrderElement) {
                    // Check if the content window is valid
                    var contentWindow = lastOrderElement.contentWindow;

                    if (contentWindow) {
                        // Call the print() function
                        contentWindow.print();
                    }
                } else {
                    window.open(
                        `${this.companyId}/pos/receipts/${orderId}/print`
                    );
                }
            } else {
                window.open(`${this.companyId}/pos/receipts/${orderId}/print`);
            }
        },

        isItemsAvaliableToWarehouse() {
            for (let i = 0; i < this.currentOrder.orders.length; i++) {
                if (
                    !Object.values(
                        this.currentOrder.orders[i].warehouse_ids
                    ).includes(this.currentWarehouse)
                ) {
                    this.itemsNotAvailable = true;
                    this.alert = true;
                    break;
                }
            }
        },
        alertContinue() {
            this.alert = false;
        },
        alertCancel() {
            this.alert = false;
            this.$emit("closePaymentComponent", false);
        },
    },

    created() {
        this.isItemsAvaliableToWarehouse();
    },
};
</script>
<style lang="scss"></style>
