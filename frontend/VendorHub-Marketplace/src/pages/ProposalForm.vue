<template>
  <div class="pf-wrap">
    <div class="grad-bar a1"></div>
    <div class="ph a1">
      <div>
        <div class="ph-title">{{ isEdit ? 'Edit Proposal' : 'Create Proposal' }}</div>
        <div class="ph-sub">{{ isEdit ? 'Update proposal details' : 'New proposal for a lead' }}</div>
      </div>
    </div>

    <div class="pf-section a2">
      <div class="pf-section-title">Proposal Details</div>
      <div class="pf-divider"></div>

      <!-- Row 1: Lead · Valid Till · Currency · Calculate Tax -->
      <div class="pf-grid4">
        <div class="pf-field">
          <div class="pf-label">Lead <span class="pf-req">*</span></div>
          <div style="display:flex;gap:6px;">
            <select v-model="form.leadId" class="pf-input pf-select" style="flex:1;">
              <option :value="null">--</option>
              <option v-for="l in leads" :key="l.id" :value="l.id">{{ l.name }}</option>
            </select>
            <button class="pf-add-btn" type="button">Add</button>
          </div>
          <span v-if="errors.leadId" class="pf-err">{{ errors.leadId }}</span>
        </div>
        <div class="pf-field">
          <div class="pf-label">Valid Till <span class="pf-req">*</span></div>
          <input v-model="form.validTill" class="pf-input" type="text" placeholder="DD-MM-YYYY" />
          <span v-if="errors.validTill" class="pf-err">{{ errors.validTill }}</span>
        </div>
        <div class="pf-field">
          <div class="pf-label">Currency</div>
          <select v-model="form.currency" class="pf-input pf-select">
            <option v-for="c in CURRENCIES" :key="c" :value="c">{{ c }}</option>
          </select>
        </div>
        <div class="pf-field">
          <div class="pf-label">Calculate Tax</div>
          <select v-model="form.calculateTax" class="pf-input pf-select">
            <option value="After Discount">After Discount</option>
            <option value="Before Discount">Before Discount</option>
          </select>
        </div>
      </div>

      <!-- Row 2: Send Reminder · Notification Watchers · Expiration Reminder -->
      <div class="pf-grid3" style="margin-bottom:18px;">
        <div class="pf-field">
          <div class="pf-label">Send Expiration Reminder</div>
          <div class="pf-radio-row">
            <label class="pf-radio"><input type="radio" :value="true" v-model="form.sendReminder" /> Yes</label>
            <label class="pf-radio"><input type="radio" :value="false" v-model="form.sendReminder" /> No</label>
          </div>
        </div>
        <div class="pf-field">
          <div class="pf-label">Notification Watchers</div>
          <select class="pf-input pf-select" multiple style="height:40px;">
            <option value="">Nothing selected</option>
            <option v-for="a in agents" :key="a.id" :value="a.id">{{ a.name }}</option>
          </select>
        </div>
        <div class="pf-field">
          <div class="pf-label">Expiration Reminder (In Days) <span class="pf-req">*</span></div>
          <input v-model.number="form.reminderDays" class="pf-input" type="number" min="1" />
        </div>
      </div>

      <!-- Description rich text -->
      <div class="pf-field" style="margin-bottom:18px;">
        <div class="pf-label">Description</div>
        <div class="pf-editor-wrap">
          <div class="pf-editor-toolbar">
            <select class="pf-toolbar-select"><option>Normal</option><option>Heading 1</option><option>Heading 2</option></select>
            <div class="pf-sep"></div>
            <button type="button"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="9" y1="6" x2="20" y2="6"/><line x1="9" y1="12" x2="20" y2="12"/><line x1="9" y1="18" x2="20" y2="18"/><circle cx="4" cy="6" r="1" fill="currentColor"/><circle cx="4" cy="12" r="1" fill="currentColor"/><circle cx="4" cy="18" r="1" fill="currentColor"/></svg></button>
            <button type="button"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><path d="M6 4h8a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/><path d="M6 12h9a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/></svg></button>
            <button type="button"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="19" y1="4" x2="10" y2="4"/><line x1="14" y1="20" x2="5" y2="20"/><line x1="15" y1="4" x2="9" y2="20"/></svg></button>
            <button type="button"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M6 3v7a6 6 0 0 0 12 0V3"/><line x1="4" y1="21" x2="20" y2="21"/></svg></button>
          </div>
          <textarea v-model="form.description" class="pf-textarea" rows="4" placeholder="Proposal description..."></textarea>
        </div>
      </div>

      <!-- Signature checkbox -->
      <div class="pf-check-row">
        <input type="checkbox" id="sig-check" v-model="form.requireSignature" class="pf-checkbox" />
        <label for="sig-check" class="pf-check-label">Require customer signature for approval</label>
      </div>
    </div>

    <!-- ── Line items ── -->
    <div class="pf-section a3">
      <!-- Service selector -->
      <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;">
        <select class="pf-input pf-select" style="width:160px;height:36px;" v-model="selectedService">
          <option value="">Select Service</option>
          <option value="pos">POS system</option>
          <option value="erp">ERP setup</option>
          <option value="support">Support package</option>
          <option value="training">Training</option>
        </select>
        <button class="pf-add-btn" @click="addServiceItem">Add</button>
      </div>

      <!-- Items table -->
      <div class="pf-items-table-wrap">
        <table class="pf-items-table">
          <thead>
            <tr>
              <th>Description</th>
              <th>Unit Name</th>
              <th style="width:90px;">Qty/Hrs</th>
              <th style="width:130px;">Unit Price</th>
              <th style="width:180px;">Tax</th>
              <th style="width:110px;text-align:right;">Amount</th>
              <th style="width:36px;"></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(item, idx) in form.items" :key="item.id">
              <td>
                <input v-model="item.description" class="pf-cell-input" placeholder="Item Name" />
                <input v-model="item.descriptionDetail" class="pf-cell-input pf-desc-detail" placeholder="Enter Description (optional)" />
              </td>
              <td><input v-model="item.unitName" class="pf-cell-input" /></td>
              <td>
                <input v-model.number="item.qty" class="pf-cell-input text-center" type="number" min="0" @input="recalc" />
              </td>
              <td>
                <input v-model.number="item.unitPrice" class="pf-cell-input text-right" type="number" min="0" @input="recalc" />
              </td>
              <td>
                <select v-model="item.taxRate" class="pf-cell-input pf-select" @change="recalc">
                  <option v-for="t in TAX_RATES" :key="t.rate" :value="t.rate">{{ t.label }}</option>
                </select>
              </td>
              <td class="text-right pf-amount-cell">{{ (item.qty * item.unitPrice).toFixed(2) }}</td>
              <td>
                <button class="pf-remove-btn" @click="removeItem(idx)" title="Remove">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <button class="pf-add-item-btn" @click="addBlankItem">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
        Add Item
      </button>

      <!-- Totals -->
      <div class="pf-totals-wrap">
        <div class="pf-totals-left">
          <div class="pf-field" style="max-width:360px;">
            <div class="pf-label">Note For Recipient</div>
            <textarea v-model="form.note" class="pf-textarea" rows="4" placeholder="e.g. Thank you for your business"></textarea>
          </div>
        </div>
        <div class="pf-totals-right">
          <div class="pf-total-row">
            <span>Sub Total</span>
            <span>SAR{{ subTotal.toFixed(2) }}</span>
          </div>
          <div class="pf-total-row">
            <span>Discount</span>
            <div style="display:flex;align-items:center;gap:4px;">
              <input v-model.number="form.discount" class="pf-mini-input" type="number" min="0" @input="recalc" />
              <select v-model="form.discountType" class="pf-mini-select pf-select" @change="recalc">
                <option value="%">%</option>
                <option value="SAR">SAR</option>
              </select>
            </div>
            <span>SAR{{ discountAmt.toFixed(2) }}</span>
          </div>
          <div class="pf-total-row">
            <span>Down Payment</span>
            <div style="display:flex;align-items:center;gap:4px;">
              <input v-model.number="form.downPayment" class="pf-mini-input" type="number" min="0" @input="recalc" />
              <select v-model="form.downPaymentType" class="pf-mini-select pf-select" @change="recalc">
                <option value="%">%</option>
                <option value="SAR">SAR</option>
              </select>
            </div>
            <span>SAR{{ downPaymentAmt.toFixed(2) }}</span>
          </div>
          <div class="pf-total-row">
            <span>Tax</span>
            <span></span>
            <span>{{ taxTotal.toFixed(2) }}</span>
          </div>
          <div class="pf-total-row pf-grand-total">
            <span>Total</span>
            <span></span>
            <span>SAR{{ grandTotal.toFixed(2) }}</span>
          </div>
        </div>
      </div>

      <!-- Terms -->
      <div class="pf-field" style="margin-top:20px;">
        <div class="pf-label">Terms and Conditions</div>
        <textarea v-model="form.termsAndConditions" class="pf-textarea" rows="3"></textarea>
      </div>
    </div>

    <!-- Footer -->
    <div class="pf-footer a4">
      <button class="btn ghost" @click="cancel">Cancel</button>
      <div class="pf-save-group">
        <button class="btn pri" @click="submit">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
          {{ isEdit ? 'Update' : 'Save' }}
        </button>
        <button class="pf-save-arrow" @click="saveMenuOpen = !saveMenuOpen">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { proposalsStore } from '../store/proposals'
