<template>
  <div class="ns-root">
    <div class="grad-bar a1"></div>

    <div class="ns-header a1">
      <div class="ns-header-left">
        <h1 class="ns-title">
          {{ isEdit ? 'Edit Purchase Order' : 'New Purchase Order' }}
          <button v-if="!isEdit" class="ns-star" :class="{starred:isStarred}" @click="isStarred=!isStarred" type="button">
            <svg viewBox="0 0 24 24" :fill="isStarred?'#F59E0B':'none'" stroke-width="1.8">
              <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" :stroke="isStarred?'#F59E0B':'#9BA5BC'"/>
            </svg>
          </button>
        </h1>
      </div>
      <div class="ns-header-right">
        <RouterLink :to="isEdit ? '/purchase-orders/'+route.params.no : '/purchase-orders'" class="ns-cancel">Cancel</RouterLink>
        <button class="ns-save" type="button" @click="handleSave" :disabled="saving">{{ saving ? 'Saving…' : 'Save' }}</button>
        <button class="ns-sendto" type="button" @click="handleSendTo">Send To</button>
      </div>
    </div>

    <Transition name="fade">
      <div v-if="saved" class="save-banner a1">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
        Purchase order saved successfully
      </div>
    </Transition>

    <div class="ns-body a2">
      <!-- Company -->
      <div class="ns-sec">
        <div class="ns-sec-hd" @click="toggleSec('company')">
          <div><div class="ns-sec-title">Company</div><div class="ns-sec-sub">Change the address, logo, and other information for your company.</div></div>
          <svg class="ns-chev" :class="{open:openSecs.company}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
        </div>
        <div v-if="openSecs.company" class="ns-sec-body">
          <div class="ns-row3">
            <div class="field"><label class="label">Company Name</label><input v-model="form.company.name" class="control" placeholder="Enter company name"/></div>
            <div class="field"><label class="label">Address</label><input v-model="form.company.address" class="control" placeholder="Enter address"/></div>
            <div class="field"><label class="label">VAT Number</label><input v-model="form.company.vat" class="control" placeholder="Enter VAT number"/></div>
          </div>
        </div>
      </div>

      <!-- Billing -->
      <div class="ns-sec">
        <div class="ns-sec-hd" @click="toggleSec('billing')">
          <div><div class="ns-sec-title">Billing</div><div class="ns-sec-sub">Billing details appears in your document.</div></div>
          <svg class="ns-chev" :class="{open:openSecs.billing}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
        </div>
        <div v-if="openSecs.billing" class="ns-sec-body">
          <div class="ns-billing-grid">
            <div class="ns-cust-col" style="position:relative;">
              <div class="ns-field-lbl">Vendor <span class="req">*</span></div>
              <div class="ns-bill-to">Bill From</div>
              <div class="ns-bill-name">{{ form.vendor || 'N/A' }}</div>
              <div v-if="form.vendorCountry" class="ns-bill-detail">{{ form.vendorCountry }}</div>
              <div v-if="form.vendorPhone" class="ns-bill-detail">{{ form.vendorPhone }} · {{ form.vendorEmail }}</div>
              <div class="ns-cust-links">
                <button class="ns-link" @click="showVendorPicker=true" type="button">Edit {{ form.vendor }}</button>
                <button class="ns-link" @click="showVendorPicker=true" type="button">Choose a different vendor</button>
              </div>
              <div v-if="showVendorPicker" class="ns-cust-picker">
                <div class="ns-picker-search">
                  <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M20 20l-3.2-3.2" stroke-width="2"/></svg>
                  <input v-model="vendorSearch" placeholder="Search vendors…" />
                </div>
                <div v-for="v in filteredVendors" :key="v.code" class="ns-picker-item" @click="selectVendor(v)">
                  <div class="ns-pick-av">{{ v.name[0] }}</div>
                  <div><div class="ns-pick-name">{{ v.name }}</div><div class="ns-pick-code">{{ v.code }}</div></div>
                </div>
                <button class="ns-pick-new" type="button">+ Add New Vendor</button>
              </div>
            </div>
            <div class="ns-dates-col">
              <div class="ns-row2">
                <div class="field"><label class="label">Purchase Order Date <span class="req">*</span></label><input v-model="form.date" class="control" type="date"/></div>
                <div class="field"><label class="label">Purchase Order Number <span class="req">*</span></label><input v-model="form.no" class="control" placeholder="PO-00001"/></div>
              </div>
              <div class="ns-row2">
                <div class="field"><label class="label">Expected Delivery Date <span class="req">*</span></label><input v-model="form.deliveryDate" class="control" type="date"/></div>
                <div class="field"><label class="label">Reference</label><input v-model="form.reference" class="control" placeholder="Enter Reference"/></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Items Table -->
      <div class="ns-sec ns-items-sec">
        <div class="ns-items-table-wrap">
          <table class="ns-items-tbl">
            <thead>
              <tr>
                <th class="ns-drag-col"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" style="width:13px;height:13px;stroke:var(--text3)"><line x1="21" y1="10" x2="3" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="21" y1="18" x2="3" y2="18"/></svg></th>
                <th class="ns-num-col">#</th>
                <th>Items</th>
                <th class="ns-desc-col">Description</th>
                <th class="ns-qty-col">Quantity</th>
                <th class="ns-price-col">Price</th>
                <th class="ns-amt-col">Amount</th>
                <th class="ns-del-col"></th>
              </tr>
            </thead>
            <tbody>
              <template v-for="(item,idx) in form.items" :key="item.id">
                <tr class="ns-item-row">
                  <td class="ns-drag-col ns-drag-handle"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="9" cy="5" r="1"/><circle cx="15" cy="5" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="9" cy="19" r="1"/><circle cx="15" cy="19" r="1"/></svg></td>
                  <td class="ns-num-col">{{ idx+1 }}</td>
                  <td class="ns-name-cell">
                    <div class="ns-item-ac">
                      <input v-model="item.name" class="ns-item-in" placeholder="Item name" @focus="activeIdx=idx;itemSrch=item.name" @input="itemSrch=item.name" @blur="() => setTimeout(()=>activeIdx=null,200)"/>
                      <div v-if="activeIdx===idx && itemSuggs.length" class="ns-item-dd">
                        <div v-for="p in itemSuggs" :key="p.sku" class="ns-item-sugg" @mousedown.prevent="pickItem(item,p)">
                          <span class="ns-sug-name">{{ p.name }}</span><span class="ns-sug-sku">{{ p.sku }}</span>
                        </div>
                      </div>
                    </div>
                  </td>
                  <td class="ns-desc-col">
                    <textarea v-model="item.description" class="ns-desc-in" placeholder="Enter item description" rows="1"></textarea>
                    <button class="ns-add-vat" type="button" @click="item.vatRate=item.vatRate?0:15">{{ item.vatRate?'Remove VAT':'Add VAT' }}</button>
                    <div v-if="item.vatRate" class="ns-vat-row">
                      <span class="ns-vat-label">VAT</span>
                      <div class="ns-sel-wrap ns-vat-sel-wrap">
                        <select v-model.number="item.vatRate" class="ns-select ns-vat-select">
                          <option :value="5">VAT (5%)</option>
                          <option :value="15">VAT (15%)</option>
                        </select>
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" class="ns-sel-arr"><polyline points="6 9 12 15 18 9"/></svg>
                      </div>
                      <span class="ns-vat-amount">﷼{{ formatMoney(item.qty * item.price * item.vatRate / 100) }}</span>
                    </div>
                  </td>
                  <td class="ns-qty-col"><input v-model.number="item.qty" class="ns-num-in" type="number" min="0"/></td>
                  <td class="ns-price-col">
                    <div class="ns-price-wrap"><span class="ns-sar">﷼</span><input v-model.number="item.price" class="ns-price-in" type="number" min="0" step="0.01"/></div>
                  </td>
                  <td class="ns-amt-col"><span class="ns-amt-val">﷼{{ formatMoney(item.qty*item.price) }}</span></td>
                  <td class="ns-del-col">
                    <button class="ns-del-btn" @click="removeItem(idx)" :disabled="form.items.length===1" type="button">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                    </button>
                  </td>
                </tr>
              </template>
            </tbody>
          </table>
        </div>
        <button class="ns-add-item" type="button" @click="addItem">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Add an Item
        </button>

        <div class="ns-totals">
          <div class="ns-tot-row"><span class="ns-tot-lbl">Subtotal</span><span class="ns-tot-val">﷼{{ formatMoney(subtotal) }}</span></div>
          <div class="ns-tot-row ns-disc-row">
            <span class="ns-tot-lbl">Discount</span>
            <div class="ns-disc-ctrl">
              <div class="ns-disc-type">
                <button class="ns-disc-btn" :class="{active:form.discountType==='%'}" @click="form.discountType='%'" type="button">%</button>
                <button class="ns-disc-btn" :class="{active:form.discountType==='sar'}" @click="form.discountType='sar'" type="button">﷼</button>
              </div>
              <input v-model.number="form.discount" class="ns-disc-in" type="number" min="0" placeholder="Enter"/>
            </div>
            <span class="ns-tot-val">﷼{{ formatMoney(discountAmt) }}</span>
          </div>
          <div class="ns-tot-row"><span class="ns-tot-lbl">VAT ({{ avgVat }}%)</span><span class="ns-tot-val">﷼{{ formatMoney(vatAmt) }}</span></div>
          <div class="ns-tot-row ns-grand-row">
            <span class="ns-tot-lbl">Total</span>
            <div class="ns-curr-wrap">
              <select v-model="form.currency" class="ns-curr-sel"><option>Saudi Riyal</option><option>US Dollar</option><option>Euro</option><option>UAE Dirham</option></select>
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" class="ns-curr-arr"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
            <span class="ns-tot-val ns-grand-val">﷼{{ formatMoney(grandTotal) }}</span>
          </div>
        </div>
      </div>

      <!-- Notes -->
      <div class="ns-sec">
        <div class="ns-notes-lbl">Notes</div>
        <div class="ns-notes-div"></div>
        <textarea v-model="form.notes" class="ns-notes-in" placeholder="Enter Notes" rows="4"></textarea>
      </div>

      <!-- Advanced -->
      <div class="ns-sec">
        <div class="ns-sec-hd" @click="toggleSec('advanced')">
          <div><div class="ns-sec-title">Advanced</div><div class="ns-sec-sub">Select the category, add or edit the footer, and add attachments to your purchase-order.</div></div>
          <svg class="ns-chev" :class="{open:openSecs.advanced}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
        </div>
        <div v-if="openSecs.advanced" class="ns-sec-body">
          <div class="ns-adv-grid">
            <div class="field"><label class="label">Footer</label><textarea v-model="form.footer" class="ns-textarea" placeholder="Enter Footer" rows="5"></textarea></div>
            <div>
              <div class="field">
                <label class="label">Category <span class="req">*</span></label>
                <div class="ns-sel-wrap"><select v-model="form.category" class="ns-select"><option>Deposit</option><option>Service</option><option>Product</option><option>Other</option></select><svg viewBox="0 0 24 24" fill="none" stroke-width="2" class="ns-sel-arr"><polyline points="6 9 12 15 18 9"/></svg></div>
              </div>
              <div class="field">
                <label class="label">Attachment</label>
                <div class="ns-upload"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" style="width:20px;height:20px;stroke:var(--text3)"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg><span>Drop files here to upload</span></div>
              </div>
            </div>
          </div>
        </div>
        <div class="ns-bottom-actions">
          <RouterLink :to="isEdit ? '/purchase-orders/'+route.params.no : '/purchase-orders'" class="ns-cancel">Cancel</RouterLink>
          <button class="ns-save" type="button" @click="handleSave" :disabled="saving">{{ saving ? 'Saving…' : 'Save' }}</button>
          <button class="ns-sendto" type="button" @click="handleSendTo">Send To</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, reactive, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { purchaseOrders, products, vendors } from '../data/mock'

