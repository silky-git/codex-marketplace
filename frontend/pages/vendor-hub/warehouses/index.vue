<template>
    <div>
        <!-- Animated gradient accent bar -->
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Page header -->
        <div class="vh-ph vh-a1">
            <div>
                <div class="vh-ph-title">{{ $t('hub.warehouses') }}</div>
                <div class="vh-ph-sub">{{ $t('hub.warehousesSub') }}</div>
            </div>
            <div class="vh-ph-actions">
                <button class="vh-btn ghost" type="button">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    {{ $t('hub.export') }}
                </button>
                <nuxt-link
                    :to="localePath('/vendor-hub/warehouses/new')"
                    class="vh-btn pri"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    {{ $t('hub.newWarehouse') }}
                </nuxt-link>
            </div>
        </div>

        <!-- Warehouses table card -->
        <div class="vh-card vh-a2">
            <!-- Toolbar -->
            <div class="vh-toolbar">
                <div class="vh-tool-left">
                    <div class="vh-search-box">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle
                                cx="11"
                                cy="11"
                                r="7"
                                stroke-width="2"
                                stroke="currentColor"
                            />
                            <path
                                d="M20 20l-3.2-3.2"
                                stroke-width="2"
                                stroke="currentColor"
                            />
                        </svg>
                        <input
                            v-model="searchQuery"
                            :placeholder="$t('hub.searchWarehouses')"
                        />
                    </div>
                    <select
                        v-model="statusFilter"
                        class="vh-sel"
                        :aria-label="$t('hub.status')"
                    >
                        <option value="all">{{ $t('hub.all') }}</option>
                        <option value="active">{{ $t('hub.active') }}</option>
                        <option value="inactive">{{
                            $t('hub.inactive')
                        }}</option>
                    </select>
                </div>
                <div class="vh-tool-right">
                    <span v-if="!isLoading" class="vh-chip">
                        <span class="dot"></span>
                        {{ filteredWarehouses.length }}
                        {{ $t('hub.itemsLabel') }}
                        <template v-if="totalPages > 1">
                            &nbsp;·&nbsp;{{
                                $t('hub.pageOf', {
                                    current: currentPage,
                                    total: totalPages
                                })
                            }}
                        </template>
                    </span>
                </div>
            </div>

            <!-- Loading State -->
            <div v-if="isLoading" class="vh-empty">
                <div class="vh-empty-icon">⏳</div>
                <p>{{ $t('hub.loadingWarehouses') }}</p>
            </div>

            <!-- Error State -->
            <div v-else-if="getError" class="vh-empty">
                <div class="vh-empty-icon">⚠️</div>
                <p>{{ getError }}</p>
                <button class="vh-btn pri" type="button" @click="retryLoad">
                    {{ $t('hub.retryLoad') }}
                </button>
            </div>

            <!-- Empty State -->
            <div
                v-else-if="
                    !filteredWarehouses || filteredWarehouses.length === 0
                "
                class="vh-empty"
            >
                <div class="vh-empty-icon">🏭</div>
                <p>
                    {{
                        searchQuery || statusFilter !== 'all'
                            ? $t('hub.noWarehouseFilterResults')
                            : $t('hub.noWarehouses')
                    }}
                </p>
            </div>

            <!-- Table -->
            <div v-else class="vh-tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>{{ $t('hub.warehouseCol') }}</th>
                            <th>{{ $t('hub.city') }}</th>
                            <th>{{ $t('hub.bins') }}</th>
                            <th>{{ $t('hub.capacity') }}</th>
                            <th>{{ $t('hub.status') }}</th>
                            <th>{{ $t('hub.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="warehouse in paginatedWarehouses"
                            :key="warehouse.id || warehouse.code"
                        >
                            <!-- Warehouse name + code -->
                            <td>
                                <div class="vh-pc">
                                    <div
                                        class="wh-av"
                                        :style="whAvStyle(warehouse)"
                                    >
                                        {{
                                            getInitials(
                                                warehouse.name || warehouse.code
                                            )
                                        }}
                                    </div>
                                    <div>
                                        <nuxt-link
                                            :to="
                                                `/vendor-hub/warehouses/view/${warehouse.id}`
                                            "
                                            class="vh-pnm vh-pnm-link"
                                        >
                                            {{ warehouse.name || 'Untitled' }}
                                        </nuxt-link>
                                        <div class="vh-psk">
                                            {{
                                                warehouse.code ||
                                                    warehouse.id ||
                                                    'N/A'
                                            }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <!-- City -->
                            <td>{{ warehouse.city || 'N/A' }}</td>
                            <!-- Bins -->
                            <td class="vh-mono">
                                {{
                                    warehouse.bins != null
                                        ? warehouse.bins
                                        : warehouse.bin_count != null
                                        ? warehouse.bin_count
                                        : 'N/A'
                                }}
                            </td>
                            <!-- Capacity bar -->
                            <td>
                                <div class="wh-cap-row">
                                    <div class="wh-cap-bar">
                                        <div
                                            class="wh-cap-fill"
                                            :style="capFillStyle(warehouse)"
                                        ></div>
                                    </div>
                                    <div class="vh-mono wh-cap-pct">
                                        {{ getCapacityPct(warehouse) }}%
                                    </div>
                                </div>
                            </td>
                            <!-- Status badge -->
                            <td>
                                <span
                                    class="vh-tg"
                                    :class="
                                        isWarehouseActive(warehouse)
                                            ? 'up'
                                            : 'neu'
                                    "
                                >
                                    {{
                                        isWarehouseActive(warehouse)
                                            ? $t('hub.active')
                                            : $t('hub.inactive')
                                    }}
                                </span>
                            </td>
                            <!-- Actions -->
                            <td>
                                <div class="vh-row-actions">
                                    <nuxt-link
                                        :to="
                                            localePath(
                                                `/vendor-hub/warehouses/view/${warehouse.id}`
                                            )
                                        "
                                        class="vh-icon-btn"
                                        :title="$t('hub.view')"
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
                                    </nuxt-link>
                                    <nuxt-link
                                        :to="
                                            localePath(
                                                `/vendor-hub/warehouses/edit/${warehouse.id}`
                                            )
                                        "
                                        class="vh-icon-btn"
                                        :title="$t('hub.edit')"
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
                                    </nuxt-link>
                                    <button
                                        class="vh-icon-btn danger"
                                        type="button"
                                        :title="$t('hub.deleteWarehouse')"
                                        @click="
                                            confirmDeleteId = warehouse.id;
                                            confirmDeleteName =
                                                warehouse.name ||
                                                warehouse.code;
                                        "
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.8"
                                        >
                                            <polyline points="3 6 5 6 21 6" />
                                            <path
                                                d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"
                                            />
                                            <path d="M10 11v6M14 11v6" />
                                            <path
                                                d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"
                                            />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination footer -->
            <div v-if="totalPages > 1" class="vh-pg-bar">
                <div class="vh-pg-info">
                    {{ (currentPage - 1) * perPage + 1 }}–{{
                        Math.min(
                            currentPage * perPage,
                            filteredWarehouses.length
                        )
                    }}
                    {{ $t('hub.of') }} {{ filteredWarehouses.length }}
                    {{ $t('hub.itemsLabel') }}
                </div>
                <div class="vh-pg-controls">
                    <button
                        class="vh-pg-btn prev"
                        type="button"
                        :disabled="currentPage === 1"
                        :aria-label="$t('hub.prevPage')"
                        @click="prevPage"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path d="M15 18l-6-6 6-6" />
                        </svg>
                    </button>

                    <button
                        v-for="page in pageNumbers"
                        :key="page"
                        class="vh-pg-btn"
                        :class="{
                            active: page === currentPage,
                            ellipsis: page === '…'
                        }"
                        type="button"
                        :disabled="page === '…'"
                        @click="page !== '…' && goToPage(page)"
                    >
                        {{ page }}
                    </button>

                    <button
                        class="vh-pg-btn next"
                        type="button"
                        :disabled="currentPage === totalPages"
                        :aria-label="$t('hub.nextPage')"
                        @click="nextPage"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path d="M9 18l6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div
            v-if="confirmDeleteId"
            class="whl-modal-backdrop"
            @click.self="confirmDeleteId = null"
        >
            <div class="whl-modal-box">
                <div class="whl-modal-icon-wrap">
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="1.5"
                        class="whl-modal-icon"
                    >
                        <circle cx="12" cy="12" r="9" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </div>
                <h3 class="whl-modal-title">
                    {{ $t('hub.deleteWarehouseTitle') }}
                </h3>
                <p class="whl-modal-sub">
                    {{ $t('hub.confirmDeleteWarehouse') }}<br />
                    <strong>{{ confirmDeleteName }}</strong>
                </p>
                <div class="whl-modal-actions">
                    <button
                        class="whl-btn-delete"
                        type="button"
                        :disabled="deleting"
                        @click="doDelete"
                    >
                        {{ deleting ? '…' : $t('hub.deleteWarehouseConfirm') }}
                    </button>
                    <button
                        class="whl-btn-cancel"
                        type="button"
                        @click="confirmDeleteId = null"
                    >
                        {{ $t('hub.cancelDelete') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters } from 'vuex';

export default {
    name: 'VendorHubWarehouses',
    layout: 'vendor-hub',

    data() {
        return {
            searchQuery: '',
            statusFilter: 'all',
            currentPage: 1,
            perPage: 12,
            confirmDeleteId: null,
            confirmDeleteName: '',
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
        ...mapGetters('vendorWarehouses', [
            'getWarehousesList',
            'getWarehousesMeta',
            'isLoading',
            'getError',
            'getTotalCount'
        ]),

        vendorId() {
            return this.$store.getters['home/getProfile']?.company?.id;
        },

        filteredWarehouses() {
            const warehouses = this.getWarehousesList;
            if (!Array.isArray(warehouses)) return [];

            const query = this.searchQuery.trim().toLowerCase();

            return warehouses.filter(w => {
                const matchesSearch =
                    !query ||
                    (w.name || '').toLowerCase().includes(query) ||
                    (w.code || '').toLowerCase().includes(query) ||
                    (w.city || '').toLowerCase().includes(query);

                const active = this.isWarehouseActive(w);
                const matchesStatus =
                    this.statusFilter === 'all' ||
                    (this.statusFilter === 'active' && active) ||
                    (this.statusFilter === 'inactive' && !active);

                return matchesSearch && matchesStatus;
            });
        },

        paginatedWarehouses() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filteredWarehouses.slice(start, start + this.perPage);
        },

        totalPages() {
            return Math.max(
                1,
                Math.ceil(this.filteredWarehouses.length / this.perPage)
            );
        },

        pageNumbers() {
            const total = this.totalPages;
            const current = this.currentPage;
            if (total <= 7)
                return Array.from({ length: total }, (_, i) => i + 1);

            const pages = [];
            pages.push(1);
            if (current > 3) pages.push('…');
            for (
                let i = Math.max(2, current - 1);
                i <= Math.min(total - 1, current + 1);
                i++
            ) {
                pages.push(i);
            }
            if (current < total - 2) pages.push('…');
            pages.push(total);
            return pages;
        }
    },

    mounted() {
        this.loadWarehouses();
    },

    methods: {
        loadWarehouses() {
            this.$store.dispatch('vendorWarehouses/fetchWarehousesList', {
                perPage: 100
            });
        },

        retryLoad() {
            this.currentPage = 1;
            this.loadWarehouses();
        },

        goToPage(page) {
            this.currentPage = page;
        },

        prevPage() {
            if (this.currentPage > 1) this.currentPage--;
        },

        nextPage() {
            if (this.currentPage < this.totalPages) this.currentPage++;
        },

        isWarehouseActive(warehouse) {
            return (
                warehouse.status === 'active' ||
                warehouse.enabled === true ||
                warehouse.is_active === true
            );
        },

        getCapacityPct(warehouse) {
            const pct =
                warehouse.capacityPct != null
                    ? warehouse.capacityPct
                    : warehouse.capacity_pct != null
                    ? warehouse.capacity_pct
                    : null;
            if (pct != null) return Math.min(100, Math.max(0, Math.round(pct)));
            return 0;
        },

        capFillStyle(warehouse) {
            const pct = this.getCapacityPct(warehouse);
            return {
                width: pct + '%',
                height: '100%',
                background:
                    pct > 75
                        ? 'var(--vh-red, #ef4444)'
                        : 'linear-gradient(90deg, var(--vh-mint, #10cdab), var(--vh-teal-blue, #0aa389))'
            };
        },

        getInitials(name) {
            if (!name) return '?';
            return name
                .split(' ')
                .map(w => w[0])
                .join('')
                .slice(0, 2)
                .toUpperCase();
        },

        avColors() {
            return ['#EBEEff', '#EDFAF5', '#EAF7F8', '#FFF8ED'];
        },

        whAvStyle(warehouse) {
            const name = warehouse.name || '';
            const colors = this.avColors();
            const idx = name.charCodeAt(0) % colors.length || 0;
            return {
                background: colors[idx],
                color: '#134F88',
                fontWeight: 700,
                fontSize: '12px',
                flexShrink: 0
            };
        },

        async doDelete() {
            this.deleting = true;
            try {
                await this.$store.dispatch('vendorWarehouses/deleteWarehouse', {
                    warehouseId: this.confirmDeleteId
                });
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2000
                });
                this.$vToastify.success(this.$t('hub.warehouseDeletedSuccess'));
                this.confirmDeleteId = null;
                this.loadWarehouses();
            } catch (err) {
                console.error('Failed to delete warehouse:', err);
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 3000
                });
                this.$vToastify.error(this.$t('hub.warehouseDeletedError'));
            } finally {
                this.deleting = false;
            }
        }
    }
};
</script>

