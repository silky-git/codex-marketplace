<template>
  <div>
    <div class="grad-bar a1"></div>

    <!-- ── Top filter bar ── -->
    <div class="ld-topbar a1">
      <div class="ld-topbar-left">
        <div class="ld-filter-group">
          <span class="ld-filter-label">Date</span>
          <input type="date" class="ld-date-input" v-model="dateFrom" />
          <span class="ld-filter-label">To End Date</span>
          <input type="date" class="ld-date-input" v-model="dateTo" />
        </div>
        <div class="ld-filter-group">
          <span class="ld-filter-label">Type</span>
          <select class="sel" v-model="typeFilter">
            <option value="all">All</option>
            <option value="Company">Company</option>
            <option value="Individual">Individual</option>
          </select>
        </div>
        <div class="ld-search">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.2-3.2"/></svg>
          <input v-model="searchQ" placeholder="Start typing to search" />
        </div>
      </div>
      <button class="btn ghost" type="button" @click="showFilters = !showFilters">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
        Filters
      </button>
    </div>

    <!-- ── Stats cards ── -->
    <div class="ld-stats a2">
      <div class="ld-stat-card" v-for="st in statCards" :key="st.label" @click="statusFilter = st.filter" :class="{ active: statusFilter === st.filter }">
        <div>
          <div class="ld-stat-label">{{ st.label }}</div>
          <div class="ld-stat-val" :style="{ color: st.color }">{{ st.val }}</div>
        </div>
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" :stroke="st.color || '#134F88'" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
    </div>

    <!-- ── Action toolbar ── -->
    <div class="ld-toolbar a3">
      <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <button class="btn pri" type="button" @click="$router.push('/leads/new')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
          Add Lead
        </button>
        <button class="btn ghost" type="button" @click="$router.push('/leads/form')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/></svg>
          Lead Form
        </button>
        <button class="btn ghost" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="8 17 12 21 16 17"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.88 18.09A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.29"/></svg>
          Import
        </button>
        <button class="btn ghost" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="8 17 12 21 16 17"/><line x1="12" y1="3" x2="12" y2="21"/></svg>
          Export
        </button>
      </div>
      <div style="display:flex;align-items:center;gap:6px;">
        <button class="ld-view-btn" :class="{ active: view === 'list' }" @click="view = 'list'" title="List view">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
        </button>
        <button class="ld-view-btn" :class="{ active: view === 'kanban' }" @click="view = 'kanban'" title="Kanban view">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        </button>
      </div>
    </div>

    <!-- ── LIST VIEW ── -->
    <div v-if="view === 'list'" class="card a4">
      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th style="width:36px;"><input type="checkbox" v-model="allChecked" @change="toggleAll" /></th>
              <th class="ld-th-sort" @click="sort('id')">Id <span class="sort-arrow">{{ sortKey==='id' ? (sortDir>0?'↑':'↓') : '↕' }}</span></th>
              <th class="ld-th-sort" @click="sort('name')">Name <span class="sort-arrow">{{ sortKey==='name' ? (sortDir>0?'↑':'↓') : '↕' }}</span></th>
              <th>Affiliate</th>
              <th class="ld-th-sort" @click="sort('company')">Company Name <span class="sort-arrow">{{ sortKey==='company' ? (sortDir>0?'↑':'↓') : '↕' }}</span></th>
              <th>Next Follow Up</th>
              <th>Last activity</th>
              <th class="ld-th-sort" @click="sort('created')">Created <span class="sort-arrow">{{ sortKey==='created' ? (sortDir>0?'↑':'↓') : '↕' }}</span></th>
              <th>Lead Agent</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="lead in paginatedLeads" :key="lead.id" class="ld-row">
              <td><input type="checkbox" :value="lead.id" v-model="checked" /></td>
              <td class="ld-id-cell">{{ lead.id }}</td>
              <td>
                <div style="display:flex;align-items:center;gap:8px;">
                  <div class="ld-avatar" :style="{ background: agentColor(lead.agentId) }">{{ initials(lead.name) }}</div>
                  <div>
                    <div class="ld-name" @click="$router.push('/leads/'+lead.id)">{{ lead.name }}</div>
                    <span v-if="lead.affiliate === 'Tenant'" class="ld-tenant-badge">Tenant</span>
                  </div>
                </div>
              </td>
              <td class="ld-muted">{{ lead.affiliate }}</td>
              <td class="ld-muted">{{ lead.company }}</td>
              <td class="ld-muted">{{ lead.nextFollowUp || '--' }}</td>
              <td class="ld-muted">{{ lead.lastActivity || '--' }}</td>
              <td class="ld-muted" style="font-size:12px;">{{ lead.created }}</td>
              <td>
                <div style="display:flex;align-items:center;gap:6px;">
                  <div class="ld-avatar sm" :style="{ background: agentColor(lead.agentId) }">{{ agentInitials(lead.agentId) }}</div>
                  <select class="ld-agent-sel" v-model="lead.agentId" @click.stop>
                    <option v-for="a in agents" :key="a.id" :value="a.id">{{ a.name }}</option>
                  </select>
                </div>
              </td>
              <td>
                <select class="ld-status-sel" :class="statusClass(lead.status)" v-model="lead.status" @click.stop>
                  <option v-for="s in STATUSES" :key="s" :value="s">{{ s }}</option>
                </select>
              </td>
              <td>
                <div class="ld-action-wrap" style="position:relative;">
                  <button class="icon-btn" @click.stop="toggleActionMenu(lead.id)">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                  </button>
                  <div v-if="actionMenuId === lead.id" class="ld-action-menu" v-click-outside="closeMenu">
                    <button @click="$router.push('/leads/'+lead.id)"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg> View</button>
                    <button @click="$router.push('/leads/'+lead.id+'/edit')"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4z"/></svg> Edit</button>
                    <button class="danger" @click="deleteLead(lead.id)"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg> Delete</button>
                    <div class="ld-menu-divider"></div>
                    <button @click="closeMenu"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg> Create New Tenant</button>
                    <button @click="closeMenu"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> Add Follow Up</button>
                    <button @click="closeMenu"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg> Comment</button>
                    <button @click="closeMenu"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg> Add Activity</button>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="ld-pagination">
        <span class="ld-page-info">Showing {{ pageStart+1 }}–{{ Math.min(pageStart+pageSize, filteredLeads.length) }} of {{ filteredLeads.length }}</span>
        <div style="display:flex;gap:4px;">
          <button class="ld-page-btn" :disabled="page===1" @click="page--">‹</button>
          <button v-for="p in totalPages" :key="p" class="ld-page-btn" :class="{active:p===page}" @click="page=p">{{ p }}</button>
          <button class="ld-page-btn" :disabled="page===totalPages" @click="page++">›</button>
        </div>
      </div>
    </div>

    <!-- ── KANBAN VIEW ── -->
    <div v-else class="ld-kanban a4">
      <div class="ld-kanban-toolbar">
        <button class="btn pri" type="button" @click="$router.push('/leads/new')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
          Add Lead
        </button>
        <button class="btn ghost" type="button">+ Add Column</button>
      </div>
      <div class="ld-kanban-board">
        <div v-for="col in kanbanColumns" :key="col.status" class="ld-kanban-col">
          <div class="ld-col-header">
            <span class="ld-col-dot" :style="{ background: col.color }"></span>
            <span class="ld-col-title">{{ col.status }}</span>
            <span class="ld-col-count">{{ col.leads.length }}</span>
            <div class="ld-col-actions">
              <button class="icon-btn xs">‹</button>
              <button class="icon-btn xs">›</button>
              <button class="icon-btn xs">···</button>
            </div>
          </div>
          <div class="ld-col-cards">
            <div v-for="lead in col.leads" :key="lead.id" class="ld-kanban-card" @click="$router.push('/leads/'+lead.id)">
              <div class="ld-kc-top">
                <div class="ld-kc-name">{{ lead.name }}</div>
                <span class="ld-kc-val">SAR0.00</span>
              </div>
              <div class="ld-kc-company" v-if="lead.company">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                {{ lead.company }}
              </div>
              <div class="ld-kc-date" v-if="lead.nextFollowUp">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                {{ lead.nextFollowUp }}
              </div>
              <div class="ld-kc-footer">
                <div class="ld-avatar sm" :style="{ background: agentColor(lead.agentId) }">{{ agentInitials(lead.agentId) }}</div>
              </div>
            </div>
            <button class="ld-load-more" v-if="col.leads.length >= 8">Load More</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete confirm modal -->
    <div v-if="deleteTarget" class="ld-modal-overlay" @click.self="deleteTarget=null">
      <div class="ld-modal">
        <div class="ld-modal-title">Delete Lead</div>
        <div class="ld-modal-body">Are you sure you want to delete this lead? This action cannot be undone.</div>
        <div class="ld-modal-actions">
          <button class="btn ghost" @click="deleteTarget=null">Cancel</button>
          <button class="btn danger" @click="confirmDelete">Delete</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { leadsStore } from '../store/leads'
