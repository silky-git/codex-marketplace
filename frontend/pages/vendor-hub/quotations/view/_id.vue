<template>
    <div>
        <!-- Loading state -->
        <div v-if="loading" class="qd-loading">
            <div class="qd-spinner"></div>
            <span>{{ $t('hub.loadingQuotation') }}</span>
        </div>

        <!-- Not found / error -->
        <div v-else-if="fetchError || !quotation" class="qd-not-found">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2">
                <path
                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                />
                <path d="M14 2v6h6" />
                <path d="M8 13h8" />
                <path d="M8 17h6" />
            </svg>
            <p>{{ fetchError || $t('hub.quotationNotFound') }}</p>
            <nuxt-link
                :to="localePath('/vendor-hub/quotations')"
                class="btn pri"
            >
                {{ $t('hub.backToQuotations') }}
            </nuxt-link>
        </div>

        <!-- Quotation detail -->
        <div v-else class="qd-root">
            <div class="vh-grad-bar vh-a1"></div>

            <!-- Two-column layout -->
            <div class="qd-layout vh-a2">
                <!-- LEFT SIDEBAR: Workflow -->
                <div class="qd-sidebar">
                    <!-- Title -->
                    <div class="qd-head">
                        <nuxt-link
                            :to="localePath('/vendor-hub/quotations')"
                            class="qd-back"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <path d="M19 12H5" />
                                <path d="M12 19l-7-7 7-7" />
                            </svg>
                        </nuxt-link>
                        <div>
                            <div class="qd-title-row">
                                <h1 class="qd-title">
                                    {{ $t('hub.quotationTitle') }}:
                                    {{
                                        quotation.document_number ||
                                            '#' + quotation.id
                                    }}
                                </h1>
                                <span
                                    class="qd-status-badge"
                                    :class="statusBadgeClass"
                                    >{{ statusLabel }}</span
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Draft warning -->
                    <div v-if="isDraft" class="qd-draft-warn">
                        {{ $t('hub.quotationDraftWarning') }}
                    </div>

                    <!-- Approved banner -->
                    <div
                        v-if="computedStatus === 'approved'"
                        class="qd-approved-banner"
                    >
                        {{ $t('hub.quotationApprovedBanner') }}
                    </div>

                    <!-- Step: Create -->
                    <div class="qd-step">
                        <div class="qd-step-hd" @click="toggleStep('create')">
                            <div class="qd-step-title">
                                {{ $t('hub.quotationStepCreate') }}
                            </div>
                            <svg
                                class="qd-step-chevron"
                                :class="{ open: openSteps.create }"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.create" class="qd-step-body">
                            <p class="qd-step-info">
                                <strong>{{
                                    quotation.contact_name ||
                                        quotation.vendor_name ||
                                        '—'
                                }}</strong>
                                {{ $t('hub.quotationCreatedOn') }}
                                <strong>{{
                                    formatDate(
                                        quotation.issued_at ||
                                            quotation.created_at
                                    )
                                }}</strong>
                            </p>
                            <nuxt-link
                                :to="
                                    localePath(
                                        '/vendor-hub/quotations/edit/' +
                                            $route.params.id
                                    )
                                "
                                class="qd-link-btn"
                            >
                                {{ $t('hub.edit') }}
                            </nuxt-link>
                        </div>
                    </div>

                    <!-- Step: Send -->
                    <div class="qd-step">
                        <div class="qd-step-hd" @click="toggleStep('send')">
                            <div class="qd-step-title">
                                {{ $t('hub.quotationStepSend') }}
                            </div>
                            <svg
                                class="qd-step-chevron"
                                :class="{ open: openSteps.send }"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.send" class="qd-step-body">
                            <div class="qd-step-status">
                                {{ $t('hub.quotationStepStatus') }}:
                                <span>{{ quotation.sent_status || '—' }}</span>
                            </div>
                            <div class="qd-step-btns">
                                <button
                                    v-if="computedStatus === 'sent'"
                                    class="qd-btn-ghost"
                                    type="button"
                                    disabled
                                >
                                    ✔ {{ $t('hub.quotationSentBtn') }}
                                </button>
                                <button
                                    v-else
                                    class="qd-btn-ghost"
                                    type="button"
                                    :disabled="markingSend"
                                    @click="doMarkSend"
                                >
                                    <span v-if="markingSend">⏳</span>
                                    {{
                                        markingSend
                                            ? $t('hub.quotationMarkingSent')
                                            : $t('hub.quotationMarkSent')
                                    }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step: Confirm -->
                    <div class="qd-step">
                        <div class="qd-step-hd" @click="toggleStep('confirm')">
                            <div class="qd-step-title">
                                {{ $t('hub.quotationStepConfirm') }}
                            </div>
                            <svg
                                class="qd-step-chevron"
                                :class="{ open: openSteps.confirm }"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.confirm" class="qd-step-body">
                            <div class="qd-step-status">
                                {{ $t('hub.quotationStepStatus') }}:
                                <span>{{
                                    $t('hub.quotationAwaitingAction')
                                }}</span>
                            </div>
                            <div class="qd-step-btns">
                                <button
                                    v-if="computedStatus === 'approved'"
                                    class="qd-btn-approve"
                                    type="button"
                                    disabled
                                >
                                    ✔ {{ $t('hub.quotationApprovedBtn') }}
                                </button>
                                <button
                                    v-else
                                    class="qd-btn-approve"
                                    type="button"
                                    :disabled="markingApproved"
                                    @click="doMarkApproved"
                                >
                                    <span v-if="markingApproved">⏳</span>
                                    {{
                                        markingApproved
                                            ? $t('hub.quotationMarkingApproved')
                                            : $t('hub.quotationMarkApproved')
                                    }}
                                </button>
                                <button
                                    v-if="computedStatus === 'rejected'"
                                    class="qd-btn-refuse"
                                    type="button"
                                    disabled
                                >
                                    ✕ {{ $t('hub.quotationRefusedBtn') }}
                                </button>
                                <button
                                    v-else
                                    class="qd-btn-refuse"
                                    type="button"
                                    :disabled="markingRefused"
                                    @click="doMarkRefused"
                                >
                                    <span v-if="markingRefused">⏳</span>
                                    {{
                                        markingRefused
                                            ? $t('hub.quotationMarkingRefused')
                                            : $t('hub.quotationMarkRefused')
                                    }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step: Convert -->
                    <div class="qd-step">
                        <div class="qd-step-hd" @click="toggleStep('convert')">
                            <div class="qd-step-title">
                                {{ $t('hub.quotationStepConvert') }}
                            </div>
                            <svg
                                class="qd-step-chevron"
                                :class="{ open: openSteps.convert }"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.convert" class="qd-step-body">
                            <div class="qd-step-status">
                                {{ $t('hub.quotationStepStatus') }}:
                                <span>{{
                                    quotation.invoice_status || '—'
                                }}</span>
                            </div>
                            <div class="qd-step-btns">
                                <nuxt-link
                                    v-if="createdInvoiceId"
                                    :to="
                                        localePath(
                                            `/vendor-hub/invoices/view/${createdInvoiceId}`
                                        )
                                    "
                                    class="qd-btn-primary"
                                >
                                    {{ $t('hub.quotationViewInvoice') }}
                                </nuxt-link>
                                <button
                                    v-else
                                    class="qd-btn-primary"
                                    type="button"
                                    :disabled="converting"
                                    @click="doConvertToInvoice"
                                >
                                    <span v-if="converting">⏳</span>
                                    {{
                                        converting
                                            ? $t('hub.quotationConverting')
                                            : $t(
                                                  'hub.quotationConvertToInvoice'
                                              )
                                    }}
                                </button>
                                <nuxt-link
                                    v-if="createdSalesOrderId"
                                    :to="
                                        localePath(
                                            `/vendor-hub/sales-orders/view/${createdSalesOrderId}`
                                        )
                                    "
                                    class="qd-btn-ghost"
                                >
                                    {{ $t('hub.quotationViewSalesOrder') }}
                                </nuxt-link>
                                <button
                                    v-else
                                    class="qd-btn-ghost"
                                    type="button"
                                    :disabled="convertingToSalesOrder"
                                    @click="doConvertToSalesOrder"
                                >
                                    <span v-if="convertingToSalesOrder"
                                        >⏳</span
                                    >
                                    {{
                                        convertingToSalesOrder
                                            ? $t('hub.quotationConverting')
                                            : $t(
                                                  'hub.quotationConvertToSalesOrder'
                                              )
                                    }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Action buttons -->
                    <div class="qd-sidebar-actions">
                        <nuxt-link
                            :to="localePath('/vendor-hub/quotations/new')"
                            class="btn pri qd-new-btn"
                        >
                            {{ $t('hub.newQuotation') }}
                        </nuxt-link>
                        <nuxt-link
                            :to="
                                localePath(
                                    '/vendor-hub/quotations/edit/' +
                                        $route.params.id
                                )
                            "
                            class="btn ghost"
                        >
                            {{ $t('hub.edit') }}
                        </nuxt-link>
                        <div class="qd-more-wrap">
                            <button
                                class="qd-more-btn"
                                type="button"
                                @click="showMore = !showMore"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="2"
                                >
                                    <circle cx="5" cy="12" r="1.5" />
                                    <circle cx="12" cy="12" r="1.5" />
                                    <circle cx="19" cy="12" r="1.5" />
                                </svg>
                            </button>
                            <div v-if="showMore" class="qd-more-menu">
                                <button type="button" @click="doDuplicate">
                                    {{ $t('hub.duplicate') }}
                                </button>
                                <button
                                    type="button"
                                    :disabled="printing"
                                    @click="doPrint"
                                >
                                    <span v-if="printing">⏳</span>
                                    {{
                                        printing
                                            ? $t('hub.printing')
                                            : $t('hub.print')
                                    }}
                                </button>
                                <button
                                    type="button"
                                    :disabled="pdfGenerating"
                                    @click="doDownloadPdf"
                                >
                                    <span v-if="pdfGenerating">⏳</span>
                                    {{
                                        pdfGenerating
                                            ? $t('hub.pdfGenerating')
                                            : $t('hub.downloadPdf')
                                    }}
                                </button>
                                <div class="menu-div"></div>
                                <button
                                    type="button"
                                    class="danger"
                                    @click="
                                        confirmDelete = true;
                                        showMore = false;
                                    "
                                >
                                    {{ $t('hub.delete') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Document Preview -->
                <div class="qd-doc-wrap">
                    <div ref="quotationDoc" class="qd-document">
                        <!-- Company header -->
                        <div class="qd-doc-header">
                            <div class="qd-doc-company">
                                <div class="qd-doc-co-name">
                                    {{ companyName || $t('hub.companyName') }}
                                </div>
                                <div class="qd-doc-co-addr">
                                    {{ $t('hub.companyAddress') }}
                                </div>
                                <div class="qd-doc-co-addr">
                                    {{ $t('hub.companyCountry') }}
                                </div>
                                <div class="qd-doc-co-vat">
                                    {{ $t('hub.vatNumber') }}:
                                    {{ $t('hub.companyVat') }}
                                </div>
                            </div>
                            <div class="qd-doc-logo-box">
                                <img
                                    v-if="companyLogo"
                                    :src="companyLogo"
                                    :alt="companyName"
                                    class="qd-doc-logo-img"
                                />
                                <div v-else class="qd-doc-logo-inner">
                                    <span class="qd-logo-initials">{{
                                        companyInitials
                                    }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="qd-doc-title-bar">
                            {{ $t('hub.quotationTitle') }}
                        </div>

                        <!-- Billing info -->
                        <div class="qd-doc-billing">
                            <div class="qd-doc-billing-left">
                                <div class="qd-doc-billing-label">
                                    {{ $t('hub.billTo') }}
                                </div>
                                <div class="qd-doc-billing-sublabel">
                                    {{ $t('hub.billToAr') }}
                                </div>
                                <div class="qd-doc-billing-val">
                                    {{
                                        quotation.contact_name ||
                                            quotation.vendor_name ||
                                            quotation.customer_name ||
                                            'N/A'
                                    }}
                                </div>
                                <div
                                    v-if="quotation.contact_email"
                                    class="qd-doc-billing-email"
                                >
                                    {{ quotation.contact_email }}
                                </div>
                            </div>
                            <div class="qd-doc-billing-right">
                                <div class="qd-doc-meta-row">
                                    <span class="qd-doc-meta-label">
                                        {{ $t('hub.quotationNumber') }}<br />
                                        <span class="qd-doc-meta-ar">{{
                                            $t('hub.quotationNumberAr')
                                        }}</span>
                                    </span>
                                    <span class="qd-doc-meta-val">{{
                                        quotation.document_number ||
                                            '#' + quotation.id
                                    }}</span>
                                </div>
                                <div class="qd-doc-meta-row">
                                    <span class="qd-doc-meta-label">
                                        {{ $t('hub.quotationDate') }}<br />
                                        <span class="qd-doc-meta-ar">{{
                                            $t('hub.quotationDateAr')
                                        }}</span>
                                    </span>
                                    <span class="qd-doc-meta-val">{{
                                        formatDate(
                                            quotation.issued_at ||
                                                quotation.created_at
                                        )
                                    }}</span>
                                </div>
                                <div class="qd-doc-meta-row">
                                    <span class="qd-doc-meta-label"
                                        >{{ $t('hub.quotationDueOn') }}:</span
                                    >
                                    <span class="qd-doc-meta-val">{{
                                        quotation.due_at
                                            ? formatDate(quotation.due_at)
                                            : '—'
                                    }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Items Table -->
                        <div class="qd-items-wrap">
                            <table class="qd-items-table">
                                <thead>
                                    <tr>
                                        <th class="qd-th-num">#</th>
                                        <th>
                                            {{ $t('hub.quotationItemName')
                                            }}<br /><span class="qd-th-ar"
                                                >الصنف</span
                                            >
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemQty')
                                            }}<br /><span class="qd-th-ar"
                                                >الكمية</span
                                            >
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemPrice')
                                            }}<br /><span class="qd-th-ar"
                                                >السعر</span
                                            >
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemTotal')
                                            }}<br /><span class="qd-th-ar"
                                                >المبلغ</span
                                            >
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(item, idx) in items"
                                        :key="item.id || idx"
                                    >
                                        <td class="qd-td-center">
                                            {{ idx + 1 }}
                                        </td>
                                        <td>
                                            <div>{{ itemName(item) }}</div>
                                            <div
                                                v-if="item.description"
                                                class="qd-item-desc"
                                            >
                                                {{ item.description }}
                                            </div>
                                        </td>
                                        <td class="qd-td-center">
                                            {{ item.quantity || item.qty || 1 }}
                                        </td>
                                        <td class="mono">
                                            <CurrencySymbol />{{
                                                formatMoney(
                                                    item.unit_price ||
                                                        item.price ||
                                                        0
                                                )
                                            }}
                                        </td>
                                        <td class="mono">
                                            <CurrencySymbol />{{
                                                formatMoney(
                                                    item.total ||
                                                        (item.quantity || 1) *
                                                            (item.unit_price ||
                                                                item.price ||
                                                                0)
                                                )
                                            }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Totals -->
                        <div class="qd-totals">
                            <div
                                v-for="row in totalRows"
                                :key="row.code"
                                class="qd-total-row"
                                :class="{ 'qd-total-highlighted': row.isGrand }"
                            >
                                <div class="qd-total-label">
                                    {{ row.label }}
                                </div>
                                <div class="qd-total-val mono">
                                    <CurrencySymbol />{{
                                        formatMoney(row.amount)
                                    }}
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div v-if="quotation.notes" class="qd-doc-notes">
                            <div class="qd-doc-notes-label">
                                {{ $t('hub.quotationNotes') }}
                            </div>
                            <div class="qd-doc-notes-text">
                                {{ quotation.notes }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Modal -->
            <div
                v-if="confirmDelete"
                class="modal-backdrop"
                @click.self="confirmDelete = false"
            >
                <div class="modal-box">
                    <div class="modal-icon-wrap">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke-width="1.5"
                            class="modal-icon"
                        >
                            <circle cx="12" cy="12" r="9" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                    </div>
                    <h3 class="modal-title">
                        {{ $t('hub.quotationDeleteTitle') }}
                    </h3>
                    <p class="modal-sub">
                        {{ $t('hub.quotationDeleteBody') }}
                        <strong>{{
                            quotation.document_number || '#' + quotation.id
                        }}</strong
                        >.
                    </p>
                    <div class="modal-actions">
                        <button
                            class="btn-delete"
                            type="button"
                            @click="doDelete"
                        >
                            {{ $t('hub.quotationDeleteConfirm') }}
                        </button>
                        <button
                            class="btn-cancel"
                            type="button"
                            @click="confirmDelete = false"
                        >
                            {{ $t('hub.cancel') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorHubQuotationView',
    layout: 'vendor-hub',
    components: { CurrencySymbol },

    data() {
        return {
            loading: true,
            fetchError: null,
            quotation: null,
            showMore: false,
            confirmDelete: false,
            converting: false,
            convertingToSalesOrder: false,
            markingApproved: false,
            markingRefused: false,
            markingSend: false,
            pdfGenerating: false,
            printing: false,
            createdInvoiceId: null,
            createdSalesOrderId: null,
            companyLogo: '',
            companyName: '',
            openSteps: {
                create: true,
                send: true,
                confirm: true,
                convert: true
            }
        };
    },

    computed: {
        isDraft() {
            return (this.quotation?.status || '').toLowerCase() === 'draft';
        },
        isExpired() {
            return (
                this.quotation?.due_at &&
                new Date(this.quotation.due_at) < new Date()
            );
        },
        computedStatus() {
            if (this.isExpired) return 'expired';
            return (this.quotation?.status || 'pending').toLowerCase();
        },
        statusLabel() {
            const map = {
                draft: this.$t('hub.quotationStatusDraft'),
                pending: this.$t('hub.quotationStatusPending'),
                sent: this.$t('hub.quotationStatusSent'),
                approved: this.$t('hub.quotationStatusApproved'),
                accepted: this.$t('hub.quotationStatusAccepted'),
                expired: this.$t('hub.quotationStatusExpired'),
                rejected: this.$t('hub.quotationStatusRejected'),
                refused: this.$t('hub.quotationStatusRejected')
            };
            return (
                map[this.computedStatus] ||
                this.quotation?.status ||
                this.computedStatus
            );
        },
        companyInitials() {
            const name = this.companyName || '';
            return name
                .split(/\s+/)
                .filter(Boolean)
                .slice(0, 2)
                .map(w => w[0].toUpperCase())
                .join('');
        },
        statusBadgeClass() {
            const map = {
                draft: 'st-draft',
                pending: 'st-draft',
                sent: 'st-sent',
                approved: 'st-approved',
                accepted: 'st-approved',
                expired: 'st-expired',
                rejected: 'st-refused',
                refused: 'st-refused'
            };
            return map[this.computedStatus] || 'st-draft';
        },
        items() {
            return Array.isArray(this.quotation?.items)
                ? this.quotation.items
                : [];
        },
        subtotal() {
            const apiVal = (this.quotation?.totals || []).find(
                e => e.code === 'sub_total'
            );
            if (apiVal) return Number(apiVal.amount);
            return this.items.reduce((s, item) => {
                return (
                    s +
                    Number(
                        item.total ||
                            (item.quantity || 1) *
                                (item.unit_price || item.price || 0)
                    )
                );
            }, 0);
        },
        discountAmt() {
            if (!this.quotation) return 0;
            const d = Number(this.quotation.discount || 0);
            return this.quotation.discount_type === '%'
                ? (this.subtotal * d) / 100
                : d;
        },
        afterDiscount() {
            return this.subtotal - this.discountAmt;
        },
        vatAmt() {
            const apiVat = (this.quotation?.totals || []).find(
                e => e.code === 'tax' || e.code === 'vat'
            );
            if (apiVat) return Number(apiVat.amount);
            return (
                (this.afterDiscount * Number(this.quotation?.vat || 0)) / 100
            );
        },
        afterVat() {
            const apiTotal = (this.quotation?.totals || []).find(
                e => e.code === 'total' || e.code === 'grand_total'
            );
            if (apiTotal) return Number(apiTotal.amount);
            return this.afterDiscount + this.vatAmt;
        },
        totalRows() {
            const labelMap = {
                sub_total: this.$t('hub.quotationSubtotal'),
                tax: this.$t('hub.vat'),
                vat: this.$t('hub.vat'),
                discount: this.$t('hub.quotationDiscount'),
                total: this.$t('hub.dueAmount'),
                grand_total: this.$t('hub.dueAmount')
            };
            const apiTotals = this.quotation?.totals || [];
            if (apiTotals.length) {
                return apiTotals.map(row => ({
                    code: row.code,
                    label: labelMap[row.code] || row.name,
                    amount: row.amount,
                    isGrand: row.code === 'total' || row.code === 'grand_total'
                }));
            }
            const rows = [
                {
                    code: 'sub_total',
                    label: this.$t('hub.quotationSubtotal'),
                    amount: this.subtotal,
                    isGrand: false
                }
            ];
            if (this.discountAmt > 0) {
                rows.push({
                    code: 'discount',
                    label: this.$t('hub.quotationDiscount'),
                    amount: this.discountAmt,
                    isGrand: false
                });
            }
            if (this.vatAmt > 0) {
                rows.push({
                    code: 'vat',
                    label: this.$t('hub.vat'),
                    amount: this.vatAmt,
                    isGrand: false
                });
            }
            rows.push({
                code: 'total',
                label: this.$t('hub.dueAmount'),
                amount: this.afterVat,
                isGrand: true
            });
            return rows;
        }
    },

    async mounted() {
        if (process.client) {
            this.companyLogo = localStorage.getItem('imgUrlCompany') || '';
            this.companyName = localStorage.getItem('CompanyName') || '';
        }
        const id = this.$route.params.id;
        if (!id) {
            this.fetchError = this.$t('hub.quotationNotFound');
            this.loading = false;
            return;
        }

        const list = this.$store.state.vendorQuotations?.quotationsList;
        if (list && list.length) {
            const found = list.find(q => String(q.id) === String(id));
            if (found) {
                this.quotation = { ...found }; // clone — avoid direct Vuex state mutation
                this.loading = false;
                return;
            }
        }

        try {
            const resp = await this.$store.dispatch(
                'vendorQuotations/fetchQuotation',
                { quotationId: id }
            );
            this.quotation =
                resp.data?.data?.data || resp.data?.data || resp.data || null;
        } catch (err) {
            this.fetchError =
                err.response?.data?.message ||
                err.message ||
                this.$t('hub.quotationNotFound');
        } finally {
            this.loading = false;
        }
    },

    methods: {
        toggleStep(key) {
            this.$set(this.openSteps, key, !this.openSteps[key]);
        },
        formatDate(dateStr) {
            if (!dateStr) return '—';
            try {
                return new Intl.DateTimeFormat(
                    this.$i18n.locale === 'ar' ? 'ar-SA' : 'en-US',
                    { year: 'numeric', month: 'short', day: 'numeric' }
                ).format(new Date(dateStr));
            } catch {
                return dateStr;
            }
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
        itemName(item) {
            const name = item.name || item.product_name || item.item_name || '';
            if (typeof name === 'object') {
                return (
                    name[this.$i18n.locale === 'ar' ? 'ar-SA' : 'en-GB'] ||
                    name['en-GB'] ||
                    Object.values(name)[0] ||
                    '—'
                );
            }
            return name || '—';
        },
        vatForItem(item) {
            const qty = Number(item.quantity || item.qty || 1);
            const price = Number(item.unit_price || item.price || 0);
            return (
                (qty * price * Number(item.vat_rate || item.vatRate || 15)) /
                100
            );
        },
        amountForItem(item) {
            const qty = Number(item.quantity || item.qty || 1);
            const price = Number(item.unit_price || item.price || 0);
            return (
                qty *
                price *
                (1 + Number(item.vat_rate || item.vatRate || 15) / 100)
            );
        },
        async doConvertToInvoice() {
            const id = this.$route.params.id;
            this.converting = true;
            try {
                const resp = await this.$store.dispatch(
                    'vendorQuotations/convertToInvoice',
                    { quotationId: id }
                );
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2500
                });
                this.$vToastify.success(
                    this.$t('hub.quotationConvertedSuccess')
                );
                const invoiceId =
                    resp?.data?.data?.id ||
                    resp?.data?.data?.invoice?.id ||
                    resp?.data?.id ||
                    null;
                this.createdInvoiceId = invoiceId;
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.quotationConvertError');
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(msg);
            } finally {
                this.converting = false;
            }
        },

        async doConvertToSalesOrder() {
            const id = this.$route.params.id;
            this.convertingToSalesOrder = true;
            try {
                const resp = await this.$store.dispatch(
                    'vendorQuotations/convertToSalesOrder',
                    { quotationId: id }
                );
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2500
                });
                this.$vToastify.success(
                    this.$t('hub.quotationConvertedToSalesOrderSuccess')
                );
                const salesOrderId =
                    resp?.data?.data?.id ||
                    resp?.data?.data?.sales_order?.id ||
                    resp?.data?.id ||
                    null;
                this.createdSalesOrderId = salesOrderId;
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.quotationConvertToSalesOrderError');
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(msg);
            } finally {
                this.convertingToSalesOrder = false;
            }
        },

        async doMarkApproved() {
            this.markingApproved = true;
            try {
                await this.$store.dispatch('vendorQuotations/markApproved', {
                    quotationId: this.$route.params.id
                });
                this.quotation = { ...this.quotation, status: 'approved' };
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2500
                });
                this.$vToastify.success(
                    this.$t('hub.quotationApprovedSuccess')
                );
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.quotationApprovedError');
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(msg);
            } finally {
                this.markingApproved = false;
            }
        },
        async doMarkRefused() {
            this.markingRefused = true;
            try {
                await this.$store.dispatch('vendorQuotations/markRefused', {
                    quotationId: this.$route.params.id
                });
                this.quotation = { ...this.quotation, status: 'rejected' };
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2500
                });
                this.$vToastify.success(this.$t('hub.quotationRefusedSuccess'));
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.quotationRefusedError');
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(msg);
            } finally {
                this.markingRefused = false;
            }
        },

        async doMarkSend() {
            this.markingSend = true;
            try {
                await this.$store.dispatch('vendorQuotations/markSend', {
                    quotationId: this.$route.params.id
                });
                this.quotation = { ...this.quotation, status: 'sent' };
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2500
                });
                this.$vToastify.success(this.$t('hub.quotationSentSuccess'));
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.quotationSentError');
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(msg);
            } finally {
                this.markingSend = false;
            }
        },

        doDuplicate() {
            if (!this.quotation) return;
            this.$store.commit(
                'vendorQuotations/setDuplicateData',
                this.quotation
            );
            this.showMore = false;
            this.$router.push(this.localePath('/vendor-hub/quotations/new'));
        },

        async doPrint() {
            if (this.printing) return;
            if (process.server) return;
            this.printing = true;
            this.showMore = false;
            try {
                // Let the dropdown close and the DOM settle before printing
                await this.$nextTick();
                await new Promise(resolve => setTimeout(resolve, 150));
                window.print();
            } catch (err) {
                // eslint-disable-next-line no-console
                console.error('[Print] failed:', err);
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(this.$t('hub.printError'));
            } finally {
                this.printing = false;
            }
        },

        async doDownloadPdf() {
            if (this.pdfGenerating) return;
            this.pdfGenerating = true;
            this.showMore = false;
            try {
                const { generateQuotationPdf } = await import(
                    '~/utilities/quotationPdf.js'
                );
                const filename = `Quotation-${this.quotation.document_number ||
                    this.quotation.id}.pdf`;
                await generateQuotationPdf({
                    element: this.$refs.quotationDoc,
                    filename
                });
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2500
                });
                this.$vToastify.success(this.$t('hub.pdfSuccess'));
            } catch (err) {
                // eslint-disable-next-line no-console
                console.error('[PDF] generation failed:', err);
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(this.$t('hub.pdfError'));
            } finally {
                this.pdfGenerating = false;
            }
        },

        async doDelete() {
            const id = this.$route.params.id;
            this.confirmDelete = false;
            try {
                await this.$store.dispatch('vendorQuotations/deleteQuotation', {
                    quotationId: id
                });
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2000
                });
                this.$vToastify.success(this.$t('hub.quotationDeletedSuccess'));
                this.$router.push(this.localePath('/vendor-hub/quotations'));
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.quotationDeleteError');
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(msg);
            }
        }
    }
};
</script>

