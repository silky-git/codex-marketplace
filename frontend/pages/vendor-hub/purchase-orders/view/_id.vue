<template>
    <div>
        <!-- Loading -->
        <div v-if="loading" class="pod-loading">
            <div class="pod-spinner"></div>
            <span>{{ $t('hub.loadingPurchaseOrders') }}</span>
        </div>

        <!-- Error / not found -->
        <div v-else-if="fetchError || !po" class="pod-not-found">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2" style="width:60px;height:60px;stroke:#d1d5db">
                <path d="M9 6h11"/><path d="M9 12h11"/><path d="M9 18h11"/>
                <path d="M4 6h.01"/><path d="M4 12h.01"/><path d="M4 18h.01"/>
            </svg>
            <p>{{ fetchError || $t('hub.noPurchaseOrders') }}</p>
            <nuxt-link :to="localePath('/vendor-hub/purchase-orders')" class="pod-btn pri">
                {{ $t('hub.backToPurchaseOrders') || 'Back to Purchase Orders' }}
            </nuxt-link>
        </div>

        <!-- Detail view -->
        <div v-else class="pod-root">
            <div class="vh-grad-bar pod-a1"></div>

            <!-- Top bar (shown on mobile only; desktop uses sidebar) -->
            <div class="pod-topbar pod-a1">
                <nuxt-link :to="localePath('/vendor-hub/purchase-orders')" class="pod-back">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                        <path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/>
                    </svg>
                </nuxt-link>
                <div class="pod-topbar-title">
                    {{ $t('hub.purchaseOrderViewTitle') || 'Purchase Order' }}: {{ po.document_number || '#' + po.id }}
                </div>
                <span class="pod-status-pill" :class="statusBadgeClass">{{ statusLabel }}</span>
            </div>

            <!-- Two-column layout -->
            <div class="pod-layout pod-a2">
                <!-- ── LEFT SIDEBAR ── -->
                <div class="pod-sidebar">
                    <!-- Head: back + title + status -->
                    <div class="pod-head">
                        <nuxt-link :to="localePath('/vendor-hub/purchase-orders')" class="pod-back-btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/>
                            </svg>
                        </nuxt-link>
                        <div>
                            <div class="pod-title-row">
                                <h1 class="pod-title">
                                    {{ $t('hub.purchaseOrderViewTitle') || 'Purchase Order' }}:
                                    {{ po.document_number || '#' + po.id }}
                                </h1>
                                <span class="pod-status-pill" :class="statusBadgeClass">{{ statusLabel }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Step: Create -->
                    <div class="pod-step">
                        <div class="pod-step-hd" @click="toggleStep('create')">
                            <div class="pod-step-title">{{ $t('hub.poStepCreate') || 'Create' }}</div>
                            <svg class="pod-chevron" :class="{ open: openSteps.create }" viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <polyline points="18 15 12 9 6 15"/>
                            </svg>
                        </div>
                        <div v-if="openSteps.create" class="pod-step-body">
                            <p class="pod-step-info">
                                <strong>{{ createdByName }}</strong>
                                {{ $t('hub.poCreatedThisOn') || 'created this invoice on' }}<br/>
                                <nuxt-link
                                    :to="localePath('/vendor-hub/purchase-orders/view/' + poId)"
                                    class="pod-date-link"
                                >
                                    {{ formatDate(po.issued_at || po.date) }}
                                </nuxt-link>
                                <button class="pod-link-btn" type="button" @click="goEdit">
                                    {{ $t('hub.edit') || 'Edit' }}
                                </button>
                            </p>
                        </div>
                    </div>

                    <!-- Step: Send -->
                    <div class="pod-step">
                        <div class="pod-step-hd" @click="toggleStep('send')">
                            <div class="pod-step-title">{{ $t('hub.poStepSend') || 'Send' }}</div>
                            <svg class="pod-chevron" :class="{ open: openSteps.send }" viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <polyline points="18 15 12 9 6 15"/>
                            </svg>
                        </div>
                        <div v-if="openSteps.send" class="pod-step-body">
                            <div class="pod-step-meta">
                                {{ $t('hub.lastSent') || 'Last Sent' }}
                                {{ po.sent_at ? formatDate(po.sent_at) : '—' }}
                            </div>
                            <div class="pod-step-btns">
                                <button
                                    class="pod-btn pri"
                                    type="button"
                                    :disabled="actionLoading === 'send'"
                                    @click="doSendEmail"
                                >
                                    <span v-if="actionLoading === 'send'" class="pod-spinner-sm"></span>
                                    {{ $t('hub.sendEmail') || 'Send Email' }}
                                </button>
                                <button
                                    class="pod-btn ghost"
                                    type="button"
                                    :disabled="actionLoading === 'markSent'"
                                    @click="doMarkSent"
                                >
                                    <span v-if="actionLoading === 'markSent'" class="pod-spinner-sm"></span>
                                    {{ $t('hub.markSent') || 'Mark Sent' }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step: Confirm -->
                    <div class="pod-step">
                        <div class="pod-step-hd" @click="toggleStep('confirm')">
                            <div class="pod-step-title">{{ $t('hub.poStepConfirm') || 'Confirm' }}</div>
                            <svg class="pod-chevron" :class="{ open: openSteps.confirm }" viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <polyline points="18 15 12 9 6 15"/>
                            </svg>
                        </div>
                        <div v-if="openSteps.confirm" class="pod-step-body">
                            <div class="pod-step-meta">
                                {{ $t('hub.status') }}: <nuxt-link :to="localePath('/vendor-hub/purchase-orders/view/' + poId)" class="pod-status-link">{{ statusLabel }}</nuxt-link>
                            </div>
                            <div class="pod-step-btns">
                                <button
                                    v-if="computedStatus !== 'approved' && computedStatus !== 'received' && computedStatus !== 'cancelled'"
                                    class="pod-btn pri"
                                    type="button"
                                    :disabled="actionLoading === 'approve'"
                                    @click="doApprove"
                                >
                                    <span v-if="actionLoading === 'approve'" class="pod-spinner-sm"></span>
                                    {{ $t('hub.poMarkIssued') || 'Mark Issued' }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step: Convert -->
                    <div class="pod-step">
                        <div class="pod-step-hd" @click="toggleStep('convert')">
                            <div class="pod-step-title">{{ $t('hub.poStepConvert') || 'Convert' }}</div>
                            <svg class="pod-chevron" :class="{ open: openSteps.convert }" viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <polyline points="18 15 12 9 6 15"/>
                            </svg>
                        </div>
                        <div v-if="openSteps.convert" class="pod-step-body">
                            <div class="pod-step-meta">
                                {{ $t('hub.status') }}: <nuxt-link :to="localePath('/vendor-hub/invoices')" class="pod-status-link">{{ $t('hub.poNotBilled') || 'Not billed' }}</nuxt-link>
                            </div>
                            <div class="pod-step-btns">
                                <button
                                    class="pod-btn pri"
                                    type="button"
                                    :disabled="actionLoading === 'bill'"
                                    @click="doConvertToBill"
                                >
                                    <span v-if="actionLoading === 'bill'" class="pod-spinner-sm"></span>
                                    {{ $t('hub.poConvertToBill') || 'Convert to Bill' }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar action row: New + Edit + View + ⋯ -->
                    <div class="pod-sidebar-actions">
                        <button class="pod-btn pri pod-btn-sm" type="button" @click="$router.push(localePath('/vendor-hub/purchase-orders'))">
                            {{ $t('hub.newPurchaseOrder') || 'New Purchase Order' }}
                        </button>
                        <button class="pod-icon-btn" type="button" :title="$t('hub.edit')" @click="goEdit">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/>
                            </svg>
                        </button>
                        <button class="pod-icon-btn" type="button" :title="$t('hub.view') || 'View'" @click="scrollToDoc">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                        <div class="pod-more-wrap">
                            <button class="pod-icon-btn" type="button" @click="showMore = !showMore">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <circle cx="5" cy="12" r="1.5"/>
                                    <circle cx="12" cy="12" r="1.5"/>
                                    <circle cx="19" cy="12" r="1.5"/>
                                </svg>
                            </button>
                            <div v-if="showMore" class="pod-more-menu">
                                <button type="button" @click="showMore = false">{{ $t('hub.print') || 'Print' }}</button>
                                <button type="button" @click="showMore = false">{{ $t('hub.downloadPdf') || 'Download PDF' }}</button>
                                <div class="pod-menu-div"></div>
                                <button type="button" class="danger" @click="confirmDelete = true; showMore = false">{{ $t('hub.delete') || 'Delete' }}</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── RIGHT: Document ── -->
                <div class="pod-doc-wrap">
                    <div class="pod-document">
                        <!-- Company header -->
                        <div class="pod-doc-header">
                            <div class="pod-doc-company">
                                <div class="pod-doc-co-name">{{ companyName || 'XLK Steel' }}</div>
                                <div class="pod-doc-co-line">Riyadh, 29 road, ko #094</div>
                                <div class="pod-doc-co-line">Saudi Arabia</div>
                                <div class="pod-doc-co-vat">
                                    {{ $t('hub.vatNumber') || 'VAT Number' }}: {{ companyVat || '1003400034343' }}
                                </div>
                            </div>
                            <div class="pod-doc-logo-box">
                                <img v-if="companyLogo" :src="companyLogo" :alt="companyName" class="pod-doc-logo-img" />
                                <div v-else class="pod-doc-logo-placeholder">
                                    <span class="pod-doc-logo-initials">{{ companyInitials }}</span>
                                    <div class="pod-doc-logo-label">{{ companyName || 'Steel Logo' }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Document title bar -->
                        <div class="pod-doc-title-bar">
                            {{ $t('hub.purchaseOrderDocTitle') || 'Purchase Order' }}
                        </div>

                        <!-- Billing info -->
                        <div class="pod-doc-billing">
                            <div class="pod-doc-billing-left">
                                <div class="pod-doc-billing-label">
                                    {{ $t('hub.purchaseOrderTo') || 'Purchase Order To' }}
                                    <span class="pod-doc-billing-sublabel">أمر الشراء إلى</span>
                                </div>
                                <div class="pod-doc-billing-name">{{ po.contact_name || (po.contact && po.contact.name) || '—' }}</div>
                                <div v-if="contactFullAddress" class="pod-doc-billing-line">{{ contactFullAddress }}</div>
                                <div v-if="po.contact_phone" class="pod-doc-billing-line">{{ po.contact_phone }}</div>
                                <div v-if="po.contact_email" class="pod-doc-billing-line">{{ po.contact_email }}</div>
                            </div>
                            <div class="pod-doc-billing-right">
                                <div class="pod-doc-meta-row">
                                    <div class="pod-doc-meta-label">
                                        {{ $t('hub.purchaseOrderNo') || 'Purchase Order Number' }}
                                        <div class="pod-doc-meta-ar">رقم أمر الشراء</div>
                                    </div>
                                    <div class="pod-doc-meta-val">{{ po.document_number || po.no || '#' + po.id }}</div>
                                </div>
                                <div class="pod-doc-meta-row">
                                    <div class="pod-doc-meta-label">
                                        {{ $t('hub.purchaseOrderDate') || 'Purchase Order Date' }}
                                        <div class="pod-doc-meta-ar">تاريخ أمر الشراء</div>
                                    </div>
                                    <div class="pod-doc-meta-val">{{ formatDate(po.issued_at || po.date) }}</div>
                                </div>
                                <div class="pod-doc-meta-row">
                                    <div class="pod-doc-meta-label">
                                        {{ $t('hub.purchaseOrderEta') || 'Due Date' }}:
                                        <div class="pod-doc-meta-ar">تاريخ الاستحقاق</div>
                                    </div>
                                    <div class="pod-doc-meta-val">{{ formatDate(po.due_at) }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Items table -->
                        <div v-if="items.length" class="pod-items-wrap">
                            <table class="pod-items-table">
                                <thead>
                                    <tr>
                                        <th class="pod-th-num">#</th>
                                        <th>
                                            {{ $t('hub.quotationItemName') || 'Items' }}
                                            <div class="pod-th-ar">الأصناف</div>
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemQty') || 'Quantity' }}
                                            <div class="pod-th-ar">الكمية</div>
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemPrice') || 'Price' }}
                                            <div class="pod-th-ar">السعر</div>
                                        </th>
                                        <th>
                                            {{ $t('hub.poSubtotalCol') || 'Subtotal' }}
                                            <div class="pod-th-ar">المجموع الجزئي</div>
                                        </th>
                                        <th>
                                            {{ $t('hub.poVatRateCol') || 'VAT Rate' }}
                                            <div class="pod-th-ar">معدل الضريبة</div>
                                        </th>
                                        <th>
                                            {{ $t('hub.poVatCol') || 'VAT' }}
                                            <div class="pod-th-ar">الضريبة</div>
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemTotal') || 'Amount' }}
                                            <div class="pod-th-ar">المبلغ</div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, idx) in items" :key="item.id || idx">
                                        <td class="pod-td-center">{{ idx + 1 }}</td>
                                        <td>
                                            <div class="pod-item-name">{{ itemName(item) }}</div>
                                            <div v-if="item.description || item.grade" class="pod-item-desc">
                                                {{ item.description || item.grade }}
                                            </div>
                                        </td>
                                        <td class="pod-td-center">{{ item.quantity || item.qty || 1 }}</td>
                                        <td class="pod-mono">
                                            <CurrencySymbol />{{ formatMoney(item.unit_price || item.price || 0) }}
                                        </td>
                                        <td class="pod-mono">
                                            <CurrencySymbol />{{ formatMoney(itemSubtotal(item)) }}
                                        </td>
                                        <td class="pod-td-center">
                                            {{ item.vat_rate != null ? item.vat_rate + '%' : (item.tax_rate != null ? item.tax_rate + '%' : '15%') }}
                                        </td>
                                        <td class="pod-mono">
                                            <CurrencySymbol />{{ formatMoney(itemVat(item)) }}
                                        </td>
                                        <td class="pod-mono">
                                            <CurrencySymbol />{{ formatMoney(itemTotal(item)) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Totals panel -->
                        <div class="pod-totals">
                            <div class="pod-total-row">
                                <div class="pod-total-label">
                                    {{ $t('hub.quotationSubtotal') || 'Subtotal' }}
                                    <div class="pod-total-ar">المجموع الفرعي</div>
                                </div>
                                <div class="pod-total-val pod-mono"><CurrencySymbol />{{ formatMoney(subtotal) }}</div>
                            </div>
                            <div v-if="discount > 0" class="pod-total-row">
                                <div class="pod-total-label">
                                    {{ $t('hub.poDiscount') || 'Discount' }}
                                    <div class="pod-total-ar">الخصم</div>
                                </div>
                                <div class="pod-total-val pod-mono"><CurrencySymbol />{{ formatMoney(discount) }}</div>
                            </div>
                            <div v-if="vatAmount > 0" class="pod-total-row">
                                <div class="pod-total-label">
                                    {{ $t('hub.poVat') || 'Tax' }}
                                    <div class="pod-total-ar">الضريبة</div>
                                </div>
                                <div class="pod-total-val pod-mono"><CurrencySymbol />{{ formatMoney(vatAmount) }}</div>
                            </div>
                            <div class="pod-total-row pod-total-grand">
                                <div class="pod-total-label">
                                    {{ $t('hub.poTotal') || 'Total' }}
                                    <div class="pod-total-ar">الإجمالي</div>
                                </div>
                                <div class="pod-total-val pod-mono"><CurrencySymbol />{{ formatMoney(grandTotal) }}</div>
                            </div>
                            <div class="pod-total-row">
                                <div class="pod-total-label">
                                    {{ $t('hub.poAmountPaid') || 'Amount Paid' }}
                                    <div class="pod-total-ar">مدفوع</div>
                                </div>
                                <div class="pod-total-val pod-mono"><CurrencySymbol />{{ formatMoney(amountPaid) }}</div>
                            </div>
                            <div class="pod-total-row pod-total-due">
                                <div class="pod-total-label">
                                    {{ $t('hub.dueAmount') || 'Due Amount' }}
                                    <div class="pod-total-ar">المبلغ المستحق</div>
                                </div>
                                <div class="pod-total-val pod-mono pod-due-val"><CurrencySymbol />{{ formatMoney(dueAmount) }}</div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div v-if="po.notes" class="pod-doc-notes">
                            <div class="pod-doc-notes-label">{{ $t('hub.quotationNotes') || 'Notes' }}</div>
                            <div class="pod-doc-notes-text">{{ po.notes }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete confirmation modal -->
            <div v-if="confirmDelete" class="pod-modal-backdrop" @click.self="confirmDelete = false">
                <div class="pod-modal-box">
                    <div class="pod-modal-icon-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" class="pod-modal-icon">
                            <circle cx="12" cy="12" r="9"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                    <h3 class="pod-modal-title">{{ $t('hub.poDeleteTitle') || 'Delete Purchase Order' }}</h3>
                    <p class="pod-modal-sub">
                        {{ $t('hub.poDeleteBody') || 'Are you sure you want to delete' }}
                        <strong>{{ po.document_number || '#' + po.id }}</strong>?
                    </p>
                    <div class="pod-modal-actions">
                        <button class="pod-btn-delete" type="button" @click="doDelete">{{ $t('hub.delete') || 'Delete' }}</button>
                        <button class="pod-btn-cancel" type="button" @click="confirmDelete = false">{{ $t('hub.cancel') || 'Cancel' }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorHubPurchaseOrderView',
    layout: 'vendor-hub',
    components: { CurrencySymbol },

    head() {
        return {
            title: (this.po?.document_number || 'Purchase Order') + ' — Vendor Hub'
        };
    },

    data() {
        return {
            loading: true,
            fetchError: null,
            po: null,
            showMore: false,
            confirmDelete: false,
            actionLoading: null,
            companyLogo: '',
            companyName: '',
            companyVat: '',
            openSteps: {
                create: true,
                send: true,
                confirm: true,
                convert: true
            }
        };
    },

    computed: {
        poId() {
            return this.$route.params.id;
        },
        computedStatus() {
            return (this.po?.status || 'draft').toLowerCase();
        },
        statusLabel() {
            const map = {
                open: this.$t('hub.purchaseOrderStatusOpen'),
                pending: this.$t('hub.purchaseOrderStatusPending'),
                approved: this.$t('hub.purchaseOrderStatusApproved'),
                received: this.$t('hub.purchaseOrderStatusReceived'),
                cancelled: this.$t('hub.purchaseOrderStatusCancelled'),
                billed: this.$t('hub.purchaseOrderStatusBilled') || 'Billed',
                draft: this.$t('hub.purchaseOrderStatusDraft') || 'Draft'
            };
            return map[this.computedStatus] || this.po?.status || this.computedStatus;
        },
        statusBadgeClass() {
            return 'st-' + (this.computedStatus || 'draft');
        },
        companyInitials() {
            return (this.companyName || 'XLK Steel')
                .split(/\s+/)
                .filter(Boolean)
                .slice(0, 2)
                .map(w => w[0]?.toUpperCase() || '')
                .join('');
        },
        createdByName() {
            return this.po?.created_by_name || localStorage.getItem('CompanyName') || 'Merchant Demo';
        },
        /** Build a full contact address string from the API fields */
        contactFullAddress() {
            const parts = [
                this.po?.contact_address,
                this.po?.contact_city,
                this.po?.contact_state,
                this.po?.contact_zip_code,
                this.po?.contact_country
            ].filter(Boolean);
            return parts.length ? parts.join(', ') : '';
        },
        /** Items from the API (if attached later) */
        items() {
            return Array.isArray(this.po?.items) ? this.po.items : [];
        },
        /** Subtotal — use API sub_total field, fallback to amount_without_tax or totals_sorted */
        subtotal() {
            if (this.po?.sub_total != null) return Number(this.po.sub_total);
            if (this.po?.amount_without_tax != null) return Number(this.po.amount_without_tax);
            const entry = (this.po?.totals_sorted || this.po?.totals || []).find(t => t.code === 'sub_total');
            return entry ? Number(entry.amount) : 0;
        },
        /** Discount from the API */
        discount() {
            return Number(this.po?.discount || 0);
        },
        /** Tax amount from the API */
        vatAmount() {
            return Number(this.po?.total_tax_amount || 0);
        },
        /** Grand total — use API grand_total or total field or totals_sorted */
        grandTotal() {
            if (this.po?.grand_total != null) return Number(this.po.grand_total);
            if (this.po?.total != null) return Number(this.po.total);
            if (this.po?.amount != null) return Number(this.po.amount);
            const entry = (this.po?.totals_sorted || this.po?.totals || []).find(t => t.code === 'total');
            return entry ? Number(entry.amount) : 0;
        },
        /** Amount paid from the API */
        amountPaid() {
            return Number(this.po?.paid || 0);
        },
        /** Due amount = grand_total - paid */
        dueAmount() {
            return this.grandTotal - this.amountPaid;
        },
        /** Currency code from the API */
        currencyCode() {
            return this.po?.currency_code || 'SAR';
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
            this.fetchError = this.$t('hub.noPurchaseOrders');
            this.loading = false;
            return;
        }
        try {
            const response = await this.$store.dispatch(
                'vendorPurchaseOrders/fetchPurchaseOrder',
                { purchaseOrderId: id }
            );
            const data = response.data;
            this.po = data?.data || data || null;
        } catch (error) {
            this.fetchError =
                error.response?.data?.message ||
                error.message ||
                this.$t('hub.noPurchaseOrders');
        } finally {
            this.loading = false;
        }
    },

    methods: {
        toggleStep(key) {
            this.$set(this.openSteps, key, !this.openSteps[key]);
        },
        goEdit() {
            this.$router.push(this.localePath(`/vendor-hub/purchase-orders/edit/${this.poId}`));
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
                return name[this.$i18n.locale === 'ar' ? 'ar-SA' : 'en-GB'] || name['en-GB'] || Object.values(name)[0] || '—';
            }
            return name || '—';
        },
        itemSubtotal(item) {
            return Number(item.subtotal || ((item.quantity || item.qty || 1) * (item.unit_price || item.price || 0)));
        },
        itemVat(item) {
            const sub = this.itemSubtotal(item);
            const rate = Number(item.vat_rate ?? item.tax_rate ?? 15) / 100;
            return sub * rate;
        },
        itemTotal(item) {
            return this.itemSubtotal(item) + this.itemVat(item);
        },
        async doSendEmail() {
            this.actionLoading = 'send';
            try {
                await this.$store.dispatch('vendorPurchaseOrders/markIssued', {
                    purchaseOrderId: this.poId
                });
                this.$toastify?.({ text: this.$t('hub.poSentSuccess') || 'Purchase order sent.', type: 'success' });
                this.po = { ...this.po, sent_at: new Date().toISOString() };
            } catch {
                this.$toastify?.({ text: this.$t('hub.poSentError') || 'Failed to send.', type: 'error' });
            } finally {
                this.actionLoading = null;
            }
        },
        async doMarkSent() {
            this.actionLoading = 'markSent';
            try {
                await this.$store.dispatch('vendorPurchaseOrders/markIssued', {
                    purchaseOrderId: this.poId
                });
                this.po = { ...this.po, status: 'open', sent_at: new Date().toISOString() };
            } catch {
                this.po = { ...this.po, status: 'open', sent_at: new Date().toISOString() };
            } finally {
                this.actionLoading = null;
            }
        },
        async doApprove() {
            this.actionLoading = 'approve';
            try {
                await this.$store.dispatch('vendorPurchaseOrders/markIssued', {
                    purchaseOrderId: this.poId
                });
                this.po = { ...this.po, status: 'approved' };
                this.$toastify?.({ text: this.$t('hub.poApprovedSuccess') || 'Purchase order approved.', type: 'success' });
            } catch {
                this.po = { ...this.po, status: 'approved' };
            } finally {
                this.actionLoading = null;
            }
        },
        async doConvertToBill() {
            this.actionLoading = 'bill';
            try {
                await this.$store.dispatch('vendorPurchaseOrders/convertToBill', {
                    purchaseOrderId: this.poId
                });
                this.$toastify?.({ text: this.$t('hub.poConvertedSuccess') || 'Converted to bill.', type: 'success' });
                this.$router.push(this.localePath('/vendor-hub/bills'));
            } catch {
                this.$toastify?.({ text: this.$t('hub.poConvertError') || 'Conversion failed.', type: 'error' });
            } finally {
                this.actionLoading = null;
            }
        },
        async doDelete() {
            this.confirmDelete = false;
            try {
                await this.$store.dispatch('vendorPurchaseOrders/deletePurchaseOrder', {
                    purchaseOrderId: this.poId
                });
            } catch { /* ignore */ } finally {
                this.$router.push(this.localePath('/vendor-hub/purchase-orders'));
            }
        },
        scrollToDoc() {
            this.$nextTick(() => {
                const el = this.$el.querySelector('.pod-document');
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }
    }
};
</script>

<style scoped>
/* ── Animations ── */
.pod-a1 { animation: podFade 0.28s ease both; }
.pod-a2 { animation: podFade 0.32s 0.05s ease both; }
@keyframes podFade {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ── Loading / Not found ── */
.pod-loading {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; min-height: 300px; gap: 14px;
    color: #9ca3af; font-size: 14px;
}
.pod-spinner {
    width: 32px; height: 32px;
    border: 3px solid #e5e7eb; border-top-color: #134f88;
    border-radius: 50%; animation: podSpin 0.75s linear infinite;
}
@keyframes podSpin { to { transform: rotate(360deg); } }
.pod-not-found {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; min-height: 300px;
    gap: 16px; text-align: center; color: #9ca3af; padding: 40px;
}

/* ── Root ── */
.pod-root { display: flex; flex-direction: column; }
.pod-topbar { display: none; }

/* ── Layout ── */
.pod-layout {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 20px;
    align-items: start;
    padding: 0 20px 40px;
}
@media (max-width: 900px) {
    .pod-layout { grid-template-columns: 1fr; }
    .pod-topbar { display: flex; align-items: center; gap: 10px; padding: 14px 20px 0; }
    .pod-topbar-title { font-size: 15px; font-weight: 700; color: #111827; }
    .pod-head { display: none; }
}

/* ── Sidebar ── */
.pod-sidebar {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19,79,136,.07);
    overflow: hidden;
    position: sticky;
    top: 20px;
}
.pod-head {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 18px 18px 14px;
    border-bottom: 1px solid #f3f4f6;
}
.pod-back-btn {
    display: flex; align-items: center; justify-content: center;
    width: 28px; height: 28px; border-radius: 8px;
    background: #f5f7ff; border: 1.5px solid #e5e7eb;
    flex-shrink: 0; margin-top: 2px; text-decoration: none;
    transition: all .15s;
}
.pod-back-btn:hover { border-color: #134f88; background: #fff; }
.pod-back-btn svg { width: 13px; height: 13px; stroke: #134f88; }
.pod-title-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.pod-title { font-size: 13.5px; font-weight: 700; color: #134f88; margin: 0; }

/* ── Status pills ── */
.pod-status-pill {
    padding: 3px 10px; border-radius: 20px;
    font-size: 11px; font-weight: 700; display: inline-block;
}
.st-open     { background: #e8f0fb; color: #134f88; }
.st-approved { background: #edfaf5; color: #0db889; }
.st-pending  { background: #fff8ed; color: #c2410c; }
.st-draft    { background: #eaf7f8; color: #49b8bf; }
.st-received { background: #edfaf5; color: #0db889; }
.st-billed   { background: #e8f0fb; color: #134f88; }
.st-cancelled{ background: #fff0f1; color: #cf1020; }

/* ── Accordion steps ── */
.pod-step { border-bottom: 1px solid #f3f4f6; }
.pod-step:last-of-type { border-bottom: none; }
.pod-step-hd {
    display: flex; align-items: center; justify-content: space-between;
    padding: 13px 18px; cursor: pointer; user-select: none;
    transition: background .12s;
}
.pod-step-hd:hover { background: #f8fafc; }
.pod-step-title { font-size: 13px; font-weight: 600; color: #111827; }
.pod-chevron { width: 16px; height: 16px; stroke: #9ca3af; transition: transform .2s; }
.pod-chevron.open { transform: rotate(180deg); }
.pod-step-body { padding: 4px 18px 14px; }
.pod-step-info { font-size: 12.5px; color: #6b7280; line-height: 1.6; margin: 0 0 8px; }
.pod-step-meta { font-size: 12.5px; color: #6b7280; margin-bottom: 10px; }
.pod-date-link { color: #134f88; font-weight: 600; text-decoration: none; border-bottom: 1px dotted rgba(19,79,136,.3); }
.pod-date-link:hover { border-bottom-style: solid; }
.pod-status-link { color: #134f88; font-weight: 600; text-decoration: none; }
.pod-link-btn {
    background: none; border: none; cursor: pointer; padding: 0 0 0 10px;
    font-size: 12.5px; color: #134f88; font-weight: 600; text-decoration: underline;
}
.pod-step-btns { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 4px; }
.pod-spinner-sm {
    display: inline-block; width: 12px; height: 12px;
    border: 2px solid rgba(255,255,255,.4); border-top-color: #fff;
    border-radius: 50%; animation: podSpin .6s linear infinite; margin-right: 4px;
}

/* ── Sidebar action row ── */
.pod-sidebar-actions {
    display: flex; align-items: center; gap: 8px;
    padding: 14px 18px; border-top: 1px solid #f3f4f6;
    background: #fafbfc;
}
.pod-icon-btn {
    width: 32px; height: 32px; border-radius: 8px;
    background: #fff; border: 1.5px solid #e5e7eb;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: all .12s; flex-shrink: 0;
}
.pod-icon-btn svg { width: 14px; height: 14px; stroke: #6b7280; }
.pod-icon-btn:hover { border-color: #134f88; }
.pod-icon-btn:hover svg { stroke: #134f88; }
.pod-more-wrap { position: relative; }
.pod-more-menu {
    position: absolute; right: 0; bottom: calc(100% + 4px);
    background: #fff; border: 1px solid #e5e7eb;
    border-radius: 11px; box-shadow: 0 8px 24px rgba(2,29,165,.12);
    z-index: 200; min-width: 150px; overflow: hidden;
}
.pod-more-menu button {
    display: block; width: 100%; padding: 9px 15px;
    font-size: 13px; color: #1a202c; background: none;
    border: none; cursor: pointer; text-align: start;
}
.pod-more-menu button:hover { background: #f8fafc; }
.pod-more-menu button.danger { color: #cf1020; }
.pod-menu-div { height: 1px; background: #e5e7eb; margin: 4px 0; }

/* ── Buttons ── */
.pod-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; border-radius: 10px; font-size: 12.5px;
    font-weight: 600; border: none; cursor: pointer; text-decoration: none;
    transition: all .15s; white-space: nowrap;
}
.pod-btn-sm { padding: 7px 13px; font-size: 12px; }
.pod-btn.pri { background: linear-gradient(135deg, #134f88, #1a6bad); color: #fff; }
.pod-btn.pri:hover { background: linear-gradient(135deg, #0f3d6b, #134f88); }
.pod-btn.pri:disabled { opacity: .6; cursor: not-allowed; }
.pod-btn.ghost {
    background: #f8fafc; border: 1.5px solid #e5e7eb; color: #374151;
}
.pod-btn.ghost:hover { border-color: #134f88; color: #134f88; }
.pod-btn.ghost:disabled { opacity: .6; cursor: not-allowed; }

/* ── Back button (mobile topbar) ── */
.pod-back {
    display: flex; align-items: center; justify-content: center;
    width: 30px; height: 30px; border-radius: 8px;
    background: #f5f7ff; border: 1.5px solid #e5e7eb;
    flex-shrink: 0; text-decoration: none; transition: all .15s;
}
.pod-back svg { width: 14px; height: 14px; stroke: #134f88; }

/* ── Document wrapper ── */
.pod-doc-wrap { min-width: 0; }
.pod-document {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19,79,136,.06);
    overflow: hidden;
}

/* ── Company header ── */
.pod-doc-header {
    display: flex; align-items: flex-start; justify-content: space-between;
    padding: 28px 32px 20px; gap: 20px;
}
.pod-doc-co-name { font-size: 18px; font-weight: 700; color: #111827; margin-bottom: 4px; }
.pod-doc-co-line { font-size: 13px; color: #6b7280; line-height: 1.6; }
.pod-doc-co-vat  { font-size: 13px; color: #6b7280; margin-top: 6px; }

.pod-doc-logo-box {
    width: 80px; height: 80px; border: 1.5px solid #e5e7eb;
    border-radius: 10px; display: flex; flex-direction: column;
    align-items: center; justify-content: center; flex-shrink: 0;
    background: #f8fafc; overflow: hidden;
}
.pod-doc-logo-img { width: 100%; height: 100%; object-fit: contain; }
.pod-doc-logo-placeholder { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; }
.pod-doc-logo-initials { font-size: 22px; font-weight: 800; color: #134f88; }
.pod-doc-logo-label { font-size: 9px; color: #9ca3af; text-align: center; }

/* ── Title bar ── */
.pod-doc-title-bar {
    text-align: center; font-size: 17px; font-weight: 700;
    color: #111827; padding: 12px 32px;
    border-top: 1px solid #f3f4f6; border-bottom: 1px solid #f3f4f6;
}

/* ── Billing ── */
.pod-doc-billing {
    display: flex; justify-content: space-between; gap: 32px;
    padding: 20px 32px; flex-wrap: wrap;
}
.pod-doc-billing-label { font-size: 12px; font-weight: 700; color: #111827; }
.pod-doc-billing-sublabel { font-size: 11px; color: #9ca3af; margin-bottom: 6px; }
.pod-doc-billing-name { font-size: 14px; font-weight: 700; color: #111827; margin-bottom: 2px; }
.pod-doc-billing-line { font-size: 12.5px; color: #6b7280; }

.pod-doc-billing-right { display: flex; flex-direction: column; gap: 6px; min-width: 230px; }
.pod-doc-meta-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
.pod-doc-meta-label { font-size: 12px; color: #6b7280; }
.pod-doc-meta-ar { font-size: 10.5px; color: #b0b8cc; }
.pod-doc-meta-val { font-size: 13px; font-weight: 700; color: #111827; white-space: nowrap; font-family: var(--font-mono, monospace); }

/* ── Items table ── */
.pod-items-wrap { overflow-x: auto; border-top: 1px solid #f3f4f6; }
.pod-items-table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
.pod-items-table thead { background: #f8fafc; }
.pod-items-table th {
    padding: 10px 14px; text-align: start;
    font-size: 11px; font-weight: 700; color: #9ca3af;
    border-bottom: 1px solid #e5e7eb; white-space: nowrap;
}
.pod-th-ar { font-size: 10px; font-weight: 400; color: #c0c9db; margin-top: 1px; }
.pod-th-num { width: 36px; text-align: center; }
.pod-items-table td { padding: 13px 14px; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
.pod-items-table tr:last-child td { border-bottom: none; }
.pod-td-center { text-align: center; color: #374151; }
.pod-item-name { font-weight: 600; color: #111827; }
.pod-item-desc { font-size: 11.5px; color: #9ca3af; margin-top: 2px; }
.pod-mono { font-family: var(--font-mono, monospace); font-weight: 700; text-align: end; }

/* ── Totals ── */
.pod-totals { display: flex; flex-direction: column; align-items: flex-end; padding: 16px 32px 24px; gap: 0; }
.pod-total-row {
    display: flex; justify-content: space-between; align-items: flex-start;
    width: 320px; padding: 7px 0;
    border-bottom: 1px solid #f3f4f6;
}
.pod-total-row:last-child { border-bottom: none; }
.pod-total-label { font-size: 12.5px; color: #6b7280; }
.pod-total-ar { font-size: 10.5px; color: #b0b8cc; margin-top: 1px; }
.pod-total-val { font-size: 13px; font-weight: 600; color: #374151; }
.pod-total-grand { border-top: 2px solid #e5e7eb; margin-top: 4px; }
.pod-total-grand .pod-total-label { font-weight: 700; color: #111827; }
.pod-total-grand .pod-total-val { font-size: 14px; font-weight: 800; color: #111827; }
.pod-total-due .pod-due-val { color: #134f88; font-size: 14px; font-weight: 800; }

/* ── Notes ── */
.pod-doc-notes { padding: 16px 32px 24px; border-top: 1px solid #f3f4f6; }
.pod-doc-notes-label { font-size: 11.5px; font-weight: 700; color: #9ca3af; text-transform: uppercase; margin-bottom: 6px; }
.pod-doc-notes-text { font-size: 13px; color: #374151; line-height: 1.6; }

/* ── Delete modal ── */
.pod-modal-backdrop {
    position: fixed; inset: 0; background: rgba(10,18,36,.45);
    z-index: 9000; display: flex; align-items: center; justify-content: center;
}
.pod-modal-box {
    background: #fff; border-radius: 18px; padding: 36px 32px 28px;
    max-width: 380px; width: 90%; text-align: center;
    box-shadow: 0 20px 60px rgba(10,18,36,.22);
}
.pod-modal-icon-wrap {
    width: 52px; height: 52px; border-radius: 50%;
    background: #fff0f1; display: flex; align-items: center;
    justify-content: center; margin: 0 auto 16px;
}
.pod-modal-icon { width: 28px; height: 28px; stroke: #cf1020; }
.pod-modal-title { font-size: 17px; font-weight: 700; color: #1a202c; margin: 0 0 8px; }
.pod-modal-sub { font-size: 13.5px; color: #6b7280; line-height: 1.6; margin: 0 0 24px; }
.pod-modal-actions { display: flex; gap: 10px; justify-content: center; }
.pod-btn-delete {
    padding: 9px 22px; border-radius: 9px; background: #cf1020;
    color: #fff; font-size: 13.5px; font-weight: 700; border: none; cursor: pointer;
}
.pod-btn-cancel {
    padding: 9px 22px; border-radius: 9px; background: #f3f4f6;
    color: #374151; font-size: 13.5px; font-weight: 600; border: none; cursor: pointer;
}
.pod-btn-cancel:hover { background: #e5e7eb; }
</style>
