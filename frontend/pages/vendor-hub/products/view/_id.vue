<template>
    <div v-if="!loadingProduct && product" class="pd-root">
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Top Bar -->
        <div class="pd-topbar vh-a1">
            <div class="pd-topbar-left">
                <nuxt-link
                    to="/vendor-hub/products"
                    class="pd-back-btn"
                    :title="$t('hub.backToProducts')"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                        <path d="M19 12H5" />
                        <path d="M12 19l-7-7 7-7" />
                    </svg>
                </nuxt-link>
                <h1 class="pd-title">{{ productName }}</h1>
                <span
                    class="pd-status-chip"
                    :class="
                        product.enabled ? 'pd-chip-active' : 'pd-chip-inactive'
                    "
                >
                    {{
                        product.enabled ? $t('hub.active') : $t('hub.inactive')
                    }}
                </span>
            </div>
            <div class="pd-topbar-right">
                <nuxt-link
                    :to="`/vendor-hub/products/${product.id}`"
                    class="vh-btn ghost"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="1.8"
                        style="width:14px;height:14px;stroke:currentColor;"
                    >
                        <path d="M12 20h9" />
                        <path
                            d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"
                        />
                    </svg>
                    {{ $t('hub.edit') }}
                </nuxt-link>
            </div>
        </div>

        <!-- Main Layout -->
        <div class="pd-layout vh-a2">
            <!-- LEFT: Image + Info -->
            <div class="pd-left">
                <!-- Product Image -->
                <div class="vh-card pd-image-card">
                    <div class="pd-image-wrap">
                        <img
                            v-if="product.img"
                            :src="product.img"
                            :alt="productName"
                            class="pd-image"
                        />
                        <div v-else class="pd-image-placeholder">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1"
                                style="width:64px;height:64px;opacity:.18;"
                            >
                                <rect
                                    x="3"
                                    y="3"
                                    width="18"
                                    height="18"
                                    rx="2"
                                />
                                <circle cx="8.5" cy="8.5" r="1.5" />
                                <polyline points="21 15 16 10 5 21" />
                            </svg>
                            <span class="pd-placeholder-letter">{{
                                productName ? productName[0] : '?'
                            }}</span>
                        </div>
                    </div>
                </div>

                <!-- Info Fields -->
                <div class="vh-card pd-info-card">
                    <div class="pd-info-row">
                        <div class="pd-info-label">{{ $t('hub.sku') }}</div>
                        <div class="pd-info-value pd-mono">
                            {{ product.sku || '—' }}
                        </div>
                    </div>
                    <div class="pd-info-divider"></div>
                    <div class="pd-info-row">
                        <div class="pd-info-label">
                            {{ $t('hub.salePrice') }}
                        </div>
                        <div class="pd-info-value pd-price">
                            <CurrencySymbol />{{
                                formatMoney(product.sale_price)
                            }}
                        </div>
                    </div>
                    <div class="pd-info-divider"></div>
                    <div class="pd-info-row">
                        <div class="pd-info-label">
                            {{ $t('hub.purchasePrice') }}
                        </div>
                        <div class="pd-info-value pd-price">
                            <CurrencySymbol />{{
                                formatMoney(product.purchase_price)
                            }}
                        </div>
                    </div>
                    <div class="pd-info-divider"></div>
                    <div class="pd-info-row">
                        <div class="pd-info-label">
                            {{ $t('hub.openingStock') }}
                        </div>
                        <div class="pd-info-value pd-mono">
                            {{ formatInt(totalOpeningStock) }}
                        </div>
                    </div>
                    <div class="pd-info-divider"></div>
                    <div class="pd-info-row">
                        <div class="pd-info-label">{{ $t('hub.unit') }}</div>
                        <div class="pd-info-value">
                            {{ product.unit || '—' }}
                        </div>
                    </div>
                    <div class="pd-info-divider"></div>
                    <div class="pd-info-row">
                        <div class="pd-info-label">
                            {{ $t('hub.category') }}
                        </div>
                        <div class="pd-info-value">
                            {{
                                product.marketplace_category_name ||
                                    product.category_name ||
                                    '—'
                            }}
                        </div>
                    </div>
                    <div class="pd-info-divider"></div>
                    <div v-if="barcodeValue" class="pd-info-row pd-info-col">
                        <div class="pd-info-label">{{ $t('hub.barcode') }}</div>
                        <svg ref="barcodesvg" class="pd-barcode-svg"></svg>
                        <div class="pd-info-value pd-mono pd-barcode-code">
                            {{ barcodeValue }}
                        </div>
                    </div>
                    <div v-else class="pd-info-row">
                        <div class="pd-info-label">{{ $t('hub.barcode') }}</div>
                        <div class="pd-info-value pd-mono">—</div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Stats + Tabs -->
            <div class="pd-right">
                <!-- Stats Row -->
                <div class="pd-stats-row">
                    <div
                        v-for="stat in statsCards"
                        :key="stat.label"
                        class="vh-card pd-stat"
                    >
                        <div class="pd-stat-val">
                            <CurrencySymbol
                                v-if="stat.currency"
                                class="pd-stat-currency"
                            />
                            {{ stat.val }}
                        </div>
                        <div class="pd-stat-label">{{ stat.label }}</div>
                    </div>
                </div>

                <!-- Tabs Card -->
                <div class="vh-card pd-tabs-card">
                    <div class="pd-tabs">
                        <button
                            v-for="tab in tabs"
                            :key="tab.key"
                            class="pd-tab"
                            :class="{ active: activeTab === tab.key }"
                            type="button"
                            @click="activeTab = tab.key"
                        >
                            {{ tab.label }}
                        </button>
                    </div>

                    <!-- OVERVIEW TAB -->
                    <div v-if="activeTab === 'overview'" class="pd-tab-content">
                        <!-- Product Details Section -->
                        <div class="pd-details-section">
                            <div class="pd-detail-row">
                                <span class="pd-detail-label">{{
                                    $t('hub.minimumQuantity')
                                }}</span>
                                <span class="pd-detail-value">{{
                                    product.minimum_quantity || '—'
                                }}</span>
                            </div>
                            <div class="pd-detail-row">
                                <span class="pd-detail-label">{{
                                    $t('hub.maximumQuantity')
                                }}</span>
                                <span class="pd-detail-value">{{
                                    product.maximum_quantity || '—'
                                }}</span>
                            </div>
                            <div class="pd-detail-row">
                                <span class="pd-detail-label">{{
                                    $t('hub.returnableItem')
                                }}</span>
                                <span class="pd-detail-value">{{
                                    product.returnable
                                        ? $t('hub.yes')
                                        : $t('hub.no')
                                }}</span>
                            </div>
                            <div class="pd-detail-row">
                                <span class="pd-detail-label">{{
                                    $t('hub.trackInventory')
                                }}</span>
                                <span class="pd-detail-value">{{
                                    product.track_inventory
                                        ? $t('hub.yes')
                                        : $t('hub.no')
                                }}</span>
                            </div>
                            <div class="pd-detail-row">
                                <span class="pd-detail-label">{{
                                    $t('hub.rawMaterial')
                                }}</span>
                                <span class="pd-detail-value">{{
                                    product.is_raw_material
                                        ? $t('hub.yes')
                                        : $t('hub.no')
                                }}</span>
                            </div>
                            <div class="pd-detail-row">
                                <span class="pd-detail-label">{{
                                    $t('hub.saudiMade')
                                }}</span>
                                <span class="pd-detail-value">{{
                                    product.is_made_in_saudi
                                        ? $t('hub.yes')
                                        : $t('hub.no')
                                }}</span>
                            </div>
                        </div>

                        <!-- Description -->
                        <div v-if="product.description" class="pd-desc-section">
                            <div class="pd-desc-title">
                                {{ $t('hub.description') }}
                            </div>
                            <p class="pd-desc-text">
                                {{ product.description }}
                            </p>
                        </div>

                        <!-- Stock Donut -->
                        <div
                            v-if="warehouseItems.length > 0"
                            class="pd-stock-section"
                        >
                            <div class="pd-chart-hd">
                                <div>
                                    <div class="pd-chart-title">
                                        {{
                                            $t('hub.totalCurrentStock') ||
                                                'Total Current Stock'
                                        }}
                                    </div>
                                    <div class="pd-chart-sub">
                                        {{
                                            $t('hub.stockDistribution') ||
                                                'Distribution across warehouses'
                                        }}
                                    </div>
                                </div>
                            </div>
                            <div class="pd-donut-layout">
                                <div class="pd-donut-wrap">
                                    <svg
                                        viewBox="0 0 120 120"
                                        class="pd-donut-svg"
                                    >
                                        <circle
                                            cx="60"
                                            cy="60"
                                            r="46"
                                            fill="none"
                                            stroke="var(--vh-border)"
                                            stroke-width="18"
                                        />
                                        <circle
                                            v-for="seg in donutSegments"
                                            :key="seg.color"
                                            cx="60"
                                            cy="60"
                                            r="46"
                                            fill="none"
                                            :stroke="seg.color"
                                            stroke-width="18"
                                            :stroke-dasharray="seg.dash"
                                            :stroke-dashoffset="seg.offset"
                                            transform="rotate(-90 60 60)"
                                        />
                                        <text
                                            x="60"
                                            y="56"
                                            text-anchor="middle"
                                            font-size="16"
                                            font-weight="700"
                                            fill="var(--vh-text1)"
                                        >
                                            {{ formatInt(totalStock) }}
                                        </text>
                                        <text
                                            x="60"
                                            y="70"
                                            text-anchor="middle"
                                            font-size="8"
                                            fill="var(--vh-text3)"
                                        >
                                            {{ $t('hub.total') || 'total' }}
                                        </text>
                                    </svg>
                                </div>
                                <div class="pd-donut-legend">
                                    <div
                                        v-for="(wh, i) in warehouseItems"
                                        :key="wh.warehouse_id || i"
                                        class="pd-donut-row"
                                    >
                                        <div class="pd-dl-left">
                                            <span
                                                class="pd-dl-icon"
                                                :style="{
                                                    background:
                                                        donutColors[
                                                            i %
                                                                donutColors.length
                                                        ]
                                                }"
                                            ></span>
                                            <span class="pd-dl-name"
                                                >{{
                                                    formatInt(
                                                        wh.opening_stock || 0
                                                    )
                                                }}
                                                —
                                                {{
                                                    wh.warehouse_name ||
                                                        wh.warehouse?.name ||
                                                        $t('hub.warehouse') +
                                                            ' ' +
                                                            (i + 1)
                                                }}</span
                                            >
                                        </div>
                                        <div class="pd-dl-reorder">
                                            <span class="pd-dl-reorder-label"
                                                >{{
                                                    $t('hub.reorderLevel')
                                                }}:</span
                                            >
                                            <strong>{{
                                                wh.reorder_level || 0
                                            }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STOCK TAB -->
                    <div v-if="activeTab === 'stock'" class="pd-tab-content">
                        <div
                            v-if="warehouseItems.length === 0"
                            class="pd-empty"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.2"
                            >
                                <path
                                    d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"
                                />
                                <polyline
                                    points="3.27 6.96 12 12.01 20.73 6.96"
                                />
                                <line x1="12" y1="22.08" x2="12" y2="12" />
                            </svg>
                            <p>
                                {{ $t('hub.noStockData') || 'No stock data' }}
                            </p>
                        </div>
                        <div v-else class="pd-tbl-wrap">
                            <table class="pd-table">
                                <thead>
                                    <tr>
                                        <th>{{ $t('hub.warehouse') }}</th>
                                        <th>{{ $t('hub.openingStock') }}</th>
                                        <th>{{ $t('hub.stock') }}</th>
                                        <th>{{ $t('hub.reorderLevel') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(wh, i) in warehouseItems"
                                        :key="wh.warehouse_id || i"
                                    >
                                        <td class="pd-wh-name">
                                            {{
                                                wh.warehouse_name ||
                                                    wh.warehouse?.name ||
                                                    $t('hub.warehouse') +
                                                        ' ' +
                                                        (i + 1)
                                            }}
                                        </td>
                                        <td class="pd-mono">
                                            {{
                                                formatInt(wh.opening_stock || 0)
                                            }}
                                        </td>
                                        <td>
                                            <div class="pd-stock-cell">
                                                <span class="pd-mono">{{
                                                    formatInt(
                                                        wh.opening_stock || 0
                                                    )
                                                }}</span>
                                                <div class="pd-stock-bar-wrap">
                                                    <div
                                                        class="pd-stock-bar"
                                                        :style="{
                                                            width:
                                                                stockBarPct(
                                                                    wh
                                                                ) + '%'
                                                        }"
                                                    ></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="pd-reorder-val"
                                                :class="
                                                    (wh.opening_stock || 0) <=
                                                    (wh.reorder_level || 0)
                                                        ? 'reorder-alert'
                                                        : ''
                                                "
                                            >
                                                {{
                                                    formatInt(
                                                        wh.reorder_level || 0
                                                    )
                                                }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- HISTORY TAB -->
                    <div v-if="activeTab === 'history'" class="pd-tab-content">
                        <div class="pd-empty">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.2"
                            >
                                <path
                                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                                />
                                <path d="M14 2v6h6" />
                                <line x1="8" y1="13" x2="16" y2="13" />
                                <line x1="8" y1="17" x2="16" y2="17" />
                            </svg>
                            <p>
                                {{
                                    $t('hub.noHistoryRecords') ||
                                        'No history records'
                                }}
                            </p>
                            <span>{{
                                $t('hub.historyComingSoon') ||
                                    'Transaction history will appear here once this product is used in orders'
                            }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading state -->
    <div v-else-if="loadingProduct" class="np-loader">
        <div class="np-loader-spinner"></div>
        <span>{{ $t('hub.loadingProduct') }}</span>
    </div>

    <!-- Error state -->
    <div v-else-if="loadError" class="np-loader">
        <span style="font-size:28px;">⚠️</span>
        <span>{{ loadError }}</span>
        <button class="vh-btn ghost" @click="loadProductData">
            {{ $t('hub.retryLoad') }}
        </button>
    </div>

    <!-- Not found -->
    <div v-else class="pd-not-found">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
        </svg>
        <p>{{ $t('hub.productNotFound') || 'Product not found' }}</p>
        <nuxt-link to="/vendor-hub/products" class="vh-btn pri">{{
            $t('hub.backToProducts')
        }}</nuxt-link>
    </div>
</template>

<script>
import { mapGetters } from 'vuex';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorHubProductDetail',
    layout: 'vendor-hub',
    components: { CurrencySymbol },
    head() {
        return {
            title:
                (this.productName || this.$t('hub.productDetail')) +
                ' — Vendor Hub'
        };
    },
    data() {
        return {
            product: null,
            loadingProduct: true,
            loadError: null,
            activeTab: 'overview',
            donutColors: ['#29265f', '#10cdab', '#49B8BF', '#D97706', '#CF1020']
        };
    },
    computed: {
        ...mapGetters('home', ['getProfile']),
        itemId() {
            return this.$route.params.id;
        },
        companyId() {
            return this.getProfile?.company?.id || null;
        },
        productName() {
            if (!this.product) return '';
            const name = this.product.name;
            if (typeof name === 'object') {
                return name['en-GB'] || name['ar-SA'] || '';
            }
            return name || '';
        },
        warehouseItems() {
            if (!this.product) return [];
            const items = this.product.items || this.product.inventory || [];
            return Array.isArray(items) ? items : [];
        },
        totalStock() {
            return this.warehouseItems.reduce(
                (sum, wh) => sum + (Number(wh.opening_stock) || 0),
                0
            );
        },
        totalOpeningStock() {
            return this.warehouseItems.reduce(
                (sum, wh) => sum + (Number(wh.opening_stock) || 0),
                0
            );
        },
        marginPct() {
            const sale = Number(this.product?.sale_price) || 0;
            const purchase = Number(this.product?.purchase_price) || 0;
            if (!sale) return 0;
            return (((sale - purchase) / sale) * 100).toFixed(1);
        },
        statsCards() {
            return [
                {
                    label: this.$t('hub.totalStock'),
                    val: this.formatInt(this.totalStock),
                    currency: false
                },
                {
                    label: this.$t('hub.salePrice'),
                    val: this.formatMoney(this.product?.sale_price),
                    currency: true
                },
                {
                    label: this.$t('hub.purchasePrice'),
                    val: this.formatMoney(this.product?.purchase_price),
                    currency: true
                },
                {
                    label: this.$t('hub.margin'),
                    val: this.marginPct + '%',
                    currency: false
                }
            ];
        },
        tabs() {
            return [
                {
                    key: 'overview',
                    label: this.$t('hub.overview') || 'Overview'
                },
                {
                    key: 'stock',
                    label: this.$t('hub.stock')
                },
                {
                    key: 'history',
                    label: this.$t('hub.history') || 'History'
                }
            ];
        },
        barcodeValue() {
            if (!this.product) return null;
            return (
                (this.product.pos_barcode && this.product.pos_barcode.code) ||
                this.product.barcode ||
                null
            );
        },
        donutSegments() {
            if (!this.warehouseItems.length || this.totalStock === 0) return [];
            const circ = 2 * Math.PI * 46;
            let offset = 0;
            return this.warehouseItems.map((wh, i) => {
                const pct = (wh.opening_stock || 0) / this.totalStock;
                const seg = {
                    color: this.donutColors[i % this.donutColors.length],
                    dash: `${pct * circ} ${circ}`,
                    offset: -(offset * circ)
                };
                offset += pct;
                return seg;
            });
        }
    },
    watch: {
        companyId: {
            handler(newVal) {
                if (newVal && this.loadingProduct) {
                    this.loadProductData();
                }
            },
            immediate: true
        },
        barcodeValue(val) {
            if (val) this.renderBarcode();
        }
    },
    mounted() {
        if (this.barcodeValue) this.renderBarcode();
    },
    methods: {
        async loadProductData() {
            if (!this.companyId || !this.itemId) return;

            this.loadingProduct = true;
            this.loadError = null;

            try {
                const response = await this.$store.dispatch(
                    'vendorProducts/fetchProduct',
                    {
                        vendorId: this.companyId,
                        itemId: this.itemId
                    }
                );

                const product =
                    response.data?.data?.data || response.data?.data || {};

                if (!product || !product.id) {
                    this.loadError =
                        this.$t('hub.productNotFound') || 'Product not found';
                    this.product = null;
                } else {
                    this.product = product;
                }
            } catch (error) {
                console.error('❌ Failed to load product:', error);
                this.loadError =
                    error.response?.data?.message ||
                    error.message ||
                    'Failed to load product';
                this.product = null;
            } finally {
                this.loadingProduct = false;
            }
        },
        formatMoney(v) {
            const num = Number(v) || 0;
            return num.toLocaleString(undefined, {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
        },
        formatInt(v) {
            return (Number(v) || 0).toLocaleString();
        },
        stockBarPct(wh) {
            if (!this.warehouseItems.length) return 0;
            const max = Math.max(
                ...this.warehouseItems.map(w => w.opening_stock || 0),
                1
            );
            return Math.round(((wh.opening_stock || 0) / max) * 100);
        },
        async renderBarcode() {
            if (!process.client || !this.barcodeValue) return;
            await this.$nextTick();
            if (!this.$refs.barcodesvg) return;
            try {
                const mod = await import('jsbarcode');
                const JsBarcode = mod.default || mod;
                JsBarcode(this.$refs.barcodesvg, String(this.barcodeValue), {
                    format: 'CODE128',
                    lineColor: '#000000',
                    width: 2,
                    height: 56,
                    displayValue: false,
                    margin: 0
                });
            } catch (e) {
                console.warn('Barcode render failed:', e);
            }
        }
    }
};
</script>

<style>
/* ── Product Detail page (pd- prefix) ─────────────────────────────── */

.pd-root {
    display: flex;
    flex-direction: column;
    gap: 0;
}

/* Top Bar */
.pd-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    gap: 12px;
    flex-wrap: wrap;
}
.pd-topbar-left {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1;
    min-width: 0;
}
.pd-topbar-right {
    display: flex;
    align-items: center;
    gap: 8px;
}
.pd-back-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: var(--vh-bg);
    border: 1.5px solid var(--vh-border);
    color: var(--vh-text2);
    transition: all 0.15s;
    flex-shrink: 0;
}
.pd-back-btn:hover {
    background: var(--vh-card);
    border-color: var(--vh-blue);
    color: var(--vh-blue);
}
.pd-back-btn svg {
    width: 16px;
    height: 16px;
    stroke: currentColor;
}
.pd-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--vh-blue);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.pd-status-chip {
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    flex-shrink: 0;
}
.pd-chip-active {
    background: var(--vh-green-bg);
    color: var(--vh-teal-blue);
}
.pd-chip-inactive {
    background: var(--vh-bg);
    color: var(--vh-text3);
}

/* Main Layout */
.pd-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 16px;
    align-items: start;
}

/* Left Panel */
.pd-left {
    display: flex;
    flex-direction: column;
    gap: 14px;
    position: sticky;
    top: calc(var(--vh-header-h, 85px) + 12px);
    align-self: start;
}
.pd-image-card {
    overflow: hidden;
    padding: 0;
}
.pd-image-wrap {
    width: 100%;
    aspect-ratio: 4 / 3;
    overflow: hidden;
}
.pd-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: var(--vh-blue-light);
}
.pd-placeholder-letter {
    font-size: 48px;
    font-weight: 700;
    color: var(--vh-blue);
    opacity: 0.4;
}
.pd-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.pd-info-card {
    padding: 6px 18px;
}
.pd-info-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 11px 0;
    gap: 8px;
}
.pd-info-col {
    flex-direction: column;
    gap: 8px;
}
.pd-info-label {
    font-size: 11.5px;
    color: var(--vh-text3);
    font-weight: 600;
    flex-shrink: 0;
}
.pd-info-value {
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text1);
    text-align: end;
}
.pd-mono {
    font-family: 'DM Mono', 'Courier New', monospace;
}
.pd-price {
    color: var(--vh-blue);
    font-family: 'DM Mono', 'Courier New', monospace;
}
.pd-info-divider {
    height: 1px;
    background: var(--vh-border);
}

