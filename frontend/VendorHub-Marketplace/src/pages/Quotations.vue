<template>
  <div>
    <div class="grad-bar a1"></div>

    <!-- Page Header -->
    <div class="ph a1">
      <div style="display:flex;align-items:center;gap:10px;">
        <div class="ph-title">Quotations</div>
        <button class="ql-star-btn" :class="{ starred: isStarred }" @click="isStarred=!isStarred" type="button">
          <svg viewBox="0 0 24 24" :fill="isStarred?'#F59E0B':'none'" stroke-width="1.8">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"
              :stroke="isStarred?'#F59E0B':'#9BA5BC'"/>
          </svg>
        </button>
      </div>
      <div style="display:flex;align-items:center;gap:8px;">
        <RouterLink to="/quotations/new" class="btn pri">New Quotation</RouterLink>
        <div class="ql-more-wrap">
          <button class="ql-more-btn" @click="showMore=!showMore" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
          </button>
          <div v-if="showMore" class="ql-more-menu">
            <button @click="showMore=false">Export CSV</button>
            <button @click="showMore=false">Import</button>
            <button @click="showMore=false">Settings</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="ql-stats a2">
      <div class="ql-stat" v-for="st in stats" :key="st.label">
        <div class="ql-stat-val"><span class="ql-sar">﷼</span>{{ formatInt(st.val) }}</div>
        <div class="ql-stat-label">{{ st.label }}</div>
      </div>
    </div>

    <!-- Table Card -->
    <div class="card ql-card a3">
      <div class="ql-tab-row">
        <button class="ql-tab active" type="button">Quotations</button>
      </div>
      <div class="ql-search-row">
        <div class="in ql-search-in">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M20 20l-3.2-3.2" stroke-width="2"/></svg>
          <input v-model="q" placeholder="Search or filter results.." />
          <button v-if="q" class="ql-clr" @click="q=''" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          </button>
        </div>
      </div>
      <div class="tbl-wrap">
        <table class="ql-table">
          <thead>
            <tr>
              <th class="ql-chk-col"><input type="checkbox" v-model="allChecked" @change="toggleAll" class="ql-checkbox" /></th>
              <th class="ql-sortable" @click="toggleSort('date')">Quotation Date <svg viewBox="0 0 10 14" fill="none" class="ql-sort-icon"><path d="M5 1v12M1 9l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg></th>
              <th>Status</th>
              <th>Customer Number <svg viewBox="0 0 10 14" fill="none" class="ql-sort-icon" style="opacity:.4"><path d="M5 1v12M1 5l4-4 4 4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg></th>
              <th class="ql-amount-col">Amount</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="sorted.length===0"><td colspan="6" class="ql-empty">No quotations found</td></tr>
            <tr v-for="r in sorted" :key="r.no" :class="{ checked: checkedRows.includes(r.no) }">
              <td class="ql-chk-col"><input type="checkbox" :value="r.no" v-model="checkedRows" class="ql-checkbox" /></td>
              <td class="ql-date-cell" @click="$router.push('/quotations/'+r.no)">{{ fmtDate(r.date) }}</td>
              <td><span class="ql-status-badge" :class="statusClass(r.status)">{{ capitalize(r.status) }}</span></td>
              <td>
                <div class="ql-customer-cell">
                  <div class="ql-customer-name">{{ r.customer }}</div>
                  <button class="ql-est-link" @click="$router.push('/quotations/'+r.no)" type="button">{{ r.no }}</button>
                </div>
              </td>
              <td class="ql-amount-col mono">﷼{{ formatMoney(r.amount) }}</td>
              <td>
                <div class="ql-row-actions">
                  <button class="ql-act-btn" @click="$router.push('/quotations/'+r.no)" title="View">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                  <button class="ql-act-btn" @click="$router.push('/quotations/'+r.no+'/edit')" title="Edit">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                  </button>
                  <button class="ql-act-btn" title="Duplicate">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                  </button>
                  <div class="ql-more-row-wrap">
                    <button class="ql-act-btn" @click.stop="toggleRowMenu(r.no)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
                    </button>
                    <div v-if="openRowMenu===r.no" class="ql-row-menu">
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
      <div class="ql-pagination">
        <span class="ql-pg-link">{{ perPage }}</span> per page. 1–{{ sorted.length }} of {{ filtered.length }} records.
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { quotations as all } from '../data/mock'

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
  { label: 'Open', val: all.filter(r=>r.status==='sent'||r.status==='approved').reduce((s,r)=>s+r.amount,0) },
  { label: 'Draft', val: all.filter(r=>r.status==='draft').reduce((s,r)=>s+r.amount,0) },
]))

function toggleSort(key) {
  if (sortKey.value===key) sortDir.value*=-1; else { sortKey.value=key; sortDir.value=-1 }
}
function toggleAll() { checkedRows.value = allChecked.value ? sorted.value.map(r=>r.no) : [] }
function toggleRowMenu(no) { openRowMenu.value = openRowMenu.value===no ? null : no }
function statusClass(s) { return { draft:'st-draft', sent:'st-sent', approved:'st-approved' }[s]||'st-draft' }
function capitalize(s) { return s ? s.charAt(0).toUpperCase()+s.slice(1) : '' }
function fmtDate(d) {
  if (!d) return ''
  const [y,m,dy] = d.split('-')
  const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
  return `${parseInt(dy)} ${months[parseInt(m)-1]} ${y}`
}
function formatMoney(v) { try{return Number(v).toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2})}catch{return String(v)} }
function formatInt(v) { try{return Number(v).toLocaleString()}catch{return String(v)} }
</script>

