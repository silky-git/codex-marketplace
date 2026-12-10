<template>
    <div>
        <!-- Animated gradient accent bar -->
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Page header -->
        <div class="vh-ph vh-a1">
            <div>
                <div class="db-breadcrumb">
                    <span>{{ $t('hub.dashboardTitle') }}</span>
                    <span class="db-sep">›</span>
                    <span>{{ $t('hub.dashboard') }}</span>
                </div>
                <div class="vh-ph-title">{{ $t('hub.dashboardTitle') }}</div>
                <div class="vh-ph-sub">
                    {{ $t('hub.dashboardSub') }} — {{ today }}
                </div>
            </div>
            <div style="display:flex;gap:10px;">
                <button class="vh-btn ghost">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    {{ $t('hub.export') }}
                </button>
                <button class="vh-btn pri">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    {{ $t('hub.newOrder') }}
                </button>
            </div>
        </div>

        <!-- Alert banner -->
        <div class="db-alert vh-a2">
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke-width="2"
                class="db-alert-icon"
            >
                <path
                    d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"
                />
                <line x1="12" y1="9" x2="12" y2="13" />
                <line x1="12" y1="17" x2="12.01" y2="17" />
            </svg>
            <span>{{ $t('hub.alertOrdersText') }}</span>
            <nuxt-link
                :to="localePath('/vendor-hub/sales-orders')"
                class="db-alert-action"
            >
                {{ $t('hub.viewOrders') }}
            </nuxt-link>
        </div>

        <!-- KPI cards -->
        <div class="db-kpi-grid vh-a2">
            <div v-for="kpi in kpis" :key="kpi.key" class="db-kpi-card">
                <div class="db-kpi-top">
                    <div class="db-kpi-icon">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke-width="1.8"
                            v-html="kpi.icon"
                        ></svg>
                    </div>
                    <span class="db-badge" :class="kpi.trend > 0 ? 'up' : 'dn'">
                        {{ Math.abs(kpi.trend) }}%
                    </span>
                </div>
                <div class="db-kpi-lbl">{{ $t('hub.' + kpi.key) }}</div>
                <div class="db-kpi-val"><currency-symbol />{{ kpi.value }}</div>
                <div class="db-kpi-sub">
                    <svg viewBox="0 0 60 22" class="db-sparkline">
                        <polyline
                            :points="sparkPoints(kpi.spark)"
                            fill="none"
                            :stroke="kpi.trend > 0 ? '#10b981' : '#ef4444'"
                            stroke-width="1.5"
                            stroke-linejoin="round"
                            stroke-linecap="round"
                        />
                    </svg>
                    <span>{{ $t('hub.vsLastMonth') }}</span>
                </div>
            </div>
        </div>

        <!-- Top products + Recent orders -->
        <div class="db-g21 vh-a3">
            <!-- Top products table -->
            <div class="vh-card">
                <div class="db-card-hd">
                    <div>
                        <div class="db-card-t">{{ $t('hub.topProducts') }}</div>
                        <div class="db-card-s">
                            {{ $t('hub.byB2BRevenue') }}
                        </div>
                    </div>
                    <nuxt-link
                        :to="localePath('/vendor-hub/products')"
                        class="vh-btn ghost db-hd-btn"
                    >
                        {{ $t('hub.viewAll') }}
                    </nuxt-link>
                </div>
                <div class="db-table-wrap">
                    <table class="db-table">
                        <thead>
                            <tr>
                                <th>{{ $t('hub.productCol') }}</th>
                                <th class="db-th-end">
                                    {{ $t('hub.ordersCol') }}
                                </th>
                                <th class="db-th-end">
                                    {{ $t('hub.revenueCol') }}
                                </th>
                                <th class="db-th-end">
                                    {{ $t('hub.trendCol') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="p in topProducts" :key="p.id">
                                <td>
                                    <div class="db-product-cell">
                                        <div
                                            class="db-product-icon"
                                            :style="{ background: p.bg }"
                                        >
                                            {{ p.e }}
                                        </div>
                                        <div>
                                            <div class="db-product-name">
                                                {{ p.name }}
                                            </div>
                                            <div class="db-product-sku">
                                                {{ p.sku }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="db-mono db-td-end">
                                    {{ p.orders }}
                                </td>
                                <td class="db-mono db-td-end db-bold">
                                    <currency-symbol />{{ p.rev }}
                                </td>
                                <td class="db-td-end">
                                    <span
                                        class="vh-tg"
                                        :class="p.up ? 'up' : 'dn'"
                                        >{{ p.ch }}</span
                                    >
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent orders -->
            <div class="vh-card">
                <div class="db-card-hd">
                    <div>
                        <div class="db-card-t">
                            {{ $t('hub.recentOrders') }}
                        </div>
                        <div class="db-card-s">{{ $t('hub.last24Hours') }}</div>
                    </div>
                    <nuxt-link
                        :to="localePath('/vendor-hub/sales-orders')"
                        class="vh-btn ghost db-hd-btn"
                    >
                        {{ $t('hub.viewAll') }}
                    </nuxt-link>
                </div>
                <div class="db-order-list">
                    <div
                        v-for="o in recentOrders"
                        :key="o.id"
                        class="db-order-row"
                    >
                        <div class="db-avatar">{{ o.init }}</div>
                        <div class="db-order-info">
                            <div class="db-order-id">#{{ o.id }}</div>
                            <div class="db-order-co">{{ o.co }}</div>
                        </div>
                        <div class="db-order-right">
                            <div class="db-order-amt">
                                <currency-symbol />{{ o.amt }}
                            </div>
                            <span class="vh-tg" :class="statusClass(o.st)">{{
                                o.st
                            }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top buyers -->
        <div class="vh-card vh-a4">
            <div class="db-card-hd">
                <div>
                    <div class="db-card-t">{{ $t('hub.topBuyers') }}</div>
                    <div class="db-card-s">{{ $t('hub.byTotalSpend') }}</div>
                </div>
                <nuxt-link
                    :to="localePath('/vendor-hub/customers')"
                    class="vh-btn ghost db-hd-btn"
                >
                    {{ $t('hub.viewAll') }}
                </nuxt-link>
            </div>
            <div class="db-buyer-list">
                <div v-for="b in topBuyers" :key="b.id" class="db-buyer-row">
                    <div class="db-avatar">{{ b.i }}</div>
                    <div class="db-buyer-info">
                        <div class="db-buyer-name">{{ b.name }}</div>
                        <div class="db-buyer-orders">{{ b.orders }} orders</div>
                    </div>
                    <div class="db-buyer-right">
                        <div class="db-buyer-spend">
                            <currency-symbol />{{ b.spend }}
                        </div>
                        <span
                            class="db-tier-tag"
                            :class="b.tier === 'VIP' ? 'blue' : 'green'"
                            >{{ b.tier }}</span
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters } from 'vuex';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    components: { CurrencySymbol },
    name: 'VendorHubDashboard',
    layout: 'vendor-hub',
    head() {
        return { title: this.$t('hub.dashboardTitle') + ' — Vendor Hub' };
    },
    data() {
        return {
            today: new Date().toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            }),
            kpis: [
                {
                    key: 'totalRevenue',
                    value: '4.82M',
                    trend: 18.4,
                    spark: [40, 45, 42, 55, 52, 60, 58, 70, 68, 72, 80, 85],
                    icon:
                        '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>'
                },
                {
                    key: 'totalOrders',
                    value: '1,284',
                    trend: 12.1,
                    spark: [30, 35, 33, 45, 44, 50, 52, 58, 60, 65, 68, 72],
                    icon:
                        '<path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/>'
                },
                {
                    key: 'totalRFQs',
                    value: '247',
                    trend: 8.7,
                    spark: [20, 22, 21, 25, 24, 28, 30, 32, 31, 35, 38, 40],
                    icon:
                        '<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>'
                },
                {
                    key: 'avgOrderValue',
                    value: '3,754',
                    trend: -2.3,
                    spark: [60, 55, 58, 50, 52, 48, 52, 50, 54, 52, 48, 45],
                    icon: '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>'
                }
            ],
            topProducts: [
                {
                    id: 1,
                    name: 'Industrial Valves 4"',
                    sku: 'SKU-10234',
                    e: '🔧',
                    bg: '#EBEEff',
                    orders: 142,
                    rev: '842K',
                    ch: '+18%',
                    up: true
                },
                {
                    id: 2,
                    name: 'Safety Gloves Pro XL',
                    sku: 'SKU-20891',
                    e: '🧤',
                    bg: '#E3FDF5',
                    orders: 98,
                    rev: '421K',
                    ch: '+12%',
                    up: true
                },
                {
                    id: 3,
                    name: 'LED Work Lights 100W',
                    sku: 'SKU-50238',
                    e: '💡',
                    bg: '#EAF7F8',
                    orders: 65,
                    rev: '218K',
                    ch: '+22%',
                    up: true
                },
                {
                    id: 4,
                    name: 'Chemical Drums 200L',
                    sku: 'SKU-40567',
                    e: '🛢️',
                    bg: '#FFF8F2',
                    orders: 44,
                    rev: '295K',
                    ch: '-3%',
                    up: false
                }
            ],
            recentOrders: [
                {
                    id: '90021',
                    init: 'AN',
                    co: 'Al-Najd Trading',
                    amt: '84,200',
                    st: 'processing'
                },
                {
                    id: '90020',
                    init: 'GI',
                    co: 'Gulf Industrial',
                    amt: '42,000',
                    st: 'active'
                },
                {
                    id: '90019',
                    init: 'RS',
                    co: 'Riyadh Supplies',
                    amt: '18,400',
                    st: 'active'
                },
                {
                    id: '90018',
                    init: 'MT',
                    co: 'Modern Tech Est.',
                    amt: '7,250',
                    st: 'pending'
                },
                {
                    id: '90017',
                    init: 'EB',
                    co: 'Eastern Bulk Trd.',
                    amt: '120,000',
                    st: 'processing'
                }
            ],
            topBuyers: [
                {
                    id: 1,
                    i: 'AN',
                    name: 'Al-Najd Trading',
                    orders: 142,
                    spend: '1.2M',
                    tier: 'VIP'
                },
                {
                    id: 2,
                    i: 'GI',
                    name: 'Gulf Industrial',
                    orders: 98,
                    spend: '842K',
                    tier: 'VIP'
                },
                {
                    id: 3,
                    i: 'RS',
                    name: 'Riyadh Supplies',
                    orders: 74,
                    spend: '580K',
                    tier: 'Gold'
                },
                {
                    id: 4,
                    i: 'MT',
                    name: 'Modern Tech Est.',
                    orders: 58,
                    spend: '390K',
                    tier: 'Gold'
                },
                {
                    id: 5,
                    i: 'EB',
                    name: 'Eastern Bulk Trd.',
                    orders: 44,
                    spend: '295K',
                    tier: 'Gold'
                }
            ]
        };
    },
    computed: {
        ...mapGetters('home', ['getProfile']),
        vendorName() {
            return (
                this.getProfile?.name ||
                this.getProfile?.company?.name ||
                'Vendor'
            );
        },
        companyName() {
            return this.getProfile?.company?.name || '';
        }
    },
    methods: {
        sparkPoints(data) {
            const min = Math.min(...data);
            const max = Math.max(...data);
            const range = max - min || 1;
            return data
                .map((v, i) => {
                    const x = (i / (data.length - 1)) * 58 + 1;
                    const y = 21 - ((v - min) / range) * 19;
                    return `${x},${y}`;
                })
                .join(' ');
        },
        statusClass(st) {
            return (
                {
                    processing: 'neu',
                    active: 'up',
                    pending: 'neu',
                    fulfilled: 'up',
                    cancelled: 'dn'
                }[st] || 'neu'
            );
        }
    }
};
</script>

