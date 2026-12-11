<template>
    <main class="page">
        <div v-if="isLoading" class="loader-container">
            <div class="loader-spinner"></div>
            <!-- <p class="loader-text">
                {{ $t('loadingRfqs') || 'Loading RFQs...' }}
            </p> -->
        </div>
        <div v-else class="ss-rfq-panel">
            <h1 class="page__title">{{ $t('rfqTitle') }}</h1>
            <p class="page__sub">{{ $t('rfqSub') }}</p>

            <div v-if="error" role="alert">{{ $t('workspace.rfqError') }} <button class="ss-secondary" @click="loadRFQs">{{ $t('workspace.retry') }}</button></div>
            <section v-else class="ss-kpis" :aria-label="$t('rfqTitle')">
                <div v-for="metric in metrics" :key="metric[0]" class="ss-kpi"><small>{{ $t('workspace.' + metric[0]) }}</small><strong>{{ metric[1] }}</strong></div>
            </section>
            <form class="ss-rfq-toolbar" @submit.prevent="applyFilters">
                <input type="search" v-model.trim="queryText" :aria-label="$t('workspace.search')" :placeholder="$t('workspace.search')" maxlength="100">
                <select v-model="statusFilter" :aria-label="$t('rfqStatus')" @change="applyFilters"><option value="">{{ $t('workspace.status') }}</option><option v-for="st in statuses" :key="st" :value="st">{{ statusLabel(st) }}</option></select>
                <button class="ss-secondary" type="submit">{{ $t('workspace.filter') }}</button>
                <nuxt-link class="ss-primary" :to="localePath('/pages/nexus')">{{ $t('workspace.newRfq') }}</nuxt-link>
            </form>
            <div v-if="!error" class="table-wrapper">
                <table class="rfq-table">
                    <thead>
                        <tr>
                            <th>{{ $t('rfqNo') }}</th>
                            <th>{{ $t('rfqVendor') }}</th>
                            <th>{{ $t('rfqStatus') }}</th>
                            <th>{{ $t('rfqLastUpdate') }}</th>
                            <th>{{ $t('rfqDueAt') || 'Due At' }}</th>
                            <th>{{ $t('rfqAction') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="!rfqs.length"><td colspan="6">{{ $t('workspace.noMatches') }}</td></tr>
                        <tr v-for="rfq in rfqs" :key="rfq.id">
                            <td class="rfq-number">
                                <strong>{{ rfq.number }}</strong>
                            </td>
                            <td>{{ rfq.vendorKey }}</td>
                            <td class="center">
                                <span
                                    :class="[
                                        'status-badge',
                                        rfq.status.toLowerCase()
                                    ]"
                                >
                                    {{ statusLabel(rfq.status.toLowerCase()) }}
                                </span>
                            </td>
                            <td class="center">{{ rfq.lastUpdate }}</td>
                            <td class="center">
                                <span
                                    v-if="rfq.dueAt"
                                    :class="{ 'text-expired': rfq.isExpired }"
                                >
                                    {{ formatDate(rfq.dueAt) }}
                                </span>
                                <span v-else class="text-muted">-</span>
                            </td>
                            <td class="center">
                                <button
                                    class="btn-link btn-primary"
                                    @click="openQuote(rfq.id, rfq.number)"
                                    :disabled="loadingQuoteId === rfq.id"
                                >
                                    <span v-if="loadingQuoteId !== rfq.id">{{
                                        $t('viewQuote')
                                    }}</span>
                                    <span
                                        v-else
                                        class="spinner-border spinner-border-sm"
                                        role="status"
                                        aria-hidden="true"
                                    ></span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="totalCount > perPage" style="margin-top: 24px;">
                <pagination :total="totalCount" :per-page="perPage" />
            </div>

            <!-- Quote Modal Component -->
            <quote-modal
                ref="quoteModal"
                :accepting-rfq-id="acceptingRfqId"
                @accept-quote="acceptRFQ"
            />
        </div>
    </main>
</template>

<script>
import { mapGetters } from 'vuex';
import QuoteModal from '~/components/silky/modals/QuoteModal.vue';
import Pagination from '~/components/elements/Pagination.vue';

export default {
    name: 'RFQPage',
    components: {
        QuoteModal,
        Pagination
    },
    data() {
        return {
            perPage: 12, rows: [], counts: {}, error:false, requestVersion:0,
            queryText: this.$route.query.search || '', statusFilter: this.$route.query.status || '',
            statuses: ['draft','sent','viewed','approved','refused','invoiced','expired'],
            totalCount: 0,
            loadingQuoteId: null,
            acceptingRfqId: null,
            isLoading: true
        };
    },
    computed: {
        ...mapGetters(['getRFQsList', 'getVendorsList', 'getRFQsMeta']),
        metrics() {
            return [['allRequests',this.totalCount], ...['draft','sent','approved','expired'].map(k => [k,Number(this.counts[k] || 0)])];
        },
        rfqs() {
            // Map API data to component format
            const mappedRFQs = this.rows.map(rfq => {
                // Find vendor by company_id
                const vendor = this.getVendorsList.find(
                    v => v.id === rfq.company_id
                );

                // Only override status to 'Expired' for draft RFQs past their due date
                const status = rfq.display_status || rfq.status || 'draft';
                const isExpired = status === 'expired';
                return {
                    id: rfq.id,
                    number: rfq.document_number,
                    vendorKey:
                        vendor?.name ||
                        rfq.vendor?.name ||
                        rfq.vendor_name ||
                        this.$t('unknownVendor'),
                    items: rfq.items?.length || rfq.item_count || 0,
                    status: status,
                    isExpired: isExpired,
                    lastUpdate: this.formatDate(
                        rfq.issued_at || rfq.created_at
                    ),
                    productId: rfq.product_id,
                    vendorId: rfq.vendor_id || rfq.company_id,
                    companyId: rfq.company_id,
                    createdAt: rfq.created_at,
                    updatedAt: rfq.updated_at,
                    dueAt: rfq.due_at
                };
            });

            // Sort by updated_at or created_at, latest first
            const sorted = mappedRFQs.sort((a, b) => {
                const dateA = new Date(a.updatedAt || a.createdAt);
                const dateB = new Date(b.updatedAt || b.createdAt);
                return dateB - dateA;
            });

            return sorted;
        }
    },
    watch: {
        $route() {
            this.queryText = this.$route.query.search || '';
            this.statusFilter = this.$route.query.status || '';
            this.loadRFQs();
        }
    },
    mounted() {
        this.loadRFQs();
    },
    methods: {
        statusLabel(status) {
            const key = 'workspace.' + status;
            return this.$te(key) ? this.$t(key) : status;
        },
        applyFilters() {
            const query = {};
            if (this.queryText) query.search = this.queryText;
            if (this.statusFilter) query.status = this.statusFilter;
            if (this.queryText === (this.$route.query.search || '') && this.statusFilter === (this.$route.query.status || '') && !this.$route.query.page) return;
            this.$router.push({ path:this.$route.path, query });
        },
        async loadRFQs() {
            const version = ++this.requestVersion;
            this.isLoading = true; this.error = false;
            try {
                const [result] = await Promise.all([
                    this.$store.dispatch('fetchBuyerRFQs',{ page:Number(this.$route.query.page) || 1, search:this.queryText, status:this.statusFilter }),
                    this.$store.dispatch('fetchVendorsList')
                ]);
                if (version !== this.requestVersion) return;
                this.rows = result.data; this.totalCount = result.meta.total; this.counts = result.counts;
            } catch (error) {
                if (version === this.requestVersion) { this.error = true; this.rows = []; this.totalCount = 0; }
            } finally {
                if (version === this.requestVersion) this.isLoading = false;
            }
        },
        formatDate(dateString) {
            if (!dateString || Number.isNaN(Date.parse(dateString))) return "·";
            const date = new Date(dateString);
            return new Intl.DateTimeFormat(
                this.$i18n.locale === 'ar' ? 'ar-SA' : 'en-US',
                {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                }
            ).format(date);
        },
        async openQuote(rfqId, rfqNumber) {
            try {
                this.loadingQuoteId = rfqId;
                await this.$store.dispatch('fetchRFQDetails', rfqId);
                this.$refs.quoteModal.openModal(rfqId, rfqNumber);
            } catch (error) {
                console.error('Error loading RFQ details:', error);
                this.$vToastify.error('Failed to load quote details');
            } finally {
                this.loadingQuoteId = null;
            }
        },
        async acceptRFQ(rfqId) {
            if (this.acceptingRfqId) return;

            try {
                this.acceptingRfqId = rfqId;

                // Accept the RFQ (backend adds items to cart automatically)
                const response = await this.$store.dispatch('acceptRFQ', rfqId);
                console.log('Accept RFQ Response:', response);

                // Check if response success is true
                if (response && response.success === true) {
                    this.$vToastify.success(
                        response.message ||
                            this.$t('rfqAcceptedSuccess') ||
                            'RFQ accepted successfully. Items added to cart.'
                    );

                    // Refresh cart data
                    await this.$store.dispatch('fetchCart');

                    // Small delay to ensure toast is visible before redirect
                    await new Promise(resolve => setTimeout(resolve, 500));

                    // Redirect to cart page
                    await this.$router.push(this.localePath('/pages/cart'));
                } else {
                    // Response success is false
                    this.$vToastify.error(
                        response?.message ||
                            response?.data?.message ||
                            this.$t('rfqAcceptError') ||
                            'Could not accept the RFQ. Please try again.'
                    );
                }
            } catch (error) {
                console.error('Error accepting RFQ:', error);
                // Handle API errors
                const errorMessage =
                    error?.response?.data?.message ||
                    this.$t('rfqAcceptError') ||
                    'An error occurred while accepting the RFQ. Please try again.';
                this.$vToastify.error(errorMessage);
            } finally {
                this.acceptingRfqId = null;
            }
        }
    }
};
</script>

<style scoped>
.page {
    padding: 24px 0 72px;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
}

.page__title {
    font-size: 32px;
    font-weight: 900;
    margin: 0 0 12px;
    color: #111827;
}

.page__sub {
    font-size: 14px;
    color: #6b7280;
    margin: 0 0 32px;
}

.table-wrapper {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    overflow: hidden;
}

.rfq-table {
    width: 100%;
    border-collapse: collapse;
}

.rfq-table thead {
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
}

.rfq-table th {
    padding: 16px;
    text-align: center;
    font-weight: 700;
    font-size: 13px;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.rfq-table td {
    text-align: center;
    padding: 16px;
    border-bottom: 1px solid #e5e7eb;
    font-size: 14px;
    color: #111827;
}

.rfq-table tbody tr:last-child td {
    border-bottom: none;
}

.rfq-table tbody tr:hover {
    background: #f9fafb;
}

.rfq-number {
    font-weight: 700;
    color: #29265f;
}

.center {
    text-align: center;
}

.text-expired {
    color: #991b1b;
    font-weight: 600;
}

.text-muted {
    color: #9ca3af;
}

.status-badge {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    text-align: center;
    min-width: 80px;
    text-transform: capitalize;
}

.status-badge.draft {
    background-color: #f3f4f6;
    color: #6b7280 !important;
}

.status-badge.send,
.status-badge.sent {
    background-color: #dbeafe;
    color: #1e40af !important;
}

.status-badge.approved {
    background-color: #d1fae5;
    color: #065f46 !important;
}

.status-badge.refused,
.status-badge.rejected {
    background-color: #fee2e2;
    color: #991b1b !important;
}

.status-badge.invoiced {
    background-color: #dcfce7;
    color: #166534 !important;
}

.status-badge.expired {
    background-color: #fee2e2;
    color: #991b1b !important;
}

.btn-link {
    background: none;
    border: none;
    color: #29265f;
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    padding: 6px 12px;
    border-radius: 8px;
    transition: all 0.2s;
    font-family: inherit;
}

.btn-link:hover {
    background: #eef2ff;
}

.btn-link.btn-primary {
    background: #29265f;
    color: #fff;
}

.btn-link.btn-success {
    background: #10b981;
    color: #fff;
}

.btn-link:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.spinner-border-sm {
    width: 14px;
    height: 14px;
    border-width: 2px;
}
.btn-link.btn-primary:hover {
    background: #29265f;
}

.btn-link.btn-success:hover {
    background: #059669;
}

/* Loader Styles */
.loader-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 400px;
    padding: 48px 16px;
}

.loader-spinner {
    width: 48px;
    height: 48px;
    border: 4px solid #e5e7eb;
    border-top-color: #29265f;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

.loader-text {
    margin-top: 16px;
    font-size: 14px;
    color: #6b7280;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
</style>
