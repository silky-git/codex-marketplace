<template>
    <div>
        <!-- Loading state -->
        <div v-if="loading" class="bv-loading">
            <div class="bv-spinner"></div>
            <span>{{ $t('hub.loadingBill') || 'Loading bill…' }}</span>
        </div>

        <!-- Not found / error -->
        <div v-else-if="fetchError || !bill" class="bv-not-found">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2" style="width:60px;height:60px;stroke:#d1d5db">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <path d="M14 2v6h6" />
                <path d="M8 13h8" />
                <path d="M8 17h6" />
            </svg>
            <p>{{ fetchError || ($t('hub.billNotFound') || 'Bill not found') }}</p>
            <nuxt-link :to="localePath('/vendor-hub/bills')" class="bv-btn pri">
                {{ $t('hub.backToBills') || 'Back to Bills' }}
            </nuxt-link>
        </div>

        <!-- Bill detail -->
        <div v-else class="bv-root">
            <div class="vh-grad-bar bv-a1"></div>

            <!-- Top bar (shown on mobile only) -->
            <div class="bv-topbar bv-a1">
                <nuxt-link :to="localePath('/vendor-hub/bills')" class="bv-back">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                        <path d="M19 12H5" /><path d="M12 19l-7-7 7-7" />
                    </svg>
                </nuxt-link>
                <div class="bv-topbar-title">
                    {{ $t('hub.billViewTitle') || 'Bill' }}: {{ bill.document_number || '#' + bill.id }}
                </div>
                <span class="bv-status-pill" :class="statusBadgeClass">{{ statusLabel }}</span>
            </div>

            <!-- Two-column layout -->
            <div class="bv-layout bv-a2">

                <!-- LEFT SIDEBAR -->
                <div class="bv-sidebar">
                    <!-- Head -->
                    <div class="bv-head">
                        <nuxt-link :to="localePath('/vendor-hub/bills')" class="bv-back-btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <path d="M19 12H5" /><path d="M12 19l-7-7 7-7" />
                            </svg>
                        </nuxt-link>
                        <div>
                            <div class="bv-title-row">
                                <h1 class="bv-title">
                                    {{ $t('hub.billViewTitle') || 'Bill' }}:
                                    {{ bill.document_number || '#' + bill.id }}
                                </h1>
                                <span class="bv-status-pill" :class="statusBadgeClass">{{ statusLabel }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Step: Details -->
                    <div class="bv-step">
                        <div class="bv-step-hd" @click="toggleStep('details')">
                            <div class="bv-step-title">{{ $t('hub.billStepDetails') || 'Details' }}</div>
                            <svg class="bv-chevron" :class="{ open: openSteps.details }" viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.details" class="bv-step-body">
                            <p class="bv-step-info">
                                <strong>{{ bill.contact_name || (bill.contact && bill.contact.name) || '—' }}</strong>
                                {{ $t('hub.billCreatedOn') || 'created on' }}
                                <strong>{{ formatDate(bill.issued_at || bill.created_at) }}</strong>
                            </p>
                            <div v-if="bill.contact_email" class="bv-step-meta">
                                {{ $t('hub.email') || 'Email' }}: {{ bill.contact_email }}
                            </div>
                            <div v-if="bill.contact_phone" class="bv-step-meta">
                                {{ $t('hub.phone') || 'Phone' }}: {{ bill.contact_phone }}
                            </div>
                        </div>
                    </div>

                    <!-- Step: Payment -->
                    <div class="bv-step">
                        <div class="bv-step-hd" @click="toggleStep('payment')">
                            <div class="bv-step-title">{{ $t('hub.billStepPayment') || 'Payment' }}</div>
                            <svg class="bv-chevron" :class="{ open: openSteps.payment }" viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.payment" class="bv-step-body">
                            <div class="bv-step-meta">
                                {{ $t('hub.status') || 'Status' }}: <span class="bv-status-link">{{ statusLabel }}</span>
                            </div>
                            <div class="bv-step-meta">
                                {{ $t('hub.amountPaid') || 'Amount Paid' }}:
                                <strong>{{ bill.currency_code || 'SAR' }} {{ formatMoney(amountPaid) }}</strong>
                            </div>
                            <div class="bv-step-meta">
                                {{ $t('hub.dueAmount') || 'Due Amount' }}:
                                <strong class="bv-due-highlight">{{ bill.currency_code || 'SAR' }} {{ formatMoney(dueAmount) }}</strong>
                            </div>
                            <div v-if="bill.received_at" class="bv-paid-banner">
                                ✓ {{ $t('hub.billReceivedOn') || 'Received on' }}
                                {{ formatDate(bill.received_at) }}
                            </div>
                        </div>
                    </div>

                    <!-- Step: Transactions -->
                    <div class="bv-step">
                        <div class="bv-step-hd" @click="toggleStep('transactions')">
                            <div class="bv-step-title">{{ $t('hub.billStepTransactions') || 'Transactions' }}</div>
                            <svg class="bv-chevron" :class="{ open: openSteps.transactions }" viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.transactions" class="bv-step-body">
                            <div v-if="!transactions.length" class="bv-step-meta">
                                {{ $t('hub.noTransactions') || 'No transactions recorded yet.' }}
                            </div>
                            <div v-for="txn in transactions" v-else :key="txn.id" class="bv-txn-row">
                                <div class="bv-txn-date">{{ formatDate(txn.paid_at || txn.created_at) }}</div>
                                <div class="bv-txn-amount">{{ bill.currency_code || 'SAR' }} {{ formatMoney(txn.amount) }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar action row -->
                    <div class="bv-sidebar-actions">
                        <button class="bv-btn pri bv-btn-sm" type="button" @click="$router.push(localePath('/vendor-hub/bills'))">
                            {{ $t('hub.backToBills') || 'Back to Bills' }}
                        </button>
                        <button class="bv-icon-btn" type="button" :title="$t('hub.view') || 'View'" @click="scrollToDoc">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                        <div class="bv-more-wrap">
                            <button class="bv-icon-btn" type="button" @click="showMore = !showMore">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <circle cx="5" cy="12" r="1.5" />
                                    <circle cx="12" cy="12" r="1.5" />
                                    <circle cx="19" cy="12" r="1.5" />
                                </svg>
                            </button>
                            <div v-if="showMore" class="bv-more-menu">
                                <button type="button" @click="showMore = false">{{ $t('hub.print') || 'Print' }}</button>
                                <button type="button" @click="showMore = false">{{ $t('hub.downloadPdf') || 'Download PDF' }}</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Document Preview -->
                <div class="bv-doc-wrap">
                    <div class="bv-document">
                        <!-- Company header -->
                        <div class="bv-doc-header">
                            <div class="bv-doc-company">
                                <div class="bv-doc-co-name">{{ companyName || $t('hub.companyName') || 'Company' }}</div>
                                <div class="bv-doc-co-line">{{ $t('hub.companyAddress') || '' }}</div>
                                <div class="bv-doc-co-line">{{ $t('hub.companyCountry') || '' }}</div>
                                <div class="bv-doc-co-vat">
                                    {{ $t('hub.vatNumber') || 'VAT Number' }}: {{ companyVat || $t('hub.companyVat') || '' }}
                                </div>
                            </div>
                            <div class="bv-doc-logo-box">
                                <img v-if="companyLogo" :src="companyLogo" :alt="companyName" class="bv-doc-logo-img" />
                                <div v-else class="bv-doc-logo-placeholder">
                                    <span class="bv-doc-logo-initials">{{ companyInitials }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Document title bar -->
                        <div class="bv-doc-title-bar">
                            {{ $t('hub.billDocTitle') || 'Bill' }}
                        </div>

                        <!-- Billing info -->
                        <div class="bv-doc-billing">
                            <div class="bv-doc-billing-left">
                                <div class="bv-doc-billing-label">
                                    {{ $t('hub.billFrom') || 'Bill From' }}
                                    <span class="bv-doc-billing-sublabel">فاتورة من</span>
                                </div>
                                <div class="bv-doc-billing-name">
                                    {{ bill.contact_name || (bill.contact && bill.contact.name) || '—' }}
                                </div>
                                <div v-if="contactFullAddress" class="bv-doc-billing-line">{{ contactFullAddress }}</div>
                                <div v-if="bill.contact_phone" class="bv-doc-billing-line">{{ bill.contact_phone }}</div>
                                <div v-if="bill.contact_email" class="bv-doc-billing-line">{{ bill.contact_email }}</div>
                            </div>
                            <div class="bv-doc-billing-right">
                                <div class="bv-doc-meta-row">
                                    <div class="bv-doc-meta-label">
                                        {{ $t('hub.billNumber') || 'Bill Number' }}
                                        <div class="bv-doc-meta-ar">رقم الفاتورة</div>
                                    </div>
                                    <div class="bv-doc-meta-val">{{ bill.document_number || '#' + bill.id }}</div>
                                </div>
                                <div class="bv-doc-meta-row">
                                    <div class="bv-doc-meta-label">
                                        {{ $t('hub.billDate') || 'Bill Date' }}
                                        <div class="bv-doc-meta-ar">تاريخ الفاتورة</div>
                                    </div>
                                    <div class="bv-doc-meta-val">{{ formatDate(bill.issued_at || bill.created_at) }}</div>
                                </div>
                                <div class="bv-doc-meta-row">
                                    <div class="bv-doc-meta-label">
                                        {{ $t('hub.billDueDate') || 'Due Date' }}
                                        <div class="bv-doc-meta-ar">تاريخ الاستحقاق</div>
                                    </div>
                                    <div class="bv-doc-meta-val">{{ formatDate(bill.due_at) }}</div>
                                </div>
                                <div v-if="bill.order_number" class="bv-doc-meta-row">
                                    <div class="bv-doc-meta-label">
                                        {{ $t('hub.orderNumber') || 'Order Number' }}
                                        <div class="bv-doc-meta-ar">رقم الطلب</div>
                                    </div>
                                    <div class="bv-doc-meta-val">{{ bill.order_number }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Items table -->
                        <div v-if="items.length" class="bv-items-wrap">
                            <table class="bv-items-table">
                                <thead>
                                    <tr>
                                        <th class="bv-th-num">#</th>
                                        <th>
                                            {{ $t('hub.quotationItemName') || 'Items' }}
                                            <div class="bv-th-ar">الأصناف</div>
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemQty') || 'Quantity' }}
                                            <div class="bv-th-ar">الكمية</div>
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemPrice') || 'Price' }}
                                            <div class="bv-th-ar">السعر</div>
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemTotal') || 'Amount' }}
                                            <div class="bv-th-ar">المبلغ</div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, idx) in items" :key="item.id || idx">
                                        <td class="bv-td-center">{{ idx + 1 }}</td>
                                        <td>
                                            <div class="bv-item-name">{{ itemName(item) }}</div>
                                            <div v-if="item.description" class="bv-item-desc">{{ item.description }}</div>
                                        </td>
                                        <td class="bv-td-center">{{ item.quantity || item.qty || 1 }}</td>
                                        <td class="bv-mono">
                                            <CurrencySymbol />{{ formatMoney(item.unit_price || item.price || 0) }}
                                        </td>
                                        <td class="bv-mono">
                                            <CurrencySymbol />{{ formatMoney(item.total || ((item.quantity || 1) * (item.unit_price || item.price || 0))) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Totals panel -->
                        <div class="bv-totals">
                            <div v-for="row in totalRows" :key="row.code" class="bv-total-row" :class="{ 'bv-total-grand': row.isGrand }">
                                <div class="bv-total-label">{{ row.label }}</div>
                                <div class="bv-total-val bv-mono">
                                    <CurrencySymbol />{{ formatMoney(row.amount) }}
                                </div>
                            </div>
                            <div class="bv-total-row">
                                <div class="bv-total-label">
                                    {{ $t('hub.amountPaid') || 'Amount Paid' }}
                                    <div class="bv-total-ar">مدفوع</div>
                                </div>
                                <div class="bv-total-val bv-mono">
                                    <CurrencySymbol />{{ formatMoney(amountPaid) }}
                                </div>
                            </div>
                            <div class="bv-total-row bv-total-due">
                                <div class="bv-total-label">
                                    {{ $t('hub.dueAmount') || 'Due Amount' }}
                                    <div class="bv-total-ar">المبلغ المستحق</div>
                                </div>
                                <div class="bv-total-val bv-mono bv-due-val">
                                    <CurrencySymbol />{{ formatMoney(dueAmount) }}
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div v-if="bill.notes" class="bv-doc-notes">
                            <div class="bv-doc-notes-label">{{ $t('hub.quotationNotes') || 'Notes' }}</div>
                            <div class="bv-doc-notes-text">{{ bill.notes }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorHubBillView',
    layout: 'vendor-hub',
    components: { CurrencySymbol },

    head() {
        return {
            title: (this.bill?.document_number || 'Bill') + ' — Vendor Hub'
        };
    },

    data() {
        return {
            loading: true,
            fetchError: null,
            bill: null,
            showMore: false,
            companyLogo: '',
            companyName: '',
            companyVat: '',
            openSteps: {
                details: true,
                payment: true,
                transactions: false
            }
        };
    },

    computed: {
        billId() {
            return this.$route.params.id;
        },
        computedStatus() {
            const s = (this.bill?.status || '').toLowerCase();
            if (s === 'cancelled') return 'cancelled';
            if (
                this.bill?.due_at &&
                new Date(this.bill.due_at) < new Date() &&
                s !== 'paid' && s !== 'received'
            ) {
                return 'overdue';
            }
            return s || 'draft';
        },
        statusLabel() {
            const map = {
                received:  this.$t('hub.billStatusReceived')  || 'Received',
                pending:   this.$t('hub.billStatusPending')   || 'Pending',
                paid:      this.$t('hub.billStatusPaid')      || 'Paid',
                draft:     this.$t('hub.billStatusDraft')     || 'Draft',
                overdue:   this.$t('hub.billStatusOverdue')   || 'Overdue',
                cancelled: this.$t('hub.billStatusCancelled') || 'Cancelled',
            };
            return map[this.computedStatus] || this.bill?.status || this.computedStatus;
        },
        statusBadgeClass() {
            return 'st-' + (this.computedStatus || 'draft');
        },
        companyInitials() {
            return (this.companyName || 'C')
                .split(/\s+/)
                .filter(Boolean)
                .slice(0, 2)
                .map(w => w[0]?.toUpperCase() || '')
                .join('');
        },
        contactFullAddress() {
            const parts = [
                this.bill?.contact_address,
                this.bill?.contact_city,
                this.bill?.contact_state,
                this.bill?.contact_zip_code,
                this.bill?.contact_country
            ].filter(Boolean);
            return parts.length ? parts.join(', ') : '';
        },
        items() {
            return Array.isArray(this.bill?.items) ? this.bill.items : [];
        },
        transactions() {
            return Array.isArray(this.bill?.transactions) ? this.bill.transactions : [];
        },
        subtotal() {
            if (this.bill?.amount_without_tax != null) return Number(this.bill.amount_without_tax);
            const entry = (this.bill?.totals || []).find(t => t.code === 'sub_total');
            return entry ? Number(entry.amount) : 0;
        },
        grandTotal() {
            if (this.bill?.amount != null) return Number(this.bill.amount);
            const entry = (this.bill?.totals || []).find(t => t.code === 'total');
            return entry ? Number(entry.amount) : 0;
        },
        amountPaid() {
            return Number(this.bill?.paid || 0);
        },
        dueAmount() {
            return this.grandTotal - this.amountPaid;
        },
        totalRows() {
            const labelMap = {
                sub_total:   this.$t('hub.quotationSubtotal') || 'Subtotal',
                tax:         this.$t('hub.vat') || 'Tax',
                vat:         this.$t('hub.vat') || 'Tax',
                discount:    this.$t('hub.quotationDiscount') || 'Discount',
                total:       this.$t('hub.poTotal') || 'Total',
                grand_total: this.$t('hub.poTotal') || 'Total',
            };
            const apiTotals = this.bill?.totals || [];
            if (apiTotals.length) {
                return apiTotals.map(row => ({
                    code: row.code,
                    label: labelMap[row.code] || row.name || row.title,
                    amount: row.amount,
                    isGrand: row.code === 'total' || row.code === 'grand_total'
                }));
            }
            return [
                { code: 'total', label: this.$t('hub.poTotal') || 'Total', amount: this.grandTotal, isGrand: true }
            ];
        }
    },

    async mounted() {
        if (process.client) {
            this.companyLogo = localStorage.getItem('imgUrlCompany') || '';
            this.companyName = localStorage.getItem('CompanyName') || '';
            this.companyVat = localStorage.getItem('CompanyVat') || '';
        }
        const id = this.$route.params.id;
        if (!id) {
            this.fetchError = this.$t('hub.billNotFound') || 'Bill not found';
            this.loading = false;
            return;
        }
        try {
            const response = await this.$store.dispatch('vendorBills/fetchBill', { billId: id });
            const data = response.data;
            this.bill = data?.data?.data || data?.data || data || null;
        } catch (error) {
            this.fetchError =
                error.response?.data?.message ||
                error.message ||
                (this.$t('hub.billNotFound') || 'Bill not found');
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
                    this.$i18n?.locale === 'ar' ? 'ar-SA' : 'en-US',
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
                return name[this.$i18n?.locale === 'ar' ? 'ar-SA' : 'en-GB'] || name['en-GB'] || Object.values(name)[0] || '—';
            }
            return name || '—';
        },
        scrollToDoc() {
            this.$nextTick(() => {
                const el = this.$el.querySelector('.bv-document');
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }
    }
};
</script>

<style scoped>
/* ── Animations ── */
.bv-a1 { animation: bvFade 0.28s ease both; }
.bv-a2 { animation: bvFade 0.32s 0.05s ease both; }
@keyframes bvFade {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ── Loading / Not found ── */
.bv-loading {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; min-height: 300px; gap: 14px;
    color: #9ca3af; font-size: 14px;
}
.bv-spinner {
    width: 32px; height: 32px;
    border: 3px solid #e5e7eb; border-top-color: #134f88;
    border-radius: 50%; animation: bvSpin 0.75s linear infinite;
}
@keyframes bvSpin { to { transform: rotate(360deg); } }
.bv-not-found {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; min-height: 300px;
    gap: 16px; text-align: center; color: #9ca3af; padding: 40px;
}

/* ── Root ── */
.bv-root { display: flex; flex-direction: column; }
.bv-topbar { display: none; }

/* ── Layout ── */
.bv-layout {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 20px;
    align-items: start;
    padding: 0 20px 40px;
}
@media (max-width: 900px) {
    .bv-layout { grid-template-columns: 1fr; }
    .bv-topbar { display: flex; align-items: center; gap: 10px; padding: 14px 20px 0; }
    .bv-topbar-title { font-size: 15px; font-weight: 700; color: #111827; }
    .bv-head { display: none; }
}

/* ── Sidebar ── */
.bv-sidebar {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19,79,136,.07);
    overflow: hidden;
    position: sticky;
    top: 20px;
}
.bv-head {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 18px 18px 14px;
    border-bottom: 1px solid #f3f4f6;
}
.bv-back-btn {
    display: flex; align-items: center; justify-content: center;
    width: 28px; height: 28px; border-radius: 8px;
    background: #f5f7ff; border: 1.5px solid #e5e7eb;
    flex-shrink: 0; margin-top: 2px; text-decoration: none;
    transition: all .15s;
}
.bv-back-btn:hover { border-color: #134f88; background: #fff; }
.bv-back-btn svg { width: 13px; height: 13px; stroke: #134f88; }
.bv-title-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.bv-title { font-size: 13.5px; font-weight: 700; color: #134f88; margin: 0; }

/* ── Status pills ── */
.bv-status-pill {
    padding: 3px 10px; border-radius: 20px;
    font-size: 11px; font-weight: 700; display: inline-block;
}
.st-received  { background: #edfaf5; color: #0db889; }
.st-pending   { background: #fff8ed; color: #c2410c; }
.st-paid      { background: #d1fae5; color: #065f46; }
.st-draft     { background: #eaf7f8; color: #49b8bf; }
.st-overdue   { background: #fee2e2; color: #991b1b; }
.st-cancelled { background: #fff0f1; color: #cf1020; }

/* ── Accordion steps ── */
.bv-step { border-bottom: 1px solid #f3f4f6; }
.bv-step:last-of-type { border-bottom: none; }
.bv-step-hd {
    display: flex; align-items: center; justify-content: space-between;
    padding: 13px 18px; cursor: pointer; user-select: none;
    transition: background .12s;
}
.bv-step-hd:hover { background: #f8fafc; }
.bv-step-title { font-size: 13px; font-weight: 600; color: #111827; }
.bv-chevron { width: 16px; height: 16px; stroke: #9ca3af; transition: transform .2s; }
.bv-chevron.open { transform: rotate(180deg); }
.bv-step-body { padding: 4px 18px 14px; }
.bv-step-info { font-size: 12.5px; color: #6b7280; line-height: 1.6; margin: 0 0 8px; }
.bv-step-meta { font-size: 12.5px; color: #6b7280; margin-bottom: 6px; }
.bv-status-link { color: #134f88; font-weight: 600; }
.bv-due-highlight { color: #134f88; }
.bv-paid-banner {
    margin-top: 8px; padding: 8px 12px; border-radius: 8px;
    background: #edfaf5; color: #065f46; font-size: 12.5px; font-weight: 600;
}

/* ── Transaction rows ── */
.bv-txn-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 6px 0; border-bottom: 1px solid #f3f4f6;
    font-size: 12.5px; color: #374151;
}
.bv-txn-row:last-child { border-bottom: none; }
.bv-txn-date { color: #6b7280; }
.bv-txn-amount { font-weight: 700; font-family: var(--font-mono, monospace); }

/* ── Sidebar action row ── */
.bv-sidebar-actions {
    display: flex; align-items: center; gap: 8px;
    padding: 14px 18px; border-top: 1px solid #f3f4f6;
    background: #fafbfc;
}
.bv-icon-btn {
    width: 32px; height: 32px; border-radius: 8px;
    background: #fff; border: 1.5px solid #e5e7eb;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: all .12s; flex-shrink: 0;
}
.bv-icon-btn svg { width: 14px; height: 14px; stroke: #6b7280; }
.bv-icon-btn:hover { border-color: #134f88; }
.bv-icon-btn:hover svg { stroke: #134f88; }
.bv-more-wrap { position: relative; }
.bv-more-menu {
    position: absolute; right: 0; bottom: calc(100% + 4px);
    background: #fff; border: 1px solid #e5e7eb;
    border-radius: 11px; box-shadow: 0 8px 24px rgba(2,29,165,.12);
    z-index: 200; min-width: 150px; overflow: hidden;
}
.bv-more-menu button {
    display: block; width: 100%; padding: 9px 15px;
    font-size: 13px; color: #1a202c; background: none;
    border: none; cursor: pointer; text-align: start;
}
.bv-more-menu button:hover { background: #f8fafc; }

/* ── Buttons ── */
.bv-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; border-radius: 10px; font-size: 12.5px;
    font-weight: 600; border: none; cursor: pointer; text-decoration: none;
    transition: all .15s; white-space: nowrap;
}
.bv-btn-sm { padding: 7px 13px; font-size: 12px; }
.bv-btn.pri { background: linear-gradient(135deg, #134f88, #1a6bad); color: #fff; }
.bv-btn.pri:hover { background: linear-gradient(135deg, #0f3d6b, #134f88); }

/* ── Back button (mobile topbar) ── */
.bv-back {
    display: flex; align-items: center; justify-content: center;
    width: 30px; height: 30px; border-radius: 8px;
    background: #f5f7ff; border: 1.5px solid #e5e7eb;
    flex-shrink: 0; text-decoration: none; transition: all .15s;
}
.bv-back svg { width: 14px; height: 14px; stroke: #134f88; }

/* ── Document wrapper ── */
.bv-doc-wrap { min-width: 0; }
.bv-document {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19,79,136,.06);
    overflow: hidden;
}

/* ── Company header ── */
.bv-doc-header {
    display: flex; align-items: flex-start; justify-content: space-between;
    padding: 28px 32px 20px; gap: 20px;
}
.bv-doc-co-name { font-size: 18px; font-weight: 700; color: #111827; margin-bottom: 4px; }
.bv-doc-co-line { font-size: 13px; color: #6b7280; line-height: 1.6; }
.bv-doc-co-vat  { font-size: 13px; color: #6b7280; margin-top: 6px; }

.bv-doc-logo-box {
    width: 80px; height: 80px; border: 1.5px solid #e5e7eb;
    border-radius: 10px; display: flex; flex-direction: column;
    align-items: center; justify-content: center; flex-shrink: 0;
    background: #f8fafc; overflow: hidden;
}
.bv-doc-logo-img { width: 100%; height: 100%; object-fit: contain; }
.bv-doc-logo-placeholder { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; }
.bv-doc-logo-initials { font-size: 22px; font-weight: 800; color: #134f88; }

/* ── Title bar ── */
.bv-doc-title-bar {
    text-align: center; font-size: 17px; font-weight: 700;
    color: #111827; padding: 12px 32px;
    border-top: 1px solid #f3f4f6; border-bottom: 1px solid #f3f4f6;
}

/* ── Billing ── */
.bv-doc-billing {
    display: flex; justify-content: space-between; gap: 32px;
    padding: 20px 32px; flex-wrap: wrap;
}
.bv-doc-billing-label { font-size: 12px; font-weight: 700; color: #111827; }
.bv-doc-billing-sublabel { font-size: 11px; color: #9ca3af; margin-left: 6px; }
.bv-doc-billing-name { font-size: 14px; font-weight: 700; color: #111827; margin-bottom: 2px; margin-top: 6px; }
.bv-doc-billing-line { font-size: 12.5px; color: #6b7280; }

.bv-doc-billing-right { display: flex; flex-direction: column; gap: 6px; min-width: 230px; }
.bv-doc-meta-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
.bv-doc-meta-label { font-size: 12px; color: #6b7280; }
.bv-doc-meta-ar { font-size: 10.5px; color: #b0b8cc; }
.bv-doc-meta-val { font-size: 13px; font-weight: 700; color: #111827; white-space: nowrap; font-family: var(--font-mono, monospace); }

/* ── Items table ── */
.bv-items-wrap { overflow-x: auto; border-top: 1px solid #f3f4f6; }
.bv-items-table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
.bv-items-table thead { background: #f8fafc; }
.bv-items-table th {
    padding: 10px 14px; text-align: start;
    font-size: 11px; font-weight: 700; color: #9ca3af;
    border-bottom: 1px solid #e5e7eb; white-space: nowrap;
}
.bv-th-ar { font-size: 10px; font-weight: 400; color: #c0c9db; margin-top: 1px; }
.bv-th-num { width: 36px; text-align: center; }
.bv-items-table td { padding: 13px 14px; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
.bv-items-table tr:last-child td { border-bottom: none; }
.bv-td-center { text-align: center; color: #374151; }
.bv-item-name { font-weight: 600; color: #111827; }
.bv-item-desc { font-size: 11.5px; color: #9ca3af; margin-top: 2px; }
.bv-mono { font-family: var(--font-mono, monospace); font-weight: 700; text-align: end; }

/* ── Totals ── */
.bv-totals { display: flex; flex-direction: column; align-items: flex-end; padding: 16px 32px 24px; gap: 0; }
.bv-total-row {
    display: flex; justify-content: space-between; align-items: flex-start;
    width: 320px; padding: 7px 0;
    border-bottom: 1px solid #f3f4f6;
}
.bv-total-row:last-child { border-bottom: none; }
.bv-total-label { font-size: 12.5px; color: #6b7280; }
.bv-total-ar { font-size: 10.5px; color: #b0b8cc; margin-top: 1px; }
.bv-total-val { font-size: 13px; font-weight: 600; color: #374151; }
.bv-total-grand { border-top: 2px solid #e5e7eb; margin-top: 4px; }
.bv-total-grand .bv-total-label { font-weight: 700; color: #111827; }
.bv-total-grand .bv-total-val { font-size: 14px; font-weight: 800; color: #111827; }
.bv-total-due .bv-due-val { color: #134f88; font-size: 14px; font-weight: 800; }

/* ── Notes ── */
.bv-doc-notes { padding: 16px 32px 24px; border-top: 1px solid #f3f4f6; }
.bv-doc-notes-label { font-size: 11.5px; font-weight: 700; color: #9ca3af; text-transform: uppercase; margin-bottom: 6px; }
.bv-doc-notes-text { font-size: 13px; color: #374151; line-height: 1.6; }
</style>
