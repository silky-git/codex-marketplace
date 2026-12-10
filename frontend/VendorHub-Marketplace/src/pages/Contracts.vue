<template>
  <div>
    <div class="grad-bar a1"></div>

    <!-- ── Filter bar ── -->
    <div class="ct-topbar a1">
      <div class="ct-topbar-left">
        <div class="ct-filter-group">
          <span class="ct-filter-label">Date</span>
          <input type="date" class="ct-date-input" v-model="dateFrom" />
          <span class="ct-filter-label">To End Date</span>
          <input type="date" class="ct-date-input" v-model="dateTo" />
        </div>
        <div class="ct-filter-group">
          <span class="ct-filter-label">Tenant</span>
          <select class="sel" v-model="tenantFilter" style="height:32px;font-size:12px;">
            <option value="all">All</option>
            <option v-for="c in allContracts" :key="c.id" :value="c.tenantName">{{ c.tenantName }}</option>
          </select>
        </div>
        <div class="ct-filter-group">
          <span class="ct-filter-label">Contract Type</span>
          <select class="sel" v-model="typeFilter" style="height:32px;font-size:12px;">
            <option value="all">All</option>
            <option v-for="t in CONTRACT_TYPES" :key="t" :value="t">{{ t }}</option>
          </select>
        </div>
        <div class="ct-search">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.2-3.2"/></svg>
          <input v-model="searchQ" placeholder="Start typing to search" />
        </div>
      </div>
    </div>

    <!-- ── Toolbar ── -->
    <div class="ct-toolbar a2">
      <div style="display:flex;gap:8px;">
        <button class="btn pri" @click="$router.push('/contracts/new')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
          Create Contract
        </button>
        <button class="btn ghost" @click="exportCSV">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="8 17 12 21 16 17"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.88 18.09A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.29"/></svg>
          Export
        </button>
      </div>
    </div>

    <!-- ── Table ── -->
    <div class="card a3">
      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th style="width:36px;"><input type="checkbox" v-model="allChecked" @change="toggleAll" /></th>
              <th class="ct-th-sort" @click="sort('id')">Id <span class="ct-sort-arr">{{ sortKey==='id'?(sortDir>0?'↑':'↓'):'↕' }}</span></th>
              <th class="ct-th-sort" @click="sort('subject')">Subject <span class="ct-sort-arr">{{ sortKey==='subject'?(sortDir>0?'↑':'↓'):'↕' }}</span></th>
              <th class="ct-th-sort" @click="sort('tenantName')">Tenant <span class="ct-sort-arr">{{ sortKey==='tenantName'?(sortDir>0?'↑':'↓'):'↕' }}</span></th>
              <th class="ct-th-sort" @click="sort('contractValue')">Amount <span class="ct-sort-arr">{{ sortKey==='contractValue'?(sortDir>0?'↑':'↓'):'↕' }}</span></th>
              <th class="ct-th-sort" @click="sort('startDate')">Start Date <span class="ct-sort-arr">{{ sortKey==='startDate'?(sortDir>0?'↑':'↓'):'↕' }}</span></th>
              <th class="ct-th-sort" @click="sort('endDate')">End Date <span class="ct-sort-arr">{{ sortKey==='endDate'?(sortDir>0?'↑':'↓'):'↕' }}</span></th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="c in paginatedContracts" :key="c.id" class="ct-row" @click="$router.push('/contracts/'+c.id)">
              <td @click.stop><input type="checkbox" :value="c.id" v-model="checked" /></td>
              <td class="ct-id">{{ c.id }}</td>
              <td class="ct-subject">{{ c.subject }}</td>
              <td>
                <div class="ct-tenant-cell">
                  <div class="ct-tenant-avatar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--text3)" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  </div>
                  <div>
                    <div class="ct-tenant-name">{{ c.tenantName }}</div>
                    <div class="ct-tenant-company">{{ c.tenantCompany }}</div>
                  </div>
                </div>
              </td>
              <td class="ct-amount">SAR{{ Number(c.contractValue).toLocaleString() }}.00</td>
              <td class="ct-date">{{ c.startDate }}</td>
              <td class="ct-date">{{ c.endDate }}</td>
              <td @click.stop>
                <div style="position:relative;">
                  <button class="ct-dots-btn" @click="toggleMenu(c.id)">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1" fill="currentColor"/><circle cx="12" cy="12" r="1" fill="currentColor"/><circle cx="19" cy="12" r="1" fill="currentColor"/></svg>
                  </button>
                  <div v-if="menuId === c.id" class="ct-menu" v-click-outside="closeMenu">
                    <button @click="$router.push('/contracts/'+c.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>View
                    </button>
                    <button @click="copyLink(c.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>Public Link
                    </button>
                    <button @click="copyContract(c.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>Copy Contract
                    </button>
                    <button @click="$router.push('/contracts/'+c.id+'/edit')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit
                    </button>
                    <button class="danger" @click="deleteContract(c.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/></svg>Delete
                    </button>
                    <button @click="download(c.id)">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="8 17 12 21 16 17"/><line x1="12" y1="3" x2="12" y2="21"/></svg>Download
                    </button>
                  </div>
                </div>
              </td>
            </tr>
            <tr v-if="filteredContracts.length === 0">
              <td colspan="8" class="ct-empty">No contracts found</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Footer -->
      <div class="ct-footer">
        <span class="ct-info">Showing {{ filteredContracts.length === 0 ? 0 : pageStart + 1 }} to {{ Math.min(pageStart + pageSize, filteredContracts.length) }} of {{ filteredContracts.length }} entries</span>
        <div class="ct-show-wrap">
          <span class="ct-info">Show</span>
          <select class="ct-show-sel" v-model.number="pageSize"><option :value="5">5</option><option :value="10">10</option><option :value="25">25</option></select>
          <span class="ct-info">entries</span>
        </div>
        <div class="ct-pag">
          <button class="ct-pag-btn" :disabled="page===1" @click="page=1">First</button>
          <button class="ct-pag-btn" :disabled="page===1" @click="page--">Previous</button>
          <button v-for="p in visiblePages" :key="p" class="ct-pag-btn" :class="{active:p===page}" @click="page=p">{{ p }}</button>
          <button class="ct-pag-btn" :disabled="page===totalPages" @click="page++">Next</button>
          <button class="ct-pag-btn" :disabled="page===totalPages" @click="page=totalPages">Last</button>
        </div>
      </div>
    </div>

    <!-- Delete confirm -->
    <div v-if="deleteTarget" class="ct-overlay" @click.self="deleteTarget=null">
      <div class="ct-modal">
        <div class="ct-modal-title">Delete Contract</div>
        <div class="ct-modal-body">Are you sure? This cannot be undone.</div>
        <div class="ct-modal-actions">
          <button class="btn ghost" @click="deleteTarget=null">Cancel</button>
          <button class="btn danger" @click="confirmDelete">Delete</button>
        </div>
      </div>
    </div>

    <transition name="ct-toast-anim">
      <div v-if="toast" class="ct-toast">{{ toast }}</div>
    </transition>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { contractsStore } from '../store/contracts'