<style lang="scss" scoped>
/* Breadcrumb */
.db-breadcrumb {
    font-size: 12px;
    color: var(--vh-text3);
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 4px;
}
.db-sep {
    opacity: 0.5;
}

/* Alert banner */
.db-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fef2f2;
    border: 1px solid rgba(239, 68, 68, 0.3);
    border-radius: 10px;
    padding: 10px 14px;
    margin-bottom: 14px;
    font-size: 13px;
    color: #b91c1c;
    font-weight: 500;
}
.db-alert-icon {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    flex-shrink: 0;
}
.db-alert-action {
    margin-inline-start: auto;
    background: rgba(239, 68, 68, 0.12);
    color: #b91c1c;
    border: 1px solid transparent;
    border-radius: 8px;
    padding: 4px 12px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: background 0.15s;

    &:hover {
        background: rgba(239, 68, 68, 0.2);
    }
}

/* KPI grid */
.db-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 20px;

    @media (max-width: 900px) {
        grid-template-columns: repeat(2, 1fr);
    }
    @media (max-width: 540px) {
        grid-template-columns: 1fr;
    }
}

.db-kpi-card {
    background: var(--vh-card);
    border: 1px solid var(--vh-border);
    border-radius: var(--vh-r);
    padding: 18px;
    box-shadow: var(--vh-shadow-sm);
    cursor: default;
    transition: box-shadow 0.2s, transform 0.2s;

    &:hover {
        box-shadow: var(--vh-shadow-md);
        transform: translateY(-2px);
    }
}

