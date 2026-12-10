<template>
  <div>
    <div class="grad-bar a1"></div>

    <div class="po-header a1">
      <div style="display:flex;align-items:center;gap:10px;">
        <div class="ph-title">Purchase Orders</div>
        <button class="po-star" :class="{starred:isStarred}" @click="isStarred=!isStarred" type="button">
          <svg viewBox="0 0 24 24" :fill="isStarred?'#F59E0B':'none'" stroke-width="1.8">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" :stroke="isStarred?'#F59E0B':'#9BA5BC'"/>
          </svg>
        </button>
      </div>
      <div style="display:flex;align-items:center;gap:8px;">
        <RouterLink to="/purchase-orders/new" class="btn pri">New Purchase Order</RouterLink>
        <div class="po-more-wrap">
          <button class="po-more-btn" @click="showMore=!showMore" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
          </button>
          <div v-if="showMore" class="po-menu">
            <button @click="showMore=false">Export CSV</button>
            <button @click="showMore=false">Import</button>
            <button @click="showMore=false">Settings</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="po-stats a2">
      <div class="po-stat" v-for="st in stats" :key="st.label">
        <div class="po-stat-val"><span class="po-sar">﷼</span>{{ formatInt(st.val) }}</div>
        <div class="po-stat-label">{{ st.label }}</div>
      </div>
    </div>

    <div class="card po-card a3">
      <div class="po-tab-row">
        <button class="po-tab active" type="button">Purchase Orders</button>
      </div>
      <div class="po-search-row">
        <div class="in po-search-in">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M20 20l-3.2-3.2" stroke-width="2"/></svg>
          <input v-model="q" placeholder="Search or filter results.." />
          <button v-if="q" class="po-clr" @click="q=''" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          </button>
        </div>
      </div>

      <div class="tbl-wrap">
        <table class="po-table">
          <thead>
            <tr>
              <th class="po-chk-col"><input type="checkbox" v-model="allChecked" @change="toggleAll" class="po-checkbox"/></th>
              <th class="po-sortable" @click="toggleSort('date')">
                Purchase Order Date
                <svg viewBox="0 0 10 14" fill="none" class="po-sort-icon"><path d="M5 1v12M1 9l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
              </th>
              <th>Status</th>
              <th class="po-sortable" @click="toggleSort('vendor')">
                Vendor<br>Number
                <svg viewBox="0 0 10 14" fill="none" class="po-sort-icon"><path d="M5 1v12M1 9l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
              </th>
              <th class="po-amount-col">Amount</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="sorted.length===0"><td colspan="6" class="po-empty">No purchase orders found</td></tr>
            <tr v-for="r in sorted" :key="r.no" :class="{checked:checkedRows.includes(r.no)}">
              <td class="po-chk-col"><input type="checkbox" :value="r.no" v-model="checkedRows" class="po-checkbox"/></td>
              <td class="po-date-cell" @click="$router.push('/purchase-orders/'+r.no)">{{ fmtDate(r.date) }}</td>
              <td><span class="po-badge" :class="statusClass(r.status)">{{ statusLabel(r.status) }}</span></td>
              <td>
                <div class="po-vend-cell">
                  <div class="po-vend-name">{{ r.vendor }}</div>
                  <button class="po-no-link" @click="$router.push('/purchase-orders/'+r.no)" type="button">{{ r.no }}</button>
                </div>
              </td>
              <td class="po-amount-col mono">﷼{{ formatMoney(r.amount) }}</td>
              <td>
                <div class="po-row-actions">
                  <button class="po-act-btn" @click="$router.push('/purchase-orders/'+r.no)" title="View">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                  <button class="po-act-btn" @click="$router.push('/purchase-orders/'+r.no+'/edit')" title="Edit">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                  </button>
                  <button class="po-act-btn" title="Duplicate">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                  </button>
                  <div class="po-more-row-wrap">
                    <button class="po-act-btn" @click.stop="toggleRowMenu(r.no)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
                    </button>
                    <div v-if="openRowMenu===r.no" class="po-row-menu">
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

      <div class="po-pagination">
        <span class="po-pg-link">{{ perPage }}</span> per page. 1–{{ sorted.length }} of {{ filtered.length }} records.
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { purchaseOrders as all } from '../data/mock'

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
  return all.filter(r => !s || (r.no+' '+r.vendor+' '+r.date).toLowerCase().includes(s))
})
const sorted = computed(() => [...filtered.value].sort((a, b) => {
  const va = sortKey.value === 'date' ? a.date : a.vendor
  const vb = sortKey.value === 'date' ? b.date : b.vendor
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
  return { open:'Open', draft:'Draft', approved:'Approved', pending:'Pending', overdue:'Overdue' }[s] || (s?s.charAt(0).toUpperCase()+s.slice(1):'')
}
function statusClass(s) {
  return { open:'st-open', draft:'st-draft', approved:'st-approved', pending:'st-pending', overdue:'st-overdue' }[s]||'st-draft'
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
.po-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;gap:12px;flex-wrap:wrap;}
.po-star{background:none;border:none;cursor:pointer;padding:2px;border-radius:6px;}
.po-star svg{width:18px;height:18px;}
.po-more-wrap{position:relative;}
.po-more-btn{width:34px;height:34px;border-radius:9px;background:var(--bg);border:1.5px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;}
.po-more-btn svg{width:18px;height:18px;stroke:var(--text2);}
.po-menu{position:absolute;right:0;top:calc(100%+6px);background:var(--card);border:1px solid var(--border);border-radius:11px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:100;min-width:150px;overflow:hidden;}
.po-menu button{display:block;width:100%;padding:9px 15px;font-size:13px;color:var(--text1);background:none;border:none;cursor:pointer;text-align:left;}
.po-menu button:hover{background:var(--bg);}
.po-stats{display:flex;gap:56px;margin-bottom:22px;flex-wrap:wrap;}
.po-stat{text-align:center;}
.po-stat-val{font-family:var(--font-mono);font-size:36px;font-weight:700;color:#134F88;letter-spacing:-.03em;line-height:1;}
.po-sar{font-size:20px;opacity:.65;margin-right:1px;}
.po-stat-label{font-size:12px;color:var(--text2);margin-top:6px;font-weight:500;}
.po-card{padding:0;overflow:hidden;}
.po-tab-row{border-bottom:2px solid var(--border);padding:0 20px;}
.po-tab{padding:14px 20px;font-size:13px;font-weight:600;color:var(--text2);background:none;border:none;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;}
.po-tab.active{color:#134F88;border-bottom-color:#134F88;}
.po-search-row{padding:12px 20px;border-bottom:1px solid var(--border);}
.po-search-in{background:var(--bg);border-radius:10px;height:38px;}
.po-clr{background:none;border:none;cursor:pointer;color:var(--text3);display:flex;align-items:center;}
.po-clr svg{width:13px;height:13px;stroke:currentColor;}
.po-table{width:100%;border-collapse:collapse;font-size:13px;}
.po-table thead tr{border-bottom:1px solid var(--border);}
.po-table th{font-size:11px;font-weight:700;color:var(--text3);padding:10px 14px;text-align:left;white-space:nowrap;user-select:none;}
.po-table td{padding:13px 14px;border-bottom:1px solid #F2F4FC;vertical-align:middle;}
.po-table tr:last-child td{border-bottom:none;}
.po-table tr.checked td{background:#F5F7FF;}
.po-table tbody tr:hover td{background:#F9FAFF;}
.po-chk-col{width:40px;}
.po-checkbox{width:15px;height:15px;cursor:pointer;accent-color:#134F88;}
.po-sortable{cursor:pointer;}
.po-sort-icon{width:10px;height:14px;margin-left:5px;vertical-align:middle;}
.po-amount-col{text-align:right;}
.po-date-cell{font-family:var(--font-mono);font-weight:600;color:var(--text1);cursor:pointer;}
.po-date-cell:hover{color:#134F88;}
.mono{font-family:var(--font-mono);font-weight:700;}
.po-badge{padding:4px 13px;border-radius:20px;font-size:12px;font-weight:700;display:inline-block;}
.st-open{background:#EBEEff;color:#134F88;}
.st-draft{background:#EAF7F8;color:#49B8BF;}
.st-approved{background:#E0FFF5;color:#0BA872;}
.st-pending{background:#F2F4FB;color:var(--text2);}
.st-overdue{background:#FFF0F1;color:var(--red);}
.po-vend-cell{display:flex;flex-direction:column;gap:2px;}
.po-vend-name{font-size:12px;color:var(--text2);}
.po-no-link{background:none;border:none;cursor:pointer;font-family:var(--font-mono);font-size:12.5px;color:#134F88;font-weight:700;padding:0;text-align:left;border-bottom:1px dotted rgba(19,79,136,.3);}
.po-no-link:hover{border-bottom-style:solid;}
.po-row-actions{display:flex;align-items:center;gap:2px;justify-content:flex-end;}
.po-act-btn{width:30px;height:30px;border-radius:7px;background:none;border:1px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text2);transition:all .12s;}
.po-act-btn svg{width:14px;height:14px;stroke:currentColor;}
.po-act-btn:hover{background:var(--bg);color:#134F88;}
.po-more-row-wrap{position:relative;}
.po-row-menu{position:absolute;right:0;top:calc(100%+4px);background:var(--card);border:1px solid var(--border);border-radius:11px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:100;min-width:140px;overflow:hidden;}
.po-row-menu button{display:block;width:100%;padding:9px 15px;font-size:13px;color:var(--text1);background:none;border:none;cursor:pointer;text-align:left;}
.po-row-menu button:hover{background:var(--bg);}
.po-row-menu button.danger{color:var(--red);}
.menu-div{height:1px;background:var(--border);margin:4px 0;}
.po-empty{text-align:center;padding:40px;color:var(--text3);font-size:13px;}
.po-pagination{padding:12px 20px;font-size:12px;color:var(--text3);border-top:1px solid var(--border);}
.po-pg-link{color:#134F88;font-weight:700;cursor:pointer;border-bottom:1px solid rgba(19,79,136,.3);}
</style>