import { leadsStore } from '../store/leads'
import { agents } from '../data/leadsMock'
import { CURRENCIES, TAX_RATES } from '../data/proposalsMock'

const router = useRouter()
const route = useRoute()
const isEdit = computed(() => !!route.params.id && route.path.includes('/edit'))
const existing = computed(() => isEdit.value ? proposalsStore.getById(route.params.id) : null)

const leads = computed(() => leadsStore.items)
const selectedService = ref('')
const saveMenuOpen = ref(false)
let itemId = 10

const defaultForm = () => ({
  leadId: null, validTill: '', currency: 'SAR (SAR)', calculateTax: 'After Discount',
  sendReminder: true, reminderDays: 1, notificationWatchers: [], requireSignature: true,
  description: '', status: 'Waiting', note: '',
  termsAndConditions: 'Thank you for your business. Please process this invoice within the due date.',
  items: [{ id: itemId++, description: '', descriptionDetail: '', unitName: '', qty: 1, unitPrice: 0, taxRate: 0, amount: 0 }],
  discount: 0, discountType: '%', downPayment: 0, downPaymentType: '%',
  name: '',
})

const form = reactive(existing.value ? { ...defaultForm(), ...existing.value, items: existing.value.items.map(i => ({ ...i, descriptionDetail: i.descriptionDetail || '' })) } : defaultForm())
const errors = reactive({ leadId: '', validTill: '' })

