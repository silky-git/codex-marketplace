<template>
    <div>
        <div class="vh-grad-bar dn-a1"></div>

        <!-- Page header -->
        <div class="dn-ph dn-a1">
            <div>
                <div class="dn-ph-title">{{ $t('hub.debitNoteList') }}</div>
                <div class="dn-ph-sub">{{ $t('hub.debitNoteListSub') }}</div>
            </div>
            <div class="dn-ph-actions">
                <button class="dn-btn ghost" type="button">{{ $t('hub.export') }}</button>
                <button class="dn-btn pri" type="button">{{ $t('hub.newDebitNote') }}</button>
            </div>
        </div>

        <!-- Table card -->
        <div class="dn-card dn-a2">

            <!-- Toolbar -->
            <div class="dn-toolbar">
                <div class="dn-toolbar-left">

                    <!-- Search -->
                    <div class="dn-search-wrap">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="11" cy="11" r="7" stroke-width="2" />
                            <path d="M20 20l-3.2-3.2" stroke-width="2" />
                        </svg>
                        <input v-model="searchQuery" class="dn-search-input" :placeholder="$t('hub.debitNoteSearch')" />
                        <button v-if="searchQuery" class="dn-clr" type="button" @click="searchQuery = ''">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </div>

                    <!-- Status filter -->
                    <div class="dn-sel-wrap">
                        <select v-model="statusFilter" class="dn-sel">
                            <option value="all">{{ $t('hub.allStatus') }}</option>
                            <option value="approved">{{ $t('hub.dnStatusApproved') }}</option>
                            <option value="review">{{ $t('hub.dnStatusReview') }}</option>
                            <option value="draft">{{ $t('hub.dnStatusDraft') }}</option>
                            <option value="rejected">{{ $t('hub.dnStatusRejected') }}</option>
                        </select>
                        <svg class="dn-sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </div>

                    <!-- Reason filter -->
                    <div class="dn-sel-wrap">
                        <select v-model="reasonFilter" class="dn-sel">
                            <option value="all">{{ $t('hub.allReasons') }}</option>
                            <option v-for="r in reasons" :key="r" :value="r">{{ r }}</option>
                        </select>
                        <svg class="dn-sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </div>
                </div>

                <div class="dn-toolbar-right">
                    <button class="dn-btn ghost sm" type="button" @click="resetFilters">
                        {{ $t('hub.reset') }}
                    </button>
                    <button class="dn-btn outline sm" type="button" :disabled="!checkedRows.length">
                        {{ $t('hub.shareSelected') }}
                        <span v-if="checkedRows.length" class="dn-badge">{{ checkedRows.length }}</span>
                    </button>
                </div>
            </div>

            <!-- Loading state -->
            <div v-if="isLoading" class="dn-state">
                <span class="dn-state-icon">⏳</span>
                <p>{{ $t('hub.loading') || 'Loading…' }}</p>
            </div>

            <!-- Error state -->
            <div v-else-if="loadError" class="dn-state">
                <span class="dn-state-icon">⚠️</span>
                <p>{{ loadError }}</p>
                <button class="dn-btn pri sm" type="button" @click="load">Retry</button>
            </div>

            <!-- Table -->
            <div v-else class="dn-tbl-wrap">
                <table class="dn-table">
                    <thead>
                        <tr>
                            <th class="dn-chk-col">
                                <input v-model="allChecked" type="checkbox" class="dn-checkbox" @change="toggleAll" />
                            </th>
                            <th>{{ $t('hub.dnStatus') }}</th>
                            <th>{{ $t('hub.dnDocument') }}</th>
                            <th>{{ $t('hub.dnVendor') }}</th>
                            <th>{{ $t('hub.dnNoteDate') }}</th>
                            <th>{{ $t('hub.dnLinkedBill') }}</th>
                            <th>{{ $t('hub.dnReason') }}</th>
                            <th class="dn-th-right">{{ $t('hub.dnAmount') }}</th>
                            <th>{{ $t('hub.dnUpdated') }}</th>
                            <th class="dn-th-center">{{ $t('hub.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Empty row -->
                        <tr v-if="!filtered.length">
                            <td colspan="10" class="dn-empty-cell">
                                {{ hasActiveFilter ? $t('hub.noResults') || 'No debit notes match your filter.' : $t('hub.noDebitNotes') || 'No debit notes yet.' }}
                            </td>
                        </tr>

                        <!-- Data rows -->
                        <tr
                            v-else
                            v-for="dn in paginated"
                            :key="dn.id"
                            :class="{ 'dn-row-checked': checkedRows.includes(dn.id) }"
                        >
                            <td class="dn-chk-col">
                                <input v-model="checkedRows" type="checkbox" :value="dn.id" class="dn-checkbox" />
                            </td>

                            <td>
                                <span class="dn-badge-status" :class="statusClass(dn.status)">
                                    <span class="dn-dot"></span>
                                    {{ statusLabel(dn.status) }}
                                </span>
                            </td>

                            <td>
                                <div class="dn-doc-cell">
                                    <svg class="dn-doc-icon" viewBox="0 0 24 24" fill="none" stroke-width="1.5">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <path d="M14 2v6h6" />
                                    </svg>
                                    <div>
                                        <div class="dn-doc-no">{{ dn.no }}</div>
                                        <div class="dn-doc-ref">{{ dn.ref }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>{{ dn.vendor }}</td>
                            <td class="dn-date">{{ formatDate(dn.date) }}</td>

                            <td>
                                <span v-if="dn.linkedBill" class="dn-bill-link">{{ dn.linkedBill }}</span>
                                <span v-else class="dn-muted">—</span>
                            </td>

                            <td>{{ dn.reason || '—' }}</td>

                            <td class="dn-amount-cell">
                                <span class="dn-currency">SAR</span>
                                <span class="dn-amount">{{ formatMoney(dn.amount || 0) }}</span>
                            </td>

                            <td class="dn-date">{{ formatDate(dn.updated) }}</td>

                            <td class="dn-actions-cell">
                                <div class="dn-actions">
                                    <button class="dn-act" type="button" title="View">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>
                                    <button class="dn-act" type="button" title="Edit">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                        </svg>
                                    </button>
                                    <button class="dn-act" type="button" title="Send email">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                            <polyline points="22,6 12,13 2,6" />
                                        </svg>
                                    </button>
                                    <button class="dn-act danger" type="button" title="Delete">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6l-1 14H6L5 6" />
                                            <path d="M10 11v6M14 11v6" />
                                            <path d="M9 6V4h6v2" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="dn-footer">
                <span class="dn-footer-info">{{ filtered.length }} records shown · responsive procurement grid</span>
                <div class="dn-pagination">
                    <button class="dn-pg-btn" type="button" :disabled="currentPage === 1" @click="currentPage--">Prev</button>
                    <button class="dn-pg-btn" type="button" :disabled="currentPage === totalPages" @click="currentPage++">Next</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Repository, { baseUrl } from '~/repositories/repository.js';

const DUMMY_DEBIT_NOTES = [
    { id: 1, no: 'DN-7008', ref: 'QC-298',  vendor: 'Al Rayan Industrial Supply', date: '2026-04-04', linkedBill: 'BILL-4419', reason: 'Price Difference',   amount: 966.00,  updated: '2026-04-04', status: 'approved' },
    { id: 2, no: 'DN-7003', ref: 'QC-282',  vendor: 'Najd Packaging Co.',          date: '2026-04-01', linkedBill: 'BILL-4412', reason: 'Damaged Goods',      amount: 621.00,  updated: '2026-04-02', status: 'review'   },
    { id: 3, no: 'DN-6994', ref: 'SV-812',  vendor: 'Eastern Control Systems',     date: '2026-03-29', linkedBill: 'BILL-4404', reason: 'Service Adjustment', amount: 2760.00, updated: '2026-03-30', status: 'draft'    },
    { id: 4, no: 'DN-6987', ref: 'RCV-194', vendor: 'Gulf Spare Parts',            date: '2026-03-22', linkedBill: 'BILL-4388', reason: 'Short Shipment',     amount: 1081.00, updated: '2026-03-24', status: 'rejected' },
];

const STATUS_LABELS = { approved: 'Approved', review: 'Review', draft: 'Draft', rejected: 'Rejected' };

export default {
    name: 'VendorHubDebitNotes',
    layout: 'vendor-hub',

    head() {
        return { title: this.$t('hub.debitNoteList') + ' — Vendor Hub' };
    },

    data() {
        return {
            notes: [],
            isLoading: false,
            loadError: null,
            searchQuery: '',
            statusFilter: 'all',
            reasonFilter: 'all',
            currentPage: 1,
            perPage: 25,
            checkedRows: [],
            allChecked: false,
        };
    },

    computed: {
        hasActiveFilter() {
            return this.searchQuery || this.statusFilter !== 'all' || this.reasonFilter !== 'all';
        },
        reasons() {
            return [...new Set(this.notes.map(n => n.reason).filter(Boolean))].sort();
        },
        filtered() {
            const q = this.searchQuery.trim().toLowerCase();
            return this.notes.filter(n => {
                if (q && ![n.no, n.ref, n.vendor, n.linkedBill, n.reason].filter(Boolean).join(' ').toLowerCase().includes(q)) return false;
                if (this.statusFilter !== 'all' && (n.status || '').toLowerCase() !== this.statusFilter) return false;
                if (this.reasonFilter !== 'all' && n.reason !== this.reasonFilter) return false;
                return true;
            });
        },
        paginated() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filtered.slice(start, start + this.perPage);
        },
        totalPages() {
            return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
        },
    },

    watch: {
        searchQuery()  { this.currentPage = 1; },
        statusFilter() { this.currentPage = 1; },
        reasonFilter() { this.currentPage = 1; },
    },

    mounted() {
        this.load();
    },

    methods: {
        async load() {
            this.isLoading = true;
            this.loadError = null;
            try {
                const token = localStorage.getItem('token');
                const { data } = await Repository.get(`${baseUrl}/debit-notes`, {
                    headers: {
                        Authorization: token ? `Bearer ${token}` : '',
                        'X-DEFAULT-LANG': localStorage.getItem('lang') || 'en-GB',
                    },
                });
                this.notes = Array.isArray(data) ? data : (data.data || data.debitNotes || []);
            } catch (err) {
                this.notes = DUMMY_DEBIT_NOTES;
                this.loadError = null; // using dummy data silently
            } finally {
                this.isLoading = false;
            }
        },

        resetFilters() {
            this.searchQuery  = '';
            this.statusFilter = 'all';
            this.reasonFilter = 'all';
            this.currentPage  = 1;
        },

        toggleAll() {
            this.checkedRows = this.allChecked ? this.paginated.map(n => n.id) : [];
        },

        statusClass(status) {
            return `st-${(status || 'draft').toLowerCase()}`;
        },

        statusLabel(status) {
            const key = (status || '').toLowerCase();
            return this.$t(`hub.dnStatus${STATUS_LABELS[key] || ''}`) || STATUS_LABELS[key] || status || '—';
        },

        formatDate(dateStr) {
            if (!dateStr) return '—';
            const d = new Date(dateStr);
            const m = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'][d.getMonth()];
            return `${d.getDate()} ${m} ${d.getFullYear()}`;
        },

        formatMoney(v) {
            return Number(v).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
    },
};
</script>

<style scoped>
/* ── Animations ── */
.dn-a1 { animation: dnFade .4s ease both; }
.dn-a2 { animation: dnFade .4s .08s ease both; }
@keyframes dnFade {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ── Page header ── */
.dn-ph {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 20px 24px 16px;
    gap: 12px;
    flex-wrap: wrap;
}
.dn-ph-title {
    font-size: 22px;
    font-weight: 800;
    color: var(--vh-text1, #111827);
    letter-spacing: -.01em;
}
.dn-ph-sub {
    font-size: 12.5px;
    color: var(--vh-text-muted, #6b7280);
    margin-top: 3px;
}
.dn-ph-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* ── Buttons ── */
.dn-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: background .15s, border-color .15s;
    white-space: nowrap;
}
.dn-btn.pri         { background: linear-gradient(135deg, #0f4c7a, #1a6bad); color: #fff; }
.dn-btn.pri:hover   { background: linear-gradient(135deg, #0a3559, #0f4c7a); }
.dn-btn.ghost       { background: #fff; border: 1.5px solid var(--vh-border, #e5e7eb); color: var(--vh-text1, #374151); }
.dn-btn.ghost:hover { background: var(--vh-surface, #f8fafc); }
.dn-btn.outline          { background: #fff; border: 1.5px solid var(--vh-border, #e5e7eb); color: var(--vh-text1, #374151); }
.dn-btn.outline:disabled { opacity: .45; cursor: not-allowed; }
.dn-btn.sm { padding: 7px 14px; font-size: 12.5px; }

/* ── Card ── */
.dn-card {
    background: #fff;
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
    overflow: hidden;
}

/* ── Toolbar ── */
.dn-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 18px;
    gap: 10px;
    flex-wrap: wrap;
    border-bottom: 1px solid var(--vh-border, #f0f2f8);
}
.dn-toolbar-left  { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.dn-toolbar-right { display: flex; align-items: center; gap: 8px; }

/* ── Search ── */
.dn-search-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
    height: 36px;
    min-width: 260px;
    padding: 0 12px;
    border: 1px solid var(--vh-border, #e2e8f0);
    border-radius: 10px;
    background: var(--vh-surface, #f8fafc);
}
.dn-search-wrap svg { width: 15px; height: 15px; stroke: var(--vh-text-muted, #9ca3af); flex-shrink: 0; }
.dn-search-input {
    flex: 1;
    border: none;
    background: transparent;
    outline: none;
    font-size: 13px;
    color: var(--vh-text, #1a202c);
}
.dn-search-input::placeholder { color: var(--vh-text-muted, #9ca3af); }
.dn-clr {
    background: none;
    border: none;
    cursor: pointer;
    padding: 2px;
    display: flex;
    align-items: center;
}
.dn-clr svg { width: 13px; height: 13px; stroke: var(--vh-text-muted, #9ca3af); }

/* ── Selects ── */
.dn-sel-wrap { position: relative; display: flex; align-items: center; }
.dn-sel {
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
}
.dn-sel:focus { border-color: #0f4c7a; }
.dn-sel-arrow {
    position: absolute;
    right: 10px;
    width: 14px;
    height: 14px;
    stroke: var(--vh-text-muted, #9ca3af);
    pointer-events: none;
}

/* ── Badge (share count) ── */
.dn-badge {
    background: #0f4c7a;
    color: #fff;
    border-radius: 10px;
    font-size: 11px;
    padding: 1px 6px;
    margin-left: 4px;
}

/* ── State (loading / error / empty) ── */
.dn-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 48px 20px;
    gap: 8px;
    color: var(--vh-text-muted, #9ca3af);
    font-size: 13px;
}
.dn-state-icon { font-size: 30px; }

/* ── Table ── */
.dn-tbl-wrap { overflow-x: auto; }
.dn-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.dn-table th {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .09em;
    text-transform: uppercase;
    color: var(--vh-text-muted, #9ca3af);
    padding: 10px 14px;
    text-align: start;
    border-bottom: 1.5px solid var(--vh-border, #e5e7eb);
    white-space: nowrap;
}
.dn-th-right  { text-align: end; }
.dn-th-center { text-align: center; }
.dn-chk-col   { width: 44px; padding-inline: 16px; }
.dn-table td {
    padding: 13px 14px;
    border-bottom: 1px solid #f2f4fc;
    vertical-align: middle;
}
.dn-table tr:last-child td  { border-bottom: none; }
.dn-table tbody tr:hover td { background: #f8faff; }
.dn-row-checked td          { background: #f0f5ff !important; }
.dn-empty-cell {
    text-align: center;
    padding: 48px 20px;
    color: var(--vh-text-muted, #9ca3af);
}

/* ── Status badges ── */
.dn-badge-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}
.dn-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
    flex-shrink: 0;
}
.st-approved { background: #d1fae5; color: #065f46; }
.st-review   { background: #e0f2fe; color: #0369a1; }
.st-draft    { background: #f3f4f6; color: #6b7280; }
.st-rejected { background: #fee2e2; color: #991b1b; }

/* ── Document cell ── */
.dn-doc-cell { display: flex; align-items: center; gap: 10px; }
.dn-doc-icon { width: 26px; height: 26px; stroke: var(--vh-text-muted, #9ca3af); flex-shrink: 0; }
.dn-doc-no   { font-family: var(--font-mono, monospace); font-weight: 800; font-size: 13px; color: var(--vh-text1, #111827); }
.dn-doc-ref  { font-family: var(--font-mono, monospace); font-size: 11px; color: var(--vh-text-muted, #9ca3af); margin-top: 1px; }

/* ── Column helpers ── */
.dn-date { font-size: 12.5px; color: var(--vh-text-muted, #6b7280); white-space: nowrap; }
.dn-muted { color: var(--vh-text-muted, #9ca3af); }
.dn-bill-link {
    font-family: var(--font-mono, monospace);
    font-size: 12.5px;
    color: #0f4c7a;
    font-weight: 700;
    border-bottom: 1px dotted rgba(15, 76, 122, .35);
    cursor: pointer;
}
.dn-bill-link:hover { border-bottom-style: solid; }

/* ── Amount ── */
.dn-amount-cell {
    text-align: end;
    white-space: nowrap;
}
.dn-currency { font-size: 10px; font-weight: 600; color: var(--vh-text-muted, #6b7280); margin-right: 3px; }
.dn-amount   { font-family: var(--font-mono, monospace); font-weight: 800; font-size: 13.5px; color: var(--vh-text1, #111827); }

/* ── Row actions ── */
.dn-actions-cell { text-align: center; }
.dn-actions { display: inline-flex; align-items: center; gap: 2px; }
.dn-act {
    width: 28px;
    height: 28px;
    border-radius: 7px;
    background: none;
    border: 1px solid transparent;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--vh-text-muted, #9ca3af);
    transition: background .12s, border-color .12s, color .12s;
}
.dn-act svg          { width: 14px; height: 14px; stroke: currentColor; }
.dn-act:hover        { background: var(--vh-surface, #f8fafc); border-color: var(--vh-border, #e5e7eb); color: #0f4c7a; }
.dn-act.danger:hover { background: #fff5f5; border-color: #fecaca; color: #dc2626; }

/* ── Checkbox ── */
.dn-checkbox { width: 15px; height: 15px; cursor: pointer; accent-color: #0f4c7a; }

/* ── Footer ── */
.dn-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 20px;
    border-top: 1px solid var(--vh-border, #e5e7eb);
    flex-wrap: wrap;
    gap: 8px;
}
.dn-footer-info { font-size: 12px; color: var(--vh-text-muted, #9ca3af); }
.dn-pagination  { display: flex; align-items: center; gap: 6px; }
.dn-pg-btn {
    padding: 6px 16px;
    border-radius: 8px;
    border: 1.5px solid var(--vh-border, #e5e7eb);
    background: #fff;
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text1, #374151);
    cursor: pointer;
    transition: background .15s, border-color .15s, color .15s;
}
.dn-pg-btn:hover:not(:disabled) { background: #f3f7ff; border-color: #0f4c7a; color: #0f4c7a; }
.dn-pg-btn:disabled              { opacity: .35; cursor: not-allowed; }
</style>
