<template>
    <div class="modal" :class="{ open: showModal }" @click.self="closeModal">
        <div class="modal__panel">
            <div class="modal__head">
                <div>
                    <h3>{{ t('quoteTitle') }}</h3>
                    <p>{{ quoteId }}</p>
                </div>
                <button class="x" @click="closeModal" aria-label="Close">
                    ×
                </button>
            </div>

            <div class="modal__body">
                <div
                    v-if="rfqDetails && Object.keys(rfqDetails).length"
                    class="card"
                    style="padding: 12px; border-radius: 16px; background: #F8FAFC;"
                >
                    <div
                        style="display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap;"
                    >
                        <div v-if="status.toLowerCase() !== 'draft'">
                            <strong>{{ $t('rfqPrice') }}:</strong>
                            <currency-symbol /> {{ formatPrice(price) }}
                        </div>

                        <div>
                            <strong>{{ $t('rfqStatus') }}:</strong>
                            <span
                                :class="['status-badge', status.toLowerCase()]"
                            >
                                {{ status }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- RFQ details -->
                <div
                    v-if="rfqDetails && Object.keys(rfqDetails).length"
                    class="quotation-document"
                >
                    <!-- Company Info Row -->
                    <div class="company-row">
                        <div class="company-info">
                            <div class="company-name">
                                {{ rfqDetails.contact_name || 'N/A' }}
                            </div>
                            <div class="company-email">
                                {{ rfqDetails.contact_email || '' }}
                            </div>
                        </div>
                        <div class="company-logo">
                            <!-- Add logo if available -->
                        </div>
                    </div>

                    <!-- From/To Section -->
                    <div class="from-to-section">
                        <div class="from-to-left">
                            <div class="section-block">
                                <div class="section-label">
                                    {{ $t('from') }}:
                                </div>
                                <div class="section-content">
                                    <div class="contact-name">
                                        {{ rfqDetails.contact_name || 'N/A' }}
                                    </div>
                                    <div class="contact-detail">
                                        {{ rfqDetails.contact_email || '' }}
                                    </div>
                                </div>
                            </div>
                            <div
                                class="section-block"
                                style="margin-top: 20px;"
                            >
                                <div class="section-label">{{ $t('to') }}:</div>
                                <div class="section-content">
                                    <div class="contact-name">
                                        {{ vendorName || 'N/A' }}
                                    </div>
                                    <div class="contact-detail">
                                        {{ 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="from-to-right">
                            <div class="info-row">
                                <span class="info-label"
                                    >{{ $t('quotationNumber') }}:</span
                                >
                                <span class="info-value">{{ quoteId }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"
                                    >{{ $t('quotationDate') }}:</span
                                >
                                <span class="info-value">{{
                                    formatDate(rfqDetails.issued_at)
                                }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"
                                    >{{ $t('expiryDate') }}:</span
                                >
                                <span class="info-value">{{
                                    formatDate(rfqDetails.due_at)
                                }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ $t('items') }}</th>
                                <th>{{ $t('rfqQuantity') }}</th>
                                <!-- <th>{{ $t('rfqPrice') }}</th>
                                <th>{{ $t('subtotal') }}</th>
                                <th>{{ $t('vatRate') }}</th>
                                <th>{{ $t('vat') }}</th>
                                <th>{{ $t('amount') }}</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(item, index) in rfqDetails.items"
                                :key="item.id"
                            >
                                <td>{{ index + 1 }}</td>
                                <td class="item-name">{{ item.name }}</td>
                                <td class="text-center">{{ item.quantity }}</td>
                                <!-- <td class="text-right">
                                    <currency-symbol />{{
                                        formatPrice(item.price)
                                    }}
                                </td>
                                <td class="text-right">
                                    <currency-symbol />{{
                                        formatPrice(item.total)
                                    }}
                                </td>
                                <td class="text-center">
                                    {{ item.tax || 0 }}%
                                </td>
                                <td class="text-right">
                                    <currency-symbol />{{
                                        formatPrice(item.tax || 0)
                                    }}
                                </td>
                                <td class="text-right">
                                    <currency-symbol />{{
                                        formatPrice(item.total)
                                    }}
                                </td> -->
                            </tr>
                        </tbody>
                    </table>

                    <!-- Totals Section -->
                    <!-- <div class="totals-section">
                        <div class="totals-row">
                            <span class="totals-label">{{
                                $t('subtotal')
                            }}</span>
                            <span class="totals-value"
                                ><currency-symbol />{{
                                    formatPrice(rfqDetails.sub_total || 0)
                                }}</span
                            >
                        </div>
                        <div class="totals-row">
                            <span class="totals-label"
                                >{{ $t('discount') }} ({{
                                    rfqDetails.discount || 0
                                }}%)</span
                            >
                            <span class="totals-value"
                                ><currency-symbol />{{
                                    formatPrice(calculateDiscount())
                                }}</span
                            >
                        </div>
                        <div class="totals-row">
                            <span class="totals-label">{{
                                $t('totalAfterDiscount')
                            }}</span>
                            <span class="totals-value"
                                ><currency-symbol />{{
                                    formatPrice(
                                        rfqDetails.amount_without_tax ||
                                            rfqDetails.sub_total
                                    )
                                }}</span
                            >
                        </div>
                        <div class="totals-row">
                            <span class="totals-label"
                                >{{ $t('vat') }} (0%)</span
                            >
                            <span class="totals-value"
                                ><currency-symbol />{{
                                    formatPrice(
                                        rfqDetails.total_tax_amount || 0
                                    )
                                }}</span
                            >
                        </div>
                        <div class="totals-row total-row">
                            <span class="totals-label">{{
                                $t('totalAfterVat')
                            }}</span>
                            <span class="totals-value"
                                ><currency-symbol />{{
                                    formatPrice(rfqDetails.total || 0)
                                }}</span
                            >
                        </div>
                        <div class="totals-row">
                            <span class="totals-label">{{
                                $t('amountPaid')
                            }}</span>
                            <span class="totals-value"
                                ><currency-symbol />{{
                                    formatPrice(rfqDetails.paid || 0)
                                }}</span
                            >
                        </div>
                    </div> -->
                </div>

                <div
                    v-else
                    style="padding: 24px; text-align: center; color: #6B7280;"
                >
                    <div
                        class="spinner-border"
                        role="status"
                        style="width: 2rem; height: 2rem; margin-bottom: 12px;"
                    >
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div>{{ $t('loadingQuote') }}</div>
                </div>
            </div>

            <div
                v-if="showAcceptButton"
                class="modal__foot"
            >
                <button
                    class="btn btn--success"
                    :disabled="acceptingRfqId === rfqId"
                    @click="$emit('accept-quote', rfqId)"
                >
                    <span v-if="acceptingRfqId !== rfqId">{{
                        $t('acceptQuote') || 'Accept Quote'
                    }}</span>
                    <span
                        v-else
                        class="spinner-border spinner-border-sm"
                        role="status"
                        aria-hidden="true"
                    ></span>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters } from 'vuex';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'QuoteModal',
    components: {
        CurrencySymbol
    },
    props: {
        acceptingRfqId: {
            type: [Number, String],
            default: null
        }
    },
    data() {
        return {
            showModal: false,
            quoteId: 'RFQ-101',
            rfqId: null
        };
    },
    computed: {
        ...mapGetters(['getRFQDetails', 'getVendorsList']),
        rfqDetails() {
            return this.getRFQDetails || {};
        },
        price() {
            return this.rfqDetails.amount || 'N/A';
        },
        quantity() {
            // Get quantity from items array
            if (this.rfqDetails.items && this.rfqDetails.items.length > 0) {
                return this.rfqDetails.items[0].quantity || 'N/A';
            }
            return 'N/A';
        },
        status() {
            return this.rfqDetails.status || 'N/A';
        },
        vendorName() {
            if (this.rfqDetails.company_id && this.getVendorsList) {
                const vendor = this.getVendorsList.find(
                    v => v.id === this.rfqDetails.company_id
                );
                return vendor?.name || 'N/A';
            }
            return 'N/A';
        },
        isExpired() {
            return (
                this.rfqDetails.due_at &&
                new Date(this.rfqDetails.due_at) < new Date()
            );
        },
        showAcceptButton() {
            return (
                this.rfqDetails &&
                Object.keys(this.rfqDetails).length > 0 &&
                this.status.toLowerCase() === 'approved' &&
                !this.isExpired
            );
        }
    },
    methods: {
        t(key) {
            return this.$i18n.t(key) || key;
        },
        formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            return new Intl.DateTimeFormat(
                this.$i18n.locale === 'ar' ? 'ar-SA' : 'en-GB',
                {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                }
            ).format(date);
        },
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
        calculateDiscount() {
            const subtotal = this.rfqDetails.sub_total || 0;
            const discount = this.rfqDetails.discount || 0;
            return ((subtotal * discount) / 100).toFixed(2);
        },
        closeModal() {
            this.showModal = false;
        },
        openModal(id, number) {
            this.rfqId = id;
            this.quoteId = number || `RFQ-${id}`;
            this.showModal = true;
        }
    }
};
</script>

<style scoped>
.modal {
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: rgba(11, 18, 32, 0.35);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 24px;
}

.modal.open {
    display: flex;
}

.modal__panel {
    width: min(760px, 96vw);
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 20px;
    box-shadow: 0 14px 30px rgba(15, 23, 42, 0.16);
    overflow: hidden;
}

.modal__head {
    padding: 18px 18px 12px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}

.modal__head h3 {
    margin: 0;
    font-size: 18px;
}

.modal__head p {
    margin: 6px 0 0;
    color: #6b7280;
    font-size: 12px;
}

.modal__body {
    padding: 0 18px 18px;
    max-height: 70vh;
    overflow-y: auto;
    overflow-x: hidden;
}

.modal__body::-webkit-scrollbar {
    width: 8px;
}

.modal__body::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}

