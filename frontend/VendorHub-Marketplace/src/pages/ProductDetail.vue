<template>
  <div v-if="product" class="pd-root">
    <div class="grad-bar a1"></div>

    <!-- Top Bar -->
    <div class="pd-topbar a1">
      <div class="pd-topbar-left">
        <RouterLink to="/products" class="pd-back-btn" title="Back to Products">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
        </RouterLink>
        <h1 class="pd-title">{{ product.name }}</h1>
        <button class="pd-star-btn" :class="{ starred: isStarred }" @click="isStarred = !isStarred" type="button" title="Favourite">
          <svg viewBox="0 0 24 24" :fill="isStarred ? '#F59E0B' : 'none'" stroke-width="1.8">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" :stroke="isStarred ? '#F59E0B' : '#9BA5BC'"/>
          </svg>
        </button>
      </div>
      <div class="pd-topbar-right">
        <RouterLink :to="'/products/'+product.sku+'/edit'" class="btn ghost">Edit</RouterLink>
        <div class="pd-more-wrap">
          <button class="pd-more-btn" @click="showMore = !showMore" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
          </button>
          <div v-if="showMore" class="pd-more-menu">
            <button @click="duplicateProduct">Duplicate</button>
            <button @click="printProduct">Print</button>
            <div class="menu-divider"></div>
            <button class="danger" @click="confirmDelete = true">Delete Product</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Layout -->
    <div class="pd-layout a2">

      <!-- LEFT: Image + Info -->
      <div class="pd-left">
        <!-- Product Image -->
        <div class="pd-image-card">
          <div class="pd-image-wrap">
            <div v-if="!product.image" class="pd-image-placeholder" :style="placeholderStyle">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1" style="width:64px;height:64px;opacity:.18;"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              <span>{{ product.name[0] }}</span>
            </div>
            <img v-else :src="product.image" :alt="product.name" class="pd-image" />
          </div>
          <div v-if="product.status === 'inactive'" class="pd-inactive-badge">Inactive</div>
        </div>

        <!-- Info Fields -->
        <div class="pd-info-card">
          <div class="pd-info-row">
            <div class="pd-info-label">SKU</div>
            <div class="pd-info-value mono">{{ product.sku }}</div>
          </div>
          <div class="pd-info-divider"></div>
          <div class="pd-info-row">
            <div class="pd-info-label">Sale Price</div>
            <div class="pd-info-value price">
              <span class="sar-icon">﷼</span>{{ formatMoney(product.price) }}
            </div>
          </div>
          <div class="pd-info-divider"></div>
          <div class="pd-info-row">
            <div class="pd-info-label">Purchase Price</div>
            <div class="pd-info-value price">
              <span class="sar-icon">﷼</span>{{ formatMoney(product.purchasePrice) }}
            </div>
          </div>
          <div class="pd-info-divider"></div>
          <div class="pd-info-row">
            <div class="pd-info-label">Opening Stock</div>
            <div class="pd-info-value mono">{{ formatInt(product.openingStock) }}</div>
          </div>
          <div class="pd-info-divider"></div>
          <div class="pd-info-row">
            <div class="pd-info-label">Unit</div>
            <div class="pd-info-value">{{ product.unit }}</div>
          </div>
          <div class="pd-info-divider"></div>
          <div class="pd-info-row">
            <div class="pd-info-label">Category</div>
            <div class="pd-info-value">{{ product.category || 'N/A' }}</div>
          </div>
          <div class="pd-info-divider"></div>
          <div class="pd-info-row pd-info-col">
            <div class="pd-info-label">Barcode</div>
            <div class="pd-barcode-wrap">
              <svg class="pd-barcode-svg" :viewBox="`0 0 ${barWidth} 48`">
                <g v-for="(bar, i) in barcodeBars" :key="i">
                  <rect :x="bar.x" y="0" :width="bar.w" height="40" :fill="bar.dark ? '#0F1423' : 'transparent'"/>
                </g>
              </svg>
              <div class="pd-barcode-num mono">{{ product.barcode }}</div>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: Stats + Tabs -->
      <div class="pd-right">

        <!-- Stats Row -->
        <div class="pd-stats-row">
          <div class="pd-stat" v-for="stat in statsCards" :key="stat.label">
            <div class="pd-stat-val">
              <span v-if="stat.currency" class="pd-stat-currency">﷼</span>
              {{ stat.val }}
            </div>
            <div class="pd-stat-label">{{ stat.label }}</div>
          </div>
        </div>

        <!-- Tabs -->
        <div class="pd-tabs-card">
          <div class="pd-tabs">
            <button
              v-for="tab in tabs" :key="tab"
              class="pd-tab"
              :class="{ active: activeTab === tab }"
              @click="activeTab = tab"
              type="button"
            >{{ tab }}</button>
          </div>

          <!-- OVERVIEW TAB -->
          <div v-if="activeTab === 'Overview'" class="pd-tab-content">
            <!-- Sales Chart -->
            <div class="pd-chart-section">
              <div class="pd-chart-hd">
                <div>
                  <div class="pd-chart-title">Sales Quantity By Warehouse</div>
                  <div class="pd-chart-sub">Units sold per month across all warehouses</div>
                </div>
                <div class="pd-chart-legend">
                  <span class="pd-legend-dot" style="background:#11E3AB;"></span>
                  <span>Incoming</span>
                  <strong class="pd-legend-val">{{ totalSales }}</strong>
                </div>
              </div>
              <div class="pd-chart-wrap">
                <svg class="pd-line-chart" :viewBox="`0 0 ${chartW} ${chartH}`" preserveAspectRatio="none">
                  <!-- Grid lines -->
                  <line v-for="(_, i) in 5" :key="'g'+i"
                    x1="0" :y1="(chartH / 4) * i + 8"
                    :x2="chartW" :y2="(chartH / 4) * i + 8"
                    stroke="#E0E4F0" stroke-width="1"
                  />
                  <!-- Y labels -->
                  <text v-for="(lbl, i) in yLabels" :key="'y'+i"
                    x="2" :y="chartH - (chartH / 4) * i - 4"
                    font-size="9" fill="#9BA5BC"
                  >{{ lbl }}</text>
                  <!-- Line -->
                  <polyline
                    :points="chartPoints"
                    fill="none"
                    stroke="#11E3AB"
                    stroke-width="2"
                    stroke-dasharray="5 3"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  />
                  <!-- Dots -->
                  <circle v-for="(pt, i) in chartDots" :key="'d'+i"
                    :cx="pt.x" :cy="pt.y" r="3"
                    fill="#11E3AB" stroke="white" stroke-width="1.5"
                  />
                  <!-- X labels -->
                  <text v-for="(lbl, i) in xLabels" :key="'x'+i"
                    :x="chartXPos(i)" :y="chartH + 2"
                    font-size="9" fill="#9BA5BC" text-anchor="middle"
                  >{{ lbl }}</text>
                </svg>
              </div>
            </div>

            <!-- Stock Donut -->
            <div class="pd-stock-section">
              <div class="pd-chart-hd" style="margin-bottom:14px;">
                <div>
                  <div class="pd-chart-title">Total Current Stock</div>
                  <div class="pd-chart-sub">Distribution across warehouses</div>
                </div>
              </div>
              <div class="pd-donut-layout">
                <div class="pd-donut-wrap">
                  <svg viewBox="0 0 120 120" class="pd-donut-svg">
                    <circle cx="60" cy="60" r="46" fill="none" stroke="#E0E4F0" stroke-width="18"/>
                    <circle v-for="seg in donutSegs" :key="seg.color"
                      cx="60" cy="60" r="46" fill="none"
                      :stroke="seg.color" stroke-width="18"
                      :stroke-dasharray="seg.dash"
                      :stroke-dashoffset="seg.offset"
                      transform="rotate(-90 60 60)"
                    />
                    <text x="60" y="56" text-anchor="middle" font-size="16" font-weight="700" fill="#0F1423">{{ formatInt(product.stock) }}</text>
                    <text x="60" y="70" text-anchor="middle" font-size="8" fill="#9BA5BC">total</text>
                  </svg>
                </div>
                <div class="pd-donut-legend">
                  <div v-for="(wh, i) in product.warehouseStock" :key="wh.warehouse" class="pd-donut-row">
                    <div class="pd-dl-left">
                      <span class="pd-dl-icon" :style="{ background: donutColors[i % donutColors.length] }"></span>
                      <span class="pd-dl-name">{{ formatInt(wh.stock) }} — {{ wh.warehouse }}</span>
                    </div>
                    <div class="pd-dl-reorder">
                      <span class="pd-dl-reorder-label">Reorder:</span>
                      <strong>{{ wh.reorderLevel }}</strong>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- HISTORY TAB -->
          <div v-if="activeTab === 'History'" class="pd-tab-content">
            <div v-if="product.salesHistory.length === 0" class="pd-empty">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
              <p>No history records</p>
              <span>Transactions will appear here once this product is used in orders</span>
            </div>
            <div v-else class="tbl-wrap">
              <table class="pd-table">
                <thead>
                  <tr>
                    <th>Document</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Qty</th>
                    <th>Total (﷼)</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="h in product.salesHistory" :key="h.doc">
                    <td><span class="pd-doc-id">{{ h.doc }}</span></td>
                    <td>
                      <span class="pd-type-badge" :class="h.type === 'Sale' ? 'type-sale' : 'type-purchase'">
                        {{ h.type }}
                      </span>
                    </td>
                    <td class="mono text-muted">{{ h.date }}</td>
                    <td class="mono">{{ formatInt(h.qty) }}</td>
                    <td class="mono">{{ formatMoney(h.total) }}</td>
                  </tr>
                </tbody>
              </table>
              <div class="pd-pagination">
                25 per page. 1–{{ product.salesHistory.length }} of {{ product.salesHistory.length }} records.
              </div>
            </div>
          </div>

          <!-- STOCK TAB -->
          <div v-if="activeTab === 'Stock'" class="pd-tab-content">
            <div class="tbl-wrap">
              <table class="pd-table">
                <thead>
                  <tr>
                    <th>Warehouse</th>
                    <th>Opening Stock</th>
                    <th>Stock</th>
                    <th>Reorder Level</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="wh in product.warehouseStock" :key="wh.warehouse">
                    <td class="pd-wh-name">{{ wh.warehouse }}</td>
                    <td class="mono">{{ formatInt(wh.openingStock) }}</td>
                    <td>
                      <div class="pd-stock-cell">
                        <span class="mono">{{ formatInt(wh.stock) }}</span>
                        <div class="pd-stock-bar-wrap">
                          <div class="pd-stock-bar" :style="{ width: stockBarPct(wh) + '%' }"></div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <span class="pd-reorder-val" :class="wh.stock <= wh.reorderLevel ? 'reorder-alert' : ''">
                        {{ formatInt(wh.reorderLevel) }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
              <div class="pd-pagination">
                25 per page. 1–{{ product.warehouseStock.length }} of {{ product.warehouseStock.length }} records.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Confirm Modal -->
    <div v-if="confirmDelete" class="modal-backdrop" @click.self="confirmDelete = false">
      <div class="modal-box">
        <div class="modal-icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" class="modal-icon"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <h3 class="modal-title">Delete Product?</h3>
        <p class="modal-sub">This will permanently remove <strong>{{ product.name }}</strong> from your catalog.</p>
        <div class="modal-actions">
          <button class="btn-delete" @click="doDelete" type="button">Yes, Delete It!</button>
          <button class="btn-cancel" @click="confirmDelete = false" type="button">Cancel</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Not found -->
  <div v-else class="pd-not-found a1">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    <p>Product not found</p>
    <RouterLink to="/products" class="btn pri">Back to Products</RouterLink>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { products } from '../data/mock'

const route = useRoute()
const router = useRouter()

const product = computed(() => products.find(p => p.sku === route.params.sku))

const isStarred = ref(false)
const showMore = ref(false)
const confirmDelete = ref(false)
const activeTab = ref('Overview')
const tabs = ['Overview', 'History', 'Stock']

// Stats
const statsCards = computed(() => [
  { label: 'Stock', val: formatInt(product.value?.stock), currency: false },
  { label: 'Reserved Stock', val: formatInt(product.value?.reservedStock), currency: false },
  { label: 'Income', val: formatMoney(product.value?.income), currency: true },
  { label: 'Expense', val: formatMoney(product.value?.expense), currency: true },
])

// Placeholder background
const placeholderStyle = computed(() => {
  const colors = ['#EBEEff','#EDFAF5','#FFF8ED','#EAF7F8']
  const idx = product.value ? product.value.name.charCodeAt(0) % colors.length : 0
  return { background: colors[idx] }
})

// ---- Barcode SVG ----
const barWidth = computed(() => (product.value?.barcode?.length || 13) * 4 + 20)
const barcodeBars = computed(() => {
  const code = product.value?.barcode || '0000000000000'
  const bars = []
  let x = 10
  for (let i = 0; i < code.length; i++) {
    const digit = parseInt(code[i]) || 0
    const w = digit % 3 === 0 ? 3 : digit % 2 === 0 ? 2 : 1.5
    bars.push({ x, w, dark: true })
    x += w + 1
    bars.push({ x, w: 1, dark: false })
    x += 2
  }
  bars.push({ x, w: 2, dark: true })
  return bars
})

// ---- Line Chart ----
const chartW = 500
const chartH = 80
const xLabels = ['Jan', 'Apr', 'Jul', 'Oct']
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']

const totalSales = computed(() => {
  if (!product.value) return 0
  return product.value.monthlySales.reduce((a, b) => a + b, 0)
})

const maxSales = computed(() => {
  if (!product.value) return 1
  return Math.max(...product.value.monthlySales, 1)
})

const yLabels = computed(() => {
  const mx = maxSales.value
  return [0, (mx * 0.25).toFixed(1), (mx * 0.5).toFixed(1), (mx * 0.75).toFixed(1), mx.toFixed(1)].reverse()
})

function chartXPos(i) {
  const step = chartW / 3
  return step * i + 30
}

const chartDots = computed(() => {
  if (!product.value) return []
  return product.value.monthlySales.map((v, i) => {
    const x = (chartW / 11) * i + 20
    const y = chartH - 16 - (v / maxSales.value) * (chartH - 24)
    return { x, y }
  })
})

const chartPoints = computed(() => {
  return chartDots.value.map(d => `${d.x},${d.y}`).join(' ')
})

// ---- Donut Chart ----
const donutColors = ['#134F88', '#11E3AB', '#49B8BF', '#D97706', '#CF1020']

const donutSegs = computed(() => {
  if (!product.value || product.value.stock === 0) return []
  const circ = 2 * Math.PI * 46
  let offset = 0
  const total = product.value.warehouseStock.reduce((a, w) => a + w.stock, 0) || 1
  return product.value.warehouseStock.map((wh, i) => {
    const pct = wh.stock / total
    const seg = {
      color: donutColors[i % donutColors.length],
      dash: `${pct * circ} ${circ}`,
      offset: -(offset * circ)
    }
    offset += pct
    return seg
  })
})

// ---- Stock bar ----
function stockBarPct(wh) {
  if (!product.value) return 0
  const max = Math.max(...product.value.warehouseStock.map(w => w.openingStock), 1)
  return Math.round((wh.stock / max) * 100)
}

function formatMoney(v) {
  try { return Number(v).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 0 }) } catch { return String(v) }
}
function formatInt(v) {
  try { return Number(v).toLocaleString() } catch { return String(v) }
}

