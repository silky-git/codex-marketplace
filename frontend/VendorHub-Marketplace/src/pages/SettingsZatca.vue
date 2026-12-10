<template>
  <div class="zatca-wrap">
    <!-- Header -->
    <div class="zatca-header">
      <h1 class="zatca-title">zatca settings</h1>
      <p class="zatca-subtitle">Please fill in your data accurately to create certificates for your organization</p>
    </div>

    <!-- Form Card -->
    <div class="zatca-form-card">
      <div class="zatca-grid">
        <div class="field">
          <div class="zatca-label">Organization Name <span class="req">*</span></div>
          <input v-model="form.organizationName" class="zatca-input" type="text" />
        </div>
        <div class="field">
          <div class="zatca-label">commonName <span class="req">*</span></div>
          <input v-model="form.commonName" class="zatca-input" type="text" />
        </div>

        <div class="field">
          <div class="zatca-label">Organizational Unit Name <span class="req">*</span></div>
          <input v-model="form.orgUnitName" class="zatca-input" type="text" />
        </div>
        <div class="field">
          <div class="zatca-label">Email Address <span class="req">*</span></div>
          <input v-model="form.email" class="zatca-input" type="email" />
        </div>

        <div class="field">
          <div class="zatca-label">Tax Number <span class="req">*</span></div>
          <input v-model="form.taxNumber" class="zatca-input" type="text" />
        </div>
        <div class="field">
          <div class="zatca-label">OTP <span class="req">*</span></div>
          <input v-model="form.otp" class="zatca-input" type="text" />
        </div>

        <div class="field">
          <div class="zatca-label">Business Type</div>
          <select v-model="form.businessType" class="zatca-input zatca-select">
            <option value="both">Both B2B and B2C</option>
            <option value="b2b">B2B only</option>
            <option value="b2c">B2C only</option>
          </select>
        </div>
        <div class="field">
          <div class="zatca-label">Business Category <span class="req">*</span></div>
          <select v-model="form.businessCategory" class="zatca-input zatca-select">
            <option value="Trading">Trading</option>
            <option value="Services">Services</option>
            <option value="Manufacturing">Manufacturing</option>
            <option value="Mixed">Mixed</option>
          </select>
        </div>

        <div class="field">
          <div class="zatca-label">Registered Address <span class="req">*</span></div>
          <input v-model="form.registeredAddress" class="zatca-input" type="text" />
        </div>
        <div class="field">
          <div class="zatca-label">Street Name <span class="req">*</span></div>
          <input v-model="form.streetName" class="zatca-input" type="text" />
        </div>

        <div class="field">
          <div class="zatca-label">building Number <span class="req">*</span></div>
          <input v-model="form.buildingNumber" class="zatca-input" type="text" />
        </div>
        <div class="field">
          <div class="zatca-label">Postal Number <span class="req">*</span></div>
          <input v-model="form.postalNumber" class="zatca-input" type="text" />
        </div>

        <div class="field">
          <div class="zatca-label">city <span class="req">*</span></div>
          <input v-model="form.city" class="zatca-input" type="text" />
        </div>
        <div class="field">
          <div class="zatca-label">City Subdivision <span class="req">*</span></div>
          <input v-model="form.citySubdivision" class="zatca-input" type="text" />
        </div>

        <div class="field full-width">
          <div class="zatca-label">Plot Identification <span class="req">*</span></div>
          <input v-model="form.plotIdentification" class="zatca-input plot-input" type="text" />
        </div>
      </div>

      <div class="zatca-actions">
        <button class="btn-save" type="button" @click="save">Save and Update</button>
      </div>
    </div>

    <!-- Company Keys -->
    <div class="zatca-keys-card">
      <div class="keys-title">Company Keys</div>
      <div class="keys-table">
        <div class="keys-row">
          <div class="keys-label">ZATCA Environment</div>
          <div class="keys-value plain">{{ keys.environment }}</div>
        </div>
        <div class="keys-row">
          <div class="keys-label">CNF</div>
          <div class="keys-value mono">{{ keys.cnf }}</div>
        </div>
        <div class="keys-row">
          <div class="keys-label">public_key</div>
          <div class="keys-value mono">{{ keys.publicKey }}</div>
        </div>
        <div class="keys-row">
          <div class="keys-label">csr</div>
          <div class="keys-value mono">{{ keys.csr }}</div>
        </div>
        <div class="keys-row">
          <div class="keys-label">Production CSID</div>
          <div class="keys-value mono">{{ keys.productionCsid }}</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue'

const form = reactive({
  organizationName: 'شركة وني للتجارة',
  commonName: 'شركة وني للتجارة',
  orgUnitName: '5252',
  email: 'ceo@wesaksa.com',
  taxNumber: '310110808800003',
  otp: '153200',
  businessType: 'both',
  businessCategory: 'Trading',
  registeredAddress: 'Riyadh',
  streetName: 'AL Masani',
  buildingNumber: '4260',
  postalNumber: '74509',
  city: 'Riyadh',
  citySubdivision: 'Al Hamra',
  plotIdentification: '13217',
})