.db-kpi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
}

.db-kpi-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: rgba(41, 38, 95, 0.07);
    display: flex;
    align-items: center;
    justify-content: center;

    svg {
        width: 16px;
        height: 16px;
        stroke: #29265f;
        stroke-width: 1.8;
    }
}

.db-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 20px;

    &.up {
        background: #d1fae5;
        color: #065f46;
    }
    &.dn {
        background: #fee2e2;
        color: #991b1b;
    }
}

.db-kpi-lbl {
    font-size: 12px;
    color: var(--vh-text3);
    font-weight: 500;
    margin-bottom: 4px;
}

.db-kpi-val {
    font-size: 22px;
    font-weight: 800;
    color: var(--vh-text1);
    letter-spacing: -0.5px;
    font-family: 'DM Mono', 'Courier New', monospace;
}

.db-kpi-sub {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 8px;
    font-size: 11px;
    color: var(--vh-text3);
}

.db-sparkline {
    width: 60px;
    height: 22px;
    flex-shrink: 0;
}

/* 2:1 grid */
.db-g21 {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 14px;
    margin-bottom: 20px;

    @media (max-width: 820px) {
        grid-template-columns: 1fr;
    }
}

/* Card header */
.db-card-hd {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--vh-border);
}

.db-card-t {
    font-size: 14px;
    font-weight: 700;
    color: var(--vh-text1);
}

