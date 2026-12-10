<template>
    <div class="nq-root">
        <div class="vh-grad-bar nq-grad-bar"></div>

        <!-- Header -->
        <div class="nq-header vh-a1">
            <div class="nq-header-left">
                <h1 class="nq-title">
                    {{
                        isDuplicate
                            ? $t('hub.duplicateQuotation')
                            : $t('hub.newQuotation')
                    }}
                    <button
                        class="nq-star-btn"
                        :class="{ starred: isStarred }"
                        type="button"
                        @click="isStarred = !isStarred"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            :fill="isStarred ? '#F59E0B' : 'none'"
                            stroke-width="1.8"
                        >
                            <polygon
                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"
                                :stroke="isStarred ? '#F59E0B' : '#9BA5BC'"
                            />
                        </svg>
                    </button>
                </h1>
            </div>
            <div class="nq-header-right">
                <nuxt-link
                    :to="localePath('/vendor-hub/quotations')"
                    class="nq-cancel-btn"
                >
                    {{ $t('hub.cancel') }}
                </nuxt-link>
                <button
                    class="nq-save-btn"
                    type="button"
                    :disabled="saving"
                    @click="handleSave"
                >
                    {{ saving ? $t('hub.savingDots') : $t('hub.save') }}
                </button>
                <button
                    class="nq-sendto-btn"
                    type="button"
                    @click="handleSendTo"
                >
                    {{ $t('hub.sendTo') }}
                </button>
            </div>
        </div>

        <!-- Duplicate Banner -->
        <transition name="nq-fade">
            <div v-if="isDuplicate" class="nq-duplicate-banner">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />
                    <path
                        d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"
                    />
                </svg>
                {{ $t('hub.quotationDuplicateOf') }} {{ duplicateSourceNumber }}
            </div>
        </transition>

        <!-- Save Banner -->
        <transition name="nq-fade">
            <div v-if="saved" class="nq-save-banner">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <path d="M22 4L12 14.01l-3-3" />
                </svg>
                {{ $t('hub.quotationSavedSuccess') }}
            </div>
        </transition>

        <div class="nq-body vh-a2">
            <!-- Company Section (collapsible) -->
            <div class="nq-section-card">
                <div
                    class="nq-collapsible-hd"
                    @click="toggleSection('company')"
                >
                    <div>
                        <div class="nq-section-title">
                            {{ $t('hub.quotationSectionCompany') }}
                        </div>
                        <div class="nq-section-sub">
                            {{ $t('hub.quotationSectionCompanySub') }}
                        </div>
                    </div>
                    <svg
                        class="nq-chevron"
                        :class="{ open: openSections.company }"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="2"
                    >
                        <polyline points="18 15 12 9 6 15" />
                    </svg>
                </div>
                <div v-if="openSections.company" class="nq-collapsible-body">
                    <div class="nq-row3">
                        <div class="field">
                            <label class="label">{{
                                $t('hub.companyNameLabel')
                            }}</label>
                            <input
                                v-model="form.company.name"
                                class="control"
                                :placeholder="$t('hub.companyNamePlaceholder')"
                            />
                        </div>
                        <div class="field">
                            <label class="label">{{
                                $t('hub.companyAddressLabel')
                            }}</label>
                            <input
                                v-model="form.company.address"
                                class="control"
                                :placeholder="
                                    $t('hub.companyAddressPlaceholder')
                                "
                            />
                        </div>
                        <div class="field">
                            <label class="label">{{
                                $t('hub.vatNumberLabel')
                            }}</label>
                            <input
                                v-model="form.company.vat"
                                class="control"
                                :placeholder="$t('hub.vatNumberPlaceholder')"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Billing Section -->
            <div class="nq-section-card">
                <div
                    class="nq-collapsible-hd"
                    @click="toggleSection('billing')"
                >
                    <div>
                        <div class="nq-section-title">
                            {{ $t('hub.quotationSectionBilling') }}
                        </div>
                        <div class="nq-section-sub">
                            {{ $t('hub.quotationSectionBillingSub') }}
                        </div>
                    </div>
                    <svg
                        class="nq-chevron"
                        :class="{ open: openSections.billing }"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="2"
                    >
                        <polyline points="18 15 12 9 6 15" />
                    </svg>
                </div>
                <div v-if="openSections.billing" class="nq-collapsible-body">
                    <div class="nq-billing-grid">
                        <!-- Customer column -->
                        <div class="nq-customer-col">
                            <div class="nq-field-label">
                                {{ $t('hub.quotationCustomer') }}
                                <span class="req">*</span>
                            </div>
                            <div class="nq-customer-box">
                                <div class="nq-bill-to">
                                    {{ $t('hub.billTo') }}
                                </div>
                                <div class="nq-bill-name">
                                    {{ form.customer || 'N/A' }}
                                </div>
                            </div>
                            <div class="nq-customer-links">
                                <button
                                    class="nq-link"
                                    type="button"
                                    @click="
                                        showCustomerPicker = !showCustomerPicker
                                    "
                                >
                                    {{ $t('hub.editCustomer') }}
                                </button>
                                <button
                                    class="nq-link"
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
                                class="nq-customer-picker"
                            >
                                <div class="nq-picker-search">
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
                                        :placeholder="$t('hub.searchCustomers')"
                                    />
                                </div>
                                <div
                                    v-for="c in filteredCustomers"
                                    :key="c.id || c.name"
                                    class="nq-picker-item"
                                    @click="selectCustomer(c)"
                                >
                                    <div class="nq-picker-av">
                                        {{ (c.name || '?')[0] }}
                                    </div>
                                    <div>
                                        <div class="nq-picker-name">
                                            {{ c.name }}
                                        </div>
                                        <div class="nq-picker-code">
                                            {{ c.code || '' }}
                                        </div>
                                    </div>
                                </div>
                                <div
                                    v-if="!filteredCustomers.length"
                                    class="nq-picker-empty"
                                >
                                    {{ $t('hub.noCustomersFound') }}
                                </div>
                                <button
                                    class="nq-picker-new"
                                    type="button"
                                    @click="openNewCustomerModal"
                                >
                                    + {{ $t('hub.addNewCustomer') }}
                                </button>
                            </div>
                        </div>

                        <!-- Dates and Number column -->
                        <div class="nq-dates-col">
                            <div class="nq-row2">
                                <div class="field">
                                    <label class="label"
                                        >{{ $t('hub.quotationDate') }}
                                        <span class="req">*</span></label
                                    >
                                    <input
                                        v-model="form.date"
                                        class="control"
                                        type="date"
                                    />
                                </div>
                                <div class="field">
                                    <label class="label"
                                        >{{ $t('hub.quotationDueOn') }}
                                        <span class="req">*</span></label
                                    >
                                    <input
                                        v-model="form.expiryDate"
                                        class="control"
                                        type="date"
                                    />
                                </div>
                            </div>
                            <div class="field">
                                <label class="label"
                                    >{{ $t('hub.quotationNumber') }}
                                    <span class="req">*</span></label
                                >
                                <input
                                    v-model="form.no"
                                    class="control"
                                    placeholder="EST-00001"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="nq-section-card nq-items-section">
                <div class="nq-items-table-wrap">
                    <table class="nq-items-table">
                        <thead>
                            <tr>
                                <th class="nq-drag-col">
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="1.8"
                                        style="width:14px;height:14px;stroke:var(--text3,#9ca3af)"
                                    >
                                        <line x1="3" y1="9" x2="21" y2="9" />
                                        <line x1="3" y1="15" x2="21" y2="15" />
                                    </svg>
                                </th>
                                <th class="nq-num-col">#</th>
                                <th>{{ $t('hub.quotationItemName') }}</th>
                                <th class="nq-desc-col">
                                    {{ $t('hub.quotationItemDescription') }}
                                </th>
                                <th class="nq-qty-col">
                                    {{ $t('hub.quotationItemQty') }}
                                </th>
                                <th class="nq-price-col">
                                    {{ $t('hub.quotationItemPrice') }}
                                </th>
                                <th class="nq-amt-col">
                                    {{ $t('hub.quotationItemTotal') }}
                                </th>
                                <th class="nq-del-col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(item, idx) in form.items"
                                :key="item.id || idx"
                                class="nq-item-row"
                            >
                                <td class="nq-drag-col nq-drag-handle">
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
                                <td class="nq-num-col">{{ idx + 1 }}</td>
                                <td class="nq-item-name-cell">
                                    <input
                                        v-model="item.name"
                                        class="nq-item-input"
                                        :placeholder="
                                            $t(
                                                'hub.quotationItemNamePlaceholder'
                                            )
                                        "
                                    />
                                </td>
                                <td class="nq-desc-col">
                                    <textarea
                                        v-model="item.description"
                                        class="nq-desc-input"
                                        :placeholder="
                                            $t(
                                                'hub.quotationItemDescPlaceholder'
                                            )
                                        "
                                        rows="1"
                                    ></textarea>
                                </td>
                                <td class="nq-qty-col">
                                    <input
                                        v-model.number="item.qty"
                                        class="nq-num-input"
                                        type="number"
                                        min="0"
                                    />
                                </td>
                                <td class="nq-price-col">
                                    <div class="nq-price-wrap">
                                        <CurrencySymbol
                                            v-if="
                                                form.currency === 'Saudi Riyal'
                                            "
                                        />
                                        <span v-else class="nq-curr-sym">{{
                                            currencySymbol
                                        }}</span>
                                        <input
                                            v-model.number="item.price"
                                            class="nq-price-input"
                                            type="number"
                                            min="0"
                                            step="0.01"
                                        />
                                    </div>
                                </td>
                                <td class="nq-amt-col">
                                    <span class="nq-amount"
                                        ><CurrencySymbol
                                            v-if="
                                                form.currency === 'Saudi Riyal'
                                            "
                                        /><span v-else class="nq-curr-sym">{{
                                            currencySymbol
                                        }}</span
                                        >{{
                                            formatMoney(item.qty * item.price)
                                        }}</span
                                    >
                                </td>
                                <td class="nq-del-col">
                                    <button
                                        class="nq-del-btn"
                                        type="button"
                                        :disabled="form.items.length === 1"
                                        @click="removeItem(idx)"
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.8"
                                        >
                                            <polyline points="3 6 5 6 21 6" />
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
                <button class="nq-add-item" type="button" @click="addItem">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    {{ $t('hub.quotationAddItem') }}
                </button>

                <!-- Totals -->
                <div class="nq-totals">
                    <div class="nq-total-row">
                        <span class="nq-total-lbl">{{
                            $t('hub.quotationSubtotal')
                        }}</span>
                        <span class="nq-total-val"
                            ><CurrencySymbol
                                v-if="form.currency === 'Saudi Riyal'"
                            /><span v-else class="nq-curr-sym">{{
                                currencySymbol
                            }}</span
                            >{{ formatMoney(subtotal) }}</span
                        >
                    </div>
                    <div class="nq-total-row nq-discount-row">
                        <span class="nq-total-lbl">{{
                            $t('hub.quotationDiscount')
                        }}</span>
                        <div class="nq-discount-ctrl">
                            <div class="nq-disc-type">
                                <button
                                    class="nq-disc-btn"
                                    :class="{
                                        active: form.discountType === '%'
                                    }"
                                    type="button"
                                    @click="form.discountType = '%'"
                                >
                                    %
                                </button>
                                <button
                                    class="nq-disc-btn"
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
                                class="nq-disc-input"
                                type="number"
                                min="0"
                                placeholder="0"
                            />
                        </div>
                        <span class="nq-total-val"
                            ><CurrencySymbol
                                v-if="form.currency === 'Saudi Riyal'"
                            /><span v-else class="nq-curr-sym">{{
                                currencySymbol
                            }}</span
                            >{{ formatMoney(discountAmt) }}</span
                        >
                    </div>
                    <div class="nq-total-row nq-grand-total">
                        <span class="nq-total-lbl">{{
                            $t('hub.quotationTotalAmount')
                        }}</span>
                        <div class="nq-currency-select-wrap">
                            <select
                                v-model="form.currency"
                                class="nq-currency-select"
                            >
                                <option>Saudi Riyal</option>
                                <option>US Dollar</option>
                                <option>Euro</option>
                                <option>UAE Dirham</option>
                            </select>
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                                class="nq-curr-arrow"
                            >
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </div>
                        <span class="nq-total-val nq-grand-val"
                            ><CurrencySymbol
                                v-if="form.currency === 'Saudi Riyal'"
                            /><span v-else class="nq-curr-sym">{{
                                currencySymbol
                            }}</span
                            >{{ formatMoney(grandTotal) }}</span
                        >
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div class="nq-section-card">
                <div class="nq-notes-label">{{ $t('hub.quotationNotes') }}</div>
                <div class="nq-notes-divider"></div>
                <textarea
                    v-model="form.notes"
                    class="nq-notes-input"
                    :placeholder="$t('hub.quotationNotesPlaceholder')"
                    rows="4"
                ></textarea>
            </div>

            <!-- Advanced (collapsible) -->
            <div class="nq-section-card">
                <div
                    class="nq-collapsible-hd"
                    @click="toggleSection('advanced')"
                >
                    <div>
                        <div class="nq-section-title">
                            {{ $t('hub.quotationSectionAdvanced') }}
                        </div>
                        <div class="nq-section-sub">
                            {{ $t('hub.quotationSectionAdvancedSub') }}
                        </div>
                    </div>
                    <svg
                        class="nq-chevron"
                        :class="{ open: openSections.advanced }"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="2"
                    >
                        <polyline points="18 15 12 9 6 15" />
                    </svg>
                </div>
                <div v-if="openSections.advanced" class="nq-collapsible-body">
                    <div class="nq-adv-grid">
                        <div class="field">
                            <label class="label">{{
                                $t('hub.quotationFooter')
                            }}</label>
                            <textarea
                                v-model="form.footer"
                                class="nq-textarea"
                                :placeholder="
                                    $t('hub.quotationFooterPlaceholder')
                                "
                                rows="5"
                            ></textarea>
                        </div>
                        <div>
                            <div class="field">
                                <label class="label"
                                    >{{ $t('hub.quotationCategory') }}
                                    <span class="req">*</span></label
                                >
                                <div class="nq-select-wrap">
                                    <select
                                        v-model="form.category_id"
                                        class="nq-select"
                                    >
                                        <option :value="null" disabled>{{
                                            $t('hub.quotationSelectCategory')
                                        }}</option>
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
                                            <option value="other">Other</option>
                                        </template>
                                    </select>
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="2"
                                        class="nq-sel-arrow"
                                    >
                                        <polyline points="6 9 12 15 18 9" />
                                    </svg>
                                </div>
                            </div>
                            <div class="field">
                                <label class="label">{{
                                    $t('hub.quotationAttachment')
                                }}</label>
                                <div
                                    class="nq-upload-zone"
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
                                        <line x1="12" y1="3" x2="12" y2="15" />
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
                                    class="nq-attach-list"
                                >
                                    <div
                                        v-for="f in attachments"
                                        :key="f.name"
                                        class="nq-attach-item"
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
                                            @click="removeAttachment(f.name)"
                                        >
                                            x
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bottom actions -->
                <div class="nq-bottom-actions">
                    <nuxt-link
                        :to="localePath('/vendor-hub/quotations')"
                        class="nq-cancel-btn"
                        >{{ $t('hub.cancel') }}</nuxt-link
                    >
                    <button
                        class="nq-save-btn"
                        type="button"
                        :disabled="saving"
                        @click="handleSave"
                    >
                        {{ saving ? $t('hub.savingDots') : $t('hub.save') }}
                    </button>
                    <button
                        class="nq-sendto-btn"
                        type="button"
                        @click="handleSendTo"
                    >
                        {{ $t('hub.sendTo') }}
                    </button>
                </div>
            </div>
        </div>
        <!-- New Customer Modal -->
        <div
            v-if="showNewCustomerModal"
            class="nq-modal-backdrop"
            @click.self="showNewCustomerModal = false"
        >
            <div class="nq-modal-box">
                <div class="nq-modal-header">
                    <h3 class="nq-modal-title">
                        {{ $t('hub.addNewCustomer') }}
                    </h3>
                    <button
                        class="nq-modal-close"
                        type="button"
                        @click="showNewCustomerModal = false"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>
                <div class="nq-modal-body">
                    <div class="field">
                        <label class="label"
                            >{{ $t('hub.quotationCustomer') }}
                            <span class="req">*</span></label
                        >
                        <input
                            v-model="newCustomerName"
                            class="control"
                            :placeholder="$t('hub.companyNamePlaceholder')"
                            @keydown.enter="saveNewCustomer"
                        />
                    </div>
                </div>
                <div class="nq-modal-actions">
                    <button
                        class="nq-save-btn"
                        type="button"
                        :disabled="!newCustomerName.trim()"
                        @click="saveNewCustomer"
                    >
                        {{ $t('hub.save') }}
                    </button>
                    <button
                        class="nq-cancel-btn"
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
import { mapGetters } from 'vuex';

