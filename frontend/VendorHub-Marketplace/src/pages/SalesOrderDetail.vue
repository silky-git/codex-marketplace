<template>
  <div v-if="order" class="sd-root">
    <div class="grad-bar a1"></div>

    <!-- Page Title Row -->
    <div class="sd-title-row a1">
      <div class="sd-title-left">
        <RouterLink to="/sales-orders" class="sd-back">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
        </RouterLink>
        <h1 class="sd-title">Sales Order: {{ order.no }}</h1>
        <span class="sd-badge" :class="statusClass(order.status)">{{ statusLabel(order.status) }}</span>
      </div>
      <div class="sd-title-right">
        <RouterLink to="/sales-orders/new" class="btn pri">New Sales Order</RouterLink>
        <RouterLink :to="'/sales-orders/'+order.no+'/edit'" class="btn ghost">Edit</RouterLink>
        <div class="sd-more-wrap">
          <button class="sd-more-btn" @click="showMore=!showMore" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
          </button>
          <div v-if="showMore" class="sd-more-menu">
            <button @click="showMore=false">Duplicate</button>
            <button @click="showMore=false">Print</button>
            <button @click="showMore=false">Download PDF</button>
            <div class="menu-div"></div>
            <button class="danger" @click="confirmDelete=true;showMore=false">Delete</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Two-column layout -->
    <div class="sd-layout a2">

      <!-- LEFT SIDEBAR -->
      <div class="sd-sidebar">

        <!-- Step: Create -->
        <div class="sd-step">
          <div class="sd-step-hd" @click="toggleStep('create')">
            <span class="sd-step-title">Create</span>
            <svg class="sd-chevron" :class="{open:openSteps.create}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.create" class="sd-step-body">
            <a href="#" class="sd-step-link">{{ order.createdBy }} created this invoice on {{ order.createdAt }}</a>
          </div>
        </div>

        <!-- Step: Send -->
        <div class="sd-step">
          <div class="sd-step-hd" @click="toggleStep('send')">
            <span class="sd-step-title">Send</span>
            <svg class="sd-chevron" :class="{open:openSteps.send}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.send" class="sd-step-body">
            <a href="#" class="sd-step-link" style="display:block;margin-bottom:12px;">Last Sent {{ order.sentAt }}</a>
            <div class="sd-step-btns">
              <button class="sd-btn-teal" type="button">Send Email</button>
              <button class="sd-btn-ghost" type="button">Mark Sent</button>
            </div>
          </div>
        </div>

        <!-- Step: Confirm -->
        <div class="sd-step">
          <div class="sd-step-hd" @click="toggleStep('confirm')">
            <span class="sd-step-title">Confirm</span>
            <svg class="sd-chevron" :class="{open:openSteps.confirm}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.confirm" class="sd-step-body">
            <div class="sd-step-status">Status: <a href="#" class="sd-step-link">{{ order.confirmStatus }}</a></div>
          </div>
        </div>

        <!-- Step: Convert -->
        <div class="sd-step">
          <div class="sd-step-hd" @click="toggleStep('convert')">
            <span class="sd-step-title">Convert</span>
            <svg class="sd-chevron" :class="{open:openSteps.convert}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.convert" class="sd-step-body">
            <div class="sd-step-status">Status: <a href="#" class="sd-step-link">{{ order.invoiceStatus }}</a></div>
          </div>
        </div>

        <!-- Step: Fulfillments -->
        <div class="sd-step">
          <div class="sd-step-hd" @click="toggleStep('fulfillments')">
            <span class="sd-step-title">Fulfillments</span>
            <svg class="sd-chevron" :class="{open:openSteps.fulfillments}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.fulfillments" class="sd-step-body">
            <div class="sd-step-desc">This is the description</div>
            <!-- Fulfillment tabs -->
            <div class="sd-fulfill-tabs">
              <button class="sd-ful-tab" :class="{active:fulfillTab==='direct'}" @click="fulfillTab='direct'" type="button">Direct Fulfillment</button>
              <button class="sd-ful-tab" :class="{active:fulfillTab==='pick'}" @click="fulfillTab='pick'" type="button">Pick Pack Ship</button>
            </div>
            <div class="sd-ful-tab-body">
              <div v-if="fulfillTab==='direct'">
                <button class="sd-btn-fulfill" type="button">Create Fulfillment</button>
              </div>
              <div v-else>
                <button class="sd-btn-fulfill" type="button">Create Pick Pack Ship</button>
              </div>
            </div>
          </div>
        </div>

      </div><!-- /sd-sidebar -->

      <!-- RIGHT: Document -->
      <div class="sd-doc-wrap">
        <div class="sd-document">

          <!-- Company header -->
          <div class="sd-doc-header">
            <div class="sd-doc-company">
              <div class="sd-doc-co-name">{{ order.company.name }}</div>
              <div class="sd-doc-co-addr">{{ order.company.address }}</div>
              <div class="sd-doc-co-addr">{{ order.company.country }}</div>
              <div class="sd-doc-co-vat">VAT Number:<br>{{ order.company.vat }}</div>
            </div>
            <div class="sd-doc-logo-box">
              <div class="sd-doc-logo-inner">
                <svg viewBox="0 0 80 80" fill="none" class="sd-logo-svg">
                  <rect x="8" y="8" width="64" height="64" rx="10" fill="none" stroke="#4A6FA5" stroke-width="2.5"/>
                  <path d="M20 62 L40 18 L60 62" stroke="#4A6FA5" stroke-width="2.5" fill="none" stroke-linejoin="round"/>
                  <path d="M27 47 L53 47" stroke="#4A6FA5" stroke-width="2" fill="none"/>
                  <line x1="16" y1="62" x2="64" y2="62" stroke="#4A6FA5" stroke-width="2"/>
                  <line x1="16" y1="18" x2="64" y2="18" stroke="#4A6FA5" stroke-width="1.5" stroke-dasharray="3 2"/>
                </svg>
                <div class="sd-logo-text">Steel Logo</div>
              </div>
            </div>
          </div>

          <div class="sd-doc-title-bar">Sales Order</div>

          <!-- Billing info -->
          <div class="sd-doc-billing">
            <div class="sd-doc-billing-left">
              <div class="sd-doc-billing-label">Sales Order To<br><span class="sd-doc-ar">أمر بيع إلى</span></div>
              <div class="sd-doc-billing-val">{{ order.customer }}</div>
              <div class="sd-doc-billing-addr">{{ order.billingAddress }}</div>
            </div>
            <div class="sd-doc-billing-right">
              <div class="sd-doc-meta-row">
                <span class="sd-doc-meta-label">Sales Order Number<br><span class="sd-doc-ar">رقم أمر البيع</span></span>
                <span class="sd-doc-meta-val">{{ order.no }}</span>
              </div>
              <div class="sd-doc-meta-row">
                <span class="sd-doc-meta-label">Sales Order Date<br><span class="sd-doc-ar">تاريخ أمر البيع</span></span>
                <span class="sd-doc-meta-val">{{ fmtDate(order.date) }}</span>
              </div>
              <div class="sd-doc-meta-row">
                <span class="sd-doc-meta-label">Expected Shipment Date:</span>
                <span class="sd-doc-meta-val">{{ fmtDate(order.shipmentDate) }}</span>
              </div>
            </div>
          </div>

          <!-- Items Table -->
          <div class="sd-items-wrap">
            <table class="sd-items-table">
              <thead>
                <tr>
                  <th class="sd-th-num">#</th>
                  <th>Items<br><span class="sd-th-ar">الصنف</span></th>
                  <th>Quantity<br><span class="sd-th-ar">الكمية</span></th>
                  <th>Price<br><span class="sd-th-ar">السعر</span></th>
                  <th>Subtotal<br><span class="sd-th-ar">المجموع الجزئي</span></th>
                  <th>VAT Rate<br><span class="sd-th-ar">معدل الضريبة</span></th>
                  <th>VAT<br><span class="sd-th-ar">الضريبة</span></th>
                  <th>Amount<br><span class="sd-th-ar">المبلغ</span></th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item,i) in order.items" :key="item.id">
                  <td class="sd-td-ctr">{{ i+1 }}</td>
                  <td>
                    <div class="sd-item-name">{{ item.name }}</div>
                    <div v-if="item.description" class="sd-item-desc">{{ item.description }}</div>
                  </td>
                  <td class="sd-td-ctr">{{ item.qty }}</td>
                  <td class="mono">﷼{{ formatMoney(item.price) }}</td>
                  <td class="mono">﷼{{ formatMoney(item.qty * item.price) }}</td>
                  <td class="sd-td-ctr">{{ item.vatRate }}%</td>
                  <td class="mono">﷼{{ formatMoney(item.qty * item.price * item.vatRate / 100) }}</td>
                  <td class="mono">﷼{{ formatMoney(item.qty * item.price * (1 + item.vatRate/100)) }}</td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Totals -->
          <div class="sd-totals">
            <div class="sd-total-row">
              <div class="sd-tl">Subtotal<br><span class="sd-ar">المجموع المرحلي</span></div>
              <div class="sd-tv mono">﷼{{ formatMoney(subtotal) }}</div>
            </div>
            <div class="sd-total-row">
              <div class="sd-tl">Discount ({{ order.discount }}%)<br><span class="sd-ar">الخصم (%{{ order.discount }})</span></div>
              <div class="sd-tv mono">﷼{{ formatMoney(discountAmt) }}</div>
            </div>
            <div class="sd-total-row">
              <div class="sd-tl">Total After Discount<br><span class="sd-ar">الإجمالي بعد الخصم</span></div>
              <div class="sd-tv mono">﷼{{ formatMoney(afterDiscount) }}</div>
            </div>
            <div class="sd-total-row">
              <div class="sd-tl">Vat ({{ order.vat }}%)<br><span class="sd-ar">ضريبة القيمة المضافة (%{{ order.vat }})</span></div>
              <div class="sd-tv mono">﷼{{ formatMoney(vatAmt) }}</div>
            </div>
            <div class="sd-total-row sd-total-hl">
              <div class="sd-tl">Total After Vat<br><span class="sd-ar">الإجمالي شامل الضريبة</span></div>
              <div class="sd-tv mono">﷼{{ formatMoney(afterVat) }}</div>
            </div>
            <div class="sd-total-row">
              <div class="sd-tl">Amount Paid<br><span class="sd-ar">مدفوع</span></div>
              <div class="sd-tv mono">﷼0</div>
            </div>
            <div class="sd-total-row sd-total-due">
              <div class="sd-tl">Due Amount<br><span class="sd-ar">المبلغ المتبقي</span></div>
              <div class="sd-tv mono">﷼{{ formatMoney(afterVat) }}</div>
            </div>
          </div>

          <!-- Notes -->
          <div v-if="order.notes" class="sd-doc-notes">{{ order.notes }}</div>

        </div><!-- /sd-document -->
      </div>

    </div><!-- /sd-layout -->

    <!-- Delete Modal -->
    <div v-if="confirmDelete" class="modal-backdrop" @click.self="confirmDelete=false">
      <div class="modal-box">
        <div class="modal-icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" class="modal-icon"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <h3 class="modal-title">Delete Sales Order?</h3>
        <p class="modal-sub">This will permanently remove <strong>{{ order.no }}</strong>.</p>
        <div class="modal-actions">
          <button class="btn-delete" @click="doDelete" type="button">Yes, Delete It!</button>
          <button class="btn-cancel" @click="confirmDelete=false" type="button">Cancel</button>
        </div>
      </div>
    </div>
  </div>

  <div v-else class="sd-not-found a1">
    <p>Sales Order not found.</p>
    <RouterLink to="/sales-orders" class="btn pri">Back to Sales Orders</RouterLink>
  </div>
