<template>
  <div>
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div>
        <div class="ph-title">Debit Note List</div>
        <div class="ph-sub">List, view mode, actions, add, edit, and full debit notes workflow coverage.</div>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <button class="btn ghost" type="button">Export</button>
        <button class="btn pri" type="button">New Debit Note</button>
      </div>
    </div>

    <div class="card dn-card a2">
      <!-- Toolbar -->
      <div class="dn-toolbar">
        <div class="dn-tool-left">
          <div class="in dn-search-in">
            <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M20 20l-3.2-3.2" stroke-width="2"/></svg>
            <input v-model="q" placeholder="Search by document no, vendor, refer..." />
          </div>
          <select v-model="statusFilter" class="sel2">
            <option value="all">All Status</option>
            <option value="approved">Approved</option>
            <option value="review">Review</option>
            <option value="draft">Draft</option>
            <option value="rejected">Rejected</option>
          </select>
          <select v-model="reasonFilter" class="sel2">
            <option value="all">All Reasons</option>
            <option v-for="r in reasons" :key="r" :value="r">{{ r }}</option>
          </select>
        </div>
        <div class="dn-tool-right">
          <button class="btn ghost" type="button" @click="q='';statusFilter='all';reasonFilter='all'">Reset</button>
          <button class="btn ghost" type="button" :disabled="checkedRows.length===0">Share Selected</button>
        </div>
      </div>

      <!-- Table -->
      <div class="tbl-wrap">
        <table class="dn-table">
          <thead>
            <tr>
              <th class="dn-chk-col"><input type="checkbox" v-model="allChecked" @change="toggleAll" class="dn-checkbox"/></th>
              <th>STATUS</th>
              <th>DOCUMENT</th>
              <th>VENDOR</th>
              <th>NOTE DATE</th>
              <th>LINKED BILL</th>
              <th>REASON</th>
              <th class="dn-num-col">AMOUNT</th>
              <th>UPDATED</th>
              <th>ACTIONS</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="filtered.length===0">
              <td colspan="10" class="dn-empty">No debit notes found</td>
            </tr>
            <tr v-for="r in filtered" :key="r.no" :class="{checked:checkedRows.includes(r.no)}">
              <td class="dn-chk-col"><input type="checkbox" :value="r.no" v-model="checkedRows" class="dn-checkbox"/></td>
              <td><span class="dn-badge" :class="statusClass(r.status)"><span class="dn-dot"></span>{{ statusLabel(r.status) }}</span></td>
              <td>
                <div class="dn-doc-cell">
                  <div class="dn-doc-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h5"/></svg>
                  </div>
                  <div>
                    <div class="dn-doc-no">{{ r.no }}</div>
                    <div class="dn-doc-ref">{{ r.ref }}</div>
                  </div>
                </div>
              </td>
              <td class="dn-vendor">{{ r.vendor }}</td>
              <td class="dn-date">{{ fmtDate(r.noteDate) }}</td>
              <td class="dn-link">{{ r.linkedBill }}</td>
              <td>{{ r.reason }}</td>
              <td class="dn-num-col dn-amount">SAR {{ formatMoney(r.amount) }}</td>
              <td class="dn-date">{{ fmtDate(r.updated) }}</td>
              <td>
                <div class="dn-actions">
                  <button class="dn-act-btn" title="View">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                  <button class="dn-act-btn" title="Edit">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                  </button>
                  <button class="dn-act-btn" title="Email">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 7 10-7"/></svg>
                  </button>
                  <button class="dn-act-btn dn-act-danger" title="Delete">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="dn-footer">
        <span>{{ filtered.length }} records shown · responsive procurement grid</span>
        <div class="dn-pagination">
          <button class="btn ghost dn-pg-btn" type="button">Prev</button>
          <button class="btn ghost dn-pg-btn" type="button">Next</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { debitNotes as all } from '../data/mock'

const q = ref('')
const statusFilter = ref('all')
const reasonFilter = ref('all')
const checkedRows = ref([])
const allChecked = ref(false)

const reasons = computed(() => [...new Set(all.map(r => r.reason))])

const filtered = computed(() => {
  const s = q.value.trim().toLowerCase()
  return all.filter(r => {
    const match = !s || (r.no + ' ' + r.vendor + ' ' + r.ref + ' ' + r.linkedBill).toLowerCase().includes(s)
    const st = statusFilter.value === 'all' || r.status === statusFilter.value
    const rs = reasonFilter.value === 'all' || r.reason === reasonFilter.value
    return match && st && rs
  })
})