<style scoped>
.qd-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 300px;
    gap: 16px;
    color: var(--text3, #9ca3af);
    font-size: 14px;
}
.qd-spinner {
    width: 32px;
    height: 32px;
    border: 3px solid var(--border, #e5e7eb);
    border-top-color: #134f88;
    border-radius: 50%;
    animation: qdSpin 0.75s linear infinite;
}
@keyframes qdSpin {
    to {
        transform: rotate(360deg);
    }
}

.qd-not-found {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 300px;
    gap: 16px;
    text-align: center;
    color: var(--text3, #9ca3af);
    padding: 40px 24px;
}
.qd-not-found svg {
    width: 60px;
    height: 60px;
    stroke: var(--text3, #9ca3af);
}

.qd-root {
    display: flex;
    flex-direction: column;
}
.qd-layout {
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: 20px;
    align-items: start;
    padding: 0 20px 32px;
}
@media (max-width: 960px) {
    .qd-layout {
        grid-template-columns: 1fr;
    }
}

/* Sidebar */
.qd-sidebar {
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19, 79, 136, 0.07);
    /* overflow: hidden removed — it clips the absolutely-positioned dropdown menu */
    overflow: visible;
    position: sticky;
    top: 20px;
}
.qd-head {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 20px 20px 16px;
}
.qd-back {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: var(--bg, #f5f7ff);
    border: 1.5px solid var(--border, #e5e7eb);
    flex-shrink: 0;
    margin-top: 2px;
    transition: all 0.15s;
    text-decoration: none;
}
.qd-back:hover {
    border-color: #134f88;
    background: #fff;
}
.qd-back svg {
    width: 14px;
    height: 14px;
    stroke: #134f88;
}
.qd-title-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.qd-title {
    font-size: 15px;
    font-weight: 700;
    color: #134f88;
    margin: 0;
}
.qd-status-badge {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}
.st-draft {
    background: #eaf7f8;
    color: #49b8bf;
}
.st-sent {
    background: #ebeeff;
    color: #134f88;
}
.st-approved {
    background: #edfaf5;
    color: #0db889;
}
.st-expired {
    background: #fff0f1;
    color: #cf1020;
}
.st-refused {
    background: #fff7ed;
    color: #c2410c;
}

.qd-draft-warn {
    margin: 0 16px 4px;
    padding: 12px 14px;
    background: #fff0f1;
    border: 1px solid rgba(207, 16, 32, 0.2);
    border-radius: 10px;
    font-size: 12px;
    color: #cf1020;
    line-height: 1.5;
}
.qd-approved-banner {
    margin: 0 16px 4px;
    padding: 12px 14px;
    background: #edfaf5;
    border: 1px solid rgba(11, 169, 106, 0.2);
    border-radius: 10px;
    font-size: 12px;
    color: #0aa96a;
    line-height: 1.5;
}

.qd-step {
    border-top: 1px solid var(--border, #e5e7eb);
}
.qd-step-hd {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    cursor: pointer;
    user-select: none;
    transition: background 0.12s;
}
.qd-step-hd:hover {
    background: var(--bg, #f5f7ff);
}
.qd-step-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text1, #1a202c);
}
.qd-step-chevron {
    width: 16px;
    height: 16px;
    stroke: var(--text3, #9ca3af);
    transition: transform 0.2s;
    transform: rotate(180deg);
}
.qd-step-chevron.open {
    transform: rotate(0deg);
}
.qd-step-body {
    padding: 4px 20px 18px;
}
.qd-step-info {
    font-size: 12.5px;
    color: var(--text2, #4b5563);
    line-height: 1.6;
    margin-bottom: 8px;
}
.qd-step-status {
    font-size: 12px;
    color: var(--text2, #4b5563);
    margin-bottom: 12px;
}
.qd-step-status span {
    font-weight: 600;
    color: var(--text1, #1a202c);
}
.qd-link-btn {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 12.5px;
    color: #134f88;
    padding: 0;
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 2px;
    display: inline-block;
}
.qd-step-btns {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.qd-btn-primary {
    padding: 8px 16px;
    border-radius: 9px;
    background: linear-gradient(135deg, #134f88, #1a6bad);
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}
.qd-btn-ghost {
    padding: 8px 14px;
    border-radius: 9px;
    background: var(--bg, #f5f7ff);
    color: var(--text1, #1a202c);
    border: 1.5px solid var(--border, #e5e7eb);
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}
.qd-btn-approve {
    padding: 8px 14px;
    border-radius: 9px;
    background: #0aa96a;
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
}
.qd-btn-refuse {
    padding: 8px 14px;
    border-radius: 9px;
    background: #cf1020;
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
}

.qd-sidebar-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 16px 20px;
    border-top: 1px solid var(--border, #e5e7eb);
    flex-wrap: wrap;
}
.qd-new-btn {
    flex: 1;
    justify-content: center;
    text-align: center;
}
.qd-more-wrap {
    position: relative;
}
.qd-more-btn {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: var(--bg, #f5f7ff);
    border: 1.5px solid var(--border, #e5e7eb);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}
.qd-more-btn svg {
    width: 18px;
    height: 18px;
    stroke: var(--text2, #4b5563);
}
.qd-more-menu {
    position: absolute;
    right: 0;
    bottom: calc(100% + 6px);
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 11px;
    box-shadow: 0 8px 24px rgba(19, 79, 136, 0.12);
    z-index: 100;
    min-width: 160px;
    overflow: hidden;
}
.qd-more-menu button {
    display: block;
    width: 100%;
    padding: 10px 15px;
    font-size: 13px;
    color: var(--text1, #1a202c);
    background: none;
    border: none;
    cursor: pointer;
    text-align: start;
}
.qd-more-menu button:hover {
    background: var(--bg, #f5f7ff);
}
.qd-more-menu button.danger {
    color: #cf1020;
}
.menu-div {
    height: 1px;
    background: var(--border, #e5e7eb);
    margin: 4px 0;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    text-decoration: none;
    transition: opacity 0.15s;
}
.btn.pri {
    background: linear-gradient(135deg, #134f88, #1a6bad);
    color: #fff;
}
.btn.ghost {
    background: var(--bg, #f5f7ff);
    color: var(--text1, #1a202c);
    border: 1.5px solid var(--border, #e5e7eb);
}
.btn:hover {
    opacity: 0.88;
}

/* Document */
.qd-doc-wrap {
    overflow-x: auto;
}
.qd-document {
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19, 79, 136, 0.07);
    min-width: 520px;
    overflow: hidden;
}

.qd-doc-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 28px 32px 20px;
    gap: 20px;
    border-bottom: 1px solid var(--border, #e5e7eb);
}
.qd-doc-company {
    flex: 1;
}
.qd-doc-co-name {
    font-size: 15px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    margin-bottom: 4px;
}
.qd-doc-co-addr {
    font-size: 12px;
    color: var(--text2, #4b5563);
    line-height: 1.6;
}
.qd-doc-co-vat {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    margin-top: 6px;
}
.qd-doc-logo-box {
    flex-shrink: 0;
}
.qd-doc-logo-img {
    width: 110px;
    height: 110px;
    border-radius: 10px;
    border: 1.5px solid var(--border, #e5e7eb);
    object-fit: contain;
    background: #f9faff;
    display: block;
}
.qd-doc-logo-inner {
    width: 110px;
    height: 110px;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #e8f0fb, #c7d2fe);
}
.qd-logo-initials {
    font-size: 32px;
    font-weight: 700;
    color: #134f88;
    letter-spacing: 0.04em;
    line-height: 1;
    user-select: none;
}

.qd-doc-title-bar {
    text-align: center;
    padding: 14px;
    font-size: 16px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    border-bottom: 1px solid var(--border, #e5e7eb);
}

.qd-doc-billing {
    display: flex;
    gap: 24px;
    padding: 20px 32px;
    border-bottom: 1px solid var(--border, #e5e7eb);
    flex-wrap: wrap;
}
.qd-doc-billing-left {
    flex: 1;
    min-width: 180px;
}
.qd-doc-billing-right {
    flex: 1;
    min-width: 200px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.qd-doc-billing-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    margin-bottom: 2px;
}
.qd-doc-billing-sublabel {
    font-size: 10px;
    color: var(--text3, #9ca3af);
    margin-bottom: 6px;
}
.qd-doc-billing-val {
    font-size: 13px;
    color: var(--text1, #1a202c);
}
.qd-doc-billing-email {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    margin-top: 2px;
}
.qd-item-desc {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    margin-top: 2px;
}
.qd-doc-meta-row {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    padding: 5px 0;
    border-bottom: 1px solid #f2f4fc;
    font-size: 12px;
}
.qd-doc-meta-label {
    color: var(--text2, #4b5563);
    line-height: 1.4;
}
.qd-doc-meta-ar {
    font-size: 10px;
    color: var(--text3, #9ca3af);
    direction: rtl;
    display: block;
}
.qd-doc-meta-val {
    font-family: var(--font-mono, monospace);
    font-weight: 600;
    color: var(--text1, #1a202c);
    white-space: nowrap;
}

.qd-items-wrap {
    overflow-x: auto;
}
.qd-items-table {
    width: 100%;
    border-collapse: collapse;
}
.qd-items-table thead tr {
    background: #2d3748;
}
.qd-items-table th {
    padding: 11px 14px;
    font-size: 11px;
    font-weight: 700;
    color: #fff;
    text-align: start;
    line-height: 1.3;
    white-space: nowrap;
}
.qd-th-num {
    width: 36px;
    text-align: center;
}
.qd-th-ar {
    font-size: 9px;
    font-weight: 400;
    opacity: 0.75;
    display: block;
    direction: rtl;
}
.qd-items-table td {
    padding: 12px 14px;
    border-bottom: 1px solid #f2f4fc;
    font-size: 13px;
    vertical-align: middle;
    color: var(--text1, #1a202c);
}
.qd-items-table tr:last-child td {
    border: none;
}
.qd-td-center {
    text-align: center;
}
.mono {
    font-family: var(--font-mono, monospace);
}

.qd-totals {
    padding: 16px 32px;
    border-top: 1px solid var(--border, #e5e7eb);
    display: flex;
    flex-direction: column;
}
.qd-total-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #f2f4fc;
    gap: 20px;
}
.qd-total-row:last-child {
    border: none;
}
.qd-total-label {
    font-size: 12px;
    color: var(--text2, #4b5563);
    line-height: 1.4;
}
.qd-total-label-ar {
    font-size: 9px;
    color: var(--text3, #9ca3af);
    display: block;
    direction: rtl;
}
.qd-total-val {
    font-family: var(--font-mono, monospace);
    font-size: 13px;
    font-weight: 700;
    color: var(--text1, #1a202c);
}
.qd-total-highlighted .qd-total-label {
    font-weight: 700;
    color: var(--text1, #1a202c);
}
.qd-total-highlighted .qd-total-val {
    color: #134f88;
    font-size: 14px;
}
.qd-total-due .qd-total-val {
    color: #134f88;
    font-size: 14px;
    font-weight: 800;
}
.qd-total-due .qd-total-label {
    font-weight: 700;
    color: var(--text1, #1a202c);
}

.qd-doc-notes {
    padding: 16px 32px;
    border-top: 1px solid var(--border, #e5e7eb);
}
.qd-doc-notes-label {
    font-size: 11px;
    font-weight: 700;
    color: var(--text3, #9ca3af);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 6px;
}
.qd-doc-notes-text {
    font-size: 13px;
    color: var(--text2, #4b5563);
    line-height: 1.6;
}

/* Modal */
.modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(19, 79, 136, 0.18);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}
.modal-box {
    background: var(--card, #fff);
    border-radius: 18px;
    padding: 40px 36px;
    text-align: center;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 24px 64px rgba(19, 79, 136, 0.2);
}
.modal-icon-wrap {
    display: flex;
    justify-content: center;
    margin-bottom: 16px;
}
.modal-icon {
    width: 56px;
    height: 56px;
    stroke: #d97706;
}
.modal-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    margin-bottom: 8px;
}
.modal-sub {
    font-size: 13px;
    color: var(--text2, #4b5563);
    margin-bottom: 28px;
}
.modal-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}
.btn-delete {
    padding: 10px 24px;
    border-radius: 10px;
    background: #cf1020;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    border: none;
    cursor: pointer;
}
.btn-cancel {
    padding: 10px 24px;
    border-radius: 10px;
    background: var(--bg, #f5f7ff);
    color: var(--text2, #4b5563);
    font-size: 14px;
    font-weight: 600;
    border: 1px solid var(--border, #e5e7eb);
    cursor: pointer;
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

/* ── Print Styles ─────────────────────────────────────────────────────────── */
@media print {
    /* Page dimensions */
    @page {
        size: A4 portrait;
        margin: 12mm 15mm;
    }

    /* Hide everything except the document panel */
    .qd-sidebar,
    .vh-grad-bar,
    .modal-backdrop,
    .qd-back {
        display: none !important;
    }

    /* Collapse the two-column grid to a single column */
    .qd-layout {
        display: block !important;
        padding: 0 !important;
    }
    .qd-doc-wrap {
        overflow: visible !important;
    }

    /* Strip card chrome — the browser page margin provides spacing */
    .qd-document {
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        min-width: 0 !important;
    }

    /* Preserve fill colours for the dark table header and highlighted rows */
    .qd-items-table thead tr,
    .qd-total-highlighted {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* Force background images (company logo) to be printed */
    .qd-doc-logo-img,
    .qd-doc-logo-inner {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}

/* ── RTL overrides ─────────────────────────────────────────────────────────── */

/* — Sidebar controls — */

/* Flip the back-navigation arrow to point right */
[dir='rtl'] .qd-back svg {
    transform: scaleX(-1);
}

/* Dropdown menu: pin to the left edge of the … button in RTL
   (flex reversal puts the button at the visual right/end edge of the bar) */
[dir='rtl'] .qd-more-menu {
    right: auto;
    left: 0;
}

/* Keep the sticky sidebar stacking above the document column */
[dir='rtl'] .qd-sidebar {
    z-index: 10;
}

/* — Document preview area — */

/* Company header: align all company-info text to the inline-start (right in RTL) */
[dir='rtl'] .qd-doc-company {
    text-align: right;
}

/* Billing – Bill To block: align all text to inline-start */
[dir='rtl'] .qd-doc-billing-left {
    text-align: right;
}

/* Billing meta rows: label stays at inline-start (right), value at inline-end (left) */
[dir='rtl'] .qd-doc-meta-row {
    flex-direction: row-reverse;
}
[dir='rtl'] .qd-doc-meta-label {
    text-align: right;
}
[dir='rtl'] .qd-doc-meta-val {
    text-align: left;
}

/* Items table: all cells inherit RTL inline-start alignment */
[dir='rtl'] .qd-items-table th,
[dir='rtl'] .qd-items-table td {
    text-align: right;
}
/* # and qty columns stay centred in both directions */
[dir='rtl'] .qd-th-num,
[dir='rtl'] .qd-td-center {
    text-align: center;
}

/* Totals: label at inline-start (right), value at inline-end (left) */
[dir='rtl'] .qd-total-row {
    flex-direction: row-reverse;
}
[dir='rtl'] .qd-total-label {
    text-align: right;
}
[dir='rtl'] .qd-total-val {
    text-align: left;
}

/* Notes: align label and body text to inline-start */
[dir='rtl'] .qd-doc-notes-label {
    letter-spacing: 0;
    text-align: right;
}
[dir='rtl'] .qd-doc-notes-text {
    text-align: right;
}
</style>

<!-- Global (unscoped) print rules so we can target layout elements outside this component -->
<style>
@media print {
    /* Hide the site-wide header (logo, search, actions) */
    .header {
        display: none !important;
    }

    /* Hide the vendor-hub left sidebar and mobile sub-bar */
    .vh-sidebar,
    .vh-mobile-bar {
        display: none !important;
    }

    /* Remove the layout's left-margin/padding that reserves space for the sidebar */
    .vh-layout,
    .vh-main {
        display: block !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }

    /* Remove the body-level overflow clip added by the vendor-hub layout */
    .vh-body {
        overflow: visible !important;
    }
}
</style>