import { CONTRACT_TYPES } from '../data/contractsMock'

const router = useRouter()
const searchQ = ref(''), dateFrom = ref(''), dateTo = ref('')
const tenantFilter = ref('all'), typeFilter = ref('all')
const sortKey = ref('id'), sortDir = ref(-1)
const page = ref(1), pageSize = ref(10)
const checked = ref([]), allChecked = ref(false)
const menuId = ref(null), deleteTarget = ref(null), toast = ref('')

const allContracts = computed(() => contractsStore.items)

const filteredContracts = computed(() => {
  let list = contractsStore.items.filter(c => {
    if (searchQ.value) {
      const q = searchQ.value.toLowerCase()
      if (!c.subject?.toLowerCase().includes(q) && !c.tenantName?.toLowerCase().includes(q) && !String(c.id).includes(q)) return false
    }
    if (tenantFilter.value !== 'all' && c.tenantName !== tenantFilter.value) return false
    if (typeFilter.value !== 'all' && c.contractType !== typeFilter.value) return false
    return true
  })
  return [...list].sort((a, b) => {
    let av = a[sortKey.value] ?? '', bv = b[sortKey.value] ?? ''
    if (typeof av === 'string') av = av.toLowerCase()
    if (typeof bv === 'string') bv = bv.toLowerCase()
    return av < bv ? -sortDir.value : av > bv ? sortDir.value : 0
  })
})

