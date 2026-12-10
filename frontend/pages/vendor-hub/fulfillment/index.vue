<template>
    <div>
        <div class="vh-grad-bar ful-a1"></div>

        <!-- Page header -->
        <div class="ful-ph ful-a1">
            <div>
                <div class="ful-ph-title">{{ $t('hub.fulfillment') }}</div>
                <div class="ful-ph-sub">{{ $t('hub.fulfillmentSub') || 'Picking, packing, receiving, and handoff' }}</div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <button class="ful-btn ghost" type="button">{{ $t('hub.export') || 'Export' }}</button>
                <button class="ful-btn pri" type="button">{{ $t('hub.new') || 'New' }}</button>
            </div>
        </div>

        <!-- Table card -->
        <div class="card ful-card ful-a2">

            <!-- Toolbar: search + filter + count -->
            <div class="ful-toolbar">
                <div class="ful-toolbar-left">
                    <div class="in ful-search-in">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="11" cy="11" r="7" stroke-width="2" />
                            <path d="M20 20l-3.2-3.2" stroke-width="2" />
                        </svg>
                        <input v-model="searchQuery" :placeholder="$t('hub.search') || 'Search…'" />
                        <button v-if="searchQuery" class="ful-clr" type="button" @click="searchQuery = ''">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </div>
                    <div class="ful-sel-wrap">
                        <select v-model="statusFilter" class="ful-sel">
                            <option value="all">{{ $t('hub.all') || 'All' }}</option>
                            <option value="picking">{{ $t('hub.picking') || 'Picking' }}</option>
                            <option value="ready_picking">{{ $t('hub.readyPicking') || 'Ready Picking' }}</option>
                            <option value="packed">{{ $t('hub.packed') || 'Packed' }}</option>
                            <option value="ready_shipping">{{ $t('hub.readyShipping') || 'Ready Shipping' }}</option>
                            <option value="fulfilled">{{ $t('hub.fulfilled') || 'Fulfilled' }}</option>
                            <option value="shipped">{{ $t('hub.shipped') || 'Shipped' }}</option>
                        </select>
                        <svg class="ful-sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </div>
                </div>
                <div class="ful-toolbar-right">
                    <span class="ful-chip">
                        <span class="ful-dot"></span>
                        {{ filtered.length }} {{ $t('hub.items') || 'items' }}
                    </span>
                </div>
            </div>

            <!-- Loading -->
            <div v-if="isLoading" class="ful-empty">
                <div class="ful-empty-icon">⏳</div>
                <p>{{ $t('hub.loading') || 'Loading…' }}</p>
            </div>

            <!-- Error -->
            <div v-else-if="loadError" class="ful-empty">
                <div class="ful-empty-icon">⚠️</div>
                <p>{{ loadError }}</p>
                <button class="ful-btn pri" type="button" @click="load">{{ $t('hub.retry') || 'Retry' }}</button>
            </div>

            <!-- Table -->
            <div v-else class="tbl-wrap">
                <table class="ful-table">
                    <thead>
                        <tr>
                            <th>{{ $t('hub.reference') || 'Reference' }}</th>
                            <th>{{ $t('hub.type') || 'Type' }}</th>
                            <th>{{ $t('hub.doc') || 'Doc' }}</th>
                            <th>{{ $t('hub.warehouse') || 'Warehouse' }}</th>
                            <th>{{ $t('hub.date') || 'Date' }}</th>
                            <th>{{ $t('hub.status') || 'Status' }}</th>
                            <th class="ful-th-actions">{{ $t('hub.actions') || 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="ful-empty">
                                {{ searchQuery || statusFilter !== 'all' ? ($t('hub.noFulfillmentsFilter') || 'No fulfillments match your filter.') : ($t('hub.noFulfillments') || 'No fulfillments yet.') }}
                            </td>
                        </tr>
                        <tr v-for="row in paginated" v-else :key="row.id">
                            <td class="ful-ref-col">{{ row.name || '—' }}</td>
                            <td>{{ docType(row) }}</td>
                            <td class="ful-doc-col">{{ docNumber(row) }}</td>
                            <td>{{ warehouseName(row) }}</td>
                            <td class="ful-date-col">{{ formatDate(row.created_at) }}</td>
                            <td>
                                <span class="ful-badge" :class="badgeClass(row.status)">
                                    {{ statusLabel(row.status) }}
                                </span>
                            </td>
                            <td class="ful-td-actions">
                                <div class="ful-row-actions">
                                    <nuxt-link :to="localePath('/vendor-hub/fulfillment/' + row.id)" class="ful-act-btn" title="View">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </nuxt-link>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'VendorHubFulfillment',
    layout: 'vendor-hub',

    head() {
        return { title: this.$t('hub.fulfillment') + ' — Vendor Hub' };
    },

    data() {
        return {
            searchQuery: '',
            statusFilter: 'all',
            currentPage: 1,
            perPage: 25,
        };
    },

    watch: {
        searchQuery() { this.currentPage = 1; },
        statusFilter() { this.currentPage = 1; },
    },

    computed: {
        fulfillments() {
            return this.$store.getters['vendorFulfillment/getFulfillmentList'];
        },
        isLoading() {
            return this.$store.getters['vendorFulfillment/isLoading'];
        },
        loadError() {
            return this.$store.getters['vendorFulfillment/getError'];
        },
        filtered() {
            const q = this.searchQuery.trim().toLowerCase();
            return this.fulfillments.filter(r => {
                const searchStr = [
                    r.name,
                    r.document?.document_number,
                    r.document?.type,
                    r.warehouse?.name,
                    r.status
                ].filter(Boolean).join(' ').toLowerCase();
                const matchSearch = !q || searchStr.includes(q);
                const matchStatus = this.statusFilter === 'all' || (r.status || '').toLowerCase() === this.statusFilter;
                return matchSearch && matchStatus;
            });
        },
        paginated() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filtered.slice(start, start + this.perPage);
        },
    },

    mounted() { this.load(); },

    methods: {
        load() {
            this.$store.dispatch('vendorFulfillment/fetchFulfillmentList', {
                page: this.currentPage,
                perPage: this.perPage,
            });
        },
        docType(row) {
            if (!row.document) return '—';
            const typeMap = {
                'sales-order': this.$t('hub.salesOrder') || 'Sales Order',
                'purchase-order': this.$t('hub.purchaseOrder') || 'Purchase Order',
                'transfer-order': this.$t('hub.transferOrder') || 'Transfer Order',
            };
            return typeMap[row.document.type] || row.document.type || '—';
        },
        docNumber(row) {
            return row.document?.document_number || '—';
        },
        warehouseName(row) {
            return row.warehouse?.name || '—';
        },
        formatDate(dateStr) {
            if (!dateStr) return '—';
            try {
                const d = new Date(dateStr);
                return d.toLocaleDateString('en-GB', { year: 'numeric', month: 'short', day: 'numeric' });
            } catch {
                return dateStr;
            }
        },
        badgeClass(status) {
            const s = (status || '').toLowerCase().replace(/\s+/g, '_');
            return 'st-' + (s || 'picking');
        },
        statusLabel(status) {
            const map = {
                picking: this.$t('hub.picking') || 'Picking',
                ready_picking: this.$t('hub.readyPicking') || 'Ready Picking',
                packed: this.$t('hub.packed') || 'Packed',
                ready_packing: this.$t('hub.readyPacking') || 'Ready Packing',
                ready_shipping: this.$t('hub.readyShipping') || 'Ready Shipping',
                shipped: this.$t('hub.shipped') || 'Shipped',
                fulfilled: this.$t('hub.fulfilled') || 'Fulfilled',
                receiving: this.$t('hub.receiving') || 'Receiving',
            };
            return map[(status || '').toLowerCase()] || status || '—';
        },
    },
};
</script>

