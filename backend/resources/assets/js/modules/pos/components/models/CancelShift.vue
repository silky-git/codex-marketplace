<template>
    <div class="">
        <Modal @closeModalComponent="(value) => this.$emit('closeCancelShiftComponent', value)">
            <!-- Loader -->
            <div v-if="loadingCurrentShift" class="flex justify-center p-4">
                <div role="status">
                    <svg class="inline w-10 h-10 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                        viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                            fill="currentColor" />
                        <path
                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                            fill="currentFill" />
                    </svg>
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
            <!-- Loader Ends -->
            <div v-if="!loadingCurrentShift" class="space-y-4 p-8">
                <!-- Header -->
                <div class="space-y-2 w-full relative">
                    <h1 class="font-bold text-schemePrimary-blue capitalize text-2xl text-center">{{
                    (translations.close_shift.title)? translations.close_shift.title
                    :'Close Shift'}}</h1>
                    <p class="text-center text-base capitalize pt-1" v-if="shiftPeriodsEnabled">
                       {{ (translations.close_shift.cant_close)? translations.close_shift.cant_close
                        :"Can't close the shift before the shift end time"}}
                    </p>
                    <p class="text-center text-base capitalize pt-1">
                        <span>{{ summary.startDate }}</span>
                        -
                        <span>{{ summary.nowDate }}</span>
                    </p>
                </div>
                <!-- Header Ends -->

                <!-- Card -->
                <div class="flex flex-col space-y-5">
                    <CancelShiftLineItem :currentlang="currentlang" :name=" `${translations.close_shift.branch_name}`? `${translations.close_shift.branch_name}` : 'Branch Name' " :value="summary.warehouses" />
                    <CancelShiftLineItem style="margin-top: 8px" :currentlang="currentlang" :name=" `${translations.close_shift.user_name}`? `${translations.close_shift.user_name}` : 'User Name' " :value="summary.user" />

                    <hr class="mt-10 mb-4 border border-schemePrimary-blue" />

                    <!-- Open Amount -->
                    <div class="flex justify-between" style="margin-top: 8px">
                        <span class="text-schemePrimary-blue font-bold capitalize">{{ translations.close_shift.open_amount ? translations.close_shift.open_amount : 'Open Amount' }}</span>
                            <span class="capitalize">
                                <money name="open_amount" :value="summary.open_amount" type="" v-bind="{
                                decimal: currency.decimal_mark,
                                thousands: currency.thousands_separator,
                                prefix: (currency.symbol_first) ? currency.symbol : '',
                                suffix: (!currency.symbol_first) ? currency.symbol : '',
                                precision: (currency.precision),
                                masked: false
                            }" masked disabled :class="`disabled-money ${currentlang == 'ar-SA' ? 'text-left' : 'text-right'}`"></money>
                        </span>
                    </div>

                    <!-- Cash income amount -->
                    <div class="flex justify-between mt-1" style="margin-top: 8px">
                        <span class="text-schemePrimary-blue font-bold capitalize">{{ `${translations.close_shift.cash_income_amount}` ? `${translations.close_shift.cash_income_amount}` : 'Cash Sales' }}</span>
                            <span class="capitalize">
                                <money name="cash_income_amount" :value="summary.totals.cash_income_amount" type="" v-bind="{
                                decimal: currency.decimal_mark,
                                thousands: currency.thousands_separator,
                                prefix: (currency.symbol_first) ? currency.symbol : '',
                                suffix: (!currency.symbol_first) ? currency.symbol : '',
                                precision: (currency.precision),
                                masked: false
                            }" masked disabled :class="`disabled-money ${currentlang == 'ar-SA' ? 'text-left' : 'text-right'}`"></money>
                        </span>
                    </div>

                    <!-- Card income amount -->
                    <div class="flex justify-between mt-1" style="margin-top: 8px">
                        <span class="text-schemePrimary-blue font-bold capitalize">{{ `${translations.close_shift.card_income_amount}` ? `${translations.close_shift.card_income_amount}` : 'Card Sales' }}</span>
                            <span class="capitalize">
                                <money name="card_income_amount" :value="summary.totals.card_income_amount" type="" v-bind="{
                                decimal: currency.decimal_mark,
                                thousands: currency.thousands_separator,
                                prefix: (currency.symbol_first) ? currency.symbol : '',
                                suffix: (!currency.symbol_first) ? currency.symbol : '',
                                precision: (currency.precision),
                                masked: false
                            }" masked disabled :class="`disabled-money ${currentlang == 'ar-SA' ? 'text-left' : 'text-right'}`"></money>
                        </span>
                    </div>

                    <!-- Cash change amount -->
                    <div class="flex justify-between mt-1" style="margin-top: 8px">
                        <span class="text-schemePrimary-blue font-bold capitalize">{{ `${translations.close_shift.cash_expense_amount}` ? `${translations.close_shift.cash_expense_amount}` : 'Cash Change' }}</span>
                            <span class="capitalize">
                                <money name="cash_change" :value="summary.totals.cash_expense_amount" type="" v-bind="{
                                decimal: currency.decimal_mark,
                                thousands: currency.thousands_separator,
                                prefix: (currency.symbol_first) ? currency.symbol : '',
                                suffix: (!currency.symbol_first) ? currency.symbol : '',
                                precision: (currency.precision),
                                masked: false
                            }" masked disabled :class="`disabled-money ${currentlang == 'ar-SA' ? 'text-left' : 'text-right'}`"></money>
                        </span>
                    </div>

                    <!-- Refund Amount -->
                    <div class="flex justify-between mt-1" style="margin-top: 8px">
                        <span class="text-schemePrimary-blue font-bold capitalize">{{ translations.close_shift.refund_amount ? translations.close_shift.refund_amount : 'Refund Amount' }}</span>
                            <span class="capitalize">
                                <money name="refund_amount" :value="summary.refund_amount" type="" v-bind="{
                                decimal: currency.decimal_mark,
                                thousands: currency.thousands_separator,
                                prefix: (currency.symbol_first) ? currency.symbol : '',
                                suffix: (!currency.symbol_first) ? currency.symbol : '',
                                precision: (currency.precision),
                                masked: false
                            }" masked disabled :class="`disabled-money ${currentlang == 'ar-SA' ? 'text-left' : 'text-right'}`"></money>
                        </span>
                    </div>

                    <!-- Total sales -->
                    <div class="flex justify-between mt-1" style="margin-top: 8px">
                        <span class="text-schemePrimary-blue font-bold capitalize">{{ `${translations.close_shift.total_sales}` ? `${translations.close_shift.total_sales}` : 'Total Sales' }}</span>
                            <span class="capitalize">
                                <money name="total_amount" :value="summary.closing_amount" type="" v-bind="{
                                decimal: currency.decimal_mark,
                                thousands: currency.thousands_separator,
                                prefix: (currency.symbol_first) ? currency.symbol : '',
                                suffix: (!currency.symbol_first) ? currency.symbol : '',
                                precision: (currency.precision),
                                masked: false
                            }" masked disabled :class="`disabled-money ${currentlang == 'ar-SA' ? 'text-left' : 'text-right'}`"></money>
                        </span>
                    </div>
                </div>
                <!-- Card Ends -->

                <!-- Buttons -->
                <div class="grid grid-cols-2 gap-6">
                    <button type="button" @click="$emit('closeCancelShiftComponent', false)" :disabled="shouldClose"
                        class="px-6 py-1 text-lg capitalize rounded font-semibold shadow-sm border border-schemePrimary-blue hover:text-white hover:bg-schemePrimary-blue text-schemePrimary-blue">
                        {{ (translations.back)? translations.back
                        :'go back'}}
                    </button>
                    <button type="submit" @click="closeShift()"
                        class="px-6 py-1 text-lg rounded font-semibold bg-schemeSecondary-green text-white capitalize flex gap-2 justify-center"
                        :disabled="isClosingShift || (!shouldClose && shiftPeriodsEnabled)">
                        <span v-if="isClosingShift">
                            <svg role="status" class="inline mr-2 w-4 h-4 text-gray-200 animate-spin dark:text-gray-600"
                                viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                    fill="currentColor" />
                                <path
                                    d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                    fill="#1C64F2" />
                            </svg>
                        </span>
                        <span v-if="!isClosingShift">{{ (translations.close_shift.title)? translations.close_shift.title
                        :'Close Shift'}}</span>
                    </button>
                </div>
                <!-- Buttons Ends -->
            </div>
        </Modal>
    </div>
