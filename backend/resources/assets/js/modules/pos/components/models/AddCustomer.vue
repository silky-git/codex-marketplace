<template>
    <div class="">
        <Modal @closeModalComponent="(value) => this.$emit('closeAddCustomerComponent', false)">
            <div class="space-y-4 p-6 w-model dark:bg-schemePrimary-black dark:text-white">
                <!-- Header -->
                <div class="space-y-4 w-full">
                    <h1
                        class="font-bold text-schemePrimary-blue dark:text-white capitalize text-2xl text-center pb-1">
                        {{
                        (translations.customer.new_customer)? translations.customer.new_customer
                        :'new customer '}}</h1>
                </div>
                <!-- Header Ends -->

                <div class="p-4">
                    <!-- Card -->
                    <div class="flex flex-col space-y-3 pb-5">
                        <!-- Tabs -->
                        <div class="text-sm font-medium text-center text-schemePrimary-blue dark:text-white border-b border-gray-200 ">
                            <ul class="flex flex-wrap justify-start -mb-px">
                                <li class="mr-2">
                                    <button type="button" @click="selectedTab = 'general'"
                                        class="inline-block p-4 rounded-t-lg font-bold capitalize"
                                        :class="{'border-b-2 border-schemePrimary-blue' : selectedTab == 'general'}">
                                        {{ (translations.customer.general)? translations.customer.general :'General '}}
                                    </button>
                                </li>
                                <li class="mr-2" v-if="!hideTruffleWorkflow">
                                    <button type="button" @click="selectedTab = 'truffle_workflow'"
                                        class="inline-block p-4 rounded-t-lg font-bold capitalize"
                                        :class="{'border-b-2 border-schemePrimary-blue' : selectedTab == 'truffle_workflow'}">
                                        {{ (translations.customer.truffle_workflow)? translations.customer.truffle_workflow : 'Truffle Workflow: '}}
                                    </button>
                                </li>
                                <li class="mr-2">
                                    <button type="button" @click="selectedTab = 'address'"
                                        class="inline-block p-4 rounded-t-lg font-bold capitalize"
                                        :class="{'border-b-2 border-schemePrimary-blue' : selectedTab == 'address'}">
                                        {{ (translations.customer.address)? translations.customer.address :'Address '}}
                                    </button>
                                </li>
                                <li class="mr-2">
                                    <button type="button" @click="selectedTab = 'other'"
                                        class="inline-block p-4 rounded-t-lg font-bold capitalize"
                                        :class="{'border-b-2 border-schemePrimary-blue' : selectedTab == 'other'}">
                                        {{ (translations.customer.other)? translations.customer.other :'Other '}}

                                    </button>
                                </li>
                            </ul>
                        </div>
                        <!-- Tabs Ends -->

                        <!-- Tab Content -->
                        <!-- General -->
                        <div v-if="selectedTab == 'general'" class="space-y-3">
                            <div class="">
                                <label for="name"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.name)? translations.customer.name :'Name '}}
                                    <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>
                                <input type="text"
                                    class="bg-gray-50 border border-gray-300 dark:bg-black  text-sm rounded focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full p-2"
                                    :placeholder=" translations.customer.enter + ' ' + translations.customer.name " v-model="customerForm.name" required>
                            </div>
                            <div class="">
                                <label for="email"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.email)? translations.customer.email :'email'}}
                                </label>
                                <input type="email"
                                    class="bg-gray-50 border border-gray-300 dark:bg-black text-sm rounded focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full p-2"
                                    :placeholder="translations.customer.enter + ' ' + translations.customer.email" v-model="customerForm.email">
                            </div>
                            <div class="">
                                <label for="phone"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.phone)? translations.customer.phone :'phone'}}
                                </label>
                                <input type="text"
                                    class="bg-gray-50 border border-gray-300 dark:bg-black text-sm rounded focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full p-2"
                                    :placeholder="translations.customer.enter + ' ' + translations.customer.phone" v-model="customerForm.phone">
                            </div>
                            <div class="">
                                <label for="tax_number"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.tax_number)? translations.customer.tax_number :'TAX Number'}}
                                </label>
                                <input type="text"
                                    class="bg-gray-50 border border-gray-300 dark:bg-black text-sm rounded focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full p-2"
                                    :placeholder="translations.customer.enter + ' ' + translations.customer.tax_number" v-model="customerForm.tax_number">
                            </div>
                            <div class="">
                                <label for="currency"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.currency)? translations.customer.currency :'Currency'}}
                                    <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>
                                <select required v-model="customerForm.currency_code"
                                    class="bg-gray-50 dark:bg-black w-full border border-gray-300 text-sm rounded p-2 focus:ring-schemePrimary-blue focus:border-schemePrimary-blue">
                                    <option v-for="currency in this.currencies" :key="currency.id" :value="currency.code">
                                        {{ currency.name }}
                                    </option>
                                </select>
                            </div>
                        </div>
                        <!-- Address -->
                        <div v-if="selectedTab == 'address'" class="space-y-3">
                            <div class="">
                                <label for="address"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.address)? translations.customer.address :'address'}}
                                </label>
                                <textarea id="message" rows="4"
                                    class="block p-1 w-full text-sm bg-gray-50 dark:bg-black rounded border border-gray-300 focus:ring-schemePrimary-blue focus:border-schemePrimary-blue"
                                    :placeholder="translations.customer.enter + ' ' + translations.customer.address" v-model="customerForm.address"></textarea>
                            </div>
                            <div class="">
                                <label for="city"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.city)? translations.customer.city :'city'}}
                                </label>
                                <input type="text"
                                    class="bg-gray-50 border border-gray-300 dark:bg-black text-sm rounded focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full p-2"
                                    :placeholder="translations.customer.enter + ' ' + translations.customer.city" v-model="customerForm.city">
                            </div>
                            <div class="">
                                <label for="postal_code"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.postal_code)? translations.customer.postal_code :'Postal/Zip Code' }}
                                </label>
                                <input type="text"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="bg-gray-50 border border-gray-300 dark:bg-black text-sm rounded focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full p-2"
                                    :placeholder="translations.customer.enter + ' ' + translations.customer.postal_code" v-model="customerForm.zip_code">
                            </div>
                            <div class="">
                                <label for="state"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.state)? translations.customer.state :'Provice/State' }}
                                </label>
                                <input type="text"
                                    class="bg-gray-50 border border-gray-300 dark:bg-black text-sm rounded focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full p-2"
                                    :placeholder="translations.customer.enter + ' ' + translations.customer.state" v-model="customerForm.state">
                            </div>
                            <!-- <div class="">
                                <label for="countries"
                                    class="block mb-2 text-sm font-medium text-schemePrimary-blue ">Country</label>
                                <select
                                    class="bg-gray-50 w-full border border-gray-300 text-sm rounded p-2 focus:ring-schemePrimary-blue focus:border-schemePrimary-blue">
                                    <option selected>Saudi Arabia</option>
                                </select>
                            </div> -->
                        </div>
                        <!-- Others -->
                        <div v-if="selectedTab == 'other'" class="space-y-3">
                            <div class="">
                                <label for="website"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.website)? translations.customer.website :'Website' }}
                                </label>
                                <input type="text"
                                    class="bg-gray-50 border border-gray-300 dark:bg-black text-sm rounded focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full p-2"
                                    :placeholder="translations.customer.enter + ' ' + translations.customer.website" v-model="customerForm.website">
                            </div>
                            <div class="">
                                <label for="reference"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.reference)? translations.customer.reference :'Reference' }}
                                </label>
                                <input type="text"
                                    class="bg-gray-50 border border-gray-300 dark:bg-black text-sm rounded focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full p-2"
                                    :placeholder="translations.customer.enter + ' ' + translations.customer.reference" v-model="customerForm.reference">
                            </div>
                        </div>

                        <!-- truffle_workflow tab start here... -->
                        <div v-if="selectedTab == 'truffle_workflow' && !hideTruffleWorkflow" class="space-y-3">
                            <div class="">
                                <label for="currency"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.car_brand)? translations.customer.car_brand :'Currency'}}
                                    <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>
                                <select required v-model="customerForm.car_brand"
                                    class="bg-gray-50 dark:bg-black w-full border border-gray-300 text-sm rounded p-2 focus:ring-schemePrimary-blue focus:border-schemePrimary-blue">
                                    <option v-for="brand in translations.customer.car_brands_list" :key="brand" :value="brand">
                                        {{ brand }}
                                    </option>
                                </select>
                            </div>
                            <div class="">
                                <label for="website"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.car_plate_no)? translations.customer.car_plate_no :'Car Plate Number' }}
                                    <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>
                                    <input type="text"
                                    class="bg-gray-50 border border-gray-300 dark:bg-black text-sm rounded focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full p-2"
                                    :placeholder="translations.customer.enter + ' ' + translations.customer.car_plate_no" v-model="customerForm.car_plate_no">
                            </div>
                            <div class="">
                                <label for="reference"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.number_person_in_car)? translations.customer.number_person_in_car :'Number of persons in the car' }}
                                <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>

                                <input type="number"
                                   min="1" class="bg-gray-50 border border-gray-300 dark:bg-black text-sm rounded focus:ring-schemePrimary-blue focus:border-schemePrimary-blue block w-full p-2"
                                    :placeholder="translations.customer.enter + ' ' + translations.customer.number_person_in_car" v-model="customerForm.number_person_in_car">
                            </div>

                            <div class="">
                                <label for="reference"
                                :class="[
                                    currentlang == 'ar-SA'
                                        ? 'text-right'
                                        : 'text-left',
                                ]"
                                    class="block capitalize mb-2 text-sm font-medium text-schemePrimary-blue dark:text-white">
                                    {{ (translations.customer.car_plate_img)? translations.customer.car_plate_img :'Car Plate Image' }}
                                    <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>
                                    <div
                            class="col-span-2 lg:col-span-1 flex justify-center lg:justify-start order-1 lg:order-2"
                        >
                                <akaunting-dropzone-file-upload
                                    ref="dropzoneWizard"
                                    class="form-file dropzone-column"
                                    style="height: 8.2rem"
                                    preview-classes="single"
                                    v-model="customerForm.car_plate_img"
                                >
                                </akaunting-dropzone-file-upload>
                            </div>
                            </div>
                        </div>
                        <!-- Tab Content Ends -->
                    </div>
                    <!-- Card Ends -->

                    <!-- Buttons -->
                    <div class="grid grid-cols-2 gap-6">
                        <button type="button" @click="$emit('closeAddCustomerComponent', false)"
                            class="px-6 py-2 capitalize rounded font-medium shadow-sm border border-schemePrimary-blue hover:text-white hover:bg-schemePrimary-blue text-schemePrimary-blue">
                            {{ (translations.back)? translations.back
                            :'go back'}}
                        </button>
                        <button type="button" @click="createCustomer" :disabled="isSaving || isCustomerActive"
                            class="px-6 py-2 rounded font-medium  text-white capitalize"
                            :class="{'bg-schemePrimary-gray': isCustomerActive, 'bg-schemeSecondary-green': !isCustomerActive}">
                            <span v-if="!isSaving">
                                {{ (translations.save)? translations.save
                                :'save'}}
                            </span>
                            <span v-if="isSaving">
                            </span>
                        </button>
                    </div>
                    <!-- Buttons Ends -->
                </div>  
            </div>
        </Modal>
    </div>
