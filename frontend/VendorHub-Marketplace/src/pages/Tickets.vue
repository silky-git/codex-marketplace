<template>
  <div>
    <div class="grad-bar a1"></div>

    <!-- Page Header -->
    <div class="ph a1">
      <div>
        <div class="ph-title">Support Tickets</div>
        <div class="ph-sub">Manage and track all customer support requests</div>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <button class="btn ghost" type="button" @click="exportCSV">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" style="width:14px;height:14px;stroke:currentColor;margin-right:6px;display:inline-block;vertical-align:middle;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          Export
        </button>
        <button class="btn ghost" type="button" @click="$router.push('/tickets/form')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" style="width:14px;height:14px;stroke:currentColor;margin-right:6px;display:inline-block;vertical-align:middle;"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
          Ticket Form
        </button>
        <button class="btn pri" type="button" @click="$router.push('/tickets/create')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" style="width:14px;height:14px;stroke:currentColor;margin-right:6px;display:inline-block;vertical-align:middle;"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Create Ticket
        </button>
      </div>
    </div>

    <!-- Stats Grid -->
    <div class="tkt-stats a2">
      <div
        v-for="stat in statCards"
        :key="stat.label"
        class="tkt-stat"
        :class="[stat.cls, statusFilter === stat.filterVal ? 'tkt-stat-active' : '']"
        @click="statusFilter = stat.filterVal"
      >
        <div class="tkt-stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" v-html="stat.icon"></svg>
        </div>
        <div class="tkt-stat-info">
          <div class="tkt-stat-val">{{ stat.val }}</div>
          <div class="tkt-stat-lbl">{{ stat.label }}</div>
        </div>
      </div>
    </div>

    <!-- Main Table Card -->
    <div class="card a3">
      <!-- Toolbar -->
      <div class="tkt-toolbar">
        <div class="tkt-toolbar-left">
          <div class="in">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.2-3.2"/></svg>
            <input v-model="q" placeholder="Search tickets…" />
            <button v-if="q" class="clear-btn" @click="q = ''" type="button">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
          </div>

          <div class="tkt-filter-group">
            <button
              v-for="s in statusFilters"
              :key="s.val"
              class="tkt-filter-btn"
              :class="{ active: statusFilter === s.val }"
              @click="statusFilter = s.val"
              type="button"
            >
              <span v-if="s.dot" class="status-dot-sm" :class="s.dot"></span>
              {{ s.label }}
              <span class="filter-count">{{ s.count }}</span>
            </button>
          </div>
        </div>

        <div class="tkt-toolbar-right">
          <span class="chip"><span class="dot" aria-hidden="true"></span>{{ filtered.length }} tickets</span>
          <button class="icon-btn" @click="showFilters = !showFilters" type="button" :title="showFilters ? 'Hide filters' : 'Show filters'">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
          </button>
        </div>
      </div>

      <!-- Advanced Filters -->
      <div v-if="showFilters" class="adv-filters">
        <div class="af-group">
          <label class="af-lbl">Priority</label>
          <div class="af-chips">
            <button
              v-for="p in ['All', 'Low', 'Medium', 'High', 'Critical']"
              :key="p"
              class="af-chip"
              :class="{ active: priorityFilter === p }"
              @click="priorityFilter = p"
              type="button"
            >{{ p }}</button>
          </div>
        </div>
        <div class="af-group">
          <label class="af-lbl">From</label>
          <input type="date" v-model="dateFrom" class="af-date-in" />
        </div>
        <div class="af-group">
          <label class="af-lbl">To</label>
          <input type="date" v-model="dateTo" class="af-date-in" />
        </div>
        <button class="af-clear" @click="clearFilters" type="button">Clear All</button>
      </div>

      <!-- Table -->
      <div class="tbl-wrap">
        <table class="tkt-table">
          <thead>
            <tr>
              <th style="width:40px;">
                <input type="checkbox" v-model="allSelected" class="check-box" />
              </th>
              <th class="sortable" @click="sortBy('id')">
                Ticket # <span class="sort-arrow">{{ sortField === 'id' ? (sortDir === 'asc' ? '↑' : '↓') : '↕' }}</span>
              </th>
              <th class="sortable" @click="sortBy('subject')">
                Subject <span class="sort-arrow">{{ sortField === 'subject' ? (sortDir === 'asc' ? '↑' : '↓') : '↕' }}</span>
              </th>
              <th>Related To</th>
              <th>Requester</th>
              <th class="sortable" @click="sortBy('requestedOn')">
                Requested On <span class="sort-arrow">{{ sortField === 'requestedOn' ? (sortDir === 'asc' ? '↑' : '↓') : '↕' }}</span>
              </th>
              <th>Status &amp; Priority</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="filtered.length === 0">
              <td colspan="8" class="empty-row">
                <div class="empty-state">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2"><path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/></svg>
                  <p>No tickets found</p>
                  <span>Try adjusting your search or filters</span>
                </div>
              </td>
            </tr>
            <tr
              v-for="t in filtered"
              :key="t.id"
              class="tkt-row"
              :class="{ selected: selected.includes(t.id) }"
              @click="$router.push('/tickets/'+t.id)"
            >
              <td @click.stop>
                <input type="checkbox" :value="t.id" v-model="selected" class="check-box" />
              </td>
              <td>
                <span class="tkt-id">#{{ t.id }}</span>
              </td>
              <td>
                <span class="tkt-subject">{{ t.subject }}</span>
                <div v-if="t.tags.length" class="tkt-tags-mini">
                  <span v-for="tag in t.tags.slice(0,2)" :key="tag" class="tkt-tag-mini">{{ tag }}</span>
                </div>
              </td>
              <td>
                <span v-if="t.service" class="tkt-service">{{ t.service }}</span>
                <span v-else class="text-muted">—</span>
              </td>
              <td>
                <div class="tkt-requester">
                  <div class="req-av" :class="avatarClass(t.requester)">{{ avatarLetters(t.requester.name) }}</div>
                  <div>
                    <div class="req-name">{{ t.requester.name }}</div>
                    <div class="req-type">{{ t.requester.type }}</div>
                  </div>
                </div>
              </td>
              <td>
                <span class="tkt-date">{{ formatDate(t.requestedOn) }}</span>
              </td>
              <td>
                <div class="tkt-badges">
                  <span class="status-badge" :class="statusClass(t.status)">{{ t.status }}</span>
                  <span class="priority-badge" :class="priorityClass(t.priority)">{{ t.priority }}</span>
                </div>
              </td>
              <td @click.stop>
                <div class="row-actions">
                  <button class="icon-btn" type="button" title="View" @click="$router.push('/tickets/'+t.id)">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                  <button class="icon-btn" type="button" title="Edit" @click="$router.push('/tickets/'+t.id+'/edit')">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                  </button>
                  <div class="action-menu-wrap" @click.stop>
                    <button class="icon-btn" type="button" @click.stop="toggleMenu(t.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                    </button>
                    <div v-if="openMenu === t.id" class="action-menu">
                      <button @click="changeStatus(t, 'Open')">Mark Open</button>
                      <button @click="changeStatus(t, 'Pending')">Mark Pending</button>
                      <button @click="changeStatus(t, 'Resolved')">Mark Resolved</button>
                      <button @click="changeStatus(t, 'Closed')">Mark Closed</button>
                      <div class="menu-divider"></div>
                      <button class="danger" @click="confirmDelete(t)">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" style="width:13px;height:13px;stroke:currentColor;"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M9 6V4h6v2"/></svg>
                        Delete
                      </button>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination info -->
      <div class="tkt-pagination" v-if="filtered.length > 0">
        <span class="pg-info">Showing {{ filtered.length }} of {{ tickets.length }} tickets</span>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="deleteTarget" class="modal-backdrop" @click.self="deleteTarget = null">
      <div class="modal-box">
        <div class="modal-icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" class="modal-icon"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <h3 class="modal-title">Are you sure?</h3>
        <p class="modal-sub">You will not be able to recover the deleted record!</p>
        <div class="modal-actions">
          <button class="btn-delete" @click="doDelete">Yes, Delete It!</button>
          <button class="btn-cancel" @click="deleteTarget = null">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useTickets } from '../store/tickets.js'

