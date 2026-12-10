<template>
  <div>
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div>
        <div class="ph-title">Vendor List</div>
        <div class="ph-sub">List, view mode, actions, add, edit, and full vendors workflow coverage.</div>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <button class="btn ghost" type="button">Export</button>
        <button class="btn pri" type="button" @click="showForm('new')">New Vendor</button>
      </div>
    </div>

    <div class="card vl-card a2">
      <!-- Toolbar -->
      <div class="vl-toolbar">
        <div class="vl-tool-left">
          <div class="in vl-search-in">
            <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M20 20l-3.2-3.2" stroke-width="2"/></svg>
            <input v-model="q" placeholder="Search by document no, vendor, refer..." />
          </div>
          <select v-model="statusFilter" class="sel2">
            <option value="all">All Status</option>
            <option value="active">Active</option>
            <option value="pending">Pending</option>
            <option value="inactive">Inactive</option>
          </select>
          <select v-model="categoryFilter" class="sel2">
            <option value="all">All Categories</option>
            <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
          </select>
        </div>
        <div class="vl-tool-right">
          <button class="btn ghost" type="button" @click="q='';statusFilter='all';categoryFilter='all'">Reset</button>
          <button class="btn ghost" type="button" :disabled="checkedRows.length===0">Share Selected</button>
        </div>
      </div>

      <!-- Table -->
      <div class="tbl-wrap">
        <table class="vl-table">
          <thead>
            <tr>
              <th class="vl-chk-col"><input type="checkbox" v-model="allChecked" @change="toggleAll" class="vl-checkbox"/></th>
              <th>STATUS</th>
              <th>VENDOR</th>
              <th>CONTACT</th>
              <th>CITY</th>
              <th>CATEGORY</th>
              <th>PAYMENT<br>TERMS</th>
              <th>CREDIT LIMIT</th>
              <th>LAST<br>UPDATE</th>
              <th>ACTIONS</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="filtered.length===0">
              <td colspan="10" class="vl-empty">No vendors found</td>
            </tr>
            <tr v-for="r in filtered" :key="r.id" :class="{checked:checkedRows.includes(r.id)}">
              <td class="vl-chk-col"><input type="checkbox" :value="r.id" v-model="checkedRows" class="vl-checkbox"/></td>
              <td><span class="vl-badge" :class="statusClass(r.status)"><span class="vl-dot"></span>{{ statusLabel(r.status) }}</span></td>
              <td>
                <div class="vl-vend-cell">
                  <div class="vl-vend-avatar">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  </div>
                  <div>
                    <div class="vl-vend-name">{{ r.name }}</div>
                    <div class="vl-vend-id">{{ r.id }}</div>
                  </div>
                </div>
              </td>
              <td>
                <div class="vl-contact-name">{{ r.contact }}</div>
                <div class="vl-contact-email">{{ r.email }}</div>
              </td>
              <td>{{ r.city }}</td>
              <td>{{ r.category }}</td>
              <td>{{ r.paymentTerms }}</td>
              <td class="vl-credit">SAR {{ formatMoney(r.creditLimit) }}</td>
              <td class="vl-date">{{ fmtDate(r.lastUpdate) }}</td>
              <td>
                <div class="vl-actions">
                  <button class="vl-act-btn" title="View" @click="showView(r)">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                  <button class="vl-act-btn" title="Edit" @click="showForm('edit', r)">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                  </button>
                  <button class="vl-act-btn" title="Email">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 7 10-7"/></svg>
                  </button>
                  <button class="vl-act-btn vl-act-danger" title="Delete">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="vl-footer">
        <span>{{ filtered.length }} records shown · responsive procurement grid</span>
        <div class="vl-pagination">
          <button class="btn ghost vl-pg-btn" type="button">Prev</button>
          <button class="btn ghost vl-pg-btn" type="button">Next</button>
        </div>
      </div>
    </div>

    <!-- View Mode Modal -->
    <div v-if="viewVendor" class="vl-overlay" @click.self="viewVendor=null">
      <div class="vl-modal">
        <button class="vl-modal-close" @click="viewVendor=null">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="vl-modal-title">Vendor View Mode</div>
        <div class="vl-modal-sub">Read-only preview for vendor details with quick share action.</div>

        <div class="vvm-header">
          <div>
            <div class="vvm-title">Vendor {{ viewVendor.id }}</div>
            <div class="vvm-subtitle">{{ viewVendor.name }} · {{ viewVendor.email }}</div>
          </div>
          <div style="display:flex;gap:10px;">
            <button class="btn ghost" type="button">Share by Email</button>
            <button class="btn pri" type="button" @click="showForm('edit', viewVendor); viewVendor=null">Edit Record</button>
          </div>
        </div>

        <div class="vvm-grid">
          <div class="vvm-section">
            <div class="vvm-sec-label">VENDOR PROFILE</div>
            <div class="vvm-field-bold">{{ viewVendor.name }}</div>
            <div class="vvm-field">{{ viewVendor.id }}</div>
            <div class="vvm-field">{{ viewVendor.category }}</div>
            <div class="vvm-field">{{ statusLabel(viewVendor.status) }}</div>
          </div>
          <div class="vvm-section">
            <div class="vvm-sec-label">CONTACT</div>
            <div class="vvm-field">{{ viewVendor.contact }}</div>
            <div class="vvm-field">{{ viewVendor.email }}</div>
            <div class="vvm-field">{{ viewVendor.phone }}</div>
            <div class="vvm-field">{{ viewVendor.city }}</div>
          </div>
          <div class="vvm-section">
            <div class="vvm-sec-label">COMMERCIAL TERMS</div>
            <div class="vvm-field">Payment Terms: {{ viewVendor.paymentTerms }}</div>
            <div class="vvm-field">Credit Limit: SAR {{ formatMoney(viewVendor.creditLimit) }}</div>
            <div class="vvm-field">Tax No.: {{ viewVendor.taxNumber }}</div>
          </div>
          <div class="vvm-section">
            <div class="vvm-sec-label">NOTES</div>
            <div class="vvm-field">{{ viewVendor.notes || '—' }}</div>
          </div>
        </div>

        <div class="vvm-table-wrap">
          <table class="vvm-table">
            <thead><tr><th>FIELD</th><th>VALUE</th><th>FIELD</th><th>VALUE</th><th>FIELD</th></tr></thead>
            <tbody>
              <tr>
                <td>Contact Person</td><td>{{ viewVendor.contact }}</td>
                <td>City</td><td>{{ viewVendor.city }}</td>
                <td>{{ viewVendor.category }}</td>
              </tr>
              <tr>
                <td>Tax Number</td><td>{{ viewVendor.taxNumber }}</td>
                <td>Payment Terms</td><td>{{ viewVendor.paymentTerms }}</td>
                <td>SAR {{ formatMoney(viewVendor.creditLimit) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- New/Edit Vendor Modal -->
    <div v-if="formMode" class="vl-overlay" @click.self="formMode=null">
      <div class="vl-modal">
        <button class="vl-modal-close" @click="formMode=null">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="vl-modal-title">{{ formMode === 'new' ? 'New Vendor' : 'Edit Vendor' }}</div>
        <div class="vl-modal-sub">{{ formMode === 'new' ? 'Capture vendor information, items, notes, and share options.' : 'Update vendor information, items, notes, and share options.' }}</div>

        <div class="vf-layout">
          <div class="vf-main">
            <div class="vf-section-box">
              <div class="vf-section-title">Vendor Details</div>
              <div class="vf-grid">
                <div class="vf-field"><label class="vf-label">VENDOR NAME</label><input v-model="form.name" class="vf-input" /></div>
                <div class="vf-field"><label class="vf-label">VENDOR CODE</label><input v-model="form.id" class="vf-input" readonly/></div>
                <div class="vf-field"><label class="vf-label">EMAIL</label><input v-model="form.email" class="vf-input" /></div>
                <div class="vf-field"><label class="vf-label">PHONE</label><input v-model="form.phone" class="vf-input" /></div>
                <div class="vf-field">
                  <label class="vf-label">STATUS</label>
                  <select v-model="form.status" class="vf-select"><option value="active">active</option><option value="pending">pending</option><option value="inactive">inactive</option></select>
                </div>
                <div class="vf-field">
                  <label class="vf-label">CATEGORY</label>
                  <select v-model="form.category" class="vf-select"><option>Industrial</option><option>Packaging</option><option>Electronics</option><option>Logistics</option><option>Other</option></select>
                </div>
                <div class="vf-field"><label class="vf-label">CITY</label><input v-model="form.city" class="vf-input" /></div>
                <div class="vf-field"><label class="vf-label">PAYMENT TERMS</label><input v-model="form.paymentTerms" class="vf-input" /></div>
                <div class="vf-field"><label class="vf-label">CONTACT PERSON</label><input v-model="form.contact" class="vf-input" /></div>
                <div class="vf-field"><label class="vf-label">TAX NUMBER</label><input v-model="form.taxNumber" class="vf-input" /></div>
                <div class="vf-field vf-field-full">
                  <label class="vf-label">CREDIT LIMIT</label>
                  <input v-model.number="form.creditLimit" type="number" class="vf-input" />
                </div>
              </div>
              <div class="vf-field vf-field-full" style="margin-top:12px;">
                <label class="vf-label">ADDRESS / NOTES</label>
                <textarea v-model="form.notes" class="vf-textarea" rows="3"></textarea>
              </div>
            </div>

            <div class="vf-section-box" style="margin-top:16px;">
              <div class="vf-section-title">Vendor Notes</div>
              <div class="vf-label" style="margin-bottom:6px;">OPERATIONAL REMARKS</div>
              <textarea v-model="form.notes" class="vf-textarea" rows="4" placeholder="Compliance, onboarding, commercial terms, banking info..."></textarea>
            </div>
          </div>

          <div class="vf-sidebar">
            <div class="vf-sum-box">
              <div class="vf-sum-title">Summary</div>
              <div class="vf-sum-row"><span class="vf-sum-key">Vendor Code</span><span class="vf-sum-val">{{ form.id }}</span></div>
              <div class="vf-sum-row"><span class="vf-sum-key">Status</span><span class="vf-sum-val">{{ statusLabel(form.status) }}</span></div>
              <div class="vf-sum-row"><span class="vf-sum-key">Category</span><span class="vf-sum-val">{{ form.category }}</span></div>
              <div class="vf-sum-row"><span class="vf-sum-key">Credit Limit</span><span class="vf-sum-val">SAR {{ formatMoney(form.creditLimit || 0) }}</span></div>
              <div class="vf-sum-row"><span class="vf-sum-key">Email</span><span class="vf-sum-val">{{ form.email || '—' }}</span></div>
              <div class="vf-sum-row"><span class="vf-sum-key">Phone</span><span class="vf-sum-val">{{ form.phone || '—' }}</span></div>
            </div>
            <div class="vf-hint-box">
              Every procurement document in this screen can be shared by email. Use the share action from the list or the share button inside view mode.
            </div>
          </div>
        </div>

        <div class="vf-footer">
          <button class="btn ghost" type="button">Share by Email</button>
          <div style="display:flex;gap:8px;">
            <button class="btn ghost" type="button" @click="formMode=null">Close</button>
            <button class="btn ghost" type="button">Save as Draft</button>
            <button class="btn pri" type="button" @click="saveRecord">Save Record</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, reactive } from 'vue'
import { vendorList as all } from '../data/mock'

const q = ref('')
const statusFilter = ref('all')
const categoryFilter = ref('all')
const checkedRows = ref([])
const allChecked = ref(false)
const viewVendor = ref(null)
const formMode = ref(null)

const form = reactive({ id: '', name: '', email: '', phone: '', status: 'active', category: 'Industrial', city: '', paymentTerms: 'Net 30', contact: '', taxNumber: '', creditLimit: 0, notes: '' })

const categories = computed(() => [...new Set(all.map(r => r.category))])

const filtered = computed(() => {
  const s = q.value.trim().toLowerCase()
  return all.filter(r => {
    const match = !s || (r.name + ' ' + r.id + ' ' + r.contact + ' ' + r.email).toLowerCase().includes(s)
    const st = statusFilter.value === 'all' || r.status === statusFilter.value
    const cat = categoryFilter.value === 'all' || r.category === categoryFilter.value
    return match && st && cat
  })
})

function toggleAll() { checkedRows.value = allChecked.value ? filtered.value.map(r => r.id) : [] }

function showView(r) { viewVendor.value = r }
function showForm(mode, r) {
  formMode.value = mode
  if (mode === 'edit' && r) {
    Object.assign(form, { ...r })
  } else {
    Object.assign(form, { id: 'VND-' + (1035 + all.length), name: '', email: '', phone: '', status: 'active', category: 'Industrial', city: '', paymentTerms: 'Net 30', contact: '', taxNumber: '', creditLimit: 0, notes: '' })
  }
}
function saveRecord() { formMode.value = null }

function statusLabel(s) { return { active: 'Active', pending: 'Pending', inactive: 'Inactive' }[s] || s }
function statusClass(s) { return { active: 'vs-active', pending: 'vs-pending', inactive: 'vs-inactive' }[s] || 'vs-pending' }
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
.vl-card { padding: 0; overflow: hidden; }

.vl-toolbar {
  display: flex; align-items: center; justify-content: space-between;
  gap: 10px; flex-wrap: wrap; padding: 16px 20px; border-bottom: 1px solid var(--border);
}
.vl-tool-left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.vl-tool-right { display: flex; align-items: center; gap: 8px; }
.vl-search-in { width: 280px; background: var(--bg); border-radius: 12px; height: 38px; }

.vl-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.vl-table thead tr { border-bottom: 1px solid var(--border); }
.vl-table th { font-size: 10.5px; font-weight: 700; color: var(--text3); padding: 10px 14px; text-align: left; white-space: nowrap; letter-spacing: .03em; }
.vl-table td { padding: 12px 14px; border-bottom: 1px solid #F2F4FC; vertical-align: middle; }
.vl-table tr:last-child td { border-bottom: none; }
.vl-table tr.checked td { background: #F5F7FF; }
.vl-table tbody tr:hover td { background: #F9FAFF; }

.vl-chk-col { width: 40px; }
.vl-checkbox { width: 15px; height: 15px; cursor: pointer; accent-color: #134F88; }

.vl-badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.vl-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.vs-active .vl-dot { background: #0AA96A; } .vs-active { background: #E0FFF5; color: #0AA96A; }
.vs-pending .vl-dot { background: #9BA5BC; } .vs-pending { background: #F2F4FB; color: var(--text2); }
.vs-inactive .vl-dot { background: var(--red); } .vs-inactive { background: #FFF0F1; color: var(--red); }

.vl-vend-cell { display: flex; align-items: center; gap: 10px; }
.vl-vend-avatar { width: 32px; height: 32px; border-radius: 50%; background: #E5EDFF; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.vl-vend-avatar svg { width: 16px; height: 16px; stroke: #134F88; }
.vl-vend-name { font-weight: 700; color: var(--text1); font-size: 13px; }
.vl-vend-id { font-size: 11.5px; color: var(--text3); margin-top: 1px; }
.vl-contact-name { font-size: 13px; color: var(--text1); }
.vl-contact-email { font-size: 11.5px; color: var(--text3); margin-top: 1px; }
.vl-credit { font-family: var(--font-mono); font-weight: 700; font-size: 12.5px; }
.vl-date { font-size: 12.5px; color: var(--text2); white-space: pre-line; }

.vl-actions { display: flex; align-items: center; gap: 3px; }
.vl-act-btn { width: 30px; height: 30px; border-radius: 7px; background: none; border: 1px solid var(--border); cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--text2); transition: all .12s; }
.vl-act-btn svg { width: 13px; height: 13px; stroke: currentColor; }
.vl-act-btn:hover { background: var(--bg); color: #134F88; }
.vl-act-danger:hover { color: var(--red); border-color: rgba(207,16,32,.3); }

.vl-empty { text-align: center; padding: 40px; color: var(--text3); font-size: 13px; }
.vl-footer { display: flex; align-items: center; justify-content: space-between; padding: 12px 20px; font-size: 12px; color: var(--text3); border-top: 1px solid var(--border); }
.vl-pagination { display: flex; gap: 6px; }
.vl-pg-btn { height: 32px; padding: 0 14px; font-size: 12px; }

/* Modal / Overlay */
.vl-overlay { position: fixed; inset: 0; background: rgba(10,20,50,.35); z-index: 200; display: flex; align-items: flex-start; justify-content: center; padding: 40px 20px; overflow-y: auto; }
.vl-modal { background: var(--card); border-radius: 18px; width: 100%; max-width: 900px; padding: 28px; position: relative; box-shadow: 0 20px 60px rgba(10,20,80,.18); }
.vl-modal-close { position: absolute; top: 20px; right: 20px; background: none; border: none; cursor: pointer; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; color: var(--text3); border-radius: 6px; }
.vl-modal-close:hover { background: var(--bg); }
.vl-modal-close svg { width: 16px; height: 16px; stroke: currentColor; }
.vl-modal-title { font-family: var(--font-display); font-size: 20px; font-weight: 700; color: var(--text1); }
.vl-modal-sub { font-size: 12px; color: var(--text3); margin-top: 3px; margin-bottom: 22px; }

/* View Mode */
.vvm-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
.vvm-title { font-family: var(--font-display); font-size: 18px; font-weight: 700; color: var(--text1); }
.vvm-subtitle { font-size: 13px; color: var(--text3); margin-top: 3px; }
.vvm-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px; }
.vvm-section { background: var(--bg); border-radius: 12px; padding: 16px; border: 1px solid var(--border); }
.vvm-sec-label { font-size: 10.5px; font-weight: 700; color: var(--text3); letter-spacing: .05em; margin-bottom: 10px; }
.vvm-field-bold { font-weight: 700; font-size: 14px; color: var(--text1); margin-bottom: 4px; }
.vvm-field { font-size: 13px; color: var(--text2); margin-bottom: 4px; }
.vvm-table-wrap { border-radius: 10px; overflow: hidden; border: 1px solid var(--border); }
.vvm-table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
.vvm-table th { background: var(--bg); padding: 8px 14px; text-align: left; font-size: 10.5px; font-weight: 700; color: var(--text3); letter-spacing: .04em; }
.vvm-table td { padding: 10px 14px; border-top: 1px solid var(--border); color: var(--text2); }

/* Form */
.vf-layout { display: flex; gap: 20px; margin-bottom: 20px; }
.vf-main { flex: 1; min-width: 0; }
.vf-sidebar { width: 240px; flex-shrink: 0; }
.vf-section-box { background: var(--bg); border: 1px solid var(--border); border-radius: 14px; padding: 18px; }
.vf-section-title { font-family: var(--font-display); font-size: 14px; font-weight: 700; color: var(--text1); margin-bottom: 14px; }
.vf-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.vf-field { display: flex; flex-direction: column; gap: 5px; }
.vf-field-full { grid-column: 1 / -1; }
.vf-label { font-size: 10.5px; font-weight: 700; color: var(--text3); letter-spacing: .05em; }
.vf-input, .vf-select {
  height: 36px; padding: 0 12px; border-radius: 9px;
  border: 1px solid var(--border); background: var(--card);
  font-family: var(--font-body); font-size: 13px; color: var(--text1); outline: none;
}
.vf-input:focus, .vf-select:focus { border-color: rgba(19,79,136,.45); box-shadow: 0 0 0 4px rgba(19,79,136,.1); }
.vf-textarea { width: 100%; border-radius: 9px; border: 1px solid var(--border); background: var(--card); padding: 10px 12px; font-family: var(--font-body); font-size: 13px; color: var(--text1); resize: vertical; outline: none; box-sizing: border-box; }
.vf-textarea:focus { border-color: rgba(19,79,136,.45); box-shadow: 0 0 0 4px rgba(19,79,136,.1); }
.vf-sum-box { background: var(--bg); border: 1px solid var(--border); border-radius: 14px; padding: 16px; margin-bottom: 12px; }
.vf-sum-title { font-family: var(--font-display); font-size: 14px; font-weight: 700; color: var(--text1); margin-bottom: 12px; }
.vf-sum-row { display: flex; justify-content: space-between; gap: 8px; margin-bottom: 8px; font-size: 12.5px; }
.vf-sum-key { color: var(--text3); }
.vf-sum-val { font-weight: 700; color: var(--text1); text-align: right; }
.vf-hint-box { background: #EEF4FF; border-radius: 12px; padding: 14px; font-size: 12px; color: #134F88; line-height: 1.5; }
.vf-footer { display: flex; align-items: center; justify-content: space-between; padding-top: 16px; border-top: 1px solid var(--border); }
</style>