.modal__body::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}

.modal__body::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

.modal__foot {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 18px 18px;
    border-top: 1px solid #e5e7eb;
    background: #fff;
}

.x {
    border: 0;
    background: transparent;
    color: #6b7280;
    font-size: 20px;
    cursor: pointer;
    padding: 0;
}

.card {
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
}

.btn {
    height: 40px;
    padding: 0 14px;
    border-radius: 12px;
    border: 1px solid transparent;
    background: transparent;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    font-weight: 800;
    font-size: 13px;
    transition: all 0.2s;
    font-family: inherit;
}

.btn--primary {
    background: #29265f;
    color: #fff;
}

.btn--primary:hover {
    background: #29265f;
}

.btn--secondary {
    border-color: rgba(62, 60, 111, 0.35);
    color: #29265f;
    background: #fff;
}

.btn--secondary:hover {
    background: #eef2ff;
}

.btn--success {
    background: #10b981;
    color: #fff;
    margin-left: auto;
}

.btn--success:hover {
    background: #059669;
}

.btn--success:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Quotation Document Styles */
.quotation-document {
    background: #fff;
    margin-top: 20px;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
}

.doc-header {
    background: #f3f4f6;
    padding: 16px 20px;
    border-bottom: 2px solid #e5e7eb;
}

