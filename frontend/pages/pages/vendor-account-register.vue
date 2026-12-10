<template>
    <div class="vendor-register-container">
        <div class="register-card">
            <!-- Step Indicators -->
            <div class="step-indicators">
                <div
                    class="step-item"
                    :class="{
                        active: currentStep === 1,
                        completed: currentStep > 1
                    }"
                >
                    <div class="step-icon">
                        <i v-if="currentStep > 1" class="icon-check"></i>
                        <i v-else class="icon-certificate"></i>
                    </div>
                    <div class="step-label">
                        1. {{ $t('storeValidate') || 'Store Validate' }}
                    </div>
                </div>

                <div
                    class="step-item"
                    :class="{
                        active: currentStep === 2,
                        completed: currentStep > 2
                    }"
                >
                    <div class="step-icon">
                        <i v-if="currentStep > 2" class="icon-check"></i>
                        <i v-else class="icon-shopping-bag"></i>
                    </div>
                    <div class="step-label">
                        2. {{ $t('storeInfo') || 'Store Info' }}
                    </div>
                </div>

                <div
                    class="step-item"
                    :class="{
                        active: currentStep === 3,
                        completed: currentStep > 3
                    }"
                >
                    <div class="step-icon">
                        <i v-if="currentStep > 3" class="icon-check"></i>
                        <i v-else class="icon-user"></i>
                    </div>
                    <div class="step-label">
                        3. {{ $t('loginInfo') || 'Login Info' }}
                    </div>
                </div>
            </div>

            <!-- Step 1: Store Validate -->
            <div v-if="currentStep === 1" class="form-step">
                <h2 class="form-title">
                    {{ $t('validateYourStore') || 'Validate Your store' }}
                </h2>

                <div class="form-group">
                    <label
                        >{{ $t('crNumber') || 'CR Number' }}
                        <span class="required">*</span></label
                    >
                    <div class="input-with-icon">
                        <i class="icon-list-alt"></i>
                        <input
                            v-model="formData.cr_number"
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="10"
                            :placeholder="$t('crNumber') || 'CR Number'"
                            class="form-input"
                            :class="{ 'input-error': errors.cr_number }"
                            @input="handleCRNumberInput"
                            @blur="validateCRNumber"
                        />
                    </div>
                    <span v-if="isFetchingCRInfo" class="info-message">
                        <i class="icon-spinner icon-spin"></i>
                        {{
                            $t('validatingCRNumber') ||
                                'Validating CR Number...'
                        }}
                    </span>
                    <span v-if="errors.cr_number" class="error-message">{{
                        errors.cr_number
                    }}</span>
                </div>

                <div class="form-group">
                    <label
                        >{{ $t('crExpireDate') || 'CR Expire Date' }}
                        <span class="required">*</span></label
                    >
                    <div class="input-with-icon">
                        <i class="icon-calendar"></i>
                        <input
                            v-model="formData.cr_expire_date"
                            type="text"
                            :placeholder="
                                $t('crExpireDatePlaceholder') || 'YYYY-MM-DD'
                            "
                            class="form-input"
                            :class="{ 'input-error': errors.cr_expire_date }"
                            @input="handleDateInput"
                            maxlength="10"
                        />
                    </div>
                    <span v-if="errors.cr_expire_date" class="error-message">{{
                        errors.cr_expire_date
                    }}</span>
                </div>

                <div class="form-group">
                    <label
                        >{{ $t('vatNumber') || 'VAT Number' }}
                        <span class="required">*</span></label
                    >
                    <div class="vat-buttons">
                        <button
                            type="button"
                            :class="[
                                'vat-btn',
                                { active: formData.has_vat === true }
                            ]"
                            @click="formData.has_vat = true"
                        >
                            {{ $t('exists') || 'Exists' }}
                        </button>
                        <button
                            type="button"
                            :class="[
                                'vat-btn',
                                { active: formData.has_vat === false }
                            ]"
                            @click="formData.has_vat = false"
                        >
                            {{ $t('notExists') || 'Not Exists' }}
                        </button>
                    </div>
                </div>

                <div v-if="formData.has_vat" class="form-group">
                    <div class="input-with-icon">
                        <i class="icon-dollar"></i>
                        <input
                            v-model="formData.vat_number"
                            type="text"
                            :placeholder="$t('vatNumber') || 'VAT Number'"
                            class="form-input"
                            :class="{ 'input-error': errors.vat_number }"
                            @input="clearError('vat_number')"
                        />
                    </div>
                    <span v-if="errors.vat_number" class="error-message">{{
                        errors.vat_number
                    }}</span>
                </div>

                <div class="form-actions">
                    <button
                        type="button"
                        class="btn btn-secondary"
                        @click="goBack"
                    >
                        {{ $t('back') || 'Back' }}
                    </button>
                    <button
                        type="button"
                        class="btn btn-primary"
                        @click="nextStep"
                    >
                        {{ $t('next') || 'Next' }}
                    </button>
                </div>
            </div>

            <!-- Step 2: Store Info -->
            <div v-if="currentStep === 2" class="form-step">
                <h2 class="form-title">
                    {{ $t('storeDetails') || 'Store details' }}
                </h2>

                <div class="form-group">
                    <label
                        >{{ $t('storeName') || 'Store Name' }}
                        <span class="required">*</span></label
                    >
                    <div class="input-with-icon">
                        <i class="icon-gift"></i>
                        <input
                            v-model="formData.store_name"
                            type="text"
                            :placeholder="$t('storeName') || 'Store Name'"
                            class="form-input"
                            :class="{ 'input-error': errors.store_name }"
                            @input="clearError('store_name')"
                        />
                    </div>
                    <span v-if="errors.store_name" class="error-message">{{
                        errors.store_name
                    }}</span>
                    <small class="form-hint">{{
                        $t('storeNameHint') ||
                            'Store name, as it will be printed in invoices'
                    }}</small>
                </div>

                <div class="form-group">
                    <label
                        >{{ $t('mobilePhone') || 'Mobile Phone' }}
                        <span class="required">*</span></label
                    >
                    <div class="phone-input-container">
                        <div class="phone-prefix">
                            <i class="icon-phone"></i>
                            <span class="prefix-text">+966</span>
                        </div>
                        <input
                            v-model="formData.mobile_phone"
                            type="tel"
                            :placeholder="$t('mobilePhone') || '5xxxxxxxx'"
                            class="form-input phone-input-field"
                            :class="{ 'input-error': errors.mobile_phone }"
                            @input="clearError('mobile_phone')"
                        />
                    </div>
                    <span v-if="errors.mobile_phone" class="error-message">{{
                        errors.mobile_phone
                    }}</span>
                </div>

                <div class="form-group">
                    <label
                        >{{ $t('city') || 'City' }}
                        <span class="required">*</span></label
                    >
                    <div class="input-with-icon">
                        <i class="icon-home"></i>
                        <input
                            v-model="formData.city"
                            type="text"
                            :placeholder="$t('city') || 'City'"
                            class="form-input"
                            :class="{ 'input-error': errors.city }"
                            @input="clearError('city')"
                        />
                    </div>
                    <span v-if="errors.city" class="error-message">{{
                        errors.city
                    }}</span>
                </div>

                <div class="form-group">
                    <label
                        >{{ $t('industrialCity') || 'Industrial City' }}
                        <span class="required">*</span></label
                    >
                    <div class="input-with-icon">
                        <i class="icon-cogs"></i>
                        <select
                            v-model="formData.industrial_city"
                            class="form-input"
                            :class="{ 'input-error': errors.industrial_city }"
                            @change="clearError('industrial_city')"
                        >
                            <option value="" disabled>
                                {{
                                    $t('selectIndustrialCity') ||
                                        'Select Industrial City'
                                }}
                            </option>
                            <option value="riyadh">
                                {{
                                    $i18n.locale === 'ar' ? 'الرياض' : 'Riyadh'
                                }}
                            </option>
                            <option value="jeddah">
                                {{ $i18n.locale === 'ar' ? 'جدة' : 'Jeddah' }}
                            </option>
                            <option value="dammam">
                                {{
                                    $i18n.locale === 'ar' ? 'الدمام' : 'Dammam'
                                }}
                            </option>
                        </select>
                    </div>
                    <span v-if="errors.industrial_city" class="error-message">{{
                        errors.industrial_city
                    }}</span>
                </div>

                <div class="form-group">
                    <label
                        >{{ $t('street') || 'Street' }}
                        <span class="required">*</span></label
                    >
                    <div class="input-with-icon">
                        <i class="icon-map-signs"></i>
                        <input
                            v-model="formData.street"
                            type="text"
                            :placeholder="$t('street') || 'Street'"
                            class="form-input"
                            :class="{ 'input-error': errors.street }"
                            @input="clearError('street')"
                        />
                    </div>
                    <span v-if="errors.street" class="error-message">{{
                        errors.street
                    }}</span>
                </div>

                <div class="form-actions">
                    <button
                        type="button"
                        class="btn btn-secondary"
                        @click="prevStep"
                    >
                        {{ $t('back') || 'Back' }}
                    </button>
                    <button
                        type="button"
                        class="btn btn-primary"
                        @click="nextStep"
                    >
                        {{ $t('next') || 'Next' }}
                    </button>
                </div>
            </div>

            <!-- Step 3: Account Info -->
            <div v-if="currentStep === 3" class="form-step">
                <h2 class="form-title">
                    {{ $t('createVendorAccount') || 'Create Vendor Account' }}
                </h2>

                <div class="form-group">
                    <label
                        >{{ $t('username') || 'Username' }}
                        <span class="required">*</span></label
                    >
                    <div class="input-with-icon">
                        <i class="icon-user"></i>
                        <input
                            v-model="formData.username"
                            type="text"
                            :placeholder="$t('username') || 'Username'"
                            class="form-input"
                            :class="{ 'input-error': errors.username }"
                            @input="clearError('username')"
                        />
                    </div>
                    <span v-if="errors.username" class="error-message">{{
                        errors.username
                    }}</span>
                </div>

                <div class="form-group">
                    <label
                        >{{ $t('firstName') || 'First Name' }}
                        <span class="required">*</span></label
                    >
                    <div class="input-with-icon">
                        <i class="icon-user"></i>
                        <input
                            v-model="formData.first_name"
                            type="text"
                            :placeholder="$t('firstName') || 'First Name'"
                            class="form-input"
                            :class="{ 'input-error': errors.first_name }"
                            @input="clearError('first_name')"
                        />
                    </div>
                    <span v-if="errors.first_name" class="error-message">{{
                        errors.first_name
                    }}</span>
                </div>

                <div class="form-group">
                    <label
                        >{{ $t('lastName') || 'Last Name' }}
                        <span class="required">*</span></label
                    >
                    <div class="input-with-icon">
                        <i class="icon-user"></i>
                        <input
                            v-model="formData.last_name"
                            type="text"
                            :placeholder="$t('lastName') || 'Last Name'"
                            class="form-input"
                            :class="{ 'input-error': errors.last_name }"
                            @input="clearError('last_name')"
                        />
                    </div>
                    <span v-if="errors.last_name" class="error-message">{{
                        errors.last_name
                    }}</span>
                </div>

                <div class="form-group">
                    <label
                        >{{ $t('email') || 'Email' }}
                        <span class="required">*</span></label
                    >
                    <div class="input-with-icon">
                        <i class="icon-envelope"></i>
                        <input
                            v-model="formData.email"
                            type="email"
                            :placeholder="$t('email') || 'Email'"
                            class="form-input"
                            :class="{ 'input-error': errors.email }"
                            @input="clearError('email')"
                        />
                    </div>
                    <span v-if="errors.email" class="error-message">{{
                        errors.email
                    }}</span>
                </div>

                <div class="form-group">
                    <label
                        >{{ $t('password') || 'Password' }}
                        <span class="required">*</span></label
                    >
                    <div class="input-with-icon">
                        <i class="icon-unlock"></i>
                        <input
                            v-model="formData.password"
                            type="password"
                            :placeholder="$t('password') || 'Password'"
                            class="form-input"
                            :class="{ 'input-error': errors.password }"
                            @input="clearError('password')"
                        />
                    </div>
                    <span v-if="errors.password" class="error-message">{{
                        errors.password
                    }}</span>
                </div>

                <div class="form-group">
                    <label
                        >{{ $t('confirmPassword') || 'Confirm Password' }}
                        <span class="required">*</span></label
                    >
                    <div class="input-with-icon">
                        <i class="icon-unlock"></i>
                        <input
                            v-model="formData.password_confirmation"
                            type="password"
                            :placeholder="
                                $t('confirmPassword') || 'Confirm Password'
                            "
                            class="form-input"
                            :class="{
                                'input-error': errors.password_confirmation
                            }"
                            @input="clearError('password_confirmation')"
                        />
                    </div>
                    <span
                        v-if="errors.password_confirmation"
                        class="error-message"
                        >{{ errors.password_confirmation }}</span
                    >
                </div>

                <div class="form-actions">
                    <button
                        type="button"
                        class="btn btn-secondary"
                        @click="prevStep"
                    >
                        {{ $t('back') || 'Back' }}
                    </button>
                    <button
                        type="button"
                        class="btn btn-primary"
                        @click="submitRegistration"
                        :disabled="isSubmitting"
                    >
                        {{
                            isSubmitting
                                ? $t('submitting') || 'Submitting...'
                                : $t('submit') || 'Submit'
                        }}
                    </button>
                </div>
            </div>

            <!-- Footer Links -->
            <div class="form-footer">
                <a href="/pages/login" class="footer-link">
                    {{ $t('haveAccount') || 'Have an account? Sign in' }}
                </a>
            </div>
        </div>

        <!-- Map Modal -->
        <!-- <div v-if="showMapModal" class="modal-overlay" @click="closeMapModal">
            <div class="modal-content map-modal" @click.stop>
                <button class="modal-close" @click="closeMapModal">
                    &times;
                </button>
                <h3 class="modal-title">
                    {{ $t('selectStoreLocation') || 'Select Store Location' }}
                </h3>
                <div class="map-wrapper">
                    <div id="map" class="interactive-map"></div>
                </div>
                <div class="map-actions">
                    <button
                        type="button"
                        class="btn btn-secondary"
                        @click="closeMapModal"
                    >
                        {{ $t('cancel') || 'Cancel' }}
                    </button>
                    <button
                        type="button"
                        class="btn btn-primary"
                        @click="confirmLocation"
                    >
                        {{ $t('confirmLocation') || 'Confirm Location' }}
                    </button>
                </div>
            </div>
        </div> -->
    </div>
