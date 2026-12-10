<template>
    <div>
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Page header -->
        <div class="vh-ph vh-a1">
            <div style="display:flex;align-items:center;gap:10px;">
                <div>
                    <div class="vh-ph-title">{{ $t('hub.salesOrders') }}</div>
                    <div class="vh-ph-sub">{{ $t('hub.salesOrdersSub') }}</div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <nuxt-link
                    :to="localePath('/vendor-hub/sales-orders/new')"
                    class="vh-btn pri"
                >
                    {{ $t('hub.newSalesOrder') }}
                </nuxt-link>
                <div class="so-more-wrap">
                    <button
                        class="so-more-btn"
                        type="button"
                        @click="showMore = !showMore"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <circle cx="5" cy="12" r="1.5" />
                            <circle cx="12" cy="12" r="1.5" />
                            <circle cx="19" cy="12" r="1.5" />
                        </svg>
                    </button>
                    <div v-if="showMore" class="so-more-menu">
                        <button @click="showMore = false">Export CSV</button>
                        <button @click="showMore = false">Import</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats bar -->
        <div class="so-stats vh-a2">
            <div
                v-for="st in statCards"
                :key="st.key"
                class="so-stat"
                :class="{ active: statusFilter === st.key }"
                @click="statusFilter = statusFilter === st.key ? 'all' : st.key"
            >
                <div class="so-stat-val"><CurrencySymbol />{{ st.val }}</div>
                <div class="so-stat-label">{{ st.label }}</div>
            </div>
        </div>

        <!-- Table card -->
        <div class="vh-card so-card vh-a3">
            <div class="so-tab-row">
                <button class="so-tab active" type="button">
                    {{ $t('hub.salesOrders') }}
                </button>
            </div>

            <!-- Search -->
            <div class="so-search-row">
                <div class="in so-search-in">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="11" cy="11" r="7" stroke-width="2" />
                        <path d="M20 20l-3.2-3.2" stroke-width="2" />
                    </svg>
                    <input
                        v-model="searchQuery"
                        :placeholder="$t('hub.searchSalesOrders')"
                    />
                    <button
                        v-if="searchQuery"
                        class="so-clr"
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
            <div v-if="isLoading" class="so-loading">
                <div class="so-spinner"></div>
                <span>{{ $t('hub.loadingSalesOrders') }}</span>
            </div>

            <!-- Error -->
            <div v-else-if="getError" class="so-error">
                <p>{{ getError }}</p>
                <button class="vh-btn pri" @click="loadOrders">
                    {{ $t('hub.retryLoad') }}
                </button>
            </div>

            <!-- Table -->
            <div v-else class="tbl-wrap">
                <table class="so-table">
                    <thead>
                        <tr>
                            <th class="so-chk-col">
                                <input
                                    type="checkbox"
                                    v-model="allChecked"
                                    @change="toggleAll"
                                    class="so-checkbox"
                                />
                            </th>
                            <th class="so-sortable" @click="toggleSort('date')">
                                {{ $t('hub.salesOrderDate') }}
                                <svg
                                    viewBox="0 0 10 14"
                                    fill="none"
                                    class="so-sort-icon"
                                >
                                    <path
                                        d="M5 1v12M1 9l4 4 4-4"
                                        stroke="currentColor"
                                        stroke-width="1.3"
                                        stroke-linecap="round"
                                    />
                                </svg>
                            </th>
                            <th>{{ $t('hub.status') }}</th>
                            <th>{{ $t('hub.salesOrderCustomer') }}</th>
                            <th class="so-amount-col">
                                {{ $t('hub.salesOrderAmount') }}
                            </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="filtered.length === 0">
                            <td colspan="6" class="so-empty">
                                {{ $t('hub.noSalesOrders') }}
                            </td>
                        </tr>
                        <tr
                            v-for="order in pagedItems"
                            :key="order.id"
                            :class="{ checked: checkedRows.includes(order.id) }"
                        >
                            <td class="so-chk-col">
                                <input
                                    type="checkbox"
                                    :value="order.id"
                                    v-model="checkedRows"
                                    class="so-checkbox"
                                />
                            </td>
                            <td
                                class="so-date-cell"
                                @click="
                                    $router.push(
                                        localePath(
                                            '/vendor-hub/sales-orders/view/' +
                                                order.id
                                        )
                                    )
                                "
                            >
                                {{ formatDate(order.date || order.created_at) }}
                            </td>
                            <td>
                                <span
                                    class="so-badge"
                                    :class="statusClass(order.status)"
                                >
                                    {{ statusLabel(order.status) }}
                                </span>
                            </td>
                            <td>
                                <div class="so-cust-cell">
                                    <div class="so-cust-name">
                                        {{
                                            order.customer ||
                                                order.customer_name ||
                                                order.contact_name ||
                                                '—'
                                        }}
                                    </div>
                                    <button
                                        class="so-no-link"
                                        type="button"
                                        @click="
                                            $router.push(
                                                localePath(
                                                    '/vendor-hub/sales-orders/view/' +
                                                        order.id
                                                )
                                            )
                                        "
                                    >
                                        {{
                                            order.no ||
                                                order.document_number ||
                                                '#' + order.id
                                        }}
                                    </button>
                                </div>
                            </td>
                            <td class="so-amount-col so-mono">
                                <CurrencySymbol />{{
                                    formatMoney(
                                        order.amount || order.total_amount || 0
                                    )
                                }}
                            </td>
                            <td>
                                <div class="so-row-actions">
                                    <button
                                        class="so-act-btn"
                                        :title="$t('hub.view')"
                                        @click="
                                            $router.push(
                                                localePath(
                                                    '/vendor-hub/sales-orders/view/' +
                                                        order.id
                                                )
                                            )
                                        "
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.8"
                                        >
                                            <path
                                                d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"
                                            />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>
                                    <button
                                        class="so-act-btn"
                                        :title="$t('hub.edit')"
                                        @click="
                                            $router.push(
                                                localePath(
                                                    '/vendor-hub/sales-orders/edit/' +
                                                        order.id
                                                )
                                            )
                                        "
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.8"
                                        >
                                            <path d="M12 20h9" />
                                            <path
                                                d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"
                                            />
                                        </svg>
                                    </button>
                                    <div class="so-more-row-wrap">
                                        <button
                                            class="so-act-btn"
                                            @click.stop="
                                                toggleRowMenu(order.id)
                                            "
                                        >
                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke-width="2"
                                            >
                                                <circle
                                                    cx="5"
                                                    cy="12"
                                                    r="1.5"
                                                />
                                                <circle
                                                    cx="12"
                                                    cy="12"
                                                    r="1.5"
                                                />
                                                <circle
                                                    cx="19"
                                                    cy="12"
                                                    r="1.5"
                                                />
                                            </svg>
                                        </button>
                                        <div
                                            v-if="openRowMenu === order.id"
                                            class="so-row-menu"
                                        >
                                            <button
                                                class="danger"
                                                @click="
                                                    confirmDelete(order);
                                                    openRowMenu = null;
                                                "
                                            >
                                                {{ $t('hub.delete') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="so-pagination">
                <span class="so-pg-info">
                    {{ (currentPage - 1) * perPage + 1 }}–{{
                        Math.min(currentPage * perPage, filtered.length)
                    }}
                    {{ $t('hub.of') }} {{ filtered.length }}
                    {{ $t('hub.itemsLabel') }}
                </span>
                <div class="so-pg-controls">
                    <button
                        class="so-pg-btn"
                        :disabled="currentPage === 1"
                        @click="currentPage--"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <polyline points="15 18 9 12 15 6" />
                        </svg>
                    </button>
                    <template v-for="p in pageNumbers">
                        <button
                            v-if="p !== '…'"
                            :key="p"
                            class="so-pg-btn"
                            :class="{ active: p === currentPage }"
                            @click="currentPage = p"
                        >
                            {{ p }}
                        </button>
                        <span v-else :key="'e' + p" class="so-pg-ellipsis"
                            >…</span
                        >
                    </template>
                    <button
                        class="so-pg-btn"
                        :disabled="currentPage === totalPages"
                        @click="currentPage++"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Delete confirmation modal -->
        <transition name="so-fade">
            <div
                v-if="showDeleteModal"
                class="so-overlay"
                @click.self="showDeleteModal = false"
            >
                <div class="so-modal">
                    <div class="so-modal-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5">
                            <polyline points="3 6 5 6 21 6" />
                            <path
                                d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"
                            />
                            <line x1="10" y1="11" x2="10" y2="17" />
                            <line x1="14" y1="11" x2="14" y2="17" />
                        </svg>
                    </div>
                    <h3 class="so-modal-title">
                        {{ $t('hub.delete') }}
                    </h3>
                    <p class="so-modal-sub">
                        {{
                            $t('hub.salesOrderDeleteConfirmBody') ||
                                $t('hub.confirmDelete') ||
                                'Are you sure you want to delete this sales order?'
                        }}
                    </p>
                    <div v-if="deleteTarget" class="so-modal-name">
                        {{
                            deleteTarget.no ||
                                deleteTarget.document_number ||
                                '#' + deleteTarget.id
                        }}
                    </div>
                    <div class="so-modal-actions">
                        <button
                            class="vh-btn ghost"
                            type="button"
                            :disabled="deleting"
                            @click="showDeleteModal = false"
                        >
                            {{ $t('hub.cancel') }}
                        </button>
                        <button
                            class="vh-btn danger"
                            type="button"
                            :disabled="deleting"
                            @click="handleDelete"
                        >
                            <span v-if="deleting">⏳</span>
                            {{
                                deleting
                                    ? $t('hub.deleting') || 'Deleting…'
                                    : $t('hub.delete')
                            }}
                        </button>
                    </div>
                </div>
            </div>
        </transition>
    </div>
</template>

<script>
import { mapGetters } from 'vuex';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    layout: 'vendor-hub',

    components: { CurrencySymbol },

    data() {
        return {
            searchQuery: '',
            statusFilter: 'all',
            checkedRows: [],
            allChecked: false,
            showMore: false,
            openRowMenu: null,
            sortKey: 'date',
            sortDir: 1,
            currentPage: 1,
            perPage: 12,
            showDeleteModal: false,
            deleteTarget: null,
            deleting: false
        };
    },

    watch: {
        searchQuery() {
            this.currentPage = 1;
        },
        statusFilter() {
            this.currentPage = 1;
        }
    },

    computed: {
        ...mapGetters({
            salesOrdersList: 'vendorSalesOrders/getSalesOrdersList',
            salesOrdersMeta: 'vendorSalesOrders/getSalesOrdersMeta',
            isLoading: 'vendorSalesOrders/isLoading',
            getError: 'vendorSalesOrders/getError'
        }),

        statCards() {
            const list = this.salesOrdersList;
            if (!Array.isArray(list)) return [];
            const totalFor = key =>
                list
                    .filter(o => (o.status || '').toLowerCase() === key)
                    .reduce(
                        (s, o) => s + Number(o.amount || o.total_amount || 0),
                        0
                    );
            return [
                {
                    key: 'invoiced',
                    label: this.$t('hub.salesOrderStatusInvoiced'),
                    val: this.formatMoney(totalFor('invoiced'))
                },
                {
                    key: 'sent',
                    label: this.$t('hub.salesOrderStatusSent'),
                    val: this.formatMoney(totalFor('sent'))
                },
                {
                    key: 'draft',
                    label: this.$t('hub.salesOrderStatusDraft'),
                    val: this.formatMoney(totalFor('draft'))
                },
                {
                    key: 'cancelled',
                    label: this.$t('hub.salesOrderStatusCancelled'),
                    val: this.formatMoney(totalFor('cancelled'))
                }
            ];
        },

        filtered() {
            const list = this.salesOrdersList;
            if (!Array.isArray(list)) return [];
            const q = this.searchQuery.trim().toLowerCase();
            return list.filter(o => {
                const matchSearch =
                    !q ||
                    [
                        o.no,
                        o.document_number,
                        o.customer,
                        o.customer_name,
                        String(o.id)
                    ]
                        .filter(Boolean)
                        .join(' ')
                        .toLowerCase()
                        .includes(q);
                const matchStatus =
                    this.statusFilter === 'all' ||
                    (o.status || '').toLowerCase() === this.statusFilter;
                return matchSearch && matchStatus;
            });
        },

        sorted() {
            return [...this.filtered].sort((a, b) => {
                const va =
                    this.sortKey === 'date'
                        ? a.date || a.created_at || ''
                        : a.customer || a.customer_name || '';
                const vb =
                    this.sortKey === 'date'
                        ? b.date || b.created_at || ''
                        : b.customer || b.customer_name || '';
                return va < vb ? this.sortDir : va > vb ? -this.sortDir : 0;
            });
        },

        totalPages() {
            return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
        },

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
        },

        pagedItems() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.sorted.slice(start, start + this.perPage);
        },

        overdueTotals() {
            return this.salesOrdersList
                .filter(o => (o.status || '').toLowerCase() === 'overdue')
                .reduce(
                    (s, o) => s + Number(o.amount || o.total_amount || 0),
                    0
                );
        },

        openTotals() {
            return this.salesOrdersList
                .filter(o => (o.status || '').toLowerCase() === 'open')
                .reduce(
                    (s, o) => s + Number(o.amount || o.total_amount || 0),
                    0
                );
        },

        draftTotals() {
            return this.salesOrdersList
                .filter(o => (o.status || '').toLowerCase() === 'draft')
                .reduce(
                    (s, o) => s + Number(o.amount || o.total_amount || 0),
                    0
                );
        }
    },

    mounted() {
        this.loadOrders();
        document.addEventListener('click', this.closeMenus);
    },

    beforeDestroy() {
        document.removeEventListener('click', this.closeMenus);
    },

    methods: {
        loadOrders() {
            this.$store.dispatch('vendorSalesOrders/fetchSalesOrdersList', {
                perPage: 100
            });
        },

        changePage(page) {
            this.currentPage = page;
        },

        toggleSort(key) {
            if (this.sortKey === key) {
                this.sortDir *= -1;
            } else {
                this.sortKey = key;
                this.sortDir = -1;
            }
        },

        toggleAll() {
            this.checkedRows = this.allChecked
                ? this.sorted.map(o => o.id)
                : [];
        },

        toggleRowMenu(id) {
            this.openRowMenu = this.openRowMenu === id ? null : id;
        },

        closeMenus() {
            this.openRowMenu = null;
            this.showMore = false;
        },

        confirmDelete(order) {
            this.deleteTarget = order;
            this.showDeleteModal = true;
        },

        async handleDelete() {
            if (!this.deleteTarget) return;
            this.deleting = true;
            try {
                await this.$store.dispatch(
                    'vendorSalesOrders/deleteSalesOrder',
                    { salesOrderId: this.deleteTarget.id }
                );
                this.showDeleteModal = false;
                this.deleteTarget = null;
                this.$vToastify.success(
                    this.$t('hub.salesOrderDeletedSuccess')
                );
                this.loadOrders();
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.salesOrderDeletedError');
                this.$vToastify.error(msg);
            } finally {
                this.deleting = false;
            }
        },

        statusLabel(status) {
            const map = {
                invoiced: this.$t('hub.salesOrderStatusInvoiced'),
                open: this.$t('hub.salesOrderStatusOpen'),
                draft: this.$t('hub.salesOrderStatusDraft'),
                fulfilled: this.$t('hub.salesOrderStatusFulfilled'),
                overdue: this.$t('hub.salesOrderStatusOverdue'),
                confirmed: this.$t('hub.salesOrderStatusConfirmed'),
                sent: this.$t('hub.salesOrderStatusSent'),
                cancelled: this.$t('hub.salesOrderStatusCancelled')
            };
            const s = (status || '').toLowerCase();
            return (
                map[s] ||
                (status
                    ? status.charAt(0).toUpperCase() + status.slice(1)
                    : '—')
            );
        },

        statusClass(status) {
            const map = {
                invoiced: 'st-invoiced',
                open: 'st-open',
                draft: 'st-draft',
                fulfilled: 'st-fulfilled',
                overdue: 'st-overdue',
                confirmed: 'st-confirmed',
                sent: 'st-sent',
                cancelled: 'st-cancelled'
            };
            return map[(status || '').toLowerCase()] || 'st-draft';
        },

        formatDate(d) {
            if (!d) return '—';
            try {
                return new Date(d).toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
            } catch {
                return d;
            }
        },

        formatMoney(v) {
            try {
                return Number(v).toLocaleString(undefined, {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                });
            } catch {
                return String(v);
            }
        }
    }
};
</script>