const subTotal = computed(() => form.items.reduce((s, i) => s + i.qty * i.unitPrice, 0))
const discountAmt = computed(() => form.discountType === '%' ? subTotal.value * form.discount / 100 : form.discount)
const downPaymentAmt = computed(() => form.downPaymentType === '%' ? subTotal.value * form.downPayment / 100 : form.downPayment)
const taxTotal = computed(() => form.items.reduce((s, i) => s + i.qty * i.unitPrice * i.taxRate / 100, 0))
const grandTotal = computed(() => subTotal.value - discountAmt.value + taxTotal.value)

function recalc() {} // reactivity handles it

function addBlankItem() {
  form.items.push({ id: itemId++, description: '', descriptionDetail: '', unitName: '', qty: 1, unitPrice: 0, taxRate: 0, amount: 0 })
}

function addServiceItem() {
  const serviceNames = { pos: 'POS system', erp: 'ERP setup', support: 'Support package', training: 'Training' }
  if (!selectedService.value) return
  form.items.push({ id: itemId++, description: serviceNames[selectedService.value] || selectedService.value, descriptionDetail: '', unitName: '', qty: 1, unitPrice: 0, taxRate: 15, amount: 0 })
  selectedService.value = ''
}

function removeItem(idx) { if (form.items.length > 1) form.items.splice(idx, 1) }