/* Right Panel */
.pd-right {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

/* Stats Row */
.pd-stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
}
.pd-stat {
    padding: 20px 18px;
    text-align: center;
    transition: all 0.2s;
    cursor: default;
}
.pd-stat:hover {
    box-shadow: var(--vh-shadow-md);
    transform: translateY(-2px);
}
.pd-stat-val {
    font-family: 'DM Mono', 'Courier New', monospace;
    font-size: 24px;
    font-weight: 600;
    color: var(--vh-blue);
    letter-spacing: -0.03em;
    line-height: 1;
}
.pd-stat-currency {
    font-size: 14px;
    opacity: 0.6;
    margin-inline-end: 2px;
}
.pd-stat-label {
    font-size: 11px;
    color: var(--vh-text2);
    margin-top: 7px;
    font-weight: 500;
}

/* Tabs */
.pd-tabs-card {
    overflow: hidden;
    padding: 0;
}
.pd-tabs {
    display: flex;
    border-bottom: 1px solid var(--vh-border);
    padding: 0 4px;
}
.pd-tab {
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text2);
    background: none;
    border: none;
    cursor: pointer;
    transition: all 0.15s;
    border-bottom: 2px solid transparent;
    margin-bottom: -1px;
    white-space: nowrap;
    font-family: inherit;
}
.pd-tab.active {
    color: var(--vh-blue);
    border-bottom-color: var(--vh-blue);
}
.pd-tab:hover:not(.active) {
    color: var(--vh-text1);
}
.pd-tab-content {
    padding: 22px 24px;
}

