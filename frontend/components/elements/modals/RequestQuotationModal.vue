<template>
    <div class="modal__wrapper">
        <div class="modal__panel">
            <div class="modal__head">
                <div>
                    <h3>
                        {{
                            $t('ecommerce.requestForQuotation') ||
                                'Request for Quotation'
                        }}
                    </h3>
                    <p>
                        {{
                            $t('rfqModalSub') ||
                                'Get a quote for your required quantity'
                        }}
                    </p>
                </div>
                <button class="x" @click="$emit('close')" aria-label="Close">
                    ×
                </button>
            </div>

            <form @submit.prevent="submitQuotation" class="modal__body">
                <!-- Product Info Card -->
                <div
                    class="card"
                    style="padding: 12px; border-radius: 16px; background: #F8FAFC; margin-bottom: 12px;"
                >
                    <div style="font-weight: 900;">{{ product.name }}</div>
                    <div
                        style="color: #6B7280; font-size: 12px; margin-top: 4px;"
                    >
                        {{ $t('Vendor') }}: {{ product.company_name || 'N/A' }}
                        <span v-if="product.moq">
                            • {{ $t('moq') }} {{ product.moq }}</span
                        >
                    </div>
                </div>

                <!-- Form Fields -->
                <div
                    style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;"
                >
                    <div class="field">
                        <label
                            >{{ $t('ecommerce.quantity') || 'Quantity' }}
                            <span style="color: red;">*</span></label
                        >
                        <input
                            v-model.number="quantity"
                            class="input"
                            type="number"
                            :min="product.minimum_quantity || product.moq || 1"
                            :max="
                                product.maximum_quantity || product.stock || 999
                            "
                            required
                            @input="validateQuantity"
                        />
                    </div>
                    <div class="field">
                        <label>{{ $t('targetDate') || 'Target Date' }}</label>
                        <input
                            v-model="deliveryDate"
                            class="input"
                            type="date"
                        />
                    </div>
                </div>

                <div class="field" style="margin-bottom: 0;">
                    <label>{{ $t('notes') || 'Notes' }}</label>
                    <textarea
                        v-model="notes"
                        class="input"
                        :placeholder="
                            $t('notesPh') || 'Add any additional notes...'
                        "
                        style="min-height: 80px; resize: vertical;"
                    ></textarea>
                </div>

                <!-- Error Message -->
                <div
                    v-if="error"
                    style="margin-top: 12px; padding: 12px; background: #FEE2E2; border-radius: 8px; color: #DC2626; font-size: 13px;"
                >
                    {{ error }}
                </div>

                <!-- Loading State -->
                <div
                    v-if="loading"
                    style="margin-top: 12px; padding: 12px; background: #EFF6FF; border-radius: 8px; color: #29265f; font-size: 13px;"
                >
                    <span
                        class="spinner-border spinner-border-sm"
                        style="margin-right: 8px;"
                        role="status"
                        aria-hidden="true"
                    ></span>
                    {{ $t('ecommerce.processing') || 'Processing...' }}
                </div>
            </form>

            <div class="modal__foot">
                <button
                    type="button"
                    class="btn btn--ghost"
                    @click="$emit('close')"
                >
                    {{ $t('cancel') || 'Cancel' }}
                </button>
                <button
                    type="button"
                    class="btn btn--primary"
                    @click="submitQuotation"
                    :disabled="loading"
                >
                    {{ $t('rfqSend') || 'Send RFQ' }}
                </button>
            </div>
        </div>
    </div>
</template>
<script>
import Repository, { baseUrl } from '~/repositories/repository.js';

