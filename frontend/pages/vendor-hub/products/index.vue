<template>
    <div>
        <!-- Animated gradient accent bar -->
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Page header -->
        <div class="vh-ph vh-a1">
            <div>
                <div class="vh-ph-title">{{ $t('hub.products') }}</div>
                <div class="vh-ph-sub">{{ $t('hub.productsSub') }}</div>
            </div>
            <div class="vh-ph-actions">
                <button
                    class="vh-btn ghost"
                    type="button"
                    :disabled="importing"
                    @click="triggerImport"
                >
                    <svg
                        v-if="!importing"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="1.8"
                    >
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                        <polyline points="7 15 12 10 17 15" />
                        <line x1="12" y1="10" x2="12" y2="22" />
                    </svg>
                    <span v-if="importing">⏳</span>
                    {{ importing ? $t('hub.importing') : $t('hub.import') }}
                    <input
                        ref="importInput"
                        type="file"
                        accept=".csv,.xlsx,.xls"
                        style="display:none"
                        @change="handleImport"
                    />
                </button>
                <button class="vh-btn ghost" type="button">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    {{ $t('hub.export') }}
                </button>
                <nuxt-link
                    :to="localePath('/vendor-hub/products/new')"
                    class="vh-btn pri"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    {{ $t('hub.new') }}
                </nuxt-link>
            </div>
        </div>

        <!-- Products table card -->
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
                            :placeholder="$t('hub.searchRecords')"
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
                        {{ filteredProducts.length }}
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
                <p>{{ $t('hub.loadingProducts') }}</p>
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
                v-else-if="!filteredProducts || filteredProducts.length === 0"
                class="vh-empty"
            >
                <div class="vh-empty-icon">📦</div>
                <p>
                    {{
                        searchQuery || statusFilter !== 'all'
                            ? $t('hub.noFilterResults')
                            : $t('hub.noProducts')
                    }}
                </p>
            </div>

            <!-- Table -->
            <div v-else class="vh-tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>{{ $t('hub.doc') }}</th>
                            <th>{{ $t('hub.category') }}</th>
                            <th>{{ $t('hub.price') }}</th>
                            <th>{{ $t('hub.stock') }}</th>
                            <th>{{ $t('hub.status') }}</th>
                            <th>{{ $t('hub.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="product in paginatedProducts"
                            :key="product.id || product.sku"
                        >
                            <!-- Product name + SKU -->
                            <td>
                                <div class="vh-pc">
                                    <!-- Product image or initials -->
                                    <div
                                        v-if="
                                            (product.images &&
                                                product.images.length) ||
                                                product.img
                                        "
                                        class="vh-pic vh-pic-img"
                                        :style="{
                                            backgroundImage: `url(${(product.images &&
                                                product.images[0]) ||
                                                product.img})`
                                        }"
                                    ></div>
                                    <div v-else class="vh-pic vh-pic-initials">
                                        {{ getInitials(product.name) }}
                                    </div>
                                    <div>
                                        <nuxt-link
                                            :to="
                                                `/vendor-hub/products/view/${product.id}`
                                            "
                                            class="vh-pnm vh-pnm-link"
                                        >
                                            {{
                                                getProductName(product) ||
                                                    'Untitled'
                                            }}
                                        </nuxt-link>
                                        <div class="vh-psk">
                                            {{ product.sku || 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <!-- Category -->
                            <td>
                                {{
                                    product.marketplace_category_name ||
                                        product.category_name ||
                                        'N/A'
                                }}
                            </td>
                            <!-- Price -->
                            <td class="vh-mono">
                                <CurrencySymbol />{{
                                    formatMoney(product.sale_price || 0)
                                }}
                            </td>
                            <!-- Stock -->
                            <td class="vh-mono">
                                {{
                                    (
                                        product.inventory?.opening_stock || 0
                                    ).toLocaleString()
                                }}
                            </td>
                            <!-- Status badge -->
                            <td>
                                <span
                                    class="vh-tg"
                                    :class="product.enabled ? 'up' : 'neu'"
                                >
                                    {{
                                        product.enabled
                                            ? $t('hub.active')
                                            : $t('hub.inactive')
                                    }}
                                </span>
                            </td>
                            <!-- Actions -->
                            <td>
                                <div class="vh-row-actions">
                                    <nuxt-link
                                        class="vh-icon-btn"
                                        :to="
                                            localePath(
                                                `/vendor-hub/products/view/${product.id}`
                                            )
                                        "
                                        :aria-label="$t('hub.view')"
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
                                        class="vh-icon-btn"
                                        :to="
                                            localePath(
                                                `/vendor-hub/products/${product.id}`
                                            )
                                        "
                                        :aria-label="$t('hub.edit')"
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
                                        class="vh-icon-btn vh-icon-btn-danger"
                                        type="button"
                                        :aria-label="$t('hub.delete')"
                                        @click="confirmDelete(product)"
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.8"
                                        >
                                            <polyline points="3 6 5 6 21 6" />
                                            <path
                                                d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"
                                            />
                                            <line
                                                x1="10"
                                                y1="11"
                                                x2="10"
                                                y2="17"
                                            />
                                            <line
                                                x1="14"
                                                y1="11"
                                                x2="14"
                                                y2="17"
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
                        Math.min(currentPage * perPage, filteredProducts.length)
                    }}
                    {{ $t('hub.of') }} {{ filteredProducts.length }}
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
        <transition name="pd-fade">
            <div
                v-if="showDeleteModal"
                class="pd-overlay"
                @click.self="showDeleteModal = false"
            >
                <div class="pd-modal">
                    <div class="pd-modal-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5">
                            <polyline points="3 6 5 6 21 6" />
                            <path
                                d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"
                            />
                            <line x1="10" y1="11" x2="10" y2="17" />
                            <line x1="14" y1="11" x2="14" y2="17" />
                        </svg>
                    </div>
                    <h3 class="pd-modal-title">
                        {{ $t('hub.confirmDeleteTitle') || 'Delete Product' }}
                    </h3>
                    <p class="pd-modal-sub">
                        {{
                            $t('hub.confirmDeleteSub') ||
                                'Are you sure you want to delete this product? This action cannot be undone.'
                        }}
                    </p>
                    <div class="pd-modal-name">
                        {{ deleteTarget ? deleteTarget.name : '' }}
                    </div>
                    <div class="pd-modal-actions">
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
                                    : $t('hub.confirmDeleteBtn') ||
                                      'Delete Product'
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
    name: 'VendorHubProducts',
    layout: 'vendor-hub',
    components: { CurrencySymbol },
    head() {
        return { title: this.$t('hub.products') + ' — Vendor Hub' };
    },
    data() {
        return {
            searchQuery: '',
            statusFilter: 'all',
            currentPage: 1,
            perPage: 12,
            showDeleteModal: false,
            deleting: false,
            deleteTarget: null,
            importing: false
        };
    },
    computed: {
        ...mapGetters('home', ['getProfile']),
        ...mapGetters('vendorProducts', [
            'getProductsList',
            'isLoading',
            'getError'
        ]),

        vendorId() {
            return this.getProfile?.company?.id || null;
        },

        companyId() {
            return this.getProfile?.company?.id || null;
        },

        /**
         * Filter products based on search query and status
         * Performs client-side filtering for better UX
         */
        filteredProducts() {
            const q = this.searchQuery.trim().toLowerCase();
            const products = this.getProductsList;

            // Safety check: ensure products is an array
            if (!Array.isArray(products)) {
                console.warn('⚠️ getProductsList is not an array:', products);
                return [];
            }

            return products
                .filter(p => {
                    // Search in name, SKU, and category
                    const matchSearch =
                        !q ||
                        [
                            p.name,
                            p.name_ar,
                            p.sku,
                            p.marketplace_category_name,
                            p.category_name
                        ]
                            .filter(Boolean)
                            .join(' ')
                            .toLowerCase()
                            .includes(q);

                    // Filter by status (enabled field is boolean)
                    const matchStatus =
                        this.statusFilter === 'all' ||
                        (this.statusFilter === 'active' &&
                            p.enabled === true) ||
                        (this.statusFilter === 'inactive' &&
                            p.enabled === false);

                    return matchSearch && matchStatus;
                })
                .sort((a, b) => (b.id || 0) - (a.id || 0));
        },

        paginatedProducts() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filteredProducts.slice(start, start + this.perPage);
        },

        totalPages() {
            return Math.max(
                1,
                Math.ceil(this.filteredProducts.length / this.perPage)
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
        // Fetch products when component is mounted
        console.log('🎯 Products page mounted, vendorId:', this.vendorId);
        console.log('📦 Profile data:', this.getProfile);

        // Wait a bit for profile to load if vendorId is not available yet
        if (!this.vendorId) {
            console.log('⏳ Waiting for profile to load...');
            setTimeout(() => {
                console.log('🔄 Retry after delay, vendorId:', this.vendorId);
                this.loadProducts();
            }, 500);
        } else {
            this.loadProducts();
        }
    },
    watch: {
        searchQuery() {
            this.currentPage = 1;
        },
        statusFilter() {
            this.currentPage = 1;
        },
        // Watch vendorId and load products when it becomes available
        vendorId(newVal, oldVal) {
            console.log('👀 vendorId changed:', { oldVal, newVal });
            if (newVal && !oldVal) {
                console.log('✅ VendorId now available, loading products');
                this.loadProducts();
            }
        }
    },
    methods: {
        /**
         * Load vendor products from API
         */
        async loadProducts() {
            console.log('🔄 loadProducts() called');
            console.log('📊 vendorId:', this.vendorId);
            console.log('👤 Profile:', this.getProfile);

            if (!this.vendorId) {
                console.warn(
                    '⚠️ No vendor ID available, profile:',
                    this.getProfile
                );
                return;
            }

            try {
                console.log(
                    '📡 Dispatching vendorProducts/fetchProductsList...'
                );
                await this.$store.dispatch('vendorProducts/fetchProductsList', {
                    vendorId: this.vendorId,
                    page: 1,
                    perPage: 100 // Load all products for now
                });
                console.log('✅ Products loaded successfully');
            } catch (error) {
                console.error('❌ Failed to load products:', error);
                // Error is already stored in Vuex state
            }
        },

        /**
         * Format number as currency
         */
        formatMoney(v) {
            return Number(v).toLocaleString(undefined, {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2
            });
        },

        /**
         * Retry loading products
         */
        retryLoad() {
            this.loadProducts();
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

        /**
         * Get initials from product name (first and last letter)
         */
        getInitials(name) {
            if (!name || typeof name !== 'string') return '??';
            const cleaned = name.trim();
            if (cleaned.length === 0) return '??';
            if (cleaned.length === 1) return cleaned.toUpperCase();
            // First and last letter
            return (cleaned[0] + cleaned[cleaned.length - 1]).toUpperCase();
        },

        getProductName(product) {
            if (this.$i18n.locale === 'ar' && product.name_ar) {
                return product.name_ar;
            }
            return product.name || product.name_ar || '';
        },

        triggerImport() {
            if (!this.importing) this.$refs.importInput.click();
        },

        async handleImport(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Reset so the same file can be re-selected later
            event.target.value = '';

            this.importing = true;
            try {
                await this.$store.dispatch('vendorProducts/importProducts', {
                    vendorId: this.companyId,
                    file
                });

                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 3000
                });
                this.$vToastify.success(this.$t('hub.importSuccess'));

                // Refresh the list to show newly imported products
                await this.loadProducts();
            } catch (error) {
                console.error('❌ Import failed:', error);

                const message =
                    error.response?.data?.message ||
                    error.message ||
                    this.$t('hub.importError');

                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 5000
                });
                this.$vToastify.error(message);
            } finally {
                this.importing = false;
            }
        },

        confirmDelete(product) {
            this.deleteTarget = product;
            this.showDeleteModal = true;
        },

        async handleDelete() {
            if (!this.deleteTarget || !this.companyId) return;

            this.deleting = true;

            try {
                await this.$store.dispatch('vendorProducts/deleteProduct', {
                    vendorId: this.companyId,
                    itemId: this.deleteTarget.id
                });

                this.showDeleteModal = false;
                this.deleteTarget = null;

                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2000
                });
                this.$vToastify.success(
                    this.$t('hub.productDeletedSuccess') ||
                        'Product deleted successfully!'
                );

                // Refresh the products list
                await this.loadProducts();
            } catch (error) {
                console.error('❌ Failed to delete product:', error);

                const message =
                    error.response?.data?.message ||
                    error.message ||
                    'Failed to delete product';

                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(message);
            } finally {
                this.deleting = false;
            }
        }
    }
};
</script>

<style>
/* Products page extras (non-scoped, prefixed) */
.vh-ph-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.vh-mono {
    font-family: 'DM Mono', 'Courier New', monospace;
    font-weight: 700;
}

.vh-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    padding: 48px 0;
    color: var(--vh-text3);
}
.vh-empty-icon {
    font-size: 32px;
    line-height: 1;
}
.vh-empty p {
    font-size: 14px;
    color: var(--vh-text3);
}

/* Product image styles */
.vh-pic-img {
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-color: var(--vh-bg2);
}

.vh-pic-initials {
    background: linear-gradient(135deg, var(--vh-pri), var(--vh-pri-hover));
    color: white;
    font-weight: 600;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.vh-pnm-link {
    color: inherit;
    text-decoration: none;
    font-weight: 600;
    &:hover {
        color: var(--vh-pri);
        text-decoration: underline;
    }
}

.vh-icon-btn-danger:hover {
    color: var(--vh-red, #cf1020);
    background: var(--vh-red-bg, #fef2f2);
}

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

@media (prefers-reduced-motion: reduce) {
    .vh-a1,
    .vh-a2,
    .vh-a3,
    .vh-a4 {
        animation: none;
    }
    .vh-grad-bar {
        animation: none;
    }
}
</style>
