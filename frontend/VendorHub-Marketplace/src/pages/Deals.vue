<template>
  <div>
    <div class="grad-bar a1"></div>

    <!-- ── Top filter bar ── -->
    <div class="dl-topbar a1">
      <div class="dl-topbar-left">
        <div class="dl-filter-group">
          <span class="dl-filter-label">Date</span>
          <input type="date" class="dl-date-input" v-model="dateFrom" />
          <span class="dl-filter-label">To End Date</span>
          <input type="date" class="dl-date-input" v-model="dateTo" />
        </div>
        <div class="dl-search">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.2-3.2"/></svg>
          <input v-model="searchQ" placeholder="Start typing to search" />
        </div>
      </div>
      <button class="btn ghost" type="button">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
        Filters
      </button>
    </div>

    <!-- ── Toolbar ── -->
    <div class="dl-toolbar a2">
      <div style="display:flex;align-items:center;gap:8px;">
        <button class="btn pri" @click="$router.push('/deals/new')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
          Add Deal
        </button>
        <button class="btn ghost" @click="exportCSV">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="8 17 12 21 16 17"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.88 18.09A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.29"/></svg>
          Export
        </button>
      </div>
      <button class="dl-view-btn active" title="List view">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
      </button>
    </div>

    <!-- ── Table ── -->
    <div class="card a3">
      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th style="width:36px;">
                <input type="checkbox" v-model="allChecked" @change="toggleAll" />
              </th>
              <th class="dl-th-sort" @click="sort('id')">
                Id <span class="sort-arr">{{ sortKey==='id'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th class="dl-th-sort" @click="sort('lead')">
                Lead <span class="sort-arr">{{ sortKey==='lead'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th class="dl-th-sort" @click="sort('agentId')">
                Agent <span class="sort-arr">{{ sortKey==='agentId'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th class="dl-th-sort" @click="sort('status')">
                Status <span class="sort-arr">{{ sortKey==='status'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th class="dl-th-sort" @click="sort('budget')">
                Budget <span class="sort-arr">{{ sortKey==='budget'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th class="dl-th-sort" @click="sort('created')">
                Created <span class="sort-arr">{{ sortKey==='created'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th class="dl-th-sort" @click="sort('lastComment')">
                Last Comment <span class="sort-arr">{{ sortKey==='lastComment'?(sortDir>0?'↑':'↓'):'↕' }}</span>
              </th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="deal in paginatedDeals" :key="deal.id" class="dl-row" @click="$router.push('/deals/'+deal.id)">
              <td @click.stop>
                <input type="checkbox" :value="deal.id" v-model="checked" />
              </td>
              <td class="dl-id">{{ deal.id }}</td>
              <td>
                <div class="dl-lead-cell">
                  <div class="dl-lead-avatar" :style="{ background: leadAvatarColor(deal.lead) }">
                    {{ initials(deal.lead) }}
                  </div>
                  <span class="dl-lead-name">{{ deal.lead }}</span>
                </div>
              </td>
              <td>
                <div class="dl-agent-cell">
                  <div class="dl-avatar-sm" :style="{ background: agentColor(deal.agentId) }">
                    {{ agentInitials(deal.agentId) }}
                  </div>
                  <span class="dl-agent-name">{{ agentName(deal.agentId) }}</span>
                </div>
              </td>
              <td>
                <span class="dl-status-pill" :class="statusClass(deal.status)">{{ deal.status }}</span>
              </td>
              <td class="dl-budget">
                {{ deal.budget ? 'SAR ' + Number(deal.budget).toLocaleString() : '--' }}
              </td>
              <td class="dl-date">{{ deal.created }}</td>
              <td class="dl-comment">{{ deal.lastComment || '--' }}</td>
              <td @click.stop>
                <div style="position:relative;">
                  <button class="dl-dots-btn" @click="toggleMenu(deal.id)">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1" fill="currentColor"/><circle cx="12" cy="12" r="1" fill="currentColor"/><circle cx="19" cy="12" r="1" fill="currentColor"/></svg>
                  </button>
                  <div v-if="menuId === deal.id" class="dl-menu" v-click-outside="closeMenu">
                    <button @click="$router.push('/deals/'+deal.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                      View
                    </button>
                    <button @click="$router.push('/deals/'+deal.id+'/edit')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                      Edit
                    </button>
                    <button @click="addComment(deal.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                      Add Comment
                    </button>
                    <div class="dl-menu-divider"></div>
                    <button class="danger" @click="deleteDeal(deal.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/></svg>
                      Delete
                    </button>
                  </div>
                </div>
              </td>
            </tr>

            <!-- Empty state -->
            <tr v-if="filteredDeals.length === 0">
              <td colspan="9" class="dl-empty">No data available in table</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Footer -->
      <div class="dl-footer">
        <span class="dl-info">
          Showing {{ filteredDeals.length === 0 ? 0 : pageStart + 1 }} to
          {{ Math.min(pageStart + pageSize, filteredDeals.length) }} of
          {{ filteredDeals.length }} entries
        </span>
        <div class="dl-show-wrap">
          <span class="dl-info">Show</span>
          <select class="dl-show-sel" v-model.number="pageSize">
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
          </select>
          <span class="dl-info">entries</span>
        </div>
        <div class="dl-pag">
          <button class="dl-pag-btn" :disabled="page === 1" @click="page = 1">First</button>
          <button class="dl-pag-btn" :disabled="page === 1" @click="page--">Previous</button>
          <button v-for="p in visiblePages" :key="p" class="dl-pag-btn" :class="{ active: p === page }" @click="page = p">{{ p }}</button>
          <button class="dl-pag-btn" :disabled="page === totalPages" @click="page++">Next</button>
          <button class="dl-pag-btn" :disabled="page === totalPages" @click="page = totalPages">Last</button>
        </div>
      </div>
    </div>

    <!-- Delete confirm modal -->
    <div v-if="deleteTarget" class="dl-overlay" @click.self="deleteTarget = null">
      <div class="dl-modal">
        <div class="dl-modal-title">Delete Deal</div>
        <div class="dl-modal-body">Are you sure you want to delete this deal? This cannot be undone.</div>
        <div class="dl-modal-actions">
          <button class="btn ghost" @click="deleteTarget = null">Cancel</button>
          <button class="btn danger" @click="confirmDelete">Delete</button>
        </div>
      </div>
    </div>

    <!-- Toast -->
    <transition name="dl-toast-anim">
      <div v-if="toast" class="dl-toast">{{ toast }}</div>
    </transition>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { dealsStore } from '../store/deals'
import { agents } from '../data/leadsMock'

const router = useRouter()
const searchQ = ref('')
const dateFrom = ref('')
const dateTo = ref('')
const sortKey = ref('id')
const sortDir = ref(-1)
const page = ref(1)
const pageSize = ref(10)
const checked = ref([])
const allChecked = ref(false)
const menuId = ref(null)
const deleteTarget = ref(null)
const toast = ref('')

// ── Helpers ──────────────────────────────────────────────────────
function agentById(id) { return agents.find(a => a.id === id) }
function agentColor(id) { return agentById(id)?.color || '#134F88' }
function agentInitials(id) { return agentById(id)?.initials || '??' }
function agentName(id) { return agentById(id)?.name || '--' }

const LEAD_COLORS = ['#134F88','#CF1020','#0AA96A','#7C3AED','#F59E0B','#49B8BF','#E91E63','#FF5722']
function leadAvatarColor(name) {
  let h = 0; for (let c of (name || '')) h = (h * 31 + c.charCodeAt(0)) & 0xFFFFFF
  return LEAD_COLORS[Math.abs(h) % LEAD_COLORS.length]
}
function initials(name) {
  return (name || '').split(' ').slice(0, 2).map(w => w[0]?.toUpperCase() || '').join('') || '?'
}

function statusClass(s) {
  if (s === 'WON') return 'st-won'
  if (s === 'LOST') return 'st-lost'
  if (s === 'OPEN') return 'st-open'
  if (s === 'IN PROGRESS') return 'st-progress'
  if (s === 'ON HOLD') return 'st-hold'
  return ''
}

// ── Filtering & sorting ───────────────────────────────────────────
const filteredDeals = computed(() => {
  let list = dealsStore.items.filter(d => {
    if (!searchQ.value) return true
    const q = searchQ.value.toLowerCase()
    return d.title?.toLowerCase().includes(q) ||
           d.lead?.toLowerCase().includes(q) ||
           String(d.id).includes(q)
  })
  return [...list].sort((a, b) => {
    let av = a[sortKey.value] ?? '', bv = b[sortKey.value] ?? ''
    if (typeof av === 'string') av = av.toLowerCase()
    if (typeof bv === 'string') bv = bv.toLowerCase()
    return av < bv ? -sortDir.value : av > bv ? sortDir.value : 0
  })
})

const totalPages = computed(() => Math.max(1, Math.ceil(filteredDeals.value.length / pageSize.value)))
const pageStart = computed(() => (page.value - 1) * pageSize.value)
const paginatedDeals = computed(() => filteredDeals.value.slice(pageStart.value, pageStart.value + pageSize.value))

const visiblePages = computed(() => {
  const total = totalPages.value
  if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1)
  const cur = page.value
  const pages = new Set([1, total, cur])
  for (let i = Math.max(1, cur - 1); i <= Math.min(total, cur + 1); i++) pages.add(i)
  return [...pages].sort((a, b) => a - b)
})

function sort(key) {
  if (sortKey.value === key) sortDir.value *= -1
  else { sortKey.value = key; sortDir.value = 1 }
}

function toggleAll() {
  checked.value = allChecked.value ? paginatedDeals.value.map(d => d.id) : []
}

function toggleMenu(id) { menuId.value = menuId.value === id ? null : id }
function closeMenu() { menuId.value = null }

function deleteDeal(id) { deleteTarget.value = id; menuId.value = null }
function confirmDelete() { dealsStore.remove(deleteTarget.value); deleteTarget.value = null }

function addComment(id) {
  const comment = prompt('Add a comment:')
  if (comment?.trim()) {
    dealsStore.update(id, { lastComment: comment.trim() })
    showToast('Comment added')
  }
  menuId.value = null
}

function exportCSV() { showToast('Exported to CSV') }
function showToast(msg) { toast.value = msg; setTimeout(() => { toast.value = '' }, 2500) }

// v-click-outside directive (auto-registered in <script setup>)
const vClickOutside = {
  mounted(el, binding) {
    el.__co = (e) => { if (!el.contains(e.target)) binding.value(e) }
    document.addEventListener('click', el.__co)
  },
  unmounted(el) { document.removeEventListener('click', el.__co) },
}
</script>

<style scoped>
/* ── Top bar ── */
.dl-topbar { display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:12px; }
.dl-topbar-left { display:flex;align-items:center;gap:10px;flex-wrap:wrap; }
.dl-filter-group { display:flex;align-items:center;gap:6px; }
.dl-filter-label { font-size:12px;color:var(--text3);font-weight:600;white-space:nowrap; }
.dl-date-input { height:32px;border-radius:8px;border:1px solid var(--border);background:#fff;padding:0 8px;font-size:12px;color:var(--text2);outline:none;font-family:var(--font-body); }
.dl-search { display:flex;align-items:center;gap:7px;background:#fff;border:1px solid var(--border);border-radius:8px;padding:0 10px;height:32px;min-width:240px; }
.dl-search svg { width:13px;height:13px;stroke:var(--text3);flex-shrink:0; }
.dl-search input { border:none;outline:none;font-family:var(--font-body);font-size:13px;color:var(--text1);background:transparent;flex:1; }

/* ── Toolbar ── */
.dl-toolbar { display:flex;align-items:center;justify-content:space-between;margin-bottom:14px; }
.dl-view-btn { width:36px;height:36px;border-radius:9px;border:1px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .15s; }
.dl-view-btn svg { width:16px;height:16px;stroke:var(--text3); }
.dl-view-btn.active { background:var(--blue-mid);border-color:var(--blue-mid); }
.dl-view-btn.active svg { stroke:#fff; }

/* ── Table ── */
th { font-size:11px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--text3);padding:12px 14px;text-align:start;border-bottom:2px solid var(--border);white-space:nowrap;background:#F7F9FC; }
td { padding:13px 14px;border-bottom:1px solid #F2F4FB;vertical-align:middle; }
.dl-row { cursor:pointer;transition:background .15s; }
.dl-row:hover td { background:#FAFBFF; }
.dl-th-sort { cursor:pointer;user-select:none; }
.dl-th-sort:hover { color:var(--blue-mid); }
.sort-arr { font-size:10px;margin-left:3px;opacity:.6; }

.dl-id { font-family:var(--font-mono);font-size:13px;color:var(--text2); }
.dl-empty { text-align:center;padding:40px;color:var(--text3);font-size:13.5px; }

/* Lead cell */
.dl-lead-cell { display:flex;align-items:center;gap:9px; }
.dl-lead-avatar { width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;flex-shrink:0; }
.dl-lead-name { font-weight:600;font-size:13px;color:var(--text1); }

/* Agent cell */
.dl-agent-cell { display:flex;align-items:center;gap:7px; }
.dl-avatar-sm { width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:8px;font-weight:700;color:#fff;flex-shrink:0; }
.dl-agent-name { font-size:12.5px;color:var(--text2); }

/* Status pills */
.dl-status-pill { display:inline-flex;align-items:center;justify-content:center;min-width:88px;padding:4px 14px;border-radius:20px;font-size:11.5px;font-weight:700;letter-spacing:.04em; }
.st-won { background:#ECFDF5;color:#0AA96A; }
.st-lost { background:#FEE8EA;color:#CF1020; }
.st-open { background:#EFF6FF;color:#1D4ED8; }
.st-progress { background:#F3E8FF;color:#7C3AED; }
.st-hold { background:#FEF3C7;color:#B45309; }

.dl-budget { font-family:var(--font-mono);font-weight:700;font-size:13px;color:var(--text1); }
.dl-date { font-size:12px;color:var(--text2); }
.dl-comment { font-size:12.5px;color:var(--text3);max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis; }

/* Dots / Action menu */
.dl-dots-btn { width:32px;height:32px;border-radius:8px;border:1px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .15s; }
.dl-dots-btn:hover { background:#F2F4FB; }
.dl-dots-btn svg { width:16px;height:16px;stroke:var(--text2); }
.dl-menu { position:absolute;right:0;top:36px;background:#fff;border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 28px rgba(0,0,0,.13);z-index:200;min-width:170px;padding:6px; }
.dl-menu button { display:flex;align-items:center;gap:8px;width:100%;padding:8px 12px;border:none;background:transparent;font-size:13px;color:var(--text1);cursor:pointer;border-radius:8px;text-align:start;font-family:var(--font-body);transition:background .15s; }
.dl-menu button:hover { background:#F2F4FB; }
.dl-menu button.danger { color:var(--red); }
.dl-menu button.danger:hover { background:#FEE8EA; }
.dl-menu button svg { width:13px;height:13px;stroke:currentColor;flex-shrink:0; }
.dl-menu-divider { height:1px;background:var(--border);margin:4px 0; }

/* Footer */
.dl-footer { display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding-top:14px;border-top:1px solid var(--border);margin-top:4px; }
.dl-info { font-size:12.5px;color:var(--text3); }
.dl-show-wrap { display:flex;align-items:center;gap:6px; }
.dl-show-sel { height:30px;border-radius:7px;border:1px solid var(--border);background:#fff;padding:0 6px;font-size:12px;font-family:var(--font-body);outline:none;cursor:pointer; }
.dl-pag { display:flex;gap:4px;align-items:center; }
.dl-pag-btn { height:32px;min-width:32px;padding:0 10px;border-radius:8px;border:1px solid var(--border);background:#fff;font-size:12px;font-weight:500;color:var(--text2);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .15s;font-family:var(--font-body); }
.dl-pag-btn:hover:not(:disabled) { background:var(--blue-light);color:var(--blue-mid); }
.dl-pag-btn.active { background:var(--blue-mid);color:#fff;border-color:var(--blue-mid);font-weight:700; }
.dl-pag-btn:disabled { opacity:.4;cursor:not-allowed; }

/* Modal */
.dl-overlay { position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:500;display:flex;align-items:center;justify-content:center; }
.dl-modal { background:#fff;border-radius:16px;padding:28px;width:380px;box-shadow:0 20px 60px rgba(0,0,0,.18); }
.dl-modal-title { font-family:var(--font-display);font-size:16px;font-weight:700;color:var(--text1);margin-bottom:8px; }
.dl-modal-body { font-size:13.5px;color:var(--text2);margin-bottom:20px;line-height:1.6; }
.dl-modal-actions { display:flex;justify-content:flex-end;gap:8px; }

/* Toast */
.dl-toast { position:fixed;bottom:28px;right:28px;background:#fff;border:1px solid var(--border);border-radius:12px;padding:13px 20px;font-size:13px;font-weight:600;color:var(--text1);box-shadow:0 8px 24px rgba(0,0,0,.12);z-index:999; }
.dl-toast-anim-enter-active,.dl-toast-anim-leave-active { transition:all .3s cubic-bezier(.22,1,.36,1); }
.dl-toast-anim-enter-from,.dl-toast-anim-leave-to { opacity:0;transform:translateY(12px); }
</style>
