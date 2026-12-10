<template>
    <div>
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Page header -->
        <div class="vh-ph vh-a1">
            <div style="display:flex;align-items:center;gap:12px;">
                <nuxt-link
                    :to="
                        localePath(
                            `/vendor-hub/warehouses/view/${$route.params.id}`
                        )
                    "
                    class="vh-btn ghost"
                    style="padding:0 10px;gap:6px;"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="2"
                        style="width:14px;height:14px;stroke:currentColor;"
                    >
                        <path d="M19 12H5" />
                        <path d="M12 19l-7-7 7-7" />
                    </svg>
                </nuxt-link>
                <div>
                    <div class="vh-ph-title">{{ $t('hub.editWarehouse') }}</div>
                    <div class="vh-ph-sub">
                        {{ $t('hub.editWarehouseSub') }}
                    </div>
                </div>
            </div>
            <div
                style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;"
            >
                <nuxt-link
                    :to="localePath('/vendor-hub/warehouses')"
                    class="vh-btn ghost"
                >
                    {{ $t('hub.cancel') }}
                </nuxt-link>
                <button
                    class="vh-btn pri"
                    type="button"
                    :disabled="saving || pageLoading"
                    @click="handleSave"
                >
                    <svg
                        v-if="!saving"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="2"
                    >
                        <path
                            d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"
                        />
                        <path d="M17 21v-8H7v8" />
                        <path d="M7 3v5h8" />
                    </svg>
                    <span v-if="saving">⏳</span>
                    {{ saving ? $t('hub.saving') : $t('hub.updateWarehouse') }}
                </button>
            </div>
        </div>

        <!-- Loading -->
        <div v-if="pageLoading" class="wf-page-loading">
            <div class="wf-page-spinner"></div>
            <span>{{ $t('hub.loadingWarehouse') }}</span>
        </div>

        <!-- Not found -->
        <div v-else-if="notFound" class="wf-not-found">
            <p>{{ $t('hub.warehouseNotFound') }}</p>
            <nuxt-link
                :to="localePath('/vendor-hub/warehouses')"
                class="vh-btn pri"
            >
                {{ $t('hub.backToWarehouses') }}
            </nuxt-link>
        </div>

        <!-- Edit form (same layout as new.vue) -->
        <template v-else>
            <!-- Success banner -->
            <transition name="wf-fade">
                <div v-if="saved" class="wf-save-banner">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <path d="M22 4L12 14.01l-3-3" />
                    </svg>
                    {{ $t('hub.warehouseUpdatedSuccess') }}
                </div>
            </transition>

            <div class="wf-layout vh-a2">
                <!-- MAIN COLUMN -->
                <div class="wf-main">
                    <!-- General Card -->
                    <div class="vh-card wf-card">
                        <div class="wf-section-hd">
                            <div class="wf-section-icon wf-icon-b">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="1.8"
                                >
                                    <path
                                        d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"
                                    />
                                    <polyline points="9 22 9 12 15 12 15 22" />
                                </svg>
                            </div>
                            <div>
                                <div class="wf-section-title">
                                    {{ $t('hub.whGeneral') }}
                                </div>
                                <div class="wf-section-sub">
                                    {{ $t('hub.whGeneralSub') }}
                                </div>
                            </div>
                        </div>
                        <div class="wf-divider"></div>

                        <!-- Language toggle for name -->
                        <div class="wf-lang-bar">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.8"
                                style="width:18px;height:18px;stroke:#9ca3af;flex-shrink:0;"
                            >
                                <path d="M4 5h7" />
                                <path d="M9 3v2c0 4.418-2.239 8-5 8" />
                                <path d="M5 9c0 2.144 2.952 3.908 6.7 4" />
                                <rect
                                    x="13"
                                    y="5"
                                    width="9"
                                    height="14"
                                    rx="2"
                                />
                                <path d="M17 5v4" />
                                <path d="M15 7h4" />
                            </svg>
                            <button
                                class="wf-lang-seg"
                                :class="{ act: uiLang === 'en' }"
                                type="button"
                                @click="uiLang = 'en'"
                            >
                                EN
                            </button>
                            <button
                                class="wf-lang-seg"
                                :class="{ act: uiLang === 'ar' }"
                                type="button"
                                @click="uiLang = 'ar'"
                            >
                                عربي
                            </button>
                        </div>

                        <!-- Warehouse Name EN -->
                        <div v-if="uiLang === 'en'" class="wf-field">
                            <label class="wf-label">
                                {{ $t('hub.whNameEn') }}
                                <span class="wf-req">*</span>
                            </label>
                            <input
                                v-model="form.nameEn"
                                class="wf-control"
                                :class="{ 'has-error': errors.nameEn }"
                                :placeholder="$t('hub.enterWhNameEn')"
                                @input="clearError('nameEn')"
                            />
                            <span v-if="errors.nameEn" class="wf-field-error">
                                {{ errors.nameEn }}
                            </span>
                        </div>

                        <!-- Warehouse Name AR -->
                        <div v-else class="wf-field">
                            <label class="wf-label">{{
                                $t('hub.whNameAr')
                            }}</label>
                            <input
                                v-model="form.nameAr"
                                class="wf-control"
                                dir="rtl"
                                :placeholder="$t('hub.enterWhNameAr')"
                            />
                        </div>

                        <!-- Email + Phone -->
                        <div class="wf-row2">
                            <div class="wf-field">
                                <label class="wf-label">
                                    {{ $t('hub.whEmail') }}
                                    <span class="wf-req">*</span>
                                </label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    class="wf-control"
                                    :class="{ 'has-error': errors.email }"
                                    :placeholder="$t('hub.enterWhEmail')"
                                    @input="clearError('email')"
                                />
                                <span
                                    v-if="errors.email"
                                    class="wf-field-error"
                                >
                                    {{ errors.email }}
                                </span>
                            </div>
                            <div class="wf-field">
                                <label class="wf-label">
                                    {{ $t('hub.whPhone') }}
                                    <span class="wf-req">*</span>
                                </label>
                                <input
                                    v-model="form.phone"
                                    type="tel"
                                    class="wf-control"
                                    :class="{ 'has-error': errors.phone }"
                                    :placeholder="$t('hub.enterWhPhone')"
                                    @input="clearError('phone')"
                                />
                                <span
                                    v-if="errors.phone"
                                    class="wf-field-error"
                                >
                                    {{ errors.phone }}
                                </span>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="wf-field">
                            <label class="wf-label">
                                {{ $t('hub.whAddress') }}
                                <span class="wf-req">*</span>
                            </label>
                            <textarea
                                v-model="form.address"
                                class="wf-control wf-textarea"
                                :class="{ 'has-error': errors.address }"
                                :placeholder="$t('hub.enterWhAddress')"
                                rows="3"
                                @input="clearError('address')"
                            ></textarea>
                            <span v-if="errors.address" class="wf-field-error">
                                {{ errors.address }}
                            </span>
                        </div>

                        <!-- City + Postal -->
                        <div class="wf-row2">
                            <div class="wf-field">
                                <label class="wf-label">
                                    {{ $t('hub.city') }}
                                    <span class="wf-req">*</span>
                                </label>
                                <input
                                    v-model="form.city"
                                    class="wf-control"
                                    :class="{ 'has-error': errors.city }"
                                    :placeholder="$t('hub.enterWhCity')"
                                    @input="clearError('city')"
                                />
                                <span v-if="errors.city" class="wf-field-error">
                                    {{ errors.city }}
                                </span>
                            </div>
                            <div class="wf-field">
                                <label class="wf-label">{{
                                    $t('hub.postalCode')
                                }}</label>
                                <input
                                    v-model="form.zipCode"
                                    class="wf-control"
                                    :placeholder="$t('hub.enterPostalCode')"
                                />
                            </div>
                        </div>

                        <!-- State + Country -->
                        <div class="wf-row2">
                            <div class="wf-field">
                                <label class="wf-label">
                                    {{ $t('hub.state') }}
                                    <span class="wf-req">*</span>
                                </label>
                                <input
                                    v-model="form.state"
                                    class="wf-control"
                                    :class="{ 'has-error': errors.state }"
                                    :placeholder="$t('hub.enterState')"
                                    @input="clearError('state')"
                                />
                                <span
                                    v-if="errors.state"
                                    class="wf-field-error"
                                >
                                    {{ errors.state }}
                                </span>
                            </div>
                            <div class="wf-field">
                                <label class="wf-label">{{
                                    $t('hub.country')
                                }}</label>
                                <div class="wf-sel-wrap">
                                    <select
                                        v-model="form.country"
                                        class="wf-control"
                                    >
                                        <option value="SA">Saudi Arabia</option>
                                        <option value="AE"
                                            >United Arab Emirates</option
                                        >
                                        <option value="KW">Kuwait</option>
                                        <option value="QA">Qatar</option>
                                        <option value="BH">Bahrain</option>
                                        <option value="OM">Oman</option>
                                    </select>
                                    <svg
                                        class="wf-sel-arrow"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="2"
                                    >
                                        <polyline points="6 9 12 15 18 9" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="wf-field">
                            <label class="wf-label">{{
                                $t('hub.description')
                            }}</label>
                            <textarea
                                v-model="form.description"
                                class="wf-control wf-textarea"
                                :placeholder="$t('hub.enterDescription')"
                            ></textarea>
                        </div>

                        <!-- Default / Spoilage toggles -->
                        <div class="wf-toggles-row">
                            <div class="wf-toggle-group-wrap">
                                <div class="wf-toggle-lbl">
                                    {{ $t('hub.defaultWarehouse') }}
                                </div>
                                <div class="wf-toggle-group">
                                    <button
                                        type="button"
                                        class="wf-toggle-btn"
                                        :class="{ act: form.isDefault }"
                                        @click="form.isDefault = true"
                                    >
                                        {{ $t('hub.yes') }}
                                    </button>
                                    <button
                                        type="button"
                                        class="wf-toggle-btn"
                                        :class="{ act: !form.isDefault }"
                                        @click="form.isDefault = false"
                                    >
                                        {{ $t('hub.no') }}
                                    </button>
                                </div>
                            </div>
                            <div class="wf-toggle-group-wrap">
                                <div class="wf-toggle-lbl">
                                    {{ $t('hub.spoilageWarehouse') }}
                                </div>
                                <div class="wf-toggle-group">
                                    <button
                                        type="button"
                                        class="wf-toggle-btn"
                                        :class="{ act: form.isSpoilage }"
                                        @click="form.isSpoilage = true"
                                    >
                                        {{ $t('hub.yes') }}
                                    </button>
                                    <button
                                        type="button"
                                        class="wf-toggle-btn"
                                        :class="{ act: !form.isSpoilage }"
                                        @click="form.isSpoilage = false"
                                    >
                                        {{ $t('hub.no') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Card -->
                    <div class="vh-card wf-card">
                        <div class="wf-section-hd">
                            <div class="wf-section-icon wf-icon-t">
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
                            </div>
                            <div>
                                <div class="wf-section-title">
                                    {{ $t('hub.whLocation') }}
                                </div>
                                <div class="wf-section-sub">
                                    {{ $t('hub.whLocationSub') }}
                                </div>
                            </div>
                        </div>
                        <div class="wf-divider"></div>

                        <!-- Coverage Range -->
                        <div class="wf-field" style="max-width:340px;">
                            <label class="wf-label">{{
                                $t('hub.coverageRange')
                            }}</label>
                            <input
                                v-model="form.coverageRange"
                                class="wf-control"
                                :placeholder="$t('hub.enterCoverageRange')"
                            />
                        </div>

                        <!-- Address Search -->
                        <div class="wf-field">
                            <label class="wf-label">{{
                                $t('hub.searchAddress')
                            }}</label>
                            <div class="wf-map-search-row">
                                <input
                                    v-model="mapSearchQuery"
                                    class="wf-control"
                                    :disabled="geocoding"
                                    :placeholder="
                                        $t('hub.searchAddressPlaceholder')
                                    "
                                    @keyup.enter="geocodeSearch()"
                                />
                                <button
                                    class="wf-btn-map-action pri"
                                    type="button"
                                    :disabled="
                                        geocoding || !mapSearchQuery.trim()
                                    "
                                    @click="geocodeSearch()"
                                >
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="2"
                                    >
                                        <circle cx="11" cy="11" r="7" />
                                        <path d="M20 20l-3.2-3.2" />
                                    </svg>
                                    {{
                                        geocoding
                                            ? $t('hub.locating')
                                            : $t('hub.locateOnMap')
                                    }}
                                </button>
                            </div>
                            <span v-if="geocodeError" class="wf-field-error">{{
                                geocodeError
                            }}</span>
                        </div>

                        <!-- Quick-fill buttons -->
                        <div class="wf-map-quick-actions">
                            <button
                                class="wf-btn-map-action outline"
                                type="button"
                                :disabled="geocoding"
                                @click="geocodeFromFormAddress()"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="2"
                                >
                                    <path
                                        d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"
                                    />
                                    <polyline points="9 22 9 12 15 12 15 22" />
                                </svg>
                                {{ $t('hub.useEnteredAddress') }}
                            </button>
                            <button
                                class="wf-btn-map-action outline"
                                type="button"
                                :disabled="geocoding"
                                @click="useCurrentLocation()"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="2"
                                >
                                    <circle cx="12" cy="12" r="3" />
                                    <line x1="12" y1="1" x2="12" y2="5" />
                                    <line x1="12" y1="19" x2="12" y2="23" />
                                    <line x1="1" y1="12" x2="5" y2="12" />
                                    <line x1="19" y1="12" x2="23" y2="12" />
                                </svg>
                                {{ $t('hub.useMyLocation') }}
                            </button>
                        </div>

                        <!-- Interactive Leaflet Map -->
                        <div class="wf-map-wrapper">
                            <div ref="mapEl" class="wf-leaflet-map">
                                <div v-if="!mapReady" class="wf-map-skeleton">
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        class="wf-map-skeleton-icon"
                                    >
                                        <path
                                            d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                                        />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                    <span>{{ $t('hub.loadingMap') }}</span>
                                </div>
                            </div>
                            <div
                                v-if="geocoding"
                                class="wf-map-loading-overlay"
                            >
                                <div class="wf-map-spinner"></div>
                            </div>
                        </div>

                        <!-- Lat + Lng -->
                        <div class="wf-row2">
                            <div class="wf-field">
                                <label class="wf-label">{{
                                    $t('hub.latitude')
                                }}</label>
                                <input
                                    v-model="form.latitude"
                                    type="number"
                                    step="0.0001"
                                    class="wf-control"
                                    :placeholder="$t('hub.enterLatitude')"
                                    @change="syncMapFromLatLng()"
                                />
                            </div>
                            <div class="wf-field">
                                <label class="wf-label">{{
                                    $t('hub.longitude')
                                }}</label>
                                <input
                                    v-model="form.longitude"
                                    type="number"
                                    step="0.0001"
                                    class="wf-control"
                                    :placeholder="$t('hub.enterLongitude')"
                                    @change="syncMapFromLatLng()"
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /wf-main -->

                <!-- SIDEBAR -->
                <div class="wf-side">
                    <div class="vh-card wf-card wf-card-sticky">
                        <div
                            class="wf-section-title"
                            style="margin-bottom:14px;"
                        >
                            {{ $t('hub.whSummary') }}
                        </div>
                        <div class="wf-divider"></div>

                        <div class="wf-sum-row">
                            <span class="wf-sum-lbl">{{
                                $t('hub.status')
                            }}</span>
                            <span class="vh-tg up">
                                <span class="wf-sum-dot"></span>
                                {{ $t('hub.active') }}
                            </span>
                        </div>
                        <div class="wf-sum-row">
                            <span class="wf-sum-lbl">{{ $t('hub.name') }}</span>
                            <span class="wf-sum-val">{{
                                form.nameEn || '—'
                            }}</span>
                        </div>
                        <div class="wf-sum-row">
                            <span class="wf-sum-lbl">{{ $t('hub.city') }}</span>
                            <span class="wf-sum-val">{{
                                form.city || '—'
                            }}</span>
                        </div>
                        <div class="wf-sum-row">
                            <span class="wf-sum-lbl">{{
                                $t('hub.country')
                            }}</span>
                            <span class="wf-sum-val">{{ countryLabel }}</span>
                        </div>
                        <div class="wf-sum-row">
                            <span class="wf-sum-lbl">{{
                                $t('hub.defaultWarehouse')
                            }}</span>
                            <span
                                class="wf-sum-val"
                                :style="form.isDefault ? 'color:#0AA96A' : ''"
                                >{{
                                    form.isDefault
                                        ? $t('hub.yes')
                                        : $t('hub.no')
                                }}</span
                            >
                        </div>
                        <div class="wf-sum-row">
                            <span class="wf-sum-lbl">{{
                                $t('hub.spoilageWarehouse')
                            }}</span>
                            <span
                                class="wf-sum-val"
                                :style="form.isSpoilage ? 'color:#ef4444' : ''"
                                >{{
                                    form.isSpoilage
                                        ? $t('hub.yes')
                                        : $t('hub.no')
                                }}</span
                            >
                        </div>
                        <div
                            class="wf-divider"
                            style="margin:10px 0 8px;"
                        ></div>
                        <div class="wf-sum-row">
                            <span class="wf-sum-lbl">{{
                                $t('hub.latitude')
                            }}</span>
                            <span class="wf-sum-val wf-mono">{{
                                form.latitude || '—'
                            }}</span>
                        </div>
                        <div class="wf-sum-row">
                            <span class="wf-sum-lbl">{{
                                $t('hub.longitude')
                            }}</span>
                            <span class="wf-sum-val wf-mono">{{
                                form.longitude || '—'
                            }}</span>
                        </div>

                        <div v-if="saveError" class="wf-save-error">
                            ⚠️ {{ saveError }}
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</template>

<script>
import { mapGetters } from 'vuex';
import 'leaflet/dist/leaflet.css';

const GEOCODE_API_KEY = '6957899bd2ea3300548229njl77029a';
const GEOCODE_BASE_URL = 'https://geocode.maps.co';

const DEFAULT_LAT = 24.7136;
const DEFAULT_LNG = 46.6753;

const COUNTRY_LABELS = {
    SA: 'Saudi Arabia',
    AE: 'United Arab Emirates',
    KW: 'Kuwait',
    QA: 'Qatar',
    BH: 'Bahrain',
    OM: 'Oman'
};

export default {
    name: 'VendorHubEditWarehouse',
    layout: 'vendor-hub',
    middleware: ['vendor-auth'],

    data() {
        return {
            pageLoading: true,
            notFound: false,
            uiLang: 'en',
            saving: false,
            saved: false,
            saveError: null,
            errors: {},
            // Map state
            mapReady: false,
            mapSearchQuery: '',
            geocoding: false,
            geocodeError: null,
            _leafletMap: null,
            _leafletMarker: null,
            form: {
                nameEn: '',
                nameAr: '',
                email: '',
                phone: '',
                address: '',
                city: '',
                zipCode: '',
                state: '',
                country: 'SA',
                description: '',
                isDefault: true,
                isSpoilage: false,
                latitude: '',
                longitude: '',
                coverageRange: ''
            }
        };
    },

    computed: {
        ...mapGetters('home', ['getProfile']),

        companyId() {
            return this.getProfile?.company?.id;
        },

        countryLabel() {
            return COUNTRY_LABELS[this.form.country] || this.form.country;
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
            this.pageLoading = true;
            try {
                const response = await this.$store.dispatch(
                    'vendorWarehouses/fetchWarehouse',
                    { warehouseId: this.$route.params.id }
                );
                const data = response?.data?.data || response?.data || null;
                if (!data) {
                    this.notFound = true;
                    return;
                }
                this.populateForm(data);
            } catch (err) {
                console.error('Failed to load warehouse for edit:', err);
                this.notFound = true;
            } finally {
                this.pageLoading = false;
                this.$nextTick(() => {
                    if (!this.notFound) this.initMap();
                });
            }
        },

        populateForm(warehouse) {
            const name = warehouse.name || {};
            this.form.nameEn =
                warehouse.name_en || name['en-GB'] || name['en'] || '';
            this.form.nameAr =
                warehouse.name_ar || name['ar-SA'] || name['ar'] || '';
            this.form.email = warehouse.email || '';
            this.form.phone = warehouse.phone || '';
            this.form.address = warehouse.address || '';
            this.form.city = warehouse.city || '';
            this.form.zipCode = warehouse.zip_code || '';
            this.form.state = warehouse.state || '';
            this.form.country = warehouse.country || 'SA';
            this.form.description = warehouse.description || '';
            this.form.isDefault = !!warehouse.default_warehouse;
            this.form.isSpoilage = !!warehouse.spoilage_warehouse;
            this.form.latitude = warehouse.latitude || '';
            this.form.longitude = warehouse.longitude || '';
            this.form.coverageRange = warehouse.coverage_range || '';
        },

        clearError(field) {
            if (this.errors[field]) {
                this.$set(this.errors, field, null);
            }
        },

        syncMapFromLatLng() {
            const lat = parseFloat(this.form.latitude);
            const lng = parseFloat(this.form.longitude);
            if (
                !isNaN(lat) &&
                !isNaN(lng) &&
                lat >= -90 &&
                lat <= 90 &&
                lng >= -180 &&
                lng <= 180
            ) {
                if (this._leafletMap) {
                    this._leafletMap.setView([lat, lng], 14);
                    this._leafletMarker.setLatLng([lat, lng]);
                }
            }
        },

        async geocodeAddress(query) {
            if (!query || !query.trim()) return null;
            this.geocoding = true;
            this.geocodeError = null;
            try {
                const encoded = encodeURIComponent(query.trim());
                const response = await fetch(
                    `${GEOCODE_BASE_URL}/search?q=${encoded}&api_key=${GEOCODE_API_KEY}&limit=1&accept-language=en`
                );
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                const data = await response.json();
                if (!data || data.length === 0) {
                    this.geocodeError = this.$t('hub.geocodeNoResults');
                    this.$vToastify.setSettings({
                        withBackdrop: false,
                        position: 'top-right',
                        errorDuration: 3000
                    });
                    this.$vToastify.error(this.$t('hub.geocodeNoResults'));
                    return null;
                }
                const result = data[0];
                const lat = parseFloat(result.lat);
                const lng = parseFloat(result.lon);
                this.form.latitude = lat.toFixed(6);
                this.form.longitude = lng.toFixed(6);
                if (this._leafletMap) {
                    this._leafletMap.setView([lat, lng], 14);
                    this._leafletMarker.setLatLng([lat, lng]);
                }
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2000
                });
                this.$vToastify.success(this.$t('hub.locationFound'));
                return { lat, lng };
            } catch (err) {
                console.error('Geocoding failed:', err);
                this.geocodeError = this.$t('hub.geocodeError');
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 3000
                });
                this.$vToastify.error(this.$t('hub.geocodeError'));
                return null;
            } finally {
                this.geocoding = false;
            }
        },

        async geocodeSearch() {
            if (!this.mapSearchQuery.trim()) return;
            await this.geocodeAddress(this.mapSearchQuery);
        },

        async geocodeFromFormAddress() {
            const parts = [
                this.form.address,
                this.form.city,
                this.form.state,
                COUNTRY_LABELS[this.form.country] || this.form.country
            ].filter(p => p && p.trim());
            if (parts.length === 0) {
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 3000
                });
                this.$vToastify.error(this.$t('hub.noAddressToGeocode'));
                return;
            }
            const query = parts.join(', ');
            this.mapSearchQuery = query;
            await this.geocodeAddress(query);
        },

        _panMap(lat, lng, zoom) {
            if (this._leafletMap) {
                this._leafletMap.setView([lat, lng], zoom || 14);
                this._leafletMarker.setLatLng([lat, lng]);
            }
            this.geocodeError = null;
        },

        useCurrentLocation() {
            const storeLat = this.$store.state.geolocation.latitude;
            const storeLng = this.$store.state.geolocation.longitude;
            if (storeLat && storeLng) {
                const lat = parseFloat(storeLat);
                const lng = parseFloat(storeLng);
                this.form.latitude = lat.toFixed(6);
                this.form.longitude = lng.toFixed(6);
                this._panMap(lat, lng, 14);
                this.geocodeError = null;
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2000
                });
                this.$vToastify.success(this.$t('hub.locationFound'));
            } else {
                this.geocoding = true;
                this.$store
                    .dispatch('geolocation/fetchUserLocation')
                    .then(() => {
                        const lt = this.$store.state.geolocation.latitude;
                        const ln = this.$store.state.geolocation.longitude;
                        if (lt && ln) {
                            const lat = parseFloat(lt);
                            const lng = parseFloat(ln);
                            this.form.latitude = lat.toFixed(6);
                            this.form.longitude = lng.toFixed(6);
                            this._panMap(lat, lng, 14);
                            this.$vToastify.setSettings({
                                withBackdrop: false,
                                position: 'top-right',
                                successDuration: 2000
                            });
                            this.$vToastify.success(
                                this.$t('hub.locationFound')
                            );
                        }
                    })
                    .catch(() => {
                        this.$vToastify.setSettings({
                            withBackdrop: false,
                            position: 'top-right',
                            errorDuration: 3000
                        });
                        this.$vToastify.error(
                            this.$t('hub.locationAccessDenied')
                        );
                    })
                    .finally(() => {
                        this.geocoding = false;
                    });
            }
        },

        async initMap() {
            if (!process.client) return;
            const L = await import('leaflet');

            delete L.Icon.Default.prototype._getIconUrl;
            L.Icon.Default.mergeOptions({
                iconRetinaUrl: require('leaflet/dist/images/marker-icon-2x.png'),
                iconUrl: require('leaflet/dist/images/marker-icon.png'),
                shadowUrl: require('leaflet/dist/images/marker-shadow.png')
            });

            const lat = parseFloat(this.form.latitude) || DEFAULT_LAT;
            const lng = parseFloat(this.form.longitude) || DEFAULT_LNG;

            const map = L.map(this.$refs.mapEl, {
                center: [lat, lng],
                zoom: this.form.latitude ? 14 : 10,
                scrollWheelZoom: true
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution:
                    '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            const marker = L.marker([lat, lng], { draggable: true }).addTo(map);

            marker.on('dragend', () => {
                const pos = marker.getLatLng();
                this.form.latitude = pos.lat.toFixed(6);
                this.form.longitude = pos.lng.toFixed(6);
                this.geocodeError = null;
            });

            map.on('click', e => {
                const { lat: clat, lng: clng } = e.latlng;
                this.form.latitude = clat.toFixed(6);
                this.form.longitude = clng.toFixed(6);
                marker.setLatLng([clat, clng]);
                this.geocodeError = null;
            });

            this._leafletMap = map;
            this._leafletMarker = marker;
            this.mapReady = true;
        },

        validate() {
            const e = {};
            const required = this.$t('hub.fieldRequired');

            if (!this.form.nameEn.trim()) {
                e.nameEn = required;
            }

            if (!this.form.email.trim()) {
                e.email = required;
            } else if (
                !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email.trim())
            ) {
                e.email = this.$t('hub.invalidEmail');
            }

            if (!this.form.phone.trim()) {
                e.phone = required;
            }

            if (!this.form.address.trim()) {
                e.address = required;
            }

            if (!this.form.city.trim()) {
                e.city = required;
            }

            if (!this.form.state.trim()) {
                e.state = required;
            }

            this.errors = e;
            return Object.keys(e).length === 0;
        },

        buildPayload() {
            const payload = {
                name: {
                    'en-GB': this.form.nameEn.trim()
                },
                email: this.form.email.trim(),
                phone: this.form.phone.trim(),
                address: this.form.address.trim(),
                city: this.form.city.trim(),
                state: this.form.state.trim(),
                country: this.form.country,
                default_warehouse: this.form.isDefault ? 1 : 0,
                spoilage_warehouse: this.form.isSpoilage ? 1 : 0,
                enabled: 1,
                users: []
            };

            if (this.form.nameAr.trim()) {
                payload.name['ar-SA'] = this.form.nameAr.trim();
            }

            if (this.form.zipCode.trim()) {
                payload.zip_code = this.form.zipCode.trim();
            }

            if (this.form.latitude !== '' && this.form.latitude !== null) {
                payload.latitude = String(this.form.latitude);
            }

            if (this.form.longitude !== '' && this.form.longitude !== null) {
                payload.longitude = String(this.form.longitude);
            }

            if (this.form.coverageRange.trim()) {
                payload.coverage_range = this.form.coverageRange.trim();
            }

            if (this.form.description) {
                payload.description = this.form.description;
            }

            return payload;
        },

        async handleSave() {
            if (!this.validate()) {
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 3000
                });
                this.$vToastify.error(this.$t('hub.pleaseFixErrors'));

                this.$nextTick(() => {
                    const el = document.querySelector(
                        '.wf-control.has-error, .wf-field-error'
                    );
                    if (el)
                        el.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                });
                return;
            }

            this.saving = true;
            this.saveError = null;

            try {
                const payload = this.buildPayload();
                await this.$store.dispatch('vendorWarehouses/updateWarehouse', {
                    warehouseId: this.$route.params.id,
                    warehouseData: payload
                });

                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2000
                });
                this.$vToastify.success(this.$t('hub.warehouseUpdatedSuccess'));

                this.saved = true;
                setTimeout(() => {
                    this.saved = false;
                }, 2500);

                setTimeout(() => {
                    this.$router.push(
                        this.localePath(
                            `/vendor-hub/warehouses/view/${this.$route.params.id}`
                        )
                    );
                }, 1500);
            } catch (error) {
                console.error('❌ Failed to update warehouse:', error);

                const responseData = error.response?.data;
                const apiMessage =
                    responseData?.message ||
                    error.message ||
                    this.$t('hub.warehouseUpdatedError');

                this.saveError = apiMessage;

                if (responseData?.errors) {
                    const fieldMap = {
                        'name.en-GB': 'nameEn',
                        'name.ar-SA': 'nameAr',
                        name: 'nameEn',
                        email: 'email',
                        phone: 'phone',
                        address: 'address',
                        city: 'city',
                        state: 'state',
                        zip_code: 'zipCode'
                    };
                    const newErrors = { ...this.errors };
                    Object.entries(responseData.errors).forEach(
                        ([key, msgs]) => {
                            const formKey = fieldMap[key];
                            if (formKey) {
                                newErrors[formKey] = Array.isArray(msgs)
                                    ? msgs[0]
                                    : msgs;
                            }
                        }
                    );
                    this.errors = newErrors;
                }

                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(apiMessage);
            } finally {
                this.saving = false;
            }
        }
    }
};
</script>