</template>
<script>
import CancelShiftLineItem from './../partials/CancelShiftLineItem'
import Modal from './../partials/ModalComponent'
import { Money } from 'v-money';
export default {
    props: {
        companyName: { type: String, default: "" },
        companyId: { type: String | Number, required: true },
        currentlang: { type: String, default: "" },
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
        shouldClose: { type: Boolean, default: false },
        shiftPeriodsEnabled: { type: Boolean, default: false },

    },
    components: {
        CancelShiftLineItem,
        Modal,
        Money
    },
    data() {
        return {
            summary: [],
            loadingCurrentShift: false,
            isClosingShift: false,

        }
    },
    created() {
        this.currentShift();
    },

    methods: {
        async currentShift() {
            this.loadingCurrentShift = true;
            await axios.get(`${this.companyId}/pos/cash-register/summary`)
                .then((response) => {
                    this.summary = response.data;
                    this.loadingCurrentShift = false;
                })
                .catch((error) => {
                    console.log('error', error)
                    this.loadingCurrentShift = false;
                })
        },

        async closeShift() {
            this.isClosingShift = true;
            await axios.post(`${this.companyId}/pos/cash-register-close`, this.summary)
                .then((response) => {
                    window.open(response.data.redirect, "_self");
                    this.isClosingShift = false;
                })
                .catch((error) => {
                    console.log('error', error)
                    this.isClosingShift = false;
                })
        }
    }
}
</script>
