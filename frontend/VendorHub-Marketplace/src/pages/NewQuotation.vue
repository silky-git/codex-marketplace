<template>
  <div class="nq-root">
    <div class="grad-bar a1"></div>

    <!-- Header -->
    <div class="nq-header a1">
      <div class="nq-header-left">
        <h1 class="nq-title">
          {{ isEdit ? 'Edit Quotation' : 'New Quotation' }}
          <button v-if="!isEdit" class="nq-star-btn" :class="{ starred: isStarred }" @click="isStarred=!isStarred" type="button">
            <svg viewBox="0 0 24 24" :fill="isStarred?'#F59E0B':'none'" stroke-width="1.8">
              <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"
                :stroke="isStarred?'#F59E0B':'#9BA5BC'"/>
            </svg>
          </button>
        </h1>
      </div>
      <div class="nq-header-right">
        <RouterLink :to="isEdit ? '/quotations/'+route.params.no : '/quotations'" class="nq-cancel-btn">Cancel</RouterLink>
        <button class="nq-save-btn" type="button" @click="handleSave" :disabled="saving">{{ saving ? 'Saving…' : 'Save' }}</button>
        <button class="nq-sendto-btn" type="button" @click="handleSendTo">Send To</button>
      </div>
    </div>

    <!-- Save Banner -->
    <Transition name="fade">
      <div v-if="saved" class="save-banner a1">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
        Quotation saved successfully
      </div>
    </Transition>

    <div class="nq-body a2">

      <!-- Company Section (collapsible) -->
      <div class="nq-section-card">
        <div class="nq-collapsible-hd" @click="toggleSection('company')">
          <div>
            <div class="nq-section-title">Company</div>
            <div class="nq-section-sub">Change the address, logo, and other information for your company.</div>
          </div>
          <svg class="nq-chevron" :class="{ open: openSections.company }" viewBox="0 0 24 24" fill="none" stroke-width="2">
            <polyline points="18 15 12 9 6 15"/>
          </svg>
        </div>
        <div v-if="openSections.company" class="nq-collapsible-body">
          <div class="nq-row3">
            <div class="field">
              <label class="label">Company Name</label>
              <input v-model="form.company.name" class="control" placeholder="Enter company name" />
            </div>
            <div class="field">
              <label class="label">Address</label>
              <input v-model="form.company.address" class="control" placeholder="Enter address" />
            </div>
            <div class="field">
              <label class="label">VAT Number</label>
              <input v-model="form.company.vat" class="control" placeholder="Enter VAT number" />
            </div>
          </div>
        </div>
      </div>

      <!-- Billing Section -->
      <div class="nq-section-card">
        <div class="nq-collapsible-hd" @click="toggleSection('billing')">
          <div>
            <div class="nq-section-title">Billing</div>
            <div class="nq-section-sub">Billing details appears in your document.</div>
          </div>
          <svg class="nq-chevron" :class="{ open: openSections.billing }" viewBox="0 0 24 24" fill="none" stroke-width="2">
            <polyline points="18 15 12 9 6 15"/>
          </svg>
        </div>
        <div v-if="openSections.billing" class="nq-collapsible-body">
          <div class="nq-billing-grid">
            <!-- Customer -->
            <div class="nq-customer-col">
              <div class="nq-field-label">Customer <span class="req">*</span></div>
              <div class="nq-customer-box">
                <div class="nq-bill-to">Bill To</div>
                <div class="nq-bill-name">{{ form.customer || 'N/A' }}</div>
              </div>
              <div class="nq-customer-links">
                <button class="nq-link" type="button" @click="showCustomerPicker=true">Edit {{ form.customer }}</button>
                <button class="nq-link" type="button" @click="showCustomerPicker=true">Choose a different customer</button>
              </div>
              <!-- Customer picker dropdown -->
              <div v-if="showCustomerPicker" class="nq-customer-picker">
                <div class="nq-picker-search">
                  <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M20 20l-3.2-3.2" stroke-width="2"/></svg>
                  <input v-model="customerSearch" placeholder="Search customers…" ref="customerSearchEl" />
                </div>
                <div v-for="c in filteredCustomers" :key="c.code" class="nq-picker-item" @click="selectCustomer(c)">
                  <div class="nq-picker-av">{{ c.name[0] }}</div>
                  <div>
                    <div class="nq-picker-name">{{ c.name }}</div>
                    <div class="nq-picker-code">{{ c.code }}</div>
                  </div>
                </div>
                <button class="nq-picker-new" type="button">+ Add New Customer</button>
              </div>
            </div>

            <!-- Dates & Number -->
            <div class="nq-dates-col">
              <div class="nq-row2">
                <div class="field">
                  <label class="label">Quotation Date <span class="req">*</span></label>
                  <input v-model="form.date" class="control" type="date" />
                </div>
                <div class="field">
                  <label class="label">Expiry Date <span class="req">*</span></label>
                  <input v-model="form.expiryDate" class="control" type="date" />
                </div>
              </div>
              <div class="field">
                <label class="label">Quotation Number <span class="req">*</span></label>
                <input v-model="form.no" class="control" placeholder="EST-00001" />
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Items Table -->
      <div class="nq-section-card nq-items-section">
        <div class="nq-items-table-wrap">
          <table class="nq-items-table">
            <thead>
              <tr>
                <th class="nq-drag-col"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" style="width:14px;height:14px;stroke:var(--text3)"><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/></svg></th>
                <th class="nq-num-col">#</th>
                <th>Items</th>
                <th class="nq-desc-col">Description</th>
                <th class="nq-qty-col">Quantity</th>
                <th class="nq-price-col">Price</th>
                <th class="nq-amt-col">Amount</th>
                <th class="nq-del-col"></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(item, idx) in form.items" :key="item.id" class="nq-item-row">
                <td class="nq-drag-col nq-drag-handle">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="9" cy="5" r="1"/><circle cx="15" cy="5" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="9" cy="19" r="1"/><circle cx="15" cy="19" r="1"/></svg>
                </td>
                <td class="nq-num-col">{{ idx+1 }}</td>
                <td class="nq-item-name-cell">
                  <div class="nq-item-autocomplete">
                    <input v-model="item.name" class="nq-item-input" placeholder="Item name" @focus="activeItemIdx=idx" @input="itemSearch=item.name" />
                    <div v-if="activeItemIdx===idx && itemSuggestions.length" class="nq-item-dropdown">
                      <div v-for="p in itemSuggestions" :key="p.sku" class="nq-item-suggestion" @mousedown.prevent="selectItem(item, p)">
                        <span class="nq-sug-name">{{ p.name }}</span>
                        <span class="nq-sug-sku">{{ p.sku }}</span>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="nq-desc-col">
                  <textarea v-model="item.description" class="nq-desc-input" placeholder="Enter item description" rows="1"></textarea>
                  <button class="nq-add-vat" type="button" @click="item.vatRate = item.vatRate ? 0 : 15">
                    {{ item.vatRate ? 'Remove VAT' : 'Add VAT' }}
                  </button>
                </td>
                <td class="nq-qty-col">
                  <input v-model.number="item.qty" class="nq-num-input" type="number" min="0" />
                </td>
                <td class="nq-price-col">
                  <div class="nq-price-wrap">
                    <span class="nq-sar">﷼</span>
                    <input v-model.number="item.price" class="nq-price-input" type="number" min="0" step="0.01" />
                  </div>
                </td>
                <td class="nq-amt-col">
                  <span class="nq-amount">﷼{{ formatMoney(item.qty * item.price) }}</span>
                </td>
                <td class="nq-del-col">
                  <button class="nq-del-btn" @click="removeItem(idx)" type="button" :disabled="form.items.length===1">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <button class="nq-add-item" type="button" @click="addItem">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Add an Item
        </button>

        <!-- Totals -->
        <div class="nq-totals">
          <div class="nq-total-row">
            <span class="nq-total-lbl">Subtotal</span>
            <span class="nq-total-val">﷼{{ formatMoney(subtotal) }}</span>
          </div>
          <div class="nq-total-row nq-discount-row">
            <span class="nq-total-lbl">Discount</span>
            <div class="nq-discount-ctrl">
              <div class="nq-disc-type">
                <button class="nq-disc-btn" :class="{ active: form.discountType==='%' }" @click="form.discountType='%'" type="button">%</button>
                <button class="nq-disc-btn" :class="{ active: form.discountType==='sar' }" @click="form.discountType='sar'" type="button">﷼</button>
              </div>
              <input v-model.number="form.discount" class="nq-disc-input" type="number" min="0" placeholder="Enter" />
            </div>
            <span class="nq-total-val">﷼{{ formatMoney(discountAmt) }}</span>
          </div>
          <div class="nq-total-row nq-grand-total">
            <span class="nq-total-lbl">Total</span>
            <div class="nq-currency-select-wrap">
              <select v-model="form.currency" class="nq-currency-select">
                <option>Saudi Riyal</option>
                <option>US Dollar</option>
                <option>Euro</option>
                <option>UAE Dirham</option>
              </select>
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" class="nq-curr-arrow"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
            <span class="nq-total-val nq-grand-val">﷼{{ formatMoney(grandTotal) }}</span>
          </div>
          <div v-if="isEdit" class="nq-currency-conv">
            Currency conversion: ﷼{{ formatMoney(grandTotal) }} (SAR) at
            <input class="nq-rate-input" v-model.number="exchangeRate" type="number" min="0.01" step="0.01" />
          </div>
        </div>
      </div>

      <!-- Notes -->
      <div class="nq-section-card">
        <div class="nq-notes-label">Notes</div>
        <div class="nq-notes-divider"></div>
        <textarea v-model="form.notes" class="nq-notes-input" placeholder="Enter Notes" rows="4"></textarea>
      </div>

      <!-- Advanced (collapsible) -->
      <div class="nq-section-card">
        <div class="nq-collapsible-hd" @click="toggleSection('advanced')">
          <div>
            <div class="nq-section-title">Advanced</div>
            <div class="nq-section-sub">Select the category, add or edit the footer, and add attachments to your estimate.</div>
          </div>
          <svg class="nq-chevron" :class="{ open: openSections.advanced }" viewBox="0 0 24 24" fill="none" stroke-width="2">
            <polyline points="18 15 12 9 6 15"/>
          </svg>
        </div>
        <div v-if="openSections.advanced" class="nq-collapsible-body">
          <div class="nq-adv-grid">
            <div class="field">
              <label class="label">Footer</label>
              <textarea v-model="form.footer" class="nq-textarea" placeholder="Enter Footer" rows="5"></textarea>
            </div>
            <div>
              <div class="field">
                <label class="label">Category <span class="req">*</span></label>
                <div class="nq-select-wrap">
                  <select v-model="form.category" class="nq-select">
                    <option>Deposit</option>
                    <option>Service</option>
                    <option>Product</option>
                    <option>Other</option>
                  </select>
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="2" class="nq-sel-arrow"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
              </div>
              <div class="field">
                <label class="label">Attachment</label>
                <div class="nq-upload-zone" @click="triggerUpload" @dragover.prevent @drop.prevent="handleDrop">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" style="width:20px;height:20px;stroke:var(--text3)"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                  <span>Drop files here to upload</span>
                  <input ref="fileInput" type="file" style="display:none" multiple @change="handleFileChange" />
                </div>
                <div v-if="attachments.length" class="nq-attach-list">
                  <div v-for="f in attachments" :key="f.name" class="nq-attach-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
                    <span>{{ f.name }}</span>
                    <button @click="removeAttachment(f.name)" type="button">×</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Bottom actions -->
        <div class="nq-bottom-actions">
          <RouterLink :to="isEdit ? '/quotations/'+route.params.no : '/quotations'" class="nq-cancel-btn">Cancel</RouterLink>
          <button class="nq-save-btn" type="button" @click="handleSave" :disabled="saving">{{ saving ? 'Saving…' : 'Save' }}</button>
          <button class="nq-sendto-btn" type="button" @click="handleSendTo">Send To</button>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, reactive, onMounted, nextTick } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { quotations, products, customers } from '../data/mock'

