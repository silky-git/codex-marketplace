<template>
    <div>
        <!-- Loading -->
        <div v-if="loading" class="sod-loading">
            <div class="sod-spinner"></div>
            <span>{{ $t('hub.loadingSalesOrder') }}</span>
        </div>

        <!-- Error / not found -->
        <div v-else-if="fetchError || !order" class="sod-not-found">
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke-width="1.2"
                style="width:48px;height:48px;stroke:var(--text4,#d1d5db)"
            >
                <path
                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                />
                <path d="M14 2v6h6" />
                <path d="M8 13h8" />
                <path d="M8 17h6" />
            </svg>
            <p>{{ fetchError || $t('hub.salesOrderNotFound') }}</p>
            <nuxt-link
                :to="localePath('/vendor-hub/sales-orders')"
                class="btn pri"
            >
                {{ $t('hub.backToSalesOrders') }}
            </nuxt-link>
        </div>

        <!-- Detail view -->
        <div v-else class="sod-root">
            <div class="vh-grad-bar vh-a1"></div>

            <!-- Two-column layout -->
            <div class="sod-layout vh-a2">
                <!-- LEFT SIDEBAR -->
                <div class="sod-sidebar">
                    <!-- Head: back + title + badge -->
                    <div class="sod-head">
                        <nuxt-link
                            :to="localePath('/vendor-hub/sales-orders')"
                            class="sod-back"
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
                        <div>
                            <div class="sod-title-row">
                                <h1 class="sod-title">
                                    {{ $t('hub.salesOrderCol') }}:
                                    {{
                                        order.document_number || '#' + order.id
                                    }}
                                </h1>
                                <span
                                    class="sod-status-badge"
                                    :class="statusBadgeClass"
                                    >{{ statusLabel }}</span
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Step: Create -->
                    <div class="sod-step">
                        <div class="sod-step-hd" @click="toggleStep('create')">
                            <div class="sod-step-title">
                                {{ $t('hub.salesOrderStepCreate') }}
                            </div>
                            <svg
                                class="sod-step-chevron"
                                :class="{ open: openSteps.create }"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.create" class="sod-step-body">
                            <p class="sod-step-info">
                                <strong>{{ $t('hub.salesOrderDate') }}:</strong>
                                {{ formatDate(order.issued_at || order.date) }}
                            </p>
                            <p
                                v-if="order.created_by_name"
                                class="sod-step-info"
                            >
                                <strong>{{ $t('hub.createdBy') }}:</strong>
                                {{ order.created_by_name }}
                            </p>
                            <nuxt-link
                                :to="
                                    localePath(
                                        `/vendor-hub/sales-orders/edit/${salesOrderId}`
                                    )
                                "
                                class="sod-link-btn"
                            >
                                {{ $t('hub.edit') }}
                            </nuxt-link>
                        </div>
                    </div>

                    <!-- Step: Fulfill -->
                    <div class="sod-step">
                        <div class="sod-step-hd" @click="toggleStep('fulfill')">
                            <div class="sod-step-title">
                                {{ $t('hub.salesOrderStepFulfill') }}
                            </div>
                            <svg
                                class="sod-step-chevron"
                                :class="{ open: openSteps.fulfill }"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.fulfill" class="sod-step-body">
                            <div class="sod-step-status">
                                {{ $t('hub.quotationStepStatus') }}:
                                <span>{{
                                    isFulfilled
                                        ? $t('hub.salesOrderStatusFulfilled')
                                        : $t('hub.salesOrderAwaitingAction')
                                }}</span>
                            </div>
                            <p v-if="order.due_at" class="sod-step-info">
                                <strong
                                    >{{
                                        $t('hub.salesOrderShipmentDate')
                                    }}:</strong
                                >
                                {{ formatDate(order.due_at) }}
                            </p>
                            <div class="sod-step-btns">
                                <!-- Mark As Sent: only when draft or open -->
                                <button
                                    v-if="
                                        computedStatus === 'draft' ||
                                            computedStatus === 'open'
                                    "
                                    class="sod-btn-ghost"
                                    type="button"
                                    :disabled="markingSend"
                                    @click="doMarkSend"
                                >
                                    <span v-if="markingSend"> </span>
                                    {{
                                        markingSend
                                            ? $t('hub.salesOrderMarkingSend')
                                            : $t('hub.salesOrderMarkSend')
                                    }}
                                </button>
                                <!-- Sent badge: once past sent -->
                                <button
                                    v-else-if="
                                        [
                                            'sent',
                                            'confirmed',
                                            'fulfilled',
                                            'invoiced'
                                        ].includes(computedStatus)
                                    "
                                    class="sod-btn-ghost"
                                    type="button"
                                    disabled
                                >
                                    ✔ {{ $t('hub.salesOrderStatusSent') }}
                                </button>

                                <!-- Mark As Approved: only when sent -->
                                <button
                                    v-if="computedStatus === 'sent'"
                                    class="sod-btn-approve"
                                    type="button"
                                    :disabled="markingApproved"
                                    @click="doMarkApproved"
                                >
                                    <span v-if="markingApproved"> </span>
                                    {{
                                        markingApproved
                                            ? $t(
                                                  'hub.salesOrderMarkingApproved'
                                              )
                                            : $t('hub.salesOrderMarkApproved')
                                    }}
                                </button>
                                <!-- Approved badge: once confirmed or further -->
                                <button
                                    v-else-if="
                                        [
                                            'confirmed',
                                            'fulfilled',
                                            'invoiced'
                                        ].includes(computedStatus)
                                    "
                                    class="sod-btn-approve"
                                    type="button"
                                    disabled
                                >
                                    ✔ {{ $t('hub.salesOrderApprovedBtn') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step: Invoice -->
                    <div class="sod-step">
                        <div class="sod-step-hd" @click="toggleStep('invoice')">
                            <div class="sod-step-title">
                                {{ $t('hub.salesOrderStepInvoice') }}
                            </div>
                            <svg
                                class="sod-step-chevron"
                                :class="{ open: openSteps.invoice }"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div v-if="openSteps.invoice" class="sod-step-body">
                            <div class="sod-step-status">
                                {{ $t('hub.quotationStepStatus') }}:
                                <span>{{
                                    isInvoiced
                                        ? $t('hub.salesOrderStatusInvoiced')
                                        : $t('hub.salesOrderAwaitingAction')
                                }}</span>
                            </div>
                            <div class="sod-step-btns">
                                <nuxt-link
                                    v-if="createdInvoiceId"
                                    :to="
                                        localePath(
                                            `/vendor-hub/invoices/view/${createdInvoiceId}`
                                        )
                                    "
                                    class="sod-btn-primary"
                                >
                                    {{ $t('hub.salesOrderViewInvoice') }}
                                </nuxt-link>
                                <button
                                    v-else
                                    class="sod-btn-primary"
                                    type="button"
                                    :disabled="converting"
                                    @click="doConvertToInvoice"
                                >
                                    <span v-if="converting"> </span>
                                    {{
                                        converting
                                            ? $t('hub.salesOrderConverting')
                                            : $t(
                                                  'hub.salesOrderConvertToInvoice'
                                              )
                                    }}
                                </button>
                                <nuxt-link
                                    v-if="createdPOId"
                                    :to="
                                        localePath(
                                            `/vendor-hub/purchase-orders/view/${createdPOId}`
                                        )
                                    "
                                    class="sod-btn-ghost"
                                >
                                    {{ $t('hub.salesOrderViewPO') }}
                                </nuxt-link>
                                <button
                                    v-else
                                    class="sod-btn-ghost"
                                    type="button"
                                    :disabled="convertingToPO"
                                    @click="doConvertToPO"
                                >
                                    <span v-if="convertingToPO"> </span>
                                    {{
                                        convertingToPO
                                            ? $t('hub.salesOrderConvertingToPO')
                                            : $t('hub.salesOrderConvertToPO')
                                    }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar actions -->
                    <div class="sod-sidebar-actions">
                        <nuxt-link
                            :to="
                                localePath(
                                    `/vendor-hub/sales-orders/edit/${salesOrderId}`
                                )
                            "
                            class="vh-btn pri sod-new-btn"
                        >
                            {{ $t('hub.edit') }}
                        </nuxt-link>
                        <button
                            class="sod-btn-cancel"
                            :class="{
                                'sod-btn-cancel--done':
                                    computedStatus === 'cancelled'
                            }"
                            type="button"
                            :disabled="
                                markingCancelled ||
                                    computedStatus === 'cancelled'
                            "
                            @click="doMarkCancelled"
                        >
                            <span v-if="markingCancelled"> </span>
                            <span v-else-if="computedStatus === 'cancelled'"
                                >✕</span
                            >
                            {{
                                markingCancelled
                                    ? $t('hub.salesOrderMarkingCancelled')
                                    : computedStatus === 'cancelled'
                                    ? $t('hub.salesOrderStatusCancelled')
                                    : $t('hub.salesOrderMarkCancelled')
                            }}
                        </button>
                        <div class="sod-more-wrap">
                            <button
                                class="sod-more-btn"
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
                            <div v-if="showMore" class="sod-more-menu">
                                <button type="button" @click="showMore = false">
                                    {{ $t('hub.duplicate') }}
                                </button>
                                <button type="button" @click="showMore = false">
                                    {{ $t('hub.print') }}
                                </button>
                                <button type="button" @click="showMore = false">
                                    {{ $t('hub.downloadPdf') }}
                                </button>
                                <div class="menu-div"></div>
                                <button
                                    type="button"
                                    class="danger"
                                    @click="
                                        confirmDeleteModal = true;
                                        showMore = false;
                                    "
                                >
                                    {{ $t('hub.delete') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Document preview -->
                <div class="sod-doc-wrap">
                    <div class="sod-document">
                        <!-- Company header -->
                        <div class="sod-doc-header">
                            <div class="sod-doc-company">
                                <div class="sod-doc-co-name">
                                    {{
                                        order.company_name ||
                                            $t('hub.companyName')
                                    }}
                                </div>
                                <div class="sod-doc-co-addr">
                                    {{
                                        order.company_address ||
                                            $t('hub.companyAddress')
                                    }}
                                </div>
                                <div
                                    v-if="order.company_vat"
                                    class="sod-doc-co-vat"
                                >
                                    {{ $t('hub.vatNumber') }}:
                                    {{ order.company_vat }}
                                </div>
                            </div>
                            <div class="sod-doc-logo-box">
                                <div class="sod-doc-logo-inner">
                                    <span class="sod-logo-initials">{{
                                        companyInitials
                                    }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="sod-doc-title-bar">
                            {{ $t('hub.salesOrderDetail') }}
                        </div>

                        <!-- Billing info -->
                        <div class="sod-doc-billing">
                            <div class="sod-doc-billing-left">
                                <div class="sod-doc-billing-label">
                                    {{ $t('hub.billTo') }}
                                </div>
                                <div class="sod-doc-billing-sublabel">
                                    {{ $t('hub.billToAr') }}
                                </div>
                                <div class="sod-doc-billing-val">
                                    {{
                                        order.contact_name ||
                                            order.customer_name ||
                                            '—'
                                    }}
                                </div>
                            </div>
                            <div class="sod-doc-billing-right">
                                <div class="sod-doc-meta-row">
                                    <span class="sod-doc-meta-label">{{
                                        $t('hub.salesOrderDate')
                                    }}</span>
                                    <span class="sod-doc-meta-val">{{
                                        formatDate(
                                            order.issued_at || order.date
                                        )
                                    }}</span>
                                </div>
                                <div
                                    v-if="order.due_at"
                                    class="sod-doc-meta-row"
                                >
                                    <span class="sod-doc-meta-label">{{
                                        $t('hub.salesOrderShipmentDate')
                                    }}</span>
                                    <span class="sod-doc-meta-val">{{
                                        formatDate(order.due_at)
                                    }}</span>
                                </div>
                                <div
                                    v-if="order.reference"
                                    class="sod-doc-meta-row"
                                >
                                    <span class="sod-doc-meta-label">{{
                                        $t('hub.salesOrderReference')
                                    }}</span>
                                    <span class="sod-doc-meta-val">{{
                                        order.reference
                                    }}</span>
                                </div>
                                <div class="sod-doc-meta-row">
                                    <span class="sod-doc-meta-label">{{
                                        $t('hub.salesOrderCol')
                                    }}</span>
                                    <span class="sod-doc-meta-val">{{
                                        order.document_number || '#' + order.id
                                    }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Items table -->
                        <div class="sod-items-wrap">
                            <table class="sod-items-table">
                                <thead>
                                    <tr>
                                        <th class="sod-th-num">#</th>
                                        <th>
                                            {{ $t('hub.salesOrderItemName')
                                            }}<br /><span class="sod-th-ar"
                                                >الصنف</span
                                            >
                                        </th>
                                        <th>
                                            {{ $t('hub.salesOrderItemQty')
                                            }}<br /><span class="sod-th-ar"
                                                >الكمية</span
                                            >
                                        </th>
                                        <th>
                                            {{ $t('hub.salesOrderItemPrice')
                                            }}<br /><span class="sod-th-ar"
                                                >السعر</span
                                            >
                                        </th>
                                        <th>
                                            {{ $t('hub.salesOrderItemVat') }}
                                            %<br /><span class="sod-th-ar"
                                                >ضريبة</span
                                            >
                                        </th>
                                        <th>
                                            {{ $t('hub.salesOrderItemTotal')
                                            }}<br /><span class="sod-th-ar"
                                                >المبلغ</span
                                            >
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(item, idx) in orderItems"
                                        :key="item.id || idx"
                                        class="sod-item-row"
                                    >
                                        <td class="sod-td-center">
                                            {{ idx + 1 }}
                                        </td>
                                        <td>
                                            <div class="sod-item-name">
                                                {{
                                                    resolveName(
                                                        item.name ||
                                                            item.product_name
                                                    )
                                                }}
                                            </div>
                                            <div
                                                v-if="item.description"
                                                class="sod-item-desc"
                                            >
                                                {{ item.description }}
                                            </div>
                                        </td>
                                        <td class="sod-td-center">
                                            {{ item.quantity || item.qty || 0 }}
                                        </td>
                                        <td class="mono">
                                            <CurrencySymbol
                                                v-if="currencyCode === 'SAR'"
                                            />
                                            <span v-else class="sod-curr-sym">{{
                                                currencySymbol
                                            }}</span>
                                            {{
                                                formatMoney(
                                                    item.unit_price ||
                                                        item.price ||
                                                        0
                                                )
                                            }}
                                        </td>
                                        <td class="sod-td-center">
                                            {{
                                                item.vat_rate ||
                                                    item.vatRate ||
                                                    0
                                            }}%
                                        </td>
                                        <td class="mono">
                                            <CurrencySymbol
                                                v-if="currencyCode === 'SAR'"
                                            />
                                            <span v-else class="sod-curr-sym">{{
                                                currencySymbol
                                            }}</span>
                                            {{ formatMoney(lineTotal(item)) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Totals -->
                        <div class="sod-totals">
                            <div class="sod-total-row">
                                <div class="sod-total-label">
                                    {{ $t('hub.salesOrderSubtotal') }}
                                </div>
                                <div class="sod-total-val mono">
                                    <CurrencySymbol
                                        v-if="currencyCode === 'SAR'"
                                    />
                                    <span v-else class="sod-curr-sym">{{
                                        currencySymbol
                                    }}</span>
                                    {{ formatMoney(subtotal) }}
                                </div>
                            </div>
                            <div v-if="discountAmt > 0" class="sod-total-row">
                                <div class="sod-total-label">
                                    {{ $t('hub.salesOrderDiscount') }}
                                </div>
                                <div class="sod-total-val mono">
                                    <CurrencySymbol
                                        v-if="currencyCode === 'SAR'"
                                    />
                                    <span v-else class="sod-curr-sym">{{
                                        currencySymbol
                                    }}</span>
                                    {{ formatMoney(discountAmt) }}
                                </div>
                            </div>
                            <div class="sod-total-row sod-total-highlighted">
                                <div class="sod-total-label">
                                    {{ $t('hub.salesOrderGrandTotal') }}
                                </div>
                                <div class="sod-total-val mono sod-grand-val">
                                    <CurrencySymbol
                                        v-if="currencyCode === 'SAR'"
                                    />
                                    <span v-else class="sod-curr-sym">{{
                                        currencySymbol
                                    }}</span>
                                    {{ formatMoney(grandTotal) }}
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div v-if="order.notes" class="sod-doc-notes">
                            <div class="sod-doc-notes-label">
                                {{ $t('hub.salesOrderNotes') }}
                            </div>
                            <div class="sod-doc-notes-text">
                                {{ order.notes }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Modal (inline) -->
            <div
                v-if="confirmDeleteModal"
                class="modal-backdrop"
                @click.self="confirmDeleteModal = false"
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
                        {{ $t('hub.salesOrderDeleteTitle') }}
                    </h3>
                    <p class="modal-sub">{{ deleteMessage }}</p>
                    <div class="modal-actions">
                        <button
                            class="btn-delete"
                            type="button"
                            :disabled="deleting"
                            @click="doDelete"
                        >
                            <span v-if="deleting"> </span>
                            {{ $t('hub.delete') }}
                        </button>
                        <button
                            class="btn-cancel"
                            type="button"
                            @click="confirmDeleteModal = false"
                        >
                            {{ $t('hub.cancel') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorHubViewSalesOrder',
    layout: 'vendor-hub',
    components: { CurrencySymbol },

    data() {
        return {
            loading: true,
            fetchError: null,
            order: null,
            deleting: false,
            showMore: false,
            confirmDeleteModal: false,
            openSteps: { create: true, fulfill: false, invoice: false },
            markingSend: false,
            markingApproved: false,
            markingCancelled: false,
            converting: false,
            convertingToPO: false,
            createdInvoiceId: null,
            createdPOId: null
        };
    },

    computed: {
        salesOrderId() {
            return this.$route.params.id;
        },
        orderItems() {
            return Array.isArray(this.order?.items) ? this.order.items : [];
        },
        currencyCode() {
            return this.order?.currency_code || 'SAR';
        },
        currencySymbol() {
            const map = { USD: '$', EUR: '€', AED: 'د.إ' };
            return map[this.currencyCode] || this.currencyCode;
        },
        computedStatus() {
            return (this.order?.status || '').toLowerCase();
        },
        isFulfilled() {
            return ['fulfilled', 'invoiced'].includes(this.computedStatus);
        },
        isInvoiced() {
            return this.computedStatus === 'invoiced';
        },
        statusLabel() {
            const map = {
                draft: this.$t('hub.salesOrderStatusDraft'),
                open: this.$t('hub.salesOrderStatusOpen'),
                sent: this.$t('hub.salesOrderStatusSent'),
                confirmed: this.$t('hub.salesOrderStatusConfirmed'),
                fulfilled: this.$t('hub.salesOrderStatusFulfilled'),
                invoiced: this.$t('hub.salesOrderStatusInvoiced'),
                overdue: this.$t('hub.salesOrderStatusOverdue'),
                cancelled: this.$t('hub.salesOrderStatusCancelled')
            };
            return map[this.computedStatus] || this.computedStatus;
        },
        statusBadgeClass() {
            const map = {
                draft: 'badge--draft',
                open: 'badge--open',
                sent: 'badge--sent',
                confirmed: 'badge--confirmed',
                fulfilled: 'badge--fulfilled',
                invoiced: 'badge--invoiced',
                overdue: 'badge--overdue',
                cancelled: 'badge--cancelled'
            };
            return map[this.computedStatus] || '';
        },
        companyInitials() {
            const name = this.order?.company_name || '';
            return name
                .split(/\s+/)
                .filter(Boolean)
                .slice(0, 2)
                .map(w => w[0].toUpperCase())
                .join('');
        },
        subtotal() {
            return this.orderItems.reduce((s, i) => {
                const qty = Number(i.quantity || i.qty || 0);
                const price = Number(i.unit_price || i.price || 0);
                return s + qty * price;
            }, 0);
        },
        discountAmt() {
            const d = Number(this.order?.discount || 0);
            const type = this.order?.discount_type;
            return type === 'percentage' ? (this.subtotal * d) / 100 : d;
        },
        grandTotal() {
            return Number(
                this.order?.amount || this.subtotal - this.discountAmt
            );
        },
        deleteMessage() {
            const num =
                this.order?.document_number || '#' + this.order?.id || '';
            return this.$t('hub.confirmDeleteSalesOrder', { name: num });
        }
    },

    async mounted() {
        await this.loadOrder();
    },

    methods: {
        toggleStep(key) {
            this.$set(this.openSteps, key, !this.openSteps[key]);
        },

        async loadOrder() {
            this.loading = true;
            this.fetchError = null;
            try {
                const resp = await this.$store.dispatch(
                    'vendorSalesOrders/fetchSalesOrder',
                    { salesOrderId: this.salesOrderId }
                );
                this.order = resp?.data?.data || resp?.data || resp;
            } catch (e) {
                this.fetchError =
                    e?.response?.data?.message ||
                    this.$t('hub.salesOrderNotFound');
            } finally {
                this.loading = false;
            }
        },

        resolveName(name) {
            if (!name) return '—';
            if (typeof name === 'string') return name;
            const locale = this.$i18n.locale === 'ar' ? 'ar-SA' : 'en-GB';
            return (
                name[locale] ||
                name['en-GB'] ||
                name[Object.keys(name)[0]] ||
                '—'
            );
        },

        lineTotal(item) {
            return (
                Number(item.quantity || item.qty || 0) *
                Number(item.unit_price || item.price || 0)
            );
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

        formatDate(d) {
            if (!d) return '—';
            try {
                const date = new Date(d.replace(' ', 'T'));
                return date.toLocaleDateString(
                    this.$i18n.locale === 'ar' ? 'ar-SA' : 'en-GB',
                    { year: 'numeric', month: 'short', day: 'numeric' }
                );
            } catch {
                return d;
            }
        },

        openDeleteModal() {
            this.confirmDeleteModal = true;
        },

        async doDelete() {
            this.deleting = true;
            try {
                await this.$store.dispatch(
                    'vendorSalesOrders/deleteSalesOrder',
                    { salesOrderId: this.salesOrderId }
                );
                this.confirmDeleteModal = false;
                this.$vToastify.success(
                    this.$t('hub.salesOrderDeletedSuccess')
                );
                this.$router.push(this.localePath('/vendor-hub/sales-orders'));
            } catch (e) {
                this.$vToastify.error(this.$t('hub.salesOrderDeletedError'));
            } finally {
                this.deleting = false;
            }
        },

        async doMarkSend() {
            this.markingSend = true;
            try {
                await this.$store.dispatch('vendorSalesOrders/markSent', {
                    salesOrderId: this.salesOrderId
                });
                this.order = { ...this.order, status: 'sent' };
                this.$vToastify.success(
                    this.$t('hub.salesOrderMarkedSentSuccess')
                );
            } catch {
                this.$vToastify.error(this.$t('hub.salesOrderMarkSentError'));
            } finally {
                this.markingSend = false;
            }
        },

        async doMarkApproved() {
            this.markingApproved = true;
            try {
                await this.$store.dispatch('vendorSalesOrders/markConfirmed', {
                    salesOrderId: this.salesOrderId
                });
                this.order = { ...this.order, status: 'confirmed' };
                this.$vToastify.success(
                    this.$t('hub.salesOrderMarkedApprovedSuccess')
                );
            } catch {
                this.$vToastify.error(
                    this.$t('hub.salesOrderMarkApprovedError')
                );
            } finally {
                this.markingApproved = false;
            }
        },

        async doMarkCancelled() {
            this.markingCancelled = true;
            try {
                await this.$store.dispatch('vendorSalesOrders/markCancelled', {
                    salesOrderId: this.salesOrderId
                });
                this.order = { ...this.order, status: 'cancelled' };
                this.$vToastify.success(
                    this.$t('hub.salesOrderCancelledSuccess')
                );
            } catch {
                this.$vToastify.error(this.$t('hub.salesOrderCancelError'));
            } finally {
                this.markingCancelled = false;
            }
        },

        async doConvertToInvoice() {
            this.converting = true;
            try {
                const resp = await this.$store.dispatch(
                    'vendorSalesOrders/convertToInvoice',
                    {
                        salesOrderId: this.salesOrderId
                    }
                );
                this.createdInvoiceId =
                    resp?.data?.data?.id || resp?.data?.id || null;
                this.$vToastify.success(
                    this.$t('hub.salesOrderConvertedToInvoiceSuccess')
                );
            } catch {
                this.$vToastify.error(
                    this.$t('hub.salesOrderConvertToInvoiceError')
                );
            } finally {
                this.converting = false;
            }
        },

        async doConvertToPO() {
            this.convertingToPO = true;
            try {
                const resp = await this.$store.dispatch(
                    'vendorSalesOrders/convertToPurchaseOrder',
                    {
                        salesOrderId: this.salesOrderId
                    }
                );
                this.createdPOId =
                    resp?.data?.data?.id || resp?.data?.id || null;
                this.$vToastify.success(
                    this.$t('hub.salesOrderConvertedToPOSuccess')
                );
            } catch {
                this.$vToastify.error(
                    this.$t('hub.salesOrderConvertToPOError')
                );
            } finally {
                this.convertingToPO = false;
            }
        }
    }
};
</script>

<style lang="scss" scoped>
.sod-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 300px;
    gap: 16px;
    color: var(--text3, #9ca3af);
    font-size: 14px;
}
.sod-spinner {
    width: 32px;
    height: 32px;
    border: 3px solid var(--border, #e5e7eb);
    border-top-color: #134f88;
    border-radius: 50%;
    animation: sodSpin 0.75s linear infinite;
}
@keyframes sodSpin {
    to {
        transform: rotate(360deg);
    }
}

.sod-not-found {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 300px;
    gap: 16px;
    text-align: center;
    color: var(--text3, #9ca3af);
    padding: 40px 24px;
    svg {
        width: 60px;
        height: 60px;
        stroke: var(--text3, #9ca3af);
    }
}
.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    text-decoration: none;
    transition: opacity 0.15s;
}
.btn.pri {
    background: linear-gradient(135deg, #134f88, #1a6bad);
    color: #fff;
}

.sod-root {
    display: flex;
    flex-direction: column;
}
.sod-layout {
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: 20px;
    align-items: start;
    padding: 0 20px 32px;
}
@media (max-width: 960px) {
    .sod-layout {
        grid-template-columns: 1fr;
    }
}

/* ── Sidebar ── */
.sod-sidebar {
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19, 79, 136, 0.07);
    overflow: visible;
    position: sticky;
    top: 20px;
}
.sod-head {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 20px 20px 16px;
}
.sod-back {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: var(--bg, #f5f7ff);
    border: 1.5px solid var(--border, #e5e7eb);
    flex-shrink: 0;
    margin-top: 2px;
    transition: all 0.15s;
    text-decoration: none;
    &:hover {
        border-color: #134f88;
        background: #fff;
    }
    svg {
        width: 14px;
        height: 14px;
        stroke: #134f88;
    }
}
.sod-title-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.sod-title {
    font-size: 15px;
    font-weight: 700;
    color: #134f88;
    margin: 0;
}
.sod-status-badge {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}
.badge--draft {
    background: #eaf7f8;
    color: #49b8bf;
}
.badge--open {
    background: #ebeeff;
    color: #134f88;
}
.badge--confirmed {
    background: #fff8e1;
    color: #f59e0b;
}
.badge--fulfilled {
    background: #edfaf5;
    color: #0db889;
}
.badge--invoiced {
    background: #e0fff5;
    color: #0ba872;
}
.badge--overdue {
    background: #fff0f1;
    color: #cf1020;
}
.badge--sent {
    background: #e8f0fb;
    color: #134f88;
}
.badge--cancelled {
    background: #fef2f2;
    color: #cf1020;
}

.sod-step {
    border-top: 1px solid var(--border, #e5e7eb);
}
.sod-step-hd {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    cursor: pointer;
    user-select: none;
    transition: background 0.12s;
    &:hover {
        background: var(--bg, #f5f7ff);
    }
}
.sod-step-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text1, #1a202c);
}
.sod-step-chevron {
    width: 16px;
    height: 16px;
    stroke: var(--text3, #9ca3af);
    transition: transform 0.2s;
    transform: rotate(180deg);
    &.open {
        transform: rotate(0deg);
    }
}
.sod-step-body {
    padding: 4px 20px 18px;
}
.sod-step-info {
    font-size: 12.5px;
    color: var(--text2, #4b5563);
    line-height: 1.6;
    margin-bottom: 8px;
}
.sod-step-status {
    font-size: 12px;
    color: var(--text2, #4b5563);
    margin-bottom: 12px;
    span {
        font-weight: 600;
        color: var(--text1, #1a202c);
    }
}
.sod-link-btn {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 12.5px;
    color: #134f88;
    padding: 0;
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 2px;
    display: inline-block;
}
.sod-step-btns {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 10px;
}
.sod-btn-primary {
    padding: 8px 16px;
    border-radius: 9px;
    background: linear-gradient(135deg, #134f88, #1a6bad);
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    &:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
}
.sod-btn-ghost {
    padding: 8px 14px;
    border-radius: 9px;
    background: var(--bg, #f5f7ff);
    color: var(--text1, #1a202c);
    border: 1.5px solid var(--border, #e5e7eb);
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    &:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
}
.sod-btn-approve {
    padding: 8px 14px;
    border-radius: 9px;
    background: #0aa96a;
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    &:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
}
.sod-btn-cancel {
    padding: 8px 14px;
    border-radius: 9px;
    background: #cf1020;
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    &:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    &--done {
        background: #f3f4f6;
        color: #9ca3af;
        border: 1.5px solid #e5e7eb;
    }
}

.sod-sidebar-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 16px 20px;
    border-top: 1px solid var(--border, #e5e7eb);
    flex-wrap: wrap;
}
.sod-new-btn {
    flex: 1;
    justify-content: center;
    text-align: center;
}
.sod-more-wrap {
    position: relative;
}
.sod-more-btn {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: var(--bg, #f5f7ff);
    border: 1.5px solid var(--border, #e5e7eb);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    svg {
        width: 18px;
        height: 18px;
        stroke: var(--text2, #4b5563);
    }
}
.sod-more-menu {
    position: absolute;
    right: 0;
    bottom: calc(100% + 6px);
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 11px;
    box-shadow: 0 8px 24px rgba(19, 79, 136, 0.12);
    z-index: 100;
    min-width: 160px;
    overflow: hidden;
    button {
        display: block;
        width: 100%;
        padding: 10px 15px;
        font-size: 13px;
        color: var(--text1, #1a202c);
        background: none;
        border: none;
        cursor: pointer;
        text-align: start;
        &:hover {
            background: var(--bg, #f5f7ff);
        }
        &.danger {
            color: #cf1020;
        }
    }
}
.menu-div {
    height: 1px;
    background: var(--border, #e5e7eb);
    margin: 4px 0;
}

/* ── Document ── */
.sod-doc-wrap {
    overflow-x: auto;
}
.sod-document {
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(19, 79, 136, 0.07);
    min-width: 520px;
    overflow: hidden;
}

.sod-doc-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 28px 32px 20px;
    gap: 20px;
    border-bottom: 1px solid var(--border, #e5e7eb);
}
.sod-doc-company {
    flex: 1;
}
.sod-doc-co-name {
    font-size: 15px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    margin-bottom: 4px;
}
.sod-doc-co-addr {
    font-size: 12px;
    color: var(--text2, #4b5563);
    line-height: 1.6;
}
.sod-doc-co-vat {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    margin-top: 6px;
}
.sod-doc-logo-box {
    flex-shrink: 0;
}
.sod-doc-logo-inner {
    width: 110px;
    height: 110px;
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #e8f0fb, #c7d2fe);
}
.sod-logo-initials {
    font-size: 32px;
    font-weight: 700;
    color: #134f88;
    letter-spacing: 0.04em;
    line-height: 1;
    user-select: none;
}
.sod-doc-title-bar {
    text-align: center;
    padding: 14px;
    font-size: 16px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    border-bottom: 1px solid var(--border, #e5e7eb);
}

.sod-doc-billing {
    display: flex;
    gap: 24px;
    padding: 20px 32px;
    border-bottom: 1px solid var(--border, #e5e7eb);
    flex-wrap: wrap;
}
.sod-doc-billing-left {
    flex: 1;
    min-width: 180px;
}
.sod-doc-billing-right {
    flex: 1;
    min-width: 200px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.sod-doc-billing-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    margin-bottom: 2px;
}
.sod-doc-billing-sublabel {
    font-size: 10px;
    color: var(--text3, #9ca3af);
    margin-bottom: 6px;
}
.sod-doc-billing-val {
    font-size: 13px;
    color: var(--text1, #1a202c);
}
.sod-doc-meta-row {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    padding: 5px 0;
    border-bottom: 1px solid #f2f4fc;
    font-size: 12px;
}
.sod-doc-meta-label {
    color: var(--text2, #4b5563);
    line-height: 1.4;
}
.sod-doc-meta-val {
    font-family: var(--font-mono, monospace);
    font-weight: 600;
    color: var(--text1, #1a202c);
    white-space: nowrap;
}

/* ── Items table ── */
.sod-items-wrap {
    overflow-x: auto;
}
.sod-items-table {
    width: 100%;
    border-collapse: collapse;
    thead tr {
        background: #2d3748;
    }
    th {
        padding: 11px 14px;
        font-size: 11px;
        font-weight: 700;
        color: #fff;
        text-align: start;
        line-height: 1.3;
        white-space: nowrap;
    }
    td {
        padding: 12px 14px;
        border-bottom: 1px solid #f2f4fc;
        font-size: 13px;
        vertical-align: middle;
        color: var(--text1, #1a202c);
    }
    tr:last-child td {
        border: none;
    }
}
.sod-th-num {
    width: 36px;
    text-align: center;
}
.sod-th-ar {
    font-size: 9px;
    font-weight: 400;
    opacity: 0.75;
    display: block;
    direction: rtl;
}
.sod-td-center {
    text-align: center;
}
.sod-item-name {
    font-weight: 600;
    color: var(--text1, #1a202c);
}
.sod-item-desc {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    margin-top: 2px;
}
.sod-item-row:hover td {
    background: var(--hover-bg, #fafafa);
}
.mono {
    font-family: var(--font-mono, monospace);
}
.sod-curr-sym {
    font-size: 11px;
    color: var(--text3, #9ca3af);
    margin-inline-end: 2px;
}

/* ── Totals ── */
.sod-totals {
    padding: 16px 32px;
    border-top: 1px solid var(--border, #e5e7eb);
    display: flex;
    flex-direction: column;
}
.sod-total-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #f2f4fc;
    gap: 20px;
    &:last-child {
        border: none;
    }
}
.sod-total-label {
    font-size: 12px;
    color: var(--text2, #4b5563);
    line-height: 1.4;
}
.sod-total-val {
    font-family: var(--font-mono, monospace);
    font-size: 13px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    display: flex;
    align-items: center;
    gap: 3px;
}
.sod-total-highlighted {
    .sod-total-label {
        font-weight: 700;
        color: var(--text1, #1a202c);
    }
    .sod-total-val {
        color: #134f88;
        font-size: 14px;
    }
}
.sod-grand-val {
    color: #134f88 !important;
    font-size: 14px !important;
}

.sod-doc-notes {
    padding: 16px 32px;
    border-top: 1px solid var(--border, #e5e7eb);
}
.sod-doc-notes-label {
    font-size: 11px;
    font-weight: 700;
    color: var(--text3, #9ca3af);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 6px;
}
.sod-doc-notes-text {
    font-size: 13px;
    color: var(--text2, #4b5563);
    line-height: 1.6;
}

/* ── Delete Modal ── */
.modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(19, 79, 136, 0.18);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}
.modal-box {
    background: var(--card, #fff);
    border-radius: 18px;
    padding: 40px 36px;
    text-align: center;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 24px 64px rgba(19, 79, 136, 0.2);
}
.modal-icon-wrap {
    display: flex;
    justify-content: center;
    margin-bottom: 16px;
}
.modal-icon {
    width: 56px;
    height: 56px;
    stroke: #d97706;
}
.modal-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--text1, #1a202c);
    margin-bottom: 8px;
}
.modal-sub {
    font-size: 13px;
    color: var(--text2, #4b5563);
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
    background: #cf1020;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    &:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
}
.btn-cancel {
    padding: 10px 24px;
    border-radius: 10px;
    background: var(--bg, #f5f7ff);
    color: var(--text2, #4b5563);
    font-size: 14px;
    font-weight: 600;
    border: 1px solid var(--border, #e5e7eb);
    cursor: pointer;
}

/* ── RTL ── */
[dir='rtl'] .sod-back svg {
    transform: scaleX(-1);
}
[dir='rtl'] .sod-more-menu {
    right: auto;
    left: 0;
}
[dir='rtl'] .sod-doc-company {
    text-align: right;
}
[dir='rtl'] .sod-doc-billing-left {
    text-align: right;
}
[dir='rtl'] .sod-doc-meta-row {
    flex-direction: row-reverse;
}
[dir='rtl'] .sod-items-table th,
[dir='rtl'] .sod-items-table td {
    text-align: right;
}
[dir='rtl'] .sod-th-num,
[dir='rtl'] .sod-td-center {
    text-align: center;
}
[dir='rtl'] .sod-total-row {
    flex-direction: row-reverse;
}
[dir='rtl'] .sod-doc-notes-label {
    letter-spacing: 0;
    text-align: right;
}
[dir='rtl'] .sod-doc-notes-text {
    text-align: right;
}
</style>
