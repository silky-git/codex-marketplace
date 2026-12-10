<template>
    <div class="loginBg">
        <div class="loginCard">
            <div class="loginHead">
                <img
                    src="/images/logo-indeal.png"
                    alt="Indeal Logo"
                    style="width: 120px; height: auto; margin-bottom: 8px;"
                />
                <h1>{{ $t('register.header') || 'Indeal Marketplace' }}</h1>
                <p>{{ $t('register.subtitle') || 'Create your account' }}</p>
            </div>

            <form class="form" @submit.prevent="submitSignup">
                <!-- Error Message Alert -->
                <div v-if="errorMessage" class="errorAlert">
                    <svg
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"
                            fill="currentColor"
                        />
                    </svg>
                    <span>{{ errorMessage }}</span>
                </div>

                <!-- Success Message Alert -->
                <div v-if="successMessage" class="successAlert">
                    <svg
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"
                            fill="currentColor"
                        />
                    </svg>
                    <span>{{ successMessage }}</span>
                </div>

                <!-- First Name and Last Name Row -->
                <div class="twoColumnGroup">
                    <div class="formField">
                        <label class="fieldLabel">
                            {{ $t('register.firstName') || 'First Name' }}
                            <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            :placeholder="
                                $t('register.firstName') || 'First Name'
                            "
                            v-model="formData.first_name"
                            @input="clearError('first_name')"
                            :class="{ 'input-error': errors.first_name }"
                        />
                        <span v-if="errors.first_name" class="fieldError">{{
                            errors.first_name
                        }}</span>
                    </div>

                    <div class="formField">
                        <label class="fieldLabel">
                            {{ $t('register.lastName') || 'Last Name' }}
                            <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            :placeholder="
                                $t('register.lastName') || 'Last Name'
                            "
                            v-model="formData.last_name"
                            @input="clearError('last_name')"
                            :class="{ 'input-error': errors.last_name }"
                        />
                        <span v-if="errors.last_name" class="fieldError">{{
                            errors.last_name
                        }}</span>
                    </div>
                </div>

                <!-- Username Field -->
                <div class="formField">
                    <label class="fieldLabel">
                        {{ $t('register.username') || 'Username' }}
                        <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        :placeholder="$t('register.username') || 'Username'"
                        v-model="formData.username"
                        @input="clearError('username')"
                        :class="{ 'input-error': errors.username }"
                    />
                    <span v-if="errors.username" class="fieldError">{{
                        errors.username
                    }}</span>
                </div>

                <!-- Email Field -->
                <div class="formField">
                    <label class="fieldLabel">
                        {{ $t('register.email') || 'Email' }}
                        <span class="required">*</span>
                    </label>
                    <input
                        type="email"
                        :placeholder="$t('register.email') || 'Email'"
                        v-model="formData.email"
                        @input="clearError('email')"
                        :class="{ 'input-error': errors.email }"
                    />
                    <span v-if="errors.email" class="fieldError">{{
                        errors.email
                    }}</span>
                </div>

                <!-- Phone Field -->
                <div class="formField">
                    <label class="fieldLabel">
                        {{ $t('register.mobilePhone') || 'Mobile Phone' }}
                        <span class="required">*</span>
                    </label>
                    <div class="phoneGroup">
                        <div class="phoneCodeStatic">+966</div>
                        <input
                            type="tel"
                            placeholder="5xxxxxxxx"
                            v-model="formData.phone"
                            @input="clearError('phone')"
                            class="phoneInput"
                            :class="{ 'input-error': errors.phone }"
                        />
                    </div>
                    <span v-if="errors.phone" class="fieldError">{{
                        errors.phone
                    }}</span>
                </div>

                <!-- Password Field -->
                <div class="formField">
                    <label class="fieldLabel">
                        {{ $t('register.password') || 'Password' }}
                        <span class="required">*</span>
                    </label>
                    <div style="position:relative">
                        <input
                            :type="showPwd ? 'text' : 'password'"
                            :placeholder="$t('register.password') || 'Password'"
                            v-model="formData.password"
                            @input="clearError('password')"
                            style="width:100%;padding-inline-end:44px"
                            :class="{ 'input-error': errors.password }"
                        />
                        <button
                            type="button"
                            class="iconBtn"
                            style="position:absolute;top:50%;transform:translateY(-50%);inset-inline-end:8px;padding:8px 10px"
                            @click="showPwd = !showPwd"
                            :aria-label="$t('register.togglePassword')"
                        >
                            <span style="font-size:12px">{{
                                showPwd
                                    ? $t('register.hide')
                                    : $t('register.show')
                            }}</span>
                        </button>
                    </div>
                    <span v-if="errors.password" class="fieldError">{{
                        errors.password
                    }}</span>
                </div>

                <!-- Confirm Password Field -->
                <div class="formField">
                    <label class="fieldLabel">
                        {{
                            $t('register.confirmPassword') ||
                                'Password Confirmation'
                        }}
                        <span class="required">*</span>
                    </label>
                    <div style="position:relative">
                        <input
                            :type="showConfirmPwd ? 'text' : 'password'"
                            :placeholder="
                                $t('register.confirmPassword') ||
                                    'Password Confirmation'
                            "
                            v-model="formData.password_confirmation"
                            @input="clearError('password_confirmation')"
                            style="width:100%;padding-inline-end:44px"
                            :class="{
                                'input-error': errors.password_confirmation
                            }"
                        />
                        <button
                            type="button"
                            class="iconBtn"
                            style="position:absolute;top:50%;transform:translateY(-50%);inset-inline-end:8px;padding:8px 10px"
                            @click="showConfirmPwd = !showConfirmPwd"
                            :aria-label="$t('register.togglePassword')"
                        >
                            <span style="font-size:12px">{{
                                showConfirmPwd
                                    ? $t('register.hide')
                                    : $t('register.show')
                            }}</span>
                        </button>
                    </div>
                    <span
                        v-if="errors.password_confirmation"
                        class="fieldError"
                        >{{ errors.password_confirmation }}</span
                    >
                </div>

                <button
                    class="btn"
                    type="submit"
                    style="width:100%;justify-content:center"
                    :disabled="isSubmitting"
                >
                    <span v-if="!isSubmitting">{{
                        $t('register.button') || 'Register'
                    }}</span>
                    <span
                        v-if="isSubmitting"
                        class="spinner-border spinner-border-sm"
                        role="status"
                        aria-hidden="true"
                    ></span>
                </button>

                <div class="smallHint" style="margin-top: 16px;">
                    {{ $t('register.account') || 'Already have an account?' }}
                    <nuxt-link
                        :to="localePath('/pages/login')"
                        style="color: var(--accent-600); font-weight: 600; text-decoration: underline;"
                    >
                        {{ $t('register.signin') || 'Sign In' }}
                    </nuxt-link>
                </div>
                <div class="smallHint" style="margin-top: 16px;">
                    <nuxt-link
                        :to="localePath('/')"
                        style="color: #29265f; font-weight: 600; "
                    >
                        {{ $t('register.backHome') || 'Back to the Home Page' }}
                    </nuxt-link>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