<style lang="scss" scoped>
/* ── Header / stats ── */
.so-stats {
    display: flex;
    justify-content: center;
    gap: 64px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}
.so-stat {
    text-align: center;
    cursor: pointer;
    padding: 6px 12px;
    border-radius: 10px;
    transition: background 0.15s;
}
.so-stat:hover {
    background: var(--vh-surface, #f8fafc);
}
.so-stat.active {
    background: #e8f0fb;
    outline: 1.5px solid #134f88;
}
.so-stat-val {
    font-family: var(--font-mono, monospace);
    font-size: 32px;
    font-weight: 700;
    color: #134f88;
    letter-spacing: -0.03em;
    line-height: 1;
}
.so-stat-label {
    font-size: 12px;
    color: var(--vh-text-muted, #6b7280);
    margin-top: 6px;
    font-weight: 500;
}

/* ── More menu ── */
.so-more-wrap {
    position: relative;
}
.so-more-btn {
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
.so-more-btn svg {
    width: 18px;
    height: 18px;
    stroke: var(--vh-text-muted, #6b7280);
}
.so-more-menu {
    position: absolute;
    inset-inline-end: 0;
    top: calc(100% + 6px);
    background: var(--vh-bg, #fff);
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 11px;
    box-shadow: 0 8px 24px rgba(2, 29, 165, 0.12);
    z-index: 100;
    min-width: 140px;
    overflow: hidden;
}
.so-more-menu button {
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
.so-more-menu button:hover {
    background: var(--vh-surface, #f8fafc);
}

/* ── Card / tabs ── */
.so-card {
    padding: 0;
    overflow: hidden;
}
.so-tab-row {
    border-bottom: 2px solid var(--border);
    padding: 0 20px;
}
.so-tab {
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 600;
    color: var(--text2);
    background: none;
    border: none;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
}
.so-tab.active {
    color: #134f88;
    border-bottom-color: #134f88;
}

/* ── Search ── */
.so-search-row {
    padding: 12px 20px;
    border-bottom: 1px solid var(--border);
}
.so-search-in {
    background: var(--bg);
    border-radius: 10px;
    height: 38px;
}
.so-clr {
    background: none;
    border: none;
    cursor: pointer;
    color: var(--text3);
    display: flex;
    align-items: center;
}
.so-clr svg {
    width: 13px;
    height: 13px;
    stroke: currentColor;
}

/* ── Loading / error / empty ── */
.so-loading {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 40px 20px;
    color: var(--text2);
    font-size: 13px;
}
.so-spinner {
    width: 20px;
    height: 20px;
    border: 2px solid var(--border);
    border-top-color: #134f88;
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
}
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
.so-error {
    padding: 40px 20px;
    text-align: center;
    color: var(--text2);
}

/* ── Table ── */
.so-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.so-table thead tr {
    border-bottom: 1px solid var(--border);
}
.so-table th {
    font-size: 11px;
    font-weight: 700;
    color: var(--text3);
    padding: 10px 14px;
    text-align: start;
    white-space: nowrap;
    user-select: none;
}
.so-table td {
    padding: 13px 14px;
    border-bottom: 1px solid #f2f4fc;
    vertical-align: middle;
    background: #fff;
}
.so-table tr:last-child td {
    border-bottom: none;
}
.so-table tr.checked td {
    background: #f5f7ff;
}
.so-table tbody tr:hover td {
    background: #f5f7ff;
}
.so-chk-col {
    width: 40px;
}
.so-amount-col {
    text-align: end;
}
.so-checkbox {
    width: 15px;
    height: 15px;
    cursor: pointer;
    accent-color: #134f88;
}
.so-sortable {
    cursor: pointer;
}
.so-sort-icon {
    width: 10px;
    height: 14px;
    margin-inline-start: 5px;
    vertical-align: middle;
}
.so-date-cell {
    font-family: var(--font-mono, monospace);
    font-weight: 600;
    color: var(--text1);
    cursor: pointer;
}
.so-date-cell:hover {
    color: #134f88;
}
.so-mono {
    font-family: var(--font-mono, monospace);
    font-weight: 700;
}
.so-empty {
    text-align: center;
    padding: 40px;
    color: var(--text3);
    font-size: 13px;
}

/* ── Status badges ── */
.so-badge {
    padding: 4px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    display: inline-block;
}
.st-invoiced {
    background: #e0fff5;
    color: #0ba872;
}
.st-open {
    background: #ebeeff;
    color: #134f88;
}
.st-draft {
    background: #eaf7f8;
    color: #49b8bf;
}
.st-fulfilled {
    background: #edfaf5;
    color: #0db889;
}
.st-overdue {
    background: #fff0f1;
    color: #cf1020;
}
.st-confirmed {
    background: #fff8e1;
    color: #f59e0b;
}
.st-sent {
    background: #e8f0fb;
    color: #134f88;
}
.st-cancelled {
    background: #fef2f2;
    color: #cf1020;
}

/* ── Customer cell ── */
.so-cust-cell {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.so-cust-name {
    font-size: 12px;
    color: var(--text2);
}
.so-no-link {
    background: none;
    border: none;
    cursor: pointer;
    font-family: var(--font-mono, monospace);
    font-size: 12.5px;
    color: #134f88;
    font-weight: 700;
    padding: 0;
    text-align: start;
    border-bottom: 1px dotted rgba(19, 79, 136, 0.3);
}
.so-no-link:hover {
    border-bottom-style: solid;
}

/* ── Row actions ── */
.so-row-actions {
    display: flex;
    align-items: center;
    gap: 2px;
    justify-content: flex-end;
}
.so-act-btn {
    width: 30px;
    height: 30px;
    border-radius: 7px;
    background: none;
    border: 1px solid var(--border);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text2);
    transition: all 0.12s;
}
.so-act-btn svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
}
.so-act-btn:hover {
    background: var(--bg);
    color: #134f88;
}
.so-more-row-wrap {
    position: relative;
}
.so-row-menu {
    position: absolute;
    inset-inline-end: 0;
    top: calc(100% + 4px);
    background: var(--vh-bg, #fff);
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 11px;
    box-shadow: 0 8px 24px rgba(2, 29, 165, 0.12);
    z-index: 100;
    min-width: 140px;
    overflow: hidden;
}
.so-row-menu button {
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
.so-row-menu button:hover {
    background: var(--vh-surface, #f8fafc);
}
.so-row-menu button.danger {
    color: #cf1020;
}

/* ── Pagination ── */
.so-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 20px;
    border-top: 1px solid var(--vh-border, #e5e7eb);
    flex-wrap: wrap;
    gap: 8px;
}
.so-pg-info {
    font-size: 12px;
    color: var(--vh-text-muted, #9ca3af);
}
.so-pg-controls {
    display: flex;
    align-items: center;
    gap: 4px;
}
.so-pg-btn {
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
    transition: background 0.15s, border-color 0.15s;
}
.so-pg-btn svg {
    width: 16px;
    height: 16px;
    stroke: var(--vh-text-muted, #6b7280);
}
.so-pg-btn:hover:not(:disabled) {
    background: #f3f7ff;
    border-color: #134f88;
}
.so-pg-btn.active {
    background: #134f88;
    border-color: #134f88;
    color: #fff;
}
.so-pg-btn:disabled {
    opacity: 0.35;
    cursor: not-allowed;
}
.so-pg-ellipsis {
    font-size: 13px;
    color: var(--vh-text-muted, #9ca3af);
    padding: 0 4px;
}

/* ── Delete Modal ── */
.so-fade-enter-active,
.so-fade-leave-active {
    transition: opacity 0.18s;
}
.so-fade-enter,
.so-fade-leave-to {
    opacity: 0;
}
.so-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.45);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
}
.so-modal {
    background: var(--vh-card, #fff);
    border-radius: 16px;
    padding: 32px 28px 24px;
    max-width: 400px;
    width: 90%;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
    text-align: center;
}
.so-modal-icon svg {
    width: 44px;
    height: 44px;
    stroke: #dc2626;
    margin-bottom: 12px;
}
.so-modal-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--vh-text1, #111827);
    margin: 0 0 8px;
}
.so-modal-sub {
    font-size: 13px;
    color: var(--vh-text2, #6b7280);
    margin: 0 0 10px;
}
.so-modal-name {
    font-size: 14px;
    font-weight: 700;
    color: #134f88;
    background: var(--vh-surface, #f3f4f6);
    border-radius: 8px;
    padding: 6px 14px;
    display: inline-block;
    margin-bottom: 20px;
}
.so-modal-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}
</style>
