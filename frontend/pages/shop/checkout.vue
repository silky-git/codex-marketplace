<template>
    <main class="page">
        <div class="container-index">
            <h1 class="page__title">{{ $t('ecommerce.checkout') }}</h1>
            <p class="page__sub">
                {{
                    $t('checkoutSubtitle') ||
                        'Select delivery address and review order.'
                }}
            </p>

            <div class="row" style="align-items: flex-start;">
                <!-- Main Content -->
                <section class="col">
                    <!-- Address Section -->
                    <div style="margin-bottom: 24px;">
                        <h2
                            class="section-title"
                            style="font-size: 18px; font-weight: 900; color: var(--text); margin-bottom: 12px;"
                        >
                            {{ $t('billingAddress') || 'Billing Address' }}
                        </h2>

                        <div
                            v-if="getAddresses.length > 0"
                            class="grid"
                            style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 12px;"
                        >
                            <label
                                v-for="address in getAddresses"
                                :key="address.id"
                                style="cursor: pointer;"
                            >
                                <input
                                    type="radio"
                                    :value="address.id"
                                    v-model="selectedAddressId"
                                    @change="make_address_default(address.id)"
                                    name="address"
                                    style="display: none;"
                                />
                                <div
                                    class="card address-card"
                                    :class="{
                                        selected:
                                            selectedAddressId === address.id
                                    }"
                                    style="transition: all 0.2s;"
                                >
                                    <div class="card__pad">
                                        <h3
                                            style="font-weight: 900; margin: 0 0 8px 0; font-size: 14px; color: var(--text);"
                                        >
                                            {{
                                                $t('billingAddress') ||
                                                    'Billing Address'
                                            }}
                                        </h3>
                                        <div
                                            style="color: var(--sub); font-size: 13px; line-height: 1.6;"
                                        >
                                            <div>{{ address.address }}</div>
                                            <div>
                                                {{ address.city_name }},
                                                {{ address.state }}
                                            </div>
                                            <div>
                                                {{ address.country_name }}
                                            </div>
                                            <div
                                                style="margin-top: 8px; font-weight: 600;"
                                            >
                                                {{ address.phone }}
                                            </div>
                                            <div style="font-size: 12px;">
                                                {{ address.zip_code }}
                                            </div>
                                            <nuxt-link
                                                to="/pages/addresses"
                                                class="checkout-edit-link"
                                                style="color: #29265f; text-decoration: none; font-size: 12px; margin-top: 8px; display: inline-block;"
                                            >
                                                {{
                                                    $t('editAddress') || 'Edit'
                                                }}
                                                {{
                                                    $i18n.locale === 'ar'
                                                        ? '←'
                                                        : '→'
                                                }}
                                            </nuxt-link>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <div v-else class="card" style="margin-bottom: 24px;">
                            <div class="card__pad">
                                <h3
                                    style="font-weight: 900; margin-bottom: 16px;"
                                >
                                    {{
                                        $t('addAddress') ||
                                            'Add Delivery Address'
                                    }}
                                </h3>
                                <form @submit.prevent="addAddress(newAddress)">
                                    <div style="display: grid; gap: 12px;">
                                        <div>
                                            <label
                                                style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 4px; color: var(--text);"
                                                >{{
                                                    $t('address') || 'Address'
                                                }}</label
                                            >
                                            <input
                                                type="text"
                                                v-model="newAddress.address"
                                                class="form-input"
                                                placeholder="Street address"
                                                required
                                            />
                                        </div>
                                        <div
                                            style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;"
                                        >
                                            <div>
                                                <label
                                                    style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 4px; color: var(--text);"
                                                    >{{
                                                        $t('city') || 'City'
                                                    }}</label
                                                >
                                                <input
                                                    type="text"
                                                    v-model="
                                                        newAddress.city_name
                                                    "
                                                    class="form-input"
                                                    placeholder="City"
                                                    required
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 4px; color: var(--text);"
                                                    >{{
                                                        $t('state') || 'State'
                                                    }}</label
                                                >
                                                <input
                                                    type="text"
                                                    v-model="newAddress.state"
                                                    class="form-input"
                                                    placeholder="State"
                                                    required
                                                />
                                            </div>
                                        </div>
                                        <div
                                            style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;"
                                        >
                                            <div>
                                                <label
                                                    style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 4px; color: var(--text);"
                                                    >{{
                                                        $t('country') ||
                                                            'Country'
                                                    }}</label
                                                >
                                                <input
                                                    type="text"
                                                    v-model="
                                                        newAddress.country_name
                                                    "
                                                    class="form-input"
                                                    placeholder="Country"
                                                    required
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 4px; color: var(--text);"
                                                    >{{
                                                        $t('zip') || 'Zip Code'
                                                    }}</label
                                                >
                                                <input
                                                    type="text"
                                                    v-model="
                                                        newAddress.zip_code
                                                    "
                                                    class="form-input"
                                                    placeholder="Zip code"
                                                    required
                                                />
                                            </div>
                                        </div>
                                        <div
                                            style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;"
                                        >
                                            <div>
                                                <label
                                                    style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 4px; color: var(--text);"
                                                    >{{
                                                        $t('phone') || 'Phone'
                                                    }}</label
                                                >
                                                <input
                                                    type="text"
                                                    v-model="newAddress.phone"
                                                    class="form-input"
                                                    placeholder="Phone number"
                                                    required
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 4px; color: var(--text);"
                                                    >Type *</label
                                                >
                                                <select
                                                    v-model="newAddress.type"
                                                    class="form-input"
                                                    required
                                                >
                                                    <option value="" disabled
                                                        >Select address
                                                        type</option
                                                    >
                                                    <option value="billing"
                                                        >Billing</option
                                                    >
                                                    <option value="shipping"
                                                        >Shipping</option
                                                    >
                                                </select>
                                            </div>
                                        </div>
                                        <button
                                            type="submit"
                                            class="btn btn--primary btn--block"
                                            :disabled="loading.create"
                                        >
                                            {{
                                                loading.create
                                                    ? '...'
                                                    : $t('addAddress') ||
                                                      'Add Address'
                                            }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method Section -->
                    <div style="margin-bottom: 24px;">
                        <h2
                            class="section-title"
                            style="font-size: 18px; font-weight: 900; color: var(--text); margin-bottom: 12px;"
                        >
                            {{ $t('paymentMethod') || 'Payment Method' }}
                        </h2>

                        <!-- Loading State -->
                        <div
                            v-if="loadingMethods"
                            style="display: flex; align-items: center; gap: 10px; padding: 20px; color: var(--sub); font-size: 13px;"
                        >
                            <svg
                                class="spin"
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="#29265f"
                                stroke-width="2"
                            >
                                <path
                                    d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"
                                />
                            </svg>
                            {{
                                $t('loadingPaymentMethods') ||
                                    'Loading payment methods...'
                            }}
                        </div>

                        <!-- Error State -->
                        <div
                            v-else-if="methodsError"
                            style="padding: 16px; background: #fff5f5; border: 1px solid #fed7d7; border-radius: 8px; color: #c53030; font-size: 13px;"
                        >
                            {{
                                $t('failedLoadPaymentMethods') ||
                                    'Failed to load payment methods. Please refresh.'
                            }}
                        </div>

                        <div v-else class="payment-methods">
                            <label
                                v-for="method in paymentMethods"
                                :key="method.id"
                                class="payment-option"
                                :class="{
                                    selected: payment_method === method.code
                                }"
                            >
                                <input
                                    type="radio"
                                    :value="method.code"
                                    v-model="payment_method"
                                    name="payment_method"
                                    style="display: none;"
                                />
                                <div class="card" style="transition: all 0.2s;">
                                    <div class="card__pad">
                                        <div
                                            style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;"
                                        >
                                            <div
                                                class="radio-circle"
                                                :class="{
                                                    checked:
                                                        payment_method ===
                                                        method.code
                                                }"
                                            ></div>
                                            <div
                                                style="display: flex; align-items: center; gap: 10px; flex: 1;"
                                            >
                                                <h3
                                                    style="font-weight: 900; margin: 0; font-size: 14px; color: var(--text);"
                                                >
                                                    {{
                                                        getLocaleText(
                                                            method.name
                                                        )
                                                    }}
                                                </h3>
                                                <!-- Payment Method Icons -->
                                                <div
                                                    v-if="
                                                        method.code ===
                                                            'hyperpay'
                                                    "
                                                    style="display: flex; gap: 4px; align-items: center;"
                                                >
                                                    <span
                                                        style="background: #1434CB; color: white; font-size: 9px; font-weight: 700; padding: 2px 5px; border-radius: 3px;"
                                                        >VISA</span
                                                    >
                                                    <span
                                                        style="background: #EB001B; color: white; font-size: 9px; font-weight: 700; padding: 2px 5px; border-radius: 3px;"
                                                        >MC</span
                                                    >
                                                    <span
                                                        style="background: #00722A; color: white; font-size: 9px; font-weight: 700; padding: 2px 5px; border-radius: 3px;"
                                                        >mada</span
                                                    >
                                                </div>
                                                <div
                                                    v-else-if="
                                                        method.code ===
                                                            'bank_transfer'
                                                    "
                                                    style="display: flex; align-items: center;"
                                                >
                                                    <svg
                                                        width="18"
                                                        height="18"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="#29265f"
                                                        stroke-width="2"
                                                    >
                                                        <path
                                                            d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11M20 10v11M8 10v11M12 10v11M16 10v11"
                                                        />
                                                    </svg>
                                                </div>
                                                <div
                                                    v-else-if="
                                                        method.code === 'cod' ||
                                                            method.code ===
                                                                'cash_on_delivery'
                                                    "
                                                    style="display: flex; align-items: center;"
                                                >
                                                    <svg
                                                        width="18"
                                                        height="18"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="#29265f"
                                                        stroke-width="2"
                                                    >
                                                        <rect
                                                            x="1"
                                                            y="4"
                                                            width="22"
                                                            height="16"
                                                            rx="2"
                                                        />
                                                        <path d="M1 10h22" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                        <p
                                            v-if="
                                                getLocaleText(
                                                    method.description
                                                )
                                            "
                                            class="payment-method-desc"
                                            style="color: var(--sub); font-size: 13px; margin: 0 0 12px 36px;"
                                        >
                                            {{
                                                getLocaleText(
                                                    method.description
                                                )
                                            }}
                                        </p>
                                        <!-- HyperPay Card Form -->
                                        <div
                                            v-if="
                                                payment_method ===
                                                    method.code &&
                                                    method.code === 'hyperpay'
                                            "
                                            class="payment-details"
                                        >
                                            <div
                                                class="card-form"
                                                style="margin-left: 36px; padding: 20px; background: #f8f9fa; border-radius: 8px;"
                                            >
                                                <!-- Brand Selection -->
                                                <div
                                                    style="margin-bottom: 16px;"
                                                >
                                                    <label
                                                        style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; color: var(--text);"
                                                        >{{
                                                            $t('cardBrand') ||
                                                                'Brand'
                                                        }}
                                                        <span
                                                            style="color:#e53e3e;"
                                                            >*</span
                                                        ></label
                                                    >
                                                    <div
                                                        style="display: flex; gap: 8px; align-items: center;"
                                                    >
                                                        <select
                                                            v-model="
                                                                cardDetails.brand
                                                            "
                                                            class="form-input"
                                                            style="flex: 1; max-width: 200px;"
                                                        >
                                                            <option value="visa"
                                                                >Visa</option
                                                            >
                                                            <option
                                                                value="mastercard"
                                                                >Mastercard</option
                                                            >
                                                            <option value="mada"
                                                                >Mada</option
                                                            >
                                                        </select>
                                                        <div
                                                            class="card-brand-icon"
                                                        >
                                                            <svg
                                                                v-if="
                                                                    cardDetails.brand ===
                                                                        'visa'
                                                                "
                                                                width="40"
                                                                height="26"
                                                                viewBox="0 0 40 26"
                                                                fill="none"
                                                            >
                                                                <rect
                                                                    width="40"
                                                                    height="26"
                                                                    rx="4"
                                                                    fill="white"
                                                                />
                                                                <path
                                                                    d="M16.7 17.8L18.2 8.2H20.6L19.1 17.8H16.7ZM29 8.4C28.5 8.2 27.8 8 26.9 8 24.4 8 22.7 9.3 22.7 11.1 22.7 12.5 24 13.3 25 13.8 26 14.3 26.4 14.6 26.4 15.1 26.4 15.8 25.6 16.1 24.8 16.1 23.7 16.1 23.1 16 22.2 15.6L21.8 15.4L21.5 17.2C22.1 17.5 23.2 17.8 24.4 17.8 27.1 17.8 28.7 16.5 28.7 14.6 28.7 13.5 27.9 12.7 26.3 12 25.4 11.6 24.9 11.3 24.9 10.8 24.9 10.4 25.4 9.9 26.5 9.9 27.3 9.9 27.9 10.1 28.4 10.3L28.7 10.4L29 8.4ZM33.7 8.2H31.9C31.3 8.2 30.9 8.4 30.6 9L27 17.8H29.7L30.2 16.4H33.5L33.8 17.8H36.1L34.1 8.2H33.7ZM30.9 14.4L32.1 10.9L32.8 14.4H30.9ZM14.8 8.2L12.4 15.1L12.2 14C11.7 12.3 10.1 10.5 8.3 9.6L10.5 17.8H13.2L17.5 8.2H14.8Z"
                                                                    fill="#1434CB"
                                                                />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Card Number -->
                                                <div
                                                    style="margin-bottom: 16px;"
                                                >
                                                    <label
                                                        style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; color: var(--text);"
                                                        >{{
                                                            $t('cardNumber') ||
                                                                'Card Number'
                                                        }}
                                                        <span
                                                            style="color:#e53e3e;"
                                                            >*</span
                                                        ></label
                                                    >
                                                    <div
                                                        style="position: relative;"
                                                    >
                                                        <input
                                                            type="text"
                                                            inputmode="numeric"
                                                            v-model="
                                                                cardDetails.number
                                                            "
                                                            @input="
                                                                formatCardNumber
                                                            "
                                                            @keypress="
                                                                e => {
                                                                    if (
                                                                        !/[0-9]/.test(
                                                                            e.key
                                                                        )
                                                                    )
                                                                        e.preventDefault();
                                                                }
                                                            "
                                                            @blur="
                                                                validateCardField(
                                                                    'number'
                                                                )
                                                            "
                                                            class="form-input card-number-input"
                                                            :class="{
                                                                'input--error':
                                                                    cardErrors.number
                                                            }"
                                                            placeholder="1234 5678 9012 3456"
                                                            maxlength="19"
                                                            style="padding-right: 40px;"
                                                        />
                                                        <div
                                                            class="card-icon-wrapper"
                                                            style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%);"
                                                        >
                                                            <svg
                                                                width="20"
                                                                height="20"
                                                                viewBox="0 0 20 20"
                                                                fill="#dc3545"
                                                            >
                                                                <rect
                                                                    x="2"
                                                                    y="4"
                                                                    width="16"
                                                                    height="12"
                                                                    rx="2"
                                                                    stroke="currentColor"
                                                                    stroke-width="1.5"
                                                                    fill="none"
                                                                />
                                                                <path
                                                                    d="M2 8h16"
                                                                    stroke="currentColor"
                                                                    stroke-width="1.5"
                                                                />
                                                                <circle
                                                                    cx="6"
                                                                    cy="12"
                                                                    r="1"
                                                                    fill="currentColor"
                                                                />
                                                                <circle
                                                                    cx="9"
                                                                    cy="12"
                                                                    r="1"
                                                                    fill="currentColor"
                                                                />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <span
                                                        v-if="cardErrors.number"
                                                        class="field-error"
                                                        >{{
                                                            cardErrors.number
                                                        }}</span
                                                    >
                                                </div>

                                                <!-- Expiry Date and CVV Row -->
                                                <div
                                                    style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;"
                                                >
                                                    <div>
                                                        <label
                                                            style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; color: var(--text);"
                                                            >{{
                                                                $t(
                                                                    'expiryDate'
                                                                ) ||
                                                                    'Expiry Date'
                                                            }}
                                                            <span
                                                                style="color:#e53e3e;"
                                                                >*</span
                                                            ></label
                                                        >
                                                        <div
                                                            style="position: relative;"
                                                        >
                                                            <input
                                                                type="text"
                                                                v-model="
                                                                    cardDetails.expiry
                                                                "
                                                                @focus="
                                                                    showExpiryPicker = true
                                                                "
                                                                @blur="
                                                                    validateCardField(
                                                                        'expiry'
                                                                    )
                                                                "
                                                                class="form-input"
                                                                :class="{
                                                                    'input--error':
                                                                        cardErrors.expiry
                                                                }"
                                                                placeholder="12/26"
                                                                readonly
                                                                style="cursor: pointer;"
                                                            />
                                                            <div
                                                                v-if="
                                                                    showExpiryPicker
                                                                "
                                                                class="expiry-picker"
                                                                style="position: absolute; top: 100%; left: 0; margin-top: 4px; background: white; border: 1px solid var(--border); border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 1000; padding: 16px; width: 280px;"
                                                            >
                                                                <div
                                                                    style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;"
                                                                >
                                                                    <h4
                                                                        style="margin: 0; font-size: 14px; font-weight: 600;"
                                                                    >
                                                                        Select
                                                                        Expiry
                                                                        Date
                                                                    </h4>
                                                                    <button
                                                                        type="button"
                                                                        @click="
                                                                            showExpiryPicker = false
                                                                        "
                                                                        style="background: none; border: none; cursor: pointer; font-size: 20px; color: var(--sub); padding: 0; line-height: 1;"
                                                                    >
                                                                        ×
                                                                    </button>
                                                                </div>

                                                                <div
                                                                    style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;"
                                                                >
                                                                    <div>
                                                                        <label
                                                                            style="display: block; font-size: 12px; margin-bottom: 4px; color: var(--sub);"
                                                                            >Month</label
                                                                        >
                                                                        <select
                                                                            v-model="
                                                                                selectedMonth
                                                                            "
                                                                            class="form-input"
                                                                            style="width: 100%;"
                                                                        >
                                                                            <option
                                                                                value=""
                                                                                >MM</option
                                                                            >
                                                                            <option
                                                                                v-for="m in 12"
                                                                                :key="
                                                                                    m
                                                                                "
                                                                                :value="
                                                                                    String(
                                                                                        m
                                                                                    ).padStart(
                                                                                        2,
                                                                                        '0'
                                                                                    )
                                                                                "
                                                                                >{{
                                                                                    String(
                                                                                        m
                                                                                    ).padStart(
                                                                                        2,
                                                                                        '0'
                                                                                    )
                                                                                }}</option
                                                                            >
                                                                        </select>
                                                                    </div>
                                                                    <div>
                                                                        <label
                                                                            style="display: block; font-size: 12px; margin-bottom: 4px; color: var(--sub);"
                                                                            >Year</label
                                                                        >
                                                                        <select
                                                                            v-model="
                                                                                selectedYear
                                                                            "
                                                                            class="form-input"
                                                                            style="width: 100%;"
                                                                        >
                                                                            <option
                                                                                value=""
                                                                                >YY</option
                                                                            >
                                                                            <option
                                                                                v-for="y in 15"
                                                                                :key="
                                                                                    y
                                                                                "
                                                                                :value="
                                                                                    String(
                                                                                        new Date().getFullYear() +
                                                                                            y -
                                                                                            1
                                                                                    ).slice(
                                                                                        -2
                                                                                    )
                                                                                "
                                                                                >{{
                                                                                    new Date().getFullYear() +
                                                                                        y -
                                                                                        1
                                                                                }}</option
                                                                            >
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <button
                                                                    type="button"
                                                                    @click="
                                                                        setExpiryDate
                                                                    "
                                                                    :disabled="
                                                                        !selectedMonth ||
                                                                            !selectedYear
                                                                    "
                                                                    class="btn btn--primary btn--block btn--sm"
                                                                >
                                                                    Confirm
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <span
                                                            v-if="
                                                                cardErrors.expiry
                                                            "
                                                            class="field-error"
                                                            >{{
                                                                cardErrors.expiry
                                                            }}</span
                                                        >
                                                    </div>
                                                    <div>
                                                        <label
                                                            style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; color: var(--text);"
                                                            >{{
                                                                $t('cvv') ||
                                                                    'CVV'
                                                            }}
                                                            <span
                                                                style="color:#e53e3e;"
                                                                >*</span
                                                            ></label
                                                        >
                                                        <input
                                                            type="text"
                                                            v-model="
                                                                cardDetails.cvv
                                                            "
                                                            @input="formatCVV"
                                                            @blur="
                                                                validateCardField(
                                                                    'cvv'
                                                                )
                                                            "
                                                            class="form-input"
                                                            :class="{
                                                                'input--error':
                                                                    cardErrors.cvv
                                                            }"
                                                            placeholder="123"
                                                            maxlength="4"
                                                        />
                                                        <span
                                                            v-if="
                                                                cardErrors.cvv
                                                            "
                                                            class="field-error"
                                                            >{{
                                                                cardErrors.cvv
                                                            }}</span
                                                        >
                                                    </div>
                                                </div>

                                                <!-- Card Holder -->
                                                <div style="margin-bottom: 0;">
                                                    <label
                                                        style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; color: var(--text);"
                                                        >{{
                                                            $t('cardHolder') ||
                                                                'Card holder'
                                                        }}
                                                        <span
                                                            style="color:#e53e3e;"
                                                            >*</span
                                                        ></label
                                                    >
                                                    <input
                                                        type="text"
                                                        v-model="
                                                            cardDetails.holder
                                                        "
                                                        @input="
                                                            formatCardHolder
                                                        "
                                                        @keypress="
                                                            e => {
                                                                if (
                                                                    !/[a-zA-Z\u0600-\u06FF ]/.test(
                                                                        e.key
                                                                    )
                                                                )
                                                                    e.preventDefault();
                                                            }
                                                        "
                                                        @blur="
                                                            validateCardField(
                                                                'holder'
                                                            )
                                                        "
                                                        class="form-input"
                                                        :class="{
                                                            'input--error':
                                                                cardErrors.holder
                                                        }"
                                                        placeholder="John Doe"
                                                        style="text-transform: uppercase;"
                                                    />
                                                    <span
                                                        v-if="cardErrors.holder"
                                                        class="field-error"
                                                        >{{
                                                            cardErrors.holder
                                                        }}</span
                                                    >
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Bank Transfer Details -->
                                        <div
                                            v-if="
                                                payment_method ===
                                                    method.code &&
                                                    method.code ===
                                                        'bank_transfer'
                                            "
                                            class="payment-details"
                                        >
                                            <div
                                                class="bank-details-inner"
                                                style="margin-left: 36px; padding: 16px; background: #f8f9fa; border-radius: 6px; border-left: 3px solid #29265f;"
                                            >
                                                <div
                                                    style="margin-bottom: 12px;"
                                                >
                                                    <div
                                                        style="font-size: 12px; color: var(--sub); margin-bottom: 4px;"
                                                    >
                                                        {{
                                                            $t('bankName') ||
                                                                'Bank Name'
                                                        }}
                                                    </div>
                                                    <div
                                                        style="font-weight: 600; font-size: 14px; color: var(--text);"
                                                    >
                                                        {{
                                                            bankDetails.bankName ||
                                                                'National Bank'
                                                        }}
                                                    </div>
                                                </div>
                                                <div
                                                    style="margin-bottom: 12px;"
                                                >
                                                    <div
                                                        style="font-size: 12px; color: var(--sub); margin-bottom: 4px;"
                                                    >
                                                        {{
                                                            $t(
                                                                'accountNumber'
                                                            ) ||
                                                                'Account Number'
                                                        }}
                                                    </div>
                                                    <div
                                                        style="font-weight: 600; font-size: 14px; color: var(--text); font-family: monospace;"
                                                    >
                                                        {{
                                                            bankDetails.accountNumber ||
                                                                'XXXX-XXXX-XXXX-1234'
                                                        }}
                                                    </div>
                                                </div>
                                                <div
                                                    style="margin-bottom: 12px;"
                                                >
                                                    <div
                                                        style="font-size: 12px; color: var(--sub); margin-bottom: 4px;"
                                                    >
                                                        {{
                                                            $t('accountName') ||
                                                                'Account Name'
                                                        }}
                                                    </div>
                                                    <div
                                                        style="font-weight: 600; font-size: 14px; color: var(--text);"
                                                    >
                                                        {{
                                                            bankDetails.accountName ||
                                                                'Marketplace Company Ltd.'
                                                        }}
                                                    </div>
                                                </div>
                                                <div
                                                    style="margin-bottom: 12px;"
                                                >
                                                    <div
                                                        style="font-size: 12px; color: var(--sub); margin-bottom: 4px;"
                                                    >
                                                        {{
                                                            $t('iban') || 'IBAN'
                                                        }}
                                                    </div>
                                                    <div
                                                        style="font-weight: 600; font-size: 14px; color: var(--text); font-family: monospace;"
                                                    >
                                                        {{
                                                            bankDetails.iban ||
                                                                'SA00 0000 0000 0000 0000 0000'
                                                        }}
                                                    </div>
                                                </div>
                                                <div
                                                    style="margin-top: 16px; padding-top: 12px; border-top: 1px solid var(--border);"
                                                >
                                                    <p
                                                        style="font-size: 12px; color: var(--sub); margin: 0; line-height: 1.5;"
                                                    >
                                                        {{
                                                            $t(
                                                                'bankTransferInstructions'
                                                            ) ||
                                                                'Please use your order number as payment reference. Your order will be processed after we receive the payment.'
                                                        }}
                                                    </p>
                                                </div>

                                                <!-- Transfer Proof Upload -->
                                                <div
                                                    style="margin-top: 16px; padding-top: 12px; border-top: 1px solid var(--border);"
                                                >
                                                    <div
                                                        style="font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px;"
                                                    >
                                                        {{
                                                            $t(
                                                                'transferProofTitle'
                                                            ) ||
                                                                'Proof of Payment'
                                                        }}
                                                        <span
                                                            style="font-size: 11px; font-weight: 400; color: var(--sub); margin-left: 6px;"
                                                        >
                                                            {{
                                                                $t(
                                                                    'transferProofOptional'
                                                                ) || 'Optional'
                                                            }}
                                                        </span>
                                                    </div>
                                                    <p
                                                        style="font-size: 12px; color: var(--sub); margin: 0 0 10px; line-height: 1.5;"
                                                    >
                                                        {{
                                                            $t(
                                                                'transferProofNote'
                                                            ) ||
                                                                'Upload your bank transfer receipt so we can process your order faster.'
                                                        }}
                                                    </p>

                                                    <!-- Hidden file input -->
                                                    <input
                                                        ref="transferProofInput"
                                                        type="file"
                                                        accept=".jpg,.jpeg,.png,.pdf"
                                                        style="display: none;"
                                                        @change="
                                                            handleTransferProofChange
                                                        "
                                                    />

                                                    <!-- File selected state -->
                                                    <div
                                                        v-if="
                                                            transferProofFileName
                                                        "
                                                        style="display: flex; align-items: center; gap: 8px; padding: 8px 10px; background: #f0f7f0; border-radius: 4px; border: 1px solid #c3e6c3; margin-bottom: 8px;"
                                                    >
                                                        <svg
                                                            width="14"
                                                            height="14"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="#27ae60"
                                                            stroke-width="2"
                                                        >
                                                            <polyline
                                                                points="20 6 9 17 4 12"
                                                            />
                                                        </svg>
                                                        <span
                                                            style="font-size: 12px; color: #1a7a1a; flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"
                                                            >{{
                                                                transferProofFileName
                                                            }}</span
                                                        >
                                                        <button
                                                            type="button"
                                                            style="background: none; border: none; padding: 0; cursor: pointer; color: var(--sub); line-height: 1;"
                                                            @click="
                                                                removeTransferProof
                                                            "
                                                        >
                                                            <svg
                                                                width="14"
                                                                height="14"
                                                                viewBox="0 0 24 24"
                                                                fill="none"
                                                                stroke="currentColor"
                                                                stroke-width="2"
                                                            >
                                                                <line
                                                                    x1="18"
                                                                    y1="6"
                                                                    x2="6"
                                                                    y2="18"
                                                                />
                                                                <line
                                                                    x1="6"
                                                                    y1="6"
                                                                    x2="18"
                                                                    y2="18"
                                                                />
                                                            </svg>
                                                        </button>
                                                    </div>

                                                    <!-- Upload button -->
                                                    <button
                                                        v-if="
                                                            !transferProofFileName
                                                        "
                                                        type="button"
                                                        style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; font-size: 12px; font-weight: 500; border: 1px solid #29265f; border-radius: 4px; background: #fff; color: #29265f; cursor: pointer;"
                                                        @click="
                                                            triggerTransferProofInput
                                                        "
                                                    >
                                                        <svg
                                                            width="14"
                                                            height="14"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                        >
                                                            <path
                                                                d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"
                                                            />
                                                            <polyline
                                                                points="17 8 12 3 7 8"
                                                            />
                                                            <line
                                                                x1="12"
                                                                y1="3"
                                                                x2="12"
                                                                y2="15"
                                                            />
                                                        </svg>
                                                        {{
                                                            $t(
                                                                'uploadProofNow'
                                                            ) ||
                                                                'Upload Proof Now'
                                                        }}
                                                    </button>
                                                    <button
                                                        v-else
                                                        type="button"
                                                        style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; font-size: 12px; font-weight: 500; border: 1px solid var(--border); border-radius: 4px; background: #fff; color: var(--sub); cursor: pointer;"
                                                        @click="
                                                            triggerTransferProofInput
                                                        "
                                                    >
                                                        {{
                                                            $t(
                                                                'replaceProof'
                                                            ) || 'Replace'
                                                        }}
                                                    </button>

                                                    <!-- Inline validation error -->
                                                    <p
                                                        v-if="
                                                            transferProofError
                                                        "
                                                        style="font-size: 11px; color: #e53e3e; margin: 6px 0 0;"
                                                    >
                                                        {{ transferProofError }}
                                                    </p>

                                                    <!-- File type hint and defer note -->
                                                    <p
                                                        style="font-size: 11px; color: var(--sub); margin: 6px 0 0;"
                                                    >
                                                        {{
                                                            $t(
                                                                'transferProofFileTypes'
                                                            ) ||
                                                                'JPG, PNG or PDF — max 5 MB'
                                                        }}
                                                    </p>
                                                    <p
                                                        style="font-size: 11px; color: var(--sub); margin: 4px 0 0;"
                                                    >
                                                        {{
                                                            $t(
                                                                'deferUploadNote'
                                                            ) ||
                                                                'You can upload proof later from My Orders.'
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Cash on Delivery / COD Info -->
                                        <div
                                            v-if="
                                                payment_method ===
                                                    method.code &&
                                                    (method.code === 'cod' ||
                                                        method.code ===
                                                            'cash_on_delivery')
                                            "
                                            class="payment-details"
                                        >
                                            <div
                                                class="cod-info-inner"
                                                style="margin-left: 36px; padding: 12px; background: #f0f7ff; border-radius: 6px; display: flex; gap: 8px; align-items: start;"
                                            >
                                                <svg
                                                    style="width: 16px; height: 16px; flex-shrink: 0; margin-top: 2px;"
                                                    fill="#29265f"
                                                    viewBox="0 0 20 20"
                                                >
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                                <p
                                                    style="font-size: 12px; color: #29265f; margin: 0; line-height: 1.5;"
                                                >
                                                    {{
                                                        getLocaleText(
                                                            method.note
                                                        ) ||
                                                            $t(
                                                                'cashOnDeliveryInfo'
                                                            ) ||
                                                            'You have selected Cash on Delivery. Please have the exact amount ready when the delivery arrives.'
                                                    }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </section>

                <!-- Sidebar Summary -->
                <aside class="sidebar">
                    <div class="card">
                        <div class="card__pad">
                            <div
                                style="font-weight: 900; font-size: 16px; margin-bottom: 12px;"
                            >
                                {{ $t('orderSummary') || 'Order Summary' }}
                            </div>

                            <!-- Order Items -->
                            <div
                                style="max-height: 300px; overflow-y: auto; margin-bottom: 12px;"
                            >
                                <div
                                    v-for="(product, index) in cartList"
                                    :key="index"
                                    style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px; padding-bottom: 8px; border-bottom: 1px solid var(--border);"
                                >
                                    <div style="flex: 1; color: var(--text);">
                                        <div
                                            style="font-weight: 600; margin-bottom: 2px;"
                                        >
                                            {{ product.name }}
                                        </div>
                                        <div
                                            style="color: var(--sub); font-size: 12px;"
                                        >
                                            {{ $t('qty') }}
                                            {{ product.quantity }}
                                        </div>
                                    </div>
                                    <div
                                        style="font-weight: 900; text-align: right;"
                                    >
                                        <CurrencySymbol />{{
                                            formatPrice(
                                                (product.sale_price ||
                                                    product.price) *
                                                    product.quantity
                                            )
                                        }}
                                    </div>
                                </div>
                            </div>

                            <div
                                style="border-top: 2px solid var(--border); margin: 12px 0;"
                            ></div>

                            <!-- Summary Details -->
                            <div
                                style="display: flex; justify-content: space-between; color: var(--sub); font-size: 13px; margin: 8px 0;"
                            >
                                <span>{{ $t('subtotal') || 'Subtotal' }}</span>
                                <span
                                    style="color: var(--text); font-weight: 900;"
                                    ><CurrencySymbol />{{
                                        formatPrice(getSubtotal || 0)
                                    }}</span
                                >
                            </div>

                            <div
                                style="display: flex; justify-content: space-between; color: var(--sub); font-size: 13px; margin: 8px 0;"
                            >
                                <span>{{ $t('shipping') || 'Shipping' }}</span>
                                <span
                                    style="color: var(--text); font-weight: 900;"
                                    ><CurrencySymbol />{{
                                        formatPrice(getShipping || 0)
                                    }}</span
                                >
                            </div>

                            <div
                                style="border-top: 1px solid var(--border); margin: 12px 0;"
                            ></div>

                            <div
                                style="display: flex; justify-content: space-between; font-size: 14px; margin: 8px 0;"
                            >
                                <span style="font-weight: 900;">{{
                                    $t('total') || 'Total'
                                }}</span>
                                <span
                                    style="font-weight: 900; color: #29265f; font-size: 16;"
                                    ><CurrencySymbol />{{
                                        formatPrice(getTotal || 0)
                                    }}</span
                                >
                            </div>

                            <button
                                type="button"
                                :disabled="loading.makeOrder || !canPlaceOrder"
                                class="btn btn--primary btn--block"
                                @click="makeOrder()"
                                style="margin-top: 16px; display: flex; align-items: center; justify-content: center; gap: 8px;"
                            >
                                <svg
                                    v-if="loading.makeOrder"
                                    class="spin"
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.5"
                                >
                                    <path
                                        d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"
                                    />
                                </svg>
                                {{
                                    loading.makeOrder
                                        ? $t('processingOrder') ||
                                          'Processing...'
                                        : $t('placeOrder') || 'Place Order'
                                }}
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>
</template>
<script>
import { mapGetters, mapActions } from 'vuex';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';
import Repository, { baseUrl, publicApiUrl } from '~/repositories/repository';

export default {
    middleware: 'checkout-auth',
    components: {
        CurrencySymbol
    },
    data: function() {
        return {
            toggleState: [true, false, false, false, false],
            payment_method: '',
            selectedAddress: {},
            selectedAddressId: null,
            newAddress: {
                type: 'billing'
            },
            btn_loading: false,
            loading: { create: false, fetch: false, makeOrder: false },
            paymentMethods: [],
            loadingMethods: false,
            methodsError: false,
            bankDetails: {
                bankName: 'National Bank',
                accountNumber: 'XXXX-XXXX-XXXX-1234',
                accountName: 'Marketplace Company Ltd.',
                iban: 'SA00 0000 0000 0000 0000 0000'
            },
            transferProofFile: null,
            transferProofFileName: '',
            transferProofError: '',
            cardDetails: {
                brand: 'visa',
                number: '',
                expiry: '',
                expiryMonth: '',
                cvv: '',
                holder: ''
            },
            cardErrors: {
                number: '',
                expiry: '',
                cvv: '',
                holder: ''
            },
            formSubmitted: false,
            showExpiryPicker: false,
            selectedMonth: '',
            selectedYear: ''
        };
    },
    computed: {
        ...mapGetters('cart', [
            'cartList',
            'getSubtotal',
            'getDiscount',
            'getShipping',
            'getTax',
            'getTotal'
        ]),
        ...mapGetters('addresses', ['getAddresses']),
        canPlaceOrder() {
            if (!this.selectedAddressId || !this.payment_method) return false;
            if (this.payment_method === 'hyperpay') {
                const cd = this.cardDetails;
                const digits = (cd.number || '').replace(/\s/g, '');
                return (
                    digits.length >= 13 &&
                    cd.expiry.length === 5 &&
                    cd.cvv.length >= 3 &&
                    cd.holder.trim().length >= 3
                );
            }
            return true;
        }
    },
    created: function() {
        this.fetchPaymentMethods();
        this.loading.fetch = false;
        this.fetchAddresses().then(() => {
            this.loading.fetch = true;
            const defaultAddr = this.getAddresses.find(
                address => address.default == 1
            );
            if (defaultAddr) {
                this.selectedAddressId = defaultAddr.id;
                this.selectedAddress = defaultAddr;
            } else if (this.getAddresses.length > 0) {
                this.selectedAddressId = this.getAddresses[0].id;
                this.selectedAddress = this.getAddresses[0];
            }
        });
    },
    mounted() {
        // Close expiry picker when clicking outside
        document.addEventListener('click', e => {
            if (this.showExpiryPicker) {
                const picker = this.$el.querySelector('.expiry-picker');
                const input = e.target.closest('input[readonly]');
                if (picker && !picker.contains(e.target) && !input) {
                    this.showExpiryPicker = false;
                }
            }
        });
    },
    methods: {
        ...mapActions('cart', ['CartZero']),
        ...mapActions('addresses', [
            'CreateAddress',
            'UpdateAddress',
            'DeleteAddress',
            'SetDefaultAddress',
            'fetchAddresses'
        ]),
        formatPrice(price) {
            if (!price) return '0';
            // Check if price is a whole number
            const isWholeNumber = price % 1 === 0;
            // Format with thousands separator (,) and decimal separator (.)
            return price.toLocaleString('en-US', {
                minimumFractionDigits: isWholeNumber ? 0 : 2,
                maximumFractionDigits: isWholeNumber ? 0 : 2
            });
        },
        addAddress(address) {
            this.loading.create = true;

            setTimeout(() => {
                this.CreateAddress(address)
                    .then(() => {
                        this.newAddress = {
                            type: 'billing'
                        };
                        return this.fetchAddresses();
                    })
                    .then(() => {
                        // After fetching, select the newly added address
                        const addresses = this.getAddresses;
                        if (addresses.length > 0) {
                            const newAddr = addresses[addresses.length - 1];
                            this.selectedAddressId = newAddr.id;
                            this.selectedAddress = newAddr;
                        }
                        this.loading.create = false;
                        this.$toast.success('Address added successfully');
                    })
                    .catch(error => {
                        this.loading.create = false;
                        this.$toast.error(
                            'Failed to add address. Please try again.'
                        );
                        console.error('Add address error:', error);
                    });
            }, 10000);
        },
        make_address_default(id) {
            this.selectedAddressId = id;
            this.SetDefaultAddress(id);
        },
        updateCart: function() {
            this.updateCart(this.cartItems);
        },
        clickCoupon(event) {
            event.currentTarget.parentElement.querySelector('label').style =
                'opacity: 0';
        },
        changeToggle: function(index1) {
            this.toggleState = this.toggleState.reduce((acc, cur, index) => {
                if (index == index1) return [...acc, !cur];
                return [...acc, false];
            }, []);
        },
        getLocaleText: function(obj) {
            if (!obj || typeof obj !== 'object') return obj || '';
            const locale = this.$i18n.locale;
            const localeMap = { ar: 'ar-SA', en: 'en-GB' };
            const key = localeMap[locale] || 'en-GB';
            return (
                obj[key] ||
                obj['en-GB'] ||
                Object.values(obj).find(v => v) ||
                ''
            );
        },
        fetchPaymentMethods: function() {
            this.loadingMethods = true;
            this.methodsError = false;
            Repository.get(
                `${publicApiUrl}/api/marketplace/payments/methods`
            )
                .then(response => {
                    const data = response.data;
                    this.paymentMethods = (data.data || []).filter(
                        m => m.enabled
                    );
                    if (this.paymentMethods.length > 0) {
                        this.payment_method = this.paymentMethods[0].code;
                    }
                })
                .catch(error => {
                    this.methodsError = true;
                    console.error('Failed to load payment methods:', error);
                })
                .finally(() => {
                    this.loadingMethods = false;
                });
        },
        formatCardNumber: function(event) {
            let value = event.target.value.replace(/\s/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            this.cardDetails.number = formattedValue;
        },
        formatExpiry: function(event) {
            let value = event.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4);
            }
            this.cardDetails.expiry = value;
        },
        updateExpiryFromDate: function() {
            if (this.cardDetails.expiryMonth) {
                const [year, month] = this.cardDetails.expiryMonth.split('-');
                this.cardDetails.expiry = month + '/' + year.slice(-2);
            }
        },
        getCurrentMonth: function() {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            return `${year}-${month}`;
        },
        formatCVV: function(event) {
            this.cardDetails.cvv = event.target.value.replace(/\D/g, '');
        },
        formatCardHolder: function(event) {
            // Allow only letters (Latin + Arabic) and spaces
            this.cardDetails.holder = event.target.value.replace(
                /[^a-zA-Z\u0600-\u06FF ]/g,
                ''
            );
        },
        validateCardField: function(field) {
            const cd = this.cardDetails;
            switch (field) {
                case 'number': {
                    const digits = cd.number.replace(/\s/g, '');
                    if (!digits) {
                        this.cardErrors.number =
                            this.$t('cardNumberRequired') ||
                            'Card number is required';
                    } else if (digits.length < 13 || digits.length > 19) {
                        this.cardErrors.number =
                            this.$t('cardNumberInvalid') ||
                            'Enter a valid card number';
                    } else {
                        this.cardErrors.number = '';
                    }
                    break;
                }
                case 'expiry': {
                    if (!cd.expiry) {
                        this.cardErrors.expiry =
                            this.$t('expiryRequired') ||
                            'Expiry date is required';
                    } else if (!/^\d{2}\/\d{2}$/.test(cd.expiry)) {
                        this.cardErrors.expiry =
                            this.$t('expiryInvalid') || 'Use MM/YY format';
                    } else {
                        const [mm, yy] = cd.expiry.split('/');
                        const now = new Date();
                        const expDate = new Date(
                            2000 + parseInt(yy),
                            parseInt(mm) - 1,
                            1
                        );
                        if (
                            expDate <
                            new Date(now.getFullYear(), now.getMonth(), 1)
                        ) {
                            this.cardErrors.expiry =
                                this.$t('expiryExpired') || 'Card has expired';
                        } else {
                            this.cardErrors.expiry = '';
                        }
                    }
                    break;
                }
                case 'cvv': {
                    if (!cd.cvv) {
                        this.cardErrors.cvv =
                            this.$t('cvvRequired') || 'CVV is required';
                    } else if (cd.cvv.length < 3) {
                        this.cardErrors.cvv =
                            this.$t('cvvInvalid') || 'Enter a valid CVV';
                    } else {
                        this.cardErrors.cvv = '';
                    }
                    break;
                }
                case 'holder': {
                    if (!cd.holder.trim()) {
                        this.cardErrors.holder =
                            this.$t('cardHolderRequired') ||
                            'Cardholder name is required';
                    } else if (cd.holder.trim().length < 3) {
                        this.cardErrors.holder =
                            this.$t('cardHolderInvalid') ||
                            'Enter the full name on the card';
                    } else {
                        this.cardErrors.holder = '';
                    }
                    break;
                }
            }
        },
        validateCardDetails: function() {
            ['number', 'expiry', 'cvv', 'holder'].forEach(f =>
                this.validateCardField(f)
            );
            return !Object.values(this.cardErrors).some(e => e);
        },
        setExpiryDate: function() {
            if (this.selectedMonth && this.selectedYear) {
                this.cardDetails.expiry =
                    this.selectedMonth + '/' + this.selectedYear;
                this.showExpiryPicker = false;
                this.validateCardField('expiry');
            }
        },
        makeOrder: function() {
            // Validate address selection
            if (!this.selectedAddressId) {
                this.$vToastify.error(
                    this.$t('pleaseSelectAddress') || 'Please select an address'
                );
                return;
            }

            // Validate payment method
            if (!this.payment_method) {
                this.$vToastify.error(
                    this.$t('pleaseSelectPaymentMethod') ||
                        'Please select a payment method'
                );
                return;
            }

            // Validate card details for HyperPay
            if (this.payment_method === 'hyperpay') {
                if (!this.validateCardDetails()) {
                    this.$vToastify.error(
                        this.$t('pleaseFixCardErrors') ||
                            'Please fix the card details before proceeding.'
                    );
                    return;
                }
            }

            this.loading.makeOrder = true;
            let data = new FormData();
            data.append('payment_method', this.payment_method);
            data.append('address_id', this.selectedAddressId);

            // Append card details for HyperPay
            if (this.payment_method === 'hyperpay') {
                data.append('card_brand', this.cardDetails.brand);
                data.append(
                    'card_number',
                    this.cardDetails.number.replace(/\s/g, '')
                );
                data.append('card_expiry', this.cardDetails.expiry);
                data.append('card_cvv', this.cardDetails.cvv);
                data.append('card_holder', this.cardDetails.holder);
            }

            // TODO: Backend not ready yet — uncomment once the order endpoint accepts transfer_proof
            // if (
            //     this.payment_method === 'bank_transfer' &&
            //     this.transferProofFile
            // ) {
            //     data.append('transfer_proof', this.transferProofFile);
            // }

            return Repository.post(`${baseUrl}/api/marketplace/order`, data)
                .then(response => {
                    this.loading.makeOrder = false;

                    // Handle hyperpay redirect if needed
                    if (
                        this.payment_method === 'hyperpay' &&
                        response.data &&
                        response.data.payment_url
                    ) {
                        this.$vToastify.success(
                            this.$t('redirectingToPayment') ||
                                'Redirecting to payment gateway...'
                        );
                        // Redirect to payment gateway
                        window.location.href = response.data.payment_url;
                        return;
                    }

                    // For other payment methods
                    this.$vToastify.success(
                        this.$t('orderCompleteSuccess') ||
                            'Order completed successfully'
                    );
                    this.CartZero();
                    this.$router.push('/pages/orders');
                })
                .catch(error => {
                    this.loading.makeOrder = false;
                    const errorMessage =
                        error.response?.data?.message ||
                        error.mess ||
                        this.$t('orderFailed') ||
                        'Failed to place order. Please try again.';
                    this.$vToastify.error(errorMessage);
                    console.error('Order error:', error);
                });
        },
        triggerTransferProofInput() {
            const input = Array.isArray(this.$refs.transferProofInput)
                ? this.$refs.transferProofInput[0]
                : this.$refs.transferProofInput;
            if (input) input.click();
        },
        handleTransferProofChange(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
            if (!allowedTypes.includes(file.type)) {
                this.transferProofError =
                    this.$t('proofFileTypeInvalid') ||
                    'Only JPG, PNG, or PDF files are accepted.';
                const input = Array.isArray(this.$refs.transferProofInput)
                    ? this.$refs.transferProofInput[0]
                    : this.$refs.transferProofInput;
                if (input) input.value = '';
                return;
            }
            const maxBytes = 5 * 1024 * 1024;
            if (file.size > maxBytes) {
                this.transferProofError =
                    this.$t('proofFileTooLarge') || 'File exceeds 5 MB limit.';
                const input = Array.isArray(this.$refs.transferProofInput)
                    ? this.$refs.transferProofInput[0]
                    : this.$refs.transferProofInput;
                if (input) input.value = '';
                return;
            }
            this.transferProofError = '';
            this.transferProofFile = file;
            this.transferProofFileName = file.name;
        },
        removeTransferProof() {
            this.transferProofFile = null;
            this.transferProofFileName = '';
            this.transferProofError = '';
            const input = Array.isArray(this.$refs.transferProofInput)
                ? this.$refs.transferProofInput[0]
                : this.$refs.transferProofInput;
            if (input) input.value = '';
        }
    }
};
</script>
<style scoped>
.page {
    padding: 24px 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
}

.page__title {
    font-size: 28px;
    font-weight: 900;
    color: var(--text);
    margin: 0 0 8px 0;
}

.page__sub {
    font-size: 14px;
    color: var(--sub);
    margin: 0 0 24px 0;
}

.row {
    display: flex;
    gap: 24px;
    align-items: flex-start;
}

.col {
    flex: 1;
    min-width: 0;
}

.sidebar {
    flex: 0 0 300px;
}

.grid {
    display: grid;
    gap: 12px;
}

.card {
    border: 1px solid var(--border);
    border-radius: 8px;
    background: var(--white);
    transition: all 0.2s;
}

.card__pad {
    padding: 16px;
}

.address-card {
    cursor: pointer;
}

.address-card:hover {
    border-color: #29265f;
    box-shadow: 0 0 0 1px #29265f;
}

.address-card.selected {
    border-color: #29265f;
    box-shadow: 0 0 0 2px #29265f;
    background: #f0f7ff;
}

.form-input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 13px;
    font-family: inherit;
    color: var(--text);
    background: var(--white);
    transition: all 0.2s;
}

.form-input:focus {
    outline: none;
    border-color: #29265f;
    box-shadow: 0 0 0 3px rgba(36, 91, 255, 0.1);
}

.btn {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 6px;
    border: 1px solid transparent;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s;
    text-align: center;
    text-decoration: none;
    white-space: nowrap;
}

.btn--primary {
    background: #29265f;
    color: white;
    border-color: #29265f;
}

.btn--primary:hover:not(:disabled) {
    background: #3e3c6f;
    border-color: #3e3c6f;
}

.btn--primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn--secondary {
    background: transparent;
    color: #29265f;
    border-color: #29265f;
}

.btn--secondary:hover:not(:disabled) {
    background: #29265f;
    color: white;
}

.btn--block {
    display: block;
    width: 100%;
}

.btn--sm {
    padding: 6px 12px;
    font-size: 12px;
}

@media (max-width: 768px) {
    .page__title {
        font-size: 24px;
    }

    .row {
        flex-direction: column;
    }

    .sidebar {
        flex: 1;
        min-width: 100%;
    }
}

@media (max-width: 480px) {
    .page__title {
        font-size: 20px;
    }

    .grid {
        grid-template-columns: 1fr !important;
    }
}

/* Payment Methods */
.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.payment-option {
    cursor: pointer;
    display: block;
}

.payment-option .card {
    border: 1px solid var(--border);
    cursor: pointer;
}

.payment-option .card:hover {
    border-color: #29265f;
    box-shadow: 0 0 0 1px #29265f;
}

.payment-option.selected .card {
    border-color: #29265f;
    box-shadow: 0 0 0 2px #29265f;
    background: #fafbff;
}

.radio-circle {
    width: 20px;
    height: 20px;
    border: 2px solid var(--border);
    border-radius: 50%;
    position: relative;
    transition: all 0.2s;
    flex-shrink: 0;
}

.radio-circle.checked {
    border-color: #29265f;
    background: #29265f;
}

.radio-circle.checked::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 8px;
    height: 8px;
    background: white;
    border-radius: 50%;
}