</template>
<script>
import Modal from './../partials/ModalComponent'
import toastNotify from './../../mixins/notification.js'
import AkauntingDropzoneFileUpload from "./../../../../components/AkauntingDropzoneFileUpload";

export default {
    props: {
        companyName: { type: String, default: "" },
        companyId: { type: String | Number, required: true },
        isCustomerActive: { type: Boolean, required: true, default: false },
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
        currencies: {type: Array},
        hideTruffleWorkflow: { type: Boolean, default: false }
    },
    components: {
        Modal,
        AkauntingDropzoneFileUpload
    },
    data() {
        return {
            selectedTab: "general",
            customerForm:{
                'name': null,
                'email': null,
                'phone': null,
                'tax_number': null,
                'currency_code': null,

                'address': null,
                'city': null,
                'zip_code': null,
                'state': null,

                'website': null,
                'reference': null,

                'enabled': 1,
                'type': 'customer',
                "car_brand":null,
                'car_plate_no':null,
                'car_plate_img':null,
                'number_person_in_car':null,
            },
            isSaving: false,
        }
    },

    created(){
        this.customerForm.currency_code = this.currencies[0].code
    },

    methods: {
        async createCustomer() {
            const { name, currency_code, car_brand, car_plate_no, number_person_in_car } = this.customerForm;

            // Check if required fields are filled
            const isFormValid = name != null && currency_code != null;
            const isCarInfoEmpty = car_brand != null && car_plate_no != null && number_person_in_car != null;
          


            // Both conditions must be true to proceed
            if (isFormValid) {
                this.isSaving = true;

                try {
                    const response = await axios.post(`${this.companyId}/sales/customers`, this.customerForm);

                    if (response.data.success) {
                        this.$emit('assignNewCustomerData', response.data.data);
                        this.$emit('closeAddCustomerComponent', false);
                        toastNotify(this.translations.customer.customer_added || 'Customer has been added', 'success');
                    } else {
                        const message = response.data.message || this.translations.customer.something_went_wrong;
                        toastNotify(message, 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    toastNotify("Something went wrong", 'error');
                } finally {
                    this.isSaving = false;
                }
            } else {
                toastNotify(this.translations.customer.fill_required_fields || "Please fill all required fields", 'error');
                // this.selectedTab = (car_brand === "" || car_plate_no === "" || number_person_in_car === "") ? 'truffle_workflow' : 'general';
            }
        }

  }
}
</script>
