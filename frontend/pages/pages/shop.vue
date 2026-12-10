<template>
    <main class="page">
        <div class="container-index">
            <h1 class="page__title">{{ $t('shop') }}</h1>
            <p class="page__sub">{{ $t('heroSub') }}</p>

            <!-- Polymer Prices Ticker -->
            <div
                v-if="
                    polymerCategoryId &&
                        selectedCategory === String(polymerCategoryId)
                "
                class="polymer-ticker-container"
            >
                <div class="polymer-ticker-wrapper">
                    <div class="polymer-ticker-label">POLYMER PRICES</div>
                    <div class="polymer-ticker" id="polymerTicker">
                        <div class="loading">Loading polymer prices...</div>
                    </div>
                </div>
            </div>

            <div
                v-if="
                    polymerCategoryId &&
                        selectedCategory === String(polymerCategoryId)
                "
                style="height:18px"
            ></div>

            <div class="row">
                <aside class="sidebar">
                    <div class="card">
                        <div class="card__pad">
                            <div class="section-title">{{ $t('filters') }}</div>

                            <div class="field">
                                <label>{{ $t('search') }}</label>
                                <input
                                    class="input"
                                    v-model="searchQuery"
                                    @input="updateSearch"
                                    :placeholder="$t('searchPlaceholder')"
                                />
                            </div>

                            <div class="field">
                                <label>{{ $t('category') }}</label>
                                <select
                                    class="select"
                                    v-model="selectedCategory"
                                    @change="updateFilters"
                                >
                                    <option value="">{{
                                        $i18n.locale === 'ar' ? 'الكل' : 'All'
                                    }}</option>
                                    <option
                                        v-for="catOption in flattenedCategories"
                                        :key="catOption.id"
                                        :value="catOption.id"
                                    >
                                        {{ catOption.label }}
                                    </option>
                                </select>
                            </div>

                            <div class="field">
                                <label>{{ $t('vendor') }}</label>
                                <select
                                    class="select"
                                    v-model="selectedVendor"
                                    @change="updateFilters"
                                >
                                    <option value="">{{
                                        $i18n.locale === 'ar' ? 'الكل' : 'All'
                                    }}</option>
                                    <option
                                        v-for="vendor in availableVendors"
                                        :key="vendor.id"
                                        :value="vendor.id"
                                    >
                                        {{ vendor.name }}
                                    </option>
                                </select>
                            </div>

                            <!-- <div class="field" style="margin-top:18px;">
                               
                                <div style="margin-bottom: 12px;  font-size: 13px; color: var(--sub);">
                                    Price Range: <CurrencySymbol /> {{ priceFrom }} — <CurrencySymbol /> {{ priceTo }}
                                </div>
                                <div id="priceSlider" style="margin: 0;"></div>
                            </div> -->

                            <div style="display:flex;gap:10px;">
                                <button
                                    class="btn btn--ghost btn--block"
                                    @click="clearFilters"
                                >
                                    {{ $t('clear') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </aside>

                <section class="col">
                    <div class="card">
                        <div
                            class="card__pad"
                            style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center;"
                        >
                            <div style="font-weight:900">
                                {{ totalCount }} {{ $t('results') }}
                            </div>
                            <div
                                style="display:flex;gap:10px;align-items:center;color:var(--sub);font-size:13px;"
                            >
                                {{ $t('sort') }}:
                                <select
                                    class="select"
                                    style="height:36px;background:#fff;max-width:200px;"
                                    v-model="orderBy"
                                    @change="updateFilters"
                                >
                                    <option value="default">{{
                                        $t('shortestDistance')
                                    }}</option>
                                    <option value="latest">{{
                                        $t('latest')
                                    }}</option>
                                    <!-- <option value="price_asc">{{ $t('priceLow') }}</option>
                                    <option value="price_desc">{{ $t('priceHigh') }}</option> -->
                                    <option value="availability_asc">{{
                                        $t('fastestAvailability')
                                    }}</option>
                                    <option value="radius_asc">{{
                                        $t('withinRadiusFirst')
                                    }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div style="height:12px"></div>

                    <div
                        v-if="loaded && products.length"
                        class="grid grid--products"
                    >
                        <silky-product-card
                            v-for="product in products"
                            :key="product.id"
                            :product="product"
                            :categories="categories"
                            :vendors="availableVendors"
                        />
                    </div>

                    <div v-else-if="loaded && !products.length" class="card">
                        <div class="empty">
                            <div class="empty__icon">∅</div>
                            <div
                                style="font-weight:900;color:var(--text);margin-bottom:6px;"
                            >
                                {{ $t('emptyTitle') }}
                            </div>
                            <div>{{ $t('emptyHint') }}</div>
                        </div>
                    </div>

                    <div
                        v-else
                        style="display:flex;justify-content:center;align-items:center;min-height:400px;"
                    >
                        <div
                            class="spinner-border"
                            role="status"
                            style="width:3rem;height:3rem;"
                        >
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>

                    <div v-if="totalCount > perPage" style="margin-top:24px;">
                        <pagination
                            :per-page="perPage"
                            :total="totalCount"
                        ></pagination>
                    </div>
                </section>
            </div>
        </div>
    </main>
</template>
<script>
import { mapGetters, mapActions } from 'vuex';
import SilkyProductCard from '~/components/silky/ProductCard';
import Pagination from '~/components/elements/Pagination';

import Repository, {
    baseUrl,
    publicApiUrl
} from '~/repositories/repository.js';
import { scrollToPageContent } from '~/utilities/common';
import polymerPrices from '~/ploymer-prices-scroll/ploymer-prices.json';
import noUiSlider from 'nouislider';
import 'nouislider/distribute/nouislider.css';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    components: {
        SilkyProductCard,
        Pagination,
        CurrencySymbol
    },
    data: function() {
        return {
            products: [],
            perPage: 15,
            totalCount: 0,
            orderBy: 'default',
            loaded: false,
            searchQuery: this.$route.query.keyword || '',
            selectedCategory: this.$route.query.category_id || '',
            selectedVendor:
                this.$route.query.company_id || this.$route.query.vendor || '',
            availableVendors: [],
            searchTimeout: null,
            polymerData: [],
            polymerCategoryId: null
            // priceFrom: parseInt(this.$route.query.price_from) || 0,
            // priceTo: parseInt(this.$route.query.price_to) || 1000
        };
    },
    computed: {
        ...mapGetters('demo', ['currentDemo']),
        ...mapGetters('categories', ['categories']),
        flattenedCategories() {
            const flattened = [];
            this.categories.forEach(cat => {
                flattened.push({
                    id: cat.id,
                    label: cat.name
                });
                if (cat.children && cat.children.length) {
                    cat.children.forEach(subcat => {
                        flattened.push({
                            id: subcat.id,
                            label: `  ➤ ${subcat.name}`
                        });
                    });
                }
            });
            return flattened;
        }
    },
    watch: {
        $route: function() {
            // Sync local state with route query params
            this.searchQuery = this.$route.query.keyword || '';
            this.selectedCategory = this.$route.query.category_id || '';
            this.selectedVendor =
                this.$route.query.company_id || this.$route.query.vendor || '';
            this.getProducts(true);
        },
        selectedCategory: function() {
            // Display polymer ticker when polymer category is selected
            if (
                this.polymerCategoryId &&
                this.selectedCategory === String(this.polymerCategoryId)
            ) {
                this.$nextTick(() => {
                    this.displayPolymerTicker(this.polymerData);
                });
            }
        }
    },
    created: function() {
        // Wait for geolocation to be fetched before loading products
        this.$store
            .dispatch('geolocation/fetchUserLocation')
            .then(() => {
                this.getProducts();
                this.getVendors();
            })
            .catch(() => {
                // Even if geolocation fails, proceed with loading products
                this.getProducts();
                this.getVendors();
            });
        // Fetch categories from store
        this.fetchCategories().then(() => {
            // Find the Polymer category ID
            const polymerCategory = this.categories.find(
                cat => cat.name?.toLowerCase() === 'polymer'
            );
            this.polymerCategoryId = polymerCategory?.id || null;
            console.log('Polymer category ID:', this.polymerCategoryId);
        });
        this.polymerData = polymerPrices.polymers;
    },
    mounted() {
        this.$nextTick(() => {
            this.displayPolymerTicker(this.polymerData);
            this.initializePriceSlider();
        });
    },
    methods: {
        ...mapActions('categories', ['fetchCategories']),

        initializePriceSlider() {
            const slider = document.getElementById('priceSlider');
            if (!slider) {
                console.warn('Price slider element not found');
                return;
            }

            // Destroy existing slider instance if it exists
            if (slider.noUiSlider) {
                slider.noUiSlider.destroy();
            }

            try {
                noUiSlider.create(slider, {
                    start: [this.priceFrom, this.priceTo],
                    connect: true,
                    range: {
                        min: 0,
                        max: 1000
                    },
                    step: 1,
                    tooltips: false
                });

                // Update values dynamically as user drags the slider
                slider.noUiSlider.on('update', values => {
                    this.priceFrom = parseInt(values[0]);
                    this.priceTo = parseInt(values[1]);
                });

                // Update filters only when user releases the slider
                slider.noUiSlider.on('change', values => {
                    this.updateFilters();
                });

                console.log('Price slider initialized successfully');
            } catch (error) {
                console.error('Error initializing price slider:', error);
            }
        },

        displayPolymerTicker(polymers) {
            const ticker = document.getElementById('polymerTicker');
            if (!ticker) {
                console.warn('Polymer ticker element not found');
                return;
            }

            // Create duplicate list for seamless scrolling
            const allItems = [...polymers, ...polymers];

            ticker.innerHTML = allItems
                .map(
                    polymer => `
                <div class="polymer-ticker-item">
                    <div class="polymer-info">
                        <span class="polymer-type">${polymer.type}</span>
                        <span class="polymer-price">${polymer.price_per_ton.toFixed(
                            2
                        )} ${polymer.unit} / Tons</span>
                        <span class="polymer-date">${this.formatDate(
                            polymer.price_date
                        )}</span>
                    </div>
                </div>
            `
                )
                .join('');
        },

        formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
        },

        getProducts: async function(samePage = false) {
            this.perPage = 15;
            this.loaded = false;
            // Build params to send to API according to documentation
            const params = {};

            // Add page parameter from route query
            params.page = this.$route.query.page
                ? parseInt(this.$route.query.page)
                : 1;

            // Filter by category_id or sub_category_id
            if (this.selectedCategory) {
                const isSubcategory = this.isSubcategory(this.selectedCategory);
                if (isSubcategory) {
                    params.sub_category_id = this.selectedCategory;
                    console.log(
                        'Filtering by sub_category_id:',
                        this.selectedCategory
                    );
                } else {
                    params.category_id = this.selectedCategory;
                    console.log(
                        'Filtering by category_id:',
                        this.selectedCategory
                    );
                }
            }

            // Search by keyword (name / SKU / barcode)
            if (this.searchQuery) {
                params.keyword = this.searchQuery;
            }

            // Filter by company (single or multiple)
            // Handle both vendor and company_id query parameters
            if (this.selectedVendor) {
                // Validate that the vendor ID is a valid number
                const vendorId = parseInt(this.selectedVendor);
                if (!isNaN(vendorId) && vendorId > 0) {
                    params['company_id[]'] = this.selectedVendor;
                } else {
                    console.warn('Invalid vendor ID:', this.selectedVendor);
                    // Clear invalid vendor selection
                    this.selectedVendor = '';
                }
            }

            // Filter by price range
            // if (this.priceFrom) {
            //     params.price_from = this.priceFrom;
            // }
            // if (this.priceTo) {
            //     params.price_to = this.priceTo;
            // }

            // Add user's current location coordinates - sent as public data regardless of auth status
            const latitude = this.$store.state.geolocation.latitude;
            const longitude = this.$store.state.geolocation.longitude;

            console.log('Current coordinates in state:', {
                latitude,
                longitude
            });

            if (latitude !== null && latitude !== undefined) {
                params.current_lat = latitude;
            }
            if (longitude !== null && longitude !== undefined) {
                params.current_lng = longitude;
            }

            console.log('API params being sent:', params);

            await Repository.get(`${publicApiUrl}/api/marketplace/products`, {
                params: params
            })
                .then(response => {
                    console.log('Raw API response:', response.data);
                    console.log('Products data:', response.data.data.products);

                    this.products =
                        response.data.data.products.data ||
                        response.data.data.products ||
                        [];
                    this.totalCount =
                        response.data.data.products.meta?.total ||
                        response.data.data.products.total ||
                        response.data.data.total ||
                        this.products.length;
                    this.perPage =
                        response.data.data.products.meta?.per_page ||
                        response.data.data.products.per_page ||
                        response.data.data.per_page ||
                        15;

                    console.log(
                        'Products received from API:',
                        this.products.length
                    );
                    console.log('Total count:', this.totalCount);
                    console.log('Per page:', this.perPage);
                    console.log('API params sent:', params);

                    this.loaded = true;
                    if (samePage) {
                        try {
                            scrollToPageContent();
                        } catch (e) {
                            console.warn('Scroll error:', e);
                        }
                    }
                })
                .catch(error => {
                    console.error('Error fetching products:', error);
                    console.error('Error response:', error.response?.data);

                    this.products = [];
                    this.totalCount = 0;
                    this.loaded = true;

                    // Show user-friendly error message
                    if (error.response?.status === 500) {
                        console.error(
                            'Server error fetching products. The selected category may have data integrity issues.'
                        );
                    } else if (error.response?.status === 401) {
                        console.error(
                            'Authentication required to fetch products'
                        );
                    }

                    return { error: JSON.stringify(error) };
                });
        },
        isSubcategory: function(categoryId) {
            // Check if the selected category is a subcategory
            for (const category of this.categories) {
                if (category.children && category.children.length) {
                    for (const subcat of category.children) {
                        if (subcat.id === parseInt(categoryId)) {
                            return true;
                        }
                    }
                }
            }
            return false;
        },
        getVendors: async function() {
            await Repository.get(`${publicApiUrl}/api/marketplace/vendors`)
                .then(response => {
                    console.log('Vendors response:', response.data);
                    this.availableVendors =
                        response.data.data?.vendors?.data ||
                        response.data.data?.vendors ||
                        response.data.vendors ||
                        [];
                })
                .catch(error => {
                    console.error(
                        'Error loading vendors:',
                        error.response?.data || error.message
                    );
                    this.availableVendors = [];
                });
        },
        updateSearch: function() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.updateFilters();
            }, 500);
        },
        updateFilters: function() {
            const query = {
                ...this.$route.query,
                keyword: this.searchQuery || undefined,
                category_id: this.selectedCategory || undefined,
                company_id: this.selectedVendor || undefined
                // price_from: this.priceFrom || undefined,
                // price_to: this.priceTo || undefined
            };

            // Remove vendor parameter if company_id is present (to avoid duplication)
            if (query.company_id) {
                delete query.vendor;
            }

            Object.keys(query).forEach(key => {
                if (query[key] === undefined || query[key] === '') {
                    delete query[key];
                }
            });

            this.$router.push({ query });
        },
        clearFilters: function() {
            this.searchQuery = '';
            this.selectedCategory = '';
            this.selectedVendor = '';
            this.priceFrom = 0;
            this.priceTo = 1000;
            this.$router.push({ query: {} });
        }
    }
};
</script>