const route = useRoute()
const router = useRouter()
const isEdit = computed(() => route.path.includes('/edit'))
const isStarred = ref(false)
const saving = ref(false)
const saved = ref(false)
const showVendorPicker = ref(false)
const vendorSearch = ref('')
const activeIdx = ref(null)
const itemSrch = ref('')
const openSecs = reactive({ company: false, billing: true, advanced: true })
function toggleSec(k) { openSecs[k] = !openSecs[k] }

function today() { return new Date().toISOString().split('T')[0] }
function nextNo() {
  const nums = purchaseOrders.map(q => parseInt(q.no.replace(/\D/g,''))||0)
  return `PO-${String(Math.max(...nums,0)+1).padStart(5,'0')}`
}

const defVendor = vendors[0]
const form = ref({
  no: nextNo(), vendor: defVendor.name, vendorCountry: defVendor.country, vendorPhone: defVendor.phone, vendorEmail: defVendor.email,
  date: today(), deliveryDate: today(), reference: '', discount: 10, discountType: '%', vat: 15, status: 'draft',
  confirmStatus: 'Not issued', billedStatus: 'Not billed', sentAt: 'N/A', notes: '', footer: '', category: 'Deposit', currency: 'Saudi Riyal',
  company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343' },
  vendorAddress: `${defVendor.country}\n${defVendor.phone}\n${defVendor.email}`,
  createdBy: 'N/A', createdAt: new Date().toLocaleDateString('en-GB', { day:'2-digit', month:'short', year:'numeric' }),
  items: [{ id: Date.now(), name: 'Steel Decoration Material', description: '', qty: 2, price: 300, vatRate: 15, warehouse: 'Main Warehouse' }],
})