import { agents, STATUSES } from '../data/leadsMock'

const router = useRouter()
const view = ref('list')
const searchQ = ref('')
const dateFrom = ref('')
const dateTo = ref('')
const typeFilter = ref('all')
const statusFilter = ref('all')
const sortKey = ref('id')
const sortDir = ref(-1)
const page = ref(1)
const pageSize = 10
const checked = ref([])
const allChecked = ref(false)
const actionMenuId = ref(null)
const deleteTarget = ref(null)
const showFilters = ref(false)

function agentById(id) { return agents.find(a => a.id === id) }
function agentColor(id) { return agentById(id)?.color || '#134F88' }
function agentInitials(id) { return agentById(id)?.initials || '??' }
function initials(name) { return name?.split(' ').slice(0,2).map(w=>w[0]?.toUpperCase()||'').join('') || '?' }

function statusClass(s) {
  if (s === 'New Lead') return 'st-new'
  if (s === 'Prospect') return 'st-prospect'
  if (s === 'Presentation') return 'st-pres'
  if (s === 'Proposal') return 'st-proposal'
  if (s === 'Closed Win') return 'st-won'
  if (s === 'Closed Lost') return 'st-lost'
  if (s === 'On Hold') return 'st-hold'
  if (s === 'Pending') return 'st-pending'
  return ''
}