import Repository, { publicApiUrl } from '~/repositories/repository.js';

export default {
    layout: 'auth',
    data() {
        return {
            formData: {
                first_name: '',
                last_name: '',
                username: '',
                email: '',
                phone_code: '+966',
                phone: '',
                password: '',
                password_confirmation: ''
            },
            errors: {},
            showPwd: false,
            showConfirmPwd: false,
            isSubmitting: false,
            errorMessage: '',
            successMessage: ''
        };
    },
    mounted() {
        // Restore language from localStorage
        const savedLang = localStorage.getItem('lang');
        if (savedLang && this.$i18n) {
            // Map the saved language to i18n locale
            const locale = savedLang === 'ar-SA' ? 'ar' : 'en';
            this.$i18n.locale = locale;
        }
    },
    methods: {
        clearError(field) {
            if (this.errors[field]) {
                delete this.errors[field];
            }
        },
        validateForm() {
            // Reset errors
            this.errors = {};
            this.errorMessage = '';

            let hasError = false;

            // First name validation
            if (!this.formData.first_name) {
                this.errors.first_name =
                    this.$t('register.errors.firstNameRequired') ||
                    'First name is required';
                hasError = true;
            }

            // Last name validation
            if (!this.formData.last_name) {
                this.errors.last_name =
                    this.$t('register.errors.lastNameRequired') ||
                    'Last name is required';
                hasError = true;
            }

            // Username validation
            if (!this.formData.username) {
                this.errors.username =
                    this.$t('register.errors.usernameRequired') ||
                    'Username is required';
                hasError = true;
            }

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!this.formData.email) {
                this.errors.email =
                    this.$t('register.errors.emailRequired') ||
                    'Email is required';
                hasError = true;
            } else if (!emailRegex.test(this.formData.email)) {
                this.errors.email =
                    this.$t('register.errors.emailInvalid') ||
                    'Please enter a valid email address';
                hasError = true;
            }

            // Phone validation
            const phoneRegex = /^[0-9]{9}$/;
            if (!this.formData.phone) {
                this.errors.phone =
                    this.$t('register.errors.phoneRequired') ||
                    'Phone number is required';
                hasError = true;
            } else if (!phoneRegex.test(this.formData.phone)) {
                this.errors.phone =
                    this.$t('register.errors.phoneInvalid') ||
                    'Phone number must be exactly 9 digits';
                hasError = true;
            }

            // Password validation
            if (!this.formData.password) {
                this.errors.password =
                    this.$t('register.errors.passwordRequired') ||
                    'Password is required';
                hasError = true;
            } else if (this.formData.password.length < 8) {
                this.errors.password =
                    this.$t('register.errors.passwordMinLength') ||
                    'Password must be at least 8 characters';
                hasError = true;
            }

            // Confirm password validation
            if (!this.formData.password_confirmation) {
                this.errors.password_confirmation =
                    this.$t('register.errors.confirmPasswordRequired') ||
                    'Please confirm your password';
                hasError = true;
            } else if (
                this.formData.password !== this.formData.password_confirmation
            ) {
                this.errors.password_confirmation =
                    this.$t('register.errors.passwordMismatch') ||
                    'Passwords do not match';
                hasError = true;
            }

            if (hasError) {
                return false;
            }

            return true;
        },
        async submitSignup() {
            if (!this.validateForm()) {
                return;
            }

            this.isSubmitting = true;
            this.errorMessage = '';
            this.successMessage = '';

            try {
                // Get current locale
                const currentLang = localStorage.getItem('lang') || 'en';
                const locale = currentLang === 'ar' ? 'ar' : 'en';

                // Prepare the data to send
                const signupData = {
                    first_name: this.formData.first_name,
                    last_name: this.formData.last_name,
                    username: this.formData.username,
                    email: this.formData.email,
                    phone_code: this.formData.phone_code,
                    phone: this.formData.phone,
                    password: this.formData.password,
                    password_confirmation: this.formData.password_confirmation,
                    locale: locale
                };

                // Call signup API
                const response = await Repository.post(
                    `${publicApiUrl}/signup`,
                    signupData
                );

                // Show success toast
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 3000
                });
                this.$vToastify.success(
                    this.$t('register.successToast') ||
                        'Registration successful! Logging you in...'
                );

                // Store credentials temporarily for auto-fill on login page
                sessionStorage.setItem('loginEmail', this.formData.email);
                sessionStorage.setItem('loginPassword', this.formData.password);

                // Store user data and token
                if (response.user) {
                    if (response.user.locale == 'en-GB') {
                        localStorage.setItem('lang', 'en');
                    } else {
                        localStorage.setItem('lang', 'ar');
                    }

                    if (response.user.companies) {
                        localStorage.setItem(
                            'companyID',
                            response.user.companies.id
                        );
                        localStorage.setItem(
                            'CompanyName',
                            response.user.companies.name
                        );
                        localStorage.setItem(
                            'companyType',
                            response.user.companies.type
                        );
                        localStorage.setItem(
                            'imgUrlCompany',
                            response.user.companies.image_url
                        );
                    }

                    localStorage.setItem('userID', response.user.id);
                    localStorage.setItem('name', response.user.name);
                    localStorage.setItem('email', response.user.email);
                    localStorage.setItem('phone', response.user.phone);
                    localStorage.setItem(
                        'imgUrlProfile',
                        response.user.image_url
                    );
                }

                if (response.access_token) {
                    localStorage.setItem(
                        'token',
                        response.access_token.accessToken ||
                            response.access_token
                    );
                }

                // Show success message
                this.successMessage = this.$t('register.success');

                // Redirect to login page with auto-filled credentials after 2 seconds
                setTimeout(() => {
                    this.$router.push(this.localePath('/pages/login'));
                }, 2000);
            } catch (error) {
                console.error('Signup error:', error);

                // Handle specific error cases
                let errorMessage = '';
                if (error.response) {
                    if (error.response.status === 422) {
                        // Validation error
                        const errors = error.response.data.errors;
                        if (errors) {
                            // Map backend validation errors to form fields
                            Object.keys(errors).forEach(key => {
                                this.errors[key] = errors[key][0];
                            });

                            // Use the first error message or general message
                            const firstError = Object.values(errors)[0];
                            errorMessage = firstError
                                ? Array.isArray(firstError)
                                    ? firstError[0]
                                    : firstError
                                : this.$t('register.errors.validationFailed') ||
                                  'Please check the form for errors';
                        } else if (error.response.data.message) {
                            errorMessage = error.response.data.message;
                        } else {
                            errorMessage =
                                this.$t('register.errors.validationFailed') ||
                                'Please check the form for errors';
                        }
                    } else if (error.response.status === 409) {
                        // Conflict - email or username already exists
                        const data = error.response.data;
                        if (data.message) {
                            errorMessage = data.message;
                            // Try to identify which field has the conflict
                            if (data.message.toLowerCase().includes('email')) {
                                this.errors.email = data.message;
                            } else if (
                                data.message.toLowerCase().includes('username')
                            ) {
                                this.errors.username = data.message;
                            } else if (
                                data.message.toLowerCase().includes('phone')
                            ) {
                                this.errors.phone = data.message;
                            }
                        } else {
                            errorMessage =
                                this.$t('register.errors.alreadyExists') ||
                                'Account already exists';
                        }
                    } else if (error.response.status === 400) {
                        // Bad request - display message from backend
                        errorMessage =
                            error.response.data?.message ||
                            this.$t('register.errors.signupFailed') ||
                            'Registration failed. Please try again.';

                        // If there are field-specific errors
                        if (error.response.data?.errors) {
                            const errors = error.response.data.errors;
                            Object.keys(errors).forEach(key => {
                                this.errors[key] = errors[key][0];
                            });
                        }
                    } else {
                        // Other errors - display message from backend or default
                        errorMessage =
                            error.response.data?.message ||
                            this.$t('register.errors.signupFailed') ||
                            'Registration failed. Please try again.';
                    }
                } else if (error.request) {
                    // Network error
                    errorMessage =
                        'Network error. Please check your internet connection.';
                } else {
                    errorMessage =
                        this.$t('register.errors.signupFailed') ||
                        'Registration failed. Please try again.';
                }

                this.errorMessage = errorMessage;

                // Show error toast
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(errorMessage);
            } finally {
                this.isSubmitting = false;
            }
        }
    }
};
</script>

