<template>
  <div>
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div>
        <div class="ph-title">Bill List</div>
        <div class="ph-sub">List, view mode, actions, add, edit, and full bills workflow coverage.</div>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <button class="btn ghost" type="button">Export</button>
        <button class="btn pri" type="button" @click="$router.push('/bills/new')">New Bill</button>
      </div>
    </div>

    <div class="card bl-card a2">
      <!-- Toolbar -->
      <div class="bl-toolbar">
        <div class="bl-tool-left">
          <div class="in bl-search-in">
            <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M20 20l-3.2-3.2" stroke-width="2"/></svg>
            <input v-model="q" placeholder="Search by document no, vendor, refer..." />
          </div>
          <select v-model="statusFilter" class="sel2">
            <option value="all">All Status</option>
            <option value="pending">Pending</option>
            <option value="paid">Paid</option>
            <option value="draft">Draft</option>
            <option value="overdue">Overdue</option>
          </select>
          <select v-model="poFilter" class="sel2">
            <option value="all">All Linked POs</option>
            <option v-for="po in linkedPOs" :key="po" :value="po">{{ po }}</option>
          </select>
        </div>
        <div class="bl-tool-right">
          <button class="btn ghost" type="button" @click="q='';statusFilter='all';poFilter='all'">Reset</button>
          <button class="btn ghost" type="button" :disabled="checkedRows.length===0">Share Selected</button>
        </div>
      </div>

      <!-- Table -->
      <div class="tbl-wrap">
        <table class="bl-table">
          <thead>
            <tr>
              <th class="bl-chk-col"><input type="checkbox" v-model="allChecked" @change="toggleAll" class="bl-checkbox"/></th>
              <th>STATUS</th>
              <th>DOCUMENT</th>
              <th>VENDOR</th>
              <th>BILL<br>DATE</th>
              <th>DUE<br>DATE</th>
              <th>LINKED<br>PO</th>
              <th>PAYMENT<br>METHOD</th>
              <th class="bl-num-col">TOTAL</th>
              <th>ACTIONS</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="filtered.length===0">
              <td colspan="10" class="bl-empty">No bills found</td>
            </tr>
            <tr v-for="r in filtered" :key="r.no" :class="{checked:checkedRows.includes(r.no)}">
              <td class="bl-chk-col"><input type="checkbox" :value="r.no" v-model="checkedRows" class="bl-checkbox"/></td>
              <td><span class="bl-badge" :class="statusClass(r.status)"><span class="bl-dot"></span>{{ statusLabel(r.status) }}</span></td>
              <td>
                <div class="bl-doc-cell">
                  <div class="bl-doc-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h5"/></svg>
                  </div>
                  <div>
                    <div class="bl-doc-no">{{ r.no }}</div>
                    <div class="bl-doc-ref">{{ r.ref }}</div>
                  </div>
                </div>
              </td>
              <td class="bl-vendor">{{ r.vendor }}</td>
              <td class="bl-date">{{ fmtDate(r.billDate) }}</td>
              <td class="bl-date">{{ fmtDate(r.dueDate) }}</td>
              <td class="bl-link">{{ r.linkedPO }}</td>
              <td>{{ r.paymentMethod }}</td>
              <td class="bl-num-col bl-total">SAR<br>{{ formatMoney(r.total) }}</td>
              <td>
                <div class="bl-actions">
                  <button class="bl-act-btn" title="View">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                  <button class="bl-act-btn" title="Edit">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                  </button>
                  <button class="bl-act-btn" title="Email">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 7 10-7"/></svg>
                  </button>
                  <button class="bl-act-btn bl-act-danger" title="Delete">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="bl-footer">
        <span>{{ filtered.length }} records shown · responsive procurement grid</span>
        <div class="bl-pagination">
          <button class="btn ghost bl-pg-btn" type="button">Prev</button>
          <button class="btn ghost bl-pg-btn" type="button">Next</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { bills as all } from '../data/mock'

const q = ref('')
const statusFilter = ref('all')
const poFilter = ref('all')
const checkedRows = ref([])
const allChecked = ref(false)

const linkedPOs = computed(() => [...new Set(all.map(r => r.linkedPO))])

const filtered = computed(() => {
  const s = q.value.trim().toLowerCase()
  return all.filter(r => {
    const match = !s || (r.no + ' ' + r.vendor + ' ' + r.ref + ' ' + r.linkedPO).toLowerCase().includes(s)
    const st = statusFilter.value === 'all' || r.status === statusFilter.value
    const po = poFilter.value === 'all' || r.linkedPO === poFilter.value
    return match && st && po
  })
})