</template>

<script>
import Repository, { publicApiUrl } from '~/repositories/repository.js';

export default {
    name: 'VendorAccountRegister',
    layout: 'auth',
    data() {
        return {
            currentStep: 1,
            // showMapModal: false,
            isSubmitting: false,
            isFetchingCRInfo: false,
            crValidated: false,
            crDataFetched: false,
            // map: null,
            // marker: null,
            // tempLocation: { lat: null, lng: null },
            errors: {},
            formData: {
                // Step 1 - Account Info
                username: '',
                first_name: '',
                last_name: '',
                email: '',
                password: '',
                password_confirmation: '',
                // Step 2 - Store Validate
                cr_number: '',
                cr_expire_date: '',
                has_vat: null,
                vat_number: '',
                // Step 3 - Store Info
                store_name: '',
                country_code: '+966',
                mobile_phone: '',
                city: '',
                industrial_city: '',
                street: '',
                latitude: null,
                longitude: null
            }
        };
    },
    head() {
        return {
            title: this.$t('vendorRegistration') || 'Vendor Registration'
            // script: [
            //     {
            //         src: `https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY`,
            //         defer: true,
            //         callback: () => {}
            //     }
            // ]
        };
    },
    methods: {
        handleCRNumberInput(event) {
            // Remove any non-numeric characters
            const value = event.target.value.replace(/\D/g, '');
            this.formData.cr_number = value;
            this.clearError('cr_number');
        },
        handleDateInput(event) {
            // Remove any non-numeric characters except hyphens
            let value = event.target.value.replace(/[^0-9-]/g, '');

            // Remove hyphens to work with clean numbers
            const numbersOnly = value.replace(/-/g, '');

            // Format as YYYY-MM-DD
            if (numbersOnly.length <= 4) {
                value = numbersOnly;
            } else if (numbersOnly.length <= 6) {
                value = numbersOnly.slice(0, 4) + '-' + numbersOnly.slice(4);
            } else {
                value =
                    numbersOnly.slice(0, 4) +
                    '-' +
                    numbersOnly.slice(4, 6) +
                    '-' +
                    numbersOnly.slice(6, 8);
            }

            this.formData.cr_expire_date = value;
            this.clearError('cr_expire_date');
        },
        clearError(field) {
            if (this.errors[field]) {
                delete this.errors[field];
            }
            // Reset CR validation when user modifies CR number
            if (field === 'cr_number') {
                this.crValidated = false;
                this.crDataFetched = false;
            }
        },
        async validateCRNumber() {
            // Only validate if CR number is provided and has 10 digits
            if (!this.formData.cr_number) {
                return;
            }

            // Check if CR number is exactly 10 digits
            if (!/^\d{10}$/.test(this.formData.cr_number)) {
                this.errors.cr_number =
                    this.$t('invalidCrNumber') || 'CR Number must be 10 digits';
                this.$vToastify.error(
                    this.$t('invalidCrNumber') || 'CR Number must be 10 digits'
                );
                this.crValidated = false;
                this.crDataFetched = false;
                return;
            }

            this.isFetchingCRInfo = true;
            this.crValidated = false;
            this.crDataFetched = false;
            this.clearError('cr_number');

            try {
                const apiUrl = `https://api.wathq.sa/commercial-registration/fullinfo/${this.formData.cr_number}`;

                const apiKey = process.env.WATHQ_KEY || '';

                if (!apiKey) {
                    throw new Error('Wathq API key is not configured');
                }

                // Use fetch to avoid axios interceptors and default headers
                const fetchResponse = await fetch(apiUrl, {
                    method: 'GET',
                    headers: {
                        apiKey: apiKey
                    }
                });

                if (!fetchResponse.ok) {
                    throw new Error(
                        `HTTP error! status: ${fetchResponse.status}`
                    );
                }

                const data = await fetchResponse.json();
                const response = { data }; // Format to match expected response structure

                console.log('Wathq API Response:', response);

                // Check if response has data
                if (response.data && Object.keys(response.data).length > 0) {
                    this.crValidated = true;
                    this.crDataFetched = true;
                    this.mapWathqDataToForm(response.data);

                    this.$vToastify.success(
                        this.$t('crValidatedSuccessfully') ||
                            'CR Number validated successfully'
                    );
                } else {
                    // Empty response or CR not found
                    this.crValidated = false;
                    this.crDataFetched = false;
                    this.errors.cr_number =
                        this.$t('crNumberNotFound') ||
                        'CR Number not found. Please verify and try again.';
                    this.$vToastify.error(
                        this.$t('crNumberNotFound') || 'CR Number not found'
                    );
                }
            } catch (error) {
                console.error('Wathq API Error:', error);
                this.crValidated = false;
                this.crDataFetched = false;

                const errorMessage =
                    error.response?.data?.message ||
                    this.$t('crValidationFailed') ||
                    'Failed to validate CR Number. Please try again.';

                this.errors.cr_number = errorMessage;
                this.$vToastify.error(errorMessage);
            } finally {
                this.isFetchingCRInfo = false;
            }
        },
        mapWathqDataToForm(data) {
            // Map Wathq API response to form fields based on actual API structure

            // Store Name from 'name' field
            if (data.name) {
                this.formData.store_name = data.name;
            }

            // Mobile Phone from contactInfo.mobileNo
            if (data.contactInfo && data.contactInfo.mobileNo) {
                let phone = data.contactInfo.mobileNo.toString();
                phone = phone.replace(/\D/g, ''); // Remove non-digits

                // Remove country code variations
                if (phone.startsWith('00966')) {
                    phone = phone.substring(5); // Remove '00966'
                } else if (phone.startsWith('966')) {
                    phone = phone.substring(3); // Remove '966'
                } else if (phone.startsWith('0')) {
                    phone = phone.substring(1); // Remove leading '0'
                }

                // Ensure it's exactly 9 digits
                if (phone.length === 9) {
                    this.formData.mobile_phone = phone;
                }
            }

            // City from headquarterCityName
            if (data.headquarterCityName) {
                this.formData.city = data.headquarterCityName;
            }

            // Email from contactInfo.email
            if (data.contactInfo && data.contactInfo.email) {
                this.formData.email = data.contactInfo.email;
            }

            // CR expiry/confirmation date from status.confirmationDate.gregorian
            if (
                data.status &&
                data.status.confirmationDate &&
                data.status.confirmationDate.gregorian
            ) {
                this.formData.cr_expire_date =
                    data.status.confirmationDate.gregorian;
            }

            console.log('Form data after mapping:', this.formData);
        },
        nextStep() {
            // Clear previous errors
            this.errors = {};

            // Validate current step
            if (this.currentStep === 1) {
                let hasError = false;

                if (!this.formData.cr_number) {
                    this.errors.cr_number =
                        this.$t('crNumberRequired') || 'CR Number is required';
                    hasError = true;
                }
                if (!this.formData.cr_expire_date) {
                    this.errors.cr_expire_date =
                        this.$t('crExpireDateRequired') ||
                        'CR Expire Date is required';
                    hasError = true;
                }
                if (this.formData.has_vat === null) {
                    this.$vToastify.error(
                        this.$t('pleaseSelectVatOption') ||
                            'Please select whether you have VAT number'
                    );
                    hasError = true;
                }

                if (hasError) {
                    return;
                }

                // Validate CR number: must be exactly 10 digits
                if (!/^\d{10}$/.test(this.formData.cr_number)) {
                    this.errors.cr_number =
                        this.$t('invalidCrNumber') ||
                        'CR Number must be 10 digits';
                    this.$vToastify.error(
                        this.$t('invalidCrNumber') ||
                            'CR Number must be 10 digits'
                    );
                    return;
                }

                // Check if CR number has been validated via Wathq API
                if (!this.crValidated) {
                    this.errors.cr_number =
                        this.$t('crMustBeValidated') ||
                        'CR Number must be validated. Please wait for validation to complete.';
                    this.$vToastify.error(
                        this.$t('crMustBeValidated') ||
                            'Please validate your CR Number first'
                    );
                    return;
                }

                if (this.formData.has_vat && !this.formData.vat_number) {
                    this.errors.vat_number =
                        this.$t('vatNumberRequired') ||
                        'VAT Number is required';
                    this.$vToastify.error(
                        this.$t('pleaseEnterVatNumber') ||
                            'Please enter VAT number'
                    );
                    return;
                }
                // Validate VAT number: must be 15 digits, start with 3, end with 3
                if (this.formData.has_vat && this.formData.vat_number) {
                    if (!/^3\d{13}3$/.test(this.formData.vat_number)) {
                        this.errors.vat_number =
                            this.$t('invalidVatNumber') || 'Invalid VAT number';
                        this.$vToastify.error(
                            this.$t('invalidVatNumber') || 'Invalid VAT number'
                        );
                        return;
                    }
                }
            } else if (this.currentStep === 2) {
                let hasError = false;

                if (!this.formData.store_name) {
                    this.errors.store_name =
                        this.$t('storeNameRequired') ||
                        'Store name is required';
                    hasError = true;
                }
                if (!this.formData.mobile_phone) {
                    this.errors.mobile_phone =
                        this.$t('mobilePhoneRequired') ||
                        'Mobile phone is required';
                    hasError = true;
                }
                if (!this.formData.city) {
                    this.errors.city =
                        this.$t('cityRequired') || 'City is required';
                    hasError = true;
                }
                if (!this.formData.industrial_city) {
                    this.errors.industrial_city =
                        this.$t('industrialCityRequired') ||
                        'Industrial City is required';
                    hasError = true;
                }
                if (!this.formData.street) {
                    this.errors.street =
                        this.$t('streetRequired') || 'Street is required';
                    hasError = true;
                }

                if (hasError) {
                    return;
                }

                // Validate mobile phone is exactly 9 digits
                if (!/^\d{9}$/.test(this.formData.mobile_phone)) {
                    this.errors.mobile_phone =
                        this.$t('invalidMobilePhone') ||
                        'Invalid mobile phone number';
                    this.$vToastify.error(
                        this.$t('invalidMobilePhone') ||
                            'Mobile phone must be exactly 9 digits'
                    );
                    return;
                }
            } else if (this.currentStep === 3) {
                let hasError = false;

                if (!this.formData.username) {
                    this.errors.username =
                        this.$t('usernameRequired') || 'Username is required';
                    hasError = true;
                }
                if (!this.formData.first_name) {
                    this.errors.first_name =
                        this.$t('firstNameRequired') ||
                        'First name is required';
                    hasError = true;
                }
                if (!this.formData.last_name) {
                    this.errors.last_name =
                        this.$t('lastNameRequired') || 'Last name is required';
                    hasError = true;
                }
                if (!this.formData.email) {
                    this.errors.email =
                        this.$t('emailRequired') || 'Email is required';
                    hasError = true;
                }
                if (!this.formData.password) {
                    this.errors.password =
                        this.$t('passwordRequired') || 'Password is required';
                    hasError = true;
                }
                if (!this.formData.password_confirmation) {
                    this.errors.password_confirmation =
                        this.$t('confirmPasswordRequired') ||
                        'Confirm password is required';
                    hasError = true;
                }

                if (hasError) {
                    return;
                }

                if (
                    this.formData.password !==
                    this.formData.password_confirmation
                ) {
                    this.errors.password_confirmation =
                        this.$t('passwordsDoNotMatch') ||
                        'Passwords do not match';
                    this.$vToastify.error(
                        this.$t('passwordsDoNotMatch') ||
                            'Passwords do not match'
                    );
                    return;
                }
            }

            if (this.currentStep < 3) {
                this.currentStep++;
            }
        },
        prevStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
            }
        },
        goBack() {
            this.$router.push('/');
        },
        // openMapModal() {
        //     this.showMapModal = true;
        //     this.$nextTick(() => {
        //         this.initMap();
        //     });
        // },
        // closeMapModal() {
        //     this.showMapModal = false;
        // },
        // initMap() {
        //     if (typeof google === 'undefined') {
        //         console.error('Google Maps not loaded');
        //         return;
        //     }

        //     const defaultLat = this.formData.latitude || 24.7136;
        //     const defaultLng = this.formData.longitude || 46.6753;

        //     this.map = new google.maps.Map(document.getElementById('map'), {
        //         center: { lat: defaultLat, lng: defaultLng },
        //         zoom: 13
        //     });

        //     this.marker = new google.maps.Marker({
        //         position: { lat: defaultLat, lng: defaultLng },
        //         map: this.map,
        //         draggable: true
        //     });

        //     this.tempLocation = { lat: defaultLat, lng: defaultLng };

        //     // Update temp location on marker drag
        //     google.maps.event.addListener(this.marker, 'dragend', event => {
        //         this.tempLocation = {
        //             lat: event.latLng.lat(),
        //             lng: event.latLng.lng()
        //         };
        //     });

        //     // Update marker position on map click
        //     google.maps.event.addListener(this.map, 'click', event => {
        //         this.marker.setPosition(event.latLng);
        //         this.tempLocation = {
        //             lat: event.latLng.lat(),
        //             lng: event.latLng.lng()
        //         };
        //     });
        // },
        // confirmLocation() {
        //     if (this.tempLocation.lat && this.tempLocation.lng) {
        //         this.formData.latitude = this.tempLocation.lat;
        //         this.formData.longitude = this.tempLocation.lng;
        //         this.closeMapModal();
        //     }
        // },
        async submitRegistration() {
            // Clear previous errors
            this.errors = {};

            // Validate step 3 fields with field-level errors (Account Info)
            let hasError = false;

            if (!this.formData.username) {
                this.errors.username =
                    this.$t('usernameRequired') || 'Username is required';
                hasError = true;
            }
            if (!this.formData.first_name) {
                this.errors.first_name =
                    this.$t('firstNameRequired') || 'First name is required';
                hasError = true;
            }
            if (!this.formData.last_name) {
                this.errors.last_name =
                    this.$t('lastNameRequired') || 'Last name is required';
                hasError = true;
            }
            if (!this.formData.email) {
                this.errors.email =
                    this.$t('emailRequired') || 'Email is required';
                hasError = true;
            }
            if (!this.formData.password) {
                this.errors.password =
                    this.$t('passwordRequired') || 'Password is required';
                hasError = true;
            }
            if (!this.formData.password_confirmation) {
                this.errors.password_confirmation =
                    this.$t('confirmPasswordRequired') ||
                    'Confirm password is required';
                hasError = true;
            }

            if (hasError) {
                this.$vToastify.error(
                    this.$t('pleaseFillAllFields') ||
                        'Please fill all required fields'
                );
                return;
            }

            if (
                this.formData.password !== this.formData.password_confirmation
            ) {
                this.errors.password_confirmation =
                    this.$t('passwordsDoNotMatch') || 'Passwords do not match';
                this.$vToastify.error(
                    this.$t('passwordsDoNotMatch') || 'Passwords do not match'
                );
                return;
            }

            // if (!this.formData.latitude || !this.formData.longitude) {
            //     this.$vToastify.error(
            //         this.t('pleaseSelectLocation') ||
            //             'Please select store location on map'
            //     );
            //     return;
            // }

            this.isSubmitting = true;

            try {
                // const companyId =
                //     process.env.COMPANY_ID ||
                //     localStorage.getItem('company_id') ||
                //     '1';
                const apiUrl = `${publicApiUrl}/vendor-registration`;

                const payload = {
                    username: this.formData.username,
                    first_name: this.formData.first_name,
                    last_name: this.formData.last_name,
                    email: this.formData.email,
                    password: this.formData.password,
                    password_confirmation: this.formData.password_confirmation,
                    cr_number: this.formData.cr_number,
                    cr_expire_date: this.formData.cr_expire_date,
                    vat_exists: this.formData.has_vat,
                    vat_number: this.formData.vat_number || null,
                    store_name: this.formData.store_name,
                    mobile_phone: this.formData.mobile_phone,
                    city: this.formData.city,
                    industrial_city: this.formData.industrial_city,
                    street: this.formData.street
                    // latitude: this.formData.latitude,
                    // longitude: this.formData.longitude
                };

                console.log('=== Vendor Registration API Call ===');
                console.log('API URL:', apiUrl);
                console.log('Payload:', payload);

                const response = await Repository.post(apiUrl, payload);

                console.log('API Response:', response);

                if (response.data) {
                    this.$vToastify.success(
                        this.$t('registrationSuccessful') ||
                            'Registration successful! Please check your email.'
                    );

                    // Redirect to login page after 2 seconds
                    setTimeout(() => {
                        this.$router.push('/pages/login');
                    }, 2000);
                }
            } catch (error) {
                console.error('Registration error:', error);
                const errorMessage =
                    error.response?.data?.message ||
                    this.$t('registrationFailed') ||
                    'Registration failed. Please try again.';
                this.$vToastify.error(errorMessage);
            } finally {
                this.isSubmitting = false;
            }
        }
    }
};
</script>

