<template>
  <div>
    <div class="grad-bar a1"></div>

    <!-- ── Top filter bar ── -->
    <div class="pr-topbar a1">
      <div class="pr-topbar-left">
        <div class="pr-filter-group">
          <span class="pr-filter-label">Date</span>
          <input type="date" class="pr-date-input" v-model="dateFrom" />
          <span class="pr-filter-label">To End Date</span>
          <input type="date" class="pr-date-input" v-model="dateTo" />
        </div>
        <div class="pr-filter-group">
          <span class="pr-filter-label">Lead</span>
          <select class="sel" v-model="leadFilter" style="height:32px;font-size:12px;">
            <option value="all">All</option>
            <option v-for="l in leads" :key="l.id" :value="l.id">{{ l.name }}</option>
          </select>
        </div>
        <div class="pr-search">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.2-3.2"/></svg>
          <input v-model="searchQ" placeholder="Start typing to search" />
        </div>
      </div>
      <button class="btn ghost" type="button">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
        Filters
      </button>
    </div>

    <!-- ── Info banner ── -->
    <div class="pr-banner a2">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      Proposals are for Leads. If you want to create for existing clients, then create Estimate.
    </div>

    <!-- ── Toolbar ── -->
    <div class="pr-toolbar a3">
      <div style="display:flex;align-items:center;gap:8px;">
        <button class="btn pri" @click="$router.push('/proposals/new')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
          Create Proposal
        </button>
        <button class="btn ghost" @click="exportCSV">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="8 17 12 21 16 17"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.88 18.09A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.29"/></svg>
          Export
        </button>
      </div>
    </div>

    <!-- ── Table ── -->
    <div class="card a4">
      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th class="pr-th-sort" @click="sort('id')">
                Id <span class="sort-arr">{{ sortKey==='id'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th class="pr-th-sort" @click="sort('name')">
                Name <span class="sort-arr">{{ sortKey==='name'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th class="pr-th-sort" @click="sort('total')">
                Total <span class="sort-arr">{{ sortKey==='total'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th class="pr-th-sort" @click="sort('date')">
                Date <span class="sort-arr">{{ sortKey==='date'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th class="pr-th-sort" @click="sort('validTill')">
                Valid Till <span class="sort-arr">{{ sortKey==='validTill'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th class="pr-th-sort" @click="sort('status')">
                Status <span class="sort-arr">{{ sortKey==='status'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="p in paginatedProposals" :key="p.id" class="pr-row" @click="$router.push('/proposals/'+p.id)">
              <td class="pr-id">{{ p.id }}</td>
              <td class="pr-name">{{ p.name }}</td>
              <td class="pr-total">{{ formatTotal(p) }}</td>
              <td class="pr-date">{{ p.date }}</td>
              <td class="pr-date">{{ p.validTill }}</td>
              <td>
                <span class="pr-status-pill" :class="statusClass(p.status)">{{ p.status }}</span>
              </td>
              <td>
                <div class="pr-action-wrap" style="position:relative;" @click.stop>
                  <button class="pr-dots-btn" @click="toggleMenu(p.id)">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1" fill="currentColor"/><circle cx="12" cy="12" r="1" fill="currentColor"/><circle cx="19" cy="12" r="1" fill="currentColor"/></svg>
                  </button>
                  <div v-if="menuId === p.id" class="pr-menu">
                    <button @click="$router.push('/proposals/'+p.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                      View
                    </button>
                    <button @click="copyLink(p.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                      Public Link
                    </button>
                    <button @click="downloadPDF(p.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="8 17 12 21 16 17"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.88 18.09A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.29"/></svg>
                      Download
                    </button>
                    <button @click="sendProposal(p.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                      Send
                    </button>
                    <div class="pr-menu-divider"></div>
                    <button @click="$router.push('/proposals/'+p.id+'/edit')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                      Edit
                    </button>
                    <button class="danger" @click="deleteProposal(p.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/></svg>
                      Delete
                    </button>
                  </div>
                </div>
              </td>
            </tr>
            <tr v-if="filteredProposals.length === 0">
              <td colspan="7" class="pr-empty">No proposals found</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Footer: show entries + pagination -->
      <div class="pr-footer">
        <span class="pr-info">Showing {{ pageStart+1 }} to {{ Math.min(pageStart+pageSize, filteredProposals.length) }} of {{ filteredProposals.length }} entries</span>
        <div class="pr-show-wrap">
          <span class="pr-info">Show</span>
          <select class="pr-show-sel" v-model.number="pageSize">
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
          </select>
          <span class="pr-info">entries</span>
        </div>
        <div class="pr-pag">
          <button class="pr-pag-btn" :disabled="page===1" @click="page=1">First</button>
          <button class="pr-pag-btn" :disabled="page===1" @click="page--">Previous</button>
          <button v-for="p in visiblePages" :key="p" class="pr-pag-btn" :class="{active:p===page}" @click="page=p">{{ p }}</button>
          <button class="pr-pag-btn" :disabled="page===totalPages" @click="page++">Next</button>
          <button class="pr-pag-btn" :disabled="page===totalPages" @click="page=totalPages">Last</button>
        </div>
      </div>
    </div>

    <!-- Delete confirm -->
    <div v-if="deleteTarget" class="pr-overlay" @click.self="deleteTarget=null">
      <div class="pr-modal">
        <div class="pr-modal-title">Delete Proposal</div>
        <div class="pr-modal-body">Are you sure you want to delete this proposal? This cannot be undone.</div>
        <div class="pr-modal-actions">
          <button class="btn ghost" @click="deleteTarget=null">Cancel</button>
          <button class="btn danger" @click="confirmDelete">Delete</button>
        </div>
      </div>
    </div>

    <!-- Toast -->
    <transition name="pr-toast-anim">
      <div v-if="toast" class="pr-toast">{{ toast }}</div>
    </transition>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { proposalsStore } from '../store/proposals'
import { leadsStore } from '../store/leads'

const router = useRouter()
const searchQ = ref('')
const dateFrom = ref('')
const dateTo = ref('')
const leadFilter = ref('all')
const sortKey = ref('id')
const sortDir = ref(-1)
const page = ref(1)
const pageSize = ref(10)
const menuId = ref(null)
const deleteTarget = ref(null)
const toast = ref('')

const leads = computed(() => leadsStore.items)

function calcTotal(p) {
  const sub = p.items.reduce((sum, item) => sum + (item.qty * item.unitPrice), 0)
  const discAmt = p.discountType === '%' ? sub * p.discount / 100 : p.discount
  const afterDisc = sub - discAmt
  const taxAmt = p.items.reduce((sum, item) => sum + (item.qty * item.unitPrice * item.taxRate / 100), 0)
  return afterDisc + taxAmt
}
function formatTotal(p) { return 'SAR' + calcTotal(p).toFixed(2) }

function statusClass(s) {
  if (s === 'Accepted') return 'st-accepted'
  if (s === 'Waiting') return 'st-waiting'
  if (s === 'Rejected') return 'st-rejected'
  if (s === 'Expired') return 'st-expired'
  return 'st-draft'
}

const filteredProposals = computed(() => {
  let list = proposalsStore.items.filter(p => {
    if (searchQ.value) {
      const q = searchQ.value.toLowerCase()
      if (!p.name?.toLowerCase().includes(q) && !String(p.id).includes(q)) return false
    }
    if (leadFilter.value !== 'all' && p.leadId !== leadFilter.value) return false
    return true
  })
  list = [...list].sort((a, b) => {
    let av = a[sortKey.value] ?? '', bv = b[sortKey.value] ?? ''
    if (sortKey.value === 'total') { av = calcTotal(a); bv = calcTotal(b) }
    if (typeof av === 'string') av = av.toLowerCase()
    if (typeof bv === 'string') bv = bv.toLowerCase()
    return av < bv ? -sortDir.value : av > bv ? sortDir.value : 0
  })
  return list
})

const totalPages = computed(() => Math.max(1, Math.ceil(filteredProposals.value.length / pageSize.value)))
const pageStart = computed(() => (page.value - 1) * pageSize.value)
const paginatedProposals = computed(() => filteredProposals.value.slice(pageStart.value, pageStart.value + pageSize.value))
const visiblePages = computed(() => {
  const total = totalPages.value
  if (total <= 7) return Array.from({length: total}, (_, i) => i + 1)
  const cur = page.value
  const pages = new Set([1, total, cur])
  for (let i = Math.max(1, cur-1); i <= Math.min(total, cur+1); i++) pages.add(i)
  return [...pages].sort((a,b) => a-b)
})

function sort(key) {
  if (sortKey.value === key) sortDir.value *= -1
  else { sortKey.value = key; sortDir.value = 1 }
}
function toggleMenu(id) { menuId.value = menuId.value === id ? null : id }

function copyLink(id) { navigator.clipboard?.writeText(window.location.origin+'/proposals/'+id); showToast('Public link copied!'); menuId.value = null }
function downloadPDF(id) { showToast('Downloading PDF...'); menuId.value = null }
function sendProposal(id) { showToast('Proposal sent!'); menuId.value = null }
function deleteProposal(id) { deleteTarget.value = id; menuId.value = null }
function confirmDelete() { proposalsStore.remove(deleteTarget.value); deleteTarget.value = null }
function exportCSV() { showToast('Exported to CSV') }
function showToast(msg) { toast.value = msg; setTimeout(() => toast.value = '', 2500) }
</script>

<style scoped>
/* top bar */
.pr-topbar { display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:12px; }
.pr-topbar-left { display:flex;align-items:center;gap:10px;flex-wrap:wrap; }
.pr-filter-group { display:flex;align-items:center;gap:6px; }
.pr-filter-label { font-size:12px;color:var(--text3);font-weight:600;white-space:nowrap; }
.pr-date-input { height:32px;border-radius:8px;border:1px solid var(--border);background:#fff;padding:0 8px;font-size:12px;color:var(--text2);outline:none;font-family:var(--font-body); }
.pr-search { display:flex;align-items:center;gap:7px;background:#fff;border:1px solid var(--border);border-radius:8px;padding:0 10px;height:32px;min-width:240px; }
.pr-search svg { width:13px;height:13px;stroke:var(--text3);flex-shrink:0; }
.pr-search input { border:none;outline:none;font-family:var(--font-body);font-size:13px;color:var(--text1);background:transparent;flex:1; }

/* banner */
.pr-banner { display:flex;align-items:center;gap:9px;background:#E6F7F5;border:1px solid #B2DFDB;border-radius:10px;padding:12px 16px;font-size:13px;color:#00695C;font-weight:500;margin-bottom:14px; }
.pr-banner svg { flex-shrink:0;stroke:#00897B; }

/* toolbar */
.pr-toolbar { display:flex;align-items:center;justify-content:space-between;margin-bottom:14px; }

/* table */
th { font-size:11px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--text3);padding:11px 14px;text-align:start;border-bottom:2px solid var(--border);white-space:nowrap; }
td { padding:14px 14px;border-bottom:1px solid #F2F4FB;vertical-align:middle; }
.pr-th-sort { cursor:pointer;user-select:none; }
.pr-th-sort:hover { color:var(--blue-mid); }
.sort-arr { font-size:10px;margin-left:3px;opacity:.6; }
.pr-row { cursor:pointer;transition:background .15s; }
.pr-row:hover td { background:#FAFBFF; }
.pr-id { font-family:var(--font-mono);font-size:13px;color:var(--text2); }
.pr-name { font-weight:600;color:var(--text1);font-size:13.5px; }
.pr-total { font-family:var(--font-mono);font-weight:700;color:var(--text1);font-size:13px; }
.pr-date { font-size:13px;color:var(--text2); }
.pr-empty { text-align:center;padding:48px;color:var(--text3);font-size:13px; }

/* status pills */
.pr-status-pill { display:inline-flex;align-items:center;justify-content:center;min-width:90px;padding:5px 18px;border-radius:20px;font-size:12px;font-weight:700;letter-spacing:.02em; }
.st-accepted { background:#11E3AB;color:#fff; }
.st-waiting { background:#D4860A;color:#fff; }
.st-rejected { background:#CF1020;color:#fff; }
.st-expired { background:#6B7280;color:#fff; }
.st-draft { background:#E5E7EB;color:#6B7280; }

/* action menu */
.pr-dots-btn { width:32px;height:32px;border-radius:8px;border:1px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .15s; }
.pr-dots-btn:hover { background:#F2F4FB; }
.pr-dots-btn svg { width:16px;height:16px;stroke:var(--text2); }
.pr-menu { position:absolute;right:0;top:36px;background:#fff;border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 28px rgba(0,0,0,.13);z-index:200;min-width:170px;padding:6px; }
.pr-menu button { display:flex;align-items:center;gap:8px;width:100%;padding:8px 12px;border:none;background:transparent;font-size:13px;color:var(--text1);cursor:pointer;border-radius:8px;text-align:start;font-family:var(--font-body);transition:background .15s; }
.pr-menu button:hover { background:#F2F4FB; }
.pr-menu button.danger { color:var(--red); }
.pr-menu button.danger:hover { background:#FEE8EA; }
.pr-menu button svg { width:13px;height:13px;stroke:currentColor;flex-shrink:0; }
.pr-menu-divider { height:1px;background:var(--border);margin:4px 0; }

/* footer */
.pr-footer { display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding-top:14px;border-top:1px solid var(--border);margin-top:4px; }
.pr-info { font-size:12.5px;color:var(--text3); }
.pr-show-wrap { display:flex;align-items:center;gap:6px; }
.pr-show-sel { height:30px;border-radius:7px;border:1px solid var(--border);background:#fff;padding:0 6px;font-size:12px;font-family:var(--font-body);outline:none;cursor:pointer; }
.pr-pag { display:flex;gap:4px;align-items:center; }
.pr-pag-btn { height:32px;min-width:32px;padding:0 8px;border-radius:8px;border:1px solid var(--border);background:#fff;font-size:12px;font-weight:500;color:var(--text2);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .15s;font-family:var(--font-body); }
.pr-pag-btn:hover:not(:disabled) { background:var(--blue-light);color:var(--blue-mid); }
.pr-pag-btn.active { background:var(--blue-mid);color:#fff;border-color:var(--blue-mid);font-weight:700; }
.pr-pag-btn:disabled { opacity:.4;cursor:not-allowed; }

/* modal */
.pr-overlay { position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:500;display:flex;align-items:center;justify-content:center; }
.pr-modal { background:#fff;border-radius:16px;padding:28px;width:380px;box-shadow:0 20px 60px rgba(0,0,0,.18); }
.pr-modal-title { font-family:var(--font-display);font-size:16px;font-weight:700;color:var(--text1);margin-bottom:8px; }
.pr-modal-body { font-size:13.5px;color:var(--text2);margin-bottom:20px;line-height:1.6; }
.pr-modal-actions { display:flex;justify-content:flex-end;gap:8px; }

/* toast */
.pr-toast { position:fixed;bottom:28px;right:28px;background:#fff;border:1px solid var(--border);border-radius:12px;padding:13px 20px;font-size:13px;font-weight:600;color:var(--text1);box-shadow:0 8px 24px rgba(0,0,0,.12);z-index:999; }
.pr-toast-anim-enter-active,.pr-toast-anim-leave-active { transition:all .3s cubic-bezier(.22,1,.36,1); }
.pr-toast-anim-enter-from,.pr-toast-anim-leave-to { opacity:0;transform:translateY(12px); }
</style>
