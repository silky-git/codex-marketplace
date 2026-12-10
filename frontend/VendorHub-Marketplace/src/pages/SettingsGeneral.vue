<template>
  <div class="sg-wrap a3">

    <!-- ── Company Section ── -->
    <div class="sg-section">
      <div class="sg-section-head">
        <h2 class="sg-section-title">Company</h2>
      </div>

      <div class="sg-group">
        <div class="sg-group-label">General</div>
        <div class="sg-group-sub">This information is visible in the records you create.</div>
        <div class="sg-divider"></div>

        <!-- Name + Logo row -->
        <div class="sg-row-logo">
          <div class="sg-col">
            <div class="sg-field">
              <div class="sg-label">Name <span class="sg-req">*</span></div>
              <input v-model="form.name" class="sg-input" type="text" placeholder="Enter company name" />
            </div>

            <div class="sg-field">
              <div class="sg-label">Email <span class="sg-req">*</span></div>
              <input v-model="form.email" class="sg-input" type="email" placeholder="Enter Email" />
            </div>

            <div class="sg-field">
              <div class="sg-label">Phone</div>
              <input v-model="form.phone" class="sg-input" type="tel" placeholder="Enter Phone" />
            </div>

            <div class="sg-field">
              <div class="sg-label">VAT Number</div>
              <input v-model="form.vatNumber" class="sg-input" type="text" placeholder="Enter VAT Number" />
            </div>

            <div class="sg-field">
              <div class="sg-label">CR Number</div>
              <input v-model="form.crNumber" class="sg-input" type="text" placeholder="Enter CR Number" />
            </div>
          </div>

          <!-- Logo upload -->
          <div class="sg-logo-col">
            <div class="sg-label">Logo</div>
            <div class="sg-logo-box" @click="triggerLogoUpload" @dragover.prevent @drop.prevent="handleLogoDrop">
              <img v-if="logoPreview" :src="logoPreview" class="sg-logo-img" alt="Company logo" />
              <div v-else class="sg-logo-placeholder">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--text3)" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span>Upload logo</span>
              </div>
              <input ref="logoInput" type="file" accept="image/*" class="sg-file-input" @change="handleLogoChange" />
            </div>
            <div class="sg-logo-hint">PNG, JPG up to 2MB</div>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Minimum Order Amount ── -->
    <div class="sg-section">
      <div class="sg-group">
        <div class="sg-group-label">Minimum order amount</div>
        <div class="sg-group-sub">you can change minimum order amount</div>
        <div class="sg-divider"></div>

        <div class="sg-field sg-field-half">
          <div class="sg-label">minimum order amount <span class="sg-req">*</span></div>
          <div class="sg-input-prefix-wrap">
            <span class="sg-prefix">SAR</span>
            <input v-model.number="form.minOrderAmount" class="sg-input sg-input-prefixed" type="number" min="0" placeholder="Enter minimum order amount" />
          </div>
        </div>
      </div>
    </div>

    <!-- ── Shipping Fees ── -->
    <div class="sg-section">
      <div class="sg-group">
        <div class="sg-group-label">Shipping Fees</div>
        <div class="sg-group-sub">Fixed shipping fee per vendor (applied once per order).</div>
        <div class="sg-divider"></div>

        <div class="sg-field sg-field-half">
          <div class="sg-label">Shipping Fees <span class="sg-req">*</span></div>
          <div class="sg-input-prefix-wrap">
            <span class="sg-prefix">SAR</span>
            <input v-model.number="form.shippingFee" class="sg-input sg-input-prefixed" type="number" min="0" placeholder="Enter Shipping Fees" />
          </div>
        </div>
      </div>
    </div>

    <!-- ── Address ── -->
    <div class="sg-section">
      <div class="sg-group">
        <div class="sg-group-label">Address</div>
        <div class="sg-group-sub">The address will be used in the invoices, bills, and other records that you issue.</div>
        <div class="sg-divider"></div>

        <div class="sg-field">
          <div class="sg-label">Address</div>
          <textarea v-model="form.address" class="sg-input sg-textarea" rows="3" placeholder="Enter full address"></textarea>
        </div>

        <div class="sg-grid2">
          <div class="sg-field">
            <div class="sg-label">Town / City</div>
            <input v-model="form.city" class="sg-input" type="text" placeholder="Enter Town / City" />
          </div>
          <div class="sg-field">
            <div class="sg-label">Postal / Zip Code</div>
            <input v-model="form.postalCode" class="sg-input" type="text" placeholder="Enter Postal / Zip Code" />
          </div>
          <div class="sg-field">
            <div class="sg-label">Province / State</div>
            <input v-model="form.province" class="sg-input" type="text" placeholder="Enter Province / State" />
          </div>
          <div class="sg-field">
            <div class="sg-label">Top Company Category <span class="sg-req">*</span></div>
            <select v-model="form.topCategory" class="sg-input sg-select">
              <option value="">Select category</option>
              <option value="Retail">Retail</option>
              <option value="Wholesale">Wholesale</option>
              <option value="Manufacturing">Manufacturing</option>
              <option value="Services">Services</option>
              <option value="Technology">Technology</option>
              <option value="Healthcare">Healthcare</option>
              <option value="Construction">Construction</option>
            </select>
          </div>
          <div class="sg-field">
            <div class="sg-label">Company Category <span class="sg-req">*</span></div>
            <select v-model="form.companyCategory" class="sg-input sg-select">
              <option value="">Select category</option>
              <option value="Other">Other</option>
              <option value="Trading">Trading</option>
              <option value="B2B">B2B</option>
              <option value="B2C">B2C</option>
              <option value="Mixed">Mixed</option>
            </select>
          </div>
          <div class="sg-field">
            <div class="sg-label">Country <span class="sg-req">*</span></div>
            <select v-model="form.country" class="sg-input sg-select">
              <option value="Saudi Arabia">Saudi Arabia</option>
              <option value="UAE">United Arab Emirates</option>
              <option value="Kuwait">Kuwait</option>
              <option value="Qatar">Qatar</option>
              <option value="Bahrain">Bahrain</option>
              <option value="Oman">Oman</option>
              <option value="Jordan">Jordan</option>
              <option value="Egypt">Egypt</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Bottom actions ── -->
    <div class="sg-footer">
      <button class="sg-btn-cancel" type="button" @click="cancel">Cancel</button>
      <button class="sg-btn-save" type="button" @click="save">
        <svg v-if="saving" class="sg-spinner" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
        {{ saving ? 'Saving…' : 'Save' }}
      </button>
    </div>

    <!-- Saved toast -->
    <transition name="sg-toast">
      <div v-if="savedToast" class="sg-toast">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0AA96A" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11 14 15 10"/></svg>
        Settings saved successfully
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { t } from '../i18n'
import { lang } from '../store/lang'