const route = useRoute()
const router = useRouter()

const isEdit = computed(() => route.path.includes('/edit'))
const isStarred = ref(false)
const saving = ref(false)
const saved = ref(false)
const showCustomerPicker = ref(false)
const customerSearch = ref('')
const customerSearchEl = ref(null)
const activeItemIdx = ref(null)
const itemSearch = ref('')
const attachments = ref([])
const fileInput = ref(null)
const exchangeRate = ref(1)

const openSections = reactive({ company: false, billing: true, advanced: true })
function toggleSection(k) { openSections[k] = !openSections[k] }

// Today's date
function today() {
  const d = new Date()
  return d.toISOString().split('T')[0]
}
function futureDate(days = 30) {
  const d = new Date()
  d.setDate(d.getDate() + days)
  return d.toISOString().split('T')[0]
}

// Generate next quotation number
function nextNo() {
  const nums = quotations.map(q => parseInt(q.no.replace(/\D/g, '')) || 0)
  const max = Math.max(...nums, 0)
  return `EST-${String(max + 1).padStart(5, '0')}`
}

const form = ref({
  no: nextNo(),
  customer: 'N/A',
  date: today(),
  expiryDate: futureDate(30),
  discount: 0,
  discountType: '%',
  vat: 0,
  status: 'draft',
  invoiceStatus: 'Not Invoiced',
  sentStatus: '',
  notes: '',
  footer: '',
  category: 'Deposit',
  currency: 'Saudi Riyal',
  company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343', logo: null },
  createdBy: 'Merchant Demo',
  createdAt: new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }),
  items: [{ id: Date.now(), name: '', description: '', qty: 1, price: 0, vatRate: 0 }],
})