<style scoped>
.vendor-register-container {
    min-height: 100vh;
    background: #f5f5f5;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.register-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    max-width: 600px;
    width: 100%;
    padding: 40px;
}

.step-indicators {
    display: flex;
    justify-content: space-between;
    margin-bottom: 40px;
    position: relative;
}

.step-indicators::before {
    content: '';
    position: absolute;
    top: 40px;
    left: 15%;
    right: 15%;
    height: 2px;
    background: #e5e7eb;
    z-index: 0;
}

.step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    flex: 1;
    position: relative;
    z-index: 1;
}

.step-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9ca3af;
    transition: all 0.3s;
    border: 3px solid #e5e7eb;
}

.step-icon i {
    font-size: 36px;
}

.step-item.active .step-icon {
    color: #29265f;
    border-color: #29265f;
    background: #f5f3ff;
}

.step-item.completed .step-icon {
    background: #22c55e;
    color: white;
    border-color: #22c55e;
}

.step-label {
    font-size: 14px;
    color: #6b7280;
    text-align: center;
    font-weight: 500;
}

.step-item.active .step-label {
    color: #29265f;
    font-weight: 600;
}

.form-step {
    margin-bottom: 30px;
}

.form-title {
    font-size: 24px;
    font-weight: 600;
    text-align: center;
    margin-bottom: 30px;
    color: #111827;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #374151;
    font-size: 14px;
}

