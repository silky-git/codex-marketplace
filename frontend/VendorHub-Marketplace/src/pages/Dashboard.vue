<template>
  <div>
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div>
        <div class="ph-title">{{ tr('dashboardTitle') }}</div>
        <div class="ph-sub">{{ tr('dashboardSub') }}</div>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <button class="btn ghost" type="button" @click="exportSnapshot">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          {{ tr('export') }}
        </button>
        <button class="btn pri" type="button" @click="$router.push('/purchase-orders')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
          {{ tr('new') }} {{ tr('purchaseOrders') }}
        </button>
      </div>
    </div>

    <div class="kpi4 a2">
      <div class="kpi">
        <div class="kpi-top">
          <div class="kpi-ic b">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M3 7h18"/><path d="M6 7v14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7"/><path d="M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>
          </div>
          <div class="badge up">+3</div>
        </div>
        <div class="kpi-lbl">{{ tr('purchaseOrders') }}</div>
        <div class="kpi-v">{{ purchaseOrders.length }}</div>
        <canvas ref="k1" height="36" style="margin-top:12px;"></canvas>
        <div class="kpi-sub">{{ tr('openPosToReceive') }}</div>
      </div>

      <div class="kpi">
        <div class="kpi-top">
          <div class="kpi-ic t">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M20 7H4"/><path d="M20 11H4"/><path d="M20 15H4"/><path d="M7 3v18"/></svg>
          </div>
          <div class="badge dn">Due</div>
        </div>
        <div class="kpi-lbl">{{ tr('invoices') }}</div>
        <div class="kpi-v">{{ invoiceKpi }}</div>
        <canvas ref="k2" height="36" style="margin-top:12px;"></canvas>
        <div class="kpi-sub">{{ tr('pendingOverdue') }}</div>
      </div>

      <div class="kpi">
        <div class="kpi-top">
          <div class="kpi-ic m">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M21 8v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8"/><path d="M7 3h10a2 2 0 0 1 2 2v3H5V5a2 2 0 0 1 2-2z"/><path d="M8 13h8"/></svg>
          </div>
          <div class="badge neu">{{ tr('open') }}</div>
        </div>
        <div class="kpi-lbl">{{ tr('salesOrders') }}</div>
        <div class="kpi-v">{{ openSalesOrders }}</div>
        <canvas ref="k3" height="36" style="margin-top:12px;"></canvas>
        <div class="kpi-sub">{{ tr('readyToFulfill') }}</div>
      </div>

      <div class="kpi">
        <div class="kpi-top">
          <div class="kpi-ic r">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/><path d="M8 8h8"/><path d="M8 12h6"/></svg>
          </div>
          <div class="badge neu">{{ tr('live') }}</div>
        </div>
        <div class="kpi-lbl">{{ tr('tickets') }}</div>
        <div class="kpi-v">{{ openTickets }}</div>
        <canvas ref="k4" height="36" style="margin-top:12px;"></canvas>
        <div class="kpi-sub">{{ tr('openSupportTickets') }}</div>
      </div>
    </div>

    <div class="g2 a3">
      <div class="card">
        <div class="card-hd">
          <div>
            <div class="card-t">{{ tr('focusNow') }}</div>
            <div class="card-s">{{ tr('exceptionFirstQueue') }}</div>
          </div>
          <button class="btn ghost" type="button" @click="$router.push('/tickets')">{{ tr('view') }}</button>
        </div>

        <div style="display:flex;flex-direction:column;gap:10px;">
          <div class="loc-row" style="border:none;padding:10px 0;">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--red-bg);display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">⚠️</div>
            <div style="flex:1;">
              <div class="loc-name">Overdue invoice INV-009222</div>
              <div class="loc-orders">Basamh Trading · SR 7,850</div>
            </div>
            <span class="tg dn">{{ tr('overdue') }}</span>
          </div>

          <div class="loc-row" style="border:none;padding:10px 0;">
            <div style="width:36px;height:36px;border-radius:10px;background:#E3FDF5;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">📦</div>
            <div style="flex:1;">
              <div class="loc-name">Fulfillment FUL-00188 waiting on pick</div>
              <div class="loc-orders">Main Warehouse · SO-004812</div>
            </div>
            <span class="tg neu">Picking</span>
          </div>

          <div class="loc-row" style="border:none;padding:10px 0;">
            <div style="width:36px;height:36px;border-radius:10px;background:#EEF1F8;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">🧾</div>
            <div style="flex:1;">
              <div class="loc-name">Quotation Q-000129 pending approval</div>
              <div class="loc-orders">Basamh Trading · SR 7,850</div>
            </div>
            <span class="tg neu">Draft</span>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-hd">
          <div>
            <div class="card-t">{{ tr('recentActivity') }}</div>
            <div class="card-s">{{ tr('documentsAcrossModules') }}</div>
          </div>
          <button class="btn ghost" type="button" @click="$router.push('/invoices')">{{ tr('view') }}</button>
        </div>

        <div class="tbl-wrap">
          <table>
            <thead>
              <tr>
                <th>{{ tr('doc') }}</th>
                <th>{{ tr('party') }}</th>
                <th>{{ tr('date') }}</th>
                <th>{{ tr('amount') }}</th>
                <th>{{ tr('status') }}</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="r in activity" :key="r.doc">
                <td style="font-family:var(--font-mono);color:var(--text1);font-weight:700;">{{ r.doc }}</td>
                <td>{{ r.party }}</td>
                <td style="font-family:var(--font-mono);color:var(--text2);">{{ r.date }}</td>
                <td style="font-family:var(--font-mono);font-weight:700;">SR {{ formatMoney(r.amount) }}</td>
                <td>
                  <span class="tg" :class="statusClass(r.status)">{{ r.statusLabel }}</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { t } from '../i18n'
