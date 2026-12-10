<template>
    <main class="page">
        <div class="container-index">
            <!-- Page Header -->
            <div class="page__header">
                <h1 class="page__title">
                    {{ $t('usermenu.orders_tracking') || 'Order Tracking' }}
                </h1>
                <p class="page__sub">
                    {{
                        $t('trackingPage.subtitle') ||
                            'Track your order status in real-time'
                    }}
                </p>
            </div>

            <!-- Breadcrumb -->
            <!-- <div class="breadcrumb-nav">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <nuxt-link to="/pages/profile">{{ $t('usermenu.profile') }}</nuxt-link>
                    </li>
                    <li class="breadcrumb-item">
                        <nuxt-link to="/pages/orders">{{ $t('usermenu.orders') }}</nuxt-link>
                    </li>
                    <li class="breadcrumb-item active">{{ $t('usermenu.orders_tracking') }}</li>
                </ol>
            </div> -->

            <!-- Order Summary Cards -->
            <div class="summary-grid">
                <div class="summary-card">
                    <p class="summary-card__label">
                        {{ $t('order_placed') || 'Order Placed' }}
                    </p>
                    <p class="summary-card__value">
                        {{ formatDate(getOrderTracking.created_at) }}
                    </p>
                </div>
                <div class="summary-card">
                    <p class="summary-card__label">
                        {{ $t('ecommerce.total') || 'Total' }}
                    </p>
                    <p class="summary-card__value">
                        <currency-symbol />{{
                            formatPrice(
                                getOrderTracking.billing_total || '0.00'
                            )
                        }}
                    </p>
                </div>
                <div class="summary-card">
                    <p class="summary-card__label">
                        {{ $t('ecommerce.vendor') || 'Vendor' }}
                    </p>
                    <p class="summary-card__value">
                        {{ getOrderTracking.vendor_name || '—' }}
                    </p>
                </div>
                <div class="summary-card">
                    <p class="summary-card__label">
                        {{ $t('ecommerce.orders') || 'Status' }}
                    </p>
                    <p class="summary-card__value">
                        <span
                            :class="[
                                'order-status-badge',
                                `order-status-badge--${getOrderTracking.status}`
                            ]"
                        >
                            {{ formatStatus(getOrderTracking.status) }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Progress Timeline -->
            <div class="tracking-section">
                <div class="progress-container">
                    <div class="progress-bar-wrapper">
                        <div class="progress-bar-background"></div>
                        <div class="progress-bar-fill" :style="progress"></div>
                    </div>
                    <div class="steps-container">
                        <div
                            v-for="(step, i) in steps"
                            :key="i"
                            class="step"
                            :class="{
                                'step--done': step.number <= 2,
                                'step--pending': step.number > 2
                            }"
                        >
                            <div
                                class="step__circle"
                                :id="'step-' + step.number"
                            >
                                <i v-if="step.number <= 2" class="step__icon"
                                    >✓</i
                                >
                                <span v-else class="step__number">{{
                                    step.number
                                }}</span>
                            </div>
                            <div class="step__label">{{ step.label }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="content-grid">
                <!-- Main Section: Products -->
                <div class="content-col-main">
                    <!-- Products Card -->
                    <div class="card card__pad">
                        <h2 class="section-title">
                            {{ $t('orderDetail.items') || 'Order Items' }}
                        </h2>
                        <div
                            v-if="!getOrderTracking || !getOrderTracking.items"
                            class="debug-info"
                        >
                            <p style="color: #999; font-size: 12px;">
                                Loading order items...
                            </p>
                        </div>
                        <div
                            v-else-if="getOrderTracking.items.length === 0"
                            class="empty-products"
                        >
                            <p class="empty-products__text">
                                {{
                                    $t('orderDetail.noItems') ||
                                        'No items in this order'
                                }}
                            </p>
                        </div>
                        <div v-else class="products-list">
                            <div
                                v-for="(product,
                                index) in getOrderTracking.items"
                                :key="index"
                                class="product-item"
                            >
                                <div class="product-item__image">
                                    <nuxt-link
                                        :to="'/product/default/' + product.id"
                                    >
                                        <img
                                            v-lazy="`${product.picture}`"
                                            :alt="product.name"
                                            class="product-image"
                                        />
                                    </nuxt-link>
                                </div>
                                <div class="product-item__details">
                                    <h3 class="product-item__name">
                                        <nuxt-link
                                            :to="
                                                '/product/default/' + product.id
                                            "
                                        >
                                            {{ product.name }}
                                        </nuxt-link>
                                    </h3>
                                    <div class="product-item__specs">
                                        <div class="spec">
                                            <span class="spec__label">{{
                                                $t('ecommerce.price')
                                            }}</span>
                                            <span class="spec__value">
                                                <currency-symbol />
                                                {{
                                                    formatPrice(
                                                        product.billing_price ||
                                                            product.price ||
                                                            0
                                                    )
                                                }}
                                            </span>
                                        </div>
                                        <div class="spec">
                                            <span class="spec__label">{{
                                                $t('ecommerce.quantity')
                                            }}</span>
                                            <span class="spec__value">{{
                                                product.quantity || 0
                                            }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-item__total">
                                    <div class="total-amount">
                                        <currency-symbol />
                                        {{
                                            formatPrice(
                                                (product.billing_price ||
                                                    product.price ||
                                                    0) * (product.quantity || 0)
                                            )
                                        }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Activity Logs Card -->
                    <div class="card card__pad">
                        <h2 class="section-title">
                            {{
                                $t('ecommerce.activity_logs') || 'Activity Logs'
                            }}
                        </h2>
                        <div
                            v-if="
                                !getOrderTracking ||
                                    !getOrderTracking.activity_logs ||
                                    getOrderTracking.activity_logs.length === 0
                            "
                            class="empty-products"
                        >
                            <p class="empty-products__text">
                                {{
                                    $t('trackingPage.noLogs') ||
                                        'No activity logs yet'
                                }}
                            </p>
                        </div>
                        <div v-else class="activity-logs">
                            <div
                                v-for="(item,
                                index) in getOrderTracking.activity_logs"
                                :key="index"
                                class="activity-log-item"
                            >
                                <div class="activity-log__icon">
                                    <div class="activity-log__dot"></div>
                                </div>
                                <div class="activity-log__content">
                                    <!-- <h4 class="activity-log__title">{{ getOrderTracking.document_number || 'PO' }}</h4> -->
                                    <p class="activity-log__description">
                                        {{ item.localized_description }}
                                    </p>
                                    <p class="activity-log__date">
                                        {{ formatDate(item.created_at) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="content-col-sidebar">
                    <!-- Vendor Info -->
                    <div class="card card__pad">
                        <h3 class="section-title">
                            {{ $t('ecommerce.vendor') || 'Vendor' }}
                        </h3>
                        <p class="vendor-name">
                            {{ getOrderTracking.vendor_name }}
                        </p>

                        <div class="contact-section">
                            <h4 class="contact-title">
                                {{ $t('contact_info') || 'Contact Info' }}
                            </h4>
                            <div class="contact-items">
                                <div class="contact-item">
                                    <svg
                                        width="16"
                                        height="16"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                    >
                                        <path
                                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"
                                        ></path>
                                    </svg>
                                    <span>{{
                                        getOrderTracking.contact_phone || '—'
                                    }}</span>
                                </div>
                                <div class="contact-item">
                                    <svg
                                        width="16"
                                        height="16"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                    >
                                        <rect
                                            x="2"
                                            y="4"
                                            width="20"
                                            height="16"
                                            rx="2"
                                        ></rect>
                                        <path
                                            d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"
                                        ></path>
                                    </svg>
                                    <span>{{
                                        getOrderTracking.contact_email || '—'
                                    }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="card card__pad">
                        <h3 class="section-title">
                            {{ $t('summary') || 'Summary' }}
                        </h3>
                        <div class="info-items">
                            <div class="info-item">
                                <span class="info-label">{{
                                    $t('subtotal') || 'Subtotal'
                                }}</span>
                                <span class="info-value">
                                    <CurrencySymbol />{{
                                        formatPrice(
                                            getOrderTracking.billing_subtotal
                                        )
                                    }}
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">
                                    {{ $t('ecommerce.shipping') || 'Delivery' }}
                                </span>
                                <span class="info-value">
                                    <CurrencySymbol />{{
                                        formatPrice(
                                            getShipping ? getShipping : 0
                                        )
                                    }}
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">{{
                                    $t('total') || 'Total'
                                }}</span>
                                <span class="info-value">
                                    <CurrencySymbol />{{
                                        formatPrice(
                                            getOrderTracking.billing_total
                                        )
                                    }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Info -->
                    <div class="card card__pad">
                        <h3 class="section-title">
                            {{ $t('Shipping_Info') || 'Shipping Information' }}
                        </h3>
                        <div class="info-items">
                            <div class="info-item">
                                <span class="info-label">{{
                                    $t('city') || 'City'
                                }}</span>
                                <span class="info-value">{{
                                    getOrderTracking.billing_city || '—'
                                }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">{{
                                    $t('country') || 'Country'
                                }}</span>
                                <span class="info-value">{{
                                    getOrderTracking.billing_country || '—'
                                }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">{{
                                    $t('orderDetail.paymentMethod') ||
                                        'Payment Method'
                                }}</span>
                                <span class="info-value">{{
                                    getOrderTracking.payment_method || '—'
                                }}</span>
                            </div>
                        </div>

                        <div class="shipping-provider-section">
                            <div class="info-items">
                                <div class="info-item">
                                    <span class="info-label">{{
                                        $t('shippingProvider') ||
                                            'Shipping Provider'
                                    }}</span>
                                    <span class="info-value">
                                        <img
                                            v-lazy="'./images/JAL.png'"
                                            alt="JAL Logistics"
                                            class="shipping-provider-icon"
                                        />
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">{{
                                        $t('shipperPlatform') ||
                                            'Shipper Platform'
                                    }}</span>
                                    <span class="info-value"
                                        ><a
                                            href="https://jal.com.sa/"
                                            target="_blank"
                                            class="shipping-provider-link"
                                            >jal.com.sa</a
                                        ></span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Feedback Button -->
                    <button
                        @click.prevent="openFeedbackModal()"
                        class="btn btn--primary btn--block"
                    >
                        {{ $t('trackingPage.sendFeedback') || 'Send Feedback' }}
                    </button>
                </aside>
            </div>
        </div>
    </main>