<style scoped>
.ql-star-btn{background:none;border:none;cursor:pointer;padding:2px;border-radius:6px;}
.ql-star-btn svg{width:18px;height:18px;}
.ql-more-wrap{position:relative;}
.ql-more-btn{width:34px;height:34px;border-radius:9px;background:var(--bg);border:1.5px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;}
.ql-more-btn svg{width:18px;height:18px;stroke:var(--text2);}
.ql-more-menu,.ql-row-menu{position:absolute;right:0;top:calc(100% + 6px);background:var(--card);border:1px solid var(--border);border-radius:11px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:100;min-width:150px;overflow:hidden;}
.ql-more-menu button,.ql-row-menu button{display:block;width:100%;padding:9px 15px;font-size:13px;color:var(--text1);background:none;border:none;cursor:pointer;text-align:left;}
.ql-more-menu button:hover,.ql-row-menu button:hover{background:var(--bg);}
.ql-row-menu button.danger{color:var(--red);}
.menu-div{height:1px;background:var(--border);margin:4px 0;}
.ql-stats{display:flex;gap:56px;margin-bottom:22px;flex-wrap:wrap;}
.ql-stat{text-align:center;}
.ql-stat-val{font-family:var(--font-mono);font-size:36px;font-weight:700;color:#134F88;letter-spacing:-.03em;line-height:1;}
.ql-sar{font-size:20px;opacity:.65;margin-right:1px;}
.ql-stat-label{font-size:12px;color:var(--text2);margin-top:6px;font-weight:500;}
.ql-card{padding:0;overflow:hidden;}
.ql-tab-row{border-bottom:2px solid var(--border);padding:0 20px;}
.ql-tab{padding:14px 20px;font-size:13px;font-weight:600;color:var(--text2);background:none;border:none;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;}
.ql-tab.active{color:#134F88;border-bottom-color:#134F88;}
.ql-search-row{padding:12px 20px;border-bottom:1px solid var(--border);}
.ql-search-in{background:var(--bg);border-radius:10px;height:38px;}
.ql-clr{background:none;border:none;cursor:pointer;padding:2px;color:var(--text3);display:flex;align-items:center;}
.ql-clr svg{width:13px;height:13px;stroke:currentColor;}
.ql-table{width:100%;border-collapse:collapse;font-size:13px;}
.ql-table thead tr{border-bottom:1px solid var(--border);}
.ql-table th{font-size:11px;font-weight:700;color:var(--text3);padding:10px 14px;text-align:left;white-space:nowrap;user-select:none;}
.ql-table td{padding:13px 14px;border-bottom:1px solid #F2F4FC;vertical-align:middle;}
.ql-table tr:last-child td{border-bottom:none;}
.ql-table tr.checked td{background:#F5F7FF;}
.ql-table tbody tr:hover td{background:#F9FAFF;}
.ql-chk-col{width:40px;}
.ql-checkbox{width:15px;height:15px;cursor:pointer;accent-color:#134F88;}
.ql-sortable{cursor:pointer;}
.ql-sort-icon{width:10px;height:14px;margin-left:5px;vertical-align:middle;}
.ql-amount-col{text-align:right;}
.ql-date-cell{font-family:var(--font-mono);font-weight:600;color:var(--text1);cursor:pointer;}
.ql-date-cell:hover{color:#134F88;}
.mono{font-family:var(--font-mono);font-weight:700;}
.ql-status-badge{padding:4px 13px;border-radius:20px;font-size:12px;font-weight:700;display:inline-block;}
.st-draft{background:#EAF7F8;color:#49B8BF;}
.st-sent{background:#EBEEff;color:#134F88;}
.st-approved{background:#EDFAF5;color:#0DB889;}
.ql-customer-cell{display:flex;flex-direction:column;gap:2px;}
.ql-customer-name{font-size:12px;color:var(--text2);}
.ql-est-link{background:none;border:none;cursor:pointer;font-family:var(--font-mono);font-size:12.5px;color:#134F88;font-weight:700;padding:0;text-align:left;border-bottom:1px dotted rgba(19,79,136,.3);}
.ql-est-link:hover{border-bottom-style:solid;}
.ql-row-actions{display:flex;align-items:center;gap:2px;justify-content:flex-end;}
.ql-act-btn{width:30px;height:30px;border-radius:7px;background:none;border:1px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text2);transition:all .12s;}
.ql-act-btn svg{width:14px;height:14px;stroke:currentColor;}
.ql-act-btn:hover{background:var(--bg);color:#134F88;}
.ql-more-row-wrap{position:relative;}
.ql-row-menu{right:0;top:calc(100%+4px);min-width:140px;}
.ql-empty{text-align:center;padding:40px;color:var(--text3);font-size:13px;}
.ql-pagination{padding:12px 20px;font-size:12px;color:var(--text3);border-top:1px solid var(--border);}
.ql-pg-link{color:#134F88;font-weight:700;cursor:pointer;border-bottom:1px solid rgba(19,79,136,.3);}
</style>
