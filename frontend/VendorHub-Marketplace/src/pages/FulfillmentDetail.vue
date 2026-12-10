<template>
  <div v-if="item" class="fd-root">
    <div class="grad-bar a1"></div>

    <!-- Title Row -->
    <div class="fd-title-row a1">
      <div class="fd-title-left">
        <RouterLink to="/fulfillment" class="fd-back">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
        </RouterLink>
        <h1 class="fd-title">{{ tr('fulfillment') }}: {{ item.name }}</h1>
        <span class="fd-badge" :class="statusCls(item.status)">{{ statusLabel(item.status) }}</span>
      </div>
    </div>

    <!-- Two-column layout -->
    <div class="fd-layout a2">

      <!-- LEFT SIDEBAR -->
      <div class="fd-sidebar">

        <!-- Step: Overview -->
        <div class="fd-step">
          <div class="fd-step-hd" @click="toggleStep('overview')">
            <span class="fd-step-title">{{ tr('overview') || 'Overview' }}</span>
            <svg class="fd-chevron" :class="{open:openSteps.overview}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.overview" class="fd-step-body">
            <div class="fd-info-grid">
              <div class="fd-info-row">
                <span class="fd-lbl">{{ tr('warehouse') }}</span>
                <span class="fd-val">{{ item.warehouse?.name || '—' }}</span>
              </div>
              <div class="fd-info-row">
                <span class="fd-lbl">{{ tr('date') }}</span>
                <span class="fd-val">{{ fmtDate(item.created_at) }}</span>
              </div>
              <div v-if="item.prepare_date" class="fd-info-row">
                <span class="fd-lbl">{{ tr('prepareDate') || 'Prepare Date' }}</span>
                <span class="fd-val">{{ fmtDate(item.prepare_date) }}</span>
              </div>
              <div v-if="item.delivery_type" class="fd-info-row">
                <span class="fd-lbl">{{ tr('deliveryType') || 'Delivery Type' }}</span>
                <span class="fd-val">{{ item.delivery_type }}</span>
              </div>
              <div v-if="item.carrier" class="fd-info-row">
                <span class="fd-lbl">{{ tr('carrier') || 'Carrier' }}</span>
                <span class="fd-val">{{ item.carrier }}</span>
              </div>
              <div v-if="item.tracking_number" class="fd-info-row">
                <span class="fd-lbl">{{ tr('trackingNumber') || 'Tracking #' }}</span>
                <span class="fd-val mono">{{ item.tracking_number }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Step: Source Document -->
        <div v-if="item.document" class="fd-step">
          <div class="fd-step-hd" @click="toggleStep('doc')">
            <span class="fd-step-title">{{ tr('sourceDocument') || 'Source Document' }}</span>
            <svg class="fd-chevron" :class="{open:openSteps.doc}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.doc" class="fd-step-body">
            <div class="fd-info-grid">
              <div class="fd-info-row">
                <span class="fd-lbl">{{ tr('doc') }}</span>
                <span class="fd-val mono">{{ item.document.document_number }}</span>
              </div>
              <div class="fd-info-row">
                <span class="fd-lbl">{{ tr('type') }}</span>
                <span class="fd-val">{{ docTypePretty }}</span>
              </div>
              <div class="fd-info-row">
                <span class="fd-lbl">{{ tr('status') }}</span>
                <span class="fd-val">{{ item.document.status }}</span>
              </div>
              <div v-if="item.document.contact_name" class="fd-info-row">
                <span class="fd-lbl">{{ tr('customer') || 'Contact' }}</span>
                <span class="fd-val">{{ item.document.contact_name }}</span>
              </div>
              <div v-if="item.document.amount" class="fd-info-row">
                <span class="fd-lbl">{{ tr('amount') }}</span>
                <span class="fd-val mono">{{ item.document.currency_code || 'SAR' }} {{ fmtMoney(item.document.amount) }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Step: Actions / Permissions -->
        <div class="fd-step">
          <div class="fd-step-hd" @click="toggleStep('actions')">
            <span class="fd-step-title">{{ tr('actions') }}</span>
            <svg class="fd-chevron" :class="{open:openSteps.actions}" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
          </div>
          <div v-if="openSteps.actions" class="fd-step-body">
            <div v-if="noActions" class="fd-step-desc">No actions available for this fulfillment.</div>
            <div v-else class="fd-action-btns">
              <button v-if="item.permissions?.can_be_ready_to_pick" class="btn pri sm" type="button">Mark Ready to Pick</button>
              <button v-if="item.permissions?.can_be_picked" class="btn pri sm" type="button">Mark Picked</button>
              <button v-if="item.permissions?.can_be_ready_to_pack" class="btn pri sm" type="button">Mark Ready to Pack</button>
              <button v-if="item.permissions?.can_be_packed" class="btn pri sm" type="button">Mark Packed</button>
              <button v-if="item.permissions?.can_be_ready_to_ship" class="btn pri sm" type="button">Mark Ready to Ship</button>
              <button v-if="item.permissions?.can_be_shipped" class="btn pri sm" type="button">Mark Shipped</button>
            </div>
          </div>
        </div>

      </div><!-- /sidebar -->

      <!-- RIGHT CONTENT -->
      <div class="fd-content">

        <!-- Items Card -->
        <div class="fd-card">
          <div class="fd-card-hd">
            <h2 class="fd-card-title">{{ tr('items') || 'Items' }}</h2>
            <span class="chip"><span class="dot"></span>{{ (item.items||[]).length }} {{ tr('itemsLabel') }}</span>
          </div>
          <div class="tbl-wrap">
            <table>
              <thead>
                <tr>
                  <th style="width:40px;">#</th>
                  <th>{{ tr('item') || 'Item' }}</th>
                  <th>{{ tr('location') || 'Location' }}</th>
                  <th>{{ tr('qty') || 'Qty' }}</th>
                  <th>{{ tr('picked') || 'Picked' }}</th>
                  <th>{{ tr('status') }}</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="!(item.items||[]).length">
                  <td colspan="6" style="text-align:center;padding:32px;color:var(--text3);">No items</td>
                </tr>
                <tr v-for="(fi, idx) in item.items" :key="fi.id">
                  <td style="text-align:center;">{{ idx+1 }}</td>
                  <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                      <img v-if="fi.image" :src="fi.image" :alt="fi.name" style="width:32px;height:32px;border-radius:6px;object-fit:cover;border:1px solid var(--border);">
                      <div>
                        <div style="font-weight:600;">{{ fi.name }}</div>
                        <div v-if="fi.barcode" style="font-size:10px;color:var(--text3);font-family:var(--font-mono);">{{ fi.barcode }}</div>
                      </div>
                    </div>
                  </td>
                  <td>{{ fi.location_name || '—' }}</td>
                  <td class="mono" style="text-align:center;">{{ fi.quantity }}</td>
                  <td class="mono" style="text-align:center;">{{ fi.picked_quantity }}</td>
                  <td><span class="tg" :class="statusCls(fi.status)">{{ fi.status || '—' }}</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pack Units Card -->
        <div v-if="(item.pack_units||[]).length" class="fd-card">
          <div class="fd-card-hd">
            <h2 class="fd-card-title">{{ tr('packUnits') || 'Pack Units' }}</h2>
            <span class="chip"><span class="dot"></span>{{ item.pack_units.length }}</span>
          </div>
          <div class="fd-pack-list">
            <div v-for="pack in item.pack_units" :key="pack.id" class="fd-pack">
              <div class="fd-pack-hd">
                <strong>{{ pack.name || 'Pack #' + pack.id }}</strong>
                <span class="tg" :class="pack.is_packed ? 'st-packed' : 'st-picking'">{{ pack.is_packed ? 'Packed' : 'Pending' }}</span>
              </div>
              <div class="fd-pack-meta">
                <span>UOM: <b>{{ pack.uom }}</b></span>
                <span>Qty: <b>{{ pack.quantity }}</b></span>
                <span v-if="pack.weight">Weight: <b>{{ pack.weight }}</b></span>
                <span v-if="pack.is_fragile">⚠ Fragile</span>
              </div>
              <div v-if="pack.items?.length" class="fd-pack-items">
                <div v-for="pi in pack.items" :key="pi.id" class="fd-pack-item">
                  <span>{{ pi.item_name }}</span>
                  <span class="mono">× {{ pi.quantity }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Timeline -->
        <div v-if="(item.timelines||[]).length" class="fd-card">
          <div class="fd-card-hd">
            <h2 class="fd-card-title">{{ tr('timeline') || 'Timeline' }}</h2>
          </div>
          <div class="fd-timeline">
            <div v-for="(ev,i) in item.timelines" :key="i" class="fd-tl-item">
              <div class="fd-tl-dot"></div>
              <div>
                <div style="font-size:13px;">{{ ev.description || ev.message }}</div>
                <div style="font-size:11px;color:var(--text3);margin-top:2px;">{{ fmtDate(ev.created_at) }}</div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Not Found -->
  <div v-else class="fd-notfound a1">
    <p>Fulfillment not found.</p>
    <RouterLink to="/fulfillment" class="btn pri">Back to Fulfillments</RouterLink>
  </div>
</template>

<script setup>
import { computed, reactive, ref } from 'vue'
import { useRoute } from 'vue-router'
import { t } from '../i18n'
import { lang } from '../store/lang'
import { fulfillmentDetails } from '../data/mock'

function tr(k){ return t(lang.value, k) }

const route = useRoute()
const item = computed(() => {
  const id = Number(route.params.id)
  return fulfillmentDetails.find(f => f.id === id) || null
})

const openSteps = reactive({ overview: true, doc: true, actions: true })
function toggleStep(k) { openSteps[k] = !openSteps[k] }

const docTypePretty = computed(() => {
  if (!item.value?.document) return '—'
  const map = { 'sales-order': 'Sales Order', 'purchase-order': 'Purchase Order', 'transfer-order': 'Transfer Order' }
  return map[item.value.document.type] || item.value.document.type || '—'
})

const noActions = computed(() => {
  const p = item.value?.permissions
  if (!p) return true
  return !p.can_be_picked && !p.can_be_ready_to_pick
    && !p.can_be_packed && !p.can_be_ready_to_pack
    && !p.can_be_shipped && !p.can_be_ready_to_ship
})

function statusLabel(s) {
  const map = {
    picking: 'Picking', ready_picking: 'Ready Picking', packed: 'Packed',
    ready_packing: 'Ready Packing', ready_shipping: 'Ready Shipping',
    shipped: 'Shipped', fulfilled: 'Fulfilled', receiving: 'Receiving', picked: 'Picked'
  }
  return map[(s||'').toLowerCase()] || s || '—'
}

function statusCls(s) {
  const map = {
    picking: 'st-picking', ready_picking: 'st-ready-pick', packed: 'st-packed',
    ready_shipping: 'st-ready-ship', shipped: 'st-shipped', fulfilled: 'st-fulfilled',
    receiving: 'st-receiving', ready_packing: 'st-ready-pack', picked: 'st-packed'
  }
  return map[(s||'').toLowerCase()] || 'neu'
}

function fmtDate(d) {
  if (!d) return '—'
  try { return new Date(d).toLocaleDateString('en-GB',{year:'numeric',month:'short',day:'numeric'}) } catch { return d }
}
function fmtMoney(v) {
  try { return Number(v).toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2}) } catch { return String(v) }
}
</script>

<style scoped>
.fd-root{display:flex;flex-direction:column;}

/* Title */
.fd-title-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;gap:12px;flex-wrap:wrap;}
.fd-title-left{display:flex;align-items:center;gap:12px;flex-wrap:wrap;}
.fd-back{display:flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;background:var(--bg);border:1.5px solid var(--border);flex-shrink:0;transition:all .15s;}
.fd-back:hover{border-color:#134F88;}
.fd-back svg{width:14px;height:14px;stroke:#134F88;}
.fd-title{font-family:var(--font-display);font-size:20px;font-weight:700;color:#134F88;}
.fd-badge{padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;}

/* Layout */
.fd-layout{display:grid;grid-template-columns:280px 1fr;gap:20px;align-items:start;}
@media(max-width:900px){.fd-layout{grid-template-columns:1fr;}}

/* Sidebar */
.fd-sidebar{background:var(--card);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow-sm);overflow:hidden;position:sticky;top:20px;}
.fd-step{border-bottom:1px solid var(--border);}
.fd-step:last-child{border-bottom:none;}
.fd-step-hd{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;cursor:pointer;user-select:none;transition:background .12s;}
.fd-step-hd:hover{background:var(--bg);}
.fd-step-title{font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--text1);}
.fd-chevron{width:16px;height:16px;stroke:var(--text3);transition:transform .2s;transform:rotate(180deg);}
.fd-chevron.open{transform:rotate(0deg);}
.fd-step-body{padding:4px 18px 16px;}
.fd-step-desc{font-size:12.5px;color:var(--text3);}

/* Info grid */
.fd-info-grid{display:flex;flex-direction:column;gap:7px;}
.fd-info-row{display:flex;justify-content:space-between;gap:12px;font-size:12.5px;}
.fd-lbl{color:var(--text2);}
.fd-val{font-weight:600;color:var(--text1);text-align:right;}

/* Actions */
.fd-action-btns{display:flex;flex-wrap:wrap;gap:8px;}
.btn.sm{padding:6px 14px;font-size:12px;}

/* Content */
.fd-content{display:flex;flex-direction:column;gap:20px;}
.fd-card{background:var(--card);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow-sm);overflow:hidden;}
.fd-card-hd{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border);}
.fd-card-title{font-family:var(--font-display);font-size:15px;font-weight:700;color:var(--text1);}