</template>

<script>
import { mapGetters, mapActions } from 'vuex';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';
import { baseUrl } from '~/repositories/repository.js';

export default {
    name: 'OrderTracking',
    data() {
        return {
            baseUrl: baseUrl,
            steps: [
                { label: 'created', number: 1, selected: false },
                { label: 'paid', number: 2, selected: false },
                { label: 'shipped', number: 3, selected: true },
                { label: 'out for delivery', number: 4, selected: false },
                { label: 'completed', number: 5, selected: false }
            ],
            pBarSize: '',
            currentStep: 2
        };
    },
    components: {
        CurrencySymbol
    },
    mounted() {
        this.fetchOrderTracking(this.$route.params.slug);
        this.$nextTick(() => {
            this.calculateBarPosition();
        });
        window.addEventListener('resize', this.calculateBarPosition);
    },
    beforeDestroy() {
        window.removeEventListener('resize', this.calculateBarPosition);
    },
    computed: {
        ...mapGetters('orders', ['getOrderTracking']),
        progress() {
            const first = document.getElementById('step-1');
            const lastDone = document.getElementById('step-2');
            if (first && lastDone) {
                const delta =
                    lastDone.getBoundingClientRect().left -
                    first.getBoundingClientRect().left;
                return `width: ${delta}px;`;
            }
        }
    },
    methods: {
        ...mapActions('orders', ['fetchOrderTracking', 'getOrderDetails']),
        formatDate(date) {
            if (!date) return '—';
            return new Intl.DateTimeFormat(this.$i18n.locale, {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            }).format(new Date(date));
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
        },
        formatStatus(status) {
            const statusMap = {
                pending: 'orderDetail.statusPending',
                processing: 'orderDetail.statusProcessing',
                billed: 'orderDetail.statusBilled',
                completed: 'orderDetail.statusCompleted',
                cancelled: 'orderDetail.statusCancelled'
            };
            const key = statusMap[status] || 'orderDetail.statusUnknown';
            return this.$t(key) || status;
        },
        calculateBarPosition() {
            const first = document.getElementById('step-1');
            const last = document.getElementById(`step-${this.steps.length}`);
            if (first && last) {
                const offsetLeft = first.getBoundingClientRect().left;
                const offsetRight = last.getBoundingClientRect().right;
                const top =
                    first.getBoundingClientRect().top +
                    first.offsetHeight / 2 -
                    2;
                this.pBarSize = `left: 25px; width: ${offsetRight -
                    offsetLeft -
                    20}px; top: 35px`;
            }
        },
        openFeedbackModal() {
            this.$modal.show(
                () => import('~/components/elements/modals/Feedback'),
                {},
                { width: '575', height: 'auto', adaptive: true }
            );
        }
    }
};
</script>
<style scoped>
.page {
    padding: 40px 0;
    background: var(--white, #fff);
}

.page__header {
    margin-bottom: 40px;
}

.page__title {
    font-size: 32px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0 0 12px 0;
    line-height: 1.2;
}

.page__sub {
    font-size: 14px;
    color: var(--sub, #666);
    margin: 0;
    line-height: 1.6;
}

/* Breadcrumb */
.breadcrumb-nav {
    margin-bottom: 32px;
}

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    list-style: none;
    padding: 0;
    margin: 0;
}

.breadcrumb-item {
    font-size: 14px;
    color: var(--sub, #666);
}

.breadcrumb-item:not(:last-child)::after {
    content: '/';
    margin-left: 8px;
    color: var(--border, #ddd);
}

.breadcrumb-item a {
    color: #29265f;
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: #3e3c6f;
    text-decoration: underline;
}

.breadcrumb-item.active {
    color: var(--text, #1a1a1a);
    font-weight: 500;
}

/* Summary Cards */
.summary-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 40px;
}

.summary-card {
    background: var(--white, #fff);
    border: 1px solid var(--border, #eee);
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
}

.summary-card:hover {
    border-color: #29265f;
    box-shadow: 0 4px 12px rgba(62, 60, 111, 0.35);
}

.summary-card__label {
    font-size: 12px;
    font-weight: 700;
    color: var(--sub, #666);
    margin: 0 0 8px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.summary-card__value {
    font-size: 16px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0;
}

/* Status Badge */
.order-status-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    background: var(--muted, #f5f5f5);
    color: var(--text, #1a1a1a);
    text-transform: capitalize;
}

.order-status-badge--pending {
    background: #fef3c7;
    color: #92400e;
}

.order-status-badge--processing {
    background: #dbeafe;
    color: #1e40af;
}

.order-status-badge--billed {
    background: #dcfce7;
    color: #166534;
}

.order-status-badge--completed {
    background: #ccfbf1;
    color: #134e4a;
}

.order-status-badge--cancelled {
    background: #fee2e2;
    color: #991b1b;
}

/* Progress Timeline */
.tracking-section {
    margin-bottom: 40px;
    padding: 60px 0;
    border-top: 1px solid var(--border, #eee);
    border-bottom: 1px solid var(--border, #eee);
    background: linear-gradient(
        to bottom,
        var(--white, #fff),
        var(--muted, #f9f9f9),
        var(--white, #fff)
    );
}

.progress-container {
    position: relative;
}

.progress-bar-wrapper {
    position: relative;
    margin-bottom: 80px;
    height: 50px;
    display: flex;
    align-items: center;
}

.progress-bar-background {
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 6px;
    background: var(--border, #e5e7eb);
    border-radius: 3px;
    transform: translateY(-50%);
}

.progress-bar-fill {
    position: absolute;
    top: 50%;
    left: 0;
    height: 6px;
    background: linear-gradient(
        to right,
        #29265f 0%,
        #29265f 66%,
        #e5e7eb 66%,
        #e5e7eb 100%
    );
    border-radius: 3px;
    transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    transform: translateY(-50%);
    box-shadow: 0 2px 8px rgba(62, 60, 111, 0.15);
}

.steps-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    position: relative;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    cursor: pointer;
    transition: all 0.3s ease;
    flex: 1;
    position: relative;
    z-index: 2;
}

.step__circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 18px;
    margin-bottom: 16px;
    transition: all 0.3s ease;
    border: 3px solid var(--white, #fff);
    background: var(--white, #fff);
    color: var(--sub, #999);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    position: relative;
}

.step--done .step__circle {
    background: #29265f;
    border-color: #29265f;
    color: var(--white, #fff);
    box-shadow: 0 4px 12px rgba(62, 60, 111, 0.3);
}

.step--done .step__circle::after {
    content: '';
    position: absolute;
    inset: -6px;
    border: 3px solid #29265f;
    border-radius: 50%;
    opacity: 0;
    animation: pulse 2s ease-in-out infinite;
}

.step--done .step__icon {
    font-style: normal;
}

.step--pending .step__circle {
    background: var(--muted, #f5f5f5);
    border-color: var(--border, #e5e7eb);
    color: var(--sub, #999);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
}

.step__number {
    display: block;
}

.step__label {
    font-size: 13px;
    font-weight: 500;
    color: var(--sub, #666);
    text-align: center;
    text-transform: capitalize;
    max-width: 80px;
    line-height: 1.4;
    position: relative;
}

.step--done .step__label {
    color: var(--text, #1a1a1a);
}

@keyframes pulse {
    0% {
        transform: scale(1);
        opacity: 1;
    }
    50% {
        transform: scale(1.2);
        opacity: 0.5;
    }
    100% {
        transform: scale(1);
        opacity: 0;
    }
}

/* Content Grid */
.content-grid {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 32px;
}

.content-col-main {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.content-col-sidebar {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

/* Card Styling */
.card {
    background: var(--white, #fff);
    border: 1px solid var(--border, #eee);
    border-radius: 8px;
    overflow: hidden;
}

.card__pad {
    padding: 24px;
}

.section-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0 0 20px 0;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border, #eee);
}

/* Products List */
.products-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.debug-info {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
    min-height: 200px;
    background: var(--muted, #f9f9f9);
    border-radius: 6px;
}

.empty-products {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
    min-height: 200px;
    background: var(--muted, #f9f9f9);
    border-radius: 6px;
}

.empty-products__text {
    font-size: 14px;
    color: var(--sub, #666);
    margin: 0;
    text-align: center;
}

.product-item {
    display: grid;
    grid-template-columns: 80px 1fr auto;
    gap: 16px;
    padding: 16px;
    background: var(--muted, #f9f9f9);
    border-radius: 6px;
    align-items: start;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.product-item:hover {
    background: var(--white, #fff);
    border-color: var(--border, #eee);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.product-item__image {
    width: 80px;
    height: 80px;
    border-radius: 6px;
    overflow: hidden;
    background: var(--white, #fff);
    border: 1px solid var(--border, #eee);
    flex-shrink: 0;
}

.product-item__image a {
    display: block;
    width: 100%;
    height: 100%;
    line-height: 0;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    background: linear-gradient(
                45deg,
                #f5f5f5 25%,
                transparent 25%,
                transparent 75%,
                #f5f5f5 75%,
                #f5f5f5
            )
            0 0,
        linear-gradient(
                45deg,
                #f5f5f5 25%,
                transparent 25%,
                transparent 75%,
                #f5f5f5 75%,
                #f5f5f5
            )
            10px 10px;
    background-size: 20px 20px;
    background-color: #ebebeb;
}

.product-item__details {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.product-item__name {
    font-size: 15px;
    font-weight: 600;
    color: var(--text, #1a1a1a);
    margin: 0;
    line-height: 1.4;
}

.product-item__name a {
    color: var(--text, #1a1a1a);
    text-decoration: none;
    transition: color 0.3s ease;
}

.product-item__name a:hover {
    color: #29265f;
}

.product-item__specs {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.spec {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13px;
}

.spec__label {
    color: var(--sub, #666);
    font-weight: 500;
}

.spec__value {
    color: var(--text, #1a1a1a);
    font-weight: 600;
}

.product-item__total {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    justify-content: center;
    min-width: 120px;
}

.total-amount {
    font-size: 18px;
    font-weight: 700;
    color: #29265f;
    line-height: 1;
}

/* Activity Logs */
.activity-logs {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.activity-log-item {
    display: flex;
    gap: 16px;
    padding: 16px 0;
    border-bottom: 1px solid var(--border, #eee);
}

.activity-log-item:last-child {
    border-bottom: none;
}

.activity-log__icon {
    flex-shrink: 0;
    padding-top: 2px;
}

.activity-log__dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #29265f;
}

.activity-log__content {
    flex: 1;
}

.activity-log__title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0 0 6px 0;
    text-transform: capitalize;
}

.activity-log__description {
    font-size: 13px;
    color: var(--sub, #666);
    margin: 0 0 6px 0;
    line-height: 1.5;
}

.activity-log__date {
    font-size: 12px;
    color: var(--sub, #999);
    margin: 0;
}

/* Vendor Info */
.vendor-name {
    font-size: 15px;
    font-weight: 600;
    color: var(--text, #1a1a1a);
    margin: 0 0 16px 0;
}

.contact-section {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.contact-title {
    font-size: 12px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.contact-items {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: var(--sub, #666);
}

.contact-item svg {
    flex-shrink: 0;
    color: #29265f;
    stroke-width: 2;
}

/* Info Items */
.info-items {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.info-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    font-size: 13px;
    color: var(--sub, #666);
    line-height: 1.5;
}

/* Shipping Provider Section */
.shipping-provider-section {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding-top: 16px;
    border-top: 1px solid var(--border, #eee);
    margin-top: 16px;
}

.shipping-provider-title {
    font-size: 12px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.shipping-provider-items {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.shipping-provider-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 10px;
    border-radius: 6px;
    background: var(--muted, #f9f9f9);
    transition: all 0.3s ease;
}

.shipping-provider-item:hover {
    background: var(--white, #fff);
    border: 1px solid var(--border, #eee);
}

.shipping-provider-item svg {
    flex-shrink: 0;
    color: #29265f;
    stroke-width: 2;
    margin-top: 2px;
}

.shipping-provider-content {
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1;
}

.shipping-provider-label {
    font-size: 11px;
    font-weight: 600;
    color: var(--sub, #666);
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

.shipping-provider-value {
    font-size: 13px;
    font-weight: 600;
    color: var(--text, #1a1a1a);
}

.shipping-provider-link {
    font-size: 13px;
    color: #29265f;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.shipping-provider-link:hover {
    color: #3e3c6f;
    text-decoration: underline;
}

.shipping-provider-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: contain;
    border: 1px solid var(--border, #eee);
    padding: 4px;
    background: var(--white, #fff);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.shipping-provider-icon:hover {
    box-shadow: 0 2px 8px rgba(62, 60, 111, 0.35);
    border-color: #29265f;
}

/* Button */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid transparent;
    transition: all 0.3s ease;
    cursor: pointer;
    min-height: 40px;
    white-space: nowrap;
}

.btn--primary {
    background: #29265f;
    color: var(--white, #fff);
}

.btn--primary:hover {
    background: #3e3c6f;
    box-shadow: 0 4px 12px rgba(62, 60, 111, 0.2);
}

.btn--block {
    width: 100%;
}

/* Responsive Design */
@media (max-width: 768px) {
    .page {
        padding: 24px 0;
    }

    .page__header {
        margin-bottom: 24px;
    }

    .page__title {
        font-size: 24px;
    }

    .summary-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 32px;
    }

    .summary-card {
        padding: 16px;
    }

    .summary-card__label {
        font-size: 11px;
    }

    .summary-card__value {
        font-size: 14px;
    }

    .tracking-section {
        padding: 32px 0;
    }

    .progress-bar-wrapper {
        margin-bottom: 70px;
        height: 40px;
    }

    .steps-container {
        margin-top: 0;
    }

    .step__circle {
        width: 40px;
        height: 40px;
        font-size: 14px;
        margin-bottom: 12px;
        border-width: 2px;
    }

    .step__label {
        font-size: 11px;
        max-width: 60px;
    }

    .content-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .product-item {
        grid-template-columns: 70px 1fr;
        gap: 12px;
        padding: 12px;
    }

    .product-item__image {
        width: 70px;
        height: 70px;
    }

    .product-item__total {
        grid-column: 1 / -1;
        align-items: flex-start;
        padding-top: 8px;
        border-top: 1px solid var(--border, #eee);
        margin-top: 8px;
    }

    .activity-log-item {
        padding: 12px 0;
        gap: 12px;
    }

    .activity-log__title {
        font-size: 13px;
    }

    .breadcrumb {
        flex-wrap: wrap;
        gap: 6px;
    }

    .breadcrumb-item {
        font-size: 12px;
    }
}

@media (max-width: 640px) {
    .summary-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .summary-card {
        padding: 12px;
    }

    .summary-card__label {
        font-size: 10px;
    }

    .summary-card__value {
        font-size: 13px;
    }

    .tracking-section {
        padding: 24px 0;
    }

    .progress-bar-wrapper {
        margin-bottom: 60px;
        height: 36px;
    }

    .step__circle {
        width: 36px;
        height: 36px;
        font-size: 12px;
        margin-bottom: 10px;
        border-width: 2px;
    }

    .step__label {
        font-size: 10px;
        max-width: 50px;
    }

    .product-item {
        grid-template-columns: 60px 1fr;
        gap: 10px;
        padding: 10px;
    }

    .product-item__image {
        width: 60px;
        height: 60px;
    }

    .product-item__total {
        grid-column: 1 / -1;
    }

    .card__pad {
        padding: 16px;
    }

    .section-title {
        font-size: 14px;
    }

    .content-col-sidebar {
        gap: 16px;
    }

    .activity-log-item {
        padding: 10px 0;
    }
}
</style>