import { lang } from '../store/lang'
import { drawSparkline } from '../utils/charts'
import { invoices, purchaseOrders, salesOrders, tickets } from '../data/mock'

function tr(k){ return t(lang.value, k) }

const k1 = ref(null)
const k2 = ref(null)
const k3 = ref(null)
const k4 = ref(null)

const invoiceKpi = computed(() => invoices.filter(i => i.status === 'pending' || i.status === 'overdue').length)
const openSalesOrders = computed(() => salesOrders.filter(s => s.status === 'open').length)
const openTickets = computed(() => tickets.filter(t => t.status === 'open').length)

const activity = computed(() => {
  const a = [
    ...invoices.slice(0, 2).map(x => ({ doc: x.no, party: x.customer, date: x.date, amount: x.amount, status: x.status })),
    ...purchaseOrders.slice(0, 1).map(x => ({ doc: x.no, party: x.vendor, date: x.date, amount: x.amount, status: x.status })),
    ...salesOrders.slice(0, 1).map(x => ({ doc: x.no, party: x.customer, date: x.date, amount: x.amount, status: x.status })),
  ]

  return a
    .slice(0, 6)
    .map(r => ({
      ...r,
      statusLabel: labelForStatus(r.status),
    }))
})

function labelForStatus(s){
  if (s === 'overdue') return tr('overdue')
  if (s === 'paid') return tr('paid')
  if (s === 'pending') return tr('pending')
  if (s === 'approved') return tr('approved')
  if (s === 'open') return tr('open')
  return s
}

function statusClass(s){
  if (s === 'paid' || s === 'approved') return 'up'
  if (s === 'overdue') return 'dn'
  return 'neu'
}

function formatMoney(v){
  try {
    return Number(v).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 })
  } catch {
    return String(v)
  }
}

function exportSnapshot(){
  // placeholder for export
  // keep it frontend-only: real export handled by backend
  const blob = new Blob([
    JSON.stringify({
      generatedAt: new Date().toISOString(),
      invoices,
      purchaseOrders,
      salesOrders,
      tickets,
    }, null, 2),
  ], { type: 'application/json' })
  const a = document.createElement('a')
  a.href = URL.createObjectURL(blob)
  a.download = 'silky-dashboard-snapshot.json'
  a.click()
  URL.revokeObjectURL(a.href)
}

function render(){
  drawSparkline(k1.value, [8, 10, 9, 12, 11, 14], '#134F88')
  drawSparkline(k2.value, [3, 4, 4, 5, 4, 5], '#CF1020')
  drawSparkline(k3.value, [6, 7, 6, 8, 7, 9], '#11E3AB')
  drawSparkline(k4.value, [2, 3, 2, 4, 3, 4], '#49B8BF')
}

let ro
onMounted(() => {
  render()
  if ('ResizeObserver' in window){
    ro = new ResizeObserver(() => render())
    if (k1.value?.parentElement) ro.observe(k1.value.parentElement)
    if (k2.value?.parentElement) ro.observe(k2.value.parentElement)
    if (k3.value?.parentElement) ro.observe(k3.value.parentElement)
    if (k4.value?.parentElement) ro.observe(k4.value.parentElement)
  } else {
    window.addEventListener('resize', render)
  }
})

onBeforeUnmount(() => {
  try { ro?.disconnect() } catch { /* ignore */ }
  window.removeEventListener('resize', render)
})
</script>
