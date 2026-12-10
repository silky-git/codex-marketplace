<template>
    <div>
        <div class="vh-grad-bar po-a1"></div>

        <!-- Page header -->
        <div class="po-ph po-a1">
            <div style="display:flex;align-items:center;gap:10px;">
                <div>
                    <div class="po-ph-title">{{ $t('hub.purchaseOrders') }}</div>
                </div>
                <button
                    class="po-star-btn"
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
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <button class="po-btn pri" type="button">
                    {{ $t('hub.newPurchaseOrder') || 'New Purchase Order' }}
                </button>
                <div class="po-more-wrap">
                    <button
                        class="po-more-btn"
                        type="button"
                        @click="showMore = !showMore"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <circle cx="5" cy="12" r="1.5" />
                            <circle cx="12" cy="12" r="1.5" />
                            <circle cx="19" cy="12" r="1.5" />
                        </svg>
                    </button>
                    <div v-if="showMore" class="po-more-menu">
                        <button @click="showMore = false">Export CSV</button>
                        <button @click="showMore = false">Import</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- KPI stat cards -->
        <div class="po-stats po-a2">
            <div
                v-for="st in statCards"
                :key="st.key"
                class="po-stat"
                :class="{ active: statusFilter === st.key }"
                @click="statusFilter = statusFilter === st.key ? 'all' : st.key"
            >
                <div class="po-stat-val">{{ st.key === 'overdue' ? st.val : formatMoney(st.val) }}<CurrencySymbol v-if="st.key !== 'overdue' || st.val > 0" /></div>
                <div class="po-stat-label">{{ st.label }}</div>
            </div>
        </div>

        <!-- Table card -->
        <div class="card po-card po-a3">
            <!-- Tab row -->
            <div class="po-tab-row">
                <button class="po-tab active" type="button">
                    {{ $t('hub.purchaseOrders') }}
                </button>
            </div>

            <!-- Search -->
            <div class="po-search-row">
                <div class="in po-search-in">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="11" cy="11" r="7" stroke-width="2" />
                        <path d="M20 20l-3.2-3.2" stroke-width="2" />
                    </svg>
                    <input
                        v-model="searchQuery"
                        :placeholder="$t('hub.searchPurchaseOrders')"
                    />
                    <button
                        v-if="searchQuery"
                        class="po-clr"
                        type="button"
                        @click="searchQuery = ''"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Loading -->
            <div v-if="isLoading" class="po-empty">
                <div class="po-empty-icon">⏳</div>
                <p>{{ $t('hub.loadingPurchaseOrders') }}</p>
            </div>

            <!-- Error -->
            <div v-else-if="loadError" class="po-empty">
                <div class="po-empty-icon">⚠️</div>
                <p>{{ loadError }}</p>
                <button class="po-btn pri" type="button" @click="load">
                    {{ $t('hub.retryLoad') }}
                </button>
            </div>

            <!-- Table -->
            <div v-else class="tbl-wrap">
                <table class="po-table">
                    <colgroup>
                        <col class="col-chk" />
                        <col class="col-date" />
                        <col class="col-status" />
                        <col class="col-vendor" />
                        <col class="col-amount" />
                        <col class="col-actions" />
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="po-chk-col">
                                <input
                                    v-model="allChecked"
                                    type="checkbox"
                                    class="po-checkbox"
                                    @change="toggleAll"
                                />
                            </th>
                            <th class="po-date-col po-sortable" @click="toggleSort('date')">
                                {{ $t('hub.purchaseOrderDate') }}
                                <svg viewBox="0 0 10 14" fill="none" class="po-sort-icon">
                                    <path d="M5 1v12M1 9l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
                                </svg>
                            </th>
                            <th class="po-status-col">{{ $t('hub.status') }}</th>
                            <th class="po-vendor-col">{{ $t('hub.purchaseOrderVendor') }} / {{ $t('hub.purchaseOrderNo') }}</th>
                            <th class="po-amount-col">{{ $t('hub.purchaseOrderAmount') }}</th>
                            <th class="po-actions-col">{{ $t('hub.actions') || 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="!filtered.length">
                            <td colspan="6" class="po-empty">
                                {{
                                    searchQuery || statusFilter !== 'all'
                                        ? $t('hub.noPurchaseOrderFilterResults')
                                        : $t('hub.noPurchaseOrders')
                                }}
                            </td>
                        </tr>
                        <tr
                            v-for="po in paginated"
                            v-else
                            :key="po.id"
                            :class="{ checked: checkedRows.includes(po.id) }"
                        >
                            <td class="po-chk-col">
                                <input
                                    v-model="checkedRows"
                                    type="checkbox"
                                    :value="po.id"
                                    class="po-checkbox"
                                />
                            </td>
                            <td class="po-date-col">
                                {{ formatDate(po.issued_at || po.date) }}
                            </td>
                            <td class="po-status-col">
                                <span class="po-status-badge" :class="badgeClass(po.status)">
                                    {{ statusLabel(po.status) }}
                                </span>
                            </td>
                            <td class="po-vendor-col">
                                <div class="po-vendor-cell">
                                    <div
                                        class="po-vendor-name po-clickable"
                                        @click="$router.push(localePath('/vendor-hub/purchase-orders/view/' + po.id))"
                                    >
                                        {{ po.contact_name || po.contact && po.contact.name || '—' }}
                                    </div>
                                    <span class="po-doc-link" @click="$router.push(localePath('/vendor-hub/purchase-orders/view/' + po.id))">
                                        {{ po.document_number || po.no || ('#' + po.id) }}
                                    </span>
                                </div>
                            </td>
                            <td class="po-amount-col">
                                <span class="po-amount-val"><CurrencySymbol />{{ formatMoney(po.amount || 0) }}</span>
                            </td>
                            <td class="po-actions-col">
                                <div class="po-row-actions">
                                    <button
                                        class="po-act-btn"
                                        type="button"
                                        :title="$t('hub.view')"
                                        @click="$router.push(localePath('/vendor-hub/purchase-orders/view/' + po.id))"
                                    >
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>
                                    <!-- <button
                                        class="po-act-btn"
                                        type="button"
                                        :title="$t('hub.edit')"
                                        @click="$router.push(localePath('/vendor-hub/purchase-orders/edit/' + po.id))"
                                    >
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                        </svg>
                                    </button>
                                    <div class="po-more-row-wrap">
                                        <button
                                            class="po-act-btn"
                                            type="button"
                                            @click.stop="toggleRowMenu(po.id)"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                                <circle cx="5" cy="12" r="1.5" />
                                                <circle cx="12" cy="12" r="1.5" />
                                                <circle cx="19" cy="12" r="1.5" />
                                            </svg>
                                        </button>
                                        <div v-if="openRowMenu === po.id" class="po-row-menu">
                                            <button @click="$router.push(localePath('/vendor-hub/purchase-orders/view/' + po.id)); openRowMenu = null">
                                                {{ $t('hub.view') || 'View' }}
                                            </button>
                                            <button @click="$router.push(localePath('/vendor-hub/purchase-orders/edit/' + po.id)); openRowMenu = null">
                                                {{ $t('hub.edit') || 'Edit' }}
                                            </button>
                                            <button @click="openRowMenu = null">
                                                {{ $t('hub.duplicate') || 'Duplicate' }}
                                            </button>
                                            <div class="menu-div"></div>
                                            <button class="danger" @click="openRowMenu = null">
                                                {{ $t('hub.delete') || 'Delete' }}
                                            </button>
                                        </div>
                                    </div> -->
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination footer -->
            <div class="po-pagination">
                <span class="po-pg-info">
                    <strong>{{ perPage }}</strong> {{ $t('hub.perPage') || 'per page' }}.
                    {{ purchaseOrdersMeta.from || 1 }}–{{ purchaseOrdersMeta.to || paginated.length }}
                    {{ $t('hub.of') }} {{ totalRecords }} {{ $t('hub.records') || 'records' }}.
                </span>
                <div class="po-pg-controls">
                    <button
                        class="po-pg-btn"
                        type="button"
                        :disabled="currentPage === 1"
                        @click="prevPage()"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <polyline points="15 18 9 12 15 6" />
                        </svg>
                    </button>
                    <template v-for="p in pageNumbers">
                        <button
                            v-if="p !== '…'"
                            :key="p"
                            class="po-pg-btn"
                            :class="{ active: p === currentPage }"
                            @click="goToPage(p)"
                        >{{ p }}</button>
                        <span v-else :key="'e' + p" class="po-pg-ellipsis">…</span>
                    </template>
                    <button
                        class="po-pg-btn"
                        type="button"
                        :disabled="currentPage === totalPages"
                        @click="nextPage()"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters } from 'vuex';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorHubPurchaseOrders',
    layout: 'vendor-hub',

    components: { CurrencySymbol },

    head() {
        return {
            title: this.$t('hub.purchaseOrders') + ' — Vendor Hub'
        };
    },

    data() {
        return {
            searchQuery: '',
            statusFilter: 'all',
            currentPage: 1,
            perPage: 10,
            isStarred: false,
            showMore: false,
            checkedRows: [],
            allChecked: false,
            sortDir: 'desc',
            openRowMenu: null,
            searchDebounce: null
        };
    },

    watch: {
        searchQuery() {
            clearTimeout(this.searchDebounce);
            this.searchDebounce = setTimeout(() => {
                this.currentPage = 1;
                this.load();
            }, 400);
        },
        statusFilter() {
            this.currentPage = 1;
            this.load();
        }
    },

    computed: {
        ...mapGetters('vendorPurchaseOrders', {
            purchaseOrdersList: 'getPurchaseOrdersList',
            purchaseOrdersMeta: 'getPurchaseOrdersMeta',
            isLoading: 'isLoading',
            loadError: 'getError'
        }),

        /** Map API data for the template */
        purchaseOrders() {
            return this.purchaseOrdersList;
        },

        /** Stat cards computed from current page data */
        statCards() {
            const all = this.purchaseOrders;
            const sum = (key) =>
                all
                    .filter(po => (po.status || '').toLowerCase() === key)
                    .reduce((a, po) => a + Number(po.amount || 0), 0);
            const count = (key) =>
                all.filter(po => (po.status || '').toLowerCase() === key).length;
            return [
                {
                    key: 'overdue',
                    val: count('overdue'),
                    label: this.$t('hub.purchaseOrderStatusOverdue') || 'Overdue'
                },
                {
                    key: 'open',
                    val: sum('open'),
                    label: this.$t('hub.purchaseOrderStatusOpen')
                },
                {
                    key: 'billed',
                    val: sum('billed'),
                    label: this.$t('hub.purchaseOrderStatusBilled') || 'Billed'
                },
                {
                    key: 'draft',
                    val: sum('draft'),
                    label: this.$t('hub.purchaseOrderStatusDraft') || 'Draft'
                }
            ];
        },

        /** Client-side search filter on already-fetched page data */
        filtered() {
            const q = this.searchQuery.trim().toLowerCase();
            if (!q) return this.purchaseOrders;
            return this.purchaseOrders.filter(po => {
                return [
                    po.document_number,
                    po.contact_name,
                    po.contact?.name,
                    String(po.id)
                ]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase()
                    .includes(q);
            });
        },

        /** Server-side pagination — display the fetched page directly */
        paginated() {
            return this.filtered;
        },

        /** Total pages from server meta */
        totalPages() {
            return this.purchaseOrdersMeta?.last_page || 1;
        },

        /** Total records from server meta */
        totalRecords() {
            return this.purchaseOrdersMeta?.total || 0;
        },

        /** Smart page number array with ellipsis */
        pageNumbers() {
            const total = this.totalPages;
            const cur = this.currentPage;
            if (total <= 7)
                return Array.from({ length: total }, (_, i) => i + 1);
            const pages = [1];
            if (cur > 3) pages.push('…');
            for (
                let i = Math.max(2, cur - 1);
                i <= Math.min(total - 1, cur + 1);
                i++
            )
                pages.push(i);
            if (cur < total - 2) pages.push('…');
            pages.push(total);
            return pages;
        }
    },

    mounted() {
        this.load();
    },

    beforeDestroy() {
        clearTimeout(this.searchDebounce);
    },

    methods: {
        load() {
            this.$store.dispatch('vendorPurchaseOrders/fetchPurchaseOrdersList', {
                page: this.currentPage,
                perPage: this.perPage,
                search: this.searchQuery || undefined,
                status: this.statusFilter !== 'all' ? this.statusFilter : undefined
            });
        },
        goToPage(page) {
            if (page < 1 || page > this.totalPages || page === this.currentPage) return;
            this.currentPage = page;
            this.load();
        },
        prevPage() {
            if (this.currentPage > 1) {
                this.currentPage--;
                this.load();
            }
        },
        nextPage() {
            if (this.currentPage < this.totalPages) {
                this.currentPage++;
                this.load();
            }
        },
        toggleAll() {
            if (this.allChecked) {
                this.checkedRows = this.paginated.map(po => po.id);
            } else {
                this.checkedRows = [];
            }
        },
        toggleSort() {
            this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
        },
        toggleRowMenu(id) {
            this.openRowMenu = this.openRowMenu === id ? null : id;
        },
        badgeClass(status) {
            const s = (status || '').toLowerCase();
            return 'st-' + (s || 'draft');
        },
        statusLabel(status) {
            const s = (status || '').toLowerCase();
            const map = {
                open: this.$t('hub.purchaseOrderStatusOpen'),
                pending: this.$t('hub.purchaseOrderStatusPending'),
                approved: this.$t('hub.purchaseOrderStatusApproved'),
                received: this.$t('hub.purchaseOrderStatusReceived'),
                cancelled: this.$t('hub.purchaseOrderStatusCancelled'),
                billed: this.$t('hub.purchaseOrderStatusBilled') || 'Billed',
                draft: this.$t('hub.purchaseOrderStatusDraft') || 'Draft',
                overdue: this.$t('hub.purchaseOrderStatusOverdue') || 'Overdue'
            };
            return map[s] || status || s;
        },
        formatDate(dateStr) {
            if (!dateStr) return '—';
            try {
                const d = new Date(dateStr);
                const months = [
                    'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                    'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                ];
                return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
            } catch {
                return dateStr;
            }
        },
        formatMoney(v) {
            return Number(v).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
    }
};
</script>

<style scoped>
/* ── Animations ── */
.po-a1 { animation: fadeSlideIn 0.3s ease both; }
.po-a2 { animation: fadeSlideIn 0.35s 0.05s ease both; }
.po-a3 { animation: fadeSlideIn 0.35s 0.1s ease both; }
@keyframes fadeSlideIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ── Page header ── */
.po-ph {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 24px 14px;
    gap: 12px;
    flex-wrap: wrap;
}
.po-ph-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--vh-text1, #111827);
}