<style scoped>
.page {
    padding: 16px 0 48px;

    @media (min-width: 480px) {
        padding: 20px 0 60px;
    }

    @media (min-width: 768px) {
        padding: 24px 0 72px;
    }
}

.page__title {
    font-size: 24px;
    /* font-weight: 700; */
    margin: 0 0 8px 0;

    @media (min-width: 480px) {
        font-size: 28px;
        margin: 0 0 10px 0;
    }

    @media (min-width: 768px) {
        font-size: 28px;
        margin: 0 0 12px 0;
    }
}

.page__sub {
    font-size: 13px;
    color: var(--sub, #666);
    margin: 0 0 24px 0;

    @media (min-width: 480px) {
        font-size: 14px;
        margin: 0 0 28px 0;
    }

    @media (min-width: 768px) {
        font-size: 14px;
        margin: 0 0 18px 0;
    }
}

.row {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;

    @media (min-width: 768px) {
        grid-template-columns: 300px 1fr;
        gap: 30px;
    }

    @media (min-width: 992px) {
        grid-template-columns: 300px 1fr;
        gap: 35px;
    }

    @media (min-width: 1200px) {
        grid-template-columns: 300px 1fr;
        gap: 45px;
    }
}

.sidebar {
    order: 2;
    grid-column: 1;

    @media (min-width: 768px) {
        order: unset;
    }
}

.col {
    order: 1;
    grid-column: 1;

    @media (min-width: 768px) {
        order: unset;
        grid-column: 2;
    }
}

.card {
    background: white;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
}

.card__pad {
    padding: 12px 16px;

    @media (min-width: 480px) {
        padding: 14px 18px;
    }

    @media (min-width: 768px) {
        padding: 16px 20px;
    }

    @media (min-width: 992px) {
        padding: 18px;
    }
}

.grid--products {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 10px;

    @media (min-width: 380px) {
        grid-template-columns: repeat(2, 1fr);
        gap: 4px;
    }

    @media (min-width: 480px) {
        grid-template-columns: repeat(3, 1fr);
        gap: 5px;
    }

    @media (min-width: 640px) {
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
    }

    @media (min-width: 768px) {
        grid-template-columns: repeat(2, 1fr);
        gap: 7px;
    }

    @media (min-width: 992px) {
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }

    @media (min-width: 1200px) {
        grid-template-columns: repeat(3, 1fr);
        /* gap: 24px; */
    }

    @media (min-width: 1600px) {
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }
}

.section-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--text, #333);
    margin: 0 0 10px 0;

    @media (min-width: 768px) {
        font-size: 16px;
        margin: 0 0 10px 0;
    }
}

