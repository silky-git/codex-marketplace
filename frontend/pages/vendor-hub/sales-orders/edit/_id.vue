<template>
    <div class="so-form-root">
        <div class="vh-grad-bar so-grad-bar"></div>

        <!-- Loading state -->
        <div v-if="fetchLoading" class="so-fetch-loading">
            <div class="so-spinner"></div>
            <span>{{ $t('hub.loadingSalesOrder') }}</span>
        </div>

        <!-- Fetch error -->
        <div v-else-if="fetchError" class="so-fetch-error">
            <p>{{ fetchError }}</p>
            <nuxt-link
                :to="localePath('/vendor-hub/sales-orders')"
                class="vh-btn ghost"
            >
                {{ $t('hub.backToSalesOrders') }}
            </nuxt-link>
        </div>

        <template v-else>
            <!-- Page Header -->
            <div class="vh-ph vh-a1 so-form-header">
                <div style="display:flex;align-items:center;gap:12px;">
                    <nuxt-link
                        :to="localePath('/vendor-hub/sales-orders')"
                        class="vh-btn ghost"
                        style="padding:0 10px;"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke-width="2"
                            style="width:18px;height:18px;stroke:currentColor;"
                        >
                            <path d="M19 12H5" />
                            <path d="M12 19l-7-7 7-7" />
                        </svg>
                    </nuxt-link>
                    <div>
                        <div class="vh-ph-title">
                            {{ $t('hub.editSalesOrder') }}
                        </div>
                        <div class="vh-ph-sub">
                            {{ $t('hub.editSalesOrderSub') }}
                        </div>
                    </div>
                </div>
                <div
                    style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;"
                >
                    <nuxt-link
                        :to="localePath('/vendor-hub/sales-orders')"
                        class="vh-btn ghost"
                    >
                        {{ $t('hub.cancel') }}
                    </nuxt-link>
                    <button
                        class="vh-btn pri"
                        type="button"
                        :disabled="saving"
                        @click="handleSave"
                    >
                        <span v-if="saving" class="so-btn-spinner"></span>
                        {{
                            saving
                                ? $t('hub.savingDots')
                                : $t('hub.updateSalesOrder')
                        }}
                    </button>
                </div>
            </div>

            <div class="so-form-body vh-a2">
                <!-- Company Section (collapsible) -->
                <div class="so-section-card">
                    <div
                        class="so-collapsible-hd"
                        @click="toggleSection('company')"
                    >
                        <div>
                            <div class="so-section-title">
                                {{ $t('hub.salesOrderSectionCompany') }}
                            </div>
                            <div class="so-section-sub">
                                {{ $t('hub.salesOrderSectionCompanySub') }}
                            </div>
                        </div>
                        <svg
                            class="so-chevron"
                            :class="{ open: openSections.company }"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke-width="2"
                        >
                            <polyline points="18 15 12 9 6 15" />
                        </svg>
                    </div>
                    <div
                        v-if="openSections.company"
                        class="so-collapsible-body"
                    >
                        <div class="so-row3">
                            <div class="so-field">
                                <label class="so-label">{{
                                    $t('hub.companyNameLabel')
                                }}</label>
                                <input
                                    v-model="form.company.name"
                                    class="so-control"
                                    :placeholder="
                                        $t('hub.companyNamePlaceholder')
                                    "
                                />
                            </div>
                            <div class="so-field">
                                <label class="so-label">{{
                                    $t('hub.companyAddressLabel')
                                }}</label>
                                <input
                                    v-model="form.company.address"
                                    class="so-control"
                                    :placeholder="
                                        $t('hub.companyAddressPlaceholder')
                                    "
                                />
                            </div>
                            <div class="so-field">
                                <label class="so-label">{{
                                    $t('hub.vatNumberLabel')
                                }}</label>
                                <input
                                    v-model="form.company.vat"
                                    class="so-control"
                                    :placeholder="
                                        $t('hub.vatNumberPlaceholder')
                                    "
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Billing Section -->
                <div class="so-section-card">
                    <div
                        class="so-collapsible-hd"
                        @click="toggleSection('billing')"
                    >
                        <div>
                            <div class="so-section-title">
                                {{ $t('hub.salesOrderSectionBilling') }}
                            </div>
                            <div class="so-section-sub">
                                {{ $t('hub.salesOrderSectionBillingSub') }}
                            </div>
                        </div>
                        <svg
                            class="so-chevron"
                            :class="{ open: openSections.billing }"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke-width="2"
                        >
                            <polyline points="18 15 12 9 6 15" />
                        </svg>
                    </div>
                    <div
                        v-if="openSections.billing"
                        class="so-collapsible-body"
                    >
                        <div class="so-billing-grid">
                            <!-- Customer column -->
                            <div class="so-customer-col">
                                <div class="so-field-label">
                                    {{ $t('hub.salesOrderCustomer') }}
                                    <span class="wf-req">*</span>
                                </div>
                                <div
                                    class="so-customer-box"
                                    :class="{ 'has-error': errors.customer }"
                                >
                                    <div class="so-bill-to">
                                        {{ $t('hub.billTo') }}
                                    </div>
                                    <div class="so-bill-name">
                                        {{ form.customer || 'N/A' }}
                                    </div>
                                </div>
                                <span
                                    v-if="errors.customer"
                                    class="wf-field-error"
                                    >{{ errors.customer }}</span
                                >
                                <div class="so-customer-links">
                                    <button
                                        class="so-link"
                                        type="button"
                                        @click="
                                            showCustomerPicker = !showCustomerPicker
                                        "
                                    >
                                        {{ $t('hub.editCustomer') }}
                                    </button>
                                    <button
                                        class="so-link"
                                        type="button"
                                        @click="
                                            showCustomerPicker = !showCustomerPicker
                                        "
                                    >
                                        {{ $t('hub.chooseDifferentCustomer') }}
                                    </button>
                                </div>
                                <!-- Customer picker dropdown -->
                                <div
                                    v-if="showCustomerPicker"
                                    class="so-customer-picker"
                                >
                                    <div class="so-picker-search">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <circle
                                                cx="11"
                                                cy="11"
                                                r="7"
                                                stroke-width="2"
                                            />
                                            <path
                                                d="M20 20l-3.2-3.2"
                                                stroke-width="2"
                                            />
                                        </svg>
                                        <input
                                            v-model="customerSearch"
                                            :placeholder="
                                                $t('hub.searchCustomers')
                                            "
                                        />
                                    </div>
                                    <div
                                        v-if="loadingCustomers"
                                        class="so-picker-loading"
                                    >
                                        <span class="so-picker-spinner"></span>
                                    </div>
                                    <template v-else>
                                        <div
                                            v-for="c in filteredCustomers"
                                            :key="c.id || c.name"
                                            class="so-picker-item"
                                            @click="selectCustomer(c)"
                                        >
                                            <div class="so-picker-av">
                                                {{ (c.name || '?')[0] }}
                                            </div>
                                            <div>
                                                <div class="so-picker-name">
                                                    {{ c.name }}
                                                </div>
                                                <div class="so-picker-code">
                                                    {{ c.code || '' }}
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            v-if="!filteredCustomers.length"
                                            class="so-picker-empty"
                                        >
                                            {{ $t('hub.noCustomersFound') }}
                                        </div>
                                    </template>
                                    <button
                                        class="so-picker-new"
                                        type="button"
                                        @click="openNewCustomerModal"
                                    >
                                        + {{ $t('hub.addNewCustomer') }}
                                    </button>
                                </div>
                            </div>

                            <!-- Dates and Number column -->
                            <div class="so-dates-col">
                                <div class="so-row2">
                                    <div class="so-field">
                                        <label class="so-label">
                                            {{ $t('hub.salesOrderNo') }}
                                            <span class="wf-req">*</span>
                                        </label>
                                        <input
                                            v-model="form.no"
                                            class="so-control"
                                            :class="{ 'has-error': errors.no }"
                                            placeholder="SO-00001"
                                            @input="clearError('no')"
                                        />
                                        <span
                                            v-if="errors.no"
                                            class="wf-field-error"
                                            >{{ errors.no }}</span
                                        >
                                    </div>
                                    <div class="so-field">
                                        <label class="so-label">
                                            {{ $t('hub.salesOrderDate') }}
                                            <span class="wf-req">*</span>
                                        </label>
                                        <input
                                            v-model="form.date"
                                            class="so-control"
                                            :class="{
                                                'has-error': errors.date
                                            }"
                                            type="date"
                                            @change="clearError('date')"
                                        />
                                        <span
                                            v-if="errors.date"
                                            class="wf-field-error"
                                            >{{ errors.date }}</span
                                        >
                                    </div>
                                </div>
                                <div class="so-row2">
                                    <div class="so-field">
                                        <label class="so-label">{{
                                            $t('hub.salesOrderShipmentDate')
                                        }}</label>
                                        <input
                                            v-model="form.shipmentDate"
                                            class="so-control"
                                            type="date"
                                        />
                                    </div>
                                    <div class="so-field">
                                        <label class="so-label">{{
                                            $t('hub.salesOrderReference')
                                        }}</label>
                                        <input
                                            v-model="form.reference"
                                            class="so-control"
                                            placeholder="REF-"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="so-section-card so-items-section">
                    <div
                        class="so-section-title"
                        style="padding:16px 20px 8px;"
                    >
                        {{ $t('hub.salesOrderSectionItems') }}
                    </div>
                    <span
                        v-if="errors.items"
                        class="wf-field-error"
                        style="padding:0 20px 8px;display:block;"
                        >{{ errors.items }}</span
                    >
                    <div class="so-items-table-wrap">
                        <table class="so-items-table">
                            <thead>
                                <tr>
                                    <th class="so-drag-col">
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.8"
                                            style="width:14px;height:14px;stroke:var(--text3,#9ca3af)"
                                        >
                                            <line
                                                x1="3"
                                                y1="9"
                                                x2="21"
                                                y2="9"
                                            />
                                            <line
                                                x1="3"
                                                y1="15"
                                                x2="21"
                                                y2="15"
                                            />
                                        </svg>
                                    </th>
                                    <th class="so-num-col">#</th>
                                    <th>{{ $t('hub.salesOrderItemName') }}</th>
                                    <th class="so-desc-col">
                                        {{
                                            $t('hub.salesOrderItemDescription')
                                        }}
                                    </th>
                                    <th class="so-qty-col">
                                        {{ $t('hub.salesOrderItemQty') }}
                                    </th>
                                    <th class="so-price-col">
                                        {{ $t('hub.salesOrderItemPrice') }}
                                    </th>
                                    <th class="so-vat-col">
                                        {{ $t('hub.salesOrderItemVat') }} %
                                    </th>
                                    <th class="so-amt-col">
                                        {{ $t('hub.salesOrderItemTotal') }}
                                    </th>
                                    <th class="so-del-col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(item, idx) in form.items"
                                    :key="item.id || idx"
                                    class="so-item-row"
                                >
                                    <td class="so-drag-col so-drag-handle">
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.8"
                                        >
                                            <circle cx="9" cy="5" r="1" />
                                            <circle cx="15" cy="5" r="1" />
                                            <circle cx="9" cy="12" r="1" />
                                            <circle cx="15" cy="12" r="1" />
                                            <circle cx="9" cy="19" r="1" />
                                            <circle cx="15" cy="19" r="1" />
                                        </svg>
                                    </td>
                                    <td class="so-num-col">{{ idx + 1 }}</td>
                                    <td class="so-item-name-cell">
                                        <input
                                            v-model="item.name"
                                            class="so-item-input"
                                            :placeholder="
                                                $t('hub.salesOrderItemName')
                                            "
                                            @input="clearError('items')"
                                        />
                                    </td>
                                    <td class="so-desc-col">
                                        <textarea
                                            v-model="item.description"
                                            class="so-desc-input"
                                            rows="1"
                                        ></textarea>
                                    </td>
                                    <td class="so-qty-col">
                                        <input
                                            v-model.number="item.qty"
                                            class="so-num-input"
                                            type="number"
                                            min="0"
                                        />
                                    </td>
                                    <td class="so-price-col">
                                        <div class="so-price-wrap">
                                            <CurrencySymbol
                                                v-if="
                                                    form.currency ===
                                                        'Saudi Riyal'
                                                "
                                            />
                                            <span v-else class="so-curr-sym">{{
                                                currencySymbol
                                            }}</span>
                                            <input
                                                v-model.number="item.price"
                                                class="so-price-input"
                                                type="number"
                                                min="0"
                                                step="0.01"
                                            />
                                        </div>
                                    </td>
                                    <td class="so-vat-col">
                                        <input
                                            v-model.number="item.vatRate"
                                            class="so-num-input"
                                            type="number"
                                            min="0"
                                            max="100"
                                            step="0.01"
                                        />
                                    </td>
                                    <td class="so-amt-col">
                                        <span class="so-amount">
                                            <CurrencySymbol
                                                v-if="
                                                    form.currency ===
                                                        'Saudi Riyal'
                                                "
                                            />
                                            <span v-else class="so-curr-sym">{{
                                                currencySymbol
                                            }}</span>
                                            {{
                                                formatMoney(
                                                    item.qty * item.price
                                                )
                                            }}
                                        </span>
                                    </td>
                                    <td class="so-del-col">
                                        <button
                                            class="so-del-btn"
                                            type="button"
                                            :disabled="form.items.length === 1"
                                            @click="removeItem(idx)"
                                        >
                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke-width="1.8"
                                            >
                                                <polyline
                                                    points="3 6 5 6 21 6"
                                                />
                                                <path
                                                    d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"
                                                />
                                                <path d="M10 11v6" />
                                                <path d="M14 11v6" />
                                                <path d="M9 6V4h6v2" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button class="so-add-item" type="button" @click="addItem">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        {{ $t('hub.addSalesOrderItem') }}
                    </button>

                    <!-- Totals -->
                    <div class="so-totals">
                        <div class="so-total-row">
                            <span class="so-total-lbl">{{
                                $t('hub.salesOrderSubtotal')
                            }}</span>
                            <span class="so-total-val">
                                <CurrencySymbol
                                    v-if="form.currency === 'Saudi Riyal'"
                                />
                                <span v-else class="so-curr-sym">{{
                                    currencySymbol
                                }}</span>
                                {{ formatMoney(subtotal) }}
                            </span>
                        </div>
                        <div class="so-total-row so-discount-row">
                            <span class="so-total-lbl">{{
                                $t('hub.salesOrderDiscount')
                            }}</span>
                            <div class="so-discount-ctrl">
                                <div class="so-disc-type">
                                    <button
                                        class="so-disc-btn"
                                        :class="{
                                            active: form.discountType === '%'
                                        }"
                                        type="button"
                                        @click="form.discountType = '%'"
                                    >
                                        %
                                    </button>
                                    <button
                                        class="so-disc-btn"
                                        :class="{
                                            active: form.discountType === 'sar'
                                        }"
                                        type="button"
                                        @click="form.discountType = 'sar'"
                                    >
                                        &#xFDFC;
                                    </button>
                                </div>
                                <input
                                    v-model.number="form.discount"
                                    class="so-disc-input"
                                    type="number"
                                    min="0"
                                    placeholder="0"
                                />
                            </div>
                            <span class="so-total-val">
                                <CurrencySymbol
                                    v-if="form.currency === 'Saudi Riyal'"
                                />
                                <span v-else class="so-curr-sym">{{
                                    currencySymbol
                                }}</span>
                                {{ formatMoney(discountAmt) }}
                            </span>
                        </div>
                        <div class="so-total-row so-grand-total">
                            <span class="so-total-lbl">{{
                                $t('hub.salesOrderGrandTotal')
                            }}</span>
                            <span class="so-total-val so-grand-val">
                                <CurrencySymbol
                                    v-if="form.currency === 'Saudi Riyal'"
                                />
                                <span v-else class="so-curr-sym">{{
                                    currencySymbol
                                }}</span>
                                {{ formatMoney(grandTotal) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="so-section-card">
                    <div class="so-notes-label">
                        {{ $t('hub.salesOrderNotes') }}
                    </div>
                    <div class="so-notes-divider"></div>
                    <textarea
                        v-model="form.notes"
                        class="so-notes-input"
                        :placeholder="$t('hub.salesOrderNotesPlaceholder')"
                        rows="4"
                    ></textarea>
                </div>

                <!-- Advanced (collapsible) -->
                <div class="so-section-card">
                    <div
                        class="so-collapsible-hd"
                        @click="toggleSection('advanced')"
                    >
                        <div>
                            <div class="so-section-title">
                                {{ $t('hub.salesOrderSectionAdvanced') }}
                            </div>
                            <div class="so-section-sub">
                                {{ $t('hub.salesOrderSectionAdvancedSub') }}
                            </div>
                        </div>
                        <svg
                            class="so-chevron"
                            :class="{ open: openSections.advanced }"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke-width="2"
                        >
                            <polyline points="18 15 12 9 6 15" />
                        </svg>
                    </div>
                    <div
                        v-if="openSections.advanced"
                        class="so-collapsible-body"
                    >
                        <div class="so-adv-grid">
                            <div class="so-field">
                                <label class="so-label">{{
                                    $t('hub.salesOrderFooter')
                                }}</label>
                                <textarea
                                    v-model="form.footer"
                                    class="so-textarea"
                                    rows="5"
                                ></textarea>
                            </div>
                            <div>
                                <div
                                    class="so-field"
                                    style="margin-bottom:16px;"
                                >
                                    <label class="so-label">{{
                                        $t('hub.salesOrderCategory')
                                    }}</label>
                                    <div class="so-select-wrap">
                                        <select
                                            v-model="form.category_id"
                                            class="so-select"
                                        >
                                            <option :value="null" disabled
                                                >—</option
                                            >
                                            <template v-if="categories.length">
                                                <option
                                                    v-for="cat in categories"
                                                    :key="cat.id"
                                                    :value="cat.id"
                                                    >{{ cat.name }}</option
                                                >
                                            </template>
                                            <template v-else>
                                                <option value="deposit"
                                                    >Deposit</option
                                                >
                                                <option value="service"
                                                    >Service</option
                                                >
                                                <option value="product"
                                                    >Product</option
                                                >
                                                <option value="other"
                                                    >Other</option
                                                >
                                            </template>
                                        </select>
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="2"
                                            class="so-sel-arrow"
                                        >
                                            <polyline points="6 9 12 15 18 9" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="so-field">
                                    <label class="so-label">{{
                                        $t('hub.quotationAttachment')
                                    }}</label>
                                    <div
                                        class="so-upload-zone"
                                        @click="triggerUpload"
                                        @dragover.prevent
                                        @drop.prevent="handleDrop"
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.5"
                                            style="width:20px;height:20px;stroke:var(--text3,#9ca3af)"
                                        >
                                            <path
                                                d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"
                                            />
                                            <polyline points="17 8 12 3 7 8" />
                                            <line
                                                x1="12"
                                                y1="3"
                                                x2="12"
                                                y2="15"
                                            />
                                        </svg>
                                        <span>{{
                                            $t('hub.quotationDropFiles')
                                        }}</span>
                                        <input
                                            ref="fileInput"
                                            type="file"
                                            style="display:none"
                                            multiple
                                            @change="handleFileChange"
                                        />
                                    </div>
                                    <div
                                        v-if="attachments.length"
                                        class="so-attach-list"
                                    >
                                        <div
                                            v-for="f in attachments"
                                            :key="f.name"
                                            class="so-attach-item"
                                        >
                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke-width="1.8"
                                            >
                                                <path
                                                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                                                />
                                                <path d="M14 2v6h6" />
                                            </svg>
                                            <span>{{ f.name }}</span>
                                            <button
                                                type="button"
                                                @click="
                                                    removeAttachment(f.name)
                                                "
                                            >
                                                ×
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Bottom actions -->
                    <div class="so-bottom-actions">
                        <nuxt-link
                            :to="localePath('/vendor-hub/sales-orders')"
                            class="vh-btn ghost"
                            >{{ $t('hub.cancel') }}</nuxt-link
                        >
                        <button
                            class="vh-btn pri"
                            type="button"
                            :disabled="saving"
                            @click="handleSave"
                        >
                            <span v-if="saving" class="so-btn-spinner"></span>
                            {{
                                saving
                                    ? $t('hub.savingDots')
                                    : $t('hub.updateSalesOrder')
                            }}
                        </button>
                    </div>
                </div>
            </div>
        </template>

        <!-- New Customer Modal -->
        <div
            v-if="showNewCustomerModal"
            class="so-modal-backdrop"
            @click.self="showNewCustomerModal = false"
        >
            <div class="so-modal-box">
                <div class="so-modal-header">
                    <h3 class="so-modal-title">
                        {{ $t('hub.addNewCustomer') }}
                    </h3>
                    <button
                        class="so-modal-close"
                        type="button"
                        @click="showNewCustomerModal = false"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>
                <div class="so-modal-body">
                    <div class="so-field">
                        <label class="so-label"
                            >{{ $t('hub.salesOrderCustomer') }}
                            <span class="wf-req">*</span></label
                        >
                        <input
                            v-model="newCustomerName"
                            class="so-control"
                            :placeholder="$t('hub.companyNamePlaceholder')"
                            @keydown.enter="saveNewCustomer"
                        />
                    </div>
                </div>
                <div class="so-modal-actions">
                    <button
                        class="vh-btn pri"
                        type="button"
                        :disabled="!newCustomerName.trim()"
                        @click="saveNewCustomer"
                    >
                        {{ $t('hub.save') }}
                    </button>
                    <button
                        class="vh-btn ghost"
                        type="button"
                        @click="showNewCustomerModal = false"
                    >
                        {{ $t('hub.cancel') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorHubEditSalesOrder',
    layout: 'vendor-hub',
    components: { CurrencySymbol },

    data() {
        return {
            fetchLoading: true,
            fetchError: null,
            saving: false,
            showCustomerPicker: false,
            customerSearch: '',
            showNewCustomerModal: false,
            newCustomerName: '',
            attachments: [],
            customers: [],
            loadingCustomers: false,
            categories: [],
            openSections: { company: false, billing: true, advanced: true },
            errors: {},
            form: {
                no: '',
                customer: '',
                contact_id: null,
                category_id: null,
                date: '',
                shipmentDate: '',
                reference: '',
                discount: 0,
                discountType: '%',
                vat: 15,
                status: 'draft',
                notes: '',
                footer: '',
                currency: 'Saudi Riyal',
                company: { name: '', address: '', vat: '' },
                items: [
                    {
                        id: Date.now(),
                        name: '',
                        description: '',
                        qty: 1,
                        price: 0,
                        vatRate: 0
                    }
                ]
            }
        };
    },

    computed: {
        salesOrderId() {
            return this.$route.params.id;
        },
        currencySymbol() {
            const map = { 'US Dollar': '$', Euro: '€', 'UAE Dirham': 'د.إ' };
            return map[this.form.currency] || this.form.currency;
        },
        currencyCode() {
            const map = {
                'Saudi Riyal': 'SAR',
                'US Dollar': 'USD',
                Euro: 'EUR',
                'UAE Dirham': 'AED'
            };
            return map[this.form.currency] || 'SAR';
        },
        filteredCustomers() {
            const s = this.customerSearch.toLowerCase();
            return this.customers.filter(
                c => !s || (c.name || '').toLowerCase().includes(s)
            );
        },
        subtotal() {
            return this.form.items.reduce(
                (s, i) => s + (Number(i.qty) || 0) * (Number(i.price) || 0),
                0
            );
        },
        discountAmt() {
            const d = Number(this.form.discount) || 0;
            return this.form.discountType === '%'
                ? (this.subtotal * d) / 100
                : d;
        },
        grandTotal() {
            return this.subtotal - this.discountAmt;
        }
    },

    async mounted() {
        await this.loadOrder();
        this.loadContacts();
    },

    methods: {
        toggleSection(key) {
            this.$set(this.openSections, key, !this.openSections[key]);
        },
        clearError(field) {
            this.$set(this.errors, field, null);
        },

        async loadOrder() {
            this.fetchLoading = true;
            this.fetchError = null;
            try {
                const resp = await this.$store.dispatch(
                    'vendorSalesOrders/fetchSalesOrder',
                    { salesOrderId: this.salesOrderId }
                );
                const order = resp?.data?.data || resp?.data || resp;
                this.populateForm(order);
            } catch (e) {
                this.fetchError =
                    e?.response?.data?.message ||
                    this.$t('hub.salesOrderNotFound');
            } finally {
                this.fetchLoading = false;
            }
        },

        populateForm(order) {
            if (!order) return;
            const currencyMap = {
                SAR: 'Saudi Riyal',
                USD: 'US Dollar',
                EUR: 'Euro',
                AED: 'UAE Dirham'
            };
            const discountType =
                order.discount_type === 'percentage' ? '%' : 'sar';

            const mapName = n => {
                if (!n) return '';
                if (typeof n === 'string') return n;
                return n['en-GB'] || n[Object.keys(n)[0]] || '';
            };

            const items =
                Array.isArray(order.items) && order.items.length
                    ? order.items.map(i => ({
                          id: i.id || Date.now() + Math.random(),
                          name: mapName(i.name || i.product_name),
                          description: i.description || '',
                          qty: Number(i.quantity || i.qty || 1),
                          price: Number(i.unit_price || i.price || 0),
                          vatRate: Number(i.vat_rate || i.vatRate || 0)
                      }))
                    : [
                          {
                              id: Date.now(),
                              name: '',
                              description: '',
                              qty: 1,
                              price: 0,
                              vatRate: 0
                          }
                      ];

            const toDateStr = d => {
                if (!d) return '';
                return d.split(' ')[0].split('T')[0];
            };

            this.form = {
                no: order.document_number || order.no || '',
                customer:
                    order.contact_name ||
                    order.customer_name ||
                    order.vendor_name ||
                    '',
                contact_id: order.contact_id || null,
                category_id: order.category_id || null,
                date: toDateStr(order.issued_at || order.date),
                shipmentDate: toDateStr(order.due_at || order.shipment_date),
                reference: order.reference || '',
                discount: Number(order.discount || 0),
                discountType,
                vat: Number(order.vat || 15),
                status: order.status || 'draft',
                notes: order.notes || '',
                footer: order.footer || '',
                currency: currencyMap[order.currency_code] || 'Saudi Riyal',
                company: {
                    name: order.company_name || order.company?.name || '',
                    address:
                        order.company_address || order.company?.address || '',
                    vat: order.company_vat || order.company?.vat || ''
                },
                items
            };
        },

        async loadContacts() {
            this.loadingCustomers = true;
            try {
                const resp = await this.$store.dispatch(
                    'vendorSalesOrders/fetchCustomers'
                );
                const raw =
                    resp?.data?.data?.data ||
                    resp?.data?.data ||
                    resp?.data ||
                    [];
                const list = Array.isArray(raw) ? raw : [];
                this.customers = list.map(c => ({
                    id: c.id,
                    name:
                        c.display_name ||
                        c.name ||
                        c.contact_name ||
                        c.company_name ||
                        c.email ||
                        String(c.id),
                    code: c.reference || c.code || c.customer_code || null
                }));
            } catch {
                // customers stay empty
            } finally {
                this.loadingCustomers = false;
            }
        },

        selectCustomer(c) {
            this.form.customer = c.name;
            this.form.contact_id = c.id || null;
            this.showCustomerPicker = false;
            this.customerSearch = '';
            this.clearError('customer');
        },
        openNewCustomerModal() {
            this.newCustomerName = '';
            this.showCustomerPicker = false;
            this.showNewCustomerModal = true;
        },
        saveNewCustomer() {
            const name = this.newCustomerName.trim();
            if (!name) return;
            if (!this.customers.find(c => c.name === name)) {
                this.customers.push({ name, id: null });
            }
            this.form.customer = name;
            this.form.contact_id = null;
            this.showNewCustomerModal = false;
            this.newCustomerName = '';
            this.clearError('customer');
        },

        addItem() {
            this.form.items.push({
                id: Date.now() + Math.random(),
                name: '',
                description: '',
                qty: 1,
                price: 0,
                vatRate: 0
            });
        },
        removeItem(idx) {
            if (this.form.items.length > 1) this.form.items.splice(idx, 1);
        },

        triggerUpload() {
            this.$refs.fileInput && this.$refs.fileInput.click();
        },
        handleFileChange(e) {
            Array.from(e.target.files || []).forEach(f => {
                if (!this.attachments.find(a => a.name === f.name))
                    this.attachments.push({ name: f.name });
            });
        },
        handleDrop(e) {
            Array.from(e.dataTransfer.files || []).forEach(f => {
                if (!this.attachments.find(a => a.name === f.name))
                    this.attachments.push({ name: f.name });
            });
        },
        removeAttachment(name) {
            this.attachments = this.attachments.filter(a => a.name !== name);
        },

        formatMoney(v) {
            try {
                return Number(v).toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            } catch {
                return String(v);
            }
        },

        validateForm() {
            let valid = true;
            this.errors = {};
            if (!this.form.no.trim()) {
                this.$set(
                    this.errors,
                    'no',
                    this.$t('hub.salesOrderNumberRequired')
                );
                valid = false;
            }
            if (!this.form.customer.trim()) {
                this.$set(
                    this.errors,
                    'customer',
                    this.$t('hub.salesOrderCustomerRequired')
                );
                valid = false;
            }
            if (!this.form.date) {
                this.$set(
                    this.errors,
                    'date',
                    this.$t('hub.salesOrderDateRequired')
                );
                valid = false;
            }
            if (!this.form.items.some(i => (i.name || '').trim())) {
                this.$set(
                    this.errors,
                    'items',
                    this.$t('hub.salesOrderItemRequired')
                );
                valid = false;
            }
            return valid;
        },

        buildPayload() {
            const pad = d =>
                d
                    ? d.replace('T', ' ') + (d.length === 10 ? ' 00:00:00' : '')
                    : null;
            return {
                document_number: this.form.no.trim(),
                contact_id: this.form.contact_id,
                contact_name: this.form.customer || null,
                category_id: this.form.category_id,
                currency_code: this.currencyCode,
                currency_rate: 1,
                issued_at: pad(this.form.date),
                due_at: pad(this.form.shipmentDate),
                reference: this.form.reference || null,
                status: this.form.status,
                discount_type:
                    this.form.discountType === '%' ? 'percentage' : 'fixed',
                discount: Number(this.form.discount) || 0,
                amount: this.grandTotal,
                notes: this.form.notes || null,
                footer: this.form.footer || null,
                items: this.form.items
                    .filter(i => (i.name || '').trim())
                    .map(i => ({
                        name: {
                            'en-GB': i.name.trim(),
                            'ar-SA': i.name.trim()
                        },
                        description: i.description || '',
                        quantity: Number(i.qty) || 1,
                        price: Number(i.price) || 0,
                        vat_rate: Number(i.vatRate) || 0,
                        total: (Number(i.qty) || 1) * (Number(i.price) || 0)
                    }))
            };
        },

        async handleSave() {
            if (!this.validateForm()) return;
            this.saving = true;
            try {
                await this.$store.dispatch(
                    'vendorSalesOrders/updateSalesOrder',
                    {
                        salesOrderId: this.salesOrderId,
                        salesOrderData: this.buildPayload()
                    }
                );
                this.$vToastify.success(
                    this.$t('hub.salesOrderUpdatedSuccess')
                );
                this.$router.push(
                    this.localePath(
                        `/vendor-hub/sales-orders/view/${this.salesOrderId}`
                    )
                );
            } catch (e) {
                const apiErrors = e?.response?.data?.errors || {};
                Object.keys(apiErrors).forEach(key => {
                    this.$set(
                        this.errors,
                        key,
                        Array.isArray(apiErrors[key])
                            ? apiErrors[key][0]
                            : apiErrors[key]
                    );
                });
                this.$vToastify.error(this.$t('hub.salesOrderSaveError'));
            } finally {
                this.saving = false;
            }
        }
    }
};
</script>

<style lang="scss" scoped>
.so-form-root {
    display: flex;
    flex-direction: column;
    gap: 0;
    padding: 0 20px 40px;
}
.so-grad-bar {
    margin-bottom: 0;
}
.so-form-header {
    margin-bottom: 4px;
}
.so-form-body {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.so-fetch-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    min-height: 200px;
    color: var(--text3, #9ca3af);
    font-size: 14px;
}
.so-spinner {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 3px solid var(--border, #e5e7eb);
    border-top-color: #134f88;
    animation: so-spin 0.8s linear infinite;
}
.so-fetch-error {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    min-height: 200px;
    justify-content: center;
    color: var(--text2, #374151);
    font-size: 14px;
}

.so-section-card {
    background: var(--card-bg, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-bottom: none;
    border-radius: 0;
    &:first-child {
        border-radius: 14px 14px 0 0;
    }
    &:last-child {
        border-radius: 0 0 14px 14px;
        border-bottom: 1px solid var(--border, #e5e7eb);
        margin-bottom: 20px;
    }
}
.so-collapsible-hd {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 18px 28px;
    gap: 12px;
    cursor: pointer;
    user-select: none;
    &:hover {
        background: #fafbff;
    }
}
.so-collapsible-body {
    padding: 0 28px 22px;
}
.so-section-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--text1, #1a202c);
}
.so-section-sub {
    font-size: 12px;
    color: var(--text3, #9ca3af);
    margin-top: 3px;
}
.so-chevron {
    width: 18px;
    height: 18px;
    stroke: var(--text3, #9ca3af);
    flex-shrink: 0;
    transition: transform 0.2s;
    transform: rotate(180deg);
    &.open {
        transform: rotate(0deg);
    }
}

.so-row2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
.so-row3 {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 14px;
}
@media (max-width: 640px) {
    .so-row2,
    .so-row3 {
        grid-template-columns: 1fr;
    }
}

.so-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.so-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--text2, #4b5563);
}
.so-control {
    height: 38px;
    padding: 0 12px;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 9px;
    font-size: 13px;
    background: var(--input-bg, #fff);
    color: var(--text1, #111827);
    &:focus {
        outline: none;
        border-color: rgba(19, 79, 136, 0.45);
        box-shadow: 0 0 0 3px rgba(19, 79, 136, 0.1);
    }
    &.has-error {
        border-color: #ef4444;
    }
}
.so-textarea {
    padding: 8px 12px;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 9px;
    font-size: 13px;
    resize: vertical;
    background: var(--input-bg, #fff);
    color: var(--text1, #111827);
    &:focus {
        outline: none;
        border-color: rgba(19, 79, 136, 0.45);
        box-shadow: 0 0 0 3px rgba(19, 79, 136, 0.1);
    }
}
.so-select-wrap {
    position: relative;
}
.so-select {
    width: 100%;
    height: 38px;
    padding: 0 32px 0 12px;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 9px;
    font-size: 13px;
    appearance: none;
    background: var(--input-bg, #fff);
    color: var(--text1, #111827);
    &:focus {
        outline: none;
        border-color: rgba(19, 79, 136, 0.45);
        box-shadow: 0 0 0 3px rgba(19, 79, 136, 0.1);
    }
}
.so-sel-arrow {
    position: absolute;
    inset-inline-end: 10px;
    top: 50%;
    transform: translateY(-50%);
    width: 14px;
    height: 14px;
    stroke: var(--text3, #9ca3af);
    pointer-events: none;
}

.so-billing-grid {
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 32px;
}
@media (max-width: 768px) {
    .so-billing-grid {
        grid-template-columns: 1fr;
    }
}

.so-customer-col {
    position: relative;
    z-index: 100;
}
.so-field-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--text3, #9ca3af);
    margin-bottom: 8px;
}
.so-customer-box {
    margin-bottom: 8px;
}
.so-bill-to {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.so-bill-name {
    font-size: 14px;
    font-weight: 700;
    color: var(--text1, #1a202c);
}
.so-customer-links {
    display: flex;
    flex-direction: column;
    gap: 3px;
}
.so-link {
    font-size: 12px;
    color: #134f88;
    background: none;
    border: none;
    cursor: pointer;
    padding: 0;
    text-align: start;
    text-decoration: underline;
    text-underline-offset: 2px;
}
.so-customer-picker {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: var(--card-bg, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(19, 79, 136, 0.12);
    z-index: 200;
    overflow: hidden;
    margin-top: 4px;
}
.so-picker-search {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 12px;
    border-bottom: 1px solid var(--border, #e5e7eb);
    svg {
        width: 14px;
        height: 14px;
        stroke: var(--text3, #9ca3af);
    }
    input {
        flex: 1;
        border: none;
        outline: none;
        font-size: 13px;
        background: transparent;
        color: var(--text1, #111827);
    }
}
.so-picker-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    cursor: pointer;
    &:hover {
        background: var(--hover-bg, #f3f4f6);
    }
}
.so-picker-av {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #ebeeff;
    color: #134f88;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
}
.so-picker-name {
    font-size: 13px;
    font-weight: 500;
    color: var(--text1, #111827);
}
.so-picker-code {
    font-size: 11px;
    color: var(--text3, #9ca3af);
}
.so-picker-empty {
    padding: 12px;
    font-size: 13px;
    color: var(--text3, #9ca3af);
    text-align: center;
}
.so-picker-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px 12px;
}
.so-picker-spinner {
    display: inline-block;
    width: 18px;
    height: 18px;
    border: 2px solid var(--border, #e5e7eb);
    border-top-color: #134f88;
    border-radius: 50%;
    animation: so-spin 0.6s linear infinite;
}
.so-picker-new {
    display: block;
    width: 100%;
    padding: 10px 12px;
    font-size: 13px;
    font-weight: 600;
    color: #134f88;
    background: none;
    border: none;
    border-top: 1px solid var(--border, #e5e7eb);
    cursor: pointer;
    text-align: start;
    &:hover {
        background: var(--hover-bg, #f3f4f6);
    }
}

.so-items-section {
    padding-bottom: 0;
}
.so-items-table-wrap {
    overflow-x: auto;
}
.so-items-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    th,
    td {
        padding: 8px 10px;
        border-bottom: 1px solid var(--border, #f3f4f6);
    }
    th {
        font-size: 11px;
        font-weight: 600;
        color: var(--text3, #9ca3af);
        text-align: start;
        background: var(--table-hd, #f9fafb);
        white-space: nowrap;
    }
    td {
        color: var(--text1, #111827);
    }
}
.so-drag-col {
    width: 32px;
}
.so-num-col {
    width: 36px;
    text-align: center;
}
.so-desc-col {
    min-width: 120px;
}
.so-qty-col {
    width: 70px;
}
.so-price-col {
    width: 110px;
}
.so-vat-col {
    width: 70px;
}
.so-amt-col {
    width: 100px;
    text-align: end;
}
.so-del-col {
    width: 36px;
}
.so-drag-handle {
    cursor: grab;
    opacity: 0.5;
    &:hover {
        opacity: 1;
    }
    svg {
        width: 14px;
        height: 14px;
        stroke: var(--text3, #9ca3af);
    }
}
.so-item-row:hover {
    background: var(--hover-bg, #fafafa);
}
.so-item-input,
.so-desc-input,
.so-num-input {
    width: 100%;
    border: none;
    background: transparent;
    font-size: 13px;
    color: var(--text1, #111827);
    padding: 2px 4px;
    border-radius: 4px;
    &:focus {
        outline: 1px solid rgba(19, 79, 136, 0.5);
        background: var(--input-bg, #fff);
    }
    &::placeholder {
        color: var(--text4, #d1d5db);
    }
}
.so-desc-input {
    resize: none;
    min-height: 32px;
}
.so-price-wrap {
    display: flex;
    align-items: center;
    gap: 2px;
}
.so-price-input {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 13px;
    color: var(--text1, #111827);
    padding: 2px 4px;
    border-radius: 4px;
    &:focus {
        outline: 1px solid rgba(19, 79, 136, 0.5);
        background: var(--input-bg, #fff);
    }
}
.so-curr-sym {
    font-size: 11px;
    color: var(--text3, #9ca3af);
}
.so-amount {
    display: flex;
    align-items: center;
    gap: 2px;
    justify-content: flex-end;
    font-weight: 500;
}
.so-del-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    border: none;
    background: none;
    cursor: pointer;
    color: var(--text3, #9ca3af);
    &:hover:not(:disabled) {
        background: #fee2e2;
        color: #ef4444;
    }
    &:disabled {
        opacity: 0.3;
        cursor: not-allowed;
    }
    svg {
        width: 14px;
        height: 14px;
        stroke: currentColor;
    }
}
.so-add-item {
    display: flex;
    align-items: center;
    gap: 6px;
    margin: 10px 20px;
    font-size: 13px;
    color: #134f88;
    background: none;
    border: 1px dashed rgba(19, 79, 136, 0.3);
    border-radius: 8px;
    padding: 8px 14px;
    cursor: pointer;
    width: calc(100% - 40px);
    justify-content: center;
    &:hover {
        background: #ebeeff;
    }
    svg {
        width: 14px;
        height: 14px;
        stroke: currentColor;
    }
}

.so-totals {
    border-top: 1px solid var(--border, #e5e7eb);
    margin: 0 20px;
    padding: 12px 0 16px;
}
.so-total-row {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 16px;
    padding: 5px 0;
}
.so-total-lbl {
    font-size: 13px;
    color: var(--text2, #374151);
    min-width: 90px;
    text-align: end;
}
.so-total-val {
    font-size: 13px;
    font-weight: 500;
    color: var(--text1, #111827);
    min-width: 100px;
    text-align: end;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 2px;
}
.so-grand-total {
    border-top: 1px solid var(--border, #e5e7eb);
    padding-top: 10px;
    margin-top: 4px;
}
.so-grand-val {
    font-size: 16px;
    font-weight: 700;
    color: #134f88;
}
.so-discount-row {
    flex-wrap: wrap;
    gap: 8px;
}
.so-discount-ctrl {
    display: flex;
    align-items: center;
    gap: 6px;
}
.so-disc-type {
    display: flex;
    border: 1px solid var(--border, #d1d5db);
    border-radius: 6px;
    overflow: hidden;
}
.so-disc-btn {
    padding: 4px 10px;
    font-size: 12px;
    border: none;
    background: none;
    cursor: pointer;
    color: var(--text2, #374151);
    &.active {
        background: #134f88;
        color: #fff;
    }
}
.so-disc-input {
    width: 70px;
    height: 30px;
    border: 1px solid var(--border, #d1d5db);
    border-radius: 6px;
    text-align: center;
    font-size: 13px;
    padding: 0 6px;
}

.so-notes-label {
    padding: 18px 28px 0;
    font-size: 15px;
    font-weight: 700;
    color: var(--text1, #1a202c);
}
.so-notes-divider {
    height: 1px;
    background: var(--border, #e5e7eb);
    margin: 12px 28px;
}
.so-notes-input {
    display: block;
    width: 100%;
    padding: 0 28px 18px;
    font-size: 13px;
    border: none;
    resize: vertical;
    background: transparent;
    color: var(--text1, #1a202c);
    box-sizing: border-box;
    &:focus {
        outline: none;
    }
    &::placeholder {
        color: var(--text3, #9ca3af);
    }
}

.so-adv-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
@media (max-width: 640px) {
    .so-adv-grid {
        grid-template-columns: 1fr;
    }
}
.so-upload-zone {
    border: 2px dashed var(--border, #d1d5db);
    border-radius: 8px;
    padding: 16px 12px;
    text-align: center;
    cursor: pointer;
    font-size: 12px;
    color: var(--text3, #9ca3af);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    &:hover {
        border-color: rgba(19, 79, 136, 0.5);
    }
}
.so-attach-list {
    margin-top: 8px;
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.so-attach-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: var(--text2, #374151);
    svg {
        width: 14px;
        height: 14px;
        stroke: var(--text3, #9ca3af);
        flex-shrink: 0;
    }
    span {
        flex: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    button {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text3, #9ca3af);
        padding: 0 2px;
        &:hover {
            color: #ef4444;
        }
    }
}

.so-bottom-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    justify-content: flex-end;
    padding: 16px 20px;
    border-top: 1px solid var(--border, #e5e7eb);
}

.so-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 200;
}
.so-modal-box {
    background: var(--card-bg, #fff);
    border-radius: 12px;
    width: 90%;
    max-width: 420px;
    overflow: hidden;
}
.so-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    border-bottom: 1px solid var(--border, #e5e7eb);
}
.so-modal-title {
    font-size: 15px;
    font-weight: 600;
    color: var(--text1, #111827);
    margin: 0;
}
.so-modal-close {
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
    color: var(--text3, #9ca3af);
    svg {
        width: 16px;
        height: 16px;
        stroke: currentColor;
    }
}
.so-modal-body {
    padding: 20px;
}
.so-modal-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    padding: 12px 20px;
    border-top: 1px solid var(--border, #e5e7eb);
}

.wf-req {
    color: #ef4444;
    margin-inline-start: 2px;
}
.wf-field-error {
    font-size: 11px;
    color: #ef4444;
}
.so-btn-spinner {
    display: inline-block;
    width: 12px;
    height: 12px;
    border: 2px solid rgba(255, 255, 255, 0.4);
    border-top-color: #fff;
    border-radius: 50%;
    animation: so-spin 0.6s linear infinite;
}
@keyframes so-spin {
    to {
        transform: rotate(360deg);
    }
}
</style>