<style>
/* ── Layout ─────────────────────────────────────────────────── */
.wf-layout {
    display: grid;
    grid-template-columns: 1fr 260px;
    gap: 16px;
    align-items: start;
}
@media (max-width: 1100px) {
    .wf-layout {
        grid-template-columns: 1fr;
    }
    .wf-side {
        display: none;
    }
}
.wf-main {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.wf-card {
    padding: 24px;
}
.wf-card-sticky {
    position: sticky;
    top: 20px;
}
.wf-divider {
    height: 1px;
    background: #e5e7eb;
    margin: 0 -24px 20px;
}

/* ── Section header ─────────────────────────────────────────── */
.wf-section-hd {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 16px;
}
.wf-section-icon {
    width: 38px;
    height: 38px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.wf-section-icon svg {
    width: 18px;
    height: 18px;
    stroke-width: 1.8;
    fill: none;
}
.wf-icon-b {
    background: #eeeef6;
}
.wf-icon-b svg {
    stroke: #29265f;
}
.wf-icon-t {
    background: #eaf7f8;
}
.wf-icon-t svg {
    stroke: #0aa389;
}
.wf-section-title {
    font-size: 14px;
    font-weight: 700;
    color: #111827;
}
.wf-section-sub {
    font-size: 11.5px;
    color: #9ca3af;
    margin-top: 2px;
}

/* ── Form fields ─────────────────────────────────────────────── */
.wf-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 16px;
}
.wf-field:last-child {
    margin-bottom: 0;
}
.wf-label {
    font-size: 12px;
    font-weight: 700;
    color: #374151;
    letter-spacing: 0.02em;
}
.wf-req {
    color: #ef4444;
}
.wf-row2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
@media (max-width: 700px) {
    .wf-row2 {
        grid-template-columns: 1fr;
    }
}
.wf-control {
    height: 40px;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 0 12px;
    font-size: 13px;
    font-family: inherit;
    color: #111827;
    background: #fff;
    width: 100%;
    box-sizing: border-box;
    outline: none;
    transition: border-color 0.15s, box-shadow 0.15s;
}
.wf-control:focus {
    border-color: rgba(41, 38, 95, 0.45);
    box-shadow: 0 0 0 3px rgba(41, 38, 95, 0.08);
}
.wf-control.has-error {
    border-color: #ef4444;
}
.wf-textarea {
    height: 90px;
    padding: 10px 12px;
    resize: vertical;
    line-height: 1.5;
}
.wf-field-error {
    font-size: 11.5px;
    color: #ef4444;
}

/* Select wrapper */
.wf-sel-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.wf-sel-wrap .wf-control {
    appearance: none;
    -webkit-appearance: none;
    padding-inline-end: 28px;
}
.wf-sel-arrow {
    position: absolute;
    inset-inline-end: 10px;
    width: 13px;
    height: 13px;
    stroke: #9ca3af;
    pointer-events: none;
}

/* ── Language toggle ─────────────────────────────────────────── */
.wf-lang-bar {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 16px;
    background: #f8fafc;
    border-radius: 10px;
    padding: 6px 8px;
    width: fit-content;
}
.wf-lang-seg {
    height: 28px;
    padding: 0 12px;
    border-radius: 7px;
    border: none;
    background: transparent;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    color: #9ca3af;
    transition: all 0.15s;
    font-family: inherit;
}
.wf-lang-seg.act {
    background: #fff;
    color: #29265f;
    box-shadow: 0 1px 4px rgba(41, 38, 95, 0.12);
}

/* ── Yes / No toggles ────────────────────────────────────────── */
.wf-toggles-row {
    display: flex;
    gap: 32px;
    flex-wrap: wrap;
    padding-top: 8px;
}
.wf-toggle-group-wrap {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.wf-toggle-lbl {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #9ca3af;
}
.wf-toggle-group {
    display: flex;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    width: fit-content;
}
.wf-toggle-btn {
    padding: 7px 18px;
    border: none;
    background: #fff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    color: #9ca3af;
    transition: all 0.15s;
    font-family: inherit;
}
.wf-toggle-btn + .wf-toggle-btn {
    border-inline-start: 1px solid #e5e7eb;
}
.wf-toggle-btn.act {
    background: linear-gradient(135deg, #29265f 0%, #3e3c6f 100%);
    color: #fff;
}

/* ── Sidebar summary ─────────────────────────────────────────── */
.wf-sum-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #f2f4fc;
    gap: 8px;
}
.wf-sum-row:last-child {
    border: none;
}
.wf-sum-lbl {
    font-size: 12px;
    color: #9ca3af;
    flex-shrink: 0;
}
.wf-sum-val {
    font-size: 13px;
    font-weight: 600;
    color: #111827;
    text-align: end;
}
.wf-sum-dot {
    width: 6px;
    height: 6px;
    background: #0aa96a;
    border-radius: 50%;
    display: inline-block;
    margin-inline-end: 6px;
}
.wf-mono {
    font-family: monospace;
    font-size: 12px;
}

/* ── Save error block ────────────────────────────────────────── */
.wf-save-error {
    margin-top: 14px;
    padding: 10px 12px;
    border-radius: 10px;
    background: #fef2f2;
    color: #ef4444;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.5;
}

/* ── Success banner ──────────────────────────────────────────── */
.wf-save-banner {
    position: fixed;
    bottom: 24px;
    inset-inline-end: 24px;
    z-index: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #29265f 0%, #3e3c6f 100%);
    color: #fff;
    padding: 12px 20px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    box-shadow: 0 8px 24px rgba(41, 38, 95, 0.3);
}
.wf-save-banner svg {
    width: 16px;
    height: 16px;
    stroke: #fff;
    fill: none;
}
.wf-fade-enter-active,
.wf-fade-leave-active {
    transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
}
.wf-fade-enter-from {
    opacity: 0;
    transform: translateY(10px);
}
.wf-fade-leave-to {
    opacity: 0;
    transform: translateY(10px);
}

/* ── Map section ─────────────────────────────────────────────── */
.wf-map-search-row {
    display: flex;
    gap: 8px;
}
.wf-map-search-row .wf-control {
    flex: 1;
    min-width: 0;
}
.wf-btn-map-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0 14px;
    height: 40px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    font-family: inherit;
    white-space: nowrap;
    transition: all 0.15s;
    flex-shrink: 0;
}
.wf-btn-map-action svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    fill: none;
    flex-shrink: 0;
}
.wf-btn-map-action.pri {
    background: linear-gradient(135deg, #29265f 0%, #3e3c6f 100%);
    color: #fff;
}
.wf-btn-map-action.pri:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.wf-btn-map-action.outline {
    background: #fff;
    color: #29265f;
    border: 1.5px solid #e5e7eb;
}
.wf-btn-map-action.outline:hover:not(:disabled) {
    border-color: rgba(41, 38, 95, 0.4);
    background: #fafafe;
}
.wf-btn-map-action.outline:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.wf-map-quick-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 16px;
}
.wf-map-wrapper {
    position: relative;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 16px;
    border: 1.5px solid #e5e7eb;
    min-height: 340px;
    background: #f8f9fc;
}
.wf-leaflet-map {
    width: 100%;
    height: 340px;
    display: block;
    position: relative;
    z-index: 0;
}
.wf-map-skeleton {
    width: 100%;
    height: 340px;
    background: linear-gradient(135deg, #f0f0f7 0%, #e8e8f1 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    color: #9ca3af;
    font-size: 13px;
    font-weight: 500;
}
.wf-map-skeleton-icon {
    width: 32px;
    height: 32px;
    stroke: #c4c4d8;
    fill: none;
    stroke-width: 1.5;
}
.wf-map-loading-overlay {
    position: absolute;
    inset: 0;
    background: rgba(255, 255, 255, 0.75);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    border-radius: 14px;
}
.wf-map-spinner {
    width: 28px;
    height: 28px;
    border: 3px solid #e5e7eb;
    border-top-color: #29265f;
    border-radius: 50%;
    animation: wf-spin 0.65s linear infinite;
}
@keyframes wf-spin {
    to {
        transform: rotate(360deg);
    }
}

/* ── RTL overrides ───────────────────────────────────────────────
   text-align: start/end alone can be overridden by Bootstrap's
   body { text-align: left }. These [dir='rtl'] physical rules
   have higher specificity and are guaranteed to win.
   ─────────────────────────────────────────────────────────────── */
[dir='rtl'] .wf-label,
[dir='rtl'] .wf-section-title,
[dir='rtl'] .wf-section-sub,
[dir='rtl'] .wf-toggle-lbl,
[dir='rtl'] .wf-field-error,
[dir='rtl'] .wf-sum-lbl,
[dir='rtl'] .wf-sum-val {
    text-align: right;
}
[dir='rtl'] .wf-label {
    letter-spacing: 0;
}
[dir='rtl'] .wf-toggle-lbl {
    letter-spacing: 0;
}

/* ── Page loading / not-found ────────────────────────────────── */
.wf-page-loading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 60px 20px;
    justify-content: center;
    color: #6b7280;
    font-size: 14px;
}
.wf-page-spinner {
    width: 24px;
    height: 24px;
    border: 3px solid #e5e7eb;
    border-top-color: #29265f;
    border-radius: 50%;
    animation: wf-spin 0.7s linear infinite;
}
.wf-not-found {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
    padding: 60px 20px;
    color: #6b7280;
    text-align: center;
}
</style>