export default {
    name: 'VendorHubNewQuotation',
    layout: 'vendor-hub',
    components: { CurrencySymbol },

    data() {
        const today = new Date().toISOString().split('T')[0];
        const future = new Date();
        future.setDate(future.getDate() + 30);
        const expiryDate = future.toISOString().split('T')[0];
        return {
            isStarred: false,
            saving: false,
            saved: false,
            showCustomerPicker: false,
            customerSearch: '',
            showNewCustomerModal: false,
            newCustomerName: '',
            attachments: [],
            openSections: { company: false, billing: true, advanced: true },
            customers: [],
            categories: [],
            categoriesLoading: false,
            isDuplicate: false,
            duplicateSourceNumber: '',
            form: {
                no: 'EST-00001',
                customer: 'N/A',
                contact_id: 1,
                category_id: 1,
                date: today,
                expiryDate,
                discount: 0,
                discountType: '%',
                vat: 15,
                status: 'draft',
                notes: '',
                footer: '',
                category: 'Deposit',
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
        ...mapGetters('home', ['getProfile']),
        companyId() {
            return this.getProfile?.company?.id || null;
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
        currencySymbol() {
            const map = {
                'US Dollar': '$',
                Euro: '\u20ac',
                'UAE Dirham': 'د.إ'
            };
            return map[this.form.currency] || this.form.currency;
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

    mounted() {
        if (process.client) {
            this.loadContacts();
            this.loadCategories();

            const dup = this.$store.state.vendorQuotations?.duplicateData;
            if (dup) {
                this.prefillFromDuplicate(dup);
                this.$store.commit('vendorQuotations/clearDuplicateData');
            }
        }
    },

    watch: {
        companyId(newVal) {
            if (newVal) {
                this.loadContacts();
                this.loadCategories();
            }
        }
    },

    methods: {
        toggleSection(key) {
            this.$set(this.openSections, key, !this.openSections[key]);
        },

        prefillFromDuplicate(source) {
            this.isDuplicate = true;
            this.duplicateSourceNumber =
                source.document_number || '#' + source.id || '';

            const today = new Date().toISOString().split('T')[0];
            const future = new Date();
            future.setDate(future.getDate() + 30);
            const expiryDate = future.toISOString().split('T')[0];

            // Map currency_code back to human-readable label
            const currencyMap = {
                SAR: 'Saudi Riyal',
                USD: 'US Dollar',
                EUR: 'Euro',
                AED: 'UAE Dirham'
            };
            const currency = currencyMap[source.currency_code] || 'Saudi Riyal';

            // Map discount_type back to form format
            const discountType =
                source.discount_type === 'percentage' ||
                source.discount_type === '%'
                    ? '%'
                    : 'sar';

            // Map items from source
            const items =
                Array.isArray(source.items) && source.items.length
                    ? source.items.map(item => {
                          let name =
                              item.name ||
                              item.product_name ||
                              item.item_name ||
                              '';
                          if (typeof name === 'object') {
                              name =
                                  name['en-GB'] ||
                                  name[Object.keys(name)[0]] ||
                                  '';
                          }
                          return {
                              id: Date.now() + Math.random(),
                              name,
                              description: item.description || '',
                              qty: Number(item.quantity || item.qty || 1),
                              price: Number(item.unit_price || item.price || 0),
                              vatRate: Number(
                                  item.vat_rate || item.vatRate || 0
                              )
                          };
                      })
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

            this.form = {
                no: '', // clear so user must assign a new document number
                customer:
                    source.contact_name ||
                    source.vendor_name ||
                    source.customer_name ||
                    'N/A',
                contact_id: source.contact_id || null,
                category_id: source.category_id || 1,
                date: today,
                expiryDate,
                discount: Number(source.discount || 0),
                discountType,
                vat: Number(source.vat || 15),
                status: 'draft',
                notes: source.notes || '',
                footer: source.footer || '',
                category: source.category || 'Deposit',
                currency,
                company: {
                    name: this.form.company.name,
                    address: this.form.company.address,
                    vat: this.form.company.vat
                },
                items
            };
        },

        async loadContacts() {
            try {
                const resp = await this.$store.dispatch(
                    'vendorQuotations/fetchContacts'
                );
                const list =
                    resp.data?.data?.data || resp.data?.data || resp.data || [];
                if (Array.isArray(list)) {
                    this.customers = list.map(c => ({
                        id: c.id,
                        name:
                            c.display_name ||
                            c.name ||
                            c.contact_name ||
                            c.email ||
                            String(c.id)
                    }));
                }
            } catch {
                // leave customers empty — user can still type a new one
            }
        },

        async loadCategories() {
            this.categoriesLoading = true;
            try {
                // Try the quotation creation-data endpoint first
                const resp = await this.$store.dispatch(
                    'vendorQuotations/fetchQuotationCreationData'
                );
                const data =
                    resp.data?.data?.data || resp.data?.data || resp.data || {};
                const cats =
                    data.categories ||
                    data.document_categories ||
                    data.estimate_categories ||
                    [];
                if (Array.isArray(cats) && cats.length) {
                    this.categories = cats.map(c => ({
                        id: c.id,
                        name: c.name || c.display_name || String(c.id)
                    }));
                    // Auto-select first category
                    if (this.categories.length && !this.form.category_id) {
                        this.form.category_id = this.categories[0].id;
                    }
                }
            } catch {
                // categories stay empty — dropdown keeps static fallback options
            } finally {
                this.categoriesLoading = false;
            }
        },

        selectCustomer(c) {
            this.form.customer = c.name;
            this.form.contact_id = c.id || c.contact_id || null;
            this.showCustomerPicker = false;
            this.customerSearch = '';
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
            const errors = [];
            if (!this.form.no.trim())
                errors.push(this.$t('hub.quotationNumberRequired'));
            if (!this.form.date)
                errors.push(this.$t('hub.quotationDateRequired'));
            if (!this.form.expiryDate)
                errors.push(this.$t('hub.quotationDueRequired'));
            if (!this.form.items.some(i => (i.name || '').trim()))
                errors.push(this.$t('hub.quotationItemRequired'));
            return errors;
        },

        buildPayload() {
            const pad = d =>
                d
                    ? d.replace('T', ' ') + (d.length === 10 ? ' 00:00:00' : '')
                    : null;
            return {
                type: 'estimate',
                document_number: this.form.no.trim(),
                status: 'draft',
                issued_at: pad(this.form.date),
                due_at: pad(this.form.expiryDate),
                expire_at: pad(this.form.expiryDate),
                contact_id: 1,
                contact_name:
                    this.form.customer && this.form.customer !== 'N/A'
                        ? this.form.customer
                        : null,
                category_id: 1,
                currency_code: this.currencyCode,
                currency_rate: 1,
                amount: this.grandTotal,
                discount_type:
                    this.form.discountType === '%' ? 'percentage' : 'fixed',
                discount: Number(this.form.discount) || 0,
                notes: this.form.notes || '',
                items: this.form.items
                    .filter(i => (i.name || '').trim())
                    .map(i => ({
                        name: i.name.trim(),
                        description: i.description || '',
                        quantity: Number(i.qty) || 1,
                        price: Number(i.price) || 0,
                        discount: 0,
                        total: (Number(i.qty) || 1) * (Number(i.price) || 0),
                        contact_id: 1,
                        category_id: 1
                    })),
                setting: {
                    title: 'Quotation',
                    subheading: 'document_number'
                }
            };
        },

        async handleSave() {
            const errors = this.validateForm();
            if (errors.length) {
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 3500
                });
                this.$vToastify.error(errors[0]);
                return;
            }

            this.saving = true;
            try {
                await this.$store.dispatch('vendorQuotations/createQuotation', {
                    quotationData: this.buildPayload()
                });
                this.saved = true;
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2000
                });
                this.$vToastify.success(this.$t('hub.quotationSavedSuccess'));
                setTimeout(() => {
                    this.saved = false;
                    this.$router.push(
                        this.localePath('/vendor-hub/quotations')
                    );
                }, 1200);
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.quotationSaveError');
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(msg);
            } finally {
                this.saving = false;
            }
        },
        async handleSendTo() {
            await this.handleSave();
        }
    }
};
</script>

<style scoped>
.nq-root {
    display: flex;
    flex-direction: column;
    gap: 0;
    padding: 0 20px 40px;
}
.nq-grad-bar {
    margin: 0 -20px;
    margin-bottom: 0;
}

.nq-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 0 18px;
    gap: 12px;
    flex-wrap: wrap;
}
.nq-header-left {
    flex: 1;
}
.nq-header-right {
    display: flex;
    align-items: center;
    gap: 8px;
}
.nq-title {
    font-size: 22px;
    font-weight: 700;
    color: #134f88;
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
}
.nq-star-btn {
    background: none;
    border: none;
    cursor: pointer;
    padding: 2px;
    border-radius: 6px;
}
.nq-star-btn svg {
    width: 18px;
    height: 18px;
}
.nq-cancel-btn {
    padding: 9px 18px;
    border-radius: 10px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    color: var(--text2, #4b5563);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}
.nq-cancel-btn:hover {
    color: var(--text1, #1a202c);
}
.nq-save-btn {
    padding: 9px 22px;
    border-radius: 10px;
    background: #134f88;
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
}
.nq-save-btn:hover {
    background: #1a6bad;
}
.nq-save-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.nq-sendto-btn {
    padding: 9px 22px;
    border-radius: 10px;
    background: linear-gradient(135deg, #134f88, #1a6bad);
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
}

.nq-save-banner {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px;
    background: #edfaf5;
    border: 1px solid rgba(13, 184, 137, 0.25);
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    color: #0db889;
    margin-bottom: 12px;
}
.nq-save-banner svg {
    width: 16px;
    height: 16px;
    stroke: #0db889;
    flex-shrink: 0;
}
.nq-duplicate-banner {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px;
    background: #eff6ff;
    border: 1px solid rgba(59, 130, 246, 0.25);
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    color: #2563eb;
    margin-bottom: 12px;
}
.nq-duplicate-banner svg {
    width: 16px;
    height: 16px;
    stroke: #2563eb;
    flex-shrink: 0;
}
.nq-fade-enter-active,
.nq-fade-leave-active {
    transition: opacity 0.3s;
}
.nq-fade-enter,
.nq-fade-leave-to {
    opacity: 0;
}

.nq-body {
    display: flex;
    flex-direction: column;
    gap: 0;
}
.nq-section-card {
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 0;
    padding: 0;
    border-bottom: none;
}
.nq-section-card:first-child {
    border-radius: 14px 14px 0 0;
}
.nq-section-card:last-child {
    border-radius: 0 0 14px 14px;
    border-bottom: 1px solid var(--border, #e5e7eb);
    margin-bottom: 20px;
}

.nq-collapsible-hd {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 18px 28px;
    cursor: pointer;
    gap: 12px;
}
.nq-collapsible-hd:hover {
    background: #fafbff;
}
.nq-section-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--text1, #1a202c);
}
.nq-section-sub {
    font-size: 12px;
    color: var(--text3, #9ca3af);
    margin-top: 3px;
}
.nq-chevron {
    width: 18px;
    height: 18px;
    stroke: var(--text3, #9ca3af);
    flex-shrink: 0;
    transition: transform 0.2s;
    transform: rotate(180deg);
}
.nq-chevron.open {
    transform: rotate(0deg);
}
.nq-collapsible-body {
    padding: 0 28px 22px;
}

.nq-row3 {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 14px;
}
@media (max-width: 800px) {
    .nq-row3 {
        grid-template-columns: 1fr;
    }
}
.nq-row2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
@media (max-width: 600px) {
    .nq-row2 {
        grid-template-columns: 1fr;
    }
}
.req {
    color: #cf1020;
}
.field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.label {
    font-size: 12px;
    font-weight: 600;
    color: var(--text2, #4b5563);
}
.control {
    height: 38px;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 9px;
    padding: 0 12px;
    font-size: 13px;
    font-family: inherit;
    outline: none;
    background: var(--card, #fff);
    color: var(--text1, #1a202c);
    transition: border-color 0.15s;
}
.control:focus {
    border-color: rgba(19, 79, 136, 0.45);
    box-shadow: 0 0 0 3px rgba(19, 79, 136, 0.1);
}

.nq-billing-grid {
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 32px;
    padding-bottom: 4px;
}
@media (max-width: 700px) {
    .nq-billing-grid {
        grid-template-columns: 1fr;
    }
}
.nq-customer-col {
    position: relative;
}
.nq-field-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--text3, #9ca3af);
    margin-bottom: 8px;
}
.nq-customer-box {
    margin-bottom: 8px;
}
.nq-bill-to {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    margin-bottom: 2px;
}
.nq-bill-name {
    font-size: 14px;
    font-weight: 700;
    color: var(--text1, #1a202c);
}
.nq-customer-links {
    display: flex;
    flex-direction: column;
    gap: 3px;
}
.nq-link {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 12px;
    color: #134f88;
    padding: 0;
    text-align: start;
    text-decoration: underline;
    text-underline-offset: 2px;
}

.nq-customer-picker {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(19, 79, 136, 0.12);
    z-index: 200;
    overflow: hidden;
    margin-top: 4px;
}
.nq-picker-search {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 12px;
    border-bottom: 1px solid var(--border, #e5e7eb);
}
.nq-picker-search svg {
    width: 14px;
    height: 14px;
    stroke: var(--text3, #9ca3af);
    flex-shrink: 0;
}
.nq-picker-search input {
    border: none;
    outline: none;
    font-size: 13px;
    flex: 1;
    background: transparent;
}
.nq-picker-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    cursor: pointer;
    transition: background 0.12s;
}
.nq-picker-item:hover {
    background: var(--bg, #f5f7ff);
}
.nq-picker-av {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #ebeeff;
    color: #134f88;
    font-weight: 700;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.nq-picker-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--text1, #1a202c);
}
.nq-picker-code {
    font-size: 11px;
    color: var(--text3, #9ca3af);
}
.nq-picker-empty {
    padding: 14px;
    font-size: 13px;
    color: var(--text3, #9ca3af);
    text-align: center;
}
.nq-picker-new {
    width: 100%;
    padding: 10px 14px;
    background: none;
    border: none;
    border-top: 1px solid var(--border, #e5e7eb);
    cursor: pointer;
    font-size: 13px;
    color: #134f88;
    font-weight: 600;
    text-align: start;
}

.nq-items-section {
    padding: 0;
}
.nq-items-table-wrap {
    overflow-x: auto;
}
.nq-items-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.nq-items-table thead tr {
    border-bottom: 2px solid var(--border, #e5e7eb);
}
.nq-items-table th {
    padding: 12px 10px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--text3, #9ca3af);
    text-align: start;
    background: #fafbff;
    white-space: nowrap;
}
.nq-items-table td {
    padding: 10px;
    border-bottom: 1px solid #f2f4fc;
    vertical-align: middle;
}
.nq-item-row:hover td {
    background: #f9faff;
}
.nq-drag-col {
    width: 30px;
    color: var(--text3, #9ca3af);
}
.nq-drag-handle {
    cursor: grab;
}
.nq-drag-handle svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
}
.nq-num-col {
    width: 36px;
    text-align: center;
    color: var(--text2, #4b5563);
}
.nq-desc-col {
    min-width: 160px;
}
.nq-qty-col {
    width: 80px;
}
.nq-price-col {
    width: 130px;
}
.nq-amt-col {
    width: 110px;
    text-align: end;
    font-family: var(--font-mono, monospace);
    font-weight: 700;
    color: var(--text1, #1a202c);
    white-space: nowrap;
}
.nq-del-col {
    width: 36px;
}

.nq-item-input {
    width: 100%;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 8px;
    padding: 7px 10px;
    font-size: 13px;
    font-family: inherit;
    outline: none;
    min-width: 120px;
}
.nq-item-input:focus {
    border-color: rgba(19, 79, 136, 0.45);
    box-shadow: 0 0 0 3px rgba(19, 79, 136, 0.1);
}
.nq-desc-input {
    width: 100%;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 8px;
    padding: 7px 10px;
    font-family: inherit;
    font-size: 12px;
    resize: none;
    outline: none;
}
.nq-desc-input:focus {
    border-color: rgba(19, 79, 136, 0.45);
}
.nq-add-vat {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 11px;
    color: #134f88;
    padding: 2px 0;
    display: block;
    margin-top: 4px;
    text-decoration: underline;
    text-underline-offset: 2px;
}
.nq-num-input {
    width: 100%;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 8px;
    padding: 7px 8px;
    font-size: 13px;
    font-family: var(--font-mono, monospace);
    outline: none;
    text-align: center;
}
.nq-num-input:focus {
    border-color: rgba(19, 79, 136, 0.45);
}
.nq-price-wrap {
    display: flex;
    align-items: center;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 8px;
    overflow: hidden;
}
.nq-price-wrap:focus-within {
    border-color: rgba(19, 79, 136, 0.45);
}
.nq-sar {
    padding: 0 8px;
    font-size: 11px;
    color: var(--text3, #9ca3af);
    background: #f7f9ff;
    border-right: 1px solid var(--border, #e5e7eb);
    height: 34px;
    display: flex;
    align-items: center;
    flex-shrink: 0;
}
.nq-price-input {
    flex: 1;
    border: none;
    outline: none;
    padding: 0 8px;
    font-family: var(--font-mono, monospace);
    font-size: 13px;
    min-width: 60px;
}
.nq-del-btn {
    width: 28px;
    height: 28px;
    border-radius: 7px;
    background: none;
    border: 1px solid transparent;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text3, #9ca3af);
}
.nq-del-btn:hover:not(:disabled) {
    background: #fff0f1;
    border-color: rgba(207, 16, 32, 0.2);
    color: #cf1020;
}
.nq-del-btn:disabled {
    opacity: 0.3;
    cursor: not-allowed;
}
.nq-del-btn svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
}

.nq-add-item {
    display: flex;
    align-items: center;
    gap: 7px;
    width: 100%;
    padding: 12px 20px;
    background: none;
    border: none;
    border-top: 1px solid var(--border, #e5e7eb);
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    color: #134f88;
    transition: background 0.12s;
}
.nq-add-item:hover {
    background: var(--bg, #f5f7ff);
}
.nq-add-item svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
}

.nq-totals {
    padding: 16px 24px;
    border-top: 1px solid var(--border, #e5e7eb);
    display: flex;
    flex-direction: column;
    gap: 0;
    max-width: 480px;
    margin-left: auto;
}
.nq-total-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #f2f4fc;
    gap: 12px;
}
.nq-total-row:last-child {
    border: none;
}
.nq-total-lbl {
    font-size: 13px;
    font-weight: 600;
    color: var(--text1, #1a202c);
}
.nq-total-val {
    font-family: var(--font-mono, monospace);
    font-size: 13px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    white-space: nowrap;
}
.nq-grand-val {
    font-size: 15px;
    color: #134f88;
}
.nq-discount-ctrl {
    display: flex;
    align-items: center;
    gap: 8px;
}
.nq-disc-type {
    display: flex;
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 8px;
    overflow: hidden;
}
.nq-disc-btn {
    padding: 5px 10px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    color: var(--text2, #4b5563);
}
.nq-disc-btn.active {
    background: #134f88;
    color: #fff;
}
.nq-disc-btn + .nq-disc-btn {
    border-left: 1px solid var(--border, #e5e7eb);
}
.nq-disc-input {
    width: 80px;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 8px;
    padding: 5px 10px;
    font-size: 13px;
    font-family: var(--font-mono, monospace);
    outline: none;
    text-align: center;
}
.nq-disc-input:focus {
    border-color: rgba(19, 79, 136, 0.45);
}
.nq-currency-select-wrap {
    position: relative;
    display: inline-flex;
    align-items: center;
}
.nq-currency-select {
    appearance: none;
    -webkit-appearance: none;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 9px;
    padding: 6px 28px 6px 10px;
    font-size: 13px;
    font-family: inherit;
    background: var(--card, #fff);
    outline: none;
    cursor: pointer;
}
.nq-curr-arrow {
    position: absolute;
    right: 8px;
    width: 13px;
    height: 13px;
    stroke: var(--text3, #9ca3af);
    pointer-events: none;
}

.nq-notes-label {
    font-size: 15px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    padding: 18px 28px 0;
}
.nq-notes-divider {
    height: 1px;
    background: var(--border, #e5e7eb);
    margin: 12px 28px;
}
.nq-notes-input {
    width: 100%;
    border: none;
    outline: none;
    font-family: inherit;
    font-size: 13px;
    color: var(--text1, #1a202c);
    resize: vertical;
    padding: 0 28px 18px;
    background: transparent;
    box-sizing: border-box;
}
.nq-notes-input::placeholder {
    color: var(--text3, #9ca3af);
}

.nq-adv-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
@media (max-width: 700px) {
    .nq-adv-grid {
        grid-template-columns: 1fr;
    }
}
.nq-textarea {
    width: 100%;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 12px;
    padding: 10px 12px;
    font-family: inherit;
    font-size: 13px;
    resize: vertical;
    outline: none;
    background: var(--card, #fff);
    box-sizing: border-box;
}
.nq-textarea:focus {
    border-color: rgba(19, 79, 136, 0.45);
    box-shadow: 0 0 0 4px rgba(19, 79, 136, 0.12);
}
.nq-select-wrap {
    position: relative;
}
.nq-select {
    width: 100%;
    height: 40px;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 12px;
    padding: 0 36px 0 12px;
    font-size: 13px;
    font-family: inherit;
    background: var(--card, #fff);
    outline: none;
    appearance: none;
    cursor: pointer;
}
.nq-select:focus {
    border-color: rgba(19, 79, 136, 0.45);
    box-shadow: 0 0 0 4px rgba(19, 79, 136, 0.12);
}
.nq-sel-arrow {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    width: 14px;
    height: 14px;
    stroke: var(--text3, #9ca3af);
    pointer-events: none;
}
.nq-upload-zone {
    border: 2px dashed var(--border, #e5e7eb);
    border-radius: 12px;
    padding: 28px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.15s;
    font-size: 13px;
    color: var(--text3, #9ca3af);
}
.nq-upload-zone:hover {
    border-color: #134f88;
    background: #ebeeff;
}
.nq-attach-list {
    margin-top: 8px;
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.nq-attach-item {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 12px;
    color: var(--text2, #4b5563);
    background: var(--bg, #f5f7ff);
    padding: 5px 10px;
    border-radius: 7px;
}
.nq-attach-item svg {
    width: 12px;
    height: 12px;
    stroke: var(--text3, #9ca3af);
}
.nq-attach-item button {
    background: none;
    border: none;
    cursor: pointer;
    color: var(--text3, #9ca3af);
    font-size: 14px;
    padding: 0 2px;
    margin-left: auto;
}
.nq-attach-item button:hover {
    color: #cf1020;
}

.nq-bottom-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 16px 20px;
    border-top: 1px solid var(--border, #e5e7eb);
}

.nq-curr-sym {
    font-size: 13px;
    color: var(--text2, #4b5563);
    padding: 0 4px 0 0;
}
.nq-price-wrap .nq-curr-sym {
    padding: 0 8px;
    background: #f7f9ff;
    border-right: 1px solid var(--border, #e5e7eb);
    height: 34px;
    display: flex;
    align-items: center;
    color: var(--text3, #9ca3af);
}

/* ── New Customer Modal ──────────────────────────────────── */
.nq-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}
.nq-modal-box {
    background: #fff;
    border-radius: 16px;
    padding: 28px 28px 24px;
    width: 100%;
    max-width: 400px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
}
.nq-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}
.nq-modal-title {
    font-size: 16px;
    font-weight: 700;
    color: #1f2937;
    margin: 0;
}
.nq-modal-close {
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
    color: #9ca3af;
    display: flex;
}
.nq-modal-close svg {
    width: 18px;
    height: 18px;
    stroke: currentColor;
}
.nq-modal-body {
    margin-bottom: 20px;
}
.nq-modal-actions {
    display: flex;
    gap: 8px;
    justify-content: flex-end;
}

.vh-a1 {
    animation: fadeUp 0.35s ease both;
}
.vh-a2 {
    animation: fadeUp 0.35s 0.07s ease both;
}
@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