.required {
    color: #ef4444;
}

.form-input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    transition: all 0.2s;
}

.form-input:focus {
    outline: none;
    border-color: #29265f;
    box-shadow: 0 0 0 3px rgba(41, 38, 95, 0.1);
}

.input-error {
    border-color: #ef4444 !important;
}

.input-error:focus {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
}

.error-message {
    display: block;
    color: #ef4444;
    font-size: 12px;
    margin-top: 4px;
    font-weight: 500;
}

[dir='rtl'] .error-message {
    text-align: right;
}

.info-message {
    display: block;
    color: #3b82f6;
    font-size: 12px;
    margin-top: 4px;
    font-weight: 500;
}

[dir='rtl'] .info-message {
    text-align: right;
}

.icon-spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

.form-hint {
    display: block;
    margin-top: 6px;
    font-size: 12px;
    color: #6b7280;
}

[dir='rtl'] .form-hint {
    text-align: right;
}

.vat-buttons {
    display: flex;
    gap: 12px;
}

.vat-btn {
    flex: 1;
    padding: 12px 24px;
    border: 1px solid #d1d5db;
    background: white;
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
}

.vat-btn:hover {
    border-color: #29265f;
}

.vat-btn.active {
    background: #29265f;
    color: white;
    border-color: #29265f;
}

