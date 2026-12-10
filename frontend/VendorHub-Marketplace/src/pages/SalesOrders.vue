<template>
  <div>
    <div class="grad-bar a1"></div>

    <!-- Header -->
    <div class="so-header a1">
      <div style="display:flex;align-items:center;gap:10px;">
        <div class="ph-title">Sales Orders</div>
        <button class="so-star" :class="{starred:isStarred}" @click="isStarred=!isStarred" type="button">
          <svg viewBox="0 0 24 24" :fill="isStarred?'#F59E0B':'none'" stroke-width="1.8">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" :stroke="isStarred?'#F59E0B':'#9BA5BC'"/>
          </svg>
        </button>
      </div>
      <div style="display:flex;align-items:center;gap:8px;">
        <RouterLink to="/sales-orders/new" class="btn pri">New Sales Order</RouterLink>
        <div class="so-more-wrap">
          <button class="so-more-btn" @click="showMore=!showMore" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
          </button>
          <div v-if="showMore" class="so-menu">
            <button @click="showMore=false">Export CSV</button>
            <button @click="showMore=false">Import</button>
            <button @click="showMore=false">Settings</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="so-stats a2">
      <div class="so-stat" v-for="st in stats" :key="st.label">
        <div class="so-stat-val"><span class="so-sar">﷼</span>{{ formatInt(st.val) }}</div>
        <div class="so-stat-label">{{ st.label }}</div>
      </div>
    </div>

    <!-- Table Card -->
    <div class="card so-card a3">
      <div class="so-tab-row">
        <button class="so-tab active" type="button">Sales Orders</button>
      </div>
      <div class="so-search-row">
        <div class="in so-search-in">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M20 20l-3.2-3.2" stroke-width="2"/></svg>
          <input v-model="q" placeholder="Search or filter results.." />
          <button v-if="q" class="so-clr" @click="q=''" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          </button>
        </div>
      </div>

      <div class="tbl-wrap">
        <table class="so-table">
          <thead>
            <tr>
              <th class="so-chk-col"><input type="checkbox" v-model="allChecked" @change="toggleAll" class="so-checkbox"/></th>
              <th class="so-sortable" @click="toggleSort('date')">
                Sales Order Date
                <svg viewBox="0 0 10 14" fill="none" class="so-sort-icon"><path d="M5 1v12M1 9l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
              </th>
              <th>Status</th>
              <th>Customer Number</th>
              <th class="so-amount-col">Amount</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="sorted.length===0"><td colspan="6" class="so-empty">No sales orders found</td></tr>
            <tr v-for="r in sorted" :key="r.no" :class="{checked:checkedRows.includes(r.no)}">
              <td class="so-chk-col"><input type="checkbox" :value="r.no" v-model="checkedRows" class="so-checkbox"/></td>
              <td class="so-date-cell" @click="$router.push('/sales-orders/'+r.no)">{{ fmtDate(r.date) }}</td>
              <td><span class="so-badge" :class="statusClass(r.status)">{{ statusLabel(r.status) }}</span></td>
              <td>
                <div class="so-cust-cell">
                  <div class="so-cust-name">{{ r.customer }}</div>
                  <button class="so-no-link" @click="$router.push('/sales-orders/'+r.no)" type="button">{{ r.no }}</button>
                </div>
              </td>
              <td class="so-amount-col mono">﷼{{ formatMoney(r.amount) }}</td>
              <td>
                <div class="so-row-actions">
                  <button class="so-act-btn" @click="$router.push('/sales-orders/'+r.no)" title="View">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                  <button class="so-act-btn" @click="$router.push('/sales-orders/'+r.no+'/edit')" title="Edit">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                  </button>
                  <button class="so-act-btn" title="Duplicate">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                  </button>
                  <div class="so-more-row-wrap">
                    <button class="so-act-btn" @click.stop="toggleRowMenu(r.no)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
                    </button>
                    <div v-if="openRowMenu===r.no" class="so-row-menu">
                      <button @click="openRowMenu=null">Send Email</button>
                      <button @click="openRowMenu=null">Mark as Sent</button>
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

      <div class="so-pagination">
        <span class="so-pg-link">{{ perPage }}</span> per page. 1–{{ sorted.length }} of {{ filtered.length }} records.
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { salesOrders as all } from '../data/mock'

const isStarred = ref(false)
const showMore = ref(false)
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
const stats = computed(() => ([
  { label: 'Overdue', val: all.filter(r=>r.status==='overdue').reduce((s,r)=>s+r.amount,0) },
  { label: 'Open', val: all.filter(r=>r.status==='open').reduce((s,r)=>s+r.amount,0) },
  { label: 'Draft', val: all.filter(r=>r.status==='draft').reduce((s,r)=>s+r.amount,0) },
]))

function toggleSort(k) { if(sortKey.value===k) sortDir.value*=-1; else{sortKey.value=k;sortDir.value=-1} }
function toggleAll() { checkedRows.value = allChecked.value ? sorted.value.map(r=>r.no) : [] }
function toggleRowMenu(no) { openRowMenu.value = openRowMenu.value===no ? null : no }

function statusLabel(s) {
  const m = { invoiced:'Invoiced', open:'Open', draft:'Draft', overdue:'Overdue', fulfilled:'Fulfilled', confirmed:'Confirmed' }
  return m[s] || (s ? s.charAt(0).toUpperCase()+s.slice(1) : '')
}
function statusClass(s) {
  return { invoiced:'st-invoiced', open:'st-open', draft:'st-draft', fulfilled:'st-fulfilled', overdue:'st-overdue' }[s]||'st-draft'
}
function fmtDate(d) {
  if (!d) return ''
  const [y,m,dy] = d.split('-')
  const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
  return `${parseInt(dy)} ${months[parseInt(m)-1]} ${y}`
}
function formatMoney(v) { try{return Number(v).toLocaleString(undefined,{minimumFractionDigits:0,maximumFractionDigits:0})}catch{return String(v)} }
function formatInt(v) { try{return Number(v).toLocaleString()}catch{return String(v)} }
</script>