const totalPages = computed(() => Math.max(1, Math.ceil(filteredContracts.value.length / pageSize.value)))
const pageStart = computed(() => (page.value - 1) * pageSize.value)
const paginatedContracts = computed(() => filteredContracts.value.slice(pageStart.value, pageStart.value + pageSize.value))
const visiblePages = computed(() => {
  const t = totalPages.value
  if (t <= 7) return Array.from({length: t}, (_, i) => i + 1)
  const s = new Set([1, t, page.value])
  for (let i = Math.max(1, page.value-1); i <= Math.min(t, page.value+1); i++) s.add(i)
  return [...s].sort((a,b) => a-b)
})

function sort(k) { sortKey.value === k ? sortDir.value *= -1 : (sortKey.value = k, sortDir.value = 1) }
function toggleAll() { checked.value = allChecked.value ? paginatedContracts.value.map(c => c.id) : [] }
function toggleMenu(id) { menuId.value = menuId.value === id ? null : id }
function closeMenu() { menuId.value = null }
function copyLink(id) { navigator.clipboard?.writeText(window.location.origin+'/contracts/'+id); showToast('Link copied!'); closeMenu() }
function copyContract(id) { const c = contractsStore.getById(id); contractsStore.add({...c}); showToast('Contract copied!'); closeMenu() }
function download(id) { showToast('Downloading PDF…'); closeMenu() }
function deleteContract(id) { deleteTarget.value = id; closeMenu() }
function confirmDelete() { contractsStore.remove(deleteTarget.value); deleteTarget.value = null }
function exportCSV() { showToast('Exported to CSV') }
function showToast(msg) { toast.value = msg; setTimeout(() => toast.value = '', 2500) }

const vClickOutside = {
  mounted(el, b) { el.__co = e => { if (!el.contains(e.target)) b.value(e) }; document.addEventListener('click', el.__co) },
  unmounted(el) { document.removeEventListener('click', el.__co) },
}
</script>