const filteredLeads = computed(() => {
  let list = leadsStore.items.filter(l => {
    if (searchQ.value) {
      const q = searchQ.value.toLowerCase()
      if (!l.name?.toLowerCase().includes(q) && !l.company?.toLowerCase().includes(q) && !String(l.id).includes(q)) return false
    }
    if (typeFilter.value !== 'all' && l.type !== typeFilter.value) return false
    if (statusFilter.value !== 'all' && l.status !== statusFilter.value) return false
    return true
  })
  list = [...list].sort((a, b) => {
    let av = a[sortKey.value] ?? '', bv = b[sortKey.value] ?? ''
    if (typeof av === 'string') av = av.toLowerCase()
    if (typeof bv === 'string') bv = bv.toLowerCase()
    return av < bv ? -sortDir.value : av > bv ? sortDir.value : 0
  })
  return list
})

const totalPages = computed(() => Math.max(1, Math.ceil(filteredLeads.value.length / pageSize)))
const pageStart = computed(() => (page.value - 1) * pageSize)
const paginatedLeads = computed(() => filteredLeads.value.slice(pageStart.value, pageStart.value + pageSize))

function sort(key) {
  if (sortKey.value === key) sortDir.value *= -1
  else { sortKey.value = key; sortDir.value = 1 }
}

function toggleAll() { checked.value = allChecked.value ? paginatedLeads.value.map(l => l.id) : [] }