onMounted(() => {
  if (isEdit.value && route.params.no) {
    const existing = quotations.find(q => q.no === route.params.no)
    if (existing) {
      form.value = JSON.parse(JSON.stringify(existing))
      form.value.items = form.value.items.map(i => ({ ...i, id: i.id || Date.now() + Math.random() }))
    }
  }
})

// Customer picker
const filteredCustomers = computed(() => {
  const s = customerSearch.value.toLowerCase()
  return customers.filter(c => !s || c.name.toLowerCase().includes(s))
})

function selectCustomer(c) {
  form.value.customer = c.name
  showCustomerPicker.value = false
  customerSearch.value = ''
}

// Item autocomplete
const itemSuggestions = computed(() => {
  if (!itemSearch.value || itemSearch.value.length < 1) return []
  const s = itemSearch.value.toLowerCase()
  return products.filter(p => p.name.toLowerCase().includes(s)).slice(0, 5)
})

function selectItem(item, product) {
  item.name = product.name
  item.price = product.price
  activeItemIdx.value = null
  itemSearch.value = ''
}

// Items management
function addItem() {
  form.value.items.push({ id: Date.now(), name: '', description: '', qty: 1, price: 0, vatRate: 0 })
}
function removeItem(idx) {
  if (form.value.items.length > 1) form.value.items.splice(idx, 1)
}