<style scoped>
.ct-topbar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:12px;}
.ct-topbar-left{display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
.ct-filter-group{display:flex;align-items:center;gap:6px;}
.ct-filter-label{font-size:12px;color:var(--text3);font-weight:600;white-space:nowrap;}
.ct-date-input{height:32px;border-radius:8px;border:1px solid var(--border);background:#fff;padding:0 8px;font-size:12px;color:var(--text2);outline:none;font-family:var(--font-body);}
.ct-search{display:flex;align-items:center;gap:7px;background:#fff;border:1px solid var(--border);border-radius:8px;padding:0 10px;height:32px;min-width:220px;}
.ct-search svg{width:13px;height:13px;stroke:var(--text3);flex-shrink:0;}
.ct-search input{border:none;outline:none;font-family:var(--font-body);font-size:13px;color:var(--text1);background:transparent;flex:1;}
.ct-toolbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;}
th{font-size:11px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--text3);padding:12px 14px;text-align:start;border-bottom:2px solid var(--border);white-space:nowrap;background:#F7F9FC;}
td{padding:13px 14px;border-bottom:1px solid #F2F4FB;vertical-align:middle;}
.ct-row{cursor:pointer;transition:background .15s;}
.ct-row:hover td{background:#FAFBFF;}
.ct-th-sort{cursor:pointer;user-select:none;}
.ct-th-sort:hover{color:var(--blue-mid);}
.ct-sort-arr{font-size:10px;margin-left:3px;opacity:.6;}
.ct-id{font-family:var(--font-mono);font-size:13px;color:var(--text2);}
.ct-subject{font-weight:600;font-size:13px;color:var(--text1);}
.ct-tenant-cell{display:flex;align-items:center;gap:10px;}
.ct-tenant-avatar{width:34px;height:34px;border-radius:50%;background:#F2F4FB;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.ct-tenant-avatar svg{width:18px;height:18px;}
.ct-tenant-name{font-weight:600;font-size:13px;color:var(--text1);}
.ct-tenant-company{font-size:11.5px;color:#134F88;margin-top:1px;}
.ct-amount{font-family:var(--font-mono);font-weight:700;font-size:13px;color:var(--text1);}
.ct-date{font-size:12.5px;color:var(--text2);}
.ct-empty{text-align:center;padding:40px;color:var(--text3);font-size:13.5px;}
.ct-dots-btn{width:32px;height:32px;border-radius:8px;border:1px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .15s;}
.ct-dots-btn:hover{background:#F2F4FB;}
.ct-dots-btn svg{width:16px;height:16px;stroke:var(--text2);}
.ct-menu{position:absolute;right:0;top:36px;background:#fff;border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 28px rgba(0,0,0,.13);z-index:200;min-width:170px;padding:6px;}
.ct-menu button{display:flex;align-items:center;gap:8px;width:100%;padding:8px 12px;border:none;background:transparent;font-size:13px;color:var(--text1);cursor:pointer;border-radius:8px;text-align:start;font-family:var(--font-body);transition:background .15s;}
.ct-menu button:hover{background:#F2F4FB;}
.ct-menu button.danger{color:var(--red);}
.ct-menu button.danger:hover{background:#FEE8EA;}
.ct-menu button svg{width:13px;height:13px;stroke:currentColor;flex-shrink:0;}
.ct-footer{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding-top:14px;border-top:1px solid var(--border);margin-top:4px;}
.ct-info{font-size:12.5px;color:var(--text3);}
.ct-show-wrap{display:flex;align-items:center;gap:6px;}
.ct-show-sel{height:30px;border-radius:7px;border:1px solid var(--border);background:#fff;padding:0 6px;font-size:12px;font-family:var(--font-body);outline:none;cursor:pointer;}
.ct-pag{display:flex;gap:4px;}
.ct-pag-btn{height:32px;min-width:32px;padding:0 10px;border-radius:8px;border:1px solid var(--border);background:#fff;font-size:12px;font-weight:500;color:var(--text2);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .15s;font-family:var(--font-body);}
.ct-pag-btn:hover:not(:disabled){background:var(--blue-light);color:var(--blue-mid);}
.ct-pag-btn.active{background:var(--blue-mid);color:#fff;border-color:var(--blue-mid);font-weight:700;}
.ct-pag-btn:disabled{opacity:.4;cursor:not-allowed;}
.ct-overlay{position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:500;display:flex;align-items:center;justify-content:center;}
.ct-modal{background:#fff;border-radius:16px;padding:28px;width:380px;box-shadow:0 20px 60px rgba(0,0,0,.18);}
.ct-modal-title{font-family:var(--font-display);font-size:16px;font-weight:700;color:var(--text1);margin-bottom:8px;}
.ct-modal-body{font-size:13.5px;color:var(--text2);margin-bottom:20px;line-height:1.6;}
.ct-modal-actions{display:flex;justify-content:flex-end;gap:8px;}
.ct-toast{position:fixed;bottom:28px;right:28px;background:#fff;border:1px solid var(--border);border-radius:12px;padding:13px 20px;font-size:13px;font-weight:600;color:var(--text1);box-shadow:0 8px 24px rgba(0,0,0,.12);z-index:999;}
.ct-toast-anim-enter-active,.ct-toast-anim-leave-active{transition:all .3s cubic-bezier(.22,1,.36,1);}
.ct-toast-anim-enter-from,.ct-toast-anim-leave-to{opacity:0;transform:translateY(12px);}
</style>
