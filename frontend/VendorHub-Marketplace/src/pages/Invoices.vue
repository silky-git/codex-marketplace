<template>
  <div>
    <div class="grad-bar a1"></div>

    <!-- Header -->
    <div class="iv-header a1">
      <div style="display:flex;align-items:center;gap:10px;">
        <div class="ph-title">VAT Invoices</div>
        <button class="iv-star" :class="{starred:isStarred}" @click="isStarred=!isStarred" type="button">
          <svg viewBox="0 0 24 24" :fill="isStarred?'#F59E0B':'none'" stroke-width="1.8">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" :stroke="isStarred?'#F59E0B':'#9BA5BC'"/>
          </svg>
        </button>
      </div>
      <div style="display:flex;align-items:center;gap:8px;">
        <RouterLink to="/invoices/new" class="btn pri">New VAT Invoice</RouterLink>
        <div class="iv-more-wrap">
          <button class="iv-more-btn" @click="showMore=!showMore" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
          </button>
          <div v-if="showMore" class="iv-menu">
            <button @click="showMore=false">Export CSV</button>
            <button @click="showMore=false">Import</button>
            <button @click="showMore=false">Settings</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="iv-stats a2">
      <div class="iv-stat" v-for="st in stats" :key="st.label">
        <div class="iv-stat-val"><span class="iv-sar">﷼</span>{{ formatInt(st.val) }}</div>
        <div class="iv-stat-label">{{ st.label }}</div>
      </div>
    </div>

    <!-- Table Card -->
    <div class="card iv-card a3">
      <div class="iv-tab-row">
        <button class="iv-tab" :class="{active:activeTab==='invoices'}" @click="activeTab='invoices'" type="button">VAT Invoices</button>
        <button class="iv-tab" :class="{active:activeTab==='recurring'}" @click="activeTab='recurring'" type="button">Recurring Templates</button>
      </div>
      <div class="iv-search-row">
        <div class="in iv-search-in">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M20 20l-3.2-3.2" stroke-width="2"/></svg>
          <input v-model="q" placeholder="Search or filter results.." />
          <button v-if="q" class="iv-clr" @click="q=''" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          </button>
        </div>
      </div>

      <div class="tbl-wrap">
        <table class="iv-table">
          <thead>
            <tr>
              <th class="iv-chk-col"><input type="checkbox" v-model="allChecked" @change="toggleAll" class="iv-checkbox"/></th>
              <th class="iv-sortable" @click="toggleSort('date')">
                Due Date<br>Invoice Date
                <svg viewBox="0 0 10 14" fill="none" class="iv-sort-icon"><path d="M5 1v12M1 9l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
              </th>
              <th>Status</th>
              <th class="iv-sortable" @click="toggleSort('customer')">
                Customer<br>Number
                <svg viewBox="0 0 10 14" fill="none" class="iv-sort-icon"><path d="M5 1v12M1 9l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
              </th>
              <th class="iv-amount-col">Amount</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="sorted.length===0"><td colspan="6" class="iv-empty">No invoices found</td></tr>
            <tr v-for="r in sorted" :key="r.no" :class="{checked:checkedRows.includes(r.no)}">
              <td class="iv-chk-col"><input type="checkbox" :value="r.no" v-model="checkedRows" class="iv-checkbox"/></td>
              <td class="iv-date-cell" @click="$router.push('/invoices/'+r.no)">
                <div class="iv-due-rel">{{ relDate(r.due) }}</div>
                <div class="iv-date-abs">{{ fmtDate(r.date) }}</div>
              </td>
              <td><span class="iv-badge" :class="statusClass(r.status)">{{ statusLabel(r.status) }}</span></td>
              <td>
                <div class="iv-cust-cell">
                  <div class="iv-cust-name">{{ r.customer }}</div>
                  <button class="iv-no-link" @click="$router.push('/invoices/'+r.no)" type="button">{{ r.no }}</button>
                </div>
              </td>
              <td class="iv-amount-col mono">﷼{{ formatMoney(r.amount) }}</td>
              <td>
                <div class="iv-row-actions">
                  <button class="iv-act-btn" @click="$router.push('/invoices/'+r.no)" title="View">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                  <button class="iv-act-btn" title="Duplicate">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                  </button>
                  <button class="iv-act-btn" title="Print">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                  </button>
                  <div class="iv-more-row-wrap">
                    <button class="iv-act-btn" @click.stop="toggleRowMenu(r.no)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
                    </button>
                    <div v-if="openRowMenu===r.no" class="iv-row-menu">
                      <button @click="openRowMenu=null">Send Email</button>
                      <button @click="openRowMenu=null">Mark as Sent</button>
                      <button @click="openRowMenu=null">Share Link</button>
                      <div class="menu-div"></div>
                      <button class="danger" @click="openRowMenu=null">Delete</button>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="iv-pagination">
        <span class="iv-pg-link">{{ perPage }}</span> per page. 1–{{ sorted.length }} of {{ filtered.length }} records.
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { invoices as all } from '../data/mock'