function validate() {
  errors.leadId = form.leadId ? '' : 'Lead is required'
  errors.validTill = form.validTill.trim() ? '' : 'Valid Till is required'
  return !errors.leadId && !errors.validTill
}

function submit() {
  if (!validate()) return
  const lead = leads.value.find(l => l.id === form.leadId)
  const payload = { ...form, name: lead?.name || 'Unnamed' }
  if (isEdit.value) proposalsStore.update(Number(route.params.id), payload)
  else proposalsStore.add(payload)
  router.push('/proposals')
}

function cancel() { router.push('/proposals') }
</script>

<style scoped>
.pf-wrap { max-width:1200px;padding-bottom:60px; }

.pf-section { background:var(--card);border:1px solid var(--border);border-radius:14px;padding:24px 28px;margin-bottom:18px;box-shadow:0 1px 4px rgba(0,0,0,.04); }
.pf-section-title { font-family:var(--font-display);font-size:16px;font-weight:700;color:var(--blue-mid);margin-bottom:14px; }
.pf-divider { border:none;border-top:1px solid var(--border);margin-bottom:20px; }

.pf-grid4 { display:grid;grid-template-columns:repeat(4,1fr);gap:14px 20px;margin-bottom:18px; }
.pf-grid3 { display:grid;grid-template-columns:repeat(3,1fr);gap:14px 20px; }
@media(max-width:900px){.pf-grid4{grid-template-columns:1fr 1fr;}.pf-grid3{grid-template-columns:1fr 1fr;}}
@media(max-width:600px){.pf-grid4,.pf-grid3{grid-template-columns:1fr;}}

