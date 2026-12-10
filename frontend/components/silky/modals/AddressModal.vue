<template>
  <div class="modal" :class="{ open: showModal }" @click.self="closeModal">
    <div class="modal__panel">
      <div class="modal__head">
        <div>
          <h3>{{ t('addressTitle') }}</h3>
          <p>{{ t('addressSub') }}</p>
        </div>
        <button class="x" @click="closeModal" aria-label="Close">×</button>
      </div>

      <div class="modal__body">
        <div
          v-for="address in addresses"
          :key="address.id"
          class="card"
          style="margin-bottom: 10px; padding: 12px; border-radius: 16px;"
          :style="{ borderColor: selectedAddress?.id === address.id ? 'rgba(36,91,255,.45)' : '#E5E7EB', background: selectedAddress?.id === address.id ? '#EEF2FF' : '#fff' }"
        >
          <div style="display: flex; justify-content: space-between; gap: 10px; align-items: flex-start; flex-wrap: wrap;">
            <div>
              <div style="font-weight: 900;">{{ getName(address.name) }}</div>
              <div style="color: #6B7280; font-size: 12px; margin-top: 4px;">{{ getName(address.details) }}</div>
            </div>
            <button class="btn btn--secondary btn--sm" @click="pick(address)">{{ $i18n.locale === 'ar' ? 'اختيار' : 'Select' }}</button>
          </div>
        </div>
      </div>

      <div class="modal__foot">
        <button class="btn btn--ghost" @click="closeModal">{{ t('cancel') }}</button>
        <button class="btn btn--primary" @click="closeModal">{{ t('done') }}</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'AddressModal',
  data() {
    return {
      showModal: false,
      selectedAddress: null,
      addresses: [
        {
          id: 'a1',
          name: { en: 'Warehouse 1', ar: 'المستودع 1' },
          details: { en: 'Riyadh • As Sulaymaniyah • 18th St • B12', ar: 'الرياض • السليمانية • شارع 18 • مبنى B12' }
        },
        {
          id: 'a2',
          name: { en: 'Retail Store 2', ar: 'الفرع 2' },
          details: { en: 'Dammam • Al Faisaliyah • King Rd • B5', ar: 'الدمام • الفيصلية • طريق الملك • مبنى B5' }
        },
        {
          id: 'a3',
          name: { en: 'Logistics Partner 1', ar: 'شريك لوجستي 1' },
          details: { en: 'Jeddah • Al Hamra • Corniche • Dock 3', ar: 'جدة • الحمراء • الكورنيش • رصيف 3' }
        }
      ]
    }
  },
  methods: {
    t(key) {
      return this.$i18n.t(key) || key
    },
    getName(obj) {
      if (!obj) return ''
      return typeof obj === 'string' ? obj : (obj[this.$i18n.locale] || obj.en || '')
    },
    pick(address) {
      this.selectedAddress = address
      this.$toast.show('Address selected')
    },
    closeModal() {
      this.showModal = false
    },
    openModal() {
      this.showModal = true
    }
  }
}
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
  background: #FFFFFF;
  border: 1px solid #E5E7EB;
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
  color: #6B7280;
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
  border-top: 1px solid #E5E7EB;
  background: #fff;
}

.x {
  border: 0;
  background: transparent;
  color: #6B7280;
  font-size: 20px;
  cursor: pointer;
  padding: 0;
}

.card {
  background: #FFFFFF;
  border: 1px solid #E5E7EB;
  border-radius: 16px;
  box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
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
  background: #0324A5;
  color: #fff;
}

.btn--primary:hover {
  background: #03208E;
}

.btn--secondary {
  border-color: rgba(36, 91, 255, 0.35);
  color: #245BFF;
  background: #fff;
}

.btn--secondary:hover {
  background: #EEF2FF;
}

.btn--ghost {
  background: #F3F4F6;
  color: #111827;
  border-color: #E5E7EB;
}

.btn--ghost:hover {
  background: #E9EEF5;
}

.btn--sm {
  height: 34px;
  font-size: 12px;
  border-radius: 10px;
}
</style>