onMounted(() => {
  if (isEdit.value && route.params.no) {
    const ex = purchaseOrders.find(s => s.no === route.params.no)
    if (ex) { form.value = JSON.parse(JSON.stringify(ex)); form.value.items = form.value.items.map(i => ({ ...i, id: i.id||Date.now()+Math.random() })) }
  }
})

const filteredVendors = computed(() => { const s = vendorSearch.value.toLowerCase(); return vendors.filter(v => !s || v.name.toLowerCase().includes(s)) })
function selectVendor(v) {
  form.value.vendor = v.name; form.value.vendorCountry = v.country; form.value.vendorPhone = v.phone; form.value.vendorEmail = v.email
  form.value.vendorAddress = `${v.country}\n${v.phone}\n${v.email}`
  showVendorPicker.value = false; vendorSearch.value = ''
}
const itemSuggs = computed(() => { if (!itemSrch.value || itemSrch.value.length < 1) return []; const s = itemSrch.value.toLowerCase(); return products.filter(p => p.name.toLowerCase().includes(s)).slice(0,5) })
function pickItem(item, p) { item.name = p.name; item.price = p.purchasePrice || p.price; activeIdx.value = null; itemSrch.value = '' }
function addItem() { form.value.items.push({ id: Date.now(), name: '', description: '', qty: 1, price: 0, vatRate: 15, warehouse: 'Main Warehouse' }) }
function removeItem(idx) { if (form.value.items.length > 1) form.value.items.splice(idx,1) }