function toggleActionMenu(id) { actionMenuId.value = actionMenuId.value === id ? null : id }
function closeMenu() { actionMenuId.value = null }

function deleteLead(id) { deleteTarget.value = id; closeMenu() }
function confirmDelete() {
  leadsStore.remove(deleteTarget.value)
  deleteTarget.value = null
}

// Status counts for stat cards
const statusCounts = computed(() => {
  const counts = {}
  leadsStore.items.forEach(l => { counts[l.status] = (counts[l.status] || 0) + 1 })
  return counts
})
const agentCounts = computed(() => {
  const counts = {}
  leadsStore.items.forEach(l => { counts[l.agentId] = (counts[l.agentId] || 0) + 1 })
  return counts
})

const statCards = computed(() => [
  { label: 'Total Leads', val: leadsStore.items.length, filter: 'all', color: '#134F88' },
  { label: 'New Lead', val: statusCounts.value['New Lead'] || 0, filter: 'New Lead', color: '#134F88' },
  { label: 'Prospect', val: statusCounts.value['Prospect'] || 0, filter: 'Prospect', color: '#134F88' },
  { label: 'Presentation', val: statusCounts.value['Presentation'] || 0, filter: 'Presentation', color: '#134F88' },
  { label: 'Proposal', val: statusCounts.value['Proposal'] || 0, filter: 'Proposal', color: '#134F88' },
  { label: 'Closed Win', val: statusCounts.value['Closed Win'] || 0, filter: 'Closed Win', color: '#0AA96A' },
  { label: 'Closed Lost', val: statusCounts.value['Closed Lost'] || 0, filter: 'Closed Lost', color: '#CF1020' },
  { label: 'On Hold', val: statusCounts.value['On Hold'] || 0, filter: 'On Hold', color: '#134F88' },
  { label: 'Pending', val: statusCounts.value['Pending'] || 0, filter: 'Pending', color: '#134F88' },
  ...agents.map(a => ({ label: a.name, val: agentCounts.value[a.id] || 0, filter: 'all', color: a.color })),
])

const KANBAN_COLS = [
  { status: 'New Lead', color: '#CF1020' },
  { status: 'Prospect', color: '#0AA96A' },
  { status: 'Presentation', color: '#0AA96A' },
  { status: 'Proposal', color: '#0AA96A' },
  { status: 'Closed Win', color: '#0AA96A' },
  { status: 'Closed Lost', color: '#CF1020' },
  { status: 'On Hold', color: '#0AA96A' },
  { status: 'Pending', color: '#134F88' },
]
const kanbanColumns = computed(() =>
  KANBAN_COLS.map(col => ({
    ...col,
    leads: leadsStore.items.filter(l => l.status === col.status).slice(0, 12),
  }))
)

// Click outside directive
const vClickOutside = {
  mounted(el, binding) {
    el.__clickOutside = (e) => { if (!el.contains(e.target)) binding.value(e) }
    document.addEventListener('click', el.__clickOutside)
  },
  unmounted(el) { document.removeEventListener('click', el.__clickOutside) },
}
</script>