<style scoped>
:root {
    --bg: #f6f8fc;
    --surface: #ffffff;
    --text: #0f172a;
    --muted: #64748b;
    --border: #e6eaf2;

    --primary-900: #172554;
    --primary-800: #1e2f7a;
    --primary-700: #243b9d;

    --accent-500: #2dd4bf;
    --accent-600: #14b8a6;

    --success-500: #22c55e;
    --danger-500: #ef4444;
    --warning-500: #f59e0b;

    --radius: 16px;
    --radius-sm: 12px;
    --shadow: 0 10px 30px rgba(2, 6, 23, 0.08);
    --shadow-sm: 0 6px 18px rgba(2, 6, 23, 0.06);

    --font: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial,
        'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji';
    --font-ar: 'Noto Kufi Arabic', 'Noto Naskh Arabic', Tahoma, Arial,
        var(--font);
}

:deep(html),
:deep(body) {
    margin: 0;
    font-family: var(--font);
    background: radial-gradient(
            1100px 700px at 10% 0%,
            rgba(45, 212, 191, 0.14),
            transparent 55%
        ),
        radial-gradient(
            900px 600px at 90% 10%,
            rgba(36, 59, 157, 0.12),
            transparent 55%
        ),
        var(--bg);
    color: var(--text);
    height: 100%;
}

