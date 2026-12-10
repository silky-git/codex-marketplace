<template>
  <div v-if="quotation" class="qd-root">
    <div class="grad-bar a1"></div>

    <!-- Two-column layout -->
    <div class="qd-layout a2">

      <!-- LEFT SIDEBAR: Workflow -->
      <div class="qd-sidebar">
        <!-- Title -->
        <div class="qd-head">
          <RouterLink to="/quotations" class="qd-back">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
          </RouterLink>
          <div>
            <div class="qd-title-row">
              <h1 class="qd-title">Quotation: {{ quotation.no }}</h1>
              <span class="qd-status-badge" :class="statusClass(quotation.status)">{{ capitalize(quotation.status) }}</span>
            </div>
          </div>
        </div>

        <!-- Draft warning -->
        <div v-if="quotation.status==='draft'" class="qd-draft-warn">
          This is a <strong>DRAFT</strong> quotation and will be reflected to charts after it gets sent.
        </div>

        <!-- Sent/approved info banner -->
        <div v-if="quotation.status==='approved'" class="qd-approved-banner">
          This quotation has been <strong>approved</strong> by the contact.
        </div>

        <!-- Step: Create -->
        <div class="qd-step">
          <div class="qd-step-hd" @click="toggleStep('create')">
            <div class="qd-step-title">Create</div>
            <svg class="qd-step-chevron" :class="{ open: openSteps.create }" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.create" class="qd-step-body">
            <p class="qd-step-info">
              <strong>{{ quotation.createdBy }}</strong> created this invoice on <strong>{{ quotation.createdAt }}</strong>
            </p>
            <button class="qd-link-btn" type="button">Edit</button>
          </div>
        </div>

        <!-- Step: Send -->
        <div class="qd-step">
          <div class="qd-step-hd" @click="toggleStep('send')">
            <div class="qd-step-title">Send</div>
            <svg class="qd-step-chevron" :class="{ open: openSteps.send }" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.send" class="qd-step-body">
            <div class="qd-step-status">
              Status: <span>{{ quotation.sentStatus || '—' }}</span>
            </div>
            <div class="qd-step-btns">
              <button class="qd-btn-primary" type="button" @click="sendEmail">Send Email</button>
              <button class="qd-btn-ghost" type="button" @click="markSent">Mark Sent</button>
              <button class="qd-btn-ghost" type="button">Share Link</button>
            </div>
          </div>
        </div>

        <!-- Step: Confirm -->
        <div class="qd-step">
          <div class="qd-step-hd" @click="toggleStep('confirm')">
            <div class="qd-step-title">Confirm</div>
            <svg class="qd-step-chevron" :class="{ open: openSteps.confirm }" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.confirm" class="qd-step-body">
            <div class="qd-step-status">
              Status: <span>Awaiting contact's action</span>
            </div>
            <div class="qd-step-btns">
              <button class="qd-btn-approve" type="button" @click="markApproved">Mark Approved</button>
              <button class="qd-btn-refuse" type="button" @click="markRefused">Mark Refused</button>
            </div>
          </div>
        </div>

        <!-- Step: Convert -->
        <div class="qd-step">
          <div class="qd-step-hd" @click="toggleStep('convert')">
            <div class="qd-step-title">Convert</div>
            <svg class="qd-step-chevron" :class="{ open: openSteps.convert }" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.convert" class="qd-step-body">
            <div class="qd-step-status">
              Status: <span>{{ quotation.invoiceStatus }}</span>
            </div>
            <button class="qd-btn-primary" type="button" @click="convertToInvoice">Convert to Invoice</button>
          </div>
        </div>

        <!-- Action buttons -->
        <div class="qd-sidebar-actions">
          <RouterLink :to="'/quotations/new'" class="btn pri qd-new-btn">New Quotation</RouterLink>
          <RouterLink :to="'/quotations/'+quotation.no+'/edit'" class="btn ghost">Edit</RouterLink>
          <div class="qd-more-wrap">
            <button class="qd-more-btn" @click="showMore=!showMore" type="button">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
            </button>
            <div v-if="showMore" class="qd-more-menu">
              <button @click="showMore=false">Duplicate</button>
              <button @click="showMore=false">Print</button>
              <button @click="showMore=false">Download PDF</button>
              <div class="menu-div"></div>
              <button class="danger" @click="confirmDelete=true;showMore=false">Delete</button>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: Document Preview -->
      <div class="qd-doc-wrap">
        <div class="qd-document">

          <!-- Company header -->
          <div class="qd-doc-header">
            <div class="qd-doc-company">
              <div class="qd-doc-co-name">{{ quotation.company.name }}</div>
              <div class="qd-doc-co-addr">{{ quotation.company.address }}</div>
              <div class="qd-doc-co-addr">{{ quotation.company.country }}</div>
              <div class="qd-doc-co-vat">VAT Number: {{ quotation.company.vat }}</div>
            </div>
            <div class="qd-doc-logo-box">
              <div class="qd-doc-logo-inner">
                <svg viewBox="0 0 80 80" fill="none" class="qd-logo-svg">
                  <rect x="10" y="10" width="60" height="60" rx="8" fill="none" stroke="#4A5568" stroke-width="2.5"/>
                  <path d="M20 60 L40 20 L60 60" stroke="#4A5568" stroke-width="2.5" fill="none"/>
                  <path d="M28 45 L52 45" stroke="#4A5568" stroke-width="2" fill="none"/>
                  <circle cx="40" cy="20" r="4" fill="#4A5568"/>
                </svg>
                <div class="qd-logo-text">Steel Logo</div>
              </div>
            </div>
          </div>

          <div class="qd-doc-title-bar">Quotation</div>

          <!-- Billing info -->
          <div class="qd-doc-billing">
            <div class="qd-doc-billing-left">
              <div class="qd-doc-billing-label">general.quotation_to</div>
              <div class="qd-doc-billing-sublabel">general.quotation_to</div>
              <div class="qd-doc-billing-val">{{ quotation.customer === 'N/A' ? 'N/A' : quotation.customer }}</div>
              <div style="margin-top:12px;font-size:11px;color:#6B7280;">{{ quotation.company.name.toLowerCase().replace(' ','')+''+'@silkysys.com' }}</div>
            </div>
            <div class="qd-doc-billing-right">
              <div class="qd-doc-meta-row">
                <span class="qd-doc-meta-label">Quotation Number<br><span class="qd-doc-meta-ar">رقم عرض السعر</span></span>
                <span class="qd-doc-meta-val">{{ quotation.no }}</span>
              </div>
              <div class="qd-doc-meta-row">
                <span class="qd-doc-meta-label">Quotation Date<br><span class="qd-doc-meta-ar">تاريخ تقديرية عرض السعر</span></span>
                <span class="qd-doc-meta-val">{{ fmtDate(quotation.date) }}</span>
              </div>
              <div class="qd-doc-meta-row">
                <span class="qd-doc-meta-label">Expiry Date:</span>
                <span class="qd-doc-meta-val">{{ fmtDate(quotation.expiryDate) }}</span>
              </div>
            </div>
          </div>

          <!-- Items Table -->
          <div class="qd-items-wrap">
            <table class="qd-items-table">
              <thead>
                <tr>
                  <th class="qd-th-num">#</th>
                  <th>Items<br><span class="qd-th-ar">الصنف</span></th>
                  <th>Quantity<br><span class="qd-th-ar">الكمية</span></th>
                  <th>Price<br><span class="qd-th-ar">السعر</span></th>
                  <th>Subtotal<br><span class="qd-th-ar">المجموع الجزئي</span></th>
                  <th>VAT Rate<br><span class="qd-th-ar">معدل الضريبة</span></th>
                  <th>VAT<br><span class="qd-th-ar">الضريبة</span></th>
                  <th>Amount<br><span class="qd-th-ar">المبلغ</span></th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, i) in quotation.items" :key="item.id">
                  <td class="qd-td-center">{{ i+1 }}</td>
                  <td>{{ item.name }}</td>
                  <td class="qd-td-center">{{ item.qty }}</td>
                  <td class="mono">﷼{{ formatMoney(item.price) }}</td>
                  <td class="mono">﷼{{ formatMoney(item.qty * item.price) }}</td>
                  <td class="qd-td-center">{{ item.vatRate }}%</td>
                  <td class="mono">﷼{{ formatMoney((item.qty * item.price * item.vatRate)/100) }}</td>
                  <td class="mono">﷼{{ formatMoney(item.qty * item.price * (1 + item.vatRate/100)) }}</td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Totals -->
          <div class="qd-totals">
            <div class="qd-total-row">
              <div class="qd-total-label">Subtotal<br><span class="qd-total-label-ar">المجموع المرحلي</span></div>
              <div class="qd-total-val mono">﷼{{ formatMoney(subtotal) }}</div>
            </div>
            <div class="qd-total-row">
              <div class="qd-total-label">Discount ({{ quotation.discountType === '%' ? quotation.discount+'%' : '﷼'+quotation.discount }})<br><span class="qd-total-label-ar">التخفيض (%{{ quotation.discount }})</span></div>
              <div class="qd-total-val mono">﷼{{ formatMoney(discountAmt) }}</div>
            </div>
            <div class="qd-total-row">
              <div class="qd-total-label">Total After Discount<br><span class="qd-total-label-ar">الإجمالي بعد الخصم</span></div>
              <div class="qd-total-val mono">﷼{{ formatMoney(afterDiscount) }}</div>
            </div>
            <div class="qd-total-row">
              <div class="qd-total-label">Vat ({{ quotation.vat }}%)<br><span class="qd-total-label-ar">ضريبة القيمة المضافة (%{{ quotation.vat }})</span></div>
              <div class="qd-total-val mono">﷼{{ formatMoney(vatAmt) }}</div>
            </div>
            <div class="qd-total-row qd-total-highlighted">
              <div class="qd-total-label">Total After Vat<br><span class="qd-total-label-ar">الإجمالي شامل الضريبة</span></div>
              <div class="qd-total-val mono">﷼{{ formatMoney(afterVat) }}</div>
            </div>
            <div class="qd-total-row">
              <div class="qd-total-label">Amount Paid<br><span class="qd-total-label-ar">مدفوع</span></div>
              <div class="qd-total-val mono">﷼0</div>
            </div>
            <div class="qd-total-row qd-total-due">
              <div class="qd-total-label">Due Amount<br><span class="qd-total-label-ar">المبلغ المتبقي</span></div>
              <div class="qd-total-val mono">﷼{{ formatMoney(afterVat) }}</div>
            </div>
          </div>

          <!-- Notes -->
          <div v-if="quotation.notes" class="qd-doc-notes">
            <div class="qd-doc-notes-label">Notes</div>
            <div class="qd-doc-notes-text">{{ quotation.notes }}</div>
          </div>

        </div><!-- /qd-document -->
      </div>
    </div>

    <!-- Delete Modal -->
    <div v-if="confirmDelete" class="modal-backdrop" @click.self="confirmDelete=false">
      <div class="modal-box">
        <div class="modal-icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" class="modal-icon"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <h3 class="modal-title">Delete Quotation?</h3>
        <p class="modal-sub">This will permanently remove <strong>{{ quotation.no }}</strong>.</p>
        <div class="modal-actions">
          <button class="btn-delete" @click="doDelete" type="button">Yes, Delete It!</button>
          <button class="btn-cancel" @click="confirmDelete=false" type="button">Cancel</button>
        </div>
      </div>
    </div>
  </div>

  <div v-else class="qd-not-found a1">
    <p>Quotation not found</p>
    <RouterLink to="/quotations" class="btn pri">Back to Quotations</RouterLink>
  </div>