const router = useRouter()
const { tickets, stats, updateTicket, deleteTicket } = useTickets()

const q = ref('')
const statusFilter = ref('All')
const priorityFilter = ref('All')
const dateFrom = ref('')
const dateTo = ref('')
const sortField = ref('id')
const sortDir = ref('desc')
const showFilters = ref(false)
const openMenu = ref(null)
const deleteTarget = ref(null)
const selected = ref([])

const statCards = computed(() => [
  { label: 'Total Tickets', val: stats.value.total, cls: 'stat-total', filterVal: 'All', icon: '<path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/>' },
  { label: 'Closed Tickets', val: stats.value.closed, cls: 'stat-closed', filterVal: 'Closed', icon: '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>' },
  { label: 'Open Tickets', val: stats.value.open, cls: 'stat-open', filterVal: 'Open', icon: '<circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/>' },
  { label: 'Pending Tickets', val: stats.value.pending, cls: 'stat-pending', filterVal: 'Pending', icon: '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>' },
  { label: 'Resolved Tickets', val: stats.value.resolved, cls: 'stat-resolved', filterVal: 'Resolved', icon: '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>' },
])

const statusFilters = computed(() => [
  { val: 'All', label: 'All', count: tickets.value.length },
  { val: 'Open', label: 'Open', dot: 'dot-open', count: stats.value.open },
  { val: 'Pending', label: 'Pending', dot: 'dot-pending', count: stats.value.pending },
  { val: 'Resolved', label: 'Resolved', dot: 'dot-resolved', count: stats.value.resolved },
  { val: 'Closed', label: 'Closed', dot: 'dot-closed', count: stats.value.closed },
])

