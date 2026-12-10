<template>
    <div class="p-4 space-y-2 h-full">
        <div class="w-full relative">
            <h1 class="text-3xl font-bold text-schemePrimary-blue text-center my-4 mx-auto capitalize">
                {{ (translations.receipt)? translations.receipt
                :'receipt'}}
            </h1>

            <button type="button" @click="$emit('newOrderEvent')"
                class="absolute capitalize left-3 -top-2 py-2 px-3 font-medium border border-schemePrimary-blue text-schemePrimary-blue shadow rounded text-lg flex justify-center">
                {{ (translations.new_orders)? translations.new_orders
                :'new orders'}}
            </button>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-2 gap-6 h-full overflow-y-hidden">
            <!-- LHS -->
            <div class="h-full flex flex-col relative space-y-5 p-3">

                <div class="h-4/6 flex">
                    <div class="space-y-4 my-auto">
                        <!-- Field -->
                        <div class="relative space-y-2">
                            <label class="text-left font-semibold capitalize text-gray-900 text-sm" for="">{{
                            (translations.do_want_send_email_phone_recipt)? translations.do_want_send_email_phone_recipt
                            :'do you want your receipt to be emailed or sent to your WhatsApp?'}}</label>
                            <input type="text"
                                class="w-full px-4 py-2 border border-schemePrimary-blue rounded placeholder:text-sm"
                                v-model="form.input" :placeholder="(translations.enter_email_phone)? translations.enter_email_phone
                                :'Enter Email or Phone 966xx...'" />
                        </div>
                        <!-- Field Ends -->

                        <!-- Buttons -->
                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" @click="send()"
                                class="capitalize left-3 p-2 bg-schemePrimary-blue text-white rounded text-base flex justify-center">
                                <span class="my-auto">
                                    {{ (translations.send_email)? translations.send_email
                                    :'send email'}}
                                </span>
                            </button>
                            <a v-bind:href="sendWhatsapp()" target="__blank"
                                class="capitalize left-3 p-2 bg-schemeSecondary-green text-white rounded text-base flex justify-center">
                                <span class="my-auto">
                                    {{ (translations.send_whatsapp)? translations.send_whatsapp
                                    :'send WhatsApp'}}
                                </span>
                            </a>
                        </div>
                        <!-- Buttons End -->

                    </div>
                </div>

                <div class="h-2/6 flex" v-if="this.route != 'sellreturn'">
                    <!-- Print Button -->
                    <button type="button" @click="handlePrint"
                        class="w-full capitalize my-auto p-2 border border-schemePrimary-blue text-schemePrimary-blue rounded text-lg flex justify-center gap-3">
                        <span class="my-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                            </svg>
                        </span>
                        <span class="my-auto">{{ (translations.print_receipt)? translations.print_receipt
                        :'print receipt'}}</span>
                    </button>
                    <!-- Print Button Ends -->
                </div>
            </div>
            <!-- LHS Ends -->
            <!-- RHS -->
            <div class="h-full overflow-y-auto p-6 left-pane">
                <iframe v-if="!isLoadingInvoice"
                    class="h-full overflow-y-auto scrollbar scrollbar-hidden-x w-full shadow-lg border rounded-xl"
                    id="print-receipt" 
                    :srcdoc="invoiceHtml" frameborder="0"></iframe>
                <!-- Loader -->
                <div v-if="isLoadingInvoice" class="flex justify-center p-4 m-auto">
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
            </div>
            <!-- RHS Ends -->
        </div>
        <!-- Main Content Ends -->

    </div>
</template>

<script>
import toastNotify from '../../mixins/notification.js'

export default {
    props: {
        companyName: { type: String, default: "" },
        companyId: { type: String | Number, required: true },
        document_type: { type: String, default: 'pos-order' },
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
        invoiceHtml: { default: '' },
        isLoadingInvoice: { type: Boolean, required: false, default: false },
        orderId: { type: Number, required: true },
        orderNumber: { type: String, required: true },
        totalAmount: { default: 0, required: true },
        orderDate: { default: "", required: true },
        shareUrl: { default: "", required: true },
        route: { type: String, default: "", required: true }
    },
    data() {
        return {
            isLoading: false,
            send_type: "",
            form: {
                input: "",
            }
        }
    },
    methods: {
        handlePrint() {
            if (this.document_type === 'credit-note') {
                window.open(`/${this.companyId}/credit-debit-notes/credit-notes/${this.orderId}/print`);
            } else {
                this.$emit('printReceipt', this.orderId);
            }
        },
        send() {
            axios.post(`${url}/pos/${this.route}/${this.orderId}/send`, {
                email: this.form.input
            })
                .then(response => {
                    let data = response.data;
                    if (data.error) {
                        return toastNotify(data.message, 'error');
                    }
                    this.form.input = "";
                    return toastNotify(`${this.translations.success_add}` ? `${this.translations.success_add}` : 'Successfully added', 'success');
                })
                .catch((error) => console.log('Error', error))
        },
        sendWhatsapp() {
            let rtn = "";
            let check_valid_phone = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/im.test(this.form.input);
            if (this.form.input && check_valid_phone) {
                let message = "Dear Customer,%0A%0A Here is the invoice {{invoice_id}} amounting in {{total_amount}} from {{company_name}} on {{invoice_date}},  %0A please click on the link below for more information %0A%0A" + this.shareUrl;
                let replacements = { "invoice_id": this.orderNumber, "total_amount": this.totalAmount + " " + this.currency.symbol, "company_name": this.companyName, "invoice_date": this.orderDate }
                const result = message.replace(/\{\{([^}]+)\}\}/g, (_, key) => {
                    return replacements[key];
                });
                let api_url = "https://api.whatsapp.com/send/";
                api_url += "?phone=" + this.form.input + "";
                api_url += "&text=" + result + "&type=phone_number";
                rtn = api_url;
            }
            return rtn;
        }

    },
    created() {

    }

}
</script>
