<template>
    <div>
        <!-- Loading state -->
        <div v-if="loading" class="cd-loading">
            <div class="cd-spinner"></div>
            <span>{{ $t('hub.loadingCustomer') }}</span>
        </div>

        <!-- Not found / error -->
        <div v-else-if="fetchError || !customer" class="cd-not-found">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
            </svg>
            <p>{{ fetchError || $t('hub.customerNotFound') }}</p>
            <nuxt-link
                :to="localePath('/vendor-hub/customers')"
                class="vh-btn pri"
            >
                {{ $t('hub.backToCustomers') }}
            </nuxt-link>
        </div>

        <!-- Customer detail -->
        <div v-else class="cd-root">
            <div class="vh-grad-bar vh-a1"></div>

            <div class="cd-layout vh-a2">
                <!-- LEFT: Customer profile card -->
                <div class="cd-sidebar">
                    <!-- Header -->
                    <div class="cd-head">
                        <nuxt-link
                            :to="localePath('/vendor-hub/customers')"
                            class="cd-back"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <path d="M19 12H5" />
                                <path d="M12 19l-7-7 7-7" />
                            </svg>
                        </nuxt-link>
                        <div class="cd-av-wrap">
                            <div class="cd-av" :style="avatarStyle">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="1.6"
                                    style="width:32px;height:32px;stroke:currentColor;"
                                >
                                    <path
                                        d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"
                                    />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                            </div>
                        </div>
                        <div class="cd-title-row">
                            <h1 class="cd-name">{{ customerName }}</h1>
                            <span class="cd-code">{{
                                customer.reference || '—'
                            }}</span>
                        </div>
                        <span class="cd-status-badge" :class="statusBadgeClass">
                            {{ statusLabel }}
                        </span>
                    </div>

                    <!-- Enable / Disable action -->
                    <div class="cd-sidebar-actions">
                        <button
                            class="cd-toggle-btn"
                            :class="
                                computedStatus === 'active'
                                    ? 'cd-btn-disable'
                                    : 'cd-btn-enable'
                            "
                            type="button"
                            :disabled="toggleLoading"
                            @click="handleToggleEnabled"
                        >
                            <span
                                v-if="toggleLoading"
                                class="cd-btn-spinner"
                            ></span>
                            <template v-else>
                                <svg
                                    v-if="computedStatus === 'active'"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="1.8"
                                    style="width:14px;height:14px;flex-shrink:0;stroke:currentColor;"
                                >
                                    <circle cx="12" cy="12" r="9" />
                                    <line x1="9" y1="9" x2="15" y2="15" />
                                    <line x1="15" y1="9" x2="9" y2="15" />
                                </svg>
                                <svg
                                    v-else
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="1.8"
                                    style="width:14px;height:14px;flex-shrink:0;stroke:currentColor;"
                                >
                                    <path d="M20 6L9 17l-5-5" />
                                </svg>
                            </template>
                            {{
                                toggleLoading
                                    ? $t('hub.saving')
                                    : computedStatus === 'active'
                                    ? $t('hub.customerDisable')
                                    : $t('hub.customerEnable')
                            }}
                        </button>
                    </div>

                    <!-- Stats row -->
                    <div class="cd-stats">
                        <div class="cd-stat">
                            <div class="cd-stat-val">
                                {{ customer.total_orders || 0 }}
                            </div>
                            <div class="cd-stat-lbl">
                                {{ $t('hub.customerTotalOrders') }}
                            </div>
                        </div>
                        <div class="cd-stat-div"></div>
                        <div class="cd-stat">
                            <div class="cd-stat-val">
                                <CurrencySymbol />{{
                                    formatMoney(
                                        customer.total_orders_amount || 0
                                    )
                                }}
                            </div>
                            <div class="cd-stat-lbl">
                                {{ $t('hub.customerTotalSpent') }}
                            </div>
                        </div>
                    </div>

                    <!-- Info fields -->
                    <div class="cd-info-list">
                        <div v-if="customer.phone" class="cd-info-row">
                            <span class="cd-info-label">{{
                                $t('hub.customerPhone')
                            }}</span>
                            <span class="cd-info-val cd-mono">{{
                                customer.phone
                            }}</span>
                        </div>
                        <div v-if="customer.email" class="cd-info-row">
                            <span class="cd-info-label">{{
                                $t('hub.customerEmail')
                            }}</span>
                            <span class="cd-info-val cd-mono">{{
                                customer.email
                            }}</span>
                        </div>
                        <div v-if="customer.tax_number" class="cd-info-row">
                            <span class="cd-info-label">{{
                                $t('hub.customerTaxNumber')
                            }}</span>
                            <span class="cd-info-val cd-mono">{{
                                customer.tax_number
                            }}</span>
                        </div>
                        <div
                            v-if="customer.city || customer.country"
                            class="cd-info-row"
                        >
                            <span class="cd-info-label">{{
                                $t('hub.customerCity')
                            }}</span>
                            <span class="cd-info-val">{{
                                [customer.city, customer.country]
                                    .filter(Boolean)
                                    .join(', ')
                            }}</span>
                        </div>
                        <div v-if="customer.zip_code" class="cd-info-row">
                            <span class="cd-info-label">{{
                                $t('hub.customerPostalCode')
                            }}</span>
                            <span class="cd-info-val cd-mono">{{
                                customer.zip_code
                            }}</span>
                        </div>
                        <div
                            v-if="customer.location"
                            class="cd-info-row cd-info-row--notes"
                        >
                            <span class="cd-info-label">{{
                                $t('hub.customerAddress')
                            }}</span>
                            <span class="cd-info-val cd-notes-text">{{
                                customer.location
                            }}</span>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Order history -->
                <div class="cd-main">
                    <div class="cd-orders-card">
                        <div class="cd-orders-title">
                            {{ $t('hub.customerOrderHistory') }}
                        </div>

                        <div v-if="!orders.length" class="cd-orders-empty">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.4"
                            >
                                <path
                                    d="M21 8v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8"
                                />
                                <path
                                    d="M7 3h10a2 2 0 0 1 2 2v3H5V5a2 2 0 0 1 2-2z"
                                />
                                <path d="M8 13h8" />
                            </svg>
                            <p>{{ $t('hub.customerNoOrders') }}</p>
                        </div>

                        <div v-else class="cd-orders-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>{{ $t('hub.salesOrderNo') }}</th>
                                        <th>{{ $t('hub.salesOrderDate') }}</th>
                                        <th>{{ $t('hub.quotationTotal') }}</th>
                                        <th>{{ $t('hub.status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="order in orders" :key="order.id">
                                        <td>
                                            <span class="cd-order-no">
                                                {{
                                                    order.document_number ||
                                                        '#' + order.id
                                                }}
                                            </span>
                                        </td>
                                        <td class="cd-mono">
                                            {{
                                                formatDate(
                                                    order.created_at ||
                                                        order.date
                                                )
                                            }}
                                        </td>
                                        <td
                                            class="cd-mono"
                                            style="font-weight:700;"
                                        >
                                            <CurrencySymbol />{{
                                                formatMoney(
                                                    order.total_amount || 0
                                                )
                                            }}
                                        </td>
                                        <td>
                                            <span
                                                class="vh-tg"
                                                :class="orderBadgeClass(order)"
                                            >
                                                {{ orderStatusLabel(order) }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorHubCustomerView',
    layout: 'vendor-hub',
    components: { CurrencySymbol },

    data() {
        return {
            loading: true,
            fetchError: null,
            customer: null,
            toggleLoading: false
        };
    },

    computed: {
        customerName() {
            if (!this.customer) return '';
            if (this.$i18n.locale === 'ar' && this.customer.name_ar)
                return this.customer.name_ar;
            return this.customer.name_en || this.customer.name || '—';
        },
        computedStatus() {
            return this.customer?.enabled !== false ? 'active' : 'inactive';
        },
        statusLabel() {
            return this.computedStatus === 'active'
                ? this.$t('hub.customerStatusActive')
                : this.$t('hub.customerStatusInactive');
        },
        statusBadgeClass() {
            return this.computedStatus === 'active'
                ? 'st-active'
                : 'st-inactive';
        },
        avatarStyle() {
            return this.computedStatus === 'active'
                ? { background: '#E5F3F8', color: '#134F88' }
                : { background: '#F3F4F6', color: '#6B7280' };
        },
        orders() {
            return Array.isArray(this.customer?.orders)
                ? this.customer.orders
                : [];
        }
    },

    async mounted() {
        const id = this.$route.params.id;
        if (!id) {
            this.fetchError = this.$t('hub.customerNotFound');
            this.loading = false;
            return;
        }
        try {
            const resp = await this.$store.dispatch(
                'vendorCustomers/fetchCustomer',
                { customerId: id }
            );
            this.customer =
                resp.data?.data?.data || resp.data?.data || resp.data || null;
        } catch (err) {
            this.fetchError =
                err.response?.data?.message ||
                err.message ||
                this.$t('hub.customerNotFound');
        } finally {
            this.loading = false;
        }
    },

    methods: {
        formatDate(dateStr) {
            if (!dateStr) return '—';
            try {
                return new Intl.DateTimeFormat(
                    this.$i18n.locale === 'ar' ? 'ar-SA' : 'en-US',
                    { year: 'numeric', month: 'short', day: 'numeric' }
                ).format(new Date(dateStr));
            } catch {
                return dateStr;
            }
        },
        formatMoney(v) {
            try {
                return Number(v).toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            } catch {
                return String(v);
            }
        },
        orderBadgeClass(order) {
            const s = (order.status || '').toLowerCase();
            return (
                {
                    fulfilled: 'up',
                    invoiced: 'up',
                    confirmed: 'neu',
                    open: 'neu',
                    draft: 'neu',
                    cancelled: 'dn',
                    overdue: 'dn'
                }[s] || 'neu'
            );
        },
        orderStatusLabel(order) {
            const s = (order.status || '').toLowerCase();
            const map = {
                fulfilled: this.$t('hub.salesOrderStatusFulfilled'),
                invoiced: this.$t('hub.salesOrderStatusInvoiced'),
                confirmed: this.$t('hub.salesOrderStatusConfirmed'),
                open: this.$t('hub.salesOrderStatusOpen'),
                draft: this.$t('hub.salesOrderStatusDraft'),
                cancelled: this.$t('hub.invoiceStatusCancelled'),
                overdue: this.$t('hub.salesOrderStatusOverdue')
            };
            return map[s] || order.status || s;
        },
        async handleToggleEnabled() {
            const id = this.$route.params.id;
            this.toggleLoading = true;
            try {
                await this.$store.dispatch('vendorCustomers/toggleEnabled', {
                    customerId: id,
                    currentlyEnabled: this.customer.enabled
                });
                this.customer = {
                    ...this.customer,
                    enabled: !this.customer.enabled
                };
                this.$vToastify.success(
                        this.customer.enabled
                            ? this.$t('hub.customerEnabledSuccess')
                            : this.$t('hub.customerDisabledSuccess')
                    );
            } catch (err) {
                this.$vToastify.error(
                        err?.response?.data?.message ||
                        err?.message ||
                        this.$t('hub.customerToggleError')
                    );
            } finally {
                this.toggleLoading = false;
            }
        }
    }
};
</script>

<style scoped>
/* Loading */
.cd-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 300px;
    gap: 16px;
    color: var(--text3, #9ca3af);
    font-size: 14px;
}
.cd-spinner {
    width: 32px;
    height: 32px;
    border: 3px solid var(--border, #e5e7eb);
    border-top-color: #134f88;
    border-radius: 50%;
    animation: cdSpin 0.75s linear infinite;
}
@keyframes cdSpin {
    to {
        transform: rotate(360deg);
    }
}

/* Not found */
.cd-not-found {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 300px;
    gap: 16px;
    text-align: center;
    color: var(--text3, #9ca3af);
    padding: 40px 24px;
}
.cd-not-found svg {
    width: 60px;
    height: 60px;
    stroke: var(--text3, #9ca3af);
}

/* Layout */
.cd-root {
    display: flex;
    flex-direction: column;
}
.cd-layout {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 20px;
    align-items: start;
    padding: 0 20px 32px;
}
@media (max-width: 960px) {
    .cd-layout {
        grid-template-columns: 1fr;
    }
}

/* Sidebar / profile card */
.cd-sidebar {
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19, 79, 136, 0.07);
    overflow: hidden;
    position: sticky;
    top: 20px;
}
.cd-head {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    padding: 24px 20px 16px;
    text-align: center;
    border-bottom: 1px solid var(--border, #e5e7eb);
    position: relative;
}
.cd-back {
    position: absolute;
    inset-inline-start: 14px;
    top: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: var(--bg, #f5f7ff);
    border: 1.5px solid var(--border, #e5e7eb);
    text-decoration: none;
    transition: all 0.15s;
}
.cd-back:hover {
    border-color: #134f88;
    background: #fff;
}
.cd-back svg {
    width: 14px;
    height: 14px;
    stroke: #134f88;
}
.cd-av-wrap {
    margin-top: 8px;
}
.cd-av {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.cd-title-row {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
}
.cd-name {
    font-size: 16px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    margin: 0;
    line-height: 1.3;
}
.cd-code {
    font-size: 12px;
    color: var(--text3, #9ca3af);
    font-family: var(--font-mono, monospace);
}
.cd-status-badge {
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}
.st-active {
    background: #edfaf5;
    color: #0db889;
}
.st-inactive {
    background: #f3f4f6;
    color: #6b7280;
}

/* Enable / Disable button */
.cd-sidebar-actions {
    padding: 12px 16px;
    border-bottom: 1px solid var(--border, #e5e7eb);
}
.cd-toggle-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 100%;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    border: 1.5px solid transparent;
    cursor: pointer;
    transition: background 0.15s, border-color 0.15s, opacity 0.15s;
    line-height: 1;
}
.cd-toggle-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.cd-btn-disable {
    background: #fff1f2;
    color: #e11d48;
    border-color: #fecdd3;
}
.cd-btn-disable:not(:disabled):hover {
    background: #ffe4e6;
    border-color: #fda4af;
}
.cd-btn-enable {
    background: #edfaf5;
    color: #059669;
    border-color: #a7f3d0;
}
.cd-btn-enable:not(:disabled):hover {
    background: #d1fae5;
    border-color: #6ee7b7;
}
.cd-btn-spinner {
    display: inline-block;
    width: 13px;
    height: 13px;
    border: 2px solid currentColor;
    border-top-color: transparent;
    border-radius: 50%;
    animation: cdSpin 0.65s linear infinite;
    flex-shrink: 0;
}

/* Stats */
.cd-stats {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
    padding: 16px 20px;
    border-bottom: 1px solid var(--border, #e5e7eb);
}
.cd-stat {
    flex: 1;
    text-align: center;
}
.cd-stat-div {
    width: 1px;
    height: 32px;
    background: var(--border, #e5e7eb);
    flex-shrink: 0;
}
.cd-stat-val {
    font-size: 15px;
    font-weight: 700;
    color: #134f88;
    white-space: nowrap;
}
.cd-stat-lbl {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    margin-top: 2px;
}

/* Info list */
.cd-info-list {
    padding: 8px 0;
}
.cd-info-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 20px;
    border-bottom: 1px solid #f2f4fc;
    font-size: 13px;
}
.cd-info-row:last-child {
    border: none;
}
.cd-info-row--notes {
    flex-direction: column;
    gap: 4px;
}
.cd-info-label {
    color: var(--text3, #9ca3af);
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    flex-shrink: 0;
    align-self: flex-start;
    padding-top: 1px;
}
.cd-info-val {
    color: var(--text1, #1a202c);
    text-align: end;
    word-break: break-word;
}
.cd-mono {
    font-family: var(--font-mono, monospace);
    font-size: 12px;
}
.cd-notes-text {
    text-align: start;
    color: var(--text2, #4b5563);
    line-height: 1.5;
    font-size: 12.5px;
}

/* Orders card */
.cd-main {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.cd-orders-card {
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19, 79, 136, 0.07);
    overflow: hidden;
}
.cd-orders-title {
    padding: 18px 20px 14px;
    font-size: 14px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    border-bottom: 1px solid var(--border, #e5e7eb);
}
.cd-orders-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    padding: 40px 24px;
    text-align: center;
    color: var(--text3, #9ca3af);
}
.cd-orders-empty svg {
    width: 48px;
    height: 48px;
    stroke: var(--text3, #9ca3af);
}
.cd-orders-empty p {
    margin: 0;
    font-size: 13px;
}
.cd-orders-wrap {
    overflow-x: auto;
}
.cd-orders-wrap table {
    width: 100%;
    border-collapse: collapse;
}
.cd-orders-wrap thead tr {
    background: #2d3748;
}
.cd-orders-wrap th {
    padding: 10px 16px;
    font-size: 11px;
    font-weight: 700;
    color: #fff;
    text-align: start;
    white-space: nowrap;
}
.cd-orders-wrap td {
    padding: 12px 16px;
    border-bottom: 1px solid #f2f4fc;
    font-size: 13px;
    vertical-align: middle;
    color: var(--text1, #1a202c);
}
.cd-orders-wrap tr:last-child td {
    border: none;
}
.cd-order-no {
    font-family: var(--font-mono, monospace);
    font-size: 12px;
    font-weight: 600;
    color: #134f88;
}
</style>