/* Overview details */
.pd-details-section {
    margin-bottom: 24px;
}
.pd-detail-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid var(--vh-bg);
}
.pd-detail-row:last-child {
    border-bottom: none;
}
.pd-detail-label {
    font-size: 12.5px;
    color: var(--vh-text3);
    font-weight: 600;
}
.pd-detail-value {
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text1);
}
.pd-desc-section {
    margin-bottom: 24px;
}
.pd-desc-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--vh-text1);
    margin-bottom: 8px;
}
.pd-desc-text {
    font-size: 13px;
    color: var(--vh-text2);
    line-height: 1.6;
}

/* Donut Chart */
.pd-stock-section {
    margin-top: 8px;
}
.pd-chart-hd {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 16px;
    gap: 12px;
}
.pd-chart-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--vh-text1);
}
.pd-chart-sub {
    font-size: 11.5px;
    color: var(--vh-text3);
    margin-top: 2px;
}
.pd-donut-layout {
    display: flex;
    align-items: center;
    gap: 24px;
    flex-wrap: wrap;
}
.pd-donut-wrap {
    flex-shrink: 0;
}
.pd-donut-svg {
    width: 120px;
    height: 120px;
}
.pd-donut-legend {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 10px;
    min-width: 200px;
}
.pd-donut-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.pd-dl-left {
    display: flex;
    align-items: center;
    gap: 8px;
}
.pd-dl-icon {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}
.pd-dl-name {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--vh-text1);
}
.pd-dl-reorder {
    font-size: 11.5px;
    color: var(--vh-text3);
    display: flex;
    gap: 4px;
}
.pd-dl-reorder-label {
    font-weight: 500;
}
.pd-dl-reorder strong {
    color: var(--vh-text2);
    font-family: 'DM Mono', 'Courier New', monospace;
}