<style scoped>
/* ── Top filter bar ── */
.ld-topbar { display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px; }
.ld-topbar-left { display:flex;align-items:center;gap:10px;flex-wrap:wrap; }
.ld-filter-group { display:flex;align-items:center;gap:6px; }
.ld-filter-label { font-size:12px;color:var(--text3);font-weight:600;white-space:nowrap; }
.ld-date-input { height:32px;border-radius:8px;border:1px solid var(--border);background:#fff;padding:0 8px;font-size:12px;color:var(--text2);outline:none;font-family:var(--font-body); }
.ld-search { display:flex;align-items:center;gap:7px;background:#fff;border:1px solid var(--border);border-radius:8px;padding:0 10px;height:32px;min-width:220px; }
.ld-search svg { width:13px;height:13px;stroke:var(--text3);flex-shrink:0; }
.ld-search input { border:none;outline:none;font-family:var(--font-body);font-size:13px;color:var(--text1);background:transparent;flex:1; }

/* ── Stats grid ── */
.ld-stats { display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px;margin-bottom:14px; }
.ld-stat-card { background:var(--card);border:1px solid var(--border);border-radius:12px;padding:14px 16px;display:flex;align-items:center;justify-content:space-between;cursor:pointer;transition:all .18s;box-shadow:0 1px 3px rgba(0,0,0,.04); }
.ld-stat-card:hover { box-shadow:0 3px 12px rgba(0,0,0,.08);transform:translateY(-1px); }
.ld-stat-card.active { border-color:rgba(19,79,136,.4);background:var(--blue-light); }
.ld-stat-label { font-size:11px;color:var(--text3);font-weight:600;margin-bottom:3px; }
.ld-stat-val { font-family:var(--font-mono);font-size:20px;font-weight:700;color:#134F88;line-height:1; }

/* ── Toolbar ── */
.ld-toolbar { display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;flex-wrap:wrap;gap:8px; }
.ld-view-btn { width:34px;height:34px;border-radius:8px;border:1px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .15s; }
.ld-view-btn svg { width:15px;height:15px;stroke:var(--text3); }
.ld-view-btn:hover,.ld-view-btn.active { background:var(--blue-light);border-color:rgba(19,79,136,.3); }
.ld-view-btn.active svg { stroke:var(--blue-mid); }

/* ── Table ── */
th { font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--text3);padding:0 12px 12px;text-align:start;border-bottom:2px solid var(--border);white-space:nowrap; }
td { padding:11px 12px;border-bottom:1px solid #F2F4FB;vertical-align:middle; }
.ld-row:hover td { background:#FAFBFF; }
.ld-th-sort { cursor:pointer;user-select:none; }
.ld-th-sort:hover { color:var(--blue-mid); }
.sort-arrow { font-size:10px;margin-left:3px;opacity:.6; }
.ld-id-cell { font-family:var(--font-mono);font-size:12px;color:var(--text3); }
.ld-name { font-weight:600;color:var(--text1);cursor:pointer;font-size:13px; }
.ld-name:hover { color:var(--blue-mid); }
.ld-muted { color:var(--text3);font-size:12.5px; }

.ld-tenant-badge { background:#EFF6FF;color:#1D4ED8;border-radius:6px;padding:1px 7px;font-size:10px;font-weight:700; }

.ld-avatar { width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;flex-shrink:0; }
.ld-avatar.sm { width:22px;height:22px;font-size:8px; }

.ld-agent-sel { border:none;background:transparent;font-size:12px;color:var(--text2);outline:none;cursor:pointer;font-family:var(--font-body);max-width:130px; }
.ld-status-sel { border:none;border-radius:20px;padding:3px 8px;font-size:11px;font-weight:700;outline:none;cursor:pointer;font-family:var(--font-body); }
.st-new { background:#EFF6FF;color:#1D4ED8; }
.st-prospect { background:#ECFDF5;color:#0AA96A; }
.st-pres { background:#EFF6FF;color:#0369A1; }
.st-proposal { background:#F3E8FF;color:#7C3AED; }
.st-won { background:#ECFDF5;color:#0AA96A; }
.st-lost { background:#FEE8EA;color:#CF1020; }
.st-hold { background:#FEF3C7;color:#B45309; }
.st-pending { background:#F2F4FB;color:var(--text2); }

/* ── Action menu ── */
.ld-action-menu { position:absolute;right:0;top:34px;background:#fff;border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.12);z-index:100;min-width:180px;padding:6px; }
.ld-action-menu button { display:flex;align-items:center;gap:8px;width:100%;padding:8px 12px;border:none;background:transparent;font-size:13px;color:var(--text1);cursor:pointer;border-radius:8px;text-align:start;font-family:var(--font-body);transition:background .15s; }
.ld-action-menu button:hover { background:#F2F4FB; }
.ld-action-menu button.danger { color:var(--red); }
.ld-action-menu button.danger:hover { background:#FEE8EA; }
.ld-action-menu button svg { width:13px;height:13px;stroke:currentColor;flex-shrink:0; }
.ld-menu-divider { height:1px;background:var(--border);margin:4px 0; }

/* ── Pagination ── */
.ld-pagination { display:flex;align-items:center;justify-content:space-between;padding-top:16px;margin-top:4px;border-top:1px solid var(--border); }
.ld-page-info { font-size:12px;color:var(--text3); }
.ld-page-btn { width:30px;height:30px;border-radius:8px;border:1px solid var(--border);background:#fff;font-size:12px;font-weight:500;color:var(--text2);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .15s; }
.ld-page-btn:hover:not(:disabled) { background:var(--blue-light);color:var(--blue-mid); }
.ld-page-btn.active { background:var(--blue-mid);color:#fff;border-color:var(--blue-mid); }
.ld-page-btn:disabled { opacity:.4;cursor:not-allowed; }

/* ── Kanban ── */
.ld-kanban-toolbar { display:flex;align-items:center;gap:8px;margin-bottom:14px; }
.ld-kanban-board { display:flex;gap:14px;overflow-x:auto;padding-bottom:12px; }
.ld-kanban-col { flex-shrink:0;width:210px; }
.ld-col-header { display:flex;align-items:center;gap:6px;background:var(--card);border:1px solid var(--border);border-radius:10px;padding:10px 12px;margin-bottom:8px; }
.ld-col-dot { width:8px;height:8px;border-radius:50%;flex-shrink:0; }
.ld-col-title { font-size:12px;font-weight:700;color:var(--text1);flex:1; }
.ld-col-count { background:#F2F4FB;border-radius:20px;font-size:11px;font-weight:700;color:var(--text2);padding:1px 7px; }
.ld-col-actions { display:flex;gap:2px; }
.ld-col-cards { display:flex;flex-direction:column;gap:7px; }
.ld-kanban-card { background:var(--card);border:1px solid var(--border);border-radius:10px;padding:12px 13px;cursor:pointer;transition:all .18s;box-shadow:0 1px 3px rgba(0,0,0,.04); }
.ld-kanban-card:hover { box-shadow:0 4px 12px rgba(0,0,0,.08);transform:translateY(-1px); }
.ld-kc-top { display:flex;align-items:flex-start;justify-content:space-between;gap:4px;margin-bottom:4px; }
.ld-kc-name { font-size:12px;font-weight:600;color:var(--text1);line-height:1.3; }
.ld-kc-val { font-size:10px;color:var(--text3);white-space:nowrap; }
.ld-kc-company { display:flex;align-items:center;gap:4px;font-size:11px;color:var(--text3);margin-bottom:3px; }
.ld-kc-date { display:flex;align-items:center;gap:4px;font-size:10.5px;color:var(--text3);margin-bottom:6px; }
.ld-kc-footer { display:flex;align-items:center;gap:6px; }
.ld-load-more { width:100%;padding:8px;border:1px dashed var(--border);border-radius:8px;background:transparent;font-size:12px;color:var(--text3);cursor:pointer;transition:all .15s; }
.ld-load-more:hover { background:#F2F4FB; }
.icon-btn.xs { width:22px;height:22px;border-radius:5px; }

/* ── Modal ── */
.ld-modal-overlay { position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:500;display:flex;align-items:center;justify-content:center; }
.ld-modal { background:#fff;border-radius:16px;padding:28px;width:380px;box-shadow:0 20px 60px rgba(0,0,0,.2); }
.ld-modal-title { font-family:var(--font-display);font-size:16px;font-weight:700;color:var(--text1);margin-bottom:8px; }
.ld-modal-body { font-size:13.5px;color:var(--text2);margin-bottom:20px;line-height:1.6; }
.ld-modal-actions { display:flex;justify-content:flex-end;gap:8px; }
</style>