</template>

<script setup>
import { computed, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { quotations } from '../data/mock'

const route = useRoute()
const router = useRouter()
const quotation = computed(() => quotations.find(q => q.no === route.params.no))
const showMore = ref(false)
const confirmDelete = ref(false)

const openSteps = reactive({ create: true, send: true, confirm: true, convert: true })
function toggleStep(k) { openSteps[k] = !openSteps[k] }

// Computed totals
const subtotal = computed(() => quotation.value?.items.reduce((s, i) => s + i.qty * i.price, 0) || 0)
const discountAmt = computed(() => {
  if (!quotation.value) return 0
  const q = quotation.value
  return q.discountType === '%' ? (subtotal.value * q.discount / 100) : q.discount
})
const afterDiscount = computed(() => subtotal.value - discountAmt.value)
const vatAmt = computed(() => quotation.value ? afterDiscount.value * (quotation.value.vat / 100) : 0)
const afterVat = computed(() => afterDiscount.value + vatAmt.value)

function statusClass(s) { return { draft:'st-draft', sent:'st-sent', approved:'st-approved' }[s]||'st-draft' }
function capitalize(s) { return s ? s.charAt(0).toUpperCase() + s.slice(1) : '' }
function fmtDate(d) {
  if (!d) return ''
  const [y,m,dy] = d.split('-')
  const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
  return `${parseInt(dy)} ${months[parseInt(m)-1]} ${y}`
}
function formatMoney(v) {
  try { return Number(v).toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2}) } catch { return String(v) }
}