.input-with-icon {
    position: relative;
    display: flex;
    align-items: center;
}

.input-with-icon i {
    position: absolute;
    left: 14px;
    color: #6b7280;
    font-size: 16px;
    pointer-events: none;
    z-index: 1;
}

[dir='rtl'] .input-with-icon i {
    left: auto;
    right: 14px;
}

.input-with-icon .form-input {
    padding-left: 42px;
}

[dir='rtl'] .input-with-icon .form-input {
    padding-left: 16px;
    padding-right: 42px;
}

.phone-input-container {
    display: flex;
    gap: 8px;
    align-items: center;
    direction: ltr;
}

[dir='rtl'] .phone-input-field {
    direction: rtl;
    text-align: right;
}

[dir='rtl'] .phone-prefix {
    direction: rtl;
    text-align: right;
}

.phone-prefix {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 16px;
    background: #f3f4f6;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    color: #374151;
}

.phone-prefix i {
    color: #6b7280;
    font-size: 16px;
}

.prefix-text {
    font-weight: 600;
}

.phone-input-field {
    flex: 1;
    direction: ltr;
    text-align: left;
}

.phone-input-with-icon {
    position: relative;
    display: flex;
    gap: 8px;
    align-items: center;
}

.phone-input-with-icon i {
    position: absolute;
    left: 14px;
    color: #6b7280;
    font-size: 16px;
    pointer-events: none;
    z-index: 1;
}