const allSelected = computed({
  get: () => filtered.value.length > 0 && filtered.value.every(t => selected.value.includes(t.id)),
  set: (v) => { selected.value = v ? filtered.value.map(t => t.id) : [] }
})

const filtered = computed(() => {
  let list = [...tickets.value]
  const s = q.value.trim().toLowerCase()
  if (s) list = list.filter(t => (t.id + ' ' + t.subject + ' ' + t.requester.name).toLowerCase().includes(s))
  if (statusFilter.value !== 'All') list = list.filter(t => t.status === statusFilter.value)
  if (priorityFilter.value !== 'All') list = list.filter(t => t.priority === priorityFilter.value)
  if (dateFrom.value) list = list.filter(t => t.requestedOn >= dateFrom.value)
  if (dateTo.value) list = list.filter(t => t.requestedOn <= dateTo.value + 'T23:59:59')
  return list.sort((a, b) => {
    let av = a[sortField.value], bv = b[sortField.value]
    if (typeof av === 'string') { av = av.toLowerCase(); bv = bv.toLowerCase() }
    return sortDir.value === 'asc' ? (av > bv ? 1 : -1) : (av < bv ? 1 : -1)
  })
})

function sortBy(f) {
  if (sortField.value === f) sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc'
  else { sortField.value = f; sortDir.value = 'desc' }
}
function clearFilters() { statusFilter.value = 'All'; priorityFilter.value = 'All'; dateFrom.value = ''; dateTo.value = ''; q.value = '' }
function toggleMenu(id) { openMenu.value = openMenu.value === id ? null : id }
function changeStatus(t, s) { updateTicket(t.id, { status: s }); openMenu.value = null }
function confirmDelete(t) { deleteTarget.value = t; openMenu.value = null }
function doDelete() { deleteTicket(deleteTarget.value.id); deleteTarget.value = null }
function avatarLetters(name) { return name.split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2) }
function avatarClass(req) {
  if (req.isAdmin) return 'av-admin'
  return ['av-blue', 'av-teal', 'av-mint', 'av-purple'][req.name.charCodeAt(0) % 4]
}
function formatDate(d) {
  if (!d) return '—'
  const dt = new Date(d)
  return dt.toLocaleDateString('en-GB', { day: '2-digit', month: '2-digit', year: 'numeric' }) + ' ' +
    dt.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' })
}
function statusClass(s) { return { Open: 'st-open', Pending: 'st-pending', Resolved: 'st-resolved', Closed: 'st-closed' }[s] || '' }
function priorityClass(p) { return { Low: 'pr-low', Medium: 'pr-medium', High: 'pr-high', Critical: 'pr-critical' }[p] || '' }
function exportCSV() {
  const rows = tickets.value.map(t => [t.id, t.subject, t.requester.name, t.status, t.priority, t.requestedOn].join(','))
  const csv = ['ID,Subject,Requester,Status,Priority,RequestedOn', ...rows].join('\n')
  const a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv' })); a.download = 'tickets.csv'; a.click()
}
</script>