const subtotal = computed(() => form.value.items.reduce((s,i) => s+i.qty*i.price, 0))
const discountAmt = computed(() => form.value.discountType === '%' ? subtotal.value * form.value.discount / 100 : form.value.discount)
const afterDiscount = computed(() => subtotal.value - discountAmt.value)
const avgVat = computed(() => { const rates = form.value.items.filter(i=>i.vatRate>0); return rates.length ? rates[0].vatRate : 0 })
const vatAmt = computed(() => afterDiscount.value * avgVat.value / 100)
const grandTotal = computed(() => afterDiscount.value + vatAmt.value)

async function handleSave() {
  if (!form.value.no.trim()) { alert('Purchase order number is required'); return }
  saving.value = true
  await new Promise(r => setTimeout(r, 700))
  const idx = purchaseOrders.findIndex(s => s.no === form.value.no)
  const record = { ...form.value, amount: grandTotal.value }
  if (idx !== -1) Object.assign(purchaseOrders[idx], record); else purchaseOrders.unshift(record)
  saving.value = false; saved.value = true
  setTimeout(() => { saved.value = false; router.push('/purchase-orders/'+form.value.no) }, 1200)
}
async function handleSendTo() { await handleSave() }
function formatMoney(v) { try{return Number(v).toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2})}catch{return String(v)} }
</script>

