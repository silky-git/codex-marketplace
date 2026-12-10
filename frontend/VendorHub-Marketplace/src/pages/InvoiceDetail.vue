<template>
  <div v-if="inv" class="sd-root">
    <div class="grad-bar a1"></div>

    <div class="sd-title-row a1">
      <div class="sd-title-left">
        <RouterLink to="/invoices" class="sd-back">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
        </RouterLink>
        <h1 class="sd-title">VAT Invoice: {{ inv.no }}</h1>
        <span class="sd-badge" :class="statusClass(inv.status)">{{ statusLabel(inv.status) }}</span>
      </div>
      <div class="sd-title-right">
        <RouterLink to="/invoices/new" class="btn pri">New VAT Invoice</RouterLink>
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

    <div class="sd-layout a2">
      <!-- LEFT SIDEBAR -->
      <div class="sd-sidebar">
        <div class="sd-step">
          <div class="sd-step-hd" @click="toggleStep('create')">
            <span class="sd-step-title">Create</span>
            <svg class="sd-chevron" :class="{open:openSteps.create}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.create" class="sd-step-body">
            <a href="#" class="sd-step-link">{{ inv.createdBy }} created this invoice on {{ inv.createdAt }}</a>
          </div>
        </div>

        <div class="sd-step">
          <div class="sd-step-hd" @click="toggleStep('send')">
            <span class="sd-step-title">Send</span>
            <svg class="sd-chevron" :class="{open:openSteps.send}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.send" class="sd-step-body">
            <a href="#" class="sd-step-link" style="display:block;margin-bottom:12px;">Last Sent {{ inv.sentAt }}</a>
            <div class="sd-step-btns">
              <button class="sd-btn-teal" type="button">Send Email</button>
              <button class="sd-btn-ghost" type="button">Mark Sent</button>
              <button class="sd-btn-ghost" type="button">Share Link</button>
            </div>
          </div>
        </div>

        <div class="sd-step">
          <div class="sd-step-hd" @click="toggleStep('getpaid')">
            <span class="sd-step-title">Get Paid</span>
            <svg class="sd-chevron" :class="{open:openSteps.getpaid}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.getpaid" class="sd-step-body">
            <div class="sd-pay-due">Amount due: <span class="sd-pay-amount">﷼{{ formatMoney(afterVat) }}</span></div>
            <button class="sd-btn-teal" type="button" style="margin-top:10px;">Add Payment</button>
            <div class="sd-pay-info">
              <div class="sd-pay-label">Payment received :</div>
              <div class="sd-pay-val">No records.</div>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: Document -->
      <div class="sd-doc-wrap">
        <div class="sd-document">
          <div class="sd-doc-header">
            <div class="sd-doc-company">
              <div class="sd-doc-co-name">{{ inv.company.name }}</div>
              <div class="sd-doc-co-addr">{{ inv.company.address }}</div>
              <div class="sd-doc-co-addr">{{ inv.company.country }}</div>
              <div class="sd-doc-co-vat">VAT Number:<br>{{ inv.company.vat }}</div>
            </div>
            <div class="sd-doc-qr-logo">
              <div class="sd-doc-qr">
                <svg viewBox="0 0 60 60" class="sd-qr-placeholder"><rect width="60" height="60" rx="4" fill="#f0f2f8"/><rect x="8" y="8" width="16" height="16" rx="2" fill="#134F88" opacity=".3"/><rect x="36" y="8" width="16" height="16" rx="2" fill="#134F88" opacity=".3"/><rect x="8" y="36" width="16" height="16" rx="2" fill="#134F88" opacity=".3"/><rect x="28" y="28" width="6" height="6" fill="#134F88" opacity=".2"/><rect x="38" y="38" width="14" height="14" rx="2" fill="#134F88" opacity=".15"/></svg>
              </div>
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

          <div class="sd-doc-title-bar">VAT Invoice<br><span class="sd-doc-ar">فاتورة ضريبية</span></div>

          <div class="sd-doc-billing">
            <div class="sd-doc-billing-left">
              <div class="sd-doc-billing-label">To<br><span class="sd-doc-ar">فاتورة الضريبة الى</span></div>
              <div class="sd-doc-billing-val">{{ inv.customer }}</div>
              <div class="sd-doc-billing-addr">{{ inv.billingAddress }}</div>
            </div>
            <div class="sd-doc-billing-right">
              <div class="sd-doc-meta-row">
                <span class="sd-doc-meta-label">Invoice Number<br><span class="sd-doc-ar">رقم فاتورة البيع</span></span>
                <span class="sd-doc-meta-val">{{ inv.no }}</span>
              </div>
              <div class="sd-doc-meta-row">
                <span class="sd-doc-meta-label">Invoice Date<br><span class="sd-doc-ar">تاريخ فاتورة البيع</span></span>
                <span class="sd-doc-meta-val">{{ fmtDate(inv.date) }}</span>
              </div>
              <div class="sd-doc-meta-row">
                <span class="sd-doc-meta-label">Due Date<br><span class="sd-doc-ar">تاريخ الاستحقاق</span></span>
                <span class="sd-doc-meta-val">{{ fmtDate(inv.due) }}</span>
              </div>
            </div>
          </div>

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
                <tr v-for="(item,i) in inv.items" :key="item.id">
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

          <div class="sd-totals">
            <div class="sd-total-row"><div class="sd-tl">Subtotal<br><span class="sd-ar">المجموع المرحلي</span></div><div class="sd-tv mono">﷼{{ formatMoney(subtotal) }}</div></div>
            <div class="sd-total-row"><div class="sd-tl">Discount ({{ inv.discount }}%)<br><span class="sd-ar">الخصم (%{{ inv.discount }})</span></div><div class="sd-tv mono">﷼{{ formatMoney(discountAmt) }}</div></div>
            <div class="sd-total-row"><div class="sd-tl">Total After Discount<br><span class="sd-ar">الإجمالي بعد الخصم</span></div><div class="sd-tv mono">﷼{{ formatMoney(afterDiscount) }}</div></div>
            <div class="sd-total-row"><div class="sd-tl">Vat ({{ inv.vat }}%)<br><span class="sd-ar">ضريبة القيمة المضافة (%{{ inv.vat }})</span></div><div class="sd-tv mono">﷼{{ formatMoney(vatAmt) }}</div></div>
            <div class="sd-total-row sd-total-hl"><div class="sd-tl">Total After Vat<br><span class="sd-ar">الإجمالي شامل الضريبة</span></div><div class="sd-tv mono">﷼{{ formatMoney(afterVat) }}</div></div>
            <div class="sd-total-row"><div class="sd-tl">Amount Paid<br><span class="sd-ar">مدفوع</span></div><div class="sd-tv mono">﷼0</div></div>
            <div class="sd-total-row sd-total-due"><div class="sd-tl">Due Amount<br><span class="sd-ar">المبلغ المتبقي</span></div><div class="sd-tv mono">﷼{{ formatMoney(afterVat) }}</div></div>
          </div>

          <div v-if="inv.notes" class="sd-doc-notes">{{ inv.notes }}</div>
        </div>
      </div>
    </div>

    <div v-if="confirmDelete" class="modal-backdrop" @click.self="confirmDelete=false">
      <div class="modal-box">
        <div class="modal-icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" class="modal-icon"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
        <h3 class="modal-title">Delete Invoice?</h3>
        <p class="modal-sub">This will permanently remove <strong>{{ inv.no }}</strong>.</p>
        <div class="modal-actions">
          <button class="btn-delete" @click="doDelete" type="button">Yes, Delete It!</button>
          <button class="btn-cancel" @click="confirmDelete=false" type="button">Cancel</button>
        </div>
      </div>
    </div>
  </div>

  <div v-else class="sd-not-found a1">
    <p>Invoice not found.</p>
    <RouterLink to="/invoices" class="btn pri">Back to Invoices</RouterLink>
  </div>