function tr(k) { return t(lang.value, k) }

const logoInput = ref(null)
const logoPreview = ref(null)
const saving = ref(false)
const savedToast = ref(false)

const form = reactive({
  name: 'XLK Steel',
  email: '',
  phone: '',
  vatNumber: '1003040034343',
  crNumber: '',
  minOrderAmount: null,
  shippingFee: null,
  address: 'Riyadh, 29 road, ko #094',
  city: '',
  postalCode: '',
  province: '',
  topCategory: 'Retail',
  companyCategory: 'Other',
  country: 'Saudi Arabia',
})

function triggerLogoUpload() {
  logoInput.value?.click()
}
function handleLogoChange(e) {
  const file = e.target.files[0]
  if (file) logoPreview.value = URL.createObjectURL(file)
}
function handleLogoDrop(e) {
  const file = e.dataTransfer.files[0]
  if (file && file.type.startsWith('image/')) logoPreview.value = URL.createObjectURL(file)
}

function save() {
  saving.value = true
  setTimeout(() => {
    saving.value = false
    savedToast.value = true
    setTimeout(() => { savedToast.value = false }, 2500)
  }, 800)
}

function cancel() {
  // Navigate back or reset — frontend demo
}
</script>

<style scoped>
.sg-wrap {
  max-width: 860px;
  padding-bottom: 60px;
}

/* ── Sections ── */
.sg-section {
  margin-bottom: 28px;
}
.sg-section-head {
  margin-bottom: 6px;
}
.sg-section-title {
  font-family: var(--font-display);
  font-size: 22px;
  font-weight: 700;
  color: var(--blue-mid);
  margin: 0;
}

.sg-group {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 20px 24px 24px;
  box-shadow: 0 1px 4px rgba(0,0,0,.04);
}
.sg-group-label {
  font-family: var(--font-display);
  font-size: 15px;
  font-weight: 700;
  color: var(--text1);
  margin-bottom: 3px;
}
.sg-group-sub {
  font-size: 13px;
  color: var(--text3);
  margin-bottom: 14px;
}
.sg-divider {
  border: none;
  border-top: 1px solid var(--border);
  margin-bottom: 20px;
}

/* ── Name + Logo two-col ── */
.sg-row-logo {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 28px;
  align-items: start;
}

.sg-col { display: flex; flex-direction: column; }

