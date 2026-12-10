<template>
  <div class="cf-wrap">
    <div class="grad-bar a1"></div>
    <div class="ph a1">
      <div>
        <div class="ph-title">{{ isEdit ? 'Edit Contract' : 'Create Contract' }}</div>
        <div class="ph-sub">{{ isEdit ? 'Update contract details' : 'New contract record' }}</div>
      </div>
    </div>

    <!-- ── Contract Details ── -->
    <div class="cf-section a2">
      <div class="cf-section-title">Contract Details</div>
      <div class="cf-divider"></div>

      <!-- Subject -->
      <div class="cf-field" style="margin-bottom:20px;">
        <div class="cf-label">Subject <span class="cf-req">*</span></div>
        <input v-model="form.subject" class="cf-input" type="text" />
        <span v-if="errors.subject" class="cf-err">{{ errors.subject }}</span>
      </div>

      <!-- Description rich text -->
      <div class="cf-field" style="margin-bottom:22px;">
        <div class="cf-label">Description</div>
        <div class="cf-editor-wrap">
          <div class="cf-editor-toolbar">
            <select class="cf-toolbar-sel"><option>Normal</option><option>Heading 1</option><option>Heading 2</option></select>
            <div class="cf-sep"></div>
            <button type="button" title="Ordered list"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/><path d="M4 6h1v4"/><path d="M4 10h2"/></svg></button>
            <button type="button" title="Unordered list"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="9" y1="6" x2="20" y2="6"/><line x1="9" y1="12" x2="20" y2="12"/><line x1="9" y1="18" x2="20" y2="18"/><circle cx="4" cy="6" r="1" fill="currentColor"/><circle cx="4" cy="12" r="1" fill="currentColor"/><circle cx="4" cy="18" r="1" fill="currentColor"/></svg></button>
            <div class="cf-sep"></div>
            <button type="button" title="Bold"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><path d="M6 4h8a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/><path d="M6 12h9a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/></svg></button>
            <button type="button" title="Italic"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="19" y1="4" x2="10" y2="4"/><line x1="14" y1="20" x2="5" y2="20"/><line x1="15" y1="4" x2="9" y2="20"/></svg></button>
            <button type="button" title="Underline"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M6 3v7a6 6 0 0 0 12 0V3"/><line x1="4" y1="21" x2="20" y2="21"/></svg></button>
            <button type="button" title="Strikethrough"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M17.3 12H6.7"/><path d="M12 6C8.7 6 7 7.8 7 10c0 3.3 5 4 5 4"/></svg></button>
          </div>
          <textarea v-model="form.description" class="cf-textarea" rows="4" placeholder="Contract description…"></textarea>
        </div>
      </div>

      <!-- Row: Start Date · End Date · Contract Type · Contract Value -->
      <div class="cf-grid4" style="margin-bottom:18px;">
        <div class="cf-field">
          <div class="cf-label">Start Date <span class="cf-req">*</span></div>
          <input v-model="form.startDate" class="cf-input" type="text" placeholder="Select Date" />
          <span v-if="errors.startDate" class="cf-err">{{ errors.startDate }}</span>
        </div>
        <div class="cf-field">
          <div class="cf-label">End Date <span class="cf-req">*</span></div>
          <input v-model="form.endDate" class="cf-input" type="text" placeholder="Select Date" />
          <span v-if="errors.endDate" class="cf-err">{{ errors.endDate }}</span>
        </div>
        <div class="cf-field">
          <div class="cf-label">Contract Type <span class="cf-req">*</span></div>
          <div style="display:flex;gap:6px;">
            <select v-model="form.contractType" class="cf-input cf-select" style="flex:1;">
              <option value="">--</option>
              <option v-for="t in CONTRACT_TYPES" :key="t" :value="t">{{ t }}</option>
            </select>
            <button class="cf-add-btn" type="button">Add</button>
          </div>
          <span v-if="errors.contractType" class="cf-err">{{ errors.contractType }}</span>
        </div>
        <div class="cf-field">
          <div class="cf-label" style="display:flex;align-items:center;gap:5px;">
            Contract Value <span class="cf-req">*</span>
            <span class="cf-help" title="Total contract value">?</span>
          </div>
          <input v-model.number="form.contractValue" class="cf-input" type="number" min="0" />
          <span v-if="errors.contractValue" class="cf-err">{{ errors.contractValue }}</span>
        </div>
      </div>

      <!-- Row: Currency · Send Reminder · Notification Watchers · Reminder Days -->
      <div class="cf-grid4">
        <div class="cf-field">
          <div class="cf-label">Currency</div>
          <select v-model="form.currency" class="cf-input cf-select">
            <option v-for="c in CONTRACT_CURRENCIES" :key="c" :value="c">{{ c }}</option>
          </select>
        </div>
        <div class="cf-field">
          <div class="cf-label">Send Expiration Reminder</div>
          <div class="cf-radio-row">
            <label class="cf-radio"><input type="radio" :value="true" v-model="form.sendReminder" /> Yes</label>
            <label class="cf-radio"><input type="radio" :value="false" v-model="form.sendReminder" /> No</label>
          </div>
        </div>
        <div class="cf-field">
          <div class="cf-label">Notification Watchers</div>
          <select class="cf-input cf-select" v-model="form.notificationWatchers">
            <option value="">Nothing selected</option>
          </select>
        </div>
        <div class="cf-field">
          <div class="cf-label">Expiration Reminder (In Days) <span class="cf-req">*</span></div>
          <input v-model.number="form.reminderDays" class="cf-input" type="number" min="1" />
        </div>
      </div>
    </div>

    <!-- ── Tenant Details ── -->
    <div class="cf-section a3">
      <div class="cf-section-title">Tenant Details</div>
      <div class="cf-divider"></div>

      <!-- Tenant · Cell · Office Phone -->
      <div class="cf-grid3" style="margin-bottom:16px;">
        <div class="cf-field">
          <div class="cf-label">Tenant <span class="cf-req">*</span></div>
          <div style="display:flex;gap:6px;">
            <select v-model="form.tenantName" class="cf-input cf-select" style="flex:1;">
              <option value="">--</option>
              <option v-for="l in leads" :key="l.id" :value="l.name">{{ l.name }}</option>
            </select>
            <button class="cf-add-btn" type="button">Add</button>
          </div>
          <span v-if="errors.tenantName" class="cf-err">{{ errors.tenantName }}</span>
        </div>
        <div class="cf-field">
          <div class="cf-label">Cell</div>
          <input v-model="form.tenantCell" class="cf-input" type="tel" />
        </div>
        <div class="cf-field">
          <div class="cf-label">Office Phone Number</div>
          <input v-model="form.tenantOfficePhone" class="cf-input" type="tel" placeholder="e.g. +19876543" />
        </div>
      </div>

      <!-- City · State · Country · Postal code -->
      <div class="cf-grid4" style="margin-bottom:16px;">
        <div class="cf-field">
          <div class="cf-label">City</div>
          <input v-model="form.tenantCity" class="cf-input" type="text" placeholder="e.g. Hawthorne" />
        </div>
        <div class="cf-field">
          <div class="cf-label">State</div>
          <input v-model="form.tenantState" class="cf-input" type="text" placeholder="e.g. California" />
        </div>
        <div class="cf-field">
          <div class="cf-label">Country</div>
          <input v-model="form.tenantCountry" class="cf-input" type="text" />
        </div>
        <div class="cf-field">
          <div class="cf-label">Postal code</div>
          <input v-model="form.tenantPostalCode" class="cf-input" type="text" placeholder="e.g. 90250" />
        </div>
      </div>

      <!-- Alternate Address · Notes -->
      <div class="cf-grid2" style="margin-bottom:16px;">
        <div class="cf-field">
          <div class="cf-label">Alternate Address</div>
          <textarea v-model="form.tenantAlternateAddress" class="cf-input cf-textarea-sm" rows="3" placeholder="e.g. 132, My Street, Kingston, New York 12401"></textarea>
        </div>
        <div class="cf-field">
          <div class="cf-label">Notes</div>
          <textarea v-model="form.tenantNotes" class="cf-input cf-textarea-sm" rows="3"></textarea>
        </div>
      </div>

      <!-- Company Logo -->
      <div class="cf-field">
        <div class="cf-label">Company Logo</div>
        <div class="cf-logo-zone" @click="logoInput?.click()" @dragover.prevent @drop.prevent="handleLogoDrop">
          <img v-if="logoPreview" :src="logoPreview" class="cf-logo-img" alt="logo" />
          <div v-else class="cf-logo-placeholder">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--text3)" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            <span>Choose a file</span>
          </div>
          <input ref="logoInput" type="file" accept="image/*" style="display:none" @change="handleLogoChange" />
        </div>
      </div>
    </div>

    <!-- ── Footer ── -->
    <div class="cf-footer a4">
      <button class="btn ghost" type="button" @click="cancel">Cancel</button>
      <button class="btn pri" type="button" @click="submit">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
        {{ isEdit ? 'Update' : 'Save' }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { contractsStore } from '../store/contracts'
import { leadsStore } from '../store/leads'
import { CONTRACT_TYPES, CONTRACT_CURRENCIES } from '../data/contractsMock'

const router = useRouter()
const route = useRoute()
const isEdit = computed(() => !!route.params.id && route.path.includes('/edit'))
const existing = computed(() => isEdit.value ? contractsStore.getById(route.params.id) : null)

const leads = computed(() => leadsStore.items)
const logoInput = ref(null)
const logoPreview = ref(null)

const df = () => ({
  subject: '', description: '',
  startDate: '', endDate: '',
  contractType: '', contractValue: null,
  currency: 'SAR (SAR)', sendReminder: true, reminderDays: 1, notificationWatchers: '',
  tenantName: '', tenantCell: '', tenantOfficePhone: '',
  tenantCity: '', tenantState: '', tenantCountry: '', tenantPostalCode: '',
  tenantAlternateAddress: '', tenantNotes: '', tenantLogo: null, tenantCompany: '',
})

const form = reactive(existing.value ? { ...df(), ...existing.value } : df())
if (existing.value?.tenantLogo) logoPreview.value = existing.value.tenantLogo

const errors = reactive({ subject: '', startDate: '', endDate: '', contractType: '', contractValue: '', tenantName: '' })

function validate() {
  errors.subject      = form.subject.trim()        ? '' : 'Subject is required'
  errors.startDate    = form.startDate.trim()       ? '' : 'Start Date is required'
  errors.endDate      = form.endDate.trim()         ? '' : 'End Date is required'
  errors.contractType = form.contractType           ? '' : 'Contract Type is required'
  errors.contractValue= form.contractValue != null  ? '' : 'Contract Value is required'
  errors.tenantName   = form.tenantName             ? '' : 'Tenant is required'
  return !Object.values(errors).some(Boolean)
}

function handleLogoChange(e) {
  const file = e.target.files[0]
  if (file) { const r = new FileReader(); r.onload = ev => { logoPreview.value = ev.target.result; form.tenantLogo = ev.target.result }; r.readAsDataURL(file) }
}
function handleLogoDrop(e) {
  const file = e.dataTransfer.files[0]
  if (file?.type.startsWith('image/')) { const r = new FileReader(); r.onload = ev => { logoPreview.value = ev.target.result; form.tenantLogo = ev.target.result }; r.readAsDataURL(file) }
}

function submit() {
  if (!validate()) return
  // auto-fill tenant company from leads
  const lead = leads.value.find(l => l.name === form.tenantName)
  if (lead) form.tenantCompany = lead.company || lead.name
  isEdit.value ? contractsStore.update(Number(route.params.id), { ...form }) : contractsStore.add({ ...form })
  router.push('/contracts')
}
function cancel() { router.push('/contracts') }
</script>

<style scoped>
.cf-wrap{max-width:1100px;padding-bottom:60px;}
.cf-section{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:24px 28px;margin-bottom:18px;box-shadow:0 1px 4px rgba(0,0,0,.04);}
.cf-section-title{font-family:var(--font-display);font-size:18px;font-weight:700;color:var(--blue-mid);margin-bottom:14px;}
.cf-divider{border:none;border-top:1px solid var(--border);margin-bottom:22px;}
.cf-grid4{display:grid;grid-template-columns:repeat(4,1fr);gap:14px 20px;}
.cf-grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:14px 20px;}
.cf-grid2{display:grid;grid-template-columns:1fr 1fr;gap:14px 20px;}
@media(max-width:960px){.cf-grid4{grid-template-columns:1fr 1fr;}.cf-grid3{grid-template-columns:1fr 1fr;}}
@media(max-width:600px){.cf-grid4,.cf-grid3,.cf-grid2{grid-template-columns:1fr;}}
.cf-field{display:flex;flex-direction:column;gap:5px;}
.cf-label{font-size:12.5px;font-weight:600;color:var(--text2);}
.cf-req{color:#e53935;}
.cf-err{font-size:11.5px;color:#CF1020;}
.cf-help{width:16px;height:16px;border-radius:50%;background:#E5E7EB;display:inline-flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:var(--text3);cursor:help;}
.cf-input{height:42px;border-radius:9px;border:1px solid var(--border);background:#fff;padding:0 12px;font-size:13.5px;color:var(--text1);outline:none;font-family:var(--font-body);width:100%;box-sizing:border-box;transition:border-color .18s,box-shadow .18s;}
.cf-input:focus{border-color:rgba(19,79,136,.45);box-shadow:0 0 0 3px rgba(19,79,136,.1);}
.cf-select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 24 24' fill='none' stroke='%23888' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center;background-color:#fff;padding-right:30px;cursor:pointer;}
.cf-add-btn{height:42px;padding:0 16px;border-radius:9px;border:1px solid var(--border);background:#fff;font-size:13px;font-weight:600;color:var(--text2);cursor:pointer;white-space:nowrap;transition:all .15s;font-family:var(--font-body);}
.cf-add-btn:hover{background:#F2F4FB;}
.cf-radio-row{display:flex;align-items:center;gap:16px;height:42px;}
.cf-radio{display:flex;align-items:center;gap:6px;font-size:13px;cursor:pointer;}
.cf-radio input[type=radio]{accent-color:var(--blue-mid);width:15px;height:15px;}
.cf-editor-wrap{border:1px solid var(--border);border-radius:10px;overflow:hidden;}
.cf-editor-toolbar{display:flex;align-items:center;gap:3px;padding:7px 10px;border-bottom:1px solid var(--border);background:#FAFBFF;flex-wrap:wrap;}
.cf-editor-toolbar button{width:26px;height:26px;border-radius:6px;border:none;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text2);transition:background .15s;}
.cf-editor-toolbar button:hover{background:#F2F4FB;}
.cf-editor-toolbar button svg{width:13px;height:13px;stroke:currentColor;}
.cf-toolbar-sel{height:26px;border:1px solid var(--border);border-radius:6px;background:#fff;font-size:12px;font-family:var(--font-body);padding:0 6px;color:var(--text2);outline:none;cursor:pointer;}
.cf-sep{width:1px;height:18px;background:var(--border);margin:0 2px;}
.cf-textarea{width:100%;border:none;outline:none;padding:12px;font-size:13.5px;font-family:var(--font-body);color:var(--text1);resize:vertical;min-height:100px;box-sizing:border-box;}
.cf-textarea-sm{height:auto;padding:10px 12px;resize:vertical;min-height:80px;}
.cf-logo-zone{border:1.5px dashed var(--border);border-radius:10px;height:80px;display:flex;align-items:center;justify-content:center;cursor:pointer;background:#F7F9FC;transition:border-color .2s;overflow:hidden;}
.cf-logo-zone:hover{border-color:rgba(19,79,136,.4);background:#EBF4FF;}
.cf-logo-img{height:100%;width:100%;object-fit:contain;padding:8px;box-sizing:border-box;}
.cf-logo-placeholder{display:flex;flex-direction:column;align-items:center;gap:5px;color:var(--text3);font-size:12px;}
.cf-footer{display:flex;justify-content:flex-end;gap:10px;padding-top:8px;}
</style>