/* Table */
.pd-tbl-wrap {
    overflow-x: auto;
}
.pd-table {
    width: 100%;
    border-collapse: collapse;
}
.pd-table th {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--vh-text3);
    padding: 0 0 12px;
    text-align: start;
    border-bottom: 2px solid var(--vh-border);
}
.pd-table th + th {
    padding-inline-start: 16px;
}
.pd-table td {
    padding: 12px 0;
    border-bottom: 1px solid var(--vh-bg);
    font-size: 13px;
    vertical-align: middle;
}
.pd-table td + td {
    padding-inline-start: 16px;
}
.pd-table tr:last-child td {
    border: none;
}
.pd-table tr:hover td {
    background: var(--vh-blue-light);
}
.pd-wh-name {
    font-weight: 600;
    color: var(--vh-text1);
}
.pd-stock-cell {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.pd-stock-bar-wrap {
    height: 4px;
    background: var(--vh-border);
    border-radius: 4px;
    width: 80px;
}
.pd-stock-bar {
    height: 100%;
    border-radius: 4px;
    background: linear-gradient(90deg, var(--vh-blue), var(--vh-teal));
    transition: width 0.3s;
}
.pd-reorder-val {
    font-family: 'DM Mono', 'Courier New', monospace;
    font-weight: 600;
    color: var(--vh-text2);
}
.pd-reorder-val.reorder-alert {
    color: var(--vh-red);
    background: var(--vh-red-bg);
    padding: 2px 8px;
    border-radius: 6px;
}

/* Empty state */
.pd-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    padding: 40px 20px;
    color: var(--vh-text3);
    text-align: center;
}
.pd-empty svg {
    width: 48px;
    height: 48px;
    stroke: var(--vh-text3);
}
.pd-empty p {
    font-weight: 600;
    color: var(--vh-text2);
    font-size: 14px;
}
.pd-empty span {
    font-size: 12px;
}

