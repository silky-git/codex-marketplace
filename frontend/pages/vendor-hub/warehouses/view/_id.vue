<template>
    <div>
        <!-- Loading state -->
        <div v-if="loading" class="wd-loading">
            <div class="wd-spinner"></div>
            <span>{{ $t('hub.loadingWarehouse') }}</span>
        </div>

        <!-- Not found -->
        <div v-else-if="!warehouse" class="wd-not-found">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                <polyline points="9 22 9 12 15 12 15 22" />
            </svg>
            <p>{{ $t('hub.warehouseNotFound') }}</p>
            <nuxt-link
                :to="localePath('/vendor-hub/warehouses')"
                class="vh-btn pri"
            >
                {{ $t('hub.backToWarehouses') }}
            </nuxt-link>
        </div>

        <!-- Warehouse detail -->
        <div v-else class="wd-root">
            <div class="vh-grad-bar vh-a1"></div>

            <!-- Top Bar -->
            <div class="wd-topbar vh-a1">
                <div class="wd-topbar-left">
                    <nuxt-link
                        :to="localePath('/vendor-hub/warehouses')"
                        class="wd-back-btn"
                        :title="$t('hub.backToWarehouses')"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path d="M19 12H5" />
                            <path d="M12 19l-7-7 7-7" />
                        </svg>
                    </nuxt-link>
                    <h1 class="wd-title">{{ warehouseName }}</h1>
                    <span
                        v-if="warehouse.default_warehouse"
                        class="wd-badge default"
                    >
                        {{ $t('hub.defaultWarehouse') }}
                    </span>
                    <span
                        v-if="warehouse.spoilage_warehouse"
                        class="wd-badge spoilage"
                    >
                        {{ $t('hub.spoilageWarehouse') }}
                    </span>
                </div>
                <div class="wd-topbar-right">
                    <nuxt-link
                        :to="
                            localePath(
                                `/vendor-hub/warehouses/edit/${$route.params.id}`
                            )
                        "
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
                    <div class="wd-more-wrap">
                        <button
                            class="wd-more-btn"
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
                        <div v-if="showMore" class="wd-more-menu">
                            <button
                                class="danger"
                                type="button"
                                @click="
                                    confirmDelete = true;
                                    showMore = false;
                                "
                            >
                                {{ $t('hub.deleteWarehouse') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hero Section -->
            <div class="wd-hero vh-a2">
                <!-- Left: avatar + meta -->
                <div class="wd-hero-left">
                    <div class="wd-avatar">{{ initials }}</div>
                    <div class="wd-meta">
                        <div
                            v-if="warehouse.city || warehouse.country"
                            class="wd-meta-row"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.8"
                            >
                                <path
                                    d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                                />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            {{
                                [warehouse.city, warehouse.country]
                                    .filter(Boolean)
                                    .join(', ')
                            }}
                        </div>
                        <div v-if="warehouse.phone" class="wd-meta-row">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.8"
                            >
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 6 6l.86-.86a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 21.44 16z"
                                />
                            </svg>
                            {{ warehouse.phone }}
                        </div>
                        <div v-if="warehouse.email" class="wd-meta-row">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.8"
                            >
                                <path
                                    d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"
                                />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                            {{ warehouse.email }}
                        </div>
                    </div>
                </div>

                <!-- Right: stats -->
                <div class="wd-stats-row">
                    <div class="wd-stat">
                        <div
                            class="wd-stat-val"
                            :class="
                                warehouse.enabled
                                    ? 'wd-stat-active'
                                    : 'wd-stat-inactive'
                            "
                        >
                            {{
                                warehouse.enabled
                                    ? $t('hub.active')
                                    : $t('hub.inactive')
                            }}
                        </div>
                        <div class="wd-stat-label">{{ $t('hub.status') }}</div>
                    </div>
                    <div v-if="warehouse.coverage_range" class="wd-stat">
                        <div class="wd-stat-val">
                            {{ warehouse.coverage_range }}
                        </div>
                        <div class="wd-stat-label">
                            {{ $t('hub.coverageRange') }}
                        </div>
                    </div>
                    <div v-if="warehouse.latitude" class="wd-stat">
                        <div class="wd-stat-val wd-stat-coords">
                            {{ parseFloat(warehouse.latitude).toFixed(4) }}
                        </div>
                        <div class="wd-stat-label">
                            {{ $t('hub.latitude') }}
                        </div>
                    </div>
                    <div v-if="warehouse.longitude" class="wd-stat">
                        <div class="wd-stat-val wd-stat-coords">
                            {{ parseFloat(warehouse.longitude).toFixed(4) }}
                        </div>
                        <div class="wd-stat-label">
                            {{ $t('hub.longitude') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs Card -->
            <div class="vh-card wd-tabs-card vh-a3">
                <div class="wd-tabs">
                    <button
                        class="wd-tab"
                        :class="{ active: activeTab === 'overview' }"
                        type="button"
                        @click="activeTab = 'overview'"
                    >
                        {{ $t('hub.overview') }}
                    </button>
                    <button
                        class="wd-tab"
                        :class="{ active: activeTab === 'location' }"
                        type="button"
                        @click="
                            activeTab = 'location';
                            initMapIfNeeded();
                        "
                    >
                        {{ $t('hub.locationTab') }}
                    </button>
                </div>

                <!-- Overview Tab -->
                <div v-if="activeTab === 'overview'" class="wd-tab-body">
                    <div class="wd-detail-grid">
                        <div class="wd-detail-item">
                            <div class="wd-detail-label">
                                {{ $t('hub.whNameEn') }}
                            </div>
                            <div class="wd-detail-val">
                                {{
                                    warehouse.name_en ||
                                        (warehouse.name &&
                                            warehouse.name['en-GB']) ||
                                        '—'
                                }}
                            </div>
                        </div>
                        <div class="wd-detail-item">
                            <div class="wd-detail-label">
                                {{ $t('hub.whNameAr') }}
                            </div>
                            <div class="wd-detail-val" dir="rtl">
                                {{
                                    warehouse.name_ar ||
                                        (warehouse.name &&
                                            warehouse.name['ar-SA']) ||
                                        '—'
                                }}
                            </div>
                        </div>
                        <div class="wd-detail-item">
                            <div class="wd-detail-label">
                                {{ $t('hub.whEmail') }}
                            </div>
                            <div class="wd-detail-val">
                                {{ warehouse.email || '—' }}
                            </div>
                        </div>
                        <div class="wd-detail-item">
                            <div class="wd-detail-label">
                                {{ $t('hub.whPhone') }}
                            </div>
                            <div class="wd-detail-val">
                                {{ warehouse.phone || '—' }}
                            </div>
                        </div>
                        <div class="wd-detail-item wd-detail-full">
                            <div class="wd-detail-label">
                                {{ $t('hub.whAddress') }}
                            </div>
                            <div class="wd-detail-val">
                                {{ warehouse.address || '—' }}
                            </div>
                        </div>
                        <div class="wd-detail-item">
                            <div class="wd-detail-label">
                                {{ $t('hub.city') }}
                            </div>
                            <div class="wd-detail-val">
                                {{ warehouse.city || '—' }}
                            </div>
                        </div>
                        <div class="wd-detail-item">
                            <div class="wd-detail-label">
                                {{ $t('hub.state') }}
                            </div>
                            <div class="wd-detail-val">
                                {{ warehouse.state || '—' }}
                            </div>
                        </div>
                        <div class="wd-detail-item">
                            <div class="wd-detail-label">
                                {{ $t('hub.country') }}
                            </div>
                            <div class="wd-detail-val">{{ countryLabel }}</div>
                        </div>
                        <div class="wd-detail-item">
                            <div class="wd-detail-label">
                                {{ $t('hub.postalCode') }}
                            </div>
                            <div class="wd-detail-val">
                                {{ warehouse.zip_code || '—' }}
                            </div>
                        </div>
                        <div
                            v-if="warehouse.description"
                            class="wd-detail-item wd-detail-full"
                        >
                            <div class="wd-detail-label">
                                {{ $t('hub.description') }}
                            </div>
                            <div class="wd-detail-val">
                                {{ warehouse.description }}
                            </div>
                        </div>
                        <div class="wd-detail-item">
                            <div class="wd-detail-label">
                                {{ $t('hub.defaultWarehouse') }}
                            </div>
                            <div class="wd-detail-val">
                                <span
                                    class="wd-yn"
                                    :class="
                                        warehouse.default_warehouse
                                            ? 'yes'
                                            : 'no'
                                    "
                                >
                                    {{
                                        warehouse.default_warehouse
                                            ? $t('hub.yes')
                                            : $t('hub.no')
                                    }}
                                </span>
                            </div>
                        </div>
                        <div class="wd-detail-item">
                            <div class="wd-detail-label">
                                {{ $t('hub.spoilageWarehouse') }}
                            </div>
                            <div class="wd-detail-val">
                                <span
                                    class="wd-yn"
                                    :class="
                                        warehouse.spoilage_warehouse
                                            ? 'yes'
                                            : 'no'
                                    "
                                >
                                    {{
                                        warehouse.spoilage_warehouse
                                            ? $t('hub.yes')
                                            : $t('hub.no')
                                    }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Location Tab -->
                <div v-if="activeTab === 'location'" class="wd-tab-body">
                    <div class="wd-loc-coords">
                        <div class="wd-detail-item">
                            <div class="wd-detail-label">
                                {{ $t('hub.latitude') }}
                            </div>
                            <div class="wd-detail-val wd-mono">
                                {{ warehouse.latitude || '—' }}
                            </div>
                        </div>
                        <div class="wd-detail-item">
                            <div class="wd-detail-label">
                                {{ $t('hub.longitude') }}
                            </div>
                            <div class="wd-detail-val wd-mono">
                                {{ warehouse.longitude || '—' }}
                            </div>
                        </div>
                        <div
                            v-if="warehouse.coverage_range"
                            class="wd-detail-item"
                        >
                            <div class="wd-detail-label">
                                {{ $t('hub.coverageRange') }}
                            </div>
                            <div class="wd-detail-val">
                                {{ warehouse.coverage_range }}
                            </div>
                        </div>
                    </div>
                    <div
                        v-if="warehouse.latitude && warehouse.longitude"
                        class="wd-map-wrap"
                    >
                        <div ref="viewMapEl" class="wd-leaflet-map">
                            <div v-if="!mapReady" class="wd-map-skeleton">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    class="wd-map-skeleton-icon"
                                >
                                    <path
                                        d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                                    />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                <span>{{ $t('hub.loadingMap') }}</span>
                            </div>
                        </div>
                    </div>
                    <div v-else class="wd-no-coords">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5">
                            <path
                                d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                            />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        <span>No coordinates set for this warehouse.</span>
                    </div>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div
                v-if="confirmDelete"
                class="modal-backdrop"
                @click.self="confirmDelete = false"
            >
                <div class="modal-box">
                    <div class="modal-icon-wrap">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke-width="1.5"
                            class="modal-icon"
                        >
                            <circle cx="12" cy="12" r="9" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                    </div>
                    <h3 class="modal-title">
                        {{ $t('hub.deleteWarehouseTitle') }}
                    </h3>
                    <p class="modal-sub">
                        {{ $t('hub.confirmDeleteWarehouse') }}
                        <br />
                        <strong>{{ warehouseName }}</strong>
                    </p>
                    <div class="modal-actions">
                        <button
                            class="btn-delete"
                            type="button"
                            :disabled="deleting"
                            @click="doDelete"
                        >
                            {{
                                deleting
                                    ? '…'
                                    : $t('hub.deleteWarehouseConfirm')
                            }}
                        </button>
                        <button
                            class="btn-cancel"
                            type="button"
                            @click="confirmDelete = false"
                        >
                            {{ $t('hub.cancelDelete') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import 'leaflet/dist/leaflet.css';

const COUNTRY_LABELS = {
    SA: 'Saudi Arabia',
    AE: 'United Arab Emirates',
    KW: 'Kuwait',
    QA: 'Qatar',
    BH: 'Bahrain',
    OM: 'Oman'
};

export default {
    name: 'VendorHubViewWarehouse',
    layout: 'vendor-hub',
    middleware: ['vendor-auth'],

    data() {
        return {
            warehouse: null,
            loading: true,
            activeTab: 'overview',
            showMore: false,
            confirmDelete: false,
            deleting: false,
            mapReady: false,
            _leafletMap: null,
            _leafletMarker: null,
            mapInitiated: false
        };
    },

    computed: {
        warehouseName() {
            if (!this.warehouse) return '';
            if (this.warehouse.name_en) return this.warehouse.name_en;
            if (this.warehouse.name_ar) return this.warehouse.name_ar;
            const name = this.warehouse.name;
            if (!name) return '';
            if (typeof name === 'string') return name;
            return (
                name['en-GB'] || name['ar-SA'] || Object.values(name)[0] || ''
            );
        },

        initials() {
            const n = this.warehouseName;
            if (!n) return '??';
            return n
                .split(' ')
                .map(w => w[0])
                .join('')
                .toUpperCase()
                .slice(0, 2);
        },

        countryLabel() {
            if (!this.warehouse) return '';
            return (
                COUNTRY_LABELS[this.warehouse.country] ||
                this.warehouse.country ||
                '—'
            );
        }
    },

    mounted() {
        this.loadWarehouse();
    },

    beforeDestroy() {
        if (this._leafletMap) {
            this._leafletMap.remove();
            this._leafletMap = null;
            this._leafletMarker = null;
        }
    },

    methods: {
        async loadWarehouse() {
            this.loading = true;
            try {
                const response = await this.$store.dispatch(
                    'vendorWarehouses/fetchWarehouse',
                    { warehouseId: this.$route.params.id }
                );
                const data = response?.data?.data || response?.data || null;
                this.warehouse = data;
            } catch (err) {
                console.error('Failed to load warehouse:', err);
                this.warehouse = null;
            } finally {
                this.loading = false;
            }
        },

        initMapIfNeeded() {
            if (this.mapInitiated) return;
            if (!this.warehouse?.latitude || !this.warehouse?.longitude) return;
            this.$nextTick(() => {
                this.initMap();
            });
        },

        async initMap() {
            if (!process.client) return;
            if (this.mapInitiated) return;
            this.mapInitiated = true;

            const L = await import('leaflet');

            delete L.Icon.Default.prototype._getIconUrl;
            L.Icon.Default.mergeOptions({
                iconRetinaUrl: require('leaflet/dist/images/marker-icon-2x.png'),
                iconUrl: require('leaflet/dist/images/marker-icon.png'),
                shadowUrl: require('leaflet/dist/images/marker-shadow.png')
            });

            const lat = parseFloat(this.warehouse.latitude);
            const lng = parseFloat(this.warehouse.longitude);

            const map = L.map(this.$refs.viewMapEl, {
                center: [lat, lng],
                zoom: 14,
                scrollWheelZoom: false
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution:
                    '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            L.marker([lat, lng]).addTo(map);

            this._leafletMap = map;
            this.mapReady = true;
        },

        async doDelete() {
            this.deleting = true;
            try {
                await this.$store.dispatch('vendorWarehouses/deleteWarehouse', {
                    warehouseId: this.$route.params.id
                });
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2000
                });
                this.$vToastify.success(this.$t('hub.warehouseDeletedSuccess'));
                this.confirmDelete = false;
                setTimeout(() => {
                    this.$router.push(
                        this.localePath('/vendor-hub/warehouses')
                    );
                }, 1200);
            } catch (err) {
                console.error('Failed to delete warehouse:', err);
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 3000
                });
                this.$vToastify.error(this.$t('hub.warehouseDeletedError'));
                this.deleting = false;
                this.confirmDelete = false;
            }
        }
    }
};
</script>

<style>
/* ── Root ─────────────────────────────────────────────────── */
.wd-root {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

/* ── Loading / not found ──────────────────────────────────── */
.wd-loading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 60px 20px;
    justify-content: center;
    color: #6b7280;
    font-size: 14px;
}
.wd-spinner {
    width: 24px;
    height: 24px;
    border: 3px solid #e5e7eb;
    border-top-color: #29265f;
    border-radius: 50%;
    animation: wd-spin 0.7s linear infinite;
}
@keyframes wd-spin {
    to {
        transform: rotate(360deg);
    }
}
.wd-not-found {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
    padding: 80px 20px;
    color: #9ca3af;
}
.wd-not-found svg {
    width: 56px;
    height: 56px;
    stroke: #9ca3af;
}
.wd-not-found p {
    font-weight: 600;
    color: #6b7280;
    font-size: 16px;
}

/* ── Topbar ───────────────────────────────────────────────── */
.wd-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    position: relative;
    z-index: 10;
}
.wd-topbar-left {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    min-width: 0;
}
.wd-topbar-right {
    display: flex;
    align-items: center;
    gap: 8px;
}
.wd-back-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: #fff;
    border: 1.5px solid #e5e7eb;
    color: #6b7280;
    transition: all 0.15s;
    flex-shrink: 0;
    text-decoration: none;
}
.wd-back-btn:hover {
    background: #f3f4f6;
    border-color: #29265f;
    color: #29265f;
}
.wd-back-btn svg {
    width: 16px;
    height: 16px;
    stroke: currentColor;
}
.wd-title {
    font-size: 20px;
    font-weight: 700;
    color: #1f2937;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin: 0;
}
.wd-badge {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    flex-shrink: 0;
}
.wd-badge.default {
    background: #ede9fe;
    color: #29265f;
}
.wd-badge.spoilage {
    background: #fee2e2;
    color: #dc2626;
}
.wd-more-wrap {
    position: relative;
}
.wd-more-btn {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: #fff;
    border: 1.5px solid #e5e7eb;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s;
}
.wd-more-btn svg {
    width: 18px;
    height: 18px;
    stroke: #6b7280;
}
.wd-more-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 6px);
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 11px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    z-index: 9999;
    min-width: 160px;
    overflow: hidden;
}
.wd-more-menu button {
    display: block;
    width: 100%;
    padding: 10px 16px;
    font-size: 13px;
    color: #374151;
    background: none;
    border: none;
    cursor: pointer;
    text-align: left;
    transition: background 0.12s;
}
.wd-more-menu button:hover {
    background: #f9fafb;
}
.wd-more-menu button.danger {
    color: #dc2626;
}
.wd-more-menu button.danger:hover {
    background: #fef2f2;
}

/* ── Hero ─────────────────────────────────────────────────── */
.wd-hero {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 24px 28px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 28px;
    flex-wrap: wrap;
}
.wd-hero-left {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    flex: 1;
    min-width: 220px;
}
.wd-avatar {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: linear-gradient(135deg, #ede9fe, #c7d2fe);
    color: #29265f;
    font-size: 16px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border: 2px solid rgba(41, 38, 95, 0.12);
}
.wd-meta {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.wd-meta-row {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 12px;
    color: #6b7280;
}
.wd-meta-row svg {
    width: 13px;
    height: 13px;
    stroke: #9ca3af;
    flex-shrink: 0;
}
.wd-stats-row {
    display: flex;
    gap: 0;
    align-items: stretch;
    flex-wrap: wrap;
    border-left: 1px solid #e5e7eb;
    padding-left: 28px;
    margin-left: auto;
}
.wd-stat {
    text-align: center;
    padding: 0 22px;
    border-right: 1px solid #e5e7eb;
}
.wd-stat:last-child {
    border-right: none;
    padding-right: 0;
}
.wd-stat:first-child {
    padding-left: 0;
}
.wd-stat-val {
    font-size: 20px;
    font-weight: 700;
    color: #29265f;
    letter-spacing: -0.02em;
    line-height: 1;
}
.wd-stat-active {
    color: #0aa389;
}
.wd-stat-inactive {
    color: #9ca3af;
}
.wd-stat-coords {
    font-size: 15px;
    font-family: monospace;
    letter-spacing: 0;
}
.wd-stat-label {
    font-size: 11px;
    color: #9ca3af;
    margin-top: 6px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    white-space: nowrap;
}

/* ── Tabs Card ─────────────────────────────────────────────── */
.wd-tabs-card {
    padding: 20px;
}
.wd-tabs {
    display: flex;
    border-bottom: 1px solid #e5e7eb;
    margin: -20px -20px 20px;
    padding: 0 20px;
}
.wd-tab {
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 600;
    color: #6b7280;
    background: none;
    border: none;
    cursor: pointer;
    transition: all 0.15s;
    border-bottom: 2px solid transparent;
    margin-bottom: -1px;
    white-space: nowrap;
}
.wd-tab.active {
    color: #29265f;
    border-bottom-color: #29265f;
}
.wd-tab:hover:not(.active) {
    color: #374151;
}
.wd-tab-body {
    padding: 4px 0;
}

/* ── Detail Grid ───────────────────────────────────────────── */
.wd-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px 32px;
}
@media (max-width: 600px) {
    .wd-detail-grid {
        grid-template-columns: 1fr;
    }
}
.wd-detail-full {
    grid-column: 1 / -1;
}
.wd-detail-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.wd-detail-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #9ca3af;
}
.wd-detail-val {
    font-size: 14px;
    color: #1f2937;
    font-weight: 500;
}
.wd-mono {
    font-family: monospace;
}
.wd-yn {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}
.wd-yn.yes {
    background: #d1fae5;
    color: #065f46;
}
.wd-yn.no {
    background: #f3f4f6;
    color: #6b7280;
}

/* ── Location Tab ──────────────────────────────────────────── */
.wd-loc-coords {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px 24px;
    margin-bottom: 20px;
}
@media (max-width: 600px) {
    .wd-loc-coords {
        grid-template-columns: 1fr;
    }
}
.wd-map-wrap {
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
}
.wd-leaflet-map {
    width: 100%;
    height: 340px;
    background: #f3f4f6;
}
.wd-map-skeleton {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    color: #9ca3af;
    font-size: 13px;
}
.wd-map-skeleton-icon {
    width: 36px;
    height: 36px;
    stroke: #d1d5db;
}
.wd-no-coords {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    padding: 40px 20px;
    color: #9ca3af;
    font-size: 13px;
    text-align: center;
}
.wd-no-coords svg {
    width: 36px;
    height: 36px;
    stroke: #d1d5db;
}

/* ── Delete Modal ──────────────────────────────────────────── */
.modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}
.modal-box {
    background: #fff;
    border-radius: 18px;
    padding: 40px 36px;
    text-align: center;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 24px 64px rgba(0, 0, 0, 0.15);
}
.modal-icon-wrap {
    display: flex;
    justify-content: center;
    margin-bottom: 16px;
}
.modal-icon {
    width: 52px;
    height: 52px;
    stroke: #d97706;
}
.modal-title {
    font-size: 20px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 8px;
    margin-top: 0;
}
.modal-sub {
    font-size: 13px;
    color: #6b7280;
    margin-bottom: 28px;
}
.modal-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}
.btn-delete {
    padding: 10px 24px;
    border-radius: 10px;
    background: #dc2626;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    border: none;
    cursor: pointer;
}
.btn-delete:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.btn-cancel {
    padding: 10px 24px;
    border-radius: 10px;
    background: #f3f4f6;
    color: #6b7280;
    font-size: 14px;
    font-weight: 600;
    border: 1px solid #e5e7eb;
    cursor: pointer;
}
</style>