/* RTL Support */
[dir='rtl'] .section-title {
    direction: rtl;
    text-align: right;
}

.field {
    margin-bottom: 12px;

    @media (min-width: 768px) {
        margin-bottom: 16px;
    }
}

[dir='rtl'] .field label {
    direction: rtl;
    text-align: right;
}

.field label {
    display: block;
    font-size: 12px;
    /* font-weight: 600; */
    color: var(--sub);
    margin-bottom: 6px;

    @media (min-width: 768px) {
        font-size: 13px;
        margin-bottom: 8px;
    }
}

.input,
.select {
    width: 100%;
    font-size: 12px;
    padding: 8px 10px;
    border: 1px solid #e5e7eb;
    border-radius: 12px;

    @media (min-width: 768px) {
        font-size: 13px;
        /* padding: 10px 12px; */
    }
}

/* Polymer Ticker Styles */
.polymer-ticker-container {
    margin-bottom: 24px;
    background: #2c3e50;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);

    @media (min-width: 480px) {
        margin-bottom: 28px;
    }

    @media (min-width: 768px) {
        margin-bottom: 32px;
    }
}

.polymer-ticker-wrapper {
    padding: 15px 0;
    position: relative;
    overflow: hidden;
}

.polymer-ticker-label {
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    background: #e74c3c;
    color: white;
    padding: 0 25px;
    display: flex;
    align-items: center;
    font-weight: bold;
    font-size: 1rem;
    z-index: 10;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.polymer-ticker-wrapper::after {
    content: '';
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
    width: 50px;
    background: linear-gradient(to right, transparent, #2c3e50);
    z-index: 10;
}

.polymer-ticker {
    display: flex;
    animation: polymer-ticker 40s linear infinite;
    padding-left: 140px;
}

.polymer-ticker:hover {
    animation-play-state: paused;
}

@keyframes polymer-ticker {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

.polymer-ticker-item {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    padding: 0 30px;
    border-right: 1px solid rgba(255, 255, 255, 0.1);
    white-space: nowrap;
}

.polymer-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.polymer-type {
    color: #3498db;
    font-weight: bold;
    font-size: 1rem;
}

.polymer-price {
    color: #2ecc71;
    font-size: 1rem;
    font-weight: 600;
}

.polymer-date {
    color: #95a5a6;
    font-size: 0.9rem;
}

.polymer-ticker-item:nth-child(odd) .polymer-type {
    color: #e74c3c;
}

.polymer-ticker-item:nth-child(4n) .polymer-type {
    color: #9b59b6;
}

.polymer-ticker-item:nth-child(5n) .polymer-type {
    color: #f39c12;
}

/* noUiSlider styling */
:deep(.noUi-target) {
    background: #fafafa;
    border-radius: 4px;
    border: 1px solid #e5e7eb;
    box-shadow: none;
    height: 6px;
}

:deep(.noUi-handle) {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #29265f;
    border: 2px solid white;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    cursor: pointer;
    right: -9px;
    top: -6px;
}

:deep(.noUi-handle:hover) {
    background: #29265f;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

:deep(.noUi-connect) {
    background: #29265f;
}

:deep(.noUi-draggable) {
    cursor: grab;
}

:deep(.noUi-draggable:active) {
    cursor: grabbing;
}

@media (max-width: 767px) {
    .container {
        padding: 0 12px;
    }

    .sidebar .card {
        position: relative;
    }
}
</style>