:deep(a) {
    color: inherit;
    text-decoration: none;
}
:deep(button),
:deep(input),
:deep(select) {
    font-family: inherit;
}

.loginBg {
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 20px;
    background: radial-gradient(
            1100px 700px at 10% 0%,
            rgba(45, 212, 191, 0.14),
            transparent 55%
        ),
        radial-gradient(
            900px 600px at 90% 10%,
            rgba(36, 59, 157, 0.12),
            transparent 55%
        ),
        var(--bg);
}

.loginCard {
    width: min(540px, 92vw);
    background: rgba(255, 255, 255, 0.86);
    border: 1px solid var(--border);
    border-radius: 24px;
    box-shadow: var(--shadow);
    padding: 28px;
}

.loginHead {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 8px;
    margin-bottom: 16px;
}

.loginHead h1 {
    margin: 6px 0 0;
    font-size: 18px;
    color: var(--text);
}

.loginHead p {
    margin: 0;
    color: var(--text);
    font-size: 13px;
}

.form {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 16px;
}

.formField {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.fieldLabel {
    font-size: 14px;
    font-weight: 500;
    color: var(--text);
    margin-bottom: 2px;
    text-align: left;
}

[dir='rtl'] .fieldLabel {
    text-align: right;
}

.required {
    color: #ef4444;
    margin-left: 2px;
}

[dir='rtl'] .required {
    margin-left: 0;
    margin-right: 2px;
}

.twoColumnGroup {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.form input,
.form select {
    border: 1px solid var(--border);
    background: rgba(255, 255, 255, 0.9);
    border-radius: 12px;
    padding: 10px 12px;
    outline: none;
    color: var(--text);
    font-family: inherit;
    width: 100%;
    font-size: 14px;
}

.form input:focus,
.form select:focus {
    border-color: rgba(36, 59, 157, 0.35);
    box-shadow: 0 0 0 4px rgba(36, 59, 157, 0.1);
}

.phoneGroup {
    display: flex;
    gap: 8px;
    width: 100%;
}

.countryCode {
    flex: 0 0 100px;
    width: 100px;
}

.phoneCodeStatic {
    flex: 0 0 100px;
    width: 100px;
    border: 1px solid var(--border);
    background: rgba(243, 244, 246, 0.9);
    border-radius: 12px;
    padding: 10px 12px;
    color: var(--text);
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
}

.phoneInput {
    flex: 1;
}

.selectInput {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%230f172a' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 36px;
}

.input-error {
    border-color: #ef4444 !important;
}

.fieldError {
    color: #ef4444;
    font-size: 12px;
    margin-top: 4px;
    display: block;
    font-weight: 500;
}

.btn {
    border: 1px solid rgba(36, 59, 157, 0.22);
    background: linear-gradient(
        180deg,
        rgba(36, 59, 157, 1) 0%,
        rgba(30, 47, 122, 1) 100%
    );
    color: #fff;
    border-radius: 14px;
    padding: 10px 14px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 10px 18px rgba(23, 37, 84, 0.12);
    font-family: inherit;
    font-size: inherit;
}

.btn:hover:not(:disabled) {
    filter: brightness(1.05);
}

.btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.smallHint {
    margin-top: 10px;
    color: #0f172a;
    font-size: 15px;
    text-align: center;
}

.iconBtn {
    border: 1px solid var(--border);
    background: rgba(255, 255, 255, 0.92);
    border-radius: 14px;
    padding: 10px 12px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary-800);
    font-family: inherit;
}

.iconBtn:hover {
    border-color: rgba(36, 59, 157, 0.28);
    box-shadow: 0 0 0 4px rgba(36, 59, 157, 0.08);
}

.errorAlert {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.3);
    border-radius: 12px;
    padding: 12px 14px;
    color: #dc2626;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideDown 0.3s ease-out;
}

.successAlert {
    background: rgba(34, 197, 94, 0.1);
    border: 1px solid rgba(34, 197, 94, 0.3);
    border-radius: 12px;
    padding: 12px 14px;
    color: #16a34a;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideDown 0.3s ease-out;
}

.errorAlert svg,
.successAlert svg {
    flex-shrink: 0;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 480px) {
    .loginCard {
        padding: 18px;
    }

    .phoneGroup {
        flex-direction: column;
    }

    .countryCode {
        flex: 1;
        width: 100%;
    }

    .twoColumnGroup {
        grid-template-columns: 1fr;
    }
}

/* RTL Support */
[dir='rtl'] .selectInput {
    background-position: left 12px center;
    padding-right: 12px;
    padding-left: 36px;
}
</style>
