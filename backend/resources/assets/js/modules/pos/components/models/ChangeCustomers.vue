<template>
    <div class="">
        <Modal @closeModalComponent="(value) => this.$emit('closeChangeCustomersComponent', false)">
            <div class="p-4 space-y-4 w-model dark:bg-schemePrimary-black dark:text-white">
                <p class="text-center text-lg font-bold text-schemePrimary-blue dark:text-white overflow-hidden"> {{ translations.customer.title ? translations.customer.title : 'Customers'}} </p>
                <!-- <hr class="border border-schemeSecondary-gray" /> -->
                <!-- Search Nav -->
                <div class="flex justify-between">
                    <span class="font-semibold text-schemePrimary-blue dark:bg-black dark:text-white my-auto text-lg"> {{ translations.customer.choose_customer ? translations.customer.choose_customer : 'Choose customer'}} </span>

                    <div class="relative w-2/6">
                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                            <svg aria-hidden="true" class="w-5 h-5 text-schemePrimary-blue" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input v-model="searchCustomer" type="search" id="default-search"
                            class="block p-2 pl-10 w-full text-sm text-gray-900 bg-gray-50 dark:bg-black dark:text-white rounded-lg border border-schemePrimary-blue"
                            :placeholder="translations.customer.search_for_customer ? translations.customer.search_for_customer : 'Search for customer'" />
                    </div>
                </div>
                <!-- Search Nav Ends -->

                <!-- Card -->
                <div class="rounded-lg shadow max-h-3/6">
                    <!-- Table -->
                    <div class="overflow-auto border border-gray-100 rounded h-96 scrollbar">
                        <table class="min-w-full text-sm divide-y divide-gray-200 rounded-lg">
                            <thead class="">
                                <tr class="bg-schemePrimary-blue text-gray-50">
                                    <th class="px-4 py-3 pl-10 font-semibold whitespace-nowrap capitalize">
                                        {{ translations.customer.name ? translations.name : 'Name'}}
                                    </th>
                                    <th class="px-4 py-3 font-semibold whitespace-nowrap capitalize">
                                        {{ translations.customer.address ? translations.address : 'Address'}}
                                    </th>
                                    <th class="px-4 py-3 font-semibold whitespace-nowrap capitalize">
                                        {{ translations.customer.phone ? translations.phone : 'Phone'}}
                                    </th>
                                    <th class="px-4 py-3 font-semibold whitespace-nowrap capitalize">
                                        {{ translations.customer.email ? translations.email : 'Email'}}
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                <!-- Row -->

                                <tr v-for="(customer, index) in filteredCustomer" :key="index" class=" cursor-pointer"
                                    :class="{ 'bg-gray-100 dark:bg-black': currentCustomer.id == customer.id, 'hover:bg-gray-100': currentCustomer.id !== customer.id }"
                                    @click="(selectedCustomer = customer),(currentCustomer = customer), (customerSelected = true)"
                                    >

                                    <td class="px-4 py-2 flex gap-3">
                                        <input
                                            class="w-5 h-5 border-gray-200 border rounded-lg my-auto text-schemePrimary-blue dark:text-white"
                                            id="customer.id"
                                            type="checkbox" @change="(selectedCustomer = customer), (currentCustomer = customer) , (customerSelected = true)"
                                            :checked="newCustomerSelected ?(currentCustomer.id == customer.id) :(currentCustomer.id == customer.id) || (selectedCustomer.id == customer.id)" />
                                        <span class="my-auto capitalize">{{ customer.name }}</span>
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ truncateString(returnAddress(customer), 36) }}
                                    </td>
                                    <td class="px-4 py-2">{{ customer.phone }}</td>
                                    <td class="px-4 py-2">{{ customer.email }}</td>
                                </tr>
                                <!-- Row Ends -->
                            </tbody>
                        </table>
                        <!-- No Products Found -->
                        <div v-if="filteredCustomer.length < 1" class="text-2xl w-full p-4 text-center">
                            {{ translations.customer.no_customer_found ? translations.no_customer_found : 'No customer found'}}
                        </div>
                        <!-- No Products Found Ends -->
                    </div>
                    <!-- Table Ends -->
                </div>
                <!-- Card Ends -->

                <!-- Buttons -->
                <div class="grid grid-cols-2 gap-6">
                    <button type="button" @click="$emit('closeChangeCustomersComponent', false)"
                        class="px-6 py-2 text-lg rounded font-semibold shadow-sm border border-schemePrimary-blue hover:text-white hover:bg-schemePrimary-blue text-schemePrimary-blue dark:text-white dark:border-white">
                        {{ translations.cancel ? translations.cancel : 'Cancel'}}
                    </button>
                    <button type="button" @click="submitSelectedCustomer()"
                        :class="customerSelected ? 'bg-schemeSecondary-green text-white' : 'bg-gray-100 dark:bg-black'"
                        class="px-6 py-2 text-lg rounded font-semibold">
                        {{ translations.customer.add_customer ? translations.customer.add_customer : 'Submit'}}
                    </button>
                </div>
                <!-- Buttons Ends -->
            </div>
        </Modal>
    </div>
</template>
<script>
import Modal from './../partials/ModalComponent'
export default {
    components: {
        Modal
    },
    props: {
        companyName: { type: String, default: "" },
        companyId: { type: String | Number, required: true },
        setCurrentCustomer: { type: Object, default: {} },
        customers: { type: Array, default: [] },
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
    },
    data() {
        return {
            selectedCustomer: {},
            currentCustomer: this.setCurrentCustomer,
            searchCustomer: "",
            newSelected : false,
            customerSelected:'',
        }
    },
    watch: {
        searchCustomer() {
            return this.filteredCustomer;
        }
    },
    computed: {
        filteredCustomer() {
            return this.customers.filter((customer) => {
                return ((customer.name !== null && customer.name.toLowerCase().includes(this.searchCustomer.toLowerCase()))
                    || (customer.email !== null && customer.email.toLowerCase().includes(this.searchCustomer.toLowerCase()))
                    || (customer.phone !== null && customer.phone.includes(this.searchCustomer)));
            });
        },
        newCustomerSelected (){
           if (this.selectedCustomer != this.currentCustomer){

               return true;
           }else {
            return false;
           }
        }
    },
    methods: {

        // Submit selected customer
        submitSelectedCustomer() {
            if (this.selectedCustomer && Object.keys(this.selectedCustomer).length !== 0) {
                // emit selected customer
                this.$emit('updateCurrentCustomer', this.selectedCustomer);
                // Close modal
                this.$emit('closeChangeCustomersComponent', false);
                return;
            }
            return;
        },

        // Return Customer Address
        returnAddress(customer) {
            let addressString = "";

            addressString += (customer.address && customer.address !== null) ? `${customer.address},` : '--,';
            addressString += (customer.city && customer.city !== null) ? ` ${customer.city},` : ' --,';
            addressString += (customer.state && customer.state !== null) ? ` ${customer.state},` : ' --,';
            addressString += (customer.address && customer.address !== null) ? ` ${customer.country},` : ' --';

            return addressString;
        },

        // Trucate string
        truncateString(str, num) {
            return (str.length > num) ? `${str.slice(0, num)}...` : str;
        }
    }
}
</script>