/* Logo upload */
.sg-logo-col {
  display: flex;
  flex-direction: column;
  gap: 6px;
  min-width: 140px;
}
.sg-logo-box {
  width: 140px;
  height: 110px;
  border: 1.5px dashed var(--border);
  border-radius: 12px;
  background: #F7F9FC;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  overflow: hidden;
  position: relative;
  transition: border-color .18s, background .18s;
}
.sg-logo-box:hover {
  border-color: rgba(19,79,136,.4);
  background: #EBF4FF;
}
.sg-logo-img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  padding: 8px;
}
.sg-logo-placeholder {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  color: var(--text3);
  font-size: 12px;
  font-weight: 500;
}
.sg-file-input {
  position: absolute;
  inset: 0;
  opacity: 0;
  cursor: pointer;
  width: 100%;
  height: 100%;
}
.sg-logo-hint {
  font-size: 11px;
  color: var(--text3);
  text-align: center;
}

/* ── Fields ── */
.sg-field {
  display: flex;
  flex-direction: column;
  gap: 5px;
  margin-bottom: 14px;
}
.sg-field:last-child { margin-bottom: 0; }

.sg-field-half { max-width: 380px; }

.sg-label {
  font-size: 12.5px;
  font-weight: 600;
  color: var(--text2);
}
.sg-req { color: #e53935; }

.sg-input {
  height: 42px;
  border-radius: 10px;
  border: 1px solid var(--border);
  background: #fff;
  padding: 0 13px;
  font-size: 13.5px;
  color: var(--text1);
  outline: none;
  font-family: var(--font-body);
  transition: border-color .18s, box-shadow .18s;
  width: 100%;
  box-sizing: border-box;
}
.sg-input:focus {
  border-color: rgba(19,79,136,.45);
  box-shadow: 0 0 0 3px rgba(19,79,136,.1);
}
.sg-textarea {
  height: auto;
  padding: 10px 13px;
  resize: vertical;
  min-height: 80px;
}
.sg-select {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23888' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 13px center;
  cursor: pointer;
  padding-right: 36px;
}

/* SAR prefix */
.sg-input-prefix-wrap {
  position: relative;
  display: flex;
  align-items: center;
}
.sg-prefix {
  position: absolute;
  left: 13px;
  font-size: 12.5px;
  font-weight: 700;
  color: var(--text3);
  pointer-events: none;
  z-index: 1;
}
.sg-input-prefixed {
  padding-left: 48px;
}

/* 2-col grid */
.sg-grid2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 14px 20px;
}
@media (max-width: 640px) {
  .sg-grid2 { grid-template-columns: 1fr; }
  .sg-row-logo { grid-template-columns: 1fr; }
  .sg-logo-col { flex-direction: row; align-items: center; gap: 14px; }
}

/* ── Footer actions ── */
.sg-footer {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 12px;
  padding: 20px 0 4px;
  border-top: 1px solid var(--border);
  margin-top: 4px;
}
.sg-btn-cancel {
  padding: 10px 24px;
  border-radius: 10px;
  border: 1px solid var(--border);
  background: var(--card);
  font-size: 13.5px;
  font-weight: 600;
  color: var(--text2);
  cursor: pointer;
  transition: all .17s;
  font-family: var(--font-body);
}
.sg-btn-cancel:hover { background: #F2F4FB; }
.sg-btn-save {
  display: flex;
  align-items: center;
  gap: 7px;
  padding: 10px 28px;
  border-radius: 10px;
  border: none;
  background: linear-gradient(135deg, #134F88 0%, #1A6BAD 100%);
  color: #fff;
  font-size: 13.5px;
  font-weight: 700;
  cursor: pointer;
  transition: filter .18s, box-shadow .18s, transform .15s;
  box-shadow: 0 2px 8px rgba(19,79,136,.28);
  font-family: var(--font-body);
}
.sg-btn-save:hover { filter: brightness(1.07); transform: translateY(-1px); box-shadow: 0 4px 14px rgba(19,79,136,.35); }

/* Spinner */
.sg-spinner {
  width: 14px;
  height: 14px;
  animation: spin .7s linear infinite;
  flex-shrink: 0;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Toast */
.sg-toast {
  position: fixed;
  bottom: 28px;
  right: 28px;
  display: flex;
  align-items: center;
  gap: 9px;
  background: #fff;
  border: 1px solid #B7EDD6;
  border-radius: 12px;
  padding: 13px 20px;
  font-size: 13px;
  font-weight: 600;
  color: #0AA96A;
  box-shadow: 0 8px 24px rgba(0,0,0,.12);
  z-index: 999;
}
.sg-toast-enter-active, .sg-toast-leave-active { transition: all .35s cubic-bezier(.22,1,.36,1); }
.sg-toast-enter-from, .sg-toast-leave-to { opacity: 0; transform: translateY(16px); }
</style>