function toggleAll() { checkedRows.value = allChecked.value ? filtered.value.map(r => r.no) : [] }

function statusLabel(s) {
  return { pending: 'Pending', paid: 'Paid', draft: 'Draft', overdue: 'Overdue' }[s] || s
}
function statusClass(s) {
  return { pending: 'bs-pending', paid: 'bs-paid', draft: 'bs-draft', overdue: 'bs-overdue' }[s] || 'bs-draft'
}
function fmtDate(d) {
  if (!d) return ''
  const [y, m, dy] = d.split('-')
  const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
  return `${parseInt(dy)} ${months[parseInt(m)-1]}\n${y}`
}
function formatMoney(v) {
  try { return Number(v).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) } catch { return String(v) }
}
</script>

<style scoped>
.bl-card { padding: 0; overflow: hidden; }

.bl-toolbar {
  display: flex; align-items: center; justify-content: space-between;
  gap: 10px; flex-wrap: wrap; padding: 16px 20px;
  border-bottom: 1px solid var(--border);
}
.bl-tool-left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.bl-tool-right { display: flex; align-items: center; gap: 8px; }
.bl-search-in { width: 280px; background: var(--bg); border-radius: 12px; height: 38px; }

.bl-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.bl-table thead tr { border-bottom: 1px solid var(--border); }
.bl-table th {
  font-size: 10.5px; font-weight: 700; color: var(--text3);
  padding: 10px 14px; text-align: left; white-space: nowrap; user-select: none;
  letter-spacing: .03em;
}
.bl-table td { padding: 13px 14px; border-bottom: 1px solid #F2F4FC; vertical-align: middle; }
.bl-table tr:last-child td { border-bottom: none; }
.bl-table tr.checked td { background: #F5F7FF; }
.bl-table tbody tr:hover td { background: #F9FAFF; }

.bl-chk-col { width: 40px; }
.bl-checkbox { width: 15px; height: 15px; cursor: pointer; accent-color: #134F88; }

/* Status badges */
.bl-badge {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;
}
.bl-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.bs-pending .bl-dot { background: #9BA5BC; }
.bs-pending { background: #F2F4FB; color: var(--text2); }
.bs-paid .bl-dot { background: #0AA96A; }
.bs-paid { background: #E0FFF5; color: #0AA96A; }
.bs-draft .bl-dot { background: #49B8BF; }
.bs-draft { background: #EAF7F8; color: #49B8BF; }
.bs-overdue .bl-dot { background: var(--red); }
.bs-overdue { background: #FFF0F1; color: var(--red); }

/* Document cell */
.bl-doc-cell { display: flex; align-items: center; gap: 10px; }
.bl-doc-icon {
  width: 32px; height: 32px; border-radius: 8px; background: #F2F4FB;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.bl-doc-icon svg { width: 15px; height: 15px; stroke: #9BA5BC; }
.bl-doc-no { font-weight: 700; color: var(--text1); font-size: 13px; }
.bl-doc-ref { font-size: 11.5px; color: var(--text3); margin-top: 1px; }

.bl-vendor { color: var(--text1); font-size: 13px; }
.bl-date { font-family: var(--font-mono); font-size: 12.5px; color: var(--text2); white-space: pre-line; }
.bl-link { font-family: var(--font-mono); font-size: 12.5px; color: #134F88; font-weight: 600; }
.bl-num-col { text-align: right; }
.bl-total { font-family: var(--font-mono); font-weight: 700; font-size: 12.5px; white-space: pre-line; }

/* Actions */
.bl-actions { display: flex; align-items: center; gap: 3px; justify-content: flex-end; }
.bl-act-btn {
  width: 30px; height: 30px; border-radius: 7px; background: none;
  border: 1px solid var(--border); cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  color: var(--text2); transition: all .12s;
}
.bl-act-btn svg { width: 13px; height: 13px; stroke: currentColor; }
.bl-act-btn:hover { background: var(--bg); color: #134F88; }
.bl-act-danger:hover { color: var(--red); border-color: rgba(207,16,32,.3); }

.bl-empty { text-align: center; padding: 40px; color: var(--text3); font-size: 13px; }

.bl-footer {
  display: flex; align-items: center; justify-content: space-between;
  padding: 12px 20px; font-size: 12px; color: var(--text3);
  border-top: 1px solid var(--border);
}
.bl-pagination { display: flex; gap: 6px; }
.bl-pg-btn { height: 32px; padding: 0 14px; font-size: 12px; }
</style>