.phone-input-with-icon .country-code {
    padding-left: 42px;
}

.phone-input {
    display: flex;
    gap: 8px;
}

.country-code {
    width: 100px;
    padding: 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
}

.flex-1 {
    flex: 1;
}

.map-container {
    width: 100%;
    height: 200px;
    border: 2px dashed #d1d5db;
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.2s;
}

.map-container:hover {
    border-color: #29265f;
}

.map-preview {
    width: 100%;
    height: 100%;
}

.map-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #9ca3af;
}

.map-placeholder i {
    font-size: 32px;
    margin-bottom: 8px;
}

.form-actions {
    display: flex;
    gap: 12px;
    margin-top: 30px;
}

.btn {
    flex: 1;
    padding: 14px 24px;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 14px;
}

.btn-primary {
    background: #29265f;
    color: white;
}

.btn-primary:hover:not(:disabled) {
    background: #1f1c4a;
}

.btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-secondary {
    background: #f3f4f6;
    color: #374151;
}

.btn-secondary:hover {
    background: #e5e7eb;
}

.form-footer {
    text-align: center;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
    justify-content: center;
}

.footer-link {
    display: inline-block;
    color: #29265f;
    font-weight: 500;
    text-decoration: none;
    margin-bottom: 12px;
}

.footer-link:hover {
    text-decoration: underline;
}