/* Pack units */
.fd-pack-list{display:flex;flex-direction:column;}
.fd-pack{padding:16px 20px;border-bottom:1px solid #F2F4FC;}
.fd-pack:last-child{border-bottom:none;}
.fd-pack-hd{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:8px;}
.fd-pack-meta{display:flex;gap:16px;flex-wrap:wrap;font-size:12px;color:var(--text2);margin-bottom:8px;}
.fd-pack-meta b{color:var(--text1);}
.fd-pack-items{display:flex;flex-direction:column;gap:4px;}
.fd-pack-item{display:flex;justify-content:space-between;padding:6px 12px;background:var(--bg);border-radius:8px;font-size:12.5px;}

/* Timeline */
.fd-timeline{padding:16px 20px;}
.fd-tl-item{display:flex;gap:12px;padding-bottom:16px;position:relative;}
.fd-tl-item:last-child{padding-bottom:0;}
.fd-tl-item:not(:last-child)::before{content:'';position:absolute;left:5px;top:14px;bottom:0;width:2px;background:var(--border);}
.fd-tl-dot{width:12px;height:12px;border-radius:50%;background:#134F88;flex-shrink:0;margin-top:2px;}

/* Status badges */
.tg{display:inline-flex;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;white-space:nowrap;}
.neu{background:var(--bg);color:var(--text2);}
.st-picking{background:#eef2ff;color:#4f46e5;}
.st-ready-pick{background:#e0e7ff;color:#3730a3;}
.st-packed{background:#ecfdf5;color:#059669;}
.st-ready-pack{background:#d1fae5;color:#047857;}
.st-ready-ship{background:#dbeafe;color:#1d4ed8;}
.st-shipped{background:#eff6ff;color:#1d4ed8;}
.st-fulfilled{background:#ecfdf5;color:#0d9488;}
.st-receiving{background:#fff7ed;color:#c2410c;}

.fd-notfound{display:flex;flex-direction:column;align-items:center;gap:16px;padding:80px 20px;color:var(--text3);}
.mono{font-family:var(--font-mono);}
</style>
