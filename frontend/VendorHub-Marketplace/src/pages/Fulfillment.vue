<template>
  <div>
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div>
        <div class="ph-title">{{ tr('fulfillment') }}</div>
        <div class="ph-sub">{{ tr('fulfillmentSub') }}</div>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <button class="btn ghost" type="button">{{ tr('export') }}</button>
        <button class="btn pri" type="button">{{ tr('new') }}</button>
      </div>
    </div>

    <div class="card a2">
      <div class="toolbar">
        <div class="tool-left">
          <div class="in">
            <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M20 20l-3.2-3.2" stroke-width="2"/></svg>
            <input v-model="q" :placeholder="tr('searchRecords')" />
          </div>
          <select v-model="statusFilter" class="sel2" aria-label="Status">
            <option value="all">{{ tr('all') }}</option>
            <option value="picking">{{ tr('picking') }}</option>
            <option value="ready_picking">{{ tr('readyPicking') || 'Ready Picking' }}</option>
            <option value="packed">{{ tr('packed') }}</option>
            <option value="ready_shipping">{{ tr('readyShipping') || 'Ready Shipping' }}</option>
            <option value="fulfilled">{{ tr('fulfilled') }}</option>
            <option value="shipped">{{ tr('shipped') }}</option>
          </select>
        </div>
        <div class="tool-right">
          <span class="chip"><span class="dot" aria-hidden="true"></span>{{ filtered.length }} {{ tr('itemsLabel') }}</span>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="empty-state">
        <p>{{ tr('loading') || 'Loading…' }}</p>
      </div>

      <div v-else class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th>{{ tr('reference') }}</th>
              <th>{{ tr('type') }}</th>
              <th>{{ tr('doc') }}</th>
              <th>{{ tr('warehouse') }}</th>
              <th>{{ tr('date') }}</th>
              <th>{{ tr('status') }}</th>
              <th>{{ tr('actions') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="!filtered.length">
              <td colspan="7" style="text-align:center;padding:40px 16px;color:var(--text3);">
                {{ q || statusFilter !== 'all' ? 'No fulfillments match your filter.' : 'No fulfillments yet.' }}
              </td>
            </tr>
            <tr v-for="r in filtered" v-else :key="r.id">
              <td style="font-family:var(--font-mono);font-weight:800;">{{ r.name || '—' }}</td>
              <td>{{ docType(r) }}</td>
              <td style="font-family:var(--font-mono);">{{ r.document?.document_number || '—' }}</td>
              <td>{{ r.warehouse?.name || '—' }}</td>
              <td style="font-family:var(--font-mono);color:var(--text2);">{{ fmtDate(r.created_at) }}</td>
              <td><span class="tg" :class="statusCls(r.status)">{{ statusLabel(r.status) }}</span></td>
              <td>
                <div class="row-actions">
                  <RouterLink :to="'/fulfillment/' + r.id" class="icon-btn" :aria-label="tr('view')">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </RouterLink>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import { t } from '../i18n'
import { lang } from '../store/lang'
import { fulfillment as mockData } from '../data/mock'

function tr(k){ return t(lang.value, k) }

const q = ref('')
const statusFilter = ref('all')
const loading = ref(false)
const fulfillments = ref([])

onMounted(() => {
  // Use mock data; replace with API call when backend is connected
  fulfillments.value = mockData
})

const filtered = computed(() => {
  const s = q.value.trim().toLowerCase()
  return fulfillments.value.filter(r => {
    const searchStr = [r.name, r.document?.document_number, r.document?.type, r.warehouse?.name, r.status]
      .filter(Boolean).join(' ').toLowerCase()
    const match = !s || searchStr.includes(s)
    const st = statusFilter.value === 'all' || (r.status || '').toLowerCase() === statusFilter.value
    return match && st
  })
})

function docType(r) {
  if (!r.document) return '—'
  const map = { 'sales-order': 'Sales Order', 'purchase-order': 'Purchase Order', 'transfer-order': 'Transfer Order' }
  return map[r.document.type] || r.document.type || '—'
}

function statusLabel(s) {
  const map = {
    picking: 'Picking', ready_picking: 'Ready Picking', packed: 'Packed',
    ready_packing: 'Ready Packing', ready_shipping: 'Ready Shipping',
    shipped: 'Shipped', fulfilled: 'Fulfilled', receiving: 'Receiving'
  }
  return map[(s || '').toLowerCase()] || s || '—'
}

function statusCls(s) {
  const map = {
    picking: 'st-picking', ready_picking: 'st-ready-pick', packed: 'st-packed',
    ready_shipping: 'st-ready-ship', shipped: 'st-shipped', fulfilled: 'st-fulfilled',
    receiving: 'st-receiving', ready_packing: 'st-ready-pack'
  }
  return map[(s || '').toLowerCase()] || 'neu'
}

function fmtDate(d) {
  if (!d) return '—'
  try {
    return new Date(d).toLocaleDateString('en-GB', { year: 'numeric', month: 'short', day: 'numeric' })
  } catch { return d }
}
</script>

<style scoped>
.tg { display:inline-flex;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;white-space:nowrap; }
.neu { background:var(--bg);color:var(--text2); }
.st-picking { background:#eef2ff;color:#4f46e5; }
.st-ready-pick { background:#e0e7ff;color:#3730a3; }
.st-packed { background:#ecfdf5;color:#059669; }
.st-ready-pack { background:#d1fae5;color:#047857; }
.st-ready-ship { background:#dbeafe;color:#1d4ed8; }
.st-shipped { background:#eff6ff;color:#1d4ed8; }
.st-fulfilled { background:#ecfdf5;color:#0d9488; }
.st-receiving { background:#fff7ed;color:#c2410c; }
.empty-state { text-align:center;padding:40px 20px;color:var(--text3);font-size:13px; }
</style>
