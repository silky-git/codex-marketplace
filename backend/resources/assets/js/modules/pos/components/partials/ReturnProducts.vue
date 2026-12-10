<template>
    <div>
        <!-- Loader -->
        <div v-if="isLoading" class="flex justify-center p-4 dark:bg-schemePrimary-black dark:text-white">
            <div role="status" class="dark:bg-schemePrimary-black dark:text-white">
                <svg
                    class="inline w-10 h-10 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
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
        </div>
        <!-- Loader Ends -->

        <!-- Section One -->
        <div
            v-if="!isLoaded.one && !isLoading"
            class="space-y-4 relative p-4 w-96 h-90 dark:bg-schemePrimary-black dark:text-white"
        >
            <h1
                class="text-3xl font-bold text-schemePrimary-blue dark:text-white text-center my-12 md:my-8 mx-auto capitalize"
            >
                {{
                    translations.sell_returns.title
                        ? translations.sell_returns.title
                        : "sell returns"
                }}
            </h1>
            <div class="mx-auto px-5">
                <form action="w-3/6">
                    <div class="space-y-4">
                        <div class="relative space-y-1">
                            <label
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                class="text-sm block mb-4"
                                for=""
                                >{{
                                    translations.sell_returns.enter_invoice
                                        ? translations.sell_returns
                                              .enter_invoice
                                        : "Enter the invoice number"
                                }}</label
                            >
                            <input
                                type="text"
                                id="text"
                                v-model="invoiceNumber"
                                required
                                class="w-full p-2 border text-sm border-gray-200 rounded-sm shadow-sm dark:bg-black"
                                :placeholder="
                                    `${translations.sell_returns.invoice_number}`
                                        ? `${translations.sell_returns.invoice_number}`
                                        : 'Invoice Number'
                                "
                            />
                            <button
                                type="button"
                                :class="`absolute inset-y-0 p-2 inline-flex justify-center ${currentlang == 'ar-SA' ? 'left-0' : 'right-0'}`"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.5"
                                    stroke="currentColor"
                                    class="w-6 h-6 mt-auto"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z"
                                    />
                                </svg>
                            </button>
                        </div>
                        <button
                            type="button"
                            @click="getInvoice(invoiceNumber)"
                            class="w-full inline-flex capitalize justify-center gap-2 px-5 py-2 font-medium text-white bg-schemeSecondary-green rounded-md"
                        >
                            {{
                                translations.continue
                                    ? translations.continue
                                    : "continue"
                            }}
                        </button>
                    </div>

                    <button
                        type="button"
                        @click="$emit('closeReturnProductsComponent', false)"
                        class="w-full capitalize mt-4 mb-6 inline-flex justify-center gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-schemePrimary-blue dark:border-white hover:text-white dark:text-white hover:bg-schemePrimary-blue rounded-md"
                    >
                        {{
                            translations.cancel ? translations.cancel : "cancel"
                        }}
                    </button>
                </form>
            </div>
        </div>
        <!-- Section One Ends -->

        <!-- Section Two -->
        <div
            v-if="isLoaded.two && !isLoading"
            class="space-y-2 p-4 h-[30rem]"
            style="width: 748px"
        >
            <h1
                class="text-3xl font-bold text-schemePrimary-blue text-center my-4 mx-auto capitalize"
            >
                {{
                    translations.sell_returns.return
                        ? translations.sell_returns.return
                        : "returns"
                }}
            </h1>
            <div
                class="w-full h-full grid grid-cols-2 divide-x-2 overflow-hidden" dir="ltr"
            >
                <!-- LHS -->
                <div class="w-full h-full p-4 space-y-2 flex flex-col">
                    <CancelShiftLineItem
                        :currentlang="currentlang"
                        :name="
                            translations.sell_returns.invoice_no
                                ? translations.sell_returns.invoice_no
                                : 'Invoice No'
                        "
                        :value="invoice.order.document_number"
                    />
                    <CancelShiftLineItem
                        :currentlang="currentlang"
                        :name="
                            translations.sell_returns.customer_name
                                ? translations.sell_returns.customer_name
                                : 'Customer Name'
                        "
                        :value="invoice.order.contact_name"
                    />
                    <CancelShiftLineItem
                        :currentlang="currentlang"
                        :name="
                            translations.sell_returns.date
                                ? translations.sell_returns.date
                                : 'Date'
                        "
                        :value="invoice.order.issued_at"
                    />
                    <hr class="border border-schemePrimary-blue border-t-0" />
                    <CancelShiftLineItem
                        :currentlang="currentlang"
                        :name="
                            translations.sell_returns.served_by
                                ? translations.sell_returns.served_by
                                : 'Served By'
                        "
                        :value="invoice.order.created_by"
                    />
                    <CancelShiftLineItem
                        :currentlang="currentlang"
                        :name="
                            translations.sell_returns.paid
                                ? translations.sell_returns.paid
                                : 'Paid'
                        "
                        :value="`${invoice.order.amount}
                    ${currency.code ? currency.code : currency.symbol}`"
                    />
                    <!-- <CancelShiftLineItem name="Remaining" value="0.00 SR" />-->
                    <CancelShiftLineItem
                        :currentlang="currentlang"
                        :name="
                            translations.sell_returns.discount
                                ? translations.sell_returns.discount
                                : 'Discount'
                        "
                        :value="`${
                            this.invoice.order.discount
                                ? parseFloat(
                                      this.invoice.order.discount
                                  ).toFixed(currency.precision)
                                : '0'
                        }
                    ${currency.code ? currency.code : currency.symbol}`"
                    />
                    <hr class="border border-schemePrimary-blue border-t-0" />
                    <CancelShiftLineItem
                        :currentlang="currentlang"
                        class="flex justify-between pb-4"
                        :name="
                            translations.sell_returns.total_refund
                                ? translations.sell_returns.total_refund
                                : 'Total Refund'
                        "
                        :value="`${this.refundAmount.toFixed(
                            currency.precision
                        )}
                    ${currency.code ? currency.code : currency.symbol}`"
                    />

                    <!-- Buttons -->
                    <button
                        type="button"
                        @click="createReturn()"
                        :disabled="this.refundAmount == 0 ? true : false"
                        class="px-6 py-2 rounded font-semibold text-white capitalize"
                        :class="{
                            'bg-schemeSecondary-green': !(
                                this.refundAmount == 0
                            ),
                            'bg-gray-400': this.refundAmount == 0,
                        }"
                    >
                        {{
                            translations.sell_returns.return
                                ? translations.sell_returns.return
                                : "return"
                        }}
                    </button>
                    <button
                        type="button"
                        @click="
                            isLoaded.one = false;
                            isLoaded.two = false;
                        "
                        class="px-6 py-2 inline-flex justify-center gap-2 capitalize rounded font-semibold shadow-sm border border-schemePrimary-blue hover:text-white hover:bg-schemePrimary-blue text-schemePrimary-blue"
                    >
                        <span class="my-auto">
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
                                    d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"
                                />
                            </svg>
                        </span>
                        <span class="my-auto">
                            {{ translations.back ? translations.back : "back" }}
                        </span>
                    </button>

                    <!-- Buttons Ends -->
                </div>
                <!-- LHS Ends -->
                <!-- RHS -->
                <div class="w-full h-5/6 p-4 overflow-y-auto scrollbar">
                    <label class="relative text-gray-400 focus-within:text-gray-600 block">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor" class="bi bi-upc w-8 h-8 absolute top-2 right-3 text-schemeTertiary-green"
                            viewBox="0 0 16 16">
                             <path d="M3 4.5a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0v-7zm2 0a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0v-7zm2 0a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0v-7zm2 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-7zm3 0a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0v-7z"/>
                        </svg>
                        <input
                            class="form-input rounded border border-gray-200 py-3 px-3 bg-white placeholder-gray-400 text-gray-500 appearance-none w-full block  focus:outline-none"
                            type="text"
                            name="search"
                            id="search"
                            :placeholder="translations.sell_returns.search_item"
                            @input="filterSearch();"
                            v-model="search"
                        >
                  </label>
                    <SellReturnOrderCard
                        v-for="(order, index) in items"
                        :key="index"
                        :element="index"
                        :item="order"
                        :currency="currency"
                        @increaseOrder="increaseProductOrder"
                        @decreaseOrder="decreaseProductOrder"
                        :translations="translations"
                    />
                    <div v-if="this.invoice.items.length == 0" class="bg-blue-100 text-blue-700 px-4 py-3" role="alert">
                        <span class="block sm:inline">{{ this.translations.sell_returns.no_items_to_return ? this.translations.sell_returns.no_items_to_return : "No Items To Return" }}</span>
                    </div>
                </div>
                <!-- RHS Ends -->
            </div>
        </div>
        <!-- Section Two Ends -->

        <!-- Section three -->
        <div
            v-if="isLoaded.three && !isLoading"
            class="space-y-2 p-4 h-[40rem]"
            style="width: 820px"
        >
            <InvoiceReceipt
                :companyName="companyName"
                :companyId="companyId"
                :currency="currency"
                :invoiceHtml="invoiceHtml"
                :translations="translations"
                @newOrderEvent="$emit('closeReturnProductsComponent', false)"
                :orderId="orderId"
                @printReceipt="printReceipt"
                :isLoadingInvoice="isLoadingInvoice"
                :orderNumber="orderNumber"
                :totalAmount="totalAmount"
                :orderDate="orderDate"
                :shareUrl="shareUrl"
                :route="route"
                :document_type="'credit-note'"
            />
        </div>
        <!-- Section three Ends -->
    </div>
</template>
<script>
import CancelShiftLineItem from "./CancelShiftLineItem";
import SellReturnOrderCard from "./SellReturnOrderCard.vue";
import Modal from "./ModalComponent";
import toastNotify from "./../../mixins/notification.js";
import InvoiceReceipt from "./Receipt.vue";

export default {
    components: {
        CancelShiftLineItem,
        Modal,
        SellReturnOrderCard,
        InvoiceReceipt,
    },
    props: {
        companyName: { type: String, default: "" },
        companyId: { type: String | Number, required: true },
        currentlang: { type: String, default: "" },
        order_invoice_number: { type: String | Number, required: false },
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
        currentWarehouse: { type: String | Number, required: true, default: null },
    },
    methods: {
        filterSearch() {
            this.items = this.invoice.items.filter( item => {
                if ( item.barcode != null )
                {
                    return item.name.toLowerCase().includes(this.search.toLowerCase()) || item.barcode.toLowerCase().includes(this.search.toLowerCase())
                } else {
                    return item.name.toLowerCase().includes(this.search.toLowerCase())
                }
        })
       },
        async getInvoice(invoice_number) {
            this.isLoading = true;
            await axios.post(`${this.companyId}/pos/sellreturn`, { invoiceNumber: invoice_number,}).then((response) => {
                    if (response.data.success) {
                        this.invoice = response.data;
                        this.invoice.items = response.data.order.items;
                        this.invoice.items = this.invoice.items.filter((item) => item.quantity > 0);
                        this.invoice.items = this.invoice.items.filter((item) => item.returnable != 0);
                        this.items = this.invoice.items;

                        this.totals = response.data.order.totals;

                        // find totals and calculate discount percentage
                        this.getDiscountPercentage();
                        this.refundAmount = 0;

                        this.isLoaded.one = true;
                        this.isLoaded.two = true;
                    } else {
                        this.isLoaded.one = false;
                        this.isLoaded.two = false;
                        toastNotify(response.data.message, "error");
                    }
                    this.isLoading = false;
                })
                .catch((error) => {
                    this.isLoading = false;
                    this.isLoaded.one = false;
                });
            this.modifiers();

        },

        async createReturn() {
            this.isLoading = true;

            let return_items = this.getItems();
            return_items = return_items.filter((item) => item.quantity > 0);

            let payload = {
                order_number: this.invoice.order.document_number,
                items: return_items,
                discount: this.discount_percentage * 100,
                discount_type: 'percentage',
            }

            await axios.post(`${this.companyId}/pos/sellreturn/return`, payload)
                .then((response) => {
                    this.orderId = response.data.data.item.id;
                    this.orderNumber = response.data.data.item.document_number;
                    this.totalAmount = response.data.data.item.amount;
                    this.orderDate = response.data.data.item.order_date;
                    this.shareUrl = response.data.data.item.share_url;

                    this.isLoaded.two = false;
                    this.isLoaded.three = true;
                    this.isLoading = false;
                    this.invoice = response.data.data.item;
                    this.getCredit(this.orderId);
                })
                .catch((error) => console.log("error", error));
            this.isLoading = false;
        },

        getItems() {
            let ritems = this.invoice.items;

            ritems.forEach((item) => {

                // calculate price before discount
                item.price = (item.price / (1 - this.discount_percentage));
                console.log("Item Price Original", item.price);

                item.item_modifiers_ids.forEach((modifier) => {
                    item.price -= modifier.price;
                    console.log("Item Price modifier", item.price);

                });
                console.log("Item Price", item.price);

                if (
                    isNaN(item.refundqty) ||
                    item.refundqty == 0 ||
                    item.refundqty == undefined
                ) {
                    item.quantity = 0;
                    item.warehouse_id = this.currentWarehouse;
                } else {
                    item.quantity = item.refundqty;
                    item.warehouse_id = this.currentWarehouse;
                }
            });

            return ritems;
        },
        calculateTotals() {

            let total = 0;

            this.invoice.items.forEach((item) => {

                let vat = 0;

                // calculate price after discount
                let price = item.total / (item.quantity + item.returned_qty);

                // calculate TAX
                item.taxes.forEach(tax => {
                    let amount = tax.amount / (item.quantity + item.returned_qty);

                    let cart_quantity = (item.refundqty == undefined || isNaN(item.refundqty) || item.refundqty == 0  ? 0 : item.refundqty)

                    // vat += (tax.tax.rate / 100) * ( price  * (cart_quantity));
                    vat += amount * cart_quantity;

                });

                total += vat + (price ) * (isNaN(item.refundqty) || item.refundqty == 0 ? 0 : item.refundqty) ;

            });
            this.refundAmount = total;
        },

        modifiers(){
            this.invoice.items.forEach((item) => {
                item.item_modifiers_ids.forEach((modifier) => {
                    modifier.id = modifier.modifier_id;
                    modifier.price_with_discount = modifier.price;
                    modifier.price += modifier.discount;

                    modifier.quantity = modifier.quantity/ (item.quantity + item.returned_qty);

                });
            });
        },

        increaseProductOrder(item) {
            item.refundqty = isNaN(item.refundqty) ? 1 : item.refundqty + 1;
            item.refundqty = Math.max(0, item.refundqty);
            item.refundqty = Math.min(item.refundqty, item.quantity);

            this.calculateTotals();
        },

        decreaseProductOrder(item) {
            item.refundqty = isNaN(item.refundqty) ? 0 : item.refundqty - 1;
            item.refundqty = Math.max(0, item.refundqty);
            item.refundqty = Math.min(item.refundqty, item.quantity);

            this.calculateTotals();
        },

        getCredit(orderId) {
            this.orderId = orderId;
            this.isLoadingInvoice = true;
            axios
                .get(`${this.companyId}/pos/sellreturn/${this.orderId}`)
                .then((response) => {
                    this.invoiceHtml = response.data;
                    this.isLoadingInvoice = false;
                });
        },
        printReceipt(orderId) {
            window.open(`${this.companyId}/pos/sellreturn/${orderId}/print`);
        },

        getDiscountPercentage() {

            this.totals.tax = 0;

            this.totals.map( (total) => {
                if (total.code == "tax") {
                    this.totals.tax += total.amount;
                }
                if(total.code == "discount") {
                    this.totals.discount = total.amount;
                }
                if(total.code == "sub_total") {
                    this.totals.sub_total = total.amount;
                }
                if(total.code == "total") {
                    this.totals.total = total.amount;
                }
            });

            this.totals.discount = this.totals.discount ? this.totals.discount : 0;

            let total = this.totals.sub_total ;
            this.discount_percentage = this.totals.discount / total;
        },
        openReturnFromOrdersScreen(){
            if (this.order_invoice_number) {
                this.getInvoice(this.order_invoice_number)
            }
        }
    },

    data() {
        return {
            isLoaded: { one: false, two: false, three: false },
            isLoading: false,
            invoice: [],
            refundAmount: 0,
            orders: [],
            invoiceNumber: "",
            orderId: null,
            invoiceHtml: "",
            orderNumber: null,
            totalAmount: null,
            orderDate: null,
            shareUrl: null,
            route: 'sellreturn',
            isLoadingInvoice: false,
            search : '',
            items : [],
            totals: {},
            discount_percentage: 0,
        };
    },
    mounted() {
        this.openReturnFromOrdersScreen();
    },
};
</script>