/* ── Star ── */
.po-star-btn {
    background: none;
    border: none;
    cursor: pointer;
    padding: 2px;
    border-radius: 6px;
}
.po-star-btn svg { width: 18px; height: 18px; }

/* ── Header more ── */
.po-more-wrap { position: relative; }
.po-more-btn {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: var(--vh-surface, #f8fafc);
    border: 1.5px solid var(--vh-border, #e5e7eb);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}
.po-more-btn svg { width: 18px; height: 18px; stroke: var(--vh-text-muted, #6b7280); }
.po-more-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 6px);
    background: var(--vh-bg, #fff);
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 11px;
    box-shadow: 0 8px 24px rgba(2,29,165,.12);
    z-index: 100;
    min-width: 150px;
    overflow: hidden;
}
.po-more-menu button {
    display: block;
    width: 100%;
    padding: 9px 15px;
    font-size: 13px;
    color: var(--vh-text, #1a202c);
    background: none;
    border: none;
    cursor: pointer;
    text-align: start;
}
.po-more-menu button:hover { background: var(--vh-surface, #f8fafc); }

/* ── Primary button ── */
.po-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: all .15s;
}
.po-btn.pri {
    background: linear-gradient(135deg, #134f88, #1a6bad);
    color: #fff;
}
.po-btn.pri:hover { background: linear-gradient(135deg, #0f3d6b, #134f88); }

/* ── KPI stats bar ── */
.po-stats {
    display: flex;
    gap: 64px;
    margin-bottom: 22px;
    flex-wrap: wrap;
    padding: 0 24px;
}
.po-stat {
    text-align: center;
    cursor: pointer;
    padding: 6px 12px;
    border-radius: 10px;
    transition: background .15s;
}
.po-stat:hover { background: var(--vh-surface, #f8fafc); }
.po-stat.active { background: #e8f0fb; outline: 1.5px solid #134f88; }
.po-stat-val {
    font-family: var(--font-mono, monospace);
    font-size: 32px;
    font-weight: 700;
    color: #134f88;
    letter-spacing: -.03em;
    line-height: 1;
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 1px;
}
.po-stat-label {
    font-size: 12px;
    color: var(--vh-text-muted, #6b7280);
    margin-top: 6px;
    font-weight: 500;
}

/* ── Card ── */
.card {
    background: var(--vh-bg, #fff);
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 12px;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
    overflow: hidden;
}
.po-card { padding: 0; }

/* ── Tab row ── */
.po-tab-row {
    border-bottom: 2px solid var(--vh-border, #e5e7eb);
    padding: 0 20px;
}
.po-tab {
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text-muted, #9ca3af);
    background: none;
    border: none;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
}
.po-tab.active {
    color: #134f88;
    border-bottom-color: #134f88;
}

/* ── Search row ── */
.po-search-row {
    padding: 12px 20px;
    border-bottom: 1px solid var(--vh-border, #e5e7eb);
}
.in {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 12px;
    border: 1px solid var(--vh-border, #e2e8f0);
    border-radius: 10px;
    background: var(--vh-surface, #f8fafc);
}
.in svg { width: 16px; height: 16px; stroke: var(--vh-text-muted, #9ca3af); flex-shrink: 0; }
.po-search-in { height: 38px; }
.po-search-in input {
    flex: 1;
    border: none;
    background: transparent;
    outline: none;
    font-size: 13px;
    color: var(--vh-text, #1a202c);
}
.po-clr {
    background: none;
    border: none;
    cursor: pointer;
    padding: 2px;
    color: var(--vh-text-muted, #9ca3af);
    display: flex;
    align-items: center;
}
.po-clr svg { width: 13px; height: 13px; stroke: currentColor; }

/* ── Table ── */
.tbl-wrap { overflow-x: auto; }
.po-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.po-table thead tr { border-bottom: 1px solid var(--vh-border, #e5e7eb); }
.po-table th {
    font-size: 11px;
    font-weight: 700;
    color: var(--vh-text-muted, #9ca3af);
    padding: 10px 14px;
    text-align: start;
    white-space: nowrap;
    user-select: none;
}
.po-table th.po-amount-col  { text-align: end; }
.po-table th.po-actions-col { text-align: center; }
.po-table td {
    padding: 13px 14px;
    border-bottom: 1px solid #f2f4fc;
    vertical-align: middle;
    background: #fff;
}
.po-table tr:last-child td { border-bottom: none; }
.po-table tr.checked td { background: #f5f7ff; }
.po-table tbody tr:hover td { background: #f5f7ff; }

.po-chk-col    { width: 44px; padding-inline: 14px; }
.po-date-col   { white-space: nowrap; }
.po-status-col { text-align: start; }
.po-vendor-col { text-align: start; }
.po-amount-col { text-align: end !important; }
.po-actions-col{ text-align: center !important; white-space: nowrap; }
/* colgroup fixed widths */
.col-chk     { width: 44px; }
.col-date    { width: 140px; }
.col-status  { width: 140px; }
.col-vendor  { min-width: 180px; }
.col-amount  { width: 150px; }
.col-actions { width: 120px; }
.po-checkbox { width: 15px; height: 15px; cursor: pointer; accent-color: #134f88; }
.po-sortable { cursor: pointer; }
.po-sort-icon { width: 10px; height: 14px; margin-inline-start: 5px; vertical-align: middle; }
.po-clickable { cursor: pointer; }
.po-clickable:hover { color: #134f88; text-decoration: underline; }
/* date cell data styling */
.po-table td.po-date-col { font-family: var(--font-mono, monospace); font-weight: 600; color: var(--vh-text, #1a202c); }
/* amount cell data styling */
.po-table td.po-amount-col { font-family: var(--font-mono, monospace); font-weight: 700; }
.po-amount-val { display: inline-flex; align-items: baseline; gap: 1px; }

/* ── Status badges ── */
.po-status-badge {
    padding: 4px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    display: inline-block;
}
.st-open    { background: #e8f0fb; color: #134f88; }
.st-approved{ background: #edfaf5; color: #0db889; }
.st-pending { background: #fff8ed; color: #c2410c; }
.st-draft   { background: #eaf7f8; color: #49b8bf; }
.st-received{ background: #edfaf5; color: #0db889; }
.st-billed  { background: #e8f0fb; color: #134f88; }
.st-cancelled{ background: #fff0f1; color: #cf1020; }

/* ── Vendor cell ── */
.po-vendor-cell { display: flex; flex-direction: column; gap: 2px; }
.po-vendor-name { font-size: 12px; color: var(--vh-text-muted, #6b7280); }
.po-doc-link {
    font-family: var(--font-mono, monospace);
    font-size: 12.5px;
    color: #134f88;
    font-weight: 700;
    border-bottom: 1px dotted rgba(19,79,136,.3);
    cursor: pointer;
}
.po-doc-link:hover { border-bottom-style: solid; }

/* ── Row actions ── */
.po-row-actions { display: flex; align-items: center; gap: 2px; justify-content: center; }
.po-act-btn {
    width: 30px;
    height: 30px;
    border-radius: 7px;
    background: none;
    border: 1px solid var(--vh-border, #e5e7eb);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--vh-text-muted, #9ca3af);
    transition: all .12s;
}
.po-act-btn svg { width: 14px; height: 14px; stroke: currentColor; }
.po-act-btn:hover { background: var(--vh-surface, #f8fafc); color: #134f88; }
.po-more-row-wrap { position: relative; }
.po-row-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 4px);
    min-width: 140px;
    background: var(--vh-bg, #fff);
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 11px;
    box-shadow: 0 8px 24px rgba(2,29,165,.12);
    z-index: 100;
    overflow: hidden;
}
.po-row-menu button {
    display: block;
    width: 100%;
    padding: 9px 15px;
    font-size: 13px;
    color: var(--vh-text, #1a202c);
    background: none;
    border: none;
    cursor: pointer;
    text-align: start;
}
.po-row-menu button:hover { background: var(--vh-surface, #f8fafc); }
.po-row-menu button.danger { color: #cf1020; }
.menu-div { height: 1px; background: var(--vh-border, #e5e7eb); margin: 4px 0; }

/* ── Empty ── */
.po-empty {
    text-align: center;
    padding: 40px;
    color: var(--vh-text-muted, #9ca3af);
    font-size: 13px;
}
.po-empty-icon { font-size: 28px; margin-bottom: 8px; }

/* ── Pagination ── */
.po-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 20px;
    border-top: 1px solid var(--vh-border, #e5e7eb);
    flex-wrap: wrap;
    gap: 8px;
}
.po-pg-info { font-size: 12px; color: var(--vh-text-muted, #9ca3af); }
.po-pg-info strong { color: var(--vh-text1, #374151); }
.po-pg-controls { display: flex; align-items: center; gap: 4px; }
.po-pg-btn {
    min-width: 32px;
    height: 32px;
    padding: 0 8px;
    border-radius: 7px;
    border: 1.5px solid var(--vh-border, #e5e7eb);
    background: #fff;
    font-size: 13px;
    font-weight: 500;
    color: var(--vh-text1, #374151);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .15s, border-color .15s;
}
.po-pg-btn svg { width: 16px; height: 16px; stroke: var(--vh-text-muted, #6b7280); }
.po-pg-btn:hover:not(:disabled) { background: #f3f7ff; border-color: #134f88; }
.po-pg-btn.active { background: #134f88; border-color: #134f88; color: #fff; }
.po-pg-btn:disabled { opacity: .35; cursor: not-allowed; }
.po-pg-ellipsis { font-size: 13px; color: var(--vh-text-muted, #9ca3af); padding: 0 4px; }
</style>