.payment-details {
    animation: slideDown 0.3s ease-out;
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

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

.spin {
    animation: spin 1s linear infinite;
}

.input--error {
    border-color: #e53e3e !important;
    box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1) !important;
}

.field-error {
    display: block;
    color: #e53e3e;
    font-size: 11px;
    margin-top: 4px;
    font-weight: 500;
}

@media (max-width: 768px) {
    .payment-details {
        margin-left: 0 !important;
    }

    .payment-details > div {
        margin-left: 0 !important;
    }
}

/* RTL Support */
[dir='rtl'] .page__title,
[dir='rtl'] .page__sub {
    text-align: right;
}

[dir='rtl'] .section-title {
    text-align: right;
}

[dir='rtl'] .row {
    flex-direction: row-reverse;
}

[dir='rtl'] .card__pad h2,
[dir='rtl'] .card__pad h3 {
    text-align: right;
}

[dir='rtl'] .form-input {
    text-align: right;
    direction: rtl;
}

[dir='rtl'] label {
    text-align: right;
    display: block;
}

[dir='rtl'] .address-card .card__pad div {
    text-align: right;
}

[dir='rtl'] .payment-method-desc {
    margin: 0 36px 12px 0 !important;
}

[dir='rtl'] .card-form {
    margin-left: 0 !important;
    margin-right: 36px;
}

[dir='rtl'] .card-icon-wrapper {
    right: auto !important;
    left: 12px;
}

[dir='rtl'] .card-number-input {
    padding-right: 12px !important;
    padding-left: 40px;
}

[dir='rtl'] .expiry-picker {
    left: auto !important;
    right: 0;
}

[dir='rtl'] .bank-details-inner {
    margin-left: 0 !important;
    margin-right: 36px;
    border-left: none;
    border-right: 3px solid #29265f;
    text-align: right;
}

[dir='rtl'] .cod-info-inner {
    margin-left: 0 !important;
    margin-right: 36px;
}

[dir='rtl'] .checkout-edit-link {
    direction: rtl;
}

[dir='rtl'] .field-error {
    text-align: right;
}

[dir='rtl'] .payment-methods .card__pad > div:first-child {
    flex-direction: row-reverse;
}

[dir='rtl'] .radio-circle {
    margin-left: 0;
    margin-right: 0;
}

@media (max-width: 768px) {
    [dir='rtl'] .payment-details {
        margin-right: 0 !important;
    }

    [dir='rtl'] .bank-details-inner,
    [dir='rtl'] .cod-info-inner,
    [dir='rtl'] .card-form {
        margin-right: 0 !important;
    }
}
</style>
