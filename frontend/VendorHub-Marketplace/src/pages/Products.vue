<template>
  <div>
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div>
        <div class="ph-title">{{ tr('products') }}</div>
        <div class="ph-sub">{{ tr('productsSub') }}</div>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <button class="btn ghost" type="button">{{ tr('export') }}</button>
        <RouterLink to="/products/new" class="btn pri">{{ tr('new') }}</RouterLink>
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
            <option value="inactive">{{ tr('inactive') }}</option>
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
              <th>{{ tr('doc') }}</th>
              <th>{{ tr('category') }}</th>
              <th>{{ tr('price') }}</th>
              <th>{{ tr('stock') }}</th>
              <th>{{ tr('status') }}</th>
              <th>{{ tr('actions') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="p in filtered" :key="p.sku">
              <td>
                <div class="pc">
                  <div class="pic" :style="productPicStyle(p)">
                    <span v-if="!p.image">{{ p.name[0] }}</span>
                    <img v-else :src="p.image" :alt="p.name" style="width:100%;height:100%;object-fit:cover;border-radius:9px;" />
                  </div>
                  <div>
                    <RouterLink :to="'/products/'+p.sku" class="pnm pnm-link">{{ p.name }}</RouterLink>
                    <div class="psk">{{ p.sku }}</div>
                  </div>
                </div>
              </td>
              <td>{{ p.category }}</td>
              <td style="font-family:var(--font-mono);font-weight:700;">SR {{ formatMoney(p.price) }}</td>
              <td style="font-family:var(--font-mono);font-weight:700;">{{ formatInt(p.stock) }}</td>
              <td>
                <span class="tg" :class="p.status === 'active' ? 'up' : 'neu'">{{ p.status === 'active' ? tr('active') : tr('inactive') }}</span>
              </td>
              <td>
                <div class="row-actions">
                  <button class="icon-btn" type="button" :aria-label="tr('view')" @click="$router.push('/products/'+p.sku)">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                  <button class="icon-btn" type="button" :aria-label="tr('edit')" @click="$router.push('/products/'+p.sku+'/edit')">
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
import { products as allProducts } from '../data/mock'

function tr(k){ return t(lang.value, k) }

const q = ref('')
const status = ref('all')

const filtered = computed(() => {
  const s = q.value.trim().toLowerCase()
  return allProducts.filter(p => {
    const match = !s || (p.name + ' ' + p.sku + ' ' + p.category).toLowerCase().includes(s)
    const st = status.value === 'all' || p.status === status.value
    return match && st
  })
})

function formatMoney(v){
  try { return Number(v).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 }) } catch { return String(v) }
}
function formatInt(v){
  try { return Number(v).toLocaleString() } catch { return String(v) }
}

const picColors = ['#EBEEff','#EDFAF5','#FFF8ED','#FFF0F1','#EAF7F8','#F2F4FB']
function productPicStyle(p) {
  const idx = p.name.charCodeAt(0) % picColors.length
  return { background: picColors[idx], display: 'flex', alignItems: 'center', justifyContent: 'center', fontWeight: 700, fontSize: '15px', color: '#134F88', borderRadius: '9px' }
}

</script>

<style scoped>
.pnm-link {
  text-decoration: none;
  color: var(--text1);
  font-weight: 600;
  transition: color .15s;
}
.pnm-link:hover {
  color: #134F88;
  text-decoration: underline;
}
</style>
