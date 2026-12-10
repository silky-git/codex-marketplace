<template>
  <div>
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div>
        <div class="ph-title">{{ tr('creditNotes') }}</div>
        <div class="ph-sub">{{ tr('creditNotesSub') }}</div>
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
          <select v-model="status" class="sel2" aria-label="Status">
            <option value="all">{{ tr('all') }}</option>
            <option value="pending">{{ tr('pending') }}</option>
            <option value="approved">{{ tr('approved') }}</option>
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
              <th>{{ tr('customer') }}</th>
              <th>{{ tr('date') }}</th>
              <th>{{ tr('amount') }}</th>
              <th>{{ tr('status') }}</th>
              <th>{{ tr('actions') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="r in filtered" :key="r.no">
              <td style="font-family:var(--font-mono);font-weight:800;">{{ r.no }}</td>
              <td>{{ r.customer }}</td>
              <td style="font-family:var(--font-mono);color:var(--text2);">{{ r.date }}</td>
              <td style="font-family:var(--font-mono);font-weight:800;">SR {{ formatMoney(r.amount) }}</td>
              <td>
                <span class="tg" :class="r.status === 'approved' ? 'up' : 'neu'">{{ r.status === 'approved' ? tr('approved') : tr('pending') }}</span>
              </td>
              <td>
                <div class="row-actions">
                  <button class="icon-btn" type="button" :aria-label="tr('view')">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                  <button class="icon-btn" type="button" :aria-label="tr('edit')">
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
import { creditNotes as all } from '../data/mock'

function tr(k){ return t(lang.value, k) }

const q = ref('')
const status = ref('all')

const filtered = computed(() => {
  const s = q.value.trim().toLowerCase()
  return all.filter(r => {
    const match = !s || (r.no + ' ' + r.customer).toLowerCase().includes(s)
    const st = status.value === 'all' || r.status === status.value
    return match && st
  })
})

function formatMoney(v){
  try { return Number(v).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 }) } catch { return String(v) }
}
</script>