// File upload
function triggerUpload() { fileInput.value?.click() }
function handleFileChange(e) {
  for (const f of e.target.files) {
    if (!attachments.value.find(a => a.name === f.name)) attachments.value.push({ name: f.name, size: f.size })
  }
}
function handleDrop(e) {
  for (const f of e.dataTransfer.files) {
    if (!attachments.value.find(a => a.name === f.name)) attachments.value.push({ name: f.name, size: f.size })
  }
}
function removeAttachment(name) { attachments.value = attachments.value.filter(a => a.name !== name) }

// Totals
const subtotal = computed(() => form.value.items.reduce((s, i) => s + (i.qty * i.price), 0))
const discountAmt = computed(() => {
  const q = form.value
  return q.discountType === '%' ? (subtotal.value * q.discount / 100) : q.discount
})
const grandTotal = computed(() => subtotal.value - discountAmt.value)

// Save
async function handleSave() {
  if (!form.value.no.trim()) { alert('Quotation number is required'); return }
  saving.value = true
  await new Promise(r => setTimeout(r, 700))
  // Mutate mock data
  const idx = quotations.findIndex(q => q.no === form.value.no)
  const record = { ...form.value, amount: grandTotal.value }
  if (idx !== -1) {
    Object.assign(quotations[idx], record)
  } else {
    quotations.unshift(record)
  }
  saving.value = false
  saved.value = true
  setTimeout(() => {
    saved.value = false
    router.push('/quotations/' + form.value.no)
  }, 1200)
}