const isStarred = ref(false)
const showMore = ref(false)
const activeTab = ref('invoices')
const q = ref('')
const checkedRows = ref([])
const allChecked = ref(false)
const openRowMenu = ref(null)
const sortKey = ref('date')
const sortDir = ref(-1)
const perPage = ref(25)

const filtered = computed(() => {
  const s = q.value.trim().toLowerCase()
  return all.filter(r => !s || (r.no+' '+r.customer+' '+r.date).toLowerCase().includes(s))
})
const sorted = computed(() => [...filtered.value].sort((a, b) => {
  const va = sortKey.value === 'date' ? a.date : a.customer
  const vb = sortKey.value === 'date' ? b.date : b.customer
  return va < vb ? sortDir.value : va > vb ? -sortDir.value : 0
}))
const stats = computed(() => {
  const total = all.reduce((s, r) => s + r.amount, 0)
  return [
    { label: 'Overdue', val: total },
    { label: 'Open', val: 0 },
    { label: 'Draft', val: 0 },
  ]
})

function toggleSort(k) { if(sortKey.value===k) sortDir.value*=-1; else{sortKey.value=k;sortDir.value=-1} }
function toggleAll() { checkedRows.value = allChecked.value ? sorted.value.map(r=>r.no) : [] }
function toggleRowMenu(no) { openRowMenu.value = openRowMenu.value===no ? null : no }

function statusLabel(s) {
  const m = { sent:'Sent', draft:'Draft', paid:'Paid', overdue:'Overdue', pending:'Pending' }
  return m[s] || (s ? s.charAt(0).toUpperCase()+s.slice(1) : '')
}
function statusClass(s) {
  return { sent:'st-sent', paid:'st-paid', draft:'st-draft', overdue:'st-overdue', pending:'st-pending' }[s]||'st-draft'
}
function fmtDate(d) {
  if (!d) return ''
  const [y,m,dy] = d.split('-')
  const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
  return `${parseInt(dy)} ${months[parseInt(m)-1]} ${y}`
}
function relDate(d) {
  if (!d) return ''
  const now = new Date(), then = new Date(d)
  const diff = Math.round((now - then) / (1000*60*60*24))
  if (diff < 30) return `${diff} days ago`
  const months = Math.round(diff / 30)
  return `${months} month${months>1?'s':''} ago`
}
function formatMoney(v) { try{return Number(v).toLocaleString(undefined,{minimumFractionDigits:0,maximumFractionDigits:0})}catch{return String(v)} }
function formatInt(v) { try{return Number(v).toLocaleString()}catch{return String(v)} }
</script>