const keys = reactive({
  environment: 'production',
  cnf: 'CiAgICAgICAgb2lkX3NIY3Rpb24gPSBPSURzCiAgICAgICAgAgWyBPSURzIF0KICAgICAgICBjZXJOIFJSZlkY2RlTmFiZkYZT0gMS4zLjYuMS40LjEuNTM0NDAuMS4xLjEuMS4xLjEuMS4xLjEuMS4x...',
  publicKey: 'LS0tLS1CRUdJTiBQVUJMSUMgS0VZLS0tLS0KTUZdd0VBWUhLb1pJemowQ0FRWUZLNEVFQUFVRFFOQU5uVkdKWTFZVEdURFpGWjNHZFRSd1ltcGFkREpIYTJ...',
  csr: 'LS0tLS1CRUdJTiBDRVJUSUZJQ0FURSBSRVFVRVNULS0tLS0KTUlJQ3JREQ0NBWVFBd1c1TlExVkhRVFRFVlJVRjNkMlVuTFZyZkMyUlRERlpjMlJ0UkRKTGEyY3lXV3BaaH...',
  productionCsid: 'hQ9k103S6gZ+z+LmmPuvVvI2U5pL4K9w5EM44bIE7Mo=',
})

function save() {
  // Implement with secure backend endpoint
  // Never persist secrets from the client
}
</script>

<style scoped>
.zatca-wrap {
  padding: 28px 32px;
  max-width: 920px;
}

.zatca-header {
  margin-bottom: 20px;
}

.zatca-title {
  font-size: 22px;
  font-weight: 700;
  color: #134F88;
  margin: 0 0 5px 0;
  font-family: var(--font-display, inherit);
}

.zatca-subtitle {
  font-size: 13px;
  color: #555;
  margin: 0;
}

.zatca-form-card {
  background: #fff;
  border: 1px solid #E0E4F0;
  border-radius: 14px;
  padding: 24px;
  box-shadow: 0 1px 4px rgba(0,0,0,.06);
  margin-bottom: 20px;
}

.zatca-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 14px 24px;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.field.full-width {
  grid-column: 1 / -1;
}

.zatca-label {
  font-size: 12px;
  color: #555;
  font-weight: 600;
}

.req {
  color: #e53935;
}

.zatca-input {
  height: 40px;
  border-radius: 10px;
  border: 1px solid #D8DCE8;
  background: #F7F9FC;
  padding: 0 13px;
  font-size: 13.5px;
  color: #1a1a2e;
  outline: none;
  font-family: var(--font-body, inherit);
  transition: border-color .18s, box-shadow .18s, background .18s;
  width: 100%;
  box-sizing: border-box;
}

.zatca-input:focus {
  border-color: rgba(19,79,136,.45);
  background: #fff;
  box-shadow: 0 0 0 3px rgba(19,79,136,.1);
}

.zatca-select {
  appearance: none;
  -webkit-appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23888' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  background-color: #F7F9FC;
  cursor: pointer;
  padding-right: 32px;
}

.plot-input {
  max-width: 440px;
}

.zatca-actions {
  margin-top: 22px;
}

.btn-save {
  background: linear-gradient(135deg, #134F88 0%, #1A6BAD 100%);
  color: #fff;
  border: none;
  border-radius: 10px;
  padding: 10px 26px;
  font-size: 13.5px;
  font-weight: 600;
  cursor: pointer;
  transition: filter .18s, transform .15s, box-shadow .18s;
  box-shadow: 0 2px 8px rgba(19,79,136,.25);
  font-family: var(--font-body, inherit);
}

.btn-save:hover {
  filter: brightness(1.07);
  transform: translateY(-1px);
  box-shadow: 0 4px 14px rgba(19,79,136,.3);
}

/* Keys Card */
.zatca-keys-card {
  background: #fff;
  border: 1px solid #E0E4F0;
  border-radius: 14px;
  padding: 20px 24px;
  box-shadow: 0 1px 4px rgba(0,0,0,.06);
}

.keys-title {
  font-size: 14px;
  font-weight: 700;
  color: #1a1a2e;
  margin-bottom: 14px;
  font-family: var(--font-display, inherit);
}

.keys-table {
  border: 1px solid #E0E4F0;
  border-radius: 10px;
  overflow: hidden;
}

.keys-row {
  display: flex;
  align-items: stretch;
  border-bottom: 1px solid #EEF1F8;
}

.keys-row:last-child {
  border-bottom: none;
}

.keys-label {
  width: 180px;
  min-width: 180px;
  padding: 11px 16px;
  font-size: 12.5px;
  font-weight: 600;
  color: #444;
  background: #F7F9FC;
  border-right: 1px solid #E0E4F0;
  display: flex;
  align-items: center;
}

.keys-value {
  padding: 11px 16px;
  font-size: 12px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  flex: 1;
  display: flex;
  align-items: center;
}

.keys-value.plain {
  color: #444;
  font-size: 13px;
}

.keys-value.mono {
  color: #134F88;
  font-family: 'Courier New', monospace;
  font-size: 11.5px;
}
</style>