<style scoped>
.so-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;gap:12px;flex-wrap:wrap;}
.so-star{background:none;border:none;cursor:pointer;padding:2px;border-radius:6px;}
.so-star svg{width:18px;height:18px;}
.so-more-wrap{position:relative;}
.so-more-btn{width:34px;height:34px;border-radius:9px;background:var(--bg);border:1.5px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;}
.so-more-btn svg{width:18px;height:18px;stroke:var(--text2);}
.so-menu{position:absolute;right:0;top:calc(100%+6px);background:var(--card);border:1px solid var(--border);border-radius:11px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:100;min-width:150px;overflow:hidden;}
.so-menu button{display:block;width:100%;padding:9px 15px;font-size:13px;color:var(--text1);background:none;border:none;cursor:pointer;text-align:left;}
.so-menu button:hover{background:var(--bg);}

.so-stats{display:flex;gap:56px;margin-bottom:22px;flex-wrap:wrap;}
.so-stat{text-align:center;}
.so-stat-val{font-family:var(--font-mono);font-size:36px;font-weight:700;color:#134F88;letter-spacing:-.03em;line-height:1;}
.so-sar{font-size:20px;opacity:.65;margin-right:1px;}
.so-stat-label{font-size:12px;color:var(--text2);margin-top:6px;font-weight:500;}

.so-card{padding:0;overflow:hidden;}
.so-tab-row{border-bottom:2px solid var(--border);padding:0 20px;}
.so-tab{padding:14px 20px;font-size:13px;font-weight:600;color:var(--text2);background:none;border:none;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;}
.so-tab.active{color:#134F88;border-bottom-color:#134F88;}
.so-search-row{padding:12px 20px;border-bottom:1px solid var(--border);}
.so-search-in{background:var(--bg);border-radius:10px;height:38px;}
.so-clr{background:none;border:none;cursor:pointer;color:var(--text3);display:flex;align-items:center;}
.so-clr svg{width:13px;height:13px;stroke:currentColor;}

.so-table{width:100%;border-collapse:collapse;font-size:13px;}
.so-table thead tr{border-bottom:1px solid var(--border);}
.so-table th{font-size:11px;font-weight:700;color:var(--text3);padding:10px 14px;text-align:left;white-space:nowrap;user-select:none;}
.so-table td{padding:13px 14px;border-bottom:1px solid #F2F4FC;vertical-align:middle;}
.so-table tr:last-child td{border-bottom:none;}
.so-table tr.checked td{background:#F5F7FF;}
.so-table tbody tr:hover td{background:#F9FAFF;}
.so-chk-col{width:40px;}
.so-checkbox{width:15px;height:15px;cursor:pointer;accent-color:#134F88;}
.so-sortable{cursor:pointer;}
.so-sort-icon{width:10px;height:14px;margin-left:5px;vertical-align:middle;}
.so-amount-col{text-align:right;}
.so-date-cell{font-family:var(--font-mono);font-weight:600;color:var(--text1);cursor:pointer;}
.so-date-cell:hover{color:#134F88;}
.mono{font-family:var(--font-mono);font-weight:700;}

/* Status badges */
.so-badge{padding:4px 13px;border-radius:20px;font-size:12px;font-weight:700;display:inline-block;}
.st-invoiced{background:#E0FFF5;color:#0BA872;}
.st-open{background:#EBEEff;color:#134F88;}
.st-draft{background:#EAF7F8;color:#49B8BF;}
.st-fulfilled{background:#EDFAF5;color:#0DB889;}
.st-overdue{background:#FFF0F1;color:var(--red);}

.so-cust-cell{display:flex;flex-direction:column;gap:2px;}
.so-cust-name{font-size:12px;color:var(--text2);}
.so-no-link{background:none;border:none;cursor:pointer;font-family:var(--font-mono);font-size:12.5px;color:#134F88;font-weight:700;padding:0;text-align:left;border-bottom:1px dotted rgba(19,79,136,.3);}
.so-no-link:hover{border-bottom-style:solid;}

.so-row-actions{display:flex;align-items:center;gap:2px;justify-content:flex-end;}
.so-act-btn{width:30px;height:30px;border-radius:7px;background:none;border:1px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text2);transition:all .12s;}
.so-act-btn svg{width:14px;height:14px;stroke:currentColor;}
.so-act-btn:hover{background:var(--bg);color:#134F88;}
.so-more-row-wrap{position:relative;}
.so-row-menu{position:absolute;right:0;top:calc(100%+4px);background:var(--card);border:1px solid var(--border);border-radius:11px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:100;min-width:140px;overflow:hidden;}
.so-row-menu button{display:block;width:100%;padding:9px 15px;font-size:13px;color:var(--text1);background:none;border:none;cursor:pointer;text-align:left;}
.so-row-menu button:hover{background:var(--bg);}
.so-row-menu button.danger{color:var(--red);}
.menu-div{height:1px;background:var(--border);margin:4px 0;}

.so-empty{text-align:center;padding:40px;color:var(--text3);font-size:13px;}
.so-pagination{padding:12px 20px;font-size:12px;color:var(--text3);border-top:1px solid var(--border);}
.so-pg-link{color:#134F88;font-weight:700;cursor:pointer;border-bottom:1px solid rgba(19,79,136,.3);}
</style>