.db-card-s {
    font-size: 12px;
    color: var(--vh-text3);
    margin-top: 2px;
}

.db-hd-btn {
    font-size: 12px;
    height: 32px;
    padding: 0 12px;
}

/* Table */
.db-table-wrap {
    overflow-x: auto;
}

.db-table {
    width: 100%;
    border-collapse: collapse;

    th {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--vh-text3);
        padding: 0 8px 10px;
        text-align: start;
        white-space: nowrap;
    }

    td {
        font-size: 13px;
        color: var(--vh-text2);
        padding: 10px 8px;
        border-top: 1px solid var(--vh-border);
    }

    tbody tr:hover td {
        background: rgba(41, 38, 95, 0.03);
    }
}

.db-th-end,
.db-td-end {
    text-align: end;
}

.db-mono {
    font-family: 'DM Mono', 'Courier New', monospace;
}

.db-bold {
    font-weight: 600;
}

.db-product-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.db-product-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}

.db-product-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text1);
    white-space: nowrap;
}

.db-product-sku {
    font-size: 11px;
    color: var(--vh-text3);
    font-family: 'DM Mono', 'Courier New', monospace;
}

/* VH tg overrides for dn */
.vh-tg.dn {
    background: #fee2e2;
    color: #991b1b;
}

/* Order list */
.db-order-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.db-order-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid transparent;
    transition: background 0.15s, border-color 0.15s;
    cursor: default;

    &:hover {
        background: rgba(41, 38, 95, 0.04);
        border-color: var(--vh-border);
    }
}

.db-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: linear-gradient(135deg, #29265f 0%, #3e3c6f 100%);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.db-order-info {
    flex: 1;
    min-width: 0;
}

.db-order-id {
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text1);
    font-family: 'DM Mono', 'Courier New', monospace;
}

.db-order-co {
    font-size: 11px;
    color: var(--vh-text3);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.db-order-right {
    text-align: end;
    flex-shrink: 0;
}

.db-order-amt {
    font-size: 13px;
    font-weight: 600;
    font-family: 'DM Mono', 'Courier New', monospace;
    color: var(--vh-text1);
    margin-bottom: 3px;
}

/* Buyer list */
.db-buyer-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.db-buyer-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid transparent;
    transition: background 0.15s, border-color 0.15s;
    cursor: default;

    &:hover {
        background: rgba(41, 38, 95, 0.04);
        border-color: var(--vh-border);
    }
}

.db-buyer-info {
    flex: 1;
    min-width: 0;
}

.db-buyer-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text1);
}

.db-buyer-orders {
    font-size: 11px;
    color: var(--vh-text3);
}

.db-buyer-right {
    text-align: end;
    flex-shrink: 0;
}

.db-buyer-spend {
    font-size: 13px;
    font-weight: 600;
    font-family: 'DM Mono', 'Courier New', monospace;
    color: var(--vh-text1);
    margin-bottom: 3px;
}

.db-tier-tag {
    display: inline-flex;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;

    &.blue {
        background: #dbeafe;
        color: #1d4ed8;
    }
    &.green {
        background: #d1fae5;
        color: #065f46;
    }
}
</style>