</template>

<script setup>
import { computed, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { salesOrders } from '../data/mock'

const route = useRoute()
const router = useRouter()
const order = computed(() => salesOrders.find(s => s.no === route.params.no))
const showMore = ref(false)
const confirmDelete = ref(false)
const fulfillTab = ref('direct')
const openSteps = reactive({ create: true, send: true, confirm: true, convert: true, fulfillments: true })
function toggleStep(k) { openSteps[k] = !openSteps[k] }

const subtotal = computed(() => order.value?.items.reduce((s,i) => s + i.qty*i.price, 0) || 0)
const discountAmt = computed(() => {
  if (!order.value) return 0
  return order.value.discountType === '%'
    ? subtotal.value * order.value.discount / 100
    : order.value.discount
})
const afterDiscount = computed(() => subtotal.value - discountAmt.value)
const vatAmt = computed(() => order.value ? afterDiscount.value * order.value.vat / 100 : 0)
const afterVat = computed(() => afterDiscount.value + vatAmt.value)

function statusLabel(s) {
  return { invoiced:'Invoiced', open:'Open', draft:'Draft', fulfilled:'Fulfilled', overdue:'Overdue', confirmed:'Confirmed' }[s] || (s?s.charAt(0).toUpperCase()+s.slice(1):'')
}
function statusClass(s) {
  return { invoiced:'st-invoiced', open:'st-open', draft:'st-draft', fulfilled:'st-fulfilled', overdue:'st-overdue' }[s]||'st-draft'
}
function fmtDate(d) {
  if (!d) return ''
  const [y,m,dy] = d.split('-')
  const months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
  return `${parseInt(dy)} ${months[parseInt(m)-1]} ${y}`
}
function formatMoney(v) { try{return Number(v).toLocaleString(undefined,{minimumFractionDigits:0,maximumFractionDigits:0})}catch{return String(v)} }
function doDelete() { confirmDelete.value=false; router.push('/sales-orders') }
</script>

<style scoped>
.sd-root{display:flex;flex-direction:column;}

/* Title row */
.sd-title-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;gap:12px;flex-wrap:wrap;}
.sd-title-left{display:flex;align-items:center;gap:12px;flex-wrap:wrap;}
.sd-title-right{display:flex;align-items:center;gap:8px;}
.sd-back{display:flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;background:var(--bg);border:1.5px solid var(--border);flex-shrink:0;transition:all .15s;}
.sd-back:hover{border-color:#134F88;}
.sd-back svg{width:14px;height:14px;stroke:#134F88;}
.sd-title{font-family:var(--font-display);font-size:20px;font-weight:700;color:#134F88;}
.sd-badge{padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;}
.st-invoiced{background:#E0FFF5;color:#0BA872;}
.st-open{background:#EBEEff;color:#134F88;}
.st-draft{background:#EAF7F8;color:#49B8BF;}
.st-fulfilled{background:#EDFAF5;color:#0DB889;}
.st-overdue{background:#FFF0F1;color:var(--red);}
.sd-more-wrap{position:relative;}
.sd-more-btn{width:34px;height:34px;border-radius:9px;background:var(--bg);border:1.5px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;}
.sd-more-btn svg{width:18px;height:18px;stroke:var(--text2);}
.sd-more-menu{position:absolute;right:0;top:calc(100%+6px);background:var(--card);border:1px solid var(--border);border-radius:11px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:100;min-width:160px;overflow:hidden;}
.sd-more-menu button{display:block;width:100%;padding:10px 15px;font-size:13px;color:var(--text1);background:none;border:none;cursor:pointer;text-align:left;}
.sd-more-menu button:hover{background:var(--bg);}
.sd-more-menu button.danger{color:var(--red);}
.menu-div{height:1px;background:var(--border);margin:4px 0;}

/* Layout */
.sd-layout{display:grid;grid-template-columns:280px 1fr;gap:20px;align-items:start;}
@media(max-width:900px){.sd-layout{grid-template-columns:1fr;}}

/* Sidebar */
.sd-sidebar{background:var(--card);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow-sm);overflow:hidden;position:sticky;top:20px;}
.sd-step{border-bottom:1px solid var(--border);}
.sd-step:last-child{border-bottom:none;}
.sd-step-hd{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;cursor:pointer;user-select:none;transition:background .12s;}
.sd-step-hd:hover{background:var(--bg);}
.sd-step-title{font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--text1);}
.sd-chevron{width:16px;height:16px;stroke:var(--text3);transition:transform .2s;transform:rotate(180deg);}
.sd-chevron.open{transform:rotate(0deg);}
.sd-step-body{padding:4px 18px 16px;}
.sd-step-link{font-size:12.5px;color:#134F88;text-decoration:underline;text-underline-offset:2px;font-weight:500;}
.sd-step-status{font-size:12.5px;color:var(--text2);}
.sd-step-desc{font-size:12px;color:var(--text3);margin-bottom:12px;line-height:1.5;}
.sd-step-btns{display:flex;gap:8px;flex-wrap:wrap;}
.sd-btn-teal{padding:7px 16px;border-radius:9px;background:linear-gradient(135deg,#134F88,#1A6BAD);color:#fff;border:none;cursor:pointer;font-size:13px;font-weight:600;}
.sd-btn-ghost{padding:7px 14px;border-radius:9px;background:var(--bg);border:1.5px solid var(--border);color:var(--text1);cursor:pointer;font-size:13px;font-weight:600;}
.sd-fulfill-tabs{display:flex;gap:0;border-bottom:2px solid var(--border);margin-bottom:12px;}
.sd-ful-tab{padding:8px 12px;background:none;border:none;cursor:pointer;font-size:12px;font-weight:600;color:var(--text2);border-bottom:2px solid transparent;margin-bottom:-2px;transition:all .15s;}
.sd-ful-tab.active{color:#134F88;border-bottom-color:#134F88;}
.sd-btn-fulfill{padding:8px 18px;border-radius:9px;background:#49B8BF;color:#fff;border:none;cursor:pointer;font-size:13px;font-weight:700;transition:background .15s;}
.sd-btn-fulfill:hover{background:#3aa5ab;}

/* Document */
.sd-doc-wrap{overflow-x:auto;}
.sd-document{background:var(--card);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow-sm);min-width:480px;overflow:hidden;}
.sd-doc-header{display:flex;align-items:flex-start;justify-content:space-between;padding:24px 28px 18px;border-bottom:1px solid var(--border);gap:16px;}
.sd-doc-co-name{font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--text1);margin-bottom:4px;}
.sd-doc-co-addr{font-size:12px;color:var(--text2);line-height:1.6;}
.sd-doc-co-vat{font-size:11px;color:var(--text3);margin-top:6px;line-height:1.6;}
.sd-doc-logo-box{flex-shrink:0;}
.sd-doc-logo-inner{width:105px;height:105px;border:1.5px solid var(--border);border-radius:10px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;background:#F9FAFF;}
.sd-logo-svg{width:70px;height:70px;}
.sd-logo-text{font-size:10px;color:var(--text3);font-weight:600;}
.sd-doc-title-bar{text-align:center;padding:12px;font-family:var(--font-display);font-size:15px;font-weight:700;color:var(--text1);border-bottom:1px solid var(--border);}
.sd-doc-billing{display:flex;gap:20px;padding:18px 28px;border-bottom:1px solid var(--border);flex-wrap:wrap;}
.sd-doc-billing-left{flex:1;min-width:160px;}
.sd-doc-billing-right{flex:1;min-width:200px;display:flex;flex-direction:column;gap:6px;}
.sd-doc-billing-label{font-size:12px;font-weight:700;color:var(--text1);margin-bottom:3px;}
.sd-doc-ar{font-size:10px;color:var(--text3);font-weight:400;}
.sd-doc-billing-val{font-size:13px;font-weight:700;color:var(--text1);margin-bottom:4px;}
.sd-doc-billing-addr{font-size:11.5px;color:var(--text2);line-height:1.6;white-space:pre-line;}
.sd-doc-meta-row{display:flex;justify-content:space-between;gap:12px;padding:5px 0;border-bottom:1px solid #F2F4FC;font-size:12px;}
.sd-doc-meta-label{color:var(--text2);line-height:1.4;}
.sd-doc-meta-val{font-family:var(--font-mono);font-weight:600;color:var(--text1);white-space:nowrap;}

/* Items table */
.sd-items-wrap{overflow-x:auto;}
.sd-items-table{width:100%;border-collapse:collapse;}
.sd-items-table thead tr{background:#2D3748;}
.sd-items-table th{padding:10px 12px;font-size:11px;font-weight:700;color:#fff;text-align:left;line-height:1.3;white-space:nowrap;}
.sd-th-num{width:34px;text-align:center;}
.sd-th-ar{font-size:9px;font-weight:400;opacity:.75;display:block;}
.sd-items-table td{padding:11px 12px;border-bottom:1px solid #F2F4FC;font-size:13px;vertical-align:middle;}
.sd-items-table tr:last-child td{border:none;}
.sd-td-ctr{text-align:center;}
.sd-item-name{font-weight:600;color:var(--text1);}
.sd-item-desc{font-size:11px;color:var(--text3);margin-top:2px;}
.mono{font-family:var(--font-mono);}

/* Totals */
.sd-totals{padding:14px 28px;border-top:1px solid var(--border);display:flex;flex-direction:column;}
.sd-total-row{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #F2F4FC;gap:16px;}
.sd-total-row:last-child{border:none;}
.sd-tl{font-size:12px;color:var(--text2);line-height:1.4;}
.sd-ar{font-size:9px;color:var(--text3);display:block;}
.sd-tv{font-family:var(--font-mono);font-size:13px;font-weight:700;color:var(--text1);}
.sd-total-hl .sd-tl{font-weight:700;color:var(--text1);}
.sd-total-hl .sd-tv{color:#134F88;font-size:14px;}
.sd-total-due .sd-tl{font-weight:700;color:var(--text1);}
.sd-total-due .sd-tv{color:#134F88;font-size:14px;font-weight:800;}
.sd-doc-notes{padding:14px 28px;border-top:1px solid var(--border);font-size:13px;color:var(--text2);}
.sd-not-found{display:flex;flex-direction:column;align-items:center;gap:16px;padding:80px 20px;color:var(--text3);}

/* Modal */
.modal-backdrop{position:fixed;inset:0;background:rgba(2,29,165,.18);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;z-index:1000;}
.modal-box{background:var(--card);border-radius:18px;padding:40px 36px;text-align:center;width:100%;max-width:420px;box-shadow:0 24px 64px rgba(2,29,165,.2);}
.modal-icon-wrap{display:flex;justify-content:center;margin-bottom:16px;}
.modal-icon{width:56px;height:56px;stroke:#D97706;}
.modal-title{font-family:var(--font-display);font-size:20px;font-weight:700;color:var(--text1);margin-bottom:8px;}
.modal-sub{font-size:13px;color:var(--text2);margin-bottom:28px;}
.modal-actions{display:flex;gap:10px;justify-content:center;}
.btn-delete{padding:10px 24px;border-radius:10px;background:var(--red);color:#fff;font-size:14px;font-weight:700;border:none;cursor:pointer;}
.btn-cancel{padding:10px 24px;border-radius:10px;background:var(--bg);color:var(--text2);font-size:14px;font-weight:600;border:1px solid var(--border);cursor:pointer;}
</style>