function toggleAll() { checkedRows.value = allChecked.value ? filtered.value.map(r => r.no) : [] }

function statusLabel(s) { return { approved: 'Approved', review: 'Review', draft: 'Draft', rejected: 'Rejected' }[s] || s }
function statusClass(s) { return { approved: 'ds-approved', review: 'ds-review', draft: 'ds-draft', rejected: 'ds-rejected' }[s] || 'ds-draft' }
function fmtDate(d) {
  if (!d) return ''
  const [y, m, dy] = d.split('-')
  const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
  return `${parseInt(dy)} ${months[parseInt(m)-1]} ${y}`
}
function formatMoney(v) {
  try { return Number(v).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) } catch { return String(v) }
}
</script>

<style scoped>
.dn-card { padding: 0; overflow: hidden; }

.dn-toolbar {
  display: flex; align-items: center; justify-content: space-between;
  gap: 10px; flex-wrap: wrap; padding: 16px 20px; border-bottom: 1px solid var(--border);
}
.dn-tool-left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.dn-tool-right { display: flex; align-items: center; gap: 8px; }
.dn-search-in { width: 280px; background: var(--bg); border-radius: 12px; height: 38px; }

.dn-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.dn-table thead tr { border-bottom: 1px solid var(--border); }
.dn-table th { font-size: 10.5px; font-weight: 700; color: var(--text3); padding: 10px 14px; text-align: left; white-space: nowrap; letter-spacing: .03em; }
.dn-table td { padding: 13px 14px; border-bottom: 1px solid #F2F4FC; vertical-align: middle; }
.dn-table tr:last-child td { border-bottom: none; }
.dn-table tr.checked td { background: #F5F7FF; }
.dn-table tbody tr:hover td { background: #F9FAFF; }

.dn-chk-col { width: 40px; }
.dn-checkbox { width: 15px; height: 15px; cursor: pointer; accent-color: #134F88; }

.dn-badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.dn-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.ds-approved .dn-dot { background: #0AA96A; } .ds-approved { background: #E0FFF5; color: #0AA96A; }
.ds-review .dn-dot { background: #9BA5BC; } .ds-review { background: #F2F4FB; color: var(--text2); }
.ds-draft .dn-dot { background: #49B8BF; } .ds-draft { background: #EAF7F8; color: #49B8BF; }
.ds-rejected .dn-dot { background: var(--red); } .ds-rejected { background: #FFF0F1; color: var(--red); }

.dn-doc-cell { display: flex; align-items: center; gap: 10px; }
.dn-doc-icon { width: 32px; height: 32px; border-radius: 8px; background: #F2F4FB; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.dn-doc-icon svg { width: 15px; height: 15px; stroke: #9BA5BC; }
.dn-doc-no { font-weight: 700; color: var(--text1); font-size: 13px; }
.dn-doc-ref { font-size: 11.5px; color: var(--text3); margin-top: 1px; }

.dn-vendor { color: var(--text1); }
.dn-date { font-size: 12.5px; color: var(--text2); }
.dn-link { font-family: var(--font-mono); font-size: 12.5px; color: #134F88; font-weight: 600; }
.dn-num-col { text-align: right; }
.dn-amount { font-family: var(--font-mono); font-weight: 700; font-size: 12.5px; }

.dn-actions { display: flex; align-items: center; gap: 3px; }
.dn-act-btn { width: 30px; height: 30px; border-radius: 7px; background: none; border: 1px solid var(--border); cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--text2); transition: all .12s; }
.dn-act-btn svg { width: 13px; height: 13px; stroke: currentColor; }
.dn-act-btn:hover { background: var(--bg); color: #134F88; }
.dn-act-danger:hover { color: var(--red); border-color: rgba(207,16,32,.3); }

.dn-empty { text-align: center; padding: 40px; color: var(--text3); font-size: 13px; }
.dn-footer { display: flex; align-items: center; justify-content: space-between; padding: 12px 20px; font-size: 12px; color: var(--text3); border-top: 1px solid var(--border); }
.dn-pagination { display: flex; gap: 6px; }
.dn-pg-btn { height: 32px; padding: 0 14px; font-size: 12px; }
</style>
