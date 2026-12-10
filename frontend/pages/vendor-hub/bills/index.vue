<template>
    <div>
        <div class="vh-grad-bar bl-a1"></div>

        <!-- Page header -->
        <div class="bl-ph bl-a1">
            <div>
                <div class="bl-ph-title">{{ $t('hub.billList') || 'Bill List' }}</div>
                <div class="bl-ph-sub">{{ $t('hub.billListSub') || 'List, view mode, actions, add, edit, and full bills workflow coverage.' }}</div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <button class="bl-btn ghost" type="button">{{ $t('hub.export') || 'Export' }}</button>
            </div>
        </div>

        <!-- Table card -->
        <div class="card bl-card bl-a2">

            <!-- Toolbar -->
            <div class="bl-toolbar">
                <div class="bl-toolbar-left">
                    <!-- Search -->
                    <div class="in bl-search-in">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="11" cy="11" r="7" stroke-width="2" />
                            <path d="M20 20l-3.2-3.2" stroke-width="2" />
                        </svg>
                        <input v-model="searchQuery" :placeholder="$t('hub.billSearch') || 'Search by document no, vendor…'" @input="debouncedLoad" />
                        <button v-if="searchQuery" class="bl-clr" type="button" @click="searchQuery = ''; load()">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </div>

                    <!-- Status filter -->
                    <div class="bl-sel-wrap">
                        <select v-model="statusFilter" class="bl-sel" @change="currentPage = 1; load()">
                            <option value="all">{{ $t('hub.allStatus') || 'All Status' }}</option>
                            <option value="received">{{ $t('hub.billStatusReceived') || 'Received' }}</option>
                            <option value="pending">{{ $t('hub.billStatusPending') || 'Pending' }}</option>
                            <option value="paid">{{ $t('hub.billStatusPaid') || 'Paid' }}</option>
                            <option value="draft">{{ $t('hub.billStatusDraft') || 'Draft' }}</option>
                            <option value="overdue">{{ $t('hub.billStatusOverdue') || 'Overdue' }}</option>
                        </select>
                        <svg class="bl-sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </div>
                </div>

                <div class="bl-toolbar-right">
                    <button class="bl-btn ghost sm" type="button" @click="resetFilters">
                        {{ $t('hub.reset') || 'Reset' }}
                    </button>
                    <button class="bl-btn outline sm" type="button" :disabled="!checkedRows.length">
                        {{ $t('hub.shareSelected') || 'Share Selected' }}
                        <span v-if="checkedRows.length" class="bl-sel-count">{{ checkedRows.length }}</span>
                    </button>
                </div>
            </div>

            <!-- Loading -->
            <div v-if="loading" class="bl-empty">
                <div class="bl-empty-icon">⏳</div>
                <p>{{ $t('hub.loadingBills') || 'Loading bills…' }}</p>
            </div>

            <!-- Error -->
            <div v-else-if="error" class="bl-empty">
                <div class="bl-empty-icon">⚠️</div>
                <p>{{ error }}</p>
                <button class="bl-btn pri" type="button" @click="load">{{ $t('hub.retry') || 'Retry' }}</button>
            </div>

            <!-- Table -->
            <div v-else class="tbl-wrap">
                <table class="bl-table">
                    <thead>
                        <tr>
                            <th class="bl-chk-col">
                                <input v-model="allChecked" type="checkbox" class="bl-checkbox" @change="toggleAll" />
                            </th>
                            <th>{{ $t('hub.billStatus') || 'Status' }}</th>
                            <th>{{ $t('hub.billDocument') || 'Document' }}</th>
                            <th>{{ $t('hub.billVendor') || 'Vendor' }}</th>
                            <th>{{ $t('hub.billDate') || 'Bill Date' }}</th>
                            <th>{{ $t('hub.billDueDate') || 'Due Date' }}</th>
                            <th class="bl-th-total">{{ $t('hub.billTotal') || 'Total' }}</th>
                            <th class="bl-th-actions">{{ $t('hub.actions') || 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="!bills.length">
                            <td colspan="8" class="bl-empty">
                                {{ searchQuery || statusFilter !== 'all'
                                    ? ($t('hub.noBillsMatch') || 'No bills match your filter.')
                                    : ($t('hub.noBillsYet') || 'No bills yet.') }}
                            </td>
                        </tr>
                        <tr v-for="bill in bills" v-else :key="bill.id" :class="{ 'bl-row-checked': checkedRows.includes(bill.id) }">
                            <td class="bl-chk-col">
                                <input v-model="checkedRows" type="checkbox" :value="bill.id" class="bl-checkbox" />
                            </td>
                            <td>
                                <span class="bl-status-badge" :class="statusClass(bill.status)">
                                    <span class="bl-status-dot"></span>
                                    {{ statusLabel(bill.status) }}
                                </span>
                            </td>
                            <td>
                                <div class="bl-doc-cell">
                                    <svg class="bl-doc-icon" viewBox="0 0 24 24" fill="none" stroke-width="1.5">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <path d="M14 2v6h6" />
                                    </svg>
                                    <div>
                                        <div class="bl-bill-no">{{ bill.document_number || '#' + bill.id }}</div>
                                        <div v-if="bill.order_number && bill.order_number !== bill.document_number" class="bl-inv-no">{{ bill.order_number }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="bl-vendor-col">{{ bill.contact_name || (bill.contact && bill.contact.name) || '—' }}</td>
                            <td class="bl-date-col">{{ formatDate(bill.issued_at) }}</td>
                            <td class="bl-date-col" :class="{ 'bl-overdue-date': isOverdue(bill) }">
                                {{ formatDate(bill.due_at) }}
                            </td>
                            <td class="bl-total-col">
                                <div class="bl-total-val">
                                    <span class="bl-currency">{{ bill.currency_code || 'SAR' }}</span>
                                    {{ formatMoney(bill.amount || 0) }}
                                </div>
                            </td>
                            <td class="bl-td-actions">
                                <div class="bl-row-actions">
                                    <button class="bl-act-btn" type="button" :title="$t('hub.view') || 'View'" @click="viewBill(bill)">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="bl-footer">
                <span class="bl-footer-info">
                    {{ $t('hub.showingRecords') || 'Showing' }}
                    {{ billsMeta.from || 0 }}–{{ billsMeta.to || 0 }}
                    {{ $t('hub.of') || 'of' }}
                    {{ billsMeta.total || 0 }}
                </span>
                <div class="bl-pg-controls">
                    <button class="bl-pg-btn" type="button" :disabled="currentPage <= 1" @click="currentPage--; load()">
                        {{ $t('hub.prev') || 'Prev' }}
                    </button>
                    <span class="bl-pg-info">{{ currentPage }} / {{ billsMeta.last_page || 1 }}</span>
                    <button class="bl-pg-btn" type="button" :disabled="currentPage >= (billsMeta.last_page || 1)" @click="currentPage++; load()">
                        {{ $t('hub.next') || 'Next' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters } from 'vuex';

export default {
    name: 'VendorHubBills',
    layout: 'vendor-hub',

    head() {
        return { title: (this.$t('hub.billList') || 'Bill List') + ' — Vendor Hub' };
    },

    data() {
        return {
            searchQuery: '',
            statusFilter: 'all',
            currentPage: 1,
            perPage: 10,
            checkedRows: [],
            allChecked: false,
            searchTimeout: null,
        };
    },

    computed: {
        ...mapGetters('vendorBills', {
            bills: 'getBillsList',
            billsMeta: 'getBillsMeta',
            loading: 'isLoading',
            error: 'getError',
        }),
    },

    mounted() {
        this.load();
    },

    beforeDestroy() {
        if (this.searchTimeout) clearTimeout(this.searchTimeout);
    },

    methods: {
        load() {
            this.$store.dispatch('vendorBills/fetchBillsList', {
                page: this.currentPage,
                perPage: this.perPage,
                status: this.statusFilter,
                search: this.searchQuery.trim() || undefined,
            });
        },
        debouncedLoad() {
            if (this.searchTimeout) clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.currentPage = 1;
                this.load();
            }, 400);
        },
        resetFilters() {
            this.searchQuery = '';
            this.statusFilter = 'all';
            this.currentPage = 1;
            this.load();
        },
        toggleAll() {
            this.checkedRows = this.allChecked ? this.bills.map(b => b.id) : [];
        },
        viewBill(bill) {
            this.$router.push(this.localePath('/vendor-hub/bills/view/' + bill.id));
        },
        statusClass(status) {
            return 'st-' + ((status || '').toLowerCase() || 'draft');
        },
        statusLabel(status) {
            const map = {
                received: this.$t('hub.billStatusReceived') || 'Received',
                pending:  this.$t('hub.billStatusPending')  || 'Pending',
                paid:     this.$t('hub.billStatusPaid')     || 'Paid',
                draft:    this.$t('hub.billStatusDraft')    || 'Draft',
                overdue:  this.$t('hub.billStatusOverdue')  || 'Overdue',
            };
            return map[(status || '').toLowerCase()] || status || '—';
        },
        isOverdue(bill) {
            if (!bill.due_at) return false;
            return new Date(bill.due_at) < new Date() && (bill.status || '').toLowerCase() !== 'paid';
        },
        formatDate(dateStr) {
            if (!dateStr) return '—';
            try {
                return new Intl.DateTimeFormat(
                    this.$i18n?.locale === 'ar' ? 'ar-SA' : 'en-US',
                    { year: 'numeric', month: 'short', day: 'numeric' }
                ).format(new Date(dateStr));
            } catch { return dateStr; }
        },
        formatMoney(v) {
            return Number(v).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
    },
};
</script>

<style scoped>
/* Animations */
.bl-a1 { animation: blFade .4s ease both; }
.bl-a2 { animation: blFade .4s .08s ease both; }
@keyframes blFade {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Page header */
.bl-ph {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 20px 24px 16px;
    gap: 12px;
    flex-wrap: wrap;
}
.bl-ph-title {
    font-size: 22px;
    font-weight: 800;
    color: var(--vh-text1, #111827);
    letter-spacing: -.01em;
}
.bl-ph-sub {
    font-size: 12.5px;
    color: var(--vh-text-muted, #6b7280);
    margin-top: 3px;
}

/* Buttons */
.bl-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all .15s;
    white-space: nowrap;
}
.bl-btn.pri  { background: linear-gradient(135deg, #0f4c7a, #1a6bad); color: #fff; }
.bl-btn.pri:hover { background: linear-gradient(135deg, #0a3559, #0f4c7a); }
.bl-btn.ghost { background: #fff; border: 1.5px solid var(--vh-border, #e5e7eb); color: var(--vh-text1, #374151); }
.bl-btn.ghost:hover { background: var(--vh-surface, #f8fafc); }
.bl-btn.outline { background: #fff; border: 1.5px solid var(--vh-border, #e5e7eb); color: var(--vh-text1, #374151); }
.bl-btn.outline:disabled { opacity: .45; cursor: not-allowed; }
.bl-btn.sm { padding: 7px 14px; font-size: 12.5px; }
.bl-sel-count {
    background: #0f4c7a;
    color: #fff;
    border-radius: 10px;
    font-size: 11px;
    padding: 1px 6px;
    margin-inline-start: 4px;
}

/* Card */
.card {
    background: #fff;
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
    overflow: hidden;
}
.bl-card { padding: 0; }

/* Toolbar */
.bl-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 18px;
    gap: 10px;
    flex-wrap: wrap;
    border-bottom: 1px solid var(--vh-border, #f0f2f8);
}
.bl-toolbar-left  { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.bl-toolbar-right { display: flex; align-items: center; gap: 8px; }

/* Search */
.in {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 12px;
    border: 1px solid var(--vh-border, #e2e8f0);
    border-radius: 10px;
    background: var(--vh-surface, #f8fafc);
}
.in svg { width: 15px; height: 15px; stroke: var(--vh-text-muted, #9ca3af); flex-shrink: 0; }
.bl-search-in { height: 36px; min-width: 260px; }
.bl-search-in input { flex: 1; border: none; background: transparent; outline: none; font-size: 13px; color: var(--vh-text, #1a202c); }
.bl-search-in input::placeholder { color: var(--vh-text-muted, #9ca3af); }
.bl-clr { background: none; border: none; cursor: pointer; padding: 2px; display: flex; align-items: center; }
.bl-clr svg { width: 13px; height: 13px; stroke: var(--vh-text-muted, #9ca3af); }

/* Selects */
.bl-sel-wrap { position: relative; display: flex; align-items: center; }
.bl-sel {
    appearance: none;
    height: 36px;
    padding: 0 34px 0 12px;
    border: 1px solid var(--vh-border, #e2e8f0);
    border-radius: 10px;
    background: #fff;
    font-size: 13px;
    font-weight: 500;
    color: var(--vh-text1, #374151);
    cursor: pointer;
    outline: none;
    white-space: nowrap;
}
.bl-sel:focus { border-color: #0f4c7a; }
.bl-sel-arrow { position: absolute; right: 10px; width: 14px; height: 14px; stroke: var(--vh-text-muted, #9ca3af); pointer-events: none; }

/* Table */
.tbl-wrap { overflow-x: auto; }
.bl-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.bl-table th {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .09em;
    text-transform: uppercase;
    color: var(--vh-text-muted, #9ca3af);
    padding: 10px 14px 10px;
    text-align: start;
    border-bottom: 1.5px solid var(--vh-border, #e5e7eb);
    white-space: nowrap;
}
.bl-th-total   { text-align: end; }
.bl-th-actions { text-align: center; }
.bl-chk-col { width: 44px; padding-inline: 16px; }
.bl-table td { padding: 14px 14px; border-bottom: 1px solid #f2f4fc; vertical-align: middle; }
.bl-table tr:last-child td { border-bottom: none; }
.bl-table tbody tr:hover td { background: #f8faff; }
.bl-row-checked td { background: #f0f5ff !important; }

/* Status badges */
.bl-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}
.bl-status-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
.st-received { background: #edfaf5; color: #0db889; }
.st-pending  { background: #fef3c7; color: #92400e; }
.st-paid     { background: #d1fae5; color: #065f46; }
.st-draft    { background: #e0f2fe; color: #0369a1; }
.st-overdue  { background: #fee2e2; color: #991b1b; }

/* Document cell */
.bl-doc-cell { display: flex; align-items: center; gap: 10px; }
.bl-doc-icon { width: 28px; height: 28px; stroke: var(--vh-text-muted, #9ca3af); flex-shrink: 0; }
.bl-bill-no  { font-family: var(--font-mono, monospace); font-weight: 800; font-size: 13px; color: var(--vh-text1, #111827); }
.bl-inv-no   { font-family: var(--font-mono, monospace); font-size: 11px; color: var(--vh-text-muted, #9ca3af); margin-top: 1px; }

/* Columns */
.bl-vendor-col { color: var(--vh-text, #374151); }
.bl-date-col   { font-family: var(--font-mono, monospace); font-size: 12.5px; color: var(--vh-text-muted, #6b7280); white-space: pre-line; line-height: 1.3; }
.bl-overdue-date { color: #dc2626 !important; }
.bl-po-link    { font-family: var(--font-mono, monospace); font-size: 12.5px; color: #0f4c7a; font-weight: 700; border-bottom: 1px dotted rgba(15,76,122,.35); cursor: pointer; }
.bl-po-link:hover { border-bottom-style: solid; }
.bl-no-po      { color: var(--vh-text-muted, #9ca3af); }
.bl-total-col  { text-align: end; }
.bl-total-val  { display: inline-flex; flex-direction: column; align-items: flex-end; font-family: var(--font-mono, monospace); }
.bl-currency   { font-size: 11px; font-weight: 600; color: var(--vh-text-muted, #6b7280); }
.bl-total-val  { font-weight: 800; font-size: 13.5px; color: var(--vh-text1, #111827); }

/* Row actions */
.bl-td-actions { text-align: center; }
.bl-row-actions { display: inline-flex; align-items: center; gap: 2px; }
.bl-act-btn {
    width: 28px; height: 28px; border-radius: 7px;
    background: none; border: 1px solid transparent;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    color: var(--vh-text-muted, #9ca3af); transition: all .12s;
}
.bl-act-btn svg { width: 14px; height: 14px; stroke: currentColor; }
.bl-act-btn:hover { background: var(--vh-surface, #f8fafc); border-color: var(--vh-border, #e5e7eb); color: #0f4c7a; }
.bl-act-btn.danger:hover { color: #dc2626; background: #fff5f5; border-color: #fecaca; }

/* Checkbox */
.bl-checkbox { width: 15px; height: 15px; cursor: pointer; accent-color: #0f4c7a; }

/* Footer */
.bl-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 20px;
    border-top: 1px solid var(--vh-border, #e5e7eb);
    flex-wrap: wrap;
    gap: 8px;
}
.bl-footer-info { font-size: 12px; color: var(--vh-text-muted, #9ca3af); }
.bl-pg-controls { display: flex; align-items: center; gap: 6px; }
.bl-pg-btn {
    padding: 6px 16px;
    border-radius: 8px;
    border: 1.5px solid var(--vh-border, #e5e7eb);
    background: #fff;
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text1, #374151);
    cursor: pointer;
    transition: all .15s;
}
.bl-pg-btn:hover:not(:disabled) { background: #f3f7ff; border-color: #0f4c7a; color: #0f4c7a; }
.bl-pg-btn:disabled { opacity: .35; cursor: not-allowed; }
.bl-pg-info { font-size: 12.5px; font-weight: 600; color: var(--vh-text-muted, #6b7280); }

/* Empty */
.bl-empty { text-align: center; padding: 48px 20px; color: var(--vh-text-muted, #9ca3af); font-size: 13px; }
.bl-empty-icon { font-size: 30px; margin-bottom: 10px; }
</style>
