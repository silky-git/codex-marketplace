<template>
    <main class="page">
        <div class="container-index">
            <!-- Page Header -->
            <div class="page__header">
                <div class="page__header-top">
                    <div class="header-left">
                        <h1 class="page__title">
                            {{ $t('usermenu.orders') || 'Orders' }}
                        </h1>
                        <!-- <p class="page__sub">
                            {{ $t('orderDetail.orderNumber') || 'Document Number' }}: 
                            <strong class="doc-number">{{ getOrderDetails.document_number || '—' }}</strong>
                        </p> -->
                    </div>
                    <span
                        :class="[
                            'order-status-badge',
                            `order-status-badge--${getOrderDetails.status}`
                        ]"
                    >
                        {{ formatStatus(getOrderDetails.status) }}
                    </span>
                </div>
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
                    <li class="breadcrumb-item active">{{ getOrderDetails.document_number }}</li>
                </ol>
            </div> -->

            <!-- Content Grid -->
            <div class="content-grid">
                <!-- Main Section: Products -->
                <div class="content-col-main">
                    <div class="card card__pad">
                        <h2 class="section-title">
                            {{ $t('orderDetail.items') || 'Order Items' }}
                        </h2>

                        <div class="products-list">
                            <div
                                v-for="(product,
                                index) in getOrderDetails.items"
                                :key="index"
                                class="product-item"
                            >
                                <!-- Product Image -->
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

                                <!-- Product Details -->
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
                                                        product.billing_price
                                                            ? product.billing_price
                                                            : product.price
                                                    )
                                                }}
                                            </span>
                                        </div>
                                        <div class="spec">
                                            <span class="spec__label">{{
                                                $t('ecommerce.quantity')
                                            }}</span>
                                            <span class="spec__value">{{
                                                product.quantity
                                            }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Product Total -->
                                <div class="product-item__total">
                                    <div class="total-amount">
                                        <currency-symbol />
                                        {{
                                            formatPrice(
                                                product.billing_price *
                                                    product.quantity
                                            )
                                        }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar: Order Summary -->
                <aside class="content-col-sidebar">
                    <!-- Vendor Info -->
                    <div class="card card__pad">
                        <h3 class="section-title">
                            {{ $t('orderDetail.vendor') || 'Vendor' }}
                        </h3>
                        <p class="vendor-name">
                            {{ getOrderDetails.vendor_name }}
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
                                        getOrderDetails.contact_phone || '—'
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
                                        getOrderDetails.contact_email || '—'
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
                                            getOrderDetails.billing_subtotal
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
                                            getOrderDetails.billing_total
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
                                    getOrderDetails.billing_city || '—'
                                }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">{{
                                    $t('country') || 'Country'
                                }}</span>
                                <span class="info-value">{{
                                    getOrderDetails.billing_country || '—'
                                }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">{{
                                    $t('orderDetail.paymentMethod') ||
                                        'Payment Method'
                                }}</span>
                                <span class="info-value">{{
                                    getOrderDetails.payment_method || '—'
                                }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">{{
                                    $t('orderDetail.orderDate') || 'Order Date'
                                }}</span>
                                <span class="info-value">{{
                                    formatDate(getOrderDetails.created_at)
                                }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tracking -->
                    <div
                        v-if="getOrderDetails.track_url"
                        class="card card__pad"
                    >
                        <nuxt-link
                            :to="
                                '/pages/orders/tracking/' +
                                    getTrackID(getOrderDetails?.track_url)
                            "
                            class="btn btn--primary btn--block"
                        >
                            {{ $t('orderDetail.trackOrder') || 'Track Order' }}
                        </nuxt-link>
                    </div>

                    <!-- Bank Transfer Proof Card -->
                    <div
                        v-if="
                            getOrderDetails.payment_method === 'bank_transfer'
                        "
                        class="card card__pad"
                    >
                        <h3 class="section-title">
                            {{ $t('transferProofTitle') || 'Proof of Payment' }}
                        </h3>

                        <!-- Already uploaded -->
                        <div v-if="getOrderDetails.transfer_proof">
                            <div class="proof-uploaded-row">
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="#27ae60"
                                    stroke-width="2"
                                >
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                                <span
                                    class="proof-status-text proof-status-text--done"
                                >
                                    {{
                                        $t('proofUploaded') ||
                                            'Payment proof uploaded.'
                                    }}
                                </span>
                            </div>
                            <a
                                v-if="
                                    typeof getOrderDetails.transfer_proof ===
                                        'string'
                                "
                                :href="getOrderDetails.transfer_proof"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="proof-view-link"
                            >
                                {{ $t('viewProof') || 'View Receipt' }}
                            </a>
                            <!-- Hidden input for replace -->
                            <input
                                ref="proofReplaceInput"
                                type="file"
                                accept=".jpg,.jpeg,.png,.pdf"
                                style="display: none;"
                                @change="handleProofFileChange"
                            />
                            <button
                                type="button"
                                class="btn btn--outline btn--sm proof-replace-btn"
                                :disabled="uploadingProof"
                                @click="$refs.proofReplaceInput.click()"
                            >
                                {{ $t('replaceProof') || 'Replace Proof' }}
                            </button>
                        </div>

                        <!-- Not yet uploaded -->
                        <div v-else>
                            <div class="proof-uploaded-row">
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="#e6a817"
                                    stroke-width="2"
                                >
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                                <span
                                    class="proof-status-text proof-status-text--pending"
                                >
                                    {{
                                        $t('pendingProofBadge') ||
                                            'Awaiting Payment Proof'
                                    }}
                                </span>
                            </div>
                            <p class="proof-hint-text">
                                {{
                                    $t('proofNotUploaded') ||
                                        'No payment proof uploaded yet.'
                                }}
                            </p>

                            <!-- Hidden file input -->
                            <input
                                ref="proofInput"
                                type="file"
                                accept=".jpg,.jpeg,.png,.pdf"
                                style="display: none;"
                                @change="handleProofFileChange"
                            />

                            <!-- File selected preview -->
                            <div
                                v-if="proofFileName"
                                class="proof-file-preview"
                            >
                                <svg
                                    width="13"
                                    height="13"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="#27ae60"
                                    stroke-width="2"
                                >
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                                <span class="proof-file-name">{{
                                    proofFileName
                                }}</span>
                                <button
                                    type="button"
                                    class="proof-remove-btn"
                                    @click="removeProofFile"
                                >
                                    <svg
                                        width="13"
                                        height="13"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <line x1="18" y1="6" x2="6" y2="18" />
                                        <line x1="6" y1="6" x2="18" y2="18" />
                                    </svg>
                                </button>
                            </div>

                            <p v-if="proofFileError" class="proof-error-text">
                                {{ proofFileError }}
                            </p>

                            <div class="proof-actions">
                                <button
                                    v-if="!proofFileName"
                                    type="button"
                                    class="btn btn--outline btn--sm"
                                    @click="$refs.proofInput.click()"
                                >
                                    <svg
                                        width="14"
                                        height="14"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"
                                        />
                                        <polyline points="17 8 12 3 7 8" />
                                        <line x1="12" y1="3" x2="12" y2="15" />
                                    </svg>
                                    {{
                                        $t('uploadProofNow') ||
                                            'Upload Proof Now'
                                    }}
                                </button>
                                <button
                                    v-if="proofFileName"
                                    type="button"
                                    class="btn btn--primary btn--sm"
                                    :disabled="uploadingProof"
                                    @click="submitProof"
                                >
                                    <span v-if="uploadingProof">{{
                                        $t('uploadingProof') || 'Uploading...'
                                    }}</span>
                                    <span v-else>{{
                                        $t('uploadProof') || 'Upload Proof'
                                    }}</span>
                                </button>
                            </div>
                            <p class="proof-hint-text proof-hint-text--small">
                                {{
                                    $t('transferProofFileTypes') ||
                                        'JPG, PNG or PDF — max 5 MB'
                                }}
                            </p>
                        </div>
                    </div>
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
    name: 'OrderDetail',
    components: {
        CurrencySymbol
    },
    data() {
        return {
            baseUrl: baseUrl,
            uploadingProof: false,
            proofFile: null,
            proofFileName: '',
            proofFileError: ''
        };
    },
    mounted() {
        this.fetchOrderDetails(this.$route.params.slug);
    },
    computed: {
        ...mapGetters('orders', ['getOrderDetails'])
    },
    methods: {
        ...mapActions('orders', ['fetchOrderDetails', 'uploadTransferProof']),
        handleProofFileChange(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
            if (!allowedTypes.includes(file.type)) {
                this.proofFileError =
                    this.$t('proofFileTypeInvalid') ||
                    'Only JPG, PNG, or PDF files are accepted.';
                e.target.value = '';
                return;
            }
            const maxBytes = 5 * 1024 * 1024;
            if (file.size > maxBytes) {
                this.proofFileError =
                    this.$t('proofFileTooLarge') || 'File exceeds 5 MB limit.';
                e.target.value = '';
                return;
            }
            this.proofFileError = '';
            this.proofFile = file;
            this.proofFileName = file.name;
        },
        removeProofFile() {
            this.proofFile = null;
            this.proofFileName = '';
            this.proofFileError = '';
            if (this.$refs.proofInput) this.$refs.proofInput.value = '';
        },
        submitProof() {
            if (!this.proofFile) return;
            this.uploadingProof = true;
            this.uploadTransferProof({
                orderId: this.$route.params.slug,
                file: this.proofFile
            })
                .then(() => {
                    this.$vToastify.success(
                        this.$t('uploadProofSuccess') ||
                            'Payment proof uploaded successfully.'
                    );
                    this.proofFile = null;
                    this.proofFileName = '';
                    if (this.$refs.proofInput) this.$refs.proofInput.value = '';
                })
                .catch(() => {
                    this.$vToastify.error(
                        this.$t('uploadProofFailed') ||
                            'Failed to upload proof. Please try again.'
                    );
                })
                .finally(() => {
                    this.uploadingProof = false;
                });
        },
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
        getTrackID(url) {
            if (!url) return '';
            return url.substring(url.lastIndexOf('/') + 1);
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

.page__header-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
}

.header-left {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.page__title {
    font-size: 32px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0;
    line-height: 1.2;
}

.page__sub {
    font-size: 14px;
    color: var(--sub, #666);
    margin: 0;
    line-height: 1.6;
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.page__sub strong,
.doc-number {
    color: #29265f;
    font-weight: 700;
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

/* Content Grid */
.content-grid {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 32px;
}

.content-col-main {
    display: flex;
    flex-direction: column;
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

/* Products List */
.products-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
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
}

.btn--outline {
    background: #fff;
    color: #29265f;
    border-color: #29265f;
}

.btn--outline:hover {
    background: #f0effe;
}

.btn--sm {
    padding: 7px 14px;
    font-size: 13px;
    min-height: 34px;
}

.btn--sm:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Transfer Proof Card */
.proof-uploaded-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
}

.proof-status-text {
    font-size: 13px;
    font-weight: 600;
}

.proof-status-text--done {
    color: #27ae60;
}

.proof-status-text--pending {
    color: #c47a00;
}

.proof-view-link {
    display: inline-block;
    font-size: 12px;
    color: #29265f;
    text-decoration: underline;
    margin-bottom: 8px;
}

.proof-replace-btn {
    display: block;
    margin-top: 4px;
}

.proof-hint-text {
    font-size: 12px;
    color: var(--sub, #666);
    margin: 0 0 8px;
    line-height: 1.5;
}

.proof-hint-text--small {
    font-size: 11px;
    margin-top: 6px;
}

.proof-file-preview {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 7px 10px;
    background: #f0f7f0;
    border: 1px solid #c3e6c3;
    border-radius: 4px;
    margin-bottom: 8px;
}

.proof-file-name {
    flex: 1;
    font-size: 12px;
    color: #1a7a1a;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.proof-remove-btn {
    background: none;
    border: none;
    padding: 0;
    cursor: pointer;
    color: var(--sub, #666);
    line-height: 1;
}

.proof-error-text {
    font-size: 11px;
    color: #e53e3e;
    margin: 0 0 8px;
}

.proof-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 4px;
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

    .page__header-top {
        gap: 16px;
        align-items: flex-start;
    }

    .header-left {
        gap: 6px;
    }

    .page__title {
        font-size: 24px;
    }

    .page__sub {
        font-size: 13px;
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

    .breadcrumb {
        flex-wrap: wrap;
        gap: 6px;
    }

    .breadcrumb-item {
        font-size: 12px;
    }
}

@media (max-width: 640px) {
    .page__header-top {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

    .header-left {
        width: 100%;
    }

    .order-status-badge {
        font-size: 12px;
        padding: 5px 10px;
        align-self: flex-start;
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
}
</style>
