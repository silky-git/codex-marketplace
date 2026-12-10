<template>
    <div>
        <!-- Loading state -->
        <div v-if="loading" class="id-loading">
            <div class="id-spinner"></div>
            <span>{{ $t('hub.loadingInvoice') }}</span>
        </div>

        <!-- Not found / error -->
        <div v-else-if="fetchError || !invoice" class="id-not-found">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2">
                <path
                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                />
                <path d="M14 2v6h6" />
                <path d="M8 13h8" />
                <path d="M8 17h6" />
            </svg>
            <p>{{ fetchError || $t('hub.invoiceNotFound') }}</p>
            <nuxt-link :to="localePath('/vendor-hub/invoices')" class="btn pri">
                {{ $t('hub.backToInvoices') }}
            </nuxt-link>
        </div>

        <!-- Invoice detail -->
        <div v-else class="id-root">
            <div class="vh-grad-bar vh-a1"></div>

            <div class="id-layout vh-a2">
                <!-- LEFT SIDEBAR: Workflow -->
                <div class="id-sidebar">
                    <!-- Title -->
                    <div class="id-head">
                        <nuxt-link
                            :to="localePath('/vendor-hub/invoices')"
                            class="id-back"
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
                            <div class="id-title-row">
                                <h1 class="id-title">
                                    {{ $t('hub.invoiceTitle') }}:
                                    {{
                                        invoice.document_number ||
                                            '#' + invoice.id
                                    }}
                                </h1>
                                <span
                                    class="id-status-badge"
                                    :class="statusBadgeClass"
                                    >{{ statusLabel }}</span
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Step: Details -->
                    <div class="id-step">
                        <div class="id-step-hd" @click="toggleStep('details')">
                            <div class="id-step-title">
                                {{ $t('hub.invoiceStepDetails') }}
                            </div>
                            <svg
                                class="id-step-chevron"
                                :class="{ open: openSteps.details }"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.details" class="id-step-body">
                            <p class="id-step-info">
                                <strong>{{
                                    companyName ||
                                        $t('hub.companyName') ||
                                        'N/A'
                                }}</strong>
                                {{ $t('hub.quotationCreatedOn') }}
                                <strong>{{
                                    formatDate(
                                        invoice.issued_at || invoice.created_at
                                    )
                                }}</strong>
                            </p>
                        </div>
                    </div>

                    <!-- Step: Send -->
                    <div class="id-step">
                        <div class="id-step-hd" @click="toggleStep('send')">
                            <div class="id-step-title">
                                {{ $t('hub.quotationStepSend') }}
                            </div>
                            <svg
                                class="id-step-chevron"
                                :class="{ open: openSteps.send }"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.send" class="id-step-body">
                            <div class="id-step-status">
                                {{ $t('hub.quotationStepStatus') }}:
                                <span>{{
                                    invoice.sent_status || statusLabel
                                }}</span>
                            </div>
                            <div
                                v-if="
                                    computedStatus !== 'sent' &&
                                        computedStatus !== 'paid' &&
                                        computedStatus !== 'cancelled'
                                "
                                class="id-step-btns"
                            >
                                <button
                                    class="id-btn-primary id-action-btn"
                                    type="button"
                                    :disabled="actionLoading !== null"
                                    @click="markAsSent"
                                >
                                    <span
                                        v-if="actionLoading === 'sent'"
                                        class="id-btn-spinner"
                                    ></span>
                                    <svg
                                        v-else
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="1.8"
                                        style="width:14px;height:14px;flex-shrink:0;"
                                    >
                                        <path d="M22 2L11 13" />
                                        <path d="M22 2L15 22 11 13 2 9l20-7z" />
                                    </svg>
                                    {{ $t('hub.invoiceMarkAsSent') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step: Payment -->
                    <div class="id-step">
                        <div class="id-step-hd" @click="toggleStep('payment')">
                            <div class="id-step-title">
                                {{ $t('hub.invoiceStepPayment') }}
                            </div>
                            <svg
                                class="id-step-chevron"
                                :class="{ open: openSteps.payment }"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.payment" class="id-step-body">
                            <div class="id-step-status">
                                {{ $t('hub.quotationStepStatus') }}:
                                <!-- <span>{{ paymentStatusLabel }}</span> -->
                                <span>{{ '-' }}</span>
                            </div>
                            <div v-if="invoice.paid_at" class="id-paid-banner">
                                ✓ {{ $t('hub.invoicePaidOn') }}
                                {{ formatDate(invoice.paid_at) }}
                            </div>
                        </div>
                    </div>

                    <!-- Action buttons -->
                    <div class="id-sidebar-actions">
                        <span
                            v-if="computedStatus === 'cancelled'"
                            class="id-cancelled-label"
                        >
                            {{ $t('hub.invoiceStatusCancelled') }}
                        </span>
                        <button
                            v-else-if="computedStatus !== 'paid'"
                            class="id-btn-danger id-action-btn"
                            type="button"
                            :disabled="actionLoading !== null"
                            @click="doCancelInvoice"
                        >
                            <span
                                v-if="actionLoading === 'cancel'"
                                class="id-btn-spinner"
                            ></span>
                            <svg
                                v-else
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.8"
                                style="width:14px;height:14px;flex-shrink:0;"
                            >
                                <circle cx="12" cy="12" r="9" />
                                <line x1="9" y1="9" x2="15" y2="15" />
                                <line x1="15" y1="9" x2="9" y2="15" />
                            </svg>
                            {{ $t('hub.invoiceCancelInvoice') }}
                        </button>
                        <div class="id-more-wrap">
                            <button
                                class="id-more-btn"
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
                            <div v-if="showMore" class="id-more-menu">
                                <button type="button" @click="doPrint">
                                    <span v-if="printing">⏳</span>
                                    {{
                                        printing
                                            ? $t('hub.printing')
                                            : $t('hub.print')
                                    }}
                                </button>
                                <button type="button" @click="doDownloadPdf">
                                    <span v-if="pdfGenerating">⏳</span>
                                    {{
                                        pdfGenerating
                                            ? $t('hub.pdfGenerating')
                                            : $t('hub.downloadPdf')
                                    }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Document Preview -->
                <div class="id-doc-wrap">
                    <div ref="invoiceDoc" class="id-document">
                        <!-- Company header -->
                        <div class="id-doc-header">
                            <div class="id-doc-company">
                                <div class="id-doc-co-name">
                                    {{ companyName || $t('hub.companyName') }}
                                </div>
                                <div class="id-doc-co-addr">
                                    {{ $t('hub.companyAddress') }}
                                </div>
                                <div class="id-doc-co-addr">
                                    {{ $t('hub.companyCountry') }}
                                </div>
                                <div class="id-doc-co-vat">
                                    {{ $t('hub.vatNumber') }}:
                                    {{ $t('hub.companyVat') }}
                                </div>
                            </div>
                            <div class="id-doc-logo-box">
                                <img
                                    v-if="companyLogo"
                                    :src="companyLogo"
                                    :alt="companyName"
                                    class="id-doc-logo-img"
                                />
                                <div v-else class="id-doc-logo-inner">
                                    <span class="id-logo-initials">{{
                                        companyInitials
                                    }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="id-doc-title-bar">
                            {{ $t('hub.invoiceTitle') }}
                        </div>

                        <!-- Billing info -->
                        <div class="id-doc-billing">
                            <div class="id-doc-billing-left">
                                <div class="id-doc-billing-label">
                                    {{ $t('hub.billTo') }}
                                </div>
                                <div class="id-doc-billing-sublabel">
                                    {{ $t('hub.billToAr') }}
                                </div>
                                <div class="id-doc-billing-val">
                                    {{
                                        invoice.contact_name ||
                                            invoice.vendor_name ||
                                            invoice.customer_name ||
                                            'N/A'
                                    }}
                                </div>
                                <div
                                    v-if="invoice.contact_email"
                                    class="id-doc-billing-email"
                                >
                                    {{ invoice.contact_email }}
                                </div>
                            </div>
                            <div class="id-doc-billing-right">
                                <div class="id-doc-meta-row">
                                    <span class="id-doc-meta-label">
                                        {{ $t('hub.invoiceNumber') }}<br />
                                        <span class="id-doc-meta-ar">{{
                                            $t('hub.quotationNumberAr')
                                        }}</span>
                                    </span>
                                    <span class="id-doc-meta-val">{{
                                        invoice.document_number ||
                                            '#' + invoice.id
                                    }}</span>
                                </div>
                                <div class="id-doc-meta-row">
                                    <span class="id-doc-meta-label">
                                        {{ $t('hub.quotationDate') }}<br />
                                        <span class="id-doc-meta-ar">{{
                                            $t('hub.quotationDateAr')
                                        }}</span>
                                    </span>
                                    <span class="id-doc-meta-val">{{
                                        formatDate(
                                            invoice.issued_at ||
                                                invoice.created_at
                                        )
                                    }}</span>
                                </div>
                                <div class="id-doc-meta-row">
                                    <span class="id-doc-meta-label"
                                        >{{ $t('hub.quotationDueOn') }}:</span
                                    >
                                    <span class="id-doc-meta-val">{{
                                        invoice.due_at
                                            ? formatDate(invoice.due_at)
                                            : '—'
                                    }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Items Table -->
                        <div class="id-items-wrap">
                            <table class="id-items-table">
                                <thead>
                                    <tr>
                                        <th class="id-th-num">#</th>
                                        <th>
                                            {{ $t('hub.quotationItemName')
                                            }}<br /><span class="id-th-ar"
                                                >الصنف</span
                                            >
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemQty')
                                            }}<br /><span class="id-th-ar"
                                                >الكمية</span
                                            >
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemPrice')
                                            }}<br /><span class="id-th-ar"
                                                >السعر</span
                                            >
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemTotal')
                                            }}<br /><span class="id-th-ar"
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
                                        <td class="id-td-center">
                                            {{ idx + 1 }}
                                        </td>
                                        <td>
                                            <div>{{ itemName(item) }}</div>
                                            <div
                                                v-if="item.description"
                                                class="id-item-desc"
                                            >
                                                {{ item.description }}
                                            </div>
                                        </td>
                                        <td class="id-td-center">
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
                        <div class="id-totals">
                            <div
                                v-for="row in totalRows"
                                :key="row.code"
                                class="id-total-row"
                                :class="{ 'id-total-highlighted': row.isGrand }"
                            >
                                <div class="id-total-label">
                                    {{ row.label }}
                                </div>
                                <div class="id-total-val mono">
                                    <CurrencySymbol />{{
                                        formatMoney(row.amount)
                                    }}
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div v-if="invoice.notes" class="id-doc-notes">
                            <div class="id-doc-notes-label">
                                {{ $t('hub.quotationNotes') }}
                            </div>
                            <div class="id-doc-notes-text">
                                {{ invoice.notes }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- (no delete modal) -->
        </div>
    </div>
</template>

<script>
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorHubInvoiceView',
    layout: 'vendor-hub',
    components: { CurrencySymbol },

    data() {
        return {
            loading: true,
            fetchError: null,
            invoice: null,
            showMore: false,
            actionLoading: null,
            printing: false,
            pdfGenerating: false,
            companyLogo: '',
            companyName: '',
            openSteps: {
                details: true,
                send: true,
                payment: true
            }
        };
    },

    computed: {
        computedStatus() {
            return (this.invoice?.status || 'draft').toLowerCase();
        },
        statusLabel() {
            const map = {
                draft: this.$t('hub.quotationStatusDraft'),
                sent: this.$t('hub.invoiceStatusSent'),
                paid: this.$t('hub.invoiceStatusPaid'),
                unpaid: this.$t('hub.invoiceStatusUnpaid'),
                partial: this.$t('hub.invoiceStatusPartial'),
                overdue: this.$t('hub.invoiceStatusOverdue'),
                cancelled: this.$t('hub.invoiceStatusCancelled')
            };
            return (
                map[this.computedStatus] ||
                this.invoice?.status ||
                this.computedStatus
            );
        },
        paymentStatusLabel() {
            const s = this.computedStatus;
            if (s === 'paid') return this.$t('hub.invoiceStatusPaid');
            if (s === 'partial') return this.$t('hub.invoiceStatusPartial');
            if (s === 'overdue') return this.$t('hub.invoiceStatusOverdue');
            return this.$t('hub.invoiceStatusUnpaid');
        },
        statusBadgeClass() {
            return (
                {
                    paid: 'st-paid',
                    partial: 'st-partial',
                    unpaid: 'st-unpaid',
                    overdue: 'st-overdue',
                    draft: 'st-draft',
                    sent: 'st-sent',
                    cancelled: 'st-cancelled'
                }[this.computedStatus] || 'st-draft'
            );
        },
        companyInitials() {
            return (this.companyName || '')
                .split(/\s+/)
                .filter(Boolean)
                .slice(0, 2)
                .map(w => w[0].toUpperCase())
                .join('');
        },
        items() {
            return Array.isArray(this.invoice?.items) ? this.invoice.items : [];
        },
        subtotal() {
            const apiVal = (this.invoice?.totals || []).find(
                e => e.code === 'sub_total'
            );
            if (apiVal) return Number(apiVal.amount);
            return this.items.reduce(
                (s, i) =>
                    s +
                    Number(
                        i.total ||
                            (i.quantity || 1) * (i.unit_price || i.price || 0)
                    ),
                0
            );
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
            const apiTotals = this.invoice?.totals || [];
            if (apiTotals.length) {
                return apiTotals.map(row => ({
                    code: row.code,
                    label: labelMap[row.code] || row.name,
                    amount: row.amount,
                    isGrand: row.code === 'total' || row.code === 'grand_total'
                }));
            }
            return [
                {
                    code: 'total',
                    label: this.$t('hub.dueAmount'),
                    amount: this.subtotal,
                    isGrand: true
                }
            ];
        }
    },

    async mounted() {
        if (process.client) {
            this.companyLogo = localStorage.getItem('imgUrlCompany') || '';
            this.companyName = localStorage.getItem('CompanyName') || '';
        }
        const id = this.$route.params.id;
        if (!id) {
            this.fetchError = this.$t('hub.invoiceNotFound');
            this.loading = false;
            return;
        }
        try {
            const resp = await this.$store.dispatch(
                'vendorInvoices/fetchInvoice',
                { invoiceId: id }
            );
            this.invoice =
                resp.data?.data?.data || resp.data?.data || resp.data || null;
        } catch (err) {
            this.fetchError =
                err.response?.data?.message ||
                err.message ||
                this.$t('hub.invoiceNotFound');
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
        async markAsSent() {
            const id = this.$route.params.id;
            this.actionLoading = 'sent';
            try {
                await this.$store.dispatch('vendorInvoices/markAsSent', {
                    invoiceId: id
                });
                this.$vToastify.success(
                    this.$t('hub.invoiceMarkedAsSentSuccess')
                );
                this.invoice = { ...this.invoice, status: 'sent' };
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.invoiceActionError');
                this.$vToastify.error(msg);
            } finally {
                this.actionLoading = null;
            }
        },
        async doCancelInvoice() {
            const id = this.$route.params.id;
            this.actionLoading = 'cancel';
            try {
                await this.$store.dispatch('vendorInvoices/cancelInvoice', {
                    invoiceId: id
                });
                this.$vToastify.success(this.$t('hub.invoiceCancelledSuccess'));
                this.invoice = { ...this.invoice, status: 'cancelled' };
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.invoiceActionError');
                this.$vToastify.error(msg);
            } finally {
                this.actionLoading = null;
            }
        },
        async doPrint() {
            if (this.printing) return;
            if (process.server) return;
            this.printing = true;
            this.showMore = false;
            try {
                await this.$nextTick();
                await new Promise(resolve => setTimeout(resolve, 150));
                window.print();
            } catch (err) {
                // eslint-disable-next-line no-console
                console.error('[Print] failed:', err);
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
                const filename = `Invoice-${this.invoice.document_number ||
                    this.invoice.id}.pdf`;
                await generateQuotationPdf({
                    element: this.$refs.invoiceDoc,
                    filename
                });
                this.$vToastify.success(this.$t('hub.pdfSuccess'));
            } catch (err) {
                // eslint-disable-next-line no-console
                console.error('[PDF] generation failed:', err);
                this.$vToastify.error(this.$t('hub.pdfError'));
            } finally {
                this.pdfGenerating = false;
            }
        }
    }
};
</script>

<style scoped>
.id-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 300px;
    gap: 16px;
    color: var(--text3, #9ca3af);
    font-size: 14px;
}
.id-spinner {
    width: 32px;
    height: 32px;
    border: 3px solid var(--border, #e5e7eb);
    border-top-color: #134f88;
    border-radius: 50%;
    animation: idSpin 0.75s linear infinite;
}
@keyframes idSpin {
    to {
        transform: rotate(360deg);
    }
}

.id-not-found {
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
.id-not-found svg {
    width: 60px;
    height: 60px;
    stroke: var(--text3, #9ca3af);
}

.id-root {
    display: flex;
    flex-direction: column;
}
.id-layout {
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: 20px;
    align-items: start;
    padding: 0 20px 32px;
}
@media (max-width: 960px) {
    .id-layout {
        grid-template-columns: 1fr;
    }
}

/* Sidebar */
.id-sidebar {
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19, 79, 136, 0.07);
    overflow: hidden;
    position: sticky;
    top: 20px;
}
.id-head {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 20px 20px 16px;
}
.id-back {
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
.id-back:hover {
    border-color: #134f88;
    background: #fff;
}
.id-back svg {
    width: 14px;
    height: 14px;
    stroke: #134f88;
}

.id-title-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.id-title {
    font-size: 15px;
    font-weight: 700;
    color: #134f88;
    margin: 0;
}
.id-status-badge {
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
.st-paid {
    background: #edfaf5;
    color: #0db889;
}
.st-partial {
    background: #fef3c7;
    color: #d97706;
}
.st-unpaid {
    background: #fff0f1;
    color: #cf1020;
}
.st-overdue {
    background: #fff0f1;
    color: #cf1020;
}
.st-cancelled {
    background: #f3f4f6;
    color: #6b7280;
}

.id-action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 6px;
    flex: 1;
    font-size: 12.5px;
}
.id-btn-danger {
    padding: 8px 14px;
    border-radius: 9px;
    background: #fff0f1;
    color: #cf1020;
    border: 1.5px solid #fecdd3;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    transition: background 0.15s;
}
.id-btn-danger:hover:not(:disabled) {
    background: #fed7da;
}
.id-btn-danger:disabled,
.id-btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.id-btn-spinner {
    display: inline-block;
    width: 12px;
    height: 12px;
    border: 2px solid currentColor;
    border-top-color: transparent;
    border-radius: 50%;
    animation: idSpin 0.7s linear infinite;
    flex-shrink: 0;
}

.id-step {
    border-top: 1px solid var(--border, #e5e7eb);
}
.id-step-hd {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    cursor: pointer;
    user-select: none;
    transition: background 0.12s;
}
.id-step-hd:hover {
    background: var(--bg, #f5f7ff);
}
.id-step-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text1, #1a202c);
}
.id-step-chevron {
    width: 16px;
    height: 16px;
    stroke: var(--text3, #9ca3af);
    transition: transform 0.2s;
    transform: rotate(180deg);
}
.id-step-chevron.open {
    transform: rotate(0deg);
}
.id-step-body {
    padding: 4px 20px 18px;
}
.id-step-info {
    font-size: 12.5px;
    color: var(--text2, #4b5563);
    line-height: 1.6;
    margin-bottom: 8px;
}
.id-step-status {
    font-size: 12px;
    color: var(--text2, #4b5563);
    margin-bottom: 12px;
}
.id-step-status span {
    font-weight: 600;
    color: var(--text1, #1a202c);
}
.id-step-btns {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.id-btn-primary {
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
.id-btn-ghost {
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
.id-paid-banner {
    padding: 8px 12px;
    background: #edfaf5;
    border: 1px solid rgba(11, 169, 106, 0.2);
    border-radius: 8px;
    font-size: 12px;
    color: #0aa96a;
    font-weight: 600;
}

.id-sidebar-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    padding: 14px 14px;
    border-top: 1px solid var(--border, #e5e7eb);
    flex-wrap: wrap;
}
.id-cancelled-label {
    flex: 1;
    font-size: 13px;
    font-weight: 700;
    color: #6b7280;
    text-align: center;
}
.id-more-wrap {
    position: relative;
}
.id-more-btn {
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
.id-more-btn svg {
    width: 18px;
    height: 18px;
    stroke: var(--text2, #4b5563);
}
.id-more-menu {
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
.id-more-menu button {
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
.id-more-menu button:hover {
    background: var(--bg, #f5f7ff);
}
.id-more-menu button.danger {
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
.btn:hover {
    opacity: 0.88;
}

/* Document */
.id-doc-wrap {
    overflow-x: auto;
}
.id-document {
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19, 79, 136, 0.07);
    min-width: 520px;
    overflow: hidden;
}

.id-doc-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 28px 32px 20px;
    gap: 20px;
    border-bottom: 1px solid var(--border, #e5e7eb);
}
.id-doc-company {
    flex: 1;
}
.id-doc-co-name {
    font-size: 15px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    margin-bottom: 4px;
}
.id-doc-co-addr {
    font-size: 12px;
    color: var(--text2, #4b5563);
    line-height: 1.6;
}
.id-doc-co-vat {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    margin-top: 6px;
}
.id-doc-logo-box {
    flex-shrink: 0;
}
.id-doc-logo-img {
    width: 110px;
    height: 110px;
    border-radius: 10px;
    border: 1.5px solid var(--border, #e5e7eb);
    object-fit: contain;
    background: #f9faff;
    display: block;
}
.id-doc-logo-inner {
    width: 110px;
    height: 110px;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #e8f0fb, #c7d2fe);
}
.id-logo-initials {
    font-size: 32px;
    font-weight: 700;
    color: #134f88;
    letter-spacing: 0.04em;
    line-height: 1;
    user-select: none;
}

.id-doc-title-bar {
    text-align: center;
    padding: 14px;
    font-size: 16px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    border-bottom: 1px solid var(--border, #e5e7eb);
}

.id-doc-billing {
    display: flex;
    gap: 24px;
    padding: 20px 32px;
    border-bottom: 1px solid var(--border, #e5e7eb);
    flex-wrap: wrap;
}
.id-doc-billing-left {
    flex: 1;
    min-width: 180px;
}
.id-doc-billing-right {
    flex: 1;
    min-width: 200px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.id-doc-billing-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    margin-bottom: 2px;
}
.id-doc-billing-sublabel {
    font-size: 10px;
    color: var(--text3, #9ca3af);
    margin-bottom: 6px;
    direction: rtl;
}
.id-doc-billing-val {
    font-size: 13px;
    color: var(--text1, #1a202c);
}
.id-doc-billing-email {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    margin-top: 2px;
}
.id-item-desc {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    margin-top: 2px;
}
.id-doc-meta-row {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    padding: 5px 0;
    border-bottom: 1px solid #f2f4fc;
    font-size: 12px;
}
.id-doc-meta-label {
    color: var(--text2, #4b5563);
    line-height: 1.4;
}
.id-doc-meta-ar {
    font-size: 10px;
    color: var(--text3, #9ca3af);
    direction: rtl;
    display: block;
}
.id-doc-meta-val {
    font-family: var(--font-mono, monospace);
    font-weight: 600;
    color: var(--text1, #1a202c);
    white-space: nowrap;
}

.id-items-wrap {
    overflow-x: auto;
}
.id-items-table {
    width: 100%;
    border-collapse: collapse;
}
.id-items-table thead tr {
    background: #2d3748;
}
.id-items-table th {
    padding: 11px 14px;
    font-size: 11px;
    font-weight: 700;
    color: #fff;
    text-align: start;
    line-height: 1.3;
    white-space: nowrap;
}
.id-th-num {
    width: 36px;
    text-align: center;
}
.id-th-ar {
    font-size: 9px;
    font-weight: 400;
    opacity: 0.75;
    display: block;
    direction: rtl;
}
.id-items-table td {
    padding: 12px 14px;
    border-bottom: 1px solid #f2f4fc;
    font-size: 13px;
    vertical-align: middle;
    color: var(--text1, #1a202c);
}
.id-items-table tr:last-child td {
    border: none;
}
.id-td-center {
    text-align: center;
}
.mono {
    font-family: var(--font-mono, monospace);
}

.id-totals {
    padding: 16px 32px;
    border-top: 1px solid var(--border, #e5e7eb);
    display: flex;
    flex-direction: column;
}
.id-total-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #f2f4fc;
    gap: 20px;
}
.id-total-row:last-child {
    border: none;
}
.id-total-label {
    font-size: 12px;
    color: var(--text2, #4b5563);
    line-height: 1.4;
}
.id-total-val {
    font-family: var(--font-mono, monospace);
    font-size: 13px;
    font-weight: 700;
    color: var(--text1, #1a202c);
}
.id-total-highlighted .id-total-label {
    font-weight: 700;
    color: var(--text1, #1a202c);
}
.id-total-highlighted .id-total-val {
    color: #134f88;
    font-size: 14px;
}

.id-doc-notes {
    padding: 16px 32px;
    border-top: 1px solid var(--border, #e5e7eb);
}
.id-doc-notes-label {
    font-size: 11px;
    font-weight: 700;
    color: var(--text3, #9ca3af);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 6px;
}
.id-doc-notes-text {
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
    color: var(--text1, #1a202c);
    font-size: 14px;
    font-weight: 700;
    border: 1.5px solid var(--border, #e5e7eb);
    cursor: pointer;
}

/* ── Print Styles ─────────────────────────────────────────────────────────── */
@media print {
    @page {
        size: A4 portrait;
        margin: 12mm 15mm;
    }

    /* Hide everything except the document panel */
    .id-sidebar,
    .vh-grad-bar,
    .id-back,
    .modal-backdrop {
        display: none !important;
    }

    /* Collapse the two-column grid to a single column */
    .id-layout {
        display: block !important;
        padding: 0 !important;
    }
    .id-doc-wrap {
        overflow: visible !important;
    }

    /* Strip card chrome */
    .id-document {
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        min-width: 0 !important;
    }

    /* Preserve fill colours for the dark table header and highlighted rows */
    .id-items-table thead tr,
    .id-total-highlighted {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* Force background images (company logo) to be printed */
    .id-doc-logo-img,
    .id-doc-logo-inner {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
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