.pf-field { display:flex;flex-direction:column;gap:5px; }
.pf-label { font-size:12.5px;font-weight:600;color:var(--text2); }
.pf-req { color:#e53935; }
.pf-err { font-size:11px;color:#CF1020; }

.pf-input { height:40px;border-radius:9px;border:1px solid var(--border);background:#fff;padding:0 12px;font-size:13.5px;color:var(--text1);outline:none;font-family:var(--font-body);width:100%;box-sizing:border-box;transition:border-color .18s,box-shadow .18s; }
.pf-input:focus { border-color:rgba(19,79,136,.45);box-shadow:0 0 0 3px rgba(19,79,136,.1); }
.pf-select { appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 24 24' fill='none' stroke='%23888' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center;background-color:#fff;padding-right:30px;cursor:pointer; }
.pf-add-btn { height:40px;padding:0 16px;border-radius:9px;border:1px solid var(--border);background:#fff;font-size:13px;font-weight:600;color:var(--text2);cursor:pointer;white-space:nowrap;transition:all .15s;font-family:var(--font-body); }
.pf-add-btn:hover { background:#F2F4FB; }

.pf-radio-row { display:flex;align-items:center;gap:16px;height:40px; }
.pf-radio { display:flex;align-items:center;gap:6px;font-size:13px;color:var(--text1);cursor:pointer; }
.pf-radio input[type=radio] { accent-color:var(--blue-mid);width:15px;height:15px; }

.pf-check-row { display:flex;align-items:center;gap:8px;margin-bottom:4px; }
.pf-checkbox { width:16px;height:16px;accent-color:var(--blue-mid);cursor:pointer; }
.pf-check-label { font-size:13px;color:var(--text1);cursor:pointer; }

/* Note/description editor */
.pf-editor-wrap { border:1px solid var(--border);border-radius:10px;overflow:hidden; }
.pf-editor-toolbar { display:flex;align-items:center;gap:4px;padding:7px 10px;border-bottom:1px solid var(--border);background:#FAFBFF;flex-wrap:wrap; }
.pf-editor-toolbar button { width:26px;height:26px;border-radius:6px;border:none;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text2);transition:background .15s; }
.pf-editor-toolbar button:hover { background:#F2F4FB; }
.pf-editor-toolbar button svg { width:13px;height:13px;stroke:currentColor; }
.pf-toolbar-select { height:26px;border:1px solid var(--border);border-radius:6px;background:#fff;font-size:12px;font-family:var(--font-body);padding:0 6px;color:var(--text2);outline:none;cursor:pointer; }
.pf-sep { width:1px;height:18px;background:var(--border);margin:0 2px; }
.pf-textarea { width:100%;border:none;outline:none;padding:12px;font-size:13.5px;font-family:var(--font-body);color:var(--text1);resize:vertical;min-height:80px;box-sizing:border-box; }

/* Items table */
.pf-items-table-wrap { overflow-x:auto;margin-bottom:12px; }
.pf-items-table { width:100%;border-collapse:collapse;border:1px solid var(--border);border-radius:10px;overflow:hidden; }
.pf-items-table th { background:#F7F9FC;font-size:11px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--text3);padding:10px 12px;border-bottom:1px solid var(--border);white-space:nowrap; }
.pf-items-table td { padding:8px 10px;border-bottom:1px solid #F2F4FB;vertical-align:top; }
.pf-items-table tr:last-child td { border-bottom:none; }
.pf-cell-input { width:100%;border:1px solid transparent;border-radius:7px;background:transparent;padding:6px 8px;font-size:13px;font-family:var(--font-body);color:var(--text1);outline:none;transition:all .15s;box-sizing:border-box; }
.pf-cell-input:hover { border-color:var(--border);background:#F7F9FC; }
.pf-cell-input:focus { border-color:rgba(19,79,136,.4);background:#fff;box-shadow:0 0 0 2px rgba(19,79,136,.08); }
.pf-desc-detail { font-size:12px;color:var(--text3);margin-top:2px; }
.text-center { text-align:center; }
.text-right { text-align:right; }
.pf-amount-cell { font-weight:700;color:var(--text1);text-align:right;font-family:var(--font-mono);font-size:13px; }
.pf-remove-btn { width:26px;height:26px;border-radius:6px;border:none;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text3);transition:all .15s; }
.pf-remove-btn:hover { background:#FEE8EA;color:var(--red); }
.pf-remove-btn svg { width:13px;height:13px;stroke:currentColor; }

.pf-add-item-btn { display:flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;border:1px dashed var(--border);background:transparent;font-size:13px;font-weight:600;color:var(--blue-mid);cursor:pointer;margin-bottom:20px;transition:all .15s;font-family:var(--font-body); }
.pf-add-item-btn:hover { background:var(--blue-light);border-color:rgba(19,79,136,.3); }
.pf-add-item-btn svg { width:13px;height:13px;stroke:currentColor; }

/* Totals */
.pf-totals-wrap { display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start; }
@media(max-width:800px){.pf-totals-wrap{grid-template-columns:1fr;}}
.pf-totals-right { border:1px solid var(--border);border-radius:10px;overflow:hidden; }
.pf-total-row { display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 14px;border-bottom:1px solid #F2F4FB;font-size:13px;color:var(--text1); }
.pf-total-row:last-child { border-bottom:none; }
.pf-total-row span:first-child { color:var(--text3);font-weight:500; }
.pf-grand-total { background:#F7F9FC; }
.pf-grand-total span { font-weight:700;font-family:var(--font-mono);color:var(--blue-mid);font-size:14px; }
.pf-grand-total span:first-child { font-family:var(--font-body);font-size:13px;color:var(--text1); }
.pf-mini-input { width:60px;height:30px;border-radius:7px;border:1px solid var(--border);background:#fff;padding:0 8px;font-size:12px;font-family:var(--font-body);color:var(--text1);outline:none;text-align:center; }
.pf-mini-select { height:30px;padding:0 24px 0 6px;font-size:12px; }

/* Footer */
.pf-footer { display:flex;justify-content:flex-end;gap:10px;align-items:center;padding-top:8px; }
.pf-save-group { display:flex;align-items:stretch; }
.pf-save-group .btn.pri { border-radius:9px 0 0 9px; }
.pf-save-arrow { height:38px;padding:0 10px;border-radius:0 9px 9px 0;border:none;border-left:1px solid rgba(255,255,255,.2);background:linear-gradient(135deg,#134F88,#1A6BAD);color:#fff;cursor:pointer;display:flex;align-items:center;transition:filter .18s; }
.pf-save-arrow:hover { filter:brightness(1.1); }
.pf-save-arrow svg { width:14px;height:14px;stroke:#fff; }
</style>