/* Not found */
.pd-not-found {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
    padding: 80px 20px;
    color: var(--vh-text3);
}
.pd-not-found svg {
    width: 56px;
    height: 56px;
    stroke: var(--vh-text3);
}
.pd-not-found p {
    font-weight: 600;
    color: var(--vh-text2);
    font-size: 16px;
}

/* Responsive */
@media (max-width: 900px) {
    .pd-layout {
        grid-template-columns: 1fr;
    }
    .pd-left {
        position: relative;
        top: auto;
    }
    .pd-stats-row {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 600px) {
    .pd-stats-row {
        grid-template-columns: 1fr 1fr;
    }
    .pd-stat-val {
        font-size: 18px;
    }
}

/* Delete button */
.vh-btn.danger {
    background: var(--vh-red, #cf1020);
    color: #fff;
    border: none;
}
.vh-btn.danger:hover {
    background: #b00d1b;
}
.vh-btn.danger:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Delete Modal */
.pd-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(15, 20, 35, 0.45);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.pd-modal {
    background: var(--vh-card);
    border-radius: var(--vh-r, 14px);
    box-shadow: var(--vh-shadow-md);
    padding: 32px 28px 24px;
    max-width: 420px;
    width: 100%;
    text-align: center;
}
.pd-modal-icon {
    width: 52px;
    height: 52px;
    margin: 0 auto 16px;
    border-radius: 50%;
    background: var(--vh-red-bg, #fef2f2);
    display: flex;
    align-items: center;
    justify-content: center;
}
.pd-modal-icon svg {
    width: 26px;
    height: 26px;
    stroke: var(--vh-red, #cf1020);
}
.pd-modal-title {
    font-size: 17px;
    font-weight: 700;
    color: var(--vh-text1);
    margin-bottom: 8px;
}
.pd-modal-sub {
    font-size: 13px;
    color: var(--vh-text3);
    line-height: 1.5;
    margin-bottom: 14px;
}
.pd-modal-name {
    font-size: 14px;
    font-weight: 600;
    color: var(--vh-blue);
    background: var(--vh-bg);
    border-radius: 8px;
    padding: 8px 14px;
    margin-bottom: 20px;
}
.pd-modal-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}
.pd-modal-actions .vh-btn {
    flex: 1;
    justify-content: center;
}

/* Barcode row */
.pd-barcode-svg {
    width: 100%;
    display: block;
}
.pd-barcode-code {
    font-size: 11px;
    color: var(--vh-text3);
    text-align: center;
    letter-spacing: 0.05em;
    margin-top: 2px;
    width: 100%;
}

/* Fade transition */
.pd-fade-enter-active,
.pd-fade-leave-active {
    transition: opacity 0.2s;
}
.pd-fade-enter,
.pd-fade-leave-to {
    opacity: 0;
}
</style>