export default {
    name: 'RequestQuotationModal',
    props: {
        product: {
            type: Object,
            required: true
        }
    },
    data() {
        return {
            quantity: 1,
            deliveryDate: '',
            notes: '',
            loading: false,
            error: null
        };
    },
    watch: {
        product: {
            handler(newProduct) {
                // Update quantity when product changes or is set
                if (newProduct) {
                    const minQty =
                        newProduct.moq || newProduct.minimum_quantity;
                    if (minQty) {
                        this.quantity = parseInt(minQty) || 1;
                    }
                }
            },
            immediate: true,
            deep: true
        }
    },
    methods: {
        validateQuantity() {
            const minQty =
                this.product.minimum_quantity || this.product.moq || 1;
            const maxQty =
                this.product.maximum_quantity || this.product.stock || 999;

            if (this.quantity < minQty) {
                this.quantity = minQty;
            } else if (this.quantity > maxQty) {
                this.quantity = maxQty;
            }
        },
        async submitQuotation() {
            if (!this.quantity || this.quantity < 1) {
                this.error =
                    this.$t('ecommerce.quantityRequired') ||
                    'Please enter a valid quantity';
                return;
            }

            this.loading = true;
            this.error = null;

            try {
                const formData = new FormData();
                formData.append('item_id', this.product.id);
                formData.append('quantity', this.quantity);
                formData.append('company_id', this.product.company_id);
                if (this.deliveryDate) {
                    formData.append('delivery_date', this.deliveryDate);
                }
                if (this.notes) {
                    formData.append('notes', this.notes);
                }

                const response = await Repository.post(
                    `${baseUrl}/api/marketplace/request-quotation`,
                    formData
                );

                if (response.data && response.data.success) {
                    this.$vToastify.success(
                        response.data.message ||
                            this.$t('ecommerce.quotationRequestSubmitted') ||
                            'Quotation request submitted successfully!'
                    );
                    this.$emit('close');
                    this.$emit('quotation-requested');
                } else {
                    this.error =
                        response.data?.message ||
                        this.$t('ecommerce.submissionFailed') ||
                        'Failed to submit quotation request';
                }
            } catch (error) {
                console.error('Error submitting quotation request:', error);
                this.error =
                    error.response?.data?.message ||
                    this.$t('ecommerce.error') ||
                    'An error occurred. Please try again.';
                this.$vToastify.error(this.error);
            } finally {
                this.loading = false;
            }
        }
    }
};
</script>

<style scoped>
.modal__wrapper {
    width: 100%;
    max-width: 760px;
    margin: 0 auto;
    padding: 0;
}

.modal {
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: rgba(11, 18, 32, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
}

.modal__panel {
    width: 100%;
    max-width: min(760px, 96vw);
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 20px;
    box-shadow: 0 14px 30px rgba(15, 23, 42, 0.16);
    overflow: hidden;
    direction: inherit;
}

.modal__head {
    padding: 18px 18px 12px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}

.modal__head h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
}

.modal__head p {
    margin: 6px 0 0;
    color: #6b7280;
    font-size: 12px;
}

.modal__body {
    padding: 0 18px 18px;
}

.modal__foot {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 18px 18px;
    border-top: 1px solid #e5e7eb;
    background: #fff;
}

.x {
    border: 0;
    background: transparent;
    color: #6b7280;
    font-size: 20px;
    cursor: pointer;
    padding: 0;
}

.x:hover {
    color: #111827;
}

.card {
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
}

.field {
    margin: 0 0 12px;
}

.field label {
    display: block;
    font-size: 12px;
    color: #6b7280;
    margin: 0 0 6px;
    font-weight: 700;
}

.input {
    width: 100%;
    height: 40px;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    background: #f3f4f6;
    padding: 0 12px;
    outline: none;
    font-family: inherit;
    font-size: 13px;
}

.input:focus {
    border-color: rgba(36, 91, 255, 0.45);
    background: #fff;
}

textarea.input {
    height: auto;
    padding: 12px;
    resize: vertical;
    min-height: 80px;
}

.btn {
    height: 40px;
    padding: 0 14px;
    border-radius: 12px;
    border: 1px solid transparent;
    background: transparent;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    font-weight: 800;
    font-size: 13px;
    transition: all 0.2s;
    font-family: inherit;
}

.btn--primary {
    background: #29265f;
    color: #fff;
}

.btn--primary:hover:not(:disabled) {
    background: #3e3c6f;
}

.btn--primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn--ghost {
    background: #f3f4f6;
    color: #111827;
    border-color: #e5e7eb;
}

.btn--ghost:hover {
    background: #e9eef5;
}

/* RTL Support */
[dir='rtl'] .modal__panel {
    direction: rtl;
}

[dir='rtl'] .modal__head {
    flex-direction: row;
}

[dir='rtl'] .modal__foot {
    flex-direction: row-reverse;
}

[dir='rtl'] .field label {
    text-align: right;
}

[dir='rtl'] .input {
    text-align: right;
}

[dir='rtl'] textarea.input {
    text-align: right;
}

/* Responsive adjustments for small screens */
@media (max-width: 768px) {
    .modal__wrapper {
        max-width: calc(100vw - 20px);
        padding: 0 10px;
    }

    .modal__panel {
        max-width: 100%;
        margin: 0 auto;
    }

    .modal__head {
        padding: 14px 14px 10px;
    }

    .modal__body {
        padding: 0 14px 14px;
    }

    .modal__foot {
        padding: 12px 14px 14px;
        flex-direction: column;
    }

    .btn {
        width: 100%;
    }
}
</style>