<style scoped>
.ns-root{display:flex;flex-direction:column;}
.ns-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;gap:12px;flex-wrap:wrap;}
.ns-header-left{flex:1;}
.ns-header-right{display:flex;align-items:center;gap:8px;}
.ns-title{font-family:var(--font-display);font-size:22px;font-weight:700;color:#134F88;display:flex;align-items:center;gap:8px;}
.ns-star{background:none;border:none;cursor:pointer;padding:2px;border-radius:6px;}
.ns-star svg{width:18px;height:18px;}
.ns-cancel{padding:9px 18px;border-radius:10px;background:none;border:none;cursor:pointer;font-size:13px;font-weight:600;color:var(--text2);text-decoration:none;display:inline-flex;align-items:center;}
.ns-cancel:hover{color:var(--text1);}
.ns-save{padding:9px 22px;border-radius:10px;background:#134F88;color:#fff;border:none;cursor:pointer;font-size:13px;font-weight:700;}
.ns-save:hover{background:#1A6BAD;}
.ns-save:disabled{opacity:.6;cursor:not-allowed;}
.ns-sendto{padding:9px 22px;border-radius:10px;background:linear-gradient(135deg,#134F88,#1a6bad);color:#fff;border:none;cursor:pointer;font-size:13px;font-weight:700;}
.ns-body{display:flex;flex-direction:column;gap:0;}
.ns-sec{background:var(--card);border:1px solid var(--border);border-radius:0;padding:0;border-bottom:none;}
.ns-sec:first-child{border-radius:var(--r) var(--r) 0 0;}
.ns-sec:last-child{border-radius:0 0 var(--r) var(--r);border-bottom:1px solid var(--border);margin-bottom:20px;}
.ns-sec-hd{display:flex;align-items:flex-start;justify-content:space-between;padding:18px 28px;cursor:pointer;gap:12px;}
.ns-sec-hd:hover{background:#FAFBFF;}
.ns-sec-title{font-family:var(--font-display);font-size:15px;font-weight:700;color:var(--text1);}
.ns-sec-sub{font-size:12px;color:var(--text3);margin-top:3px;}
.ns-chev{width:18px;height:18px;stroke:var(--text3);flex-shrink:0;transition:transform .2s;transform:rotate(180deg);}
.ns-chev.open{transform:rotate(0deg);}
.ns-sec-body{padding:0 28px 22px;}
.req{color:var(--red);}
.ns-row3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;}
@media(max-width:800px){.ns-row3{grid-template-columns:1fr;}}
.ns-row2{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
@media(max-width:600px){.ns-row2{grid-template-columns:1fr;}}
.ns-billing-grid{display:grid;grid-template-columns:240px 1fr;gap:24px;}
@media(max-width:800px){.ns-billing-grid{grid-template-columns:1fr;}}
.ns-field-lbl{font-size:11px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;}
.ns-field-lbl .req{color:var(--red);}
.ns-bill-to{font-size:12px;color:var(--text2);margin-bottom:2px;}
.ns-bill-name{font-size:14px;font-weight:700;color:var(--text1);margin-bottom:2px;}
.ns-bill-detail{font-size:12px;color:var(--text2);}
.ns-cust-links{display:flex;flex-direction:column;gap:2px;margin-top:6px;}
.ns-link{background:none;border:none;cursor:pointer;font-size:12px;color:#134F88;padding:0;text-decoration:underline;text-underline-offset:2px;text-align:left;}
.ns-cust-picker{position:absolute;top:100%;left:0;right:0;background:var(--card);border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:200;overflow:hidden;margin-top:4px;min-width:240px;}
.ns-picker-search{display:flex;align-items:center;gap:8px;padding:10px 14px;border-bottom:1px solid var(--border);}
.ns-picker-search svg{width:14px;height:14px;stroke:var(--text3);flex-shrink:0;}
.ns-picker-search input{border:none;outline:none;font-size:13px;flex:1;background:transparent;}
.ns-picker-item{display:flex;align-items:center;gap:10px;padding:10px 14px;cursor:pointer;}
.ns-picker-item:hover{background:var(--bg);}
.ns-pick-av{width:28px;height:28px;border-radius:50%;background:var(--blue-light);color:#134F88;font-weight:700;font-size:12px;display:flex;align-items:center;justify-content:center;}
.ns-pick-name{font-size:13px;font-weight:600;color:var(--text1);}
.ns-pick-code{font-size:11px;color:var(--text3);font-family:var(--font-mono);}
.ns-pick-new{width:100%;padding:10px 14px;background:none;border:none;border-top:1px solid var(--border);cursor:pointer;font-size:13px;color:#134F88;font-weight:600;text-align:left;}
.ns-items-sec{padding:0;}
.ns-items-table-wrap{overflow-x:auto;}
.ns-items-tbl{width:100%;border-collapse:collapse;font-size:13px;}
.ns-items-tbl thead tr{border-bottom:2px solid var(--border);}
.ns-items-tbl th{padding:12px 10px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text3);text-align:left;background:#FAFBFF;white-space:nowrap;}
.ns-items-tbl td{padding:10px 10px;border-bottom:1px solid #F2F4FC;vertical-align:middle;}
.ns-item-row:hover td{background:#F9FAFF;}
.ns-drag-col{width:28px;color:var(--text3);}
.ns-drag-handle{cursor:grab;}
.ns-drag-handle svg{width:13px;height:13px;stroke:currentColor;}
.ns-num-col{width:34px;text-align:center;color:var(--text2);}
.ns-desc-col{min-width:150px;}
.ns-qty-col{width:80px;}
.ns-price-col{width:130px;}
.ns-amt-col{width:110px;text-align:right;font-family:var(--font-mono);font-weight:700;color:var(--text1);white-space:nowrap;}
.ns-del-col{width:36px;}
.ns-item-ac{position:relative;}
.ns-item-in{width:100%;border:1px solid var(--border);border-radius:8px;padding:7px 10px;font-size:13px;outline:none;min-width:120px;font-family:var(--font-body);}
.ns-item-in:focus{border-color:rgba(19,79,136,.45);box-shadow:0 0 0 3px rgba(19,79,136,.1);}
.ns-item-dd{position:absolute;top:100%;left:0;right:0;background:var(--card);border:1px solid var(--border);border-radius:10px;box-shadow:0 8px 20px rgba(2,29,165,.1);z-index:200;overflow:hidden;margin-top:3px;}
.ns-item-sugg{display:flex;align-items:center;justify-content:space-between;padding:9px 12px;cursor:pointer;}
.ns-item-sugg:hover{background:var(--bg);}
.ns-sug-name{font-size:13px;font-weight:600;color:var(--text1);}
.ns-sug-sku{font-size:11px;font-family:var(--font-mono);color:var(--text3);}
.ns-desc-in{width:100%;border:1px solid var(--border);border-radius:8px;padding:7px 10px;font-family:var(--font-body);font-size:12px;resize:none;outline:none;box-sizing:border-box;}
.ns-desc-in:focus{border-color:rgba(19,79,136,.45);}
.ns-add-vat{background:none;border:none;cursor:pointer;font-size:11px;color:#134F88;padding:2px 0;display:block;margin-top:4px;text-decoration:underline;}
.ns-vat-row{display:flex;align-items:center;gap:10px;margin-top:6px;}
.ns-vat-label{font-size:12px;font-weight:600;color:var(--text2);}
.ns-vat-sel-wrap{width:120px;}
.ns-vat-select{height:32px;font-size:12px;padding:0 28px 0 8px;border-radius:8px;}
.ns-vat-amount{font-family:var(--font-mono);font-size:12px;color:var(--text2);margin-left:auto;}
.ns-num-in{width:100%;border:1px solid var(--border);border-radius:8px;padding:7px 8px;font-size:13px;font-family:var(--font-mono);outline:none;text-align:center;}
.ns-price-wrap{display:flex;align-items:center;border:1px solid var(--border);border-radius:8px;overflow:hidden;}
.ns-price-wrap:focus-within{border-color:rgba(19,79,136,.45);}
.ns-sar{padding:0 8px;font-size:11px;color:var(--text3);background:#F7F9FF;border-right:1px solid var(--border);height:34px;display:flex;align-items:center;flex-shrink:0;}
.ns-price-in{flex:1;border:none;outline:none;padding:0 8px;font-family:var(--font-mono);font-size:13px;min-width:60px;}
.ns-del-btn{width:28px;height:28px;border-radius:7px;background:none;border:1px solid transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text3);transition:all .12s;}
.ns-del-btn:hover:not(:disabled){background:#FFF0F1;border-color:rgba(207,16,32,.2);color:var(--red);}
.ns-del-btn:disabled{opacity:.3;cursor:not-allowed;}
.ns-del-btn svg{width:14px;height:14px;stroke:currentColor;}
.ns-add-item{display:flex;align-items:center;gap:7px;width:100%;padding:12px 20px;background:none;border:none;border-top:1px solid var(--border);cursor:pointer;font-size:13px;font-weight:600;color:#134F88;}
.ns-add-item:hover{background:var(--bg);}
.ns-add-item svg{width:14px;height:14px;stroke:currentColor;}
.ns-totals{padding:16px 24px;border-top:1px solid var(--border);display:flex;flex-direction:column;max-width:480px;margin-left:auto;}
.ns-tot-row{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #F2F4FC;gap:12px;}
.ns-tot-row:last-child{border:none;}
.ns-tot-lbl{font-size:13px;font-weight:600;color:var(--text1);}
.ns-tot-val{font-family:var(--font-mono);font-size:13px;font-weight:700;color:var(--text1);white-space:nowrap;}
.ns-grand-val{font-size:15px;color:#134F88;}
.ns-disc-ctrl{display:flex;align-items:center;gap:8px;}
.ns-disc-type{display:flex;border:1px solid var(--border);border-radius:8px;overflow:hidden;}
.ns-disc-btn{padding:5px 10px;background:none;border:none;cursor:pointer;font-size:12px;font-weight:600;color:var(--text2);}
.ns-disc-btn.active{background:#134F88;color:#fff;}
.ns-disc-btn+.ns-disc-btn{border-left:1px solid var(--border);}
.ns-disc-in{width:80px;border:1px solid var(--border);border-radius:8px;padding:5px 10px;font-size:13px;font-family:var(--font-mono);outline:none;text-align:center;}
.ns-curr-wrap{position:relative;display:inline-flex;align-items:center;}
.ns-curr-sel{appearance:none;border:1px solid var(--border);border-radius:9px;padding:6px 28px 6px 10px;font-size:13px;background:var(--card);outline:none;cursor:pointer;}
.ns-curr-arr{position:absolute;right:8px;width:13px;height:13px;stroke:var(--text3);pointer-events:none;}
.ns-notes-lbl{font-size:15px;font-weight:700;font-family:var(--font-display);color:var(--text1);padding:18px 28px 0;}
.ns-notes-div{height:1px;background:var(--border);margin:12px 28px;}
.ns-notes-in{width:100%;border:none;outline:none;font-family:var(--font-body);font-size:13px;color:var(--text1);resize:vertical;padding:0 28px 18px;background:transparent;box-sizing:border-box;}
.ns-notes-in::placeholder{color:var(--text3);}
.ns-adv-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
@media(max-width:700px){.ns-adv-grid{grid-template-columns:1fr;}}
.ns-textarea{width:100%;border:1px solid var(--border);border-radius:12px;padding:10px 12px;font-family:var(--font-body);font-size:13px;resize:vertical;outline:none;box-sizing:border-box;}
.ns-textarea:focus{border-color:rgba(19,79,136,.45);box-shadow:0 0 0 4px rgba(19,79,136,.12);}
.ns-sel-wrap{position:relative;}
.ns-select{width:100%;height:40px;border:1px solid var(--border);border-radius:12px;padding:0 36px 0 12px;font-size:13px;background:var(--card);outline:none;appearance:none;cursor:pointer;}
.ns-select:focus{border-color:rgba(19,79,136,.45);}
.ns-sel-arr{position:absolute;right:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;stroke:var(--text3);pointer-events:none;}
.ns-upload{border:2px dashed var(--border);border-radius:12px;padding:28px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;cursor:pointer;font-size:13px;color:var(--text3);}
.ns-upload:hover{border-color:#134F88;background:var(--blue-light);}
.ns-bottom-actions{display:flex;align-items:center;justify-content:flex-end;gap:8px;padding:18px 28px;border-top:1px solid var(--border);}
.save-banner{position:fixed;bottom:24px;inset-inline-end:24px;z-index:500;display:flex;align-items:center;gap:8px;background:linear-gradient(135deg,#134F88,#1A6BAD);color:#fff;padding:12px 20px;border-radius:12px;font-size:13px;font-weight:600;box-shadow:0 8px 24px rgba(19,79,136,.3);}
.save-banner svg{width:16px;height:16px;stroke:#fff;}
.fade-enter-active,.fade-leave-active{transition:all .3s cubic-bezier(.22,1,.36,1);}
.fade-enter-from{opacity:0;transform:translateY(10px);}
.fade-leave-to{opacity:0;transform:translateY(10px);}
</style>
