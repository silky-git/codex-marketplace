<template>
  <div>
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div>
        <div class="ph-title">{{ tr('warehouses') }}</div>
        <div class="ph-sub">{{ tr('warehousesSub') }}</div>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <button class="btn ghost" type="button">{{ tr('export') }}</button>
        <RouterLink to="/warehouses/new" class="btn pri">{{ tr('new') }}</RouterLink>
      </div>
    </div>

    <div class="card a2">
      <div class="toolbar">
        <div class="tool-left">
          <div class="in">
            <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M20 20l-3.2-3.2" stroke-width="2"/></svg>
            <input v-model="q" :placeholder="tr('searchRecords')" />
          </div>
          <select v-model="status" class="sel2" aria-label="Status">
            <option value="all">{{ tr('all') }}</option>
            <option value="active">{{ tr('active') }}</option>
          </select>
        </div>
        <div class="tool-right">
          <span class="chip"><span class="dot" aria-hidden="true"></span>{{ filtered.length }} {{ tr('itemsLabel') }}</span>
        </div>
      </div>

      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th>{{ tr('warehouse') }}</th>
              <th>{{ tr('city') }}</th>
              <th>{{ tr('bins') }}</th>
              <th>{{ tr('capacity') }}</th>
              <th>{{ tr('status') }}</th>
              <th>{{ tr('actions') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="w in filtered" :key="w.code">
              <td>
                <div class="pc">
                  <div class="wh-av" :style="whAvStyle(w)">{{ w.name.split(' ').map(x=>x[0]).join('').slice(0,2) }}</div>
                  <div>
                    <RouterLink :to="'/warehouses/'+w.code" class="pnm pnm-link">{{ w.name }}</RouterLink>
                    <div class="psk">{{ w.code }}</div>
                  </div>
                </div>
              </td>
              <td>{{ w.city }}</td>
              <td style="font-family:var(--font-mono);font-weight:700;">{{ w.bins }}</td>
              <td>
                <div style="display:flex;align-items:center;gap:10px;justify-content:flex-end;">
                  <div style="width:120px;height:6px;background:#EEF1F8;border-radius:6px;overflow:hidden;">
                    <div :style="{ width: w.capacityPct + '%', height: '100%', background: w.capacityPct > 75 ? 'var(--red)' : 'linear-gradient(90deg,var(--mint),var(--teal-blue))' }"></div>
                  </div>
                  <div style="font-family:var(--font-mono);font-weight:700;min-width:44px;text-align:end;">{{ w.capacityPct }}%</div>
                </div>
              </td>
              <td>
                <span class="tg up">{{ tr('active') }}</span>
              </td>
              <td>
                <div class="row-actions">
                  <button class="icon-btn" type="button" :aria-label="tr('view')" @click="$router.push('/warehouses/'+w.code)">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                  <button class="icon-btn" type="button" :aria-label="tr('edit')" @click="$router.push('/warehouses/'+w.code+'/edit')">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                  </button>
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
import { computed, ref } from 'vue'
import { t } from '../i18n'
import { lang } from '../store/lang'
import { warehouses as allWarehouses } from '../data/mock'

function tr(k){ return t(lang.value, k) }

const q = ref('')
const status = ref('all')

const filtered = computed(() => {
  const s = q.value.trim().toLowerCase()
  return allWarehouses.filter(w => {
    const match = !s || (w.name + ' ' + w.code + ' ' + w.city).toLowerCase().includes(s)
    const st = status.value === 'all' || w.status === status.value
    return match && st
  })
})

const avColors = ['#EBEEff','#EDFAF5','#EAF7F8','#FFF8ED']
function whAvStyle(w) {
  const idx = w.name.charCodeAt(0) % avColors.length
  return { background: avColors[idx], color: '#134F88', fontWeight: 700, fontSize: '12px',
    width: '34px', height: '34px', borderRadius: '9px', display: 'flex',
    alignItems: 'center', justifyContent: 'center', flexShrink: 0 }
}
</script>

<style scoped>
.wh-av { width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:#134F88;flex-shrink:0; }
.pnm-link { text-decoration:none;color:var(--text1);font-weight:600;transition:color .15s; }
.pnm-link:hover { color:#134F88;text-decoration:underline; }
</style>
