<template>
    <main class="page">
        <div class="container-index">
            <div class="page__header">
                <h1 class="page__title">
                    {{ $t('usermenu.orders') || 'Orders' }}
                </h1>
                <p class="page__sub">
                    {{
                        $t('orders.subtitle') || 'Track and manage your orders'
                    }}
                </p>
            </div>

            <!-- Breadcrumb -->
            <!-- <div class="breadcrumb-nav">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <nuxt-link to="/pages/profile">{{
                            $t('usermenu.profile')
                        }}</nuxt-link>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ $t('usermenu.orders') }}
                    </li>
                </ol>
            </div> -->

            <!-- Empty State -->
            <div v-if="filteredOrdersList.length === 0" class="empty-state">
                <div class="empty-state__icon">
                    <svg
                        width="64"
                        height="64"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                    >
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path
                            d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"
                        ></path>
                    </svg>
                </div>
                <h2 class="empty-state__title">
                    {{ $t('orders.noOrders') || 'No orders yet' }}
                </h2>
                <p class="empty-state__sub">
                    {{
                        $t('orders.noOrdersSub') ||
                            "You haven't placed any orders yet."
                    }}
                </p>
                <nuxt-link to="/shop" class="btn btn--primary">
                    {{ $t('orders.continueShopping') || 'Continue Shopping' }}
                </nuxt-link>
            </div>

            <!-- Orders List -->
            <div v-else class="orders-grid">
                <nuxt-link
                    v-for="order in paginatedOrdersList"
                    :key="order.id"
                    class="order-card"
                    :to="'/pages/orders/' + order.id"
                >
                    <!-- Left Section: Order Info -->
                    <div class="order-card__header">
                        <div class="order-card__info">
                            <h3 class="order-card__number">
                                {{ order.document_number }}
                            </h3>
                            <p class="order-card__vendor">
                                {{ order.vendor_name || 'Vendor' }}
                            </p>
                        </div>
                    </div>

                    <!-- Middle Section: Order Details -->
                    <div class="order-card__body">
                        <div class="order-card__row">
                            <span class="order-card__label">{{
                                $t('orders.date') || 'Date'
                            }}</span>
                            <span class="order-card__value">{{
                                formatDate(order.created_at)
                            }}</span>
                        </div>
                        <div class="order-card__row">
                            <span class="order-card__label">{{
                                $t('orders.total') || 'Total'
                            }}</span>
                            <span class="order-card__value">
                                <currency-symbol />
                                {{ formatPrice(order.billing_total || '0.00') }}
                            </span>
                        </div>
                        <div class="order-card__row">
                            <span class="order-card__label">{{
                                $t('orders.status') || 'Status'
                            }}</span>
                            <span
                                :class="[
                                    'order-status-badge',
                                    `order-status-badge--${order.status}`
                                ]"
                            >
                                {{ formatStatus(order.status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Right Section: Arrow -->
                    <div class="order-card__footer">
                        <span class="order-card__arrow">→</span>
                    </div>
                </nuxt-link>
            </div>

            <!-- PAGINATION -->
            <div
                v-if="filteredOrdersList.length > 0 && totalPages > 1"
                class="pagination-wrapper"
            >
                <OrderPagination
                    :currentPage="currentPage"
                    :totalPages="totalPages"
                    @page-changed="changePage"
                />
            </div>
        </div>
    </main>
</template>

<script>
import { mapGetters, mapActions } from 'vuex';
import PageHeader from '~/components/elements/PageHeader.vue';
import OrderPagination from '~/components/elements/OrderPagination.vue';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'MarketplaceFrontEndProfile',
    components: {
        PageHeader,
        OrderPagination,
        CurrencySymbol
    },
    data() {
        return {
            currentPage: 1,
            perPage: 5
        };
    },
    computed: {
        ...mapGetters('orders', ['getFilteredOrdersList', 'getOrdersMeta']),
        filteredOrdersList() {
            return this.getFilteredOrdersList;
        },
        paginatedOrdersList() {
            const start = (this.currentPage - 1) * this.perPage;
            const end = start + this.perPage;
            return this.filteredOrdersList.slice(start, end);
        },
        totalPages() {
            return (
                Math.ceil(this.filteredOrdersList.length / this.perPage) || 1
            );
        }
    },
    created() {
        const pageFromURL = parseInt(this.$route.query.page) || 1;
        this.currentPage = pageFromURL;
        console.log(
            '🔍 Orders Page Created - Fetching orders for page:',
            pageFromURL
        );
        this.fetchOrdersList(pageFromURL);
    },
    watch: {
        '$route.query.page'(newPage) {
            const page = parseInt(newPage) || 1;
            if (page !== this.currentPage) {
                this.currentPage = page;
            }
        }
    },
    methods: {
        ...mapActions('orders', ['fetchOrdersList']),
        changePage(page) {
            console.log('📄 Changing page to:', page);
            this.currentPage = page;
            this.fetchOrdersList();

            if (page === 1) {
                this.$router.push('/pages/orders');
            } else {
                this.$router.push(`/pages/orders?page=${page}`);
            }
        },
        formatStatus(status) {
            const statusMap = {
                billed: this.$t('orders.billed') || 'Billed',
                pending: this.$t('orders.pending') || 'Pending',
                completed: this.$t('orders.completed') || 'Completed',
                cancelled: this.$t('orders.cancelled') || 'Cancelled'
            };
            return statusMap[status] || status;
        },
        formatDate(dateString) {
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
        formatPrice(price) {
            if (!price) return '0';
            // Check if price is a whole number
            const isWholeNumber = price % 1 === 0;
            // Format with thousands separator (,) and decimal separator (.)
            return price.toLocaleString('en-US', {
                minimumFractionDigits: isWholeNumber ? 0 : 2,
                maximumFractionDigits: isWholeNumber ? 0 : 2
            });
        }
    }
};
</script>

<style lang="scss" scoped>
.page {
    padding: 24px 0;
    min-height: calc(100vh - 200px);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
}

.page__header {
    margin-bottom: 24px;
}

.page__title {
    font-size: 28px;
    font-weight: 900;
    color: var(--text);
    margin: 0 0 8px 0;
}

.page__sub {
    font-size: 14px;
    color: var(--sub);
    margin: 0;
}

/* Breadcrumb */
.breadcrumb-nav {
    margin-bottom: 24px;
}

.breadcrumb {
    display: flex;
    gap: 8px;
    padding: 0;
    margin: 0;
    list-style: none;
    font-size: 13px;
}

.breadcrumb-item {
    color: var(--sub);

    a {
        color: #245bff;
        text-decoration: none;
        transition: all 0.2s;

        &:hover {
            text-decoration: underline;
        }
    }

    &.active {
        color: var(--text);
        font-weight: 600;
    }

    &:not(:last-child)::after {
        content: '/';
        margin-left: 8px;
    }
}

/* Empty State */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 24px;
    text-align: center;
}

.empty-state__icon {
    width: 80px;
    height: 80px;
    background: var(--muted);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--sub);
    margin-bottom: 24px;
}

.empty-state__title {
    font-size: 20px;
    font-weight: 700;
    color: var(--text);
    margin: 0 0 8px 0;
}

.empty-state__sub {
    font-size: 14px;
    color: var(--sub);
    margin: 0 0 24px 0;
    max-width: 400px;
}

/* Orders Grid */
.orders-grid {
    display: grid;
    gap: 12px;
    margin-bottom: 32px;
}

.order-card {
    display: flex;
    align-items: center;
    padding: 16px;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 12px;
    transition: all 0.2s;
    text-decoration: none;
    color: inherit;
    gap: 16px;

    &:hover {
        border-color: #245bff;
        box-shadow: 0 4px 12px rgba(36, 91, 255, 0.1);
        transform: translateY(-2px);
    }
}

.order-card__header {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 200px;
}

.order-card__info {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.order-card__number {
    font-size: 14px;
    font-weight: 700;
    color: #29265f;
    margin: 0;
}

.order-card__vendor {
    font-size: 13px;
    color: var(--sub);
    margin: 0;
}

.badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: capitalize;
    white-space: nowrap;
    width: auto;

    &--billed {
        background: #dcfce7;
        color: #15803d;
    }

    &--pending {
        background: #fef08a;
        color: #92400e;
    }

    &--completed {
        background: #d1fae5;
        color: #065f46;
    }

    &--cancelled {
        background: #fee2e2;
        color: #991b1b;
    }
}

.order-status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: capitalize;
    white-space: nowrap;
    width: auto;

    &--billed {
        background: #dcfce7;
        color: #15803d;
    }

    &--pending {
        background: #fef08a;
        color: #92400e;
    }

    &--completed {
        background: #d1fae5;
        color: #065f46;
    }

    &--cancelled {
        background: #fee2e2;
        color: #991b1b;
    }
}