<style scoped>
.iv-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;gap:12px;flex-wrap:wrap;}
.iv-star{background:none;border:none;cursor:pointer;padding:2px;border-radius:6px;}
.iv-star svg{width:18px;height:18px;}
.iv-more-wrap{position:relative;}
.iv-more-btn{width:34px;height:34px;border-radius:9px;background:var(--bg);border:1.5px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;}
.iv-more-btn svg{width:18px;height:18px;stroke:var(--text2);}
.iv-menu{position:absolute;right:0;top:calc(100%+6px);background:var(--card);border:1px solid var(--border);border-radius:11px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:100;min-width:150px;overflow:hidden;}
.iv-menu button{display:block;width:100%;padding:9px 15px;font-size:13px;color:var(--text1);background:none;border:none;cursor:pointer;text-align:left;}
.iv-menu button:hover{background:var(--bg);}
.iv-stats{display:flex;gap:56px;margin-bottom:22px;flex-wrap:wrap;}
.iv-stat{text-align:center;}
.iv-stat-val{font-family:var(--font-mono);font-size:36px;font-weight:700;color:#134F88;letter-spacing:-.03em;line-height:1;}
.iv-sar{font-size:20px;opacity:.65;margin-right:1px;}
.iv-stat-label{font-size:12px;color:var(--text2);margin-top:6px;font-weight:500;}
.iv-card{padding:0;overflow:hidden;}
.iv-tab-row{border-bottom:2px solid var(--border);padding:0 20px;}
.iv-tab{padding:14px 20px;font-size:13px;font-weight:600;color:var(--text2);background:none;border:none;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;}
.iv-tab.active{color:#134F88;border-bottom-color:#134F88;}
.iv-search-row{padding:12px 20px;border-bottom:1px solid var(--border);}
.iv-search-in{background:var(--bg);border-radius:10px;height:38px;}
.iv-clr{background:none;border:none;cursor:pointer;color:var(--text3);display:flex;align-items:center;}
.iv-clr svg{width:13px;height:13px;stroke:currentColor;}
.iv-table{width:100%;border-collapse:collapse;font-size:13px;}
.iv-table thead tr{border-bottom:1px solid var(--border);}
.iv-table th{font-size:11px;font-weight:700;color:var(--text3);padding:10px 14px;text-align:left;white-space:nowrap;user-select:none;}
.iv-table td{padding:13px 14px;border-bottom:1px solid #F2F4FC;vertical-align:middle;}
.iv-table tr:last-child td{border-bottom:none;}
.iv-table tr.checked td{background:#F5F7FF;}
.iv-table tbody tr:hover td{background:#F9FAFF;}
.iv-chk-col{width:40px;}
.iv-checkbox{width:15px;height:15px;cursor:pointer;accent-color:#134F88;}
.iv-sortable{cursor:pointer;}
.iv-sort-icon{width:10px;height:14px;margin-left:5px;vertical-align:middle;}
.iv-amount-col{text-align:right;}
.iv-date-cell{cursor:pointer;}
.iv-date-cell:hover .iv-due-rel{color:#134F88;}
.iv-due-rel{font-family:var(--font-mono);font-weight:600;color:var(--text1);font-size:13px;}
.iv-date-abs{font-family:var(--font-mono);font-size:11px;color:var(--text3);margin-top:2px;}
.mono{font-family:var(--font-mono);font-weight:700;}
.iv-badge{padding:4px 13px;border-radius:20px;font-size:12px;font-weight:700;display:inline-block;}
.st-sent{background:#134F88;color:#fff;}
.st-paid{background:#E0FFF5;color:#0BA872;}
.st-draft{background:#EAF7F8;color:#49B8BF;}
.st-overdue{background:#FFF0F1;color:var(--red);}
.st-pending{background:#F2F4FB;color:var(--text2);}
.iv-cust-cell{display:flex;flex-direction:column;gap:2px;}
.iv-cust-name{font-size:12px;color:var(--text2);}
.iv-no-link{background:none;border:none;cursor:pointer;font-family:var(--font-mono);font-size:12.5px;color:#134F88;font-weight:700;padding:0;text-align:left;border-bottom:1px dotted rgba(19,79,136,.3);}
.iv-no-link:hover{border-bottom-style:solid;}
.iv-row-actions{display:flex;align-items:center;gap:2px;justify-content:flex-end;}
.iv-act-btn{width:30px;height:30px;border-radius:7px;background:none;border:1px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text2);transition:all .12s;}
.iv-act-btn svg{width:14px;height:14px;stroke:currentColor;}
.iv-act-btn:hover{background:var(--bg);color:#134F88;}
.iv-more-row-wrap{position:relative;}
.iv-row-menu{position:absolute;right:0;top:calc(100%+4px);background:var(--card);border:1px solid var(--border);border-radius:11px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:100;min-width:140px;overflow:hidden;}
.iv-row-menu button{display:block;width:100%;padding:9px 15px;font-size:13px;color:var(--text1);background:none;border:none;cursor:pointer;text-align:left;}
.iv-row-menu button:hover{background:var(--bg);}
.iv-row-menu button.danger{color:var(--red);}
.menu-div{height:1px;background:var(--border);margin:4px 0;}
.iv-empty{text-align:center;padding:40px;color:var(--text3);font-size:13px;}
.iv-pagination{padding:12px 20px;font-size:12px;color:var(--text3);border-top:1px solid var(--border);}
.iv-pg-link{color:#134F88;font-weight:700;cursor:pointer;border-bottom:1px solid rgba(19,79,136,.3);}
</style>
