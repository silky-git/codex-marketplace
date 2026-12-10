<template>
    <div class="modal" :class="{ open: showModal }" @click.self="closeModal">
        <div class="modal__panel">
            <div class="modal__head">
                <div>
                    <h3>{{ t('rfqModalTitle') }}</h3>
                    <p>{{ t('rfqModalSub') }}</p>
                </div>
                <button class="x" @click="closeModal" aria-label="Close">
                    ×
                </button>
            </div>

            <div class="modal__body">
                <div
                    class="card"
                    style="padding: 12px; border-radius: 16px; background: #F8FAFC;"
                >
                    <div style="font-weight: 900;">{{ rfqProduct }}</div>
                    <div
                        style="color: #6B7280; font-size: 12px; margin-top: 4px;"
                    >
                        {{ t('vendor') }}: {{ rfqVendor }} • {{ t('moq') }}
                        {{ rfqMOQ }}
                    </div>
                </div>

                <div
                    style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 12px;"
                >
                    <div class="field">
                        <label>{{ t('requestedQty') }}</label>
                        <input v-model="qty" class="input" />
                    </div>
                    <div class="field">
                        <label>{{ t('targetDate') }}</label>
                        <input v-model="date" class="input" type="date" />
                    </div>
                </div>

                <div class="field">
                    <label>{{ t('notes') }}</label>
                    <input
                        v-model="notes"
                        class="input"
                        :placeholder="t('notesPh')"
                    />
                </div>
            </div>

            <div class="modal__foot">
                <button class="btn btn--ghost" @click="closeModal">
                    {{ t('cancel') }}
                </button>
                <button class="btn btn--primary" @click="send">
                    {{ t('rfqSend') }}
                </button>
            </div>
        </div>
    </div>
</template>

<script>
import QuantityInput from '~/components/elements/QuantityInput';

export default {
    name: 'RFQModal',
    data() {
        return {
            showModal: false,
            qty: '1000',
            date: '',
            notes: '',
            rfqProduct: '-',
            rfqVendor: '-',
            rfqMOQ: '-'
        };
    },
    methods: {
        t(key) {
            return this.$i18n.t(key) || key;
        },
        send() {
            this.$toast.show('RFQ sent successfully');
            this.closeModal();
        },
        closeModal() {
            this.showModal = false;
            this.resetForm();
        },
        openModal(product, vendor) {
            const prod = this.$store.state.demo.products.find(
                p => p.id === product
            );
            const vend = this.$store.state.demo.vendors.find(
                v => v.id === vendor
            );

            if (prod) {
                this.rfqProduct =
                    typeof prod.name === 'string'
                        ? prod.name
                        : prod.name[this.$i18n.locale] || prod.name.en || '';
                this.rfqMOQ = prod.moq;
                // Set quantity to product's MOQ if available
                this.qty = prod.moq ? String(prod.moq) : '1000';
            }
            if (vend) {
                this.rfqVendor =
                    typeof vend.name === 'string'
                        ? vend.name
                        : vend.name[this.$i18n.locale] || vend.name.en || '';
            }

            this.showModal = true;
        },
        resetForm() {
            this.qty = '1000';
            this.date = '';
            this.notes = '';
        }
    }
};
</script>

<style scoped>
.modal {
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: rgba(11, 18, 32, 0.35);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 24px;
}

.modal.open {
    display: flex;
}

.modal__panel {
    width: min(760px, 96vw);
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 20px;
    box-shadow: 0 14px 30px rgba(15, 23, 42, 0.16);
    overflow: hidden;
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
    background: #0324a5;
    color: #fff;
}

.btn--primary:hover {
    background: #03208e;
}

.btn--ghost {
    background: #f3f4f6;
    color: #111827;
    border-color: #e5e7eb;
}

.btn--ghost:hover {
    background: #e9eef5;
}
</style>