.order-card__body {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    flex: 1;
    align-items: center;
    min-width: 0;
}

.order-card__row {
    display: flex;
    flex-direction: column;
    gap: 4px;
    align-items: flex-start;
}

.order-card__label {
    font-size: 12px;
    color: var(--sub);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.order-card__value {
    font-size: 14px;
    color: var(--text);
    font-weight: 600;
}

.order-card__footer {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: #f3f4f6;
    border-radius: 8px;
    flex-shrink: 0;
    transition: all 0.2s;

    .order-card:hover & {
        background: #eef2ff;
        color: #29265f;
    }
}

.order-card__arrow {
    font-size: 18px;
    color: #29265f;
    font-weight: bold;
}

/* Responsive */
@media (max-width: 768px) {
    .order-card {
        flex-direction: column;
        align-items: flex-start;
    }

    .order-card__header {
        width: 100%;
        flex-direction: row;
        justify-content: space-between;
        align-items: flex-start;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border);
    }

    .order-card__body {
        width: 100%;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .order-card__footer {
        width: 100%;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid var(--border);
    }
}

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 40px;
    padding: 20px 0;
}

/* Buttons */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    font-family: inherit;

    &:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    &--primary {
        background: #245bff;
        color: var(--white);

        &:hover:not(:disabled) {
            background: #1e4bc9;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(36, 91, 255, 0.3);
        }
    }
}

@media (max-width: 768px) {
    .page__title {
        font-size: 24px;
    }

    .page__header {
        margin-bottom: 16px;
    }
}
</style>