<style scoped>
.clear-btn {
  background:none;border:none;cursor:pointer;padding:2px;display:flex;align-items:center;
  color:var(--text3);border-radius:4px;flex-shrink:0;
}
.clear-btn:hover { color:var(--text1); }
.clear-btn svg { width:13px;height:13px;stroke:currentColor; }

.tkt-stats { display:grid; grid-template-columns:repeat(5,1fr); gap:14px; margin-bottom:18px; }
@media(max-width:1200px){ .tkt-stats{grid-template-columns:repeat(3,1fr);} }
@media(max-width:700px){ .tkt-stats{grid-template-columns:repeat(2,1fr);} }

.tkt-stat {
  background:var(--card); border:1px solid var(--border); border-radius:var(--r);
  padding:18px 20px; box-shadow:var(--shadow-sm); display:flex; align-items:center;
  gap:14px; cursor:pointer; transition:all .22s; position:relative; overflow:hidden;
}
.tkt-stat:hover { box-shadow:var(--shadow-md); transform:translateY(-2px); }
.tkt-stat-active { border-width:2px; }
.stat-total.tkt-stat-active { border-color:#134F88; }
.stat-open.tkt-stat-active { border-color:#CF1020; }
.stat-pending.tkt-stat-active { border-color:#D97706; }
.stat-resolved.tkt-stat-active { border-color:#0DB889; }
.stat-closed.tkt-stat-active { border-color:var(--text3); }

.tkt-stat-icon { width:42px;height:42px;border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
.tkt-stat-icon svg { width:20px;height:20px; }
.tkt-stat-val { font-family:var(--font-mono);font-size:26px;font-weight:600;line-height:1;letter-spacing:-.03em; }
.tkt-stat-lbl { font-size:11px;color:var(--text2);margin-top:4px;font-weight:500; }

.stat-total .tkt-stat-icon{background:#EBEEff;} .stat-total .tkt-stat-icon svg{stroke:#134F88;} .stat-total .tkt-stat-val{color:#134F88;}
.stat-closed .tkt-stat-icon{background:#F2F4FB;} .stat-closed .tkt-stat-icon svg{stroke:var(--text2);} .stat-closed .tkt-stat-val{color:var(--text2);}
.stat-open .tkt-stat-icon{background:#FFF0F1;} .stat-open .tkt-stat-icon svg{stroke:#CF1020;} .stat-open .tkt-stat-val{color:#CF1020;}
.stat-pending .tkt-stat-icon{background:#FFF8ED;} .stat-pending .tkt-stat-icon svg{stroke:#D97706;} .stat-pending .tkt-stat-val{color:#D97706;}
.stat-resolved .tkt-stat-icon{background:#EDFAF5;} .stat-resolved .tkt-stat-icon svg{stroke:#0DB889;} .stat-resolved .tkt-stat-val{color:#0DB889;}

.tkt-toolbar { display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;gap:12px;flex-wrap:wrap; }
.tkt-toolbar-left { display:flex;align-items:center;gap:10px;flex-wrap:wrap;flex:1; }
.tkt-toolbar-right { display:flex;align-items:center;gap:8px; }

.tkt-filter-group { display:flex;gap:4px;flex-wrap:wrap; }
.tkt-filter-btn {
  display:flex;align-items:center;gap:5px;padding:6px 12px;border-radius:8px;
  font-size:12px;font-weight:500;color:var(--text2);background:transparent;
  border:1px solid var(--border);cursor:pointer;transition:all .15s;
}
.tkt-filter-btn:hover { background:var(--bg); }
.tkt-filter-btn.active { background:#134F88;color:#fff;border-color:#134F88; }
.filter-count { background:rgba(0,0,0,.08);border-radius:10px;padding:1px 7px;font-size:10px;font-weight:700; }
.tkt-filter-btn.active .filter-count { background:rgba(255,255,255,.2); }
.status-dot-sm { width:7px;height:7px;border-radius:50%;flex-shrink:0; }
.dot-open{background:#CF1020;} .dot-pending{background:#D97706;} .dot-resolved{background:#0DB889;} .dot-closed{background:var(--text3);}

.adv-filters {
  background:var(--bg);border-radius:10px;padding:16px;margin-bottom:16px;
  display:flex;align-items:center;gap:24px;flex-wrap:wrap;border:1px solid var(--border);
}
.af-group { display:flex;flex-direction:column;gap:6px; }
.af-lbl { font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--text3); }
.af-chips { display:flex;gap:4px;flex-wrap:wrap; }
.af-chip {
  padding:4px 11px;border-radius:7px;font-size:12px;font-weight:500;
  background:var(--card);border:1px solid var(--border);color:var(--text2);cursor:pointer;transition:all .12s;
}
.af-chip.active { background:#134F88;color:#fff;border-color:#134F88; }
.af-date-in { padding:5px 10px;border:1px solid var(--border);border-radius:8px;font-size:12px;color:var(--text1);background:var(--card); }
.af-clear { padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;background:#FFF0F1;color:var(--red);border:1px solid #fecdd3;cursor:pointer;margin-left:auto; }

.tkt-table { width:100%;border-collapse:collapse; }
.tkt-table th {
  font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;
  color:var(--text3);padding:0 12px 13px;text-align:left;
  border-bottom:2px solid var(--border);white-space:nowrap;
}
.tkt-table th:first-child { padding-left:0; }
.tkt-table th.sortable { cursor:pointer;user-select:none; }
.tkt-table th.sortable:hover { color:var(--text1); }
.sort-arrow { font-size:11px;opacity:.5;margin-left:3px; }
.tkt-table td { padding:13px 12px;border-bottom:1px solid #F2F4FC;font-size:13px;vertical-align:middle; }
.tkt-table td:first-child { padding-left:0; }
.tkt-row { cursor:pointer;transition:background .12s; }
.tkt-row:hover td { background:#F7F9FF; }
.tkt-row.selected td { background:#EBEEff; }
.tkt-table tr:last-child td { border:none; }

.check-box { width:15px;height:15px;cursor:pointer;accent-color:#134F88; }
.tkt-id { font-family:var(--font-mono);font-weight:700;font-size:13px;color:#134F88; }
.tkt-subject { font-weight:600;color:var(--text1); }
.tkt-tags-mini { display:flex;gap:4px;margin-top:4px;flex-wrap:wrap; }
.tkt-tag-mini { font-size:10px;background:#EBEEff;color:#134F88;border-radius:4px;padding:1px 7px;font-weight:600; }
.tkt-service { font-size:12px;color:var(--text2);background:var(--bg);padding:3px 8px;border-radius:6px; }
.text-muted { color:var(--text3); }

.tkt-requester { display:flex;align-items:center;gap:9px; }
.req-av {
  width:32px;height:32px;border-radius:50%;flex-shrink:0;
  display:flex;align-items:center;justify-content:center;font-weight:700;font-size:11px;color:#fff;
}
.av-blue{background:linear-gradient(135deg,#134F88,#2279C7);}
.av-teal{background:linear-gradient(135deg,#49B8BF,#0980A8);}
.av-mint{background:linear-gradient(135deg,#11E3AB,#0DB889);}
.av-purple{background:linear-gradient(135deg,#7C3AED,#9333EA);}
.av-admin{background:linear-gradient(135deg,#134F88,#1A6BAD);}
.req-name { font-size:13px;font-weight:500;color:var(--text1); }
.req-type { font-size:11px;color:var(--text3); }
.tkt-date { font-family:var(--font-mono);font-size:12px;color:var(--text2); }

.tkt-badges { display:flex;flex-direction:column;gap:4px; }
.status-badge,.priority-badge { display:inline-block;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:700;width:fit-content; }
.st-open{background:#FFF0F1;color:#CF1020;} .st-pending{background:#FFF8ED;color:#D97706;}
.st-resolved{background:#EDFAF5;color:#0DB889;} .st-closed{background:#F2F4FB;color:var(--text2);}
.pr-low{background:#EDFAF5;color:#059669;} .pr-medium{background:#FFF8ED;color:#D97706;}
.pr-high{background:#FFF0F1;color:#CF1020;} .pr-critical{background:#3B0764;color:#F0ABFC;}

.row-actions { display:flex;align-items:center;gap:4px; }
.action-menu-wrap { position:relative; }
.action-menu {
  position:absolute;right:0;top:100%;margin-top:4px;
  background:var(--card);border:1px solid var(--border);border-radius:10px;
  box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:100;min-width:150px;overflow:hidden;
}
.action-menu button {
  display:flex;align-items:center;gap:8px;width:100%;padding:9px 14px;font-size:13px;
  color:var(--text1);background:none;border:none;cursor:pointer;text-align:left;transition:background .12s;
}
.action-menu button:hover { background:var(--bg); }
.action-menu button.danger { color:var(--red); }
.action-menu button.danger:hover { background:#FFF0F1; }
.menu-divider { height:1px;background:var(--border);margin:4px 0; }

.empty-row { text-align:center!important;padding:40px 20px!important; }
.empty-state { display:flex;flex-direction:column;align-items:center;gap:8px;color:var(--text3); }
.empty-state svg { width:48px;height:48px;stroke:var(--text3); }
.empty-state p { font-weight:600;color:var(--text2); }
.empty-state span { font-size:12px; }

.tkt-pagination { display:flex;align-items:center;justify-content:flex-end;margin-top:16px; }
.pg-info { font-size:12px;color:var(--text3); }

.modal-backdrop {
  position:fixed;inset:0;background:rgba(2,29,165,.18);backdrop-filter:blur(4px);
  display:flex;align-items:center;justify-content:center;z-index:1000;
}
.modal-box {
  background:var(--card);border-radius:18px;padding:40px 36px;text-align:center;
  width:100%;max-width:420px;box-shadow:0 24px 64px rgba(2,29,165,.2);
  animation:fadeUp .25s cubic-bezier(.22,1,.36,1);
}
.modal-icon-wrap { display:flex;justify-content:center;margin-bottom:16px; }
.modal-icon { width:60px;height:60px;stroke:#D97706; }
.modal-title { font-family:var(--font-display);font-size:20px;font-weight:700;color:var(--text1);margin-bottom:8px; }
.modal-sub { font-size:13px;color:var(--text2);margin-bottom:28px; }
.modal-actions { display:flex;gap:10px;justify-content:center; }
.btn-delete { padding:10px 24px;border-radius:10px;background:#134F88;color:#fff;font-size:14px;font-weight:700;border:none;cursor:pointer;transition:all .15s; }
.btn-delete:hover { background:#0d3a66;transform:translateY(-1px); }
.btn-cancel { padding:10px 24px;border-radius:10px;background:var(--bg);color:var(--text2);font-size:14px;font-weight:600;border:1px solid var(--border);cursor:pointer; }
</style>
