<template>
    <div>
        <!-- Loading state -->
        <div v-if="loading" class="id-loading">
            <div class="id-spinner"></div>
            <span>{{ $t('hub.loadingCreditNote') }}</span>
        </div>

        <!-- Not found / error -->
        <div v-else-if="fetchError || !creditNote" class="id-not-found">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2">
                <path
                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                />
                <path d="M14 2v6h6" />
                <path d="M9 15l2 2 4-4" />
            </svg>
            <p>{{ fetchError || $t('hub.creditNoteNotFound') }}</p>
            <nuxt-link
                :to="localePath('/vendor-hub/credit-notes')"
                class="btn pri"
            >
                {{ $t('hub.backToCreditNotes') }}
            </nuxt-link>
        </div>

        <!-- Credit Note detail -->
        <div v-else class="id-root">
            <div class="vh-grad-bar vh-a1"></div>

            <div class="id-layout vh-a2">
                <!-- LEFT SIDEBAR: Info panels -->
                <div class="id-sidebar">
                    <!-- Title -->
                    <div class="id-head">
                        <nuxt-link
                            :to="localePath('/vendor-hub/credit-notes')"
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
                                    {{ $t('hub.creditNoteTitle') }}:
                                    {{
                                        creditNote.document_number ||
                                            '#' + creditNote.id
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
                                {{ $t('hub.creditNoteStepDetails') }}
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
                            <div class="id-detail-row">
                                <span class="id-detail-label">{{
                                    $t('hub.creditNoteCustomer')
                                }}</span>
                                <span class="id-detail-val">{{
                                    creditNote.contact_name || '—'
                                }}</span>
                            </div>
                            <div class="id-detail-row">
                                <span class="id-detail-label">{{
                                    $t('hub.creditNoteIssuedAt')
                                }}</span>
                                <span class="id-detail-val">{{
                                    formatDate(creditNote.issued_at)
                                }}</span>
                            </div>
                            <div
                                v-if="creditNote.reference"
                                class="id-detail-row"
                            >
                                <span class="id-detail-label">{{
                                    $t('hub.creditNoteReference')
                                }}</span>
                                <span class="id-detail-val">{{
                                    creditNote.reference
                                }}</span>
                            </div>
                            <div v-if="creditNote.reason" class="id-detail-row">
                                <span class="id-detail-label">{{
                                    $t('hub.creditNoteReason')
                                }}</span>
                                <span class="id-detail-val">{{
                                    creditNote.reason
                                }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Step: Status -->
                    <div class="id-step">
                        <div class="id-step-hd" @click="toggleStep('status')">
                            <div class="id-step-title">
                                {{ $t('hub.creditNoteStepStatus') }}
                            </div>
                            <svg
                                class="id-step-chevron"
                                :class="{ open: openSteps.status }"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.status" class="id-step-body">
                            <div class="id-step-status">
                                {{ $t('hub.quotationStepStatus') }}:
                                <span
                                    class="id-status-badge"
                                    :class="statusBadgeClass"
                                    style="display:inline-block;margin-inline-start:6px;"
                                >
                                    {{ statusLabel }}
                                </span>
                            </div>
                            <!-- Mark as Sent button -->
                            <div
                                v-if="
                                    computedStatus !== 'approved' &&
                                        computedStatus !== 'voided' &&
                                        computedStatus !== 'cancelled'
                                "
                                class="id-step-btns"
                            >
                                <button
                                    class="id-btn-primary id-action-btn"
                                    type="button"
                                    :disabled="actionLoading !== null"
                                    @click="doMarkAsSent"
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
                                    {{ $t('hub.creditNoteMarkAsSent') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar actions: Cancel + More -->
                    <div class="id-sidebar-actions">
                        <button
                            v-if="
                                computedStatus !== 'voided' &&
                                    computedStatus !== 'cancelled'
                            "
                            class="id-btn-danger id-action-btn"
                            type="button"
                            :disabled="actionLoading !== null"
                            @click="doCancelCreditNote"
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
                            {{ $t('hub.creditNoteCancelCreditNote') }}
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
                                <button type="button" @click="showMore = false">
                                    {{ $t('hub.print') }}
                                </button>
                                <button type="button" @click="showMore = false">
                                    {{ $t('hub.downloadPdf') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Document preview -->
                <div class="id-doc-wrap">
                    <div class="id-document">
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
                            {{ $t('hub.creditNoteTitle') }}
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
                                        creditNote.contact_name ||
                                            creditNote.customer_name ||
                                            'N/A'
                                    }}
                                </div>
                                <div
                                    v-if="creditNote.contact_email"
                                    class="id-doc-billing-email"
                                >
                                    {{ creditNote.contact_email }}
                                </div>
                            </div>
                            <div class="id-doc-billing-right">
                                <div class="id-doc-meta-row">
                                    <span class="id-doc-meta-label">
                                        {{ $t('hub.creditNoteNumber') }}<br />
                                        <span class="id-doc-meta-ar">{{
                                            $t('hub.quotationNumberAr')
                                        }}</span>
                                    </span>
                                    <span class="id-doc-meta-val">
                                        {{
                                            creditNote.document_number ||
                                                '#' + creditNote.id
                                        }}
                                    </span>
                                </div>
                                <div class="id-doc-meta-row">
                                    <span class="id-doc-meta-label">
                                        {{ $t('hub.quotationDate') }}<br />
                                        <span class="id-doc-meta-ar">{{
                                            $t('hub.quotationDateAr')
                                        }}</span>
                                    </span>
                                    <span class="id-doc-meta-val">
                                        {{
                                            formatDate(
                                                creditNote.issued_at ||
                                                    creditNote.created_at
                                            )
                                        }}
                                    </span>
                                </div>
                                <div
                                    v-if="creditNote.reference"
                                    class="id-doc-meta-row"
                                >
                                    <span class="id-doc-meta-label">{{
                                        $t('hub.creditNoteReference')
                                    }}</span>
                                    <span class="id-doc-meta-val">{{
                                        creditNote.reference
                                    }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Reason banner -->
                        <div v-if="creditNote.reason" class="cn-reason-banner">
                            <strong>{{ $t('hub.creditNoteReason') }}:</strong>
                            {{ creditNote.reason }}
                        </div>

                        <!-- Items Table -->
                        <div class="id-items-wrap">
                            <table class="id-items-table">
                                <thead>
                                    <tr>
                                        <th class="id-th-num">#</th>
                                        <th>
                                            {{ $t('hub.quotationItemName')
                                            }}<br />
                                            <span class="id-th-ar">الصنف</span>
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemQty')
                                            }}<br />
                                            <span class="id-th-ar">الكمية</span>
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemPrice')
                                            }}<br />
                                            <span class="id-th-ar">السعر</span>
                                        </th>
                                        <th>
                                            {{ $t('hub.quotationItemTotal')
                                            }}<br />
                                            <span class="id-th-ar">المبلغ</span>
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
                        <div v-if="creditNote.notes" class="id-doc-notes">
                            <div class="id-doc-notes-label">
                                {{ $t('hub.quotationNotes') }}
                            </div>
                            <div class="id-doc-notes-text">
                                {{ creditNote.notes }}
                            </div>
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
    name: 'VendorHubCreditNoteView',
    layout: 'vendor-hub',
    components: { CurrencySymbol },

    data() {
        return {
            loading: true,
            fetchError: null,
            creditNote: null,
            showMore: false,
            actionLoading: null,
            companyLogo: '',
            companyName: '',
            openSteps: {
                details: true,
                status: true
            }
        };
    },

    computed: {
        computedStatus() {
            return (this.creditNote?.status || 'pending').toLowerCase();
        },
        statusLabel() {
            const map = {
                approved: this.$t('hub.creditNoteStatusApproved'),
                pending: this.$t('hub.creditNoteStatusPending'),
                voided: this.$t('hub.creditNoteStatusVoided'),
                draft: this.$t('hub.creditNoteStatusDraft')
            };
            return (
                map[this.computedStatus] ||
                this.creditNote?.status ||
                this.computedStatus
            );
        },
        statusBadgeClass() {
            return (
                {
                    approved: 'st-paid',
                    pending: 'st-unpaid',
                    voided: 'st-overdue',
                    draft: 'st-draft'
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
            return Array.isArray(this.creditNote?.items)
                ? this.creditNote.items
                : [];
        },
        subtotal() {
            const apiVal = (this.creditNote?.totals || []).find(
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
            const apiTotals = this.creditNote?.totals || [];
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
            this.fetchError = this.$t('hub.creditNoteNotFound');
            this.loading = false;
            return;
        }
        try {
            const resp = await this.$store.dispatch(
                'vendorCreditNotes/fetchCreditNote',
                { creditNoteId: id }
            );
            this.creditNote =
                resp.data?.data?.data || resp.data?.data || resp.data || null;
        } catch (err) {
            this.fetchError =
                err.response?.data?.message ||
                err.message ||
                this.$t('hub.creditNoteNotFound');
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
        async doMarkAsSent() {
            const id = this.$route.params.id;
            this.actionLoading = 'sent';
            try {
                await this.$store.dispatch('vendorCreditNotes/markAsSent', {
                    creditNoteId: id
                });
                this.$vToastify.success(
                    this.$t('hub.creditNoteMarkedAsSentSuccess')
                );
                this.creditNote = { ...this.creditNote, status: 'approved' };
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.creditNoteActionError');
                this.$vToastify.error(this.msg);
            } finally {
                this.actionLoading = null;
            }
        },
        async doCancelCreditNote() {
            const id = this.$route.params.id;
            this.actionLoading = 'cancel';
            try {
                await this.$store.dispatch(
                    'vendorCreditNotes/cancelCreditNote',
                    {
                        creditNoteId: id
                    }
                );
                this.$vToastify.success(
                    this.$t('hub.creditNoteCancelledSuccess')
                );
                this.creditNote = { ...this.creditNote, status: 'voided' };
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.creditNoteActionError');
                this.$vToastify.error(msg);
            } finally {
                this.actionLoading = null;
            }
        }
    }
};
</script>

<style scoped>
/* ── Loading / Not-found states ── */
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

/* ── Root layout ── */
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

/* ── Sidebar ── */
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
    flex-wrap: wrap;
    gap: 8px;
}
.id-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--text1, #111827);
    margin: 0;
}

/* ── Status badges ── */
.id-status-badge {
    font-size: 11px;
    font-weight: 600;
    border-radius: 20px;
    padding: 2px 10px;
}
.st-paid {
    background: #edfaf5;
    color: #059669;
}
.st-unpaid {
    background: #fff8ed;
    color: #d97706;
}
.st-overdue {
    background: #fff0f1;
    color: #dc2626;
}
.st-draft {
    background: #eaf7f8;
    color: #0891b2;
}
.st-partial {
    background: #fef3c7;
    color: #92400e;
}
.st-sent {
    background: #ebeeff;
    color: #4f46e5;
}

/* ── Steps ── */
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
    transition: background 0.1s;
}
.id-step-hd:hover {
    background: var(--bg, #f5f7ff);
}
.id-step-title {
    font-size: 13px;
    font-weight: 600;
    color: var(--text1, #111827);
}
.id-step-chevron {
    width: 16px;
    height: 16px;
    stroke: var(--text3, #9ca3af);
    transition: transform 0.2s;
}
.id-step-chevron.open {
    transform: rotate(180deg);
}
.id-step-body {
    padding: 0 20px 16px;
}
.id-step-status {
    font-size: 13px;
    color: var(--text2, #6b7280);
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px;
}

/* ── Detail rows ── */
.id-detail-row {
    display: flex;
    flex-direction: column;
    gap: 2px;
    margin-bottom: 10px;
}
.id-detail-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--text3, #9ca3af);
}
.id-detail-val {
    font-size: 13px;
    color: var(--text1, #111827);
}

/* ── Action buttons ── */
.id-step-btns {
    margin-top: 10px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.id-action-btn {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: opacity 0.15s, filter 0.15s;
    width: 100%;
    justify-content: center;
}
.id-action-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.id-btn-primary {
    background: #134f88;
    color: #fff;
}
.id-btn-primary:hover:not(:disabled) {
    filter: brightness(1.1);
}
.id-btn-danger {
    background: #fff0f1;
    color: #dc2626;
    border: 1.5px solid #fecaca;
}
.id-btn-danger:hover:not(:disabled) {
    background: #fee2e2;
}
.id-btn-spinner {
    display: inline-block;
    width: 13px;
    height: 13px;
    border: 2px solid rgba(255, 255, 255, 0.4);
    border-top-color: #fff;
    border-radius: 50%;
    animation: idSpin 0.7s linear infinite;
    flex-shrink: 0;
}
.id-btn-danger .id-btn-spinner {
    border-color: rgba(220, 38, 38, 0.25);
    border-top-color: #dc2626;
}

/* ── Sidebar actions ── */
.id-sidebar-actions {
    padding: 16px 20px;
    border-top: 1px solid var(--border, #e5e7eb);
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}
.id-more-wrap {
    position: relative;
}
.id-more-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1.5px solid var(--border, #e5e7eb);
    background: var(--card, #fff);
    cursor: pointer;
    transition: border-color 0.15s;
}
.id-more-btn:hover {
    border-color: #134f88;
}
.id-more-btn svg {
    width: 16px;
    height: 16px;
    stroke: var(--text2, #6b7280);
}
.id-more-menu {
    position: absolute;
    inset-block-end: calc(100% + 4px);
    inset-inline-start: 0;
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 10px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    padding: 4px;
    min-width: 150px;
    z-index: 10;
}
.id-more-menu button {
    display: block;
    width: 100%;
    text-align: start;
    padding: 8px 12px;
    font-size: 13px;
    color: var(--text1, #111827);
    background: none;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.1s;
}
.id-more-menu button:hover {
    background: var(--bg, #f5f7ff);
}

/* ── Document preview ── */
.id-doc-wrap {
    min-width: 0;
}
.id-document {
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19, 79, 136, 0.07);
    padding: 32px;
}
.id-doc-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 24px;
    gap: 16px;
}
.id-doc-co-name {
    font-size: 18px;
    font-weight: 700;
    color: var(--text1, #111827);
    margin-bottom: 4px;
}
.id-doc-co-addr,
.id-doc-co-vat {
    font-size: 12px;
    color: var(--text3, #9ca3af);
    line-height: 1.6;
}
.id-doc-logo-box {
    width: 72px;
    height: 72px;
    border-radius: 12px;
    border: 1px solid var(--border, #e5e7eb);
    overflow: hidden;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.id-doc-logo-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.id-doc-logo-inner {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ebeeff;
}
.id-logo-initials {
    font-size: 20px;
    font-weight: 700;
    color: #134f88;
}

.id-doc-title-bar {
    font-size: 22px;
    font-weight: 800;
    color: #134f88;
    letter-spacing: -0.02em;
    border-block-end: 2px solid #134f88;
    padding-block-end: 10px;
    margin-block-end: 20px;
}
.id-doc-billing {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
}
@media (max-width: 600px) {
    .id-doc-billing {
        grid-template-columns: 1fr;
    }
}
.id-doc-billing-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--text3, #9ca3af);
    margin-bottom: 2px;
}
.id-doc-billing-sublabel {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    margin-bottom: 6px;
}
.id-doc-billing-val {
    font-size: 14px;
    font-weight: 600;
    color: var(--text1, #111827);
}
.id-doc-billing-email {
    font-size: 13px;
    color: var(--text2, #6b7280);
    margin-top: 2px;
}
.id-doc-meta-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 8px;
    padding: 4px 0;
    border-bottom: 1px solid var(--border, #e5e7eb);
}
.id-doc-meta-row:last-child {
    border-bottom: none;
}
.id-doc-meta-label {
    font-size: 12px;
    color: var(--text2, #6b7280);
    line-height: 1.4;
}
.id-doc-meta-ar {
    font-size: 11px;
    color: var(--text3, #9ca3af);
}
.id-doc-meta-val {
    font-size: 13px;
    font-weight: 600;
    color: var(--text1, #111827);
    font-family: var(--font-mono, monospace);
}

/* ── Reason banner ── */
.cn-reason-banner {
    background: #ebeeff;
    border: 1px solid #c7d2fe;
    border-radius: 8px;
    padding: 10px 16px;
    font-size: 13px;
    color: #4338ca;
    margin-bottom: 20px;
}

/* ── Items table ── */
.id-items-wrap {
    margin-bottom: 16px;
    overflow-x: auto;
}
.id-items-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.id-items-table th {
    padding: 8px 12px;
    text-align: start;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--text3, #9ca3af);
    border-bottom: 2px solid var(--border, #e5e7eb);
    white-space: nowrap;
}
.id-th-ar {
    font-size: 10px;
    color: var(--text3, #9ca3af);
    font-weight: 400;
}
.id-th-num {
    width: 40px;
}
.id-items-table td {
    padding: 10px 12px;
    border-bottom: 1px solid var(--border, #e5e7eb);
    color: var(--text1, #111827);
    vertical-align: top;
}
.id-td-center {
    text-align: center;
}
.id-item-desc {
    font-size: 12px;
    color: var(--text3, #9ca3af);
    margin-top: 2px;
}
.mono {
    font-family: var(--font-mono, monospace);
    white-space: nowrap;
}

/* ── Totals ── */
.id-totals {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 4px;
    margin-bottom: 20px;
}
.id-total-row {
    display: flex;
    gap: 48px;
    font-size: 13px;
    color: var(--text2, #6b7280);
    min-width: 260px;
    justify-content: space-between;
    padding: 4px 0;
}
.id-total-highlighted {
    font-size: 15px;
    font-weight: 700;
    color: var(--text1, #111827);
    border-top: 2px solid var(--border, #e5e7eb);
    margin-top: 4px;
    padding-top: 8px;
}
.id-total-label {
    color: inherit;
}
.id-total-val {
    font-family: var(--font-mono, monospace);
}

/* ── Notes ── */
.id-doc-notes {
    border-top: 1px solid var(--border, #e5e7eb);
    padding-top: 16px;
}
.id-doc-notes-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--text3, #9ca3af);
    margin-bottom: 6px;
}
.id-doc-notes-text {
    font-size: 13px;
    color: var(--text2, #6b7280);
    line-height: 1.6;
}
</style>