</template>

<script setup>
import { computed, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { invoices } from '../data/mock'

const route = useRoute()
const router = useRouter()
const inv = computed(() => invoices.find(s => s.no === route.params.no))
const showMore = ref(false)
const confirmDelete = ref(false)
const openSteps = reactive({ create: true, send: true, getpaid: true })
function toggleStep(k) { openSteps[k] = !openSteps[k] }

const subtotal = computed(() => inv.value?.items.reduce((s,i) => s + i.qty*i.price, 0) || 0)
const discountAmt = computed(() => {
  if (!inv.value) return 0
  return inv.value.discountType === '%' ? subtotal.value * inv.value.discount / 100 : inv.value.discount
})
const afterDiscount = computed(() => subtotal.value - discountAmt.value)
const vatAmt = computed(() => inv.value ? afterDiscount.value * inv.value.vat / 100 : 0)
const afterVat = computed(() => afterDiscount.value + vatAmt.value)

function statusLabel(s) { return { sent:'Sent', draft:'Draft', paid:'Paid', overdue:'Overdue' }[s] || (s?s.charAt(0).toUpperCase()+s.slice(1):'') }
function statusClass(s) { return { sent:'st-sent', paid:'st-paid', draft:'st-draft', overdue:'st-overdue' }[s]||'st-draft' }
function fmtDate(d) {
  if (!d) return ''
  const [y,m,dy] = d.split('-')
  const months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
  return `${parseInt(dy)} ${months[parseInt(m)-1]} ${y}`
}
function formatMoney(v) { try{return Number(v).toLocaleString(undefined,{minimumFractionDigits:0,maximumFractionDigits:0})}catch{return String(v)} }
function doDelete() { confirmDelete.value=false; router.push('/invoices') }
</script>

<style scoped>
.sd-root{display:flex;flex-direction:column;}
.sd-title-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;gap:12px;flex-wrap:wrap;}
.sd-title-left{display:flex;align-items:center;gap:12px;flex-wrap:wrap;}
.sd-title-right{display:flex;align-items:center;gap:8px;}
.sd-back{display:flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;background:var(--bg);border:1.5px solid var(--border);flex-shrink:0;transition:all .15s;}
.sd-back:hover{border-color:#134F88;}
.sd-back svg{width:14px;height:14px;stroke:#134F88;}
.sd-title{font-family:var(--font-display);font-size:20px;font-weight:700;color:#134F88;}
.sd-badge{padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;}
.st-sent{background:#134F88;color:#fff;}
.st-paid{background:#E0FFF5;color:#0BA872;}
.st-draft{background:#EAF7F8;color:#49B8BF;}
.st-overdue{background:#FFF0F1;color:var(--red);}
.sd-more-wrap{position:relative;}
.sd-more-btn{width:34px;height:34px;border-radius:9px;background:var(--bg);border:1.5px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;}
.sd-more-btn svg{width:18px;height:18px;stroke:var(--text2);}
.sd-more-menu{position:absolute;right:0;top:calc(100%+6px);background:var(--card);border:1px solid var(--border);border-radius:11px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:100;min-width:160px;overflow:hidden;}
.sd-more-menu button{display:block;width:100%;padding:10px 15px;font-size:13px;color:var(--text1);background:none;border:none;cursor:pointer;text-align:left;}
.sd-more-menu button:hover{background:var(--bg);}
.sd-more-menu button.danger{color:var(--red);}
.menu-div{height:1px;background:var(--border);margin:4px 0;}
.sd-layout{display:grid;grid-template-columns:280px 1fr;gap:20px;align-items:start;}
@media(max-width:900px){.sd-layout{grid-template-columns:1fr;}}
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
.sd-step-btns{display:flex;gap:8px;flex-wrap:wrap;}
.sd-btn-teal{padding:8px 16px;border-radius:9px;background:#134F88;color:#fff;border:none;cursor:pointer;font-size:12px;font-weight:700;}
.sd-btn-ghost{padding:8px 16px;border-radius:9px;background:var(--bg);color:var(--text2);border:1px solid var(--border);cursor:pointer;font-size:12px;font-weight:600;}
.sd-pay-due{font-size:13px;color:#134F88;font-weight:600;}
.sd-pay-amount{font-family:var(--font-mono);font-weight:700;}
.sd-pay-info{margin-top:14px;font-size:12px;color:var(--text3);}
.sd-pay-label{font-weight:600;color:var(--text2);margin-bottom:2px;}
/* Document */
.sd-doc-wrap{min-width:0;}
.sd-document{background:var(--card);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow-sm);overflow:hidden;}
.sd-doc-header{display:flex;justify-content:space-between;padding:28px 28px 12px;gap:16px;flex-wrap:wrap;}
.sd-doc-company{font-size:13px;color:var(--text1);}
.sd-doc-co-name{font-weight:700;font-size:15px;margin-bottom:4px;}
.sd-doc-co-addr{font-size:12px;color:var(--text2);}
.sd-doc-co-vat{font-size:12px;color:var(--text2);margin-top:8px;}
.sd-doc-qr-logo{display:flex;align-items:flex-start;gap:14px;}
.sd-doc-qr{width:70px;height:70px;}
.sd-qr-placeholder{width:100%;height:100%;}
.sd-doc-logo-inner{display:flex;flex-direction:column;align-items:center;gap:4px;border:1.5px solid var(--border);border-radius:10px;padding:10px 14px;}
.sd-logo-svg{width:48px;height:48px;}
.sd-logo-text{font-size:11px;font-weight:700;color:var(--text2);}
.sd-doc-title-bar{text-align:center;font-family:var(--font-display);font-weight:700;font-size:15px;color:var(--text1);padding:12px;border-top:1px solid var(--border);border-bottom:1px solid var(--border);}
.sd-doc-ar{font-size:11px;color:var(--text3);font-weight:400;}
.sd-doc-billing{display:flex;justify-content:space-between;padding:18px 28px;gap:20px;flex-wrap:wrap;border-bottom:1px solid var(--border);}
.sd-doc-billing-left{flex:1;min-width:200px;}
.sd-doc-billing-right{min-width:260px;}
.sd-doc-billing-label{font-size:12px;color:var(--text2);margin-bottom:6px;}
.sd-doc-billing-val{font-size:14px;font-weight:700;color:var(--text1);margin-bottom:4px;}
.sd-doc-billing-addr{font-size:12px;color:var(--text2);white-space:pre-line;}
.sd-doc-meta-row{display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #F2F4FC;gap:12px;}
.sd-doc-meta-label{font-size:11px;color:var(--text2);}
.sd-doc-meta-val{font-size:12px;font-family:var(--font-mono);font-weight:600;color:var(--text1);}
.sd-items-wrap{overflow-x:auto;}
.sd-items-table{width:100%;border-collapse:collapse;font-size:12px;}
.sd-items-table thead tr{background:#F0F3FB;}
.sd-items-table th{padding:10px 12px;font-size:10px;font-weight:700;text-transform:uppercase;color:var(--text2);text-align:left;white-space:nowrap;}
.sd-th-num{width:30px;text-align:center;}
.sd-th-ar{font-size:9px;color:var(--text3);text-transform:none;font-weight:400;}
.sd-items-table td{padding:10px 12px;border-bottom:1px solid #F2F4FC;}
.sd-td-ctr{text-align:center;}
.sd-item-name{font-weight:600;}
.sd-item-desc{font-size:11px;color:var(--text3);margin-top:2px;}
.mono{font-family:var(--font-mono);font-weight:600;}
.sd-totals{padding:12px 28px;display:flex;flex-direction:column;max-width:420px;margin-left:auto;}
.sd-total-row{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #F2F4FC;font-size:12px;}
.sd-total-row:last-child{border:none;}
.sd-tl{color:var(--text2);}
.sd-ar{font-size:10px;color:var(--text3);}
.sd-tv{color:var(--text1);}
.sd-total-hl{font-weight:700;}
.sd-total-due .sd-tv{color:#134F88;font-weight:700;}
.sd-doc-notes{padding:18px 28px;font-size:13px;color:var(--text2);border-top:1px solid var(--border);}
.sd-not-found{text-align:center;padding:60px 20px;}
/* Modal */
.modal-backdrop{position:fixed;inset:0;background:rgba(2,29,165,.18);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;z-index:1000;}
.modal-box{background:var(--card);border-radius:18px;padding:32px 28px;width:100%;max-width:380px;box-shadow:0 24px 64px rgba(2,29,165,.2);text-align:center;}
.modal-icon-wrap{margin-bottom:14px;}
.modal-icon{width:40px;height:40px;stroke:var(--red);}
.modal-title{font-family:var(--font-display);font-size:18px;font-weight:700;color:var(--text1);margin-bottom:6px;}
.modal-sub{font-size:13px;color:var(--text2);margin-bottom:20px;}
.modal-actions{display:flex;justify-content:center;gap:10px;}
.btn-delete{padding:9px 22px;border-radius:10px;background:var(--red);color:#fff;border:none;cursor:pointer;font-size:13px;font-weight:700;}
.btn-cancel{padding:9px 22px;border-radius:10px;background:var(--bg);color:var(--text2);font-size:13px;font-weight:600;border:1px solid var(--border);cursor:pointer;}
</style>