<style scoped>
/* Animations */
.ful-a1 { animation: fulFade .4s ease both; }
.ful-a2 { animation: fulFade .4s .08s ease both; }
@keyframes fulFade {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Page header */
.ful-ph {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 20px 24px 16px;
    gap: 12px;
    flex-wrap: wrap;
}
.ful-ph-title {
    font-size: 22px;
    font-weight: 800;
    color: var(--vh-text1, #111827);
    letter-spacing: -.01em;
}
.ful-ph-sub {
    font-size: 12.5px;
    color: var(--vh-text-muted, #6b7280);
    margin-top: 3px;
}

/* Buttons */
.ful-btn {
    display: inline-flex;
    align-items: center;
    padding: 8px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all .15s;
}
.ful-btn.pri { background: linear-gradient(135deg, #134f88, #1a6bad); color: #fff; }
.ful-btn.pri:hover { background: linear-gradient(135deg, #0f3d6b, #134f88); }
.ful-btn.ghost { background: #fff; border: 1.5px solid var(--vh-border, #e5e7eb); color: var(--vh-text1, #374151); }
.ful-btn.ghost:hover { background: var(--vh-surface, #f8fafc); }

/* Card */
.card {
    background: #fff;
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
    overflow: hidden;
}
.ful-card { padding: 0; }

/* Toolbar */
.ful-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 18px;
    gap: 10px;
    flex-wrap: wrap;
}
.ful-toolbar-left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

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
.ful-search-in { height: 36px; min-width: 190px; }
.ful-search-in input { flex: 1; border: none; background: transparent; outline: none; font-size: 13px; color: var(--vh-text, #1a202c); }
.ful-search-in input::placeholder { color: var(--vh-text-muted, #9ca3af); }
.ful-clr { background: none; border: none; cursor: pointer; padding: 2px; display: flex; align-items: center; }
.ful-clr svg { width: 13px; height: 13px; stroke: var(--vh-text-muted, #9ca3af); }

/* Select */
.ful-sel-wrap { position: relative; display: flex; align-items: center; }
.ful-sel {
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
.ful-sel:focus { border-color: #134f88; }
.ful-sel-arrow { position: absolute; right: 10px; width: 14px; height: 14px; stroke: var(--vh-text-muted, #9ca3af); pointer-events: none; }

/* Chip */
.ful-chip { display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; font-weight: 600; color: var(--vh-text-muted, #6b7280); }
.ful-dot { width: 8px; height: 8px; border-radius: 50%; background: #22c55e; flex-shrink: 0; }

/* Table */
.tbl-wrap { overflow-x: auto; }
.ful-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.ful-table th {
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--vh-text-muted, #9ca3af);
    padding: 0 16px 12px;
    text-align: start;
    border-bottom: 2px solid var(--vh-border, #e5e7eb);
    white-space: nowrap;
}
.ful-th-actions { text-align: end; }
.ful-table td { padding: 15px 16px; border-bottom: 1px solid #f2f4fc; vertical-align: middle; }
.ful-table tr:last-child td { border-bottom: none; }
.ful-table tbody tr:hover td { background: #f8faff; }

.ful-ref-col  { font-family: var(--font-mono, monospace); font-weight: 800; color: var(--vh-text1, #111827); }
.ful-doc-col  { font-family: var(--font-mono, monospace); color: var(--vh-text-muted, #6b7280); }
.ful-date-col { font-family: var(--font-mono, monospace); color: var(--vh-text-muted, #6b7280); }
.ful-td-actions { text-align: end; }

/* Badges */
.ful-badge { display: inline-flex; align-items: center; padding: 4px 11px; border-radius: 20px; font-size: 11.5px; font-weight: 700; white-space: nowrap; }
.st-picking        { background: #eef2ff; color: #4f46e5; }
.st-ready_picking   { background: #e0e7ff; color: #3730a3; }
.st-packed          { background: #ecfdf5; color: #059669; }
.st-ready_packing   { background: #d1fae5; color: #047857; }
.st-ready_shipping  { background: #dbeafe; color: #1d4ed8; }
.st-shipped         { background: #eff6ff; color: #1d4ed8; }
.st-fulfilled       { background: #ecfdf5; color: #0d9488; }
.st-receiving       { background: #fff7ed; color: #c2410c; }

/* Row actions */
.ful-row-actions { display: flex; align-items: center; gap: 4px; justify-content: flex-end; }
.ful-act-btn {
    width: 30px; height: 30px; border-radius: 7px;
    background: none; border: 1px solid var(--vh-border, #e5e7eb);
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    color: var(--vh-text-muted, #9ca3af); transition: all .12s;
}
.ful-act-btn svg { width: 14px; height: 14px; stroke: currentColor; }
.ful-act-btn:hover { background: var(--vh-surface, #f8fafc); color: #134f88; border-color: #c7d9f0; }

/* Empty */
.ful-empty { text-align: center; padding: 48px 20px; color: var(--vh-text-muted, #9ca3af); font-size: 13px; }
.ful-empty-icon { font-size: 30px; margin-bottom: 10px; }
</style>