function duplicateProduct() {
  showMore.value = false
  alert('Duplicate feature coming soon')
}
function printProduct() {
  showMore.value = false
  window.print()
}
function doDelete() {
  confirmDelete.value = false
  router.push('/products')
}
</script>

<style scoped>
.pd-root { display: flex; flex-direction: column; gap: 0; }

/* Top Bar */
.pd-topbar {
  display: flex; align-items: center; justify-content: space-between;
  margin-bottom: 20px; gap: 12px; flex-wrap: wrap;
}
.pd-topbar-left { display: flex; align-items: center; gap: 12px; flex: 1; min-width: 0; }
.pd-topbar-right { display: flex; align-items: center; gap: 8px; }

.pd-back-btn {
  display: flex; align-items: center; justify-content: center;
  width: 34px; height: 34px; border-radius: 9px;
  background: var(--bg); border: 1.5px solid var(--border);
  color: var(--text2); transition: all .15s; flex-shrink: 0;
}
.pd-back-btn:hover { background: var(--card); border-color: #134F88; color: #134F88; }
.pd-back-btn svg { width: 16px; height: 16px; stroke: currentColor; }

.pd-title {
  font-family: var(--font-display); font-size: 22px; font-weight: 700;
  color: #134F88; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

.pd-star-btn {
  background: none; border: none; cursor: pointer; padding: 4px;
  border-radius: 6px; transition: transform .15s;
}
.pd-star-btn:hover { transform: scale(1.2); }
.pd-star-btn svg { width: 20px; height: 20px; }

.pd-more-wrap { position: relative; }
.pd-more-btn {
  width: 34px; height: 34px; border-radius: 9px; background: var(--bg);
  border: 1.5px solid var(--border); cursor: pointer; display: flex; align-items: center; justify-content: center;
  transition: all .15s;
}
.pd-more-btn:hover { background: var(--card); border-color: #134F88; }
.pd-more-btn svg { width: 18px; height: 18px; stroke: var(--text2); }
.pd-more-menu {
  position: absolute; right: 0; top: calc(100% + 6px);
  background: var(--card); border: 1px solid var(--border); border-radius: 11px;
  box-shadow: 0 8px 24px rgba(2,29,165,.12); z-index: 100; min-width: 160px; overflow: hidden;
}
.pd-more-menu button {
  display: block; width: 100%; padding: 10px 16px; font-size: 13px;
  color: var(--text1); background: none; border: none; cursor: pointer; text-align: left; transition: background .12s;
}
.pd-more-menu button:hover { background: var(--bg); }
.pd-more-menu button.danger { color: var(--red); }
.pd-more-menu button.danger:hover { background: #FFF0F1; }
.menu-divider { height: 1px; background: var(--border); margin: 4px 0; }

/* Main Layout */
.pd-layout {
  display: grid;
  grid-template-columns: 280px 1fr;
  gap: 16px;
  align-items: start;
}
@media (max-width: 900px) { .pd-layout { grid-template-columns: 1fr; } }

/* Left Panel */
.pd-left { display: flex; flex-direction: column; gap: 14px; }

.pd-image-card {
  background: var(--card); border: 1px solid var(--border); border-radius: var(--r);
  overflow: hidden; box-shadow: var(--shadow-sm); position: relative;
}
.pd-image-wrap { width: 100%; aspect-ratio: 4/3; overflow: hidden; }
.pd-image-placeholder {
  width: 100%; height: 100%; display: flex; flex-direction: column;
  align-items: center; justify-content: center; gap: 8px;
  font-family: var(--font-display); font-size: 48px; font-weight: 700; color: #134F88; opacity: .4;
}
.pd-image { width: 100%; height: 100%; object-fit: cover; }
.pd-inactive-badge {
  position: absolute; top: 10px; right: 10px; background: #FFF0F1; color: var(--red);
  font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 20px;
}

.pd-info-card {
  background: var(--card); border: 1px solid var(--border); border-radius: var(--r);
  padding: 6px 18px; box-shadow: var(--shadow-sm);
}
.pd-info-row {
  display: flex; align-items: flex-start; justify-content: space-between;
  padding: 11px 0; gap: 8px;
}
.pd-info-col { flex-direction: column; gap: 8px; }
.pd-info-label { font-size: 11.5px; color: var(--text3); font-weight: 600; flex-shrink: 0; }
.pd-info-value { font-size: 13px; font-weight: 600; color: var(--text1); text-align: right; }
.pd-info-value.mono { font-family: var(--font-mono); }
.pd-info-value.price { color: #134F88; font-family: var(--font-mono); }
.sar-icon { font-size: 11px; margin-right: 2px; opacity: .7; }
.pd-info-divider { height: 1px; background: var(--border); margin: 0; }

/* Barcode */
.pd-barcode-wrap { display: flex; flex-direction: column; align-items: flex-start; gap: 4px; }
.pd-barcode-svg { width: 100%; height: 44px; }
.pd-barcode-num { font-family: var(--font-mono); font-size: 11px; color: var(--text2); letter-spacing: .1em; }
.mono { font-family: var(--font-mono); }

/* Right Panel */
.pd-right { display: flex; flex-direction: column; gap: 14px; }

/* Stats */
.pd-stats-row {
  display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px;
}
@media (max-width: 700px) { .pd-stats-row { grid-template-columns: repeat(2, 1fr); } }

.pd-stat {
  background: var(--card); border: 1px solid var(--border); border-radius: var(--r);
  padding: 20px 18px; text-align: center; box-shadow: var(--shadow-sm);
  transition: all .2s; cursor: default;
}
.pd-stat:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
.pd-stat-val {
  font-family: var(--font-mono); font-size: 28px; font-weight: 600;
  color: #134F88; letter-spacing: -.03em; line-height: 1;
}
.pd-stat-currency { font-size: 16px; opacity: .6; margin-right: 2px; }
.pd-stat-label { font-size: 11px; color: var(--text2); margin-top: 7px; font-weight: 500; }

/* Tabs Card */
.pd-tabs-card {
  background: var(--card); border: 1px solid var(--border); border-radius: var(--r);
  box-shadow: var(--shadow-sm); overflow: hidden;
}
.pd-tabs {
  display: flex; border-bottom: 1px solid var(--border);
  padding: 0 4px;
}
.pd-tab {
  padding: 14px 20px; font-size: 13px; font-weight: 600; color: var(--text2);
  background: none; border: none; cursor: pointer; transition: all .15s;
  border-bottom: 2px solid transparent; margin-bottom: -1px;
  white-space: nowrap;
}
.pd-tab.active { color: #134F88; border-bottom-color: #134F88; }
.pd-tab:hover:not(.active) { color: var(--text1); }

.pd-tab-content { padding: 22px 24px; }

/* Chart */
.pd-chart-section { margin-bottom: 28px; }
.pd-chart-hd { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 16px; gap: 12px; }
.pd-chart-title { font-family: var(--font-display); font-size: 14px; font-weight: 700; color: var(--text1); }
.pd-chart-sub { font-size: 11.5px; color: var(--text3); margin-top: 2px; }
.pd-chart-legend { display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--text2); }
.pd-legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
.pd-legend-val { font-family: var(--font-mono); font-weight: 700; color: var(--text1); margin-left: 4px; }
.pd-chart-wrap { overflow-x: auto; padding-bottom: 16px; }
.pd-line-chart { width: 100%; min-width: 320px; height: 100px; overflow: visible; }

/* Donut */
.pd-stock-section { }
.pd-donut-layout { display: flex; align-items: center; gap: 24px; flex-wrap: wrap; }
.pd-donut-wrap { flex-shrink: 0; }
.pd-donut-svg { width: 120px; height: 120px; }
.pd-donut-legend { flex: 1; display: flex; flex-direction: column; gap: 10px; min-width: 200px; }
.pd-donut-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
.pd-dl-left { display: flex; align-items: center; gap: 8px; }
.pd-dl-icon { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
.pd-dl-name { font-size: 12.5px; font-weight: 600; color: var(--text1); }
.pd-dl-reorder { font-size: 11.5px; color: var(--text3); display: flex; gap: 4px; }
.pd-dl-reorder-label { font-weight: 500; }
.pd-dl-reorder strong { color: var(--text2); font-family: var(--font-mono); }

/* Table */
.pd-table { width: 100%; border-collapse: collapse; }
.pd-table th {
  font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
  color: var(--text3); padding: 0 0 12px; text-align: left; border-bottom: 2px solid var(--border);
}
.pd-table th + th { padding-left: 16px; }
.pd-table td { padding: 12px 0; border-bottom: 1px solid #F2F4FC; font-size: 13px; vertical-align: middle; }
.pd-table td + td { padding-left: 16px; }
.pd-table tr:last-child td { border: none; }
.pd-table tr:hover td { background: #F7F9FF; }

.pd-doc-id { font-family: var(--font-mono); font-weight: 700; font-size: 12px; color: #134F88; }
.pd-type-badge { padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.type-sale { background: #EDFAF5; color: #0DB889; }
.type-purchase { background: #EBEEff; color: #134F88; }
.text-muted { color: var(--text2); }

.pd-wh-name { font-weight: 600; color: var(--text1); }
.pd-stock-cell { display: flex; flex-direction: column; gap: 4px; }
.pd-stock-bar-wrap { height: 4px; background: var(--border); border-radius: 4px; width: 80px; }
.pd-stock-bar { height: 100%; border-radius: 4px; background: linear-gradient(90deg, #134F88, #11E3AB); transition: width .3s; }
.pd-reorder-val { font-family: var(--font-mono); font-weight: 600; color: var(--text2); }
.pd-reorder-val.reorder-alert { color: var(--red); background: #FFF0F1; padding: 2px 8px; border-radius: 6px; }

.pd-pagination { font-size: 12px; color: var(--text3); margin-top: 14px; }

/* Empty state */
.pd-empty {
  display: flex; flex-direction: column; align-items: center; gap: 10px;
  padding: 40px 20px; color: var(--text3); text-align: center;
}
.pd-empty svg { width: 48px; height: 48px; stroke: var(--text3); }
.pd-empty p { font-weight: 600; color: var(--text2); font-size: 14px; }
.pd-empty span { font-size: 12px; }

/* Not found */
.pd-not-found {
  display: flex; flex-direction: column; align-items: center; gap: 16px;
  padding: 80px 20px; color: var(--text3);
}
.pd-not-found svg { width: 56px; height: 56px; stroke: var(--text3); }
.pd-not-found p { font-weight: 600; color: var(--text2); font-size: 16px; }

/* Modal */
.modal-backdrop {
  position: fixed; inset: 0; background: rgba(2,29,165,.18); backdrop-filter: blur(4px);
  display: flex; align-items: center; justify-content: center; z-index: 1000;
}
.modal-box {
  background: var(--card); border-radius: 18px; padding: 40px 36px; text-align: center;
  width: 100%; max-width: 420px; box-shadow: 0 24px 64px rgba(2,29,165,.2);
  animation: fadeUp .25s cubic-bezier(.22,1,.36,1);
}
.modal-icon-wrap { display: flex; justify-content: center; margin-bottom: 16px; }
.modal-icon { width: 56px; height: 56px; stroke: #D97706; }
.modal-title { font-family: var(--font-display); font-size: 20px; font-weight: 700; color: var(--text1); margin-bottom: 8px; }
.modal-sub { font-size: 13px; color: var(--text2); margin-bottom: 28px; }
.modal-actions { display: flex; gap: 10px; justify-content: center; }
.btn-delete { padding: 10px 24px; border-radius: 10px; background: var(--red); color: #fff; font-size: 14px; font-weight: 700; border: none; cursor: pointer; }
.btn-cancel { padding: 10px 24px; border-radius: 10px; background: var(--bg); color: var(--text2); font-size: 14px; font-weight: 600; border: 1px solid var(--border); cursor: pointer; }
</style>