.doc-title {
    font-size: 20px;
    font-weight: 700;
    color: #111827;
    text-align: center;
}

.company-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 20px;
    border-bottom: 1px solid #e5e7eb;
}

.company-name {
    font-size: 16px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 4px;
}

.company-email {
    font-size: 13px;
    color: #6b7280;
}

.company-logo {
    width: 80px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.from-to-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    padding: 20px;
    border-bottom: 1px solid #e5e7eb;
}

.section-block {
    margin-bottom: 16px;
}

.section-label {
    font-size: 13px;
    font-weight: 700;
    color: #6b7280;
    margin-bottom: 8px;
}

.contact-name {
    font-size: 14px;
    font-weight: 600;
    color: #111827;
    margin-bottom: 4px;
}

.contact-detail {
    font-size: 13px;
    color: #6b7280;
}

.from-to-right {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
}

.info-label {
    color: #6b7280;
    font-weight: 600;
}

.info-value {
    color: #111827;
    font-weight: 700;
}

.items-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.items-table thead {
    background: #4c4584;
    color: #fff;
}

.items-table th {
    padding: 12px 10px;
    text-align: center;
    font-weight: 700;
    font-size: 12px;
}

.items-table td {
    padding: 12px 10px;
    border-bottom: 1px solid #e5e7eb;
    color: #111827;
}

.items-table tbody tr:last-child td {
    border-bottom: none;
}

.item-name {
    text-align: left;
    font-weight: 500;
}

.text-center {
    text-align: center;
}

.text-right {
    text-align: right;
}

.totals-section {
    padding: 20px;
    background: #f9fafb;
    border-top: 2px solid #e5e7eb;
}

.totals-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    font-size: 13px;
}

.totals-label {
    color: #6b7280;
    font-weight: 500;
}

.totals-value {
    color: #111827;
    font-weight: 600;
}

.total-row {
    border-top: 2px solid #e5e7eb;
    border-bottom: 2px solid #e5e7eb;
    margin: 8px 0;
    padding: 12px 0;
}

.total-row .totals-label,
.total-row .totals-value {
    font-size: 15px;
    font-weight: 700;
    color: #111827;
}

.status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    text-align: center;
    min-width: 80px;
    text-transform: capitalize;
    margin-left: 8px;
}

.status-badge.draft {
    background-color: #f3f4f6;
    color: #6b7280 !important;
}

.status-badge.send,
.status-badge.sent,
.status-badge.pending {
    background-color: #dbeafe;
    color: #1e40af !important;
}

.status-badge.approved {
    background-color: #d1fae5;
    color: #065f46 !important;
}

.status-badge.refused,
.status-badge.rejected {
    background-color: #fee2e2;
    color: #991b1b !important;
}

.status-badge.invoiced {
    background-color: #dcfce7;
    color: #166534 !important;
}

@media (max-width: 640px) {
    .from-to-section {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .items-table {
        font-size: 11px;
    }

    .items-table th,
    .items-table td {
        padding: 8px 6px;
    }
}
</style>