.powered-by {
    font-size: 12px;
    color: #6b7280;
}

.powered-by a {
    color: #29265f;
    text-decoration: none;
}

.powered-by a:hover {
    text-decoration: underline;
}

.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.75);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 20px;
}

.modal-content {
    background: white;
    border-radius: 12px;
    padding: 24px;
    max-width: 800px;
    width: 100%;
    position: relative;
}

.map-modal {
    max-width: 900px;
    max-height: 90vh;
}

.modal-close {
    position: absolute;
    top: 16px;
    right: 16px;
    background: none;
    border: none;
    font-size: 32px;
    cursor: pointer;
    color: #6b7280;
    line-height: 1;
    z-index: 10;
}

.modal-close:hover {
    color: #111827;
}

.modal-title {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 20px;
    color: #111827;
}

.map-wrapper {
    width: 100%;
    height: 500px;
    margin-bottom: 20px;
}

.interactive-map {
    width: 100%;
    height: 100%;
    border-radius: 8px;
}

.map-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}

.map-actions .btn {
    flex: 0 0 auto;
    padding: 12px 32px;
}

@media (max-width: 768px) {
    .register-card {
        padding: 24px;
    }

    .step-label {
        font-size: 10px;
    }

    .form-title {
        font-size: 20px;
    }

    .form-actions {
        flex-direction: column;
    }

    .map-wrapper {
        height: 400px;
    }
}
</style>