<style>
/* Pagination bar */
.vh-pg-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    border-top: 1px solid var(--vh-border);
    flex-wrap: wrap;
    gap: 12px;
}

.vh-pg-info {
    font-size: 13px;
    color: var(--vh-text2);
}

.vh-pg-controls {
    display: flex;
    align-items: center;
    gap: 4px;
}

.vh-pg-btn {
    min-width: 32px;
    height: 32px;
    padding: 0 6px;
    border: 1px solid #e5e7eb;
    border-radius: 9px;
    background: #ffffff;
    color: #6b7280;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s, border-color 0.2s, color 0.2s, box-shadow 0.2s;
    line-height: 1;
    font-family: inherit;
}

.vh-pg-btn svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    stroke-width: 2;
}

.vh-pg-btn:hover:not(:disabled):not(.active):not(.ellipsis) {
    background: #f8fafc;
    color: #29265f;
}

.vh-pg-btn.active {
    background: linear-gradient(135deg, #29265f 0%, #3e3c6f 100%);
    border-color: rgba(41, 38, 95, 0.35);
    color: #ffffff;
    cursor: default;
    box-shadow: 0 4px 12px rgba(41, 38, 95, 0.25);
}

.vh-pg-btn.ellipsis {
    border-color: transparent;
    background: transparent;
    cursor: default;
    color: #9ca3af;
}

.vh-pg-btn:disabled:not(.active) {
    opacity: 0.35;
    cursor: not-allowed;
}

.wh-av {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 12px;
    color: #134f88;
    flex-shrink: 0;
}

.wh-cap-row {
    display: flex;
    align-items: center;
    gap: 10px;
    justify-content: flex-end;
}

.wh-cap-bar {
    width: 100px;
    height: 6px;
    background: #eef1f8;
    border-radius: 6px;
    overflow: hidden;
}

.wh-cap-pct {
    font-weight: 700;
    min-width: 40px;
    text-align: end;
}

/* ── Product/warehouse name link ────────────────────────────── */
.vh-pnm-link {
    color: inherit;
    text-decoration: none;
    font-weight: 600;
    &:hover {
        color: var(--vh-pri);
        text-decoration: underline;
    }
}

/* ── Delete button danger variant ───────────────────────────── */
.vh-icon-btn.danger:hover {
    background: #fef2f2;
    color: #ef4444;
    border-color: #fecaca;
}

/* ── Delete confirmation modal ───────────────────────────────── */
.whl-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(17, 24, 39, 0.45);
    backdrop-filter: blur(2px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1100;
    padding: 16px;
}
.whl-modal-box {
    background: #fff;
    border-radius: 20px;
    padding: 32px 28px 24px;
    max-width: 400px;
    width: 100%;
    box-shadow: 0 20px 60px rgba(17, 24, 39, 0.18);
    text-align: center;
}
.whl-modal-icon-wrap {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: #fef2f2;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
}
.whl-modal-icon {
    width: 28px;
    height: 28px;
    stroke: #ef4444;
    fill: none;
}
.whl-modal-title {
    font-size: 17px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 8px;
}
.whl-modal-sub {
    font-size: 13.5px;
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 24px;
}
.whl-modal-sub strong {
    color: #111827;
}
.whl-modal-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}
.whl-btn-delete {
    padding: 9px 22px;
    border-radius: 10px;
    border: none;
    background: #ef4444;
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: background 0.15s;
}
.whl-btn-delete:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.whl-btn-delete:hover:not(:disabled) {
    background: #dc2626;
}
.whl-btn-cancel {
    padding: 9px 22px;
    border-radius: 10px;
    border: 1.5px solid #e5e7eb;
    background: #fff;
    color: #374151;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.15s;
}
.whl-btn-cancel:hover {
    border-color: #d1d5db;
    background: #f9fafb;
}
</style>