async function handleSendTo() {
  await handleSave()
}

function formatMoney(v) {
  try { return Number(v).toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2}) } catch { return String(v) }
}
</script>

<style scoped>
.nq-root { display:flex;flex-direction:column;gap:0; }

/* Header */
.nq-header { display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;gap:12px;flex-wrap:wrap; }
.nq-header-left { flex:1; }
.nq-header-right { display:flex;align-items:center;gap:8px; }
.nq-title { font-family:var(--font-display);font-size:22px;font-weight:700;color:#134F88;display:flex;align-items:center;gap:8px; }
.nq-star-btn { background:none;border:none;cursor:pointer;padding:2px;border-radius:6px;transition:transform .15s; }
.nq-star-btn svg { width:18px;height:18px; }

.nq-cancel-btn { padding:9px 18px;border-radius:10px;background:none;border:none;cursor:pointer;font-size:13px;font-weight:600;color:var(--text2);text-decoration:none;display:inline-flex;align-items:center; }
.nq-cancel-btn:hover { color:var(--text1); }
.nq-save-btn { padding:9px 22px;border-radius:10px;background:#134F88;color:#fff;border:none;cursor:pointer;font-size:13px;font-weight:700;transition:all .15s; }
.nq-save-btn:hover { background:#1A6BAD; }
.nq-save-btn:disabled { opacity:.6;cursor:not-allowed; }
.nq-sendto-btn { padding:9px 22px;border-radius:10px;background:linear-gradient(135deg,#134F88,#1a6bad);color:#fff;border:none;cursor:pointer;font-size:13px;font-weight:700;transition:all .15s; }

/* Body */
.nq-body { display:flex;flex-direction:column;gap:0; }

/* Section cards */
.nq-section-card { background:var(--card);border:1px solid var(--border);border-radius:0;padding:0;border-bottom:none; }
.nq-section-card:first-child { border-radius:var(--r) var(--r) 0 0; }
.nq-section-card:last-child { border-radius:0 0 var(--r) var(--r);border-bottom:1px solid var(--border);margin-bottom:20px; }

.nq-collapsible-hd { display:flex;align-items:flex-start;justify-content:space-between;padding:18px 28px;cursor:pointer;gap:12px; }
.nq-collapsible-hd:hover { background:#FAFBFF; }
.nq-section-title { font-family:var(--font-display);font-size:15px;font-weight:700;color:var(--text1); }
.nq-section-sub { font-size:12px;color:var(--text3);margin-top:3px; }
.nq-chevron { width:18px;height:18px;stroke:var(--text3);flex-shrink:0;transition:transform .2s;transform:rotate(180deg); }
.nq-chevron.open { transform:rotate(0deg); }

.nq-collapsible-body { padding:0 28px 22px; }
.nq-row3 { display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px; }
@media(max-width:800px){.nq-row3{grid-template-columns:1fr;}}
.nq-row2 { display:grid;grid-template-columns:1fr 1fr;gap:14px; }
@media(max-width:600px){.nq-row2{grid-template-columns:1fr;}}
.req { color:var(--red); }

/* Billing grid */
.nq-billing-grid { display:grid;grid-template-columns:240px 1fr;gap:32px;padding-bottom:4px; }
@media(max-width:700px){.nq-billing-grid{grid-template-columns:1fr;}}
.nq-customer-col { position:relative; }
.nq-field-label { font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--text3);margin-bottom:8px; }
.nq-customer-box { margin-bottom:8px; }
.nq-bill-to { font-size:11px;color:var(--text3);margin-bottom:2px; }
.nq-bill-name { font-size:14px;font-weight:700;color:var(--text1); }
.nq-customer-links { display:flex;flex-direction:column;gap:3px; }
.nq-link { background:none;border:none;cursor:pointer;font-size:12px;color:#134F88;padding:0;text-align:left;text-decoration:underline;text-underline-offset:2px; }

/* Customer picker */
.nq-customer-picker { position:absolute;top:100%;left:0;right:0;background:var(--card);border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:200;overflow:hidden;margin-top:4px; }
.nq-picker-search { display:flex;align-items:center;gap:8px;padding:10px 12px;border-bottom:1px solid var(--border); }
.nq-picker-search svg { width:14px;height:14px;stroke:var(--text3);flex-shrink:0; }
.nq-picker-search input { border:none;outline:none;font-size:13px;flex:1;background:transparent; }
.nq-picker-item { display:flex;align-items:center;gap:10px;padding:10px 14px;cursor:pointer;transition:background .12s; }
.nq-picker-item:hover { background:var(--bg); }
.nq-picker-av { width:28px;height:28px;border-radius:50%;background:var(--blue-light);color:#134F88;font-weight:700;font-size:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
.nq-picker-name { font-size:13px;font-weight:600;color:var(--text1); }
.nq-picker-code { font-size:11px;color:var(--text3);font-family:var(--font-mono); }
.nq-picker-new { width:100%;padding:10px 14px;background:none;border:none;border-top:1px solid var(--border);cursor:pointer;font-size:13px;color:#134F88;font-weight:600;text-align:left; }

/* Items section */
.nq-items-section { padding:0; }
.nq-items-table-wrap { overflow-x:auto; }
.nq-items-table { width:100%;border-collapse:collapse;font-size:13px; }
.nq-items-table thead tr { border-bottom:2px solid var(--border); }
.nq-items-table th { padding:12px 10px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text3);text-align:left;background:#FAFBFF;white-space:nowrap; }
.nq-items-table td { padding:10px 10px;border-bottom:1px solid #F2F4FC;vertical-align:middle; }
.nq-item-row:hover td { background:#F9FAFF; }
.nq-drag-col { width:30px;color:var(--text3); }
.nq-drag-handle { cursor:grab; }
.nq-drag-handle svg { width:14px;height:14px;stroke:currentColor; }
.nq-num-col { width:36px;text-align:center;color:var(--text2); }
.nq-desc-col { min-width:160px; }
.nq-qty-col { width:80px; }
.nq-price-col { width:130px; }
.nq-amt-col { width:110px;text-align:right;font-family:var(--font-mono);font-weight:700;color:var(--text1);white-space:nowrap; }
.nq-del-col { width:36px; }

.nq-item-autocomplete { position:relative; }
.nq-item-input { width:100%;border:1px solid var(--border);border-radius:8px;padding:7px 10px;font-size:13px;font-family:var(--font-body);outline:none;min-width:120px; }
.nq-item-input:focus { border-color:rgba(19,79,136,.45);box-shadow:0 0 0 3px rgba(19,79,136,.1); }
.nq-item-dropdown { position:absolute;top:100%;left:0;right:0;background:var(--card);border:1px solid var(--border);border-radius:10px;box-shadow:0 8px 20px rgba(2,29,165,.1);z-index:200;overflow:hidden;margin-top:3px; }
.nq-item-suggestion { display:flex;align-items:center;justify-content:space-between;padding:9px 12px;cursor:pointer;transition:background .12s; }
.nq-item-suggestion:hover { background:var(--bg); }
.nq-sug-name { font-size:13px;font-weight:600;color:var(--text1); }
.nq-sug-sku { font-size:11px;font-family:var(--font-mono);color:var(--text3); }
.nq-desc-input { width:100%;border:1px solid var(--border);border-radius:8px;padding:7px 10px;font-family:var(--font-body);font-size:12px;resize:none;outline:none; }
.nq-desc-input:focus { border-color:rgba(19,79,136,.45); }
.nq-add-vat { background:none;border:none;cursor:pointer;font-size:11px;color:#134F88;padding:2px 0;display:block;margin-top:4px;text-decoration:underline;text-underline-offset:2px; }
.nq-num-input { width:100%;border:1px solid var(--border);border-radius:8px;padding:7px 8px;font-size:13px;font-family:var(--font-mono);outline:none;text-align:center; }
.nq-num-input:focus { border-color:rgba(19,79,136,.45); }
.nq-price-wrap { display:flex;align-items:center;border:1px solid var(--border);border-radius:8px;overflow:hidden;transition:border-color .15s; }
.nq-price-wrap:focus-within { border-color:rgba(19,79,136,.45); }
.nq-sar { padding:0 8px;font-size:11px;color:var(--text3);background:#F7F9FF;border-right:1px solid var(--border);height:34px;display:flex;align-items:center;flex-shrink:0; }
.nq-price-input { flex:1;border:none;outline:none;padding:0 8px;font-family:var(--font-mono);font-size:13px;min-width:60px; }
.nq-del-btn { width:28px;height:28px;border-radius:7px;background:none;border:1px solid transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text3);transition:all .12s; }
.nq-del-btn:hover:not(:disabled) { background:#FFF0F1;border-color:rgba(207,16,32,.2);color:var(--red); }
.nq-del-btn:disabled { opacity:.3;cursor:not-allowed; }
.nq-del-btn svg { width:14px;height:14px;stroke:currentColor; }

.nq-add-item { display:flex;align-items:center;gap:7px;width:100%;padding:12px 20px;background:none;border:none;border-top:1px solid var(--border);cursor:pointer;font-size:13px;font-weight:600;color:#134F88;transition:background .12s; }
.nq-add-item:hover { background:var(--bg); }
.nq-add-item svg { width:14px;height:14px;stroke:currentColor; }

/* Totals */
.nq-totals { padding:16px 24px;border-top:1px solid var(--border);display:flex;flex-direction:column;gap:0;max-width:480px;margin-left:auto; }
.nq-total-row { display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #F2F4FC;gap:12px; }
.nq-total-row:last-child { border:none; }
.nq-total-lbl { font-size:13px;font-weight:600;color:var(--text1); }
.nq-total-val { font-family:var(--font-mono);font-size:13px;font-weight:700;color:var(--text1);white-space:nowrap; }
.nq-grand-val { font-size:15px;color:#134F88; }
.nq-discount-ctrl { display:flex;align-items:center;gap:8px; }
.nq-disc-type { display:flex;border:1px solid var(--border);border-radius:8px;overflow:hidden; }
.nq-disc-btn { padding:5px 10px;background:none;border:none;cursor:pointer;font-size:12px;font-weight:600;color:var(--text2);transition:all .12s; }
.nq-disc-btn.active { background:#134F88;color:#fff; }
.nq-disc-btn+.nq-disc-btn { border-left:1px solid var(--border); }
.nq-disc-input { width:80px;border:1px solid var(--border);border-radius:8px;padding:5px 10px;font-size:13px;font-family:var(--font-mono);outline:none;text-align:center; }
.nq-disc-input:focus { border-color:rgba(19,79,136,.45); }
.nq-currency-select-wrap { position:relative;display:inline-flex;align-items:center; }
.nq-currency-select { appearance:none;-webkit-appearance:none;border:1px solid var(--border);border-radius:9px;padding:6px 28px 6px 10px;font-size:13px;font-family:var(--font-body);background:var(--card);outline:none;cursor:pointer; }
.nq-curr-arrow { position:absolute;right:8px;width:13px;height:13px;stroke:var(--text3);pointer-events:none; }
.nq-currency-conv { font-size:11px;color:var(--text3);display:flex;align-items:center;gap:6px;justify-content:flex-end;margin-top:6px; }
.nq-rate-input { width:50px;border:1px solid var(--border);border-radius:6px;padding:3px 7px;font-size:12px;font-family:var(--font-mono);outline:none;text-align:center; }

/* Notes */
.nq-notes-label { font-size:15px;font-weight:700;font-family:var(--font-display);color:var(--text1);padding:18px 28px 0; }
.nq-notes-divider { height:1px;background:var(--border);margin:12px 28px; }
.nq-notes-input { width:100%;border:none;outline:none;font-family:var(--font-body);font-size:13px;color:var(--text1);resize:vertical;padding:0 28px 18px;background:transparent;box-sizing:border-box; }
.nq-notes-input::placeholder { color:var(--text3); }

/* Advanced */
.nq-adv-grid { display:grid;grid-template-columns:1fr 1fr;gap:20px; }
@media(max-width:700px){.nq-adv-grid{grid-template-columns:1fr;}}
.nq-textarea { width:100%;border:1px solid var(--border);border-radius:12px;padding:10px 12px;font-family:var(--font-body);font-size:13px;resize:vertical;outline:none;background:var(--card);box-sizing:border-box; }
.nq-textarea:focus { border-color:rgba(19,79,136,.45);box-shadow:0 0 0 4px rgba(19,79,136,.12); }
.nq-select-wrap { position:relative; }
.nq-select { width:100%;height:40px;border:1px solid var(--border);border-radius:12px;padding:0 36px 0 12px;font-size:13px;font-family:var(--font-body);background:var(--card);outline:none;appearance:none;cursor:pointer; }
.nq-select:focus { border-color:rgba(19,79,136,.45);box-shadow:0 0 0 4px rgba(19,79,136,.12); }
.nq-sel-arrow { position:absolute;right:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;stroke:var(--text3);pointer-events:none; }
.nq-upload-zone { border:2px dashed var(--border);border-radius:12px;padding:28px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;cursor:pointer;transition:all .15s;font-size:13px;color:var(--text3); }
.nq-upload-zone:hover { border-color:#134F88;background:var(--blue-light); }
.nq-attach-list { margin-top:8px;display:flex;flex-direction:column;gap:4px; }
.nq-attach-item { display:flex;align-items:center;gap:7px;font-size:12px;color:var(--text2);background:var(--bg);padding:5px 10px;border-radius:7px; }
.nq-attach-item svg { width:12px;height:12px;stroke:var(--text3); }
.nq-attach-item button { background:none;border:none;cursor:pointer;color:var(--text3);font-size:14px;margin-left:auto; }

/* Bottom actions */
.nq-bottom-actions { display:flex;align-items:center;justify-content:flex-end;gap:8px;padding:18px 28px;border-top:1px solid var(--border); }

/* Save banner */
.save-banner { position:fixed;bottom:24px;inset-inline-end:24px;z-index:500;display:flex;align-items:center;gap:8px;background:linear-gradient(135deg,#134F88,#1A6BAD);color:#fff;padding:12px 20px;border-radius:12px;font-size:13px;font-weight:600;box-shadow:0 8px 24px rgba(19,79,136,.3); }
.save-banner svg { width:16px;height:16px;stroke:#fff; }
.fade-enter-active,.fade-leave-active { transition:all .3s cubic-bezier(.22,1,.36,1); }
.fade-enter-from { opacity:0;transform:translateY(10px); }
.fade-leave-to { opacity:0;transform:translateY(10px); }
</style>
