<template>
  <div v-if="warehouse" class="wd-root">
    <div class="grad-bar a1"></div>

    <!-- Top Bar -->
    <div class="wd-topbar a1">
      <div class="wd-topbar-left">
        <RouterLink to="/warehouses" class="wd-back-btn" title="Back">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
        </RouterLink>
        <h1 class="wd-title">{{ warehouse.name }}</h1>
        <button class="wd-lock-btn" type="button" title="Locked">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        </button>
        <button class="wd-star-btn" :class="{ starred: isStarred }" @click="isStarred = !isStarred" type="button">
          <svg viewBox="0 0 24 24" :fill="isStarred ? '#F59E0B' : 'none'" stroke-width="1.8">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" :stroke="isStarred ? '#F59E0B' : '#9BA5BC'"/>
          </svg>
        </button>
      </div>
      <div class="wd-topbar-right">
        <RouterLink :to="'/warehouses/'+warehouse.code+'/edit'" class="btn ghost">Edit</RouterLink>
        <div class="wd-more-wrap">
          <button class="wd-more-btn" @click="showMore = !showMore" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
          </button>
          <div v-if="showMore" class="wd-more-menu">
            <button @click="showMore=false">Export Stock</button>
            <button @click="showMore=false">Print</button>
            <div class="menu-div"></div>
            <button class="danger" @click="confirmDelete=true;showMore=false">Delete Warehouse</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats + Left Info -->
    <div class="wd-hero a2">
      <!-- Avatar + info left -->
      <div class="wd-hero-left">
        <div class="wd-avatar">{{ initials }}</div>
        <div class="wd-meta">
          <div class="wd-meta-row">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            {{ warehouse.city }}, {{ warehouse.country }}
          </div>
          <div class="wd-meta-row">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 6 6l.86-.86a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 21.44 16z"/></svg>
            {{ warehouse.phone }}
          </div>
          <div class="wd-meta-row">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            {{ warehouse.email }}
          </div>
        </div>
        <div class="wd-total-item">
          <div class="wti-label">Total Item</div>
          <div class="wti-val">{{ warehouse.totalItems }}</div>
        </div>
      </div>

      <!-- Stats right -->
      <div class="wd-stats-row">
        <div class="wd-stat">
          <div class="wd-stat-val">{{ formatInt(warehouse.stock) }}</div>
          <div class="wd-stat-label">Stock</div>
        </div>
        <div class="wd-stat">
          <div class="wd-stat-val currency">
            <span class="sar">﷼</span>{{ formatInt(warehouse.income) }}
          </div>
          <div class="wd-stat-label">Income</div>
        </div>
        <div class="wd-stat">
          <div class="wd-stat-val currency">
            <span class="sar">﷼</span>{{ formatInt(warehouse.expense) }}
          </div>
          <div class="wd-stat-label">Expense</div>
        </div>
      </div>
    </div>

    <!-- Tabs Card -->
    <div class="card a3">
      <div class="wd-tabs">
        <button
          v-for="tab in ['Overview','History']" :key="tab"
          class="wd-tab" :class="{ active: activeTab === tab }"
          @click="activeTab = tab" type="button"
        >{{ tab }}</button>
      </div>

      <!-- OVERVIEW -->
      <div v-if="activeTab === 'Overview'" class="wd-tab-body">
        <div class="wd-chart-hd">
          <div>
            <div class="wd-chart-title">Stock Line Chart</div>
            <div class="wd-chart-sub">Cash coming in and going out of your business</div>
          </div>
          <div class="wd-chart-actions">
            <button class="wd-chart-menu-btn" type="button">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
          </div>
        </div>

        <!-- Chart -->
        <div class="wd-chart-wrap">
          <div class="wd-y-labels">
            <span v-for="l in yLabels" :key="l">{{ l }}</span>
          </div>
          <div class="wd-chart-inner">
            <svg class="wd-line-svg" viewBox="0 0 600 90" preserveAspectRatio="none">
              <line v-for="i in 5" :key="i" x1="0" :y1="(90/5)*i" x2="600" :y2="(90/5)*i" stroke="#E0E4F0" stroke-width="0.8"/>
              <polyline :points="chartPoints" fill="none" stroke="#11E3AB" stroke-width="2" stroke-dasharray="6 3" stroke-linecap="round" stroke-linejoin="round"/>
              <circle v-for="(pt,i) in chartDots" :key="i" :cx="pt.x" :cy="pt.y" r="3.5" fill="#11E3AB" stroke="white" stroke-width="1.5"/>
            </svg>
            <div class="wd-x-labels">
              <span v-for="l in xLabels" :key="l">{{ l }}</span>
            </div>
          </div>
          <div class="wd-chart-legend">
            <span class="wd-legend-dot"></span>
            <span>Total Stock</span>
            <strong>{{ totalSales }}</strong>
          </div>
        </div>
      </div>

      <!-- HISTORY -->
      <div v-if="activeTab === 'History'" class="wd-tab-body">
        <!-- Stock Table -->
        <div class="wd-section-hd">
          <div class="wd-section-title">Stock</div>
          <button class="btn ghost" style="padding:5px 14px;font-size:12px;" type="button">Export</button>
        </div>
        <div class="tbl-wrap">
          <table class="wd-table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Sale Price</th>
                <th>Purchase Price</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in warehouse.stockItems" :key="item.name">
                <td><span class="wd-item-link">{{ item.name }}</span></td>
                <td>{{ item.category }}</td>
                <td class="mono">{{ formatInt(item.stock) }}</td>
                <td class="mono"><span class="sar-sm">﷼</span>{{ formatInt(item.salePrice) }}</td>
                <td class="mono"><span class="sar-sm">﷼</span>{{ formatInt(item.purchasePrice) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="wd-pg">
          <span class="wd-pg-link">25</span> per page. 1–{{ warehouse.stockItems.length }} of {{ warehouse.stockItems.length }} records.
        </div>

        <!-- Histories Table -->
        <div class="wd-section-hd" style="margin-top: 36px;">
          <div class="wd-section-title">Histories</div>
          <button class="btn ghost" style="padding:5px 14px;font-size:12px;" type="button">Export</button>
        </div>
        <div class="tbl-wrap">
          <table class="wd-table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Warehouse</th>
                <th>Action Type</th>
                <th>Stock</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="h in warehouse.histories" :key="h.date+h.warehouse">
                <td class="mono text-muted">{{ h.date }}</td>
                <td><span class="wd-item-link">{{ h.warehouse }}</span></td>
                <td>
                  <span class="wd-action-badge" :class="actionClass(h.actionType)">{{ h.actionType }}</span>
                </td>
                <td class="mono">{{ formatInt(h.stock) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Delete Modal -->
    <div v-if="confirmDelete" class="modal-backdrop" @click.self="confirmDelete=false">
      <div class="modal-box">
        <div class="modal-icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" class="modal-icon"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <h3 class="modal-title">Delete Warehouse?</h3>
        <p class="modal-sub">This will permanently remove <strong>{{ warehouse.name }}</strong>.</p>
        <div class="modal-actions">
          <button class="btn-delete" @click="doDelete" type="button">Yes, Delete It!</button>
          <button class="btn-cancel" @click="confirmDelete=false" type="button">Cancel</button>
        </div>
      </div>
    </div>
  </div>

  <div v-else class="wd-not-found a1">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
    <p>Warehouse not found</p>
    <RouterLink to="/warehouses" class="btn pri">Back to Warehouses</RouterLink>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { warehouses } from '../data/mock'

const route = useRoute()
const router = useRouter()

const warehouse = computed(() => warehouses.find(w => w.code === route.params.code))

const isStarred = ref(false)
const showMore = ref(false)
const confirmDelete = ref(false)
const activeTab = ref('Overview')

const initials = computed(() => {
  if (!warehouse.value) return ''
  return warehouse.value.name.split(' ').map(x => x[0]).join('').toUpperCase().slice(0, 2)
})

// Chart
const xLabels = ['Jan 2026', 'Apr 2026', 'Jul 2026', 'Oct 2026']
const totalSales = computed(() => {
  if (!warehouse.value) return 0
  return warehouse.value.monthlySales.reduce((a, b) => a + b, 0)
})
const maxVal = computed(() => Math.max(...(warehouse.value?.monthlySales || [1]), 1))
const yLabels = computed(() => {
  const mx = maxVal.value
  return [mx.toFixed(1), (mx * 0.8).toFixed(1), (mx * 0.6).toFixed(1), (mx * 0.4).toFixed(1), (mx * 0.2).toFixed(1), '0.0'].reverse()
})
const chartDots = computed(() => {
  if (!warehouse.value) return []
  return warehouse.value.monthlySales.map((v, i) => ({
    x: (600 / 11) * i + 20,
    y: 88 - (v / maxVal.value) * 80,
  }))
})
const chartPoints = computed(() => chartDots.value.map(d => `${d.x},${d.y}`).join(' '))

function actionClass(type) {
  if (type === 'Stock In') return 'action-in'
  if (type === 'Stock Out') return 'action-out'
  return 'action-create'
}

function formatInt(v) {
  try { return Number(v).toLocaleString() } catch { return String(v) }
}

function doDelete() {
  confirmDelete.value = false
  router.push('/warehouses')
}
</script>

<style scoped>
.wd-root { display: flex; flex-direction: column; gap: 16px; }

/* Top Bar */
.wd-topbar { display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap; }
.wd-topbar-left { display:flex;align-items:center;gap:10px;flex:1;min-width:0; }
.wd-topbar-right { display:flex;align-items:center;gap:8px; }

.wd-back-btn { display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:9px;background:var(--bg);border:1.5px solid var(--border);color:var(--text2);transition:all .15s;flex-shrink:0; }
.wd-back-btn:hover { background:var(--card);border-color:#134F88;color:#134F88; }
.wd-back-btn svg { width:16px;height:16px;stroke:currentColor; }
.wd-title { font-family:var(--font-display);font-size:22px;font-weight:700;color:#134F88;white-space:nowrap;overflow:hidden;text-overflow:ellipsis; }
.wd-lock-btn { background:none;border:none;cursor:pointer;padding:4px;color:var(--text3); }
.wd-lock-btn svg { width:16px;height:16px;stroke:currentColor; }
.wd-star-btn { background:none;border:none;cursor:pointer;padding:4px;border-radius:6px;transition:transform .15s; }
.wd-star-btn:hover { transform:scale(1.2); }
.wd-star-btn svg { width:18px;height:18px; }
.wd-more-wrap { position:relative; }
.wd-more-btn { width:34px;height:34px;border-radius:9px;background:var(--bg);border:1.5px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .15s; }
.wd-more-btn svg { width:18px;height:18px;stroke:var(--text2); }
.wd-more-menu { position:absolute;right:0;top:calc(100%+6px);background:var(--card);border:1px solid var(--border);border-radius:11px;box-shadow:0 8px 24px rgba(2,29,165,.12);z-index:100;min-width:160px;overflow:hidden; }
.wd-more-menu button { display:block;width:100%;padding:10px 16px;font-size:13px;color:var(--text1);background:none;border:none;cursor:pointer;text-align:left;transition:background .12s; }
.wd-more-menu button:hover { background:var(--bg); }
.wd-more-menu button.danger { color:var(--red); }
.wd-more-menu button.danger:hover { background:#FFF0F1; }
.menu-div { height:1px;background:var(--border);margin:4px 0; }

/* Hero */
.wd-hero { background:var(--card);border:1px solid var(--border);border-radius:var(--r);padding:24px 28px;box-shadow:var(--shadow-sm);display:flex;align-items:flex-start;gap:28px;flex-wrap:wrap; }
.wd-hero-left { display:flex;align-items:flex-start;gap:20px;flex:1;min-width:220px; }
.wd-avatar { width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#EBEEff,#d0d9ff);color:#134F88;font-family:var(--font-display);font-size:16px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;border:2px solid rgba(19,79,136,.12); }
.wd-meta { display:flex;flex-direction:column;gap:6px; }
.wd-meta-row { display:flex;align-items:center;gap:7px;font-size:12px;color:var(--text2); }
.wd-meta-row svg { width:13px;height:13px;stroke:var(--text3);flex-shrink:0; }
.wd-total-item { margin-left:auto;text-align:center;padding-left:24px;border-left:1px solid var(--border); }
.wti-label { font-size:11px;color:var(--text3);font-weight:600;text-transform:uppercase;letter-spacing:.06em;white-space:nowrap; }
.wti-val { font-family:var(--font-mono);font-size:28px;font-weight:700;color:#134F88;margin-top:4px; }

.wd-stats-row { display:flex;gap:36px;align-items:center;flex-wrap:wrap; }
.wd-stat { text-align:center; }
.wd-stat-val { font-family:var(--font-mono);font-size:32px;font-weight:700;color:#134F88;letter-spacing:-.03em;line-height:1; }
.wd-stat-val.currency { color:#134F88; }
.sar { font-size:18px;opacity:.65;margin-right:1px; }
.wd-stat-label { font-size:12px;color:var(--text2);margin-top:6px;font-weight:500; }

/* Tabs */
.wd-tabs { display:flex;border-bottom:1px solid var(--border);margin:-20px -20px 20px;padding:0 20px; }
.wd-tab { padding:14px 20px;font-size:13px;font-weight:600;color:var(--text2);background:none;border:none;cursor:pointer;transition:all .15s;border-bottom:2px solid transparent;margin-bottom:-1px;white-space:nowrap; }
.wd-tab.active { color:#134F88;border-bottom-color:#134F88; }
.wd-tab:hover:not(.active) { color:var(--text1); }

.wd-tab-body { padding: 4px 0; }

/* Chart */
.wd-chart-hd { display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px;gap:12px; }
.wd-chart-title { font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--text1); }
.wd-chart-sub { font-size:11.5px;color:var(--text3);margin-top:3px; }
.wd-chart-menu-btn { background:none;border:none;cursor:pointer;padding:6px;border-radius:7px;color:var(--text2);transition:background .12s; }
.wd-chart-menu-btn:hover { background:var(--bg); }
.wd-chart-menu-btn svg { width:16px;height:16px;stroke:currentColor;display:block; }

.wd-chart-wrap { display:flex;gap:16px;align-items:flex-start; }
.wd-y-labels { display:flex;flex-direction:column;justify-content:space-between;height:90px;padding:4px 0;gap:0;flex-shrink:0; }
.wd-y-labels span { font-size:9px;color:var(--text3);text-align:right;font-family:var(--font-mono);line-height:1; }
.wd-chart-inner { flex:1;min-width:0; }
.wd-line-svg { width:100%;height:90px;display:block; }
.wd-x-labels { display:flex;justify-content:space-between;padding:6px 0 0;margin-top:4px; }
.wd-x-labels span { font-size:9px;color:var(--text3);font-family:var(--font-mono); }
.wd-chart-legend { display:flex;flex-direction:column;align-items:flex-end;gap:4px;flex-shrink:0;padding-top:4px; }
.wd-legend-dot { width:10px;height:3px;border-radius:2px;background:#11E3AB;display:block; }
.wd-chart-legend span { font-size:11px;color:var(--text2); }
.wd-chart-legend strong { font-family:var(--font-mono);font-size:14px;color:#134F88; }

/* History tab */
.wd-section-hd { display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;gap:10px; }
.wd-section-title { font-family:var(--font-display);font-size:15px;font-weight:700;color:var(--text1); }

/* Table */
.wd-table { width:100%;border-collapse:collapse; }
.wd-table th { font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--text3);padding:0 0 12px;text-align:left;border-bottom:1px solid var(--border); }
.wd-table th+th { padding-left:16px; }
.wd-table td { padding:13px 0;border-bottom:1px solid #F2F4FC;font-size:13px;vertical-align:middle; }
.wd-table td+td { padding-left:16px; }
.wd-table tr:last-child td { border:none; }
.wd-table tr:hover td { background:#F7F9FF; }
.wd-item-link { color:#134F88;font-weight:500;cursor:pointer;text-decoration:underline;text-underline-offset:2px;text-decoration-color:rgba(19,79,136,.3); }
.wd-item-link:hover { text-decoration-color:#134F88; }
.mono { font-family:var(--font-mono); }
.text-muted { color:var(--text2); }
.sar-sm { font-size:10px;opacity:.6;margin-right:2px; }

.wd-action-badge { padding:3px 9px;border-radius:20px;font-size:11px;font-weight:700; }
.action-in { background:#EDFAF5;color:#0DB889; }
.action-out { background:#FFF0F1;color:var(--red); }
.action-create { background:#EBEEff;color:#134F88; }

.wd-pg { font-size:12px;color:var(--text3);margin-top:14px; }
.wd-pg-link { color:#134F88;font-weight:700;cursor:pointer; }

/* Not found */
.wd-not-found { display:flex;flex-direction:column;align-items:center;gap:16px;padding:80px 20px;color:var(--text3); }
.wd-not-found svg { width:56px;height:56px;stroke:var(--text3); }
.wd-not-found p { font-weight:600;color:var(--text2);font-size:16px; }

/* Modal */
.modal-backdrop { position:fixed;inset:0;background:rgba(2,29,165,.18);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;z-index:1000; }
.modal-box { background:var(--card);border-radius:18px;padding:40px 36px;text-align:center;width:100%;max-width:420px;box-shadow:0 24px 64px rgba(2,29,165,.2);animation:fadeUp .25s cubic-bezier(.22,1,.36,1); }
.modal-icon-wrap { display:flex;justify-content:center;margin-bottom:16px; }
.modal-icon { width:56px;height:56px;stroke:#D97706; }
.modal-title { font-family:var(--font-display);font-size:20px;font-weight:700;color:var(--text1);margin-bottom:8px; }
.modal-sub { font-size:13px;color:var(--text2);margin-bottom:28px; }
.modal-actions { display:flex;gap:10px;justify-content:center; }
.btn-delete { padding:10px 24px;border-radius:10px;background:var(--red);color:#fff;font-size:14px;font-weight:700;border:none;cursor:pointer; }
.btn-cancel { padding:10px 24px;border-radius:10px;background:var(--bg);color:var(--text2);font-size:14px;font-weight:600;border:1px solid var(--border);cursor:pointer; }
</style>
