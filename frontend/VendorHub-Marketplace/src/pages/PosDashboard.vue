<template>
  <div>
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div>
        <div class="ph-title">{{ tr('overviewTitle') }}</div>
        <div class="ph-sub">{{ tr('overviewSub') }}</div>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <button class="dt-btn" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          {{ tr('exportReport') }}
        </button>
        <button class="dt-btn" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          {{ tr('changePeriod') }}
        </button>
      </div>
    </div>

    <div class="kpi4 a2">
      <div class="kpi">
        <div class="kpi-top">
          <div class="kpi-ic b">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
              <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
            </svg>
          </div>
          <div class="badge up">+27</div>
        </div>
        <div class="kpi-lbl">{{ tr('totalSales') }}</div>
        <div class="kpi-v"><span class="s">SR</span>104,526.97</div>
        <canvas ref="k1" height="36" style="margin-top:12px;"></canvas>
        <div class="kpi-sub">Main Warehouse · All cash</div>
      </div>

      <div class="kpi">
        <div class="kpi-top">
          <div class="kpi-ic m">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
              <polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 014-4h14"/>
              <polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 01-4 4H3"/>
            </svg>
          </div>
          <div class="badge neu">6</div>
        </div>
        <div class="kpi-lbl">{{ tr('totalTransactions') }}</div>
        <div class="kpi-v">6</div>
        <canvas ref="k2" height="36" style="margin-top:12px;"></canvas>
        <div class="kpi-sub">Across current period</div>
      </div>

      <div class="kpi">
        <div class="kpi-top">
          <div class="kpi-ic r">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
              <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>
            </svg>
          </div>
          <div class="badge dn">Loss</div>
        </div>
        <div class="kpi-lbl">{{ tr('grossProfit') }}</div>
        <div class="kpi-v red-v"><span class="s">SR</span>-14,105.83</div>
        <canvas ref="k3" height="36" style="margin-top:12px;"></canvas>
        <div class="kpi-sub">After cost of goods</div>
      </div>

      <div class="kpi">
        <div class="kpi-top">
          <div class="kpi-ic r">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
              <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
            </svg>
          </div>
          <div class="badge dn">Net</div>
        </div>
        <div class="kpi-lbl">{{ tr('netProfit') }}</div>
        <div class="kpi-v red-v"><span class="s">SR</span>-318,083.12</div>
        <canvas ref="k4" height="36" style="margin-top:12px;"></canvas>
        <div class="kpi-sub">After all deductions</div>
      </div>
    </div>

    <div class="mini4 a3">
      <div class="mkpi">
        <div class="minfo">
          <div class="mlbl">{{ tr('totalCost') }}</div>
          <div class="mval">SR 10,377.60</div>
          <div class="mpct" style="color:var(--red);">↑ COGS applied</div>
        </div>
        <div class="mbar" style="background:linear-gradient(180deg,#134F88,rgba(19,79,136,.08));"></div>
      </div>

      <div class="mkpi">
        <div class="minfo">
          <div class="mlbl">{{ tr('totalDiscount') }}</div>
          <div class="mval">SR 3,828.23</div>
          <div class="mpct" style="color:var(--teal);">Promos applied</div>
        </div>
        <div class="mbar" style="background:linear-gradient(180deg,var(--teal),rgba(73,184,191,.08));"></div>
      </div>

      <div class="mkpi">
        <div class="minfo">
          <div class="mlbl">{{ tr('totalPurchases') }}</div>
          <div class="mval">SR 593.70</div>
          <div class="mpct" style="color:#0AA96A;">↑ Procurement</div>
        </div>
        <div class="mbar" style="background:linear-gradient(180deg,var(--mint),rgba(17,227,171,.08));"></div>
      </div>

      <div class="mkpi">
        <div class="minfo">
          <div class="mlbl">{{ tr('totalRefunded') }}</div>
          <div class="mval">SR 117,635.07</div>
          <div class="mpct" style="color:var(--red);">↑ Credit notes</div>
        </div>
        <div class="mbar" style="background:linear-gradient(180deg,var(--red),rgba(207,16,32,.08));"></div>
      </div>
    </div>

    <div class="g21 a4">
      <div class="card">
        <div class="card-hd">
          <div>
            <div class="card-t">{{ tr('topSellingItems') }}</div>
            <div class="card-s">Units sold · Jan 26 vs Feb 26</div>
          </div>
          <div class="sel">
            <svg viewBox="0 0 24 24" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Jan–Feb 2026
            <svg viewBox="0 0 24 24" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </div>
        </div>
        <div class="leg">
          <div class="li" v-for="it in topItems.data.slice(0,6)" :key="it.name">
            <div class="ld" :style="{ background: it.color }"></div>
            {{ it.name }}
          </div>
        </div>
        <canvas ref="topItemsCanvas" height="220"></canvas>
      </div>

      <div class="card">
        <div class="card-hd">
          <div>
            <div class="card-t">{{ tr('salesByLocation') }}</div>
            <div class="card-s">Warehouse distribution</div>
          </div>
          <span class="st active">{{ tr('live') }}</span>
        </div>

        <div class="loc-row">
          <div style="width:36px;height:36px;border-radius:10px;background:var(--blue-light);display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">🏭</div>
          <div style="flex:1;">
            <div class="loc-name">Main Warehouse</div>
            <div class="loc-orders">27 orders · 100%</div>
          </div>
          <div class="loc-amount">SR 104,526.97</div>
        </div>

        <div style="margin-top:14px;">
          <div style="height:6px;background:#EEF1F8;border-radius:4px;overflow:hidden;">
            <div style="width:100%;height:100%;background:linear-gradient(90deg,#134F88,#2279C7);border-radius:4px;"></div>
          </div>
        </div>

        <div style="margin-top:18px;padding-top:14px;border-top:1px solid var(--border);">
          <div class="card-t" style="font-size:13px;margin-bottom:12px;">{{ tr('paymentMethods') }}</div>
          <div style="display:flex;align-items:center;gap:10px;padding:12px;background:#FFF8F2;border:1px solid #FFE0C0;border-radius:10px;">
            <div style="width:34px;height:34px;border-radius:8px;background:#7c3e15;display:flex;align-items:center;justify-content:center;font-size:16px;">💵</div>
            <div style="flex:1;">
              <div style="font-size:13px;font-weight:600;color:var(--text1);">{{ tr('cashPayments') }}</div>
              <div style="font-size:12px;color:var(--text2);">100% of all transactions</div>
            </div>
            <div style="font-family:var(--font-mono);font-size:13px;font-weight:700;color:#7c3e15;">SR 536,193.10</div>
          </div>
        </div>

        <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);">
          <div class="card-t" style="font-size:13px;margin-bottom:12px;">{{ tr('periodSummary') }}</div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
            <div style="background:#EEF1F8;border-radius:10px;padding:10px 12px;">
              <div style="font-size:20px;font-weight:700;font-family:var(--font-mono);color:#134F88;">27</div>
              <div style="font-size:11px;color:var(--text3);margin-top:2px;">{{ tr('totalOrders') }}</div>
            </div>
            <div style="background:#E3FDF5;border-radius:10px;padding:10px 12px;">
              <div style="font-size:20px;font-weight:700;font-family:var(--font-mono);color:#0DB889;">SR 100</div>
              <div style="font-size:11px;color:var(--text3);margin-top:2px;">{{ tr('avgOrderValue') }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="g21 a5">
      <div class="card">
        <div class="card-hd">
          <div>
            <div class="card-t">{{ tr('inventoryStockTrends') }}</div>
            <div class="card-s">Stock levels over time · 4 items</div>
          </div>
          <div class="sel">
            <svg viewBox="0 0 24 24" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
            Last 12 months
            <svg viewBox="0 0 24 24" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </div>
        </div>
        <div class="leg">
          <div class="li" v-for="s in inventorySeries" :key="s.name">
            <div class="ld" :style="{ background: s.color }"></div>
            {{ s.name }}
          </div>
        </div>
        <canvas ref="inventoryCanvas" height="200"></canvas>
      </div>

      <div class="card">
        <div class="card-hd">
          <div>
            <div class="card-t">{{ tr('topSellingCategories') }}</div>
            <div class="card-s">By units sold · current period</div>
          </div>
        </div>

        <div class="donut-area" style="height:160px;">
          <canvas ref="donutCanvas" width="160" height="160"></canvas>
          <div class="donut-ctr">
            <div class="donut-pct">79</div>
            <div class="donut-sub">Items Sold</div>
          </div>
        </div>

        <div class="cat-list">
          <div class="cat-row" v-for="(row, idx) in catRows" :key="row.name">
            <div class="cat-dot" :style="{ background: row.color }"></div>
            <div class="cat-name">{{ row.name }}</div>
            <div class="cat-bar-wrap">
              <div class="cat-bar-fill" :style="{ width: row.pct + '%', background: row.color }"></div>
            </div>
            <div class="cat-qty">{{ row.qty }}</div>
            <div class="cat-pct">{{ row.pct.toFixed(1) }}%</div>
          </div>
        </div>
      </div>
    </div>

    <div class="g21 a6">
      <div class="card">
        <div class="card-hd">
          <div>
            <div class="card-t">{{ tr('accountsOverview') }}</div>
            <div class="card-s">All active financial accounts</div>
          </div>
        </div>

        <div class="acc-grid">
          <div class="acc-card">
            <div class="acc-ic" style="background:#eaf3ff;">💳</div>
            <div class="acc-name">acc1</div>
            <div class="acc-val" style="color:#3b82f6;">SR 7,718.66</div>
          </div>
          <div class="acc-card">
            <div class="acc-ic" style="background:#f3fff7;">🏦</div>
            <div class="acc-name">Test en 1</div>
            <div class="acc-val" style="color:#22c55e;">145.20</div>
          </div>
          <div class="acc-card">
            <div class="acc-ic" style="background:#f7f3ff;">💳</div>
            <div class="acc-name">fhfgh</div>
            <div class="acc-val" style="color:#a855f7;">46.50</div>
          </div>
          <div class="acc-card">
            <div class="acc-ic" style="background:#fff1f1;">💳</div>
            <div class="acc-name">ffgh</div>
            <div class="acc-val" style="color:#ef4444;">SR 28.23</div>
          </div>
          <div class="acc-card">
            <div class="acc-ic" style="background:#fff7f1;">💳</div>
            <div class="acc-name">qwqe</div>
            <div class="acc-val" style="color:#f97316;">د.إ 12.32</div>
          </div>
        </div>
      </div>

      <div>
        <div class="staff-card">
          <div style="position:relative;z-index:1;">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
              <div class="staff-av">AR</div>
              <div>
                <div class="staff-name">Ahamed Rihamh</div>
                <div class="staff-role">{{ tr('topPerformingStaff') }} · POS</div>
              </div>
            </div>
            <div class="staff-stats">
              <div class="staff-stat">
                <div class="staff-stat-v">31</div>
                <div class="staff-stat-l">Total Invoices</div>
              </div>
              <div class="staff-stat">
                <div class="staff-stat-v">SR 125,264</div>
                <div class="staff-stat-l">Invoice Amount</div>
              </div>
              <div class="staff-stat">
                <div class="staff-stat-v">0</div>
                <div class="staff-stat-l">Credit Notes</div>
              </div>
              <div class="staff-stat">
                <div class="staff-stat-v">1,682h</div>
                <div class="staff-stat-l">Service Time</div>
              </div>
            </div>
            <div style="margin-top:12px;padding:10px;background:rgba(17,227,171,.12);border-radius:8px;display:flex;align-items:center;gap:8px;">
              <div style="width:8px;height:8px;border-radius:50%;background:#11E3AB;flex-shrink:0;"></div>
              <div style="font-size:12px;opacity:.9;">0 credit notes issued this period</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card a7" style="margin-bottom:14px;">
      <div class="card-hd">
        <div>
          <div class="card-t">⚠ {{ tr('lowStockAlerts') }}</div>
          <div class="card-s">Items below reorder threshold</div>
        </div>
        <div class="badge dn">10 Items</div>
      </div>

      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th>Item</th>
              <th>Item ID</th>
              <th>Current Stock</th>
              <th>Reorder Level</th>
              <th>Stock Gap</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="row in lowStock" :key="row.id">
              <td>
                <div class="pc">
                  <div class="pic" :style="{ background: row.severity === 'Critical' ? 'var(--red-bg)' : '#FFF7E6' }">📦</div>
                  <div>
                    <div class="pnm">{{ row.name }}</div>
                    <div class="psk">ID #{{ row.id }}</div>
                  </div>
                </div>
              </td>
              <td style="font-family:var(--font-mono);color:var(--text2);">{{ row.id }}</td>
              <td :style="{ fontFamily: 'var(--font-mono)', fontWeight: 700, color: row.severity === 'Critical' ? 'var(--red)' : '#E07800' }">{{ row.current }}</td>
              <td style="font-family:var(--font-mono);color:var(--text2);">{{ row.reorder }}</td>
              <td :style="{ fontFamily: 'var(--font-mono)', fontWeight: 700, color: row.severity === 'Critical' ? 'var(--red)' : '#E07800' }">{{ row.gap }}</td>
              <td>
                <span class="tg" :class="row.severity === 'Critical' ? 'dn' : 'neu'" :style="row.severity === 'Low' ? 'background:#FFF3E0;color:#E07800;' : ''">
                  {{ row.severity }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card a8">
      <div class="card-hd">
        <div>
          <div class="card-t">{{ tr('recentTransactions') }}</div>
          <div class="card-s">Latest documents · Main Warehouse</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <div class="sel">{{ tr('allCategories') }} <svg viewBox="0 0 24 24" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></div>
          <div class="sel" style="color:#134F88;">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" style="stroke:#134F88"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            {{ tr('export') }}
          </div>
        </div>
      </div>

      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th>Product</th>
              <th>Category</th>
              <th>Warehouse</th>
              <th>Qty</th>
              <th>Item Total</th>
              <th>Doc Total</th>
              <th>Paid</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="tx in transactions" :key="tx.doc + '-' + tx.item">
              <td>
                <div class="pc">
                  <div class="pic" style="background:#F2F4FB;">{{ emojiFor(tx.cat) }}</div>
                  <div>
                    <div class="pnm">{{ tx.item }}</div>
                    <div class="psk">Doc #{{ tx.doc }}</div>
                  </div>
                </div>
              </td>
              <td style="font-size:12px;color:var(--text2);font-weight:500;">{{ tx.cat }}</td>
              <td style="font-size:12px;color:var(--text2);">{{ tx.wh }}</td>
              <td style="font-family:var(--font-mono);">{{ tx.qty }}</td>
              <td style="font-family:var(--font-mono);font-weight:600;">SR {{ fmt(tx.itemTotal) }}</td>
              <td style="font-family:var(--font-mono);font-weight:700;color:#134F88;">SR {{ fmt(tx.docTotal) }}</td>
              <td style="font-family:var(--font-mono);color:#0AA96A;font-weight:600;">SR {{ fmt(tx.paid) }}</td>
              <td style="font-size:12px;color:var(--text3);">{{ tx.date }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { t } from '../i18n'
import { topItems, inventorySeries, categoryColors, categoryData, transactions as txData } from '../data/mock'
import { drawDonut, drawInventory, drawSparkline, drawTopItems } from '../utils/charts'

import { lang } from '../store/lang'

// lang is a global ref shared across the app
function tr(key){ return t(lang.value, key) }

const k1 = ref(null)
const k2 = ref(null)
const k3 = ref(null)
const k4 = ref(null)
const topItemsCanvas = ref(null)
const inventoryCanvas = ref(null)
const donutCanvas = ref(null)

const transactions = ref(txData)

const catRows = computed(() => ([
  { name: 'Essential foods', qty: 41, pct: 51.9, color: categoryColors[0] },
  { name: 'منتجات غذائيه', qty: 13, pct: 16.46, color: categoryColors[1] },
  { name: 'other', qty: 13, pct: 16.46, color: categoryColors[2] },
  { name: 'Category With Batch', qty: 7, pct: 8.86, color: categoryColors[3] },
  { name: 'Soft drinks', qty: 5, pct: 6.33, color: categoryColors[4] },
]))

const lowStock = [
  { name: 'heba', id: 18569, current: -218, reorder: 20, gap: -238, severity: 'Critical' },
  { name: 'Test delv', id: 15199, current: -139, reorder: 10, gap: -149, severity: 'Critical' },
  { name: 'Final Item Test2', id: 15207, current: -101, reorder: 2, gap: -103, severity: 'Critical' },
  { name: 'Item in 2 Warehouses', id: 20997, current: -100, reorder: 0, gap: -100, severity: 'Critical' },
  { name: 'Test Automated PO 2', id: 15645, current: -29, reorder: 2, gap: -31, severity: 'Low' },
  { name: 'SILK', id: 15345, current: -27, reorder: 3, gap: -30, severity: 'Low' },
  { name: 'Laptop hp', id: 14954, current: -21, reorder: 0, gap: -21, severity: 'Low' },
  { name: 'LOTFI', id: 15614, current: -18, reorder: 1, gap: -19, severity: 'Low' },
  { name: 'Banana Test', id: 15208, current: -18, reorder: 3, gap: -21, severity: 'Low' },
  { name: 'Almarai Milk 1 Liter', id: 25, current: -11, reorder: 0, gap: -11, severity: 'Low' },
]

function fmt(n){
  return Number(n).toLocaleString('en', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
}

function emojiFor(cat){
  const map = {
    'Essential foods': '🍫',
    'منتجات غذائيه': '💧',
    'Category With Batch': '📦',
    'Soft drinks': '🥤',
    'tea': '☕',
    'other': '📱',
  }
  return map[cat] || '📦'
}

let resizeTimer = null
function initCharts(){
  const BLUE = '#134F88'
  const MINT = '#11E3AB'
  const TEAL = '#49B8BF'
  const BDR = '#E0E4F0'
  const MID = '#9BA5BC'

  // sparklines
  drawSparkline(k1.value, [1500,1500,100,200,450,362,100,100,200,100,100,117,400,700,100], BLUE)
  drawSparkline(k2.value, [6,5,5,5,5,4,4,3,3,2,2,2,1,1,1], MINT)
  drawSparkline(k3.value, [0,0,-500,-1000,-2000,-5000,-8000,-10000,-12000,-14000,-14105], '#CF1020')
  drawSparkline(k4.value, [0,0,-10000,-50000,-100000,-150000,-200000,-250000,-300000,-318083], '#CF1020')

  drawTopItems(topItemsCanvas.value, topItems, BDR, MID)
  drawInventory(inventoryCanvas.value, inventorySeries, BDR, MID)
  drawDonut(donutCanvas.value, categoryData, categoryColors)
}

function onResize(){
  clearTimeout(resizeTimer)
  resizeTimer = setTimeout(initCharts, 120)
}

onMounted(() => {
  initCharts()
  window.addEventListener('resize', onResize)
})

onBeforeUnmount(() => {
  window.removeEventListener('resize', onResize)
  clearTimeout(resizeTimer)
})

</script>