function sendEmail() { alert('Email sent!') }
function markSent() { if (quotation.value) quotation.value.sentStatus = 'Sent' }
function markApproved() { if (quotation.value) quotation.value.status = 'approved' }
function markRefused() { if (quotation.value) quotation.value.status = 'refused' }
function convertToInvoice() { alert('Converting to invoice...') }
function doDelete() { confirmDelete.value = false; router.push('/quotations') }
</script>

<style scoped>
.qd-root { display:flex;flex-direction:column;gap:0; }
.qd-layout { display:grid;grid-template-columns:340px 1fr;gap:20px;align-items:start; }
@media(max-width:960px){.qd-layout{grid-template-columns:1fr;}}

/* Sidebar */
.qd-sidebar { background:var(--card);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow-sm);overflow:hidden;position:sticky;top:20px; }

.qd-head { display:flex;align-items:flex-start;gap:12px;padding:20px 20px 16px; }
.qd-back { display:flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;background:var(--bg);border:1.5px solid var(--border);flex-shrink:0;margin-top:2px;transition:all .15s; }
.qd-back:hover { border-color:#134F88;background:var(--card); }
.qd-back svg { width:14px;height:14px;stroke:#134F88; }
.qd-title-row { display:flex;align-items:center;gap:8px;flex-wrap:wrap; }
.qd-title { font-family:var(--font-display);font-size:16px;font-weight:700;color:#134F88;white-space:nowrap; }
.qd-status-badge { padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700; }
.st-draft { background:#EAF7F8;color:#49B8BF; }
.st-sent { background:#EBEEff;color:#134F88; }
.st-approved { background:#EDFAF5;color:#0DB889; }

/* Banners */
.qd-draft-warn { margin:0 16px 4px;padding:12px 14px;background:#FFF0F1;border:1px solid rgba(207,16,32,.2);border-radius:10px;font-size:12px;color:#CF1020;line-height:1.5; }
.qd-approved-banner { margin:0 16px 4px;padding:12px 14px;background:#EDFAF5;border:1px solid rgba(11,169,106,.2);border-radius:10px;font-size:12px;color:#0AA96A;line-height:1.5; }

/* Workflow steps */
.qd-step { border-top:1px solid var(--border); }
.qd-step-hd { display:flex;align-items:center;justify-content:space-between;padding:14px 20px;cursor:pointer;user-select:none;transition:background .12s; }
.qd-step-hd:hover { background:var(--bg); }
.qd-step-title { font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--text1); }
.qd-step-chevron { width:16px;height:16px;stroke:var(--text3);transition:transform .2s;transform:rotate(180deg); }
.qd-step-chevron.open { transform:rotate(0deg); }
.qd-step-body { padding:4px 20px 18px; }
.qd-step-info { font-size:12.5px;color:var(--text2);line-height:1.6;margin-bottom:8px; }
.qd-step-status { font-size:12px;color:var(--text2);margin-bottom:12px; }
.qd-step-status span { font-weight:600;color:var(--text1); }
.qd-link-btn { background:none;border:none;cursor:pointer;font-size:12.5px;color:#134F88;padding:0;font-weight:600;text-decoration:underline;text-underline-offset:2px; }

/* Step buttons */
.qd-step-btns { display:flex;gap:8px;flex-wrap:wrap; }
.qd-btn-primary { padding:8px 16px;border-radius:9px;background:linear-gradient(135deg,#134F88,#1A6BAD);color:#fff;border:none;cursor:pointer;font-size:13px;font-weight:600;white-space:nowrap; }
.qd-btn-ghost { padding:8px 14px;border-radius:9px;background:var(--bg);color:var(--text1);border:1.5px solid var(--border);cursor:pointer;font-size:13px;font-weight:600;white-space:nowrap; }
.qd-btn-approve { padding:8px 14px;border-radius:9px;background:#0AA96A;color:#fff;border:none;cursor:pointer;font-size:13px;font-weight:600; }
.qd-btn-refuse { padding:8px 14px;border-radius:9px;background:var(--red);color:#fff;border:none;cursor:pointer;font-size:13px;font-weight:600; }

/* Sidebar actions */
.qd-sidebar-actions { display:flex;align-items:center;gap:8px;padding:16px 20px;border-top:1px solid var(--border);flex-wrap:wrap; }
.qd-new-btn { flex:1;justify-content:center; }
.qd-more-wrap { position:relative; }
.qd-more-btn { width:34px;height:34px;border-radius:9px;background:var(--bg);border:1.5px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center; }
.qd-more-btn svg { width:18px;height:18px;stroke:var(--text2); }
.qd-more-menu { position:absolute;right:0;top:calc(100%+6px);background:var(--card);border:1px solid var(--border);border-radius:11px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:100;min-width:160px;overflow:hidden; }
.qd-more-menu button { display:block;width:100%;padding:10px 15px;font-size:13px;color:var(--text1);background:none;border:none;cursor:pointer;text-align:left; }
.qd-more-menu button:hover { background:var(--bg); }
.qd-more-menu button.danger { color:var(--red); }
.menu-div { height:1px;background:var(--border);margin:4px 0; }

/* Document */
.qd-doc-wrap { overflow-x:auto; }
.qd-document { background:var(--card);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow-sm);min-width:520px;overflow:hidden; }

/* Doc header */
.qd-doc-header { display:flex;align-items:flex-start;justify-content:space-between;padding:28px 32px 20px;gap:20px;border-bottom:1px solid var(--border); }
.qd-doc-company { flex:1; }
.qd-doc-co-name { font-family:var(--font-display);font-size:15px;font-weight:700;color:var(--text1);margin-bottom:4px; }
.qd-doc-co-addr { font-size:12px;color:var(--text2);line-height:1.6; }
.qd-doc-co-vat { font-size:11px;color:var(--text3);margin-top:6px; }
.qd-doc-logo-box { flex-shrink:0; }
.qd-doc-logo-inner { width:110px;height:110px;border:1.5px solid var(--border);border-radius:10px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;background:#F9FAFF; }
.qd-logo-svg { width:64px;height:64px; }
.qd-logo-text { font-size:10px;color:var(--text3);font-weight:600; }

.qd-doc-title-bar { text-align:center;padding:14px;font-family:var(--font-display);font-size:16px;font-weight:700;color:var(--text1);border-bottom:1px solid var(--border); }

/* Billing */
.qd-doc-billing { display:flex;gap:24px;padding:20px 32px;border-bottom:1px solid var(--border);flex-wrap:wrap; }
.qd-doc-billing-left { flex:1;min-width:180px; }
.qd-doc-billing-right { flex:1;min-width:200px;display:flex;flex-direction:column;gap:8px; }
.qd-doc-billing-label { font-size:12px;font-weight:700;color:var(--text1);margin-bottom:2px; }
.qd-doc-billing-sublabel { font-size:10px;color:var(--text3);margin-bottom:6px; }
.qd-doc-billing-val { font-size:13px;color:var(--text1); }
.qd-doc-meta-row { display:flex;justify-content:space-between;gap:16px;padding:5px 0;border-bottom:1px solid #F2F4FC;font-size:12px; }
.qd-doc-meta-label { color:var(--text2);line-height:1.4; }
.qd-doc-meta-ar { font-size:10px;color:var(--text3);direction:rtl;display:block; }
.qd-doc-meta-val { font-family:var(--font-mono);font-weight:600;color:var(--text1);white-space:nowrap; }

/* Items table */
.qd-items-wrap { overflow-x:auto; }
.qd-items-table { width:100%;border-collapse:collapse; }
.qd-items-table thead tr { background:#2D3748; }
.qd-items-table th { padding:11px 14px;font-size:11px;font-weight:700;color:#fff;text-align:left;line-height:1.3;white-space:nowrap; }
.qd-th-num { width:36px;text-align:center; }
.qd-th-ar { font-size:9px;font-weight:400;opacity:.75;display:block;direction:rtl; }
.qd-items-table td { padding:12px 14px;border-bottom:1px solid #F2F4FC;font-size:13px;vertical-align:middle; }
.qd-items-table tr:last-child td { border:none; }
.qd-td-center { text-align:center; }
.mono { font-family:var(--font-mono); }

/* Totals */
.qd-totals { padding:16px 32px;border-top:1px solid var(--border);display:flex;flex-direction:column;gap:0; }
.qd-total-row { display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #F2F4FC;gap:20px; }
.qd-total-row:last-child { border:none; }
.qd-total-label { font-size:12px;color:var(--text2);line-height:1.4; }
.qd-total-label-ar { font-size:9px;color:var(--text3);display:block;direction:rtl; }
.qd-total-val { font-family:var(--font-mono);font-size:13px;font-weight:700;color:var(--text1); }
.qd-total-highlighted .qd-total-label { font-weight:700;color:var(--text1); }
.qd-total-highlighted .qd-total-val { color:#134F88;font-size:14px; }
.qd-total-due .qd-total-val { color:#134F88;font-size:14px;font-weight:800; }
.qd-total-due .qd-total-label { font-weight:700;color:var(--text1); }

/* Notes */
.qd-doc-notes { padding:16px 32px;border-top:1px solid var(--border); }
.qd-doc-notes-label { font-size:11px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px; }
.qd-doc-notes-text { font-size:13px;color:var(--text2);line-height:1.6; }

/* Not found */
.qd-not-found { display:flex;flex-direction:column;align-items:center;gap:16px;padding:80px 20px;color:var(--text3); }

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
