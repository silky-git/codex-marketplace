<template>
  <div class="df-wrap">
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div>
        <div class="ph-title">{{ isEdit ? 'Edit Deal' : 'Add Deal' }}</div>
        <div class="ph-sub">{{ isEdit ? 'Update deal information' : 'Create a new deal record' }}</div>
      </div>
    </div>

    <!-- ── Deal Details ── -->
    <div class="df-section a2">
      <div class="df-section-title">Deal Details</div>
      <div class="df-divider"></div>

      <!-- Row 1: Title · Choose Agents · Status -->
      <div class="df-grid3">
        <div class="df-field">
          <div class="df-label">Title <span class="df-req">*</span></div>
          <input v-model="form.title" class="df-input" type="text" placeholder="e.g. Manager" />
          <span v-if="errors.title" class="df-err">{{ errors.title }}</span>
        </div>

        <div class="df-field">
          <div class="df-label">Choose Agents <span class="df-req">*</span></div>
          <div class="df-agent-wrap">
            <div class="df-agent-preview" v-if="form.agentId">
              <div class="df-avatar" :style="{ background: agentColor(form.agentId) }">{{ agentInitials(form.agentId) }}</div>
            </div>
            <select v-model="form.agentId" class="df-input df-select">
              <option :value="null">Select agent</option>
              <option v-for="a in agents" :key="a.id" :value="a.id">{{ a.name }}</option>
            </select>
          </div>
          <span v-if="errors.agentId" class="df-err">{{ errors.agentId }}</span>
        </div>

        <div class="df-field">
          <div class="df-label">Status <span class="df-req">*</span></div>
          <select v-model="form.status" class="df-input df-select">
            <option v-for="s in DEAL_STATUSES" :key="s" :value="s">{{ s }}</option>
          </select>
          <span v-if="errors.status" class="df-err">{{ errors.status }}</span>
        </div>
      </div>

      <!-- Row 2: Leads (half width) -->
      <div class="df-grid-half">
        <div class="df-field">
          <div class="df-label">Leads <span class="df-req">*</span></div>
          <select v-model="form.lead" class="df-input df-select">
            <option value="">Select a lead</option>
            <option v-for="l in leads" :key="l.id" :value="l.name">{{ l.name }}</option>
          </select>
          <span v-if="errors.lead" class="df-err">{{ errors.lead }}</span>
        </div>
      </div>

      <!-- Row 3: Budget (half width) -->
      <div class="df-grid-half">
        <div class="df-field">
          <div class="df-label">Budget <span class="df-req">*</span></div>
          <div class="df-prefix-wrap">
            <span class="df-prefix">SAR</span>
            <input v-model.number="form.budget" class="df-input df-input-prefixed" type="number" min="0" placeholder="0.00" />
          </div>
          <span v-if="errors.budget" class="df-err">{{ errors.budget }}</span>
        </div>
      </div>
    </div>

    <!-- ── Form Fields ── -->
    <div class="df-section a3">
      <div class="df-section-title">Form Fields</div>
      <div class="df-divider"></div>

      <!-- Priority (half width) -->
      <div class="df-grid-half">
        <div class="df-field">
          <div class="df-label">Priority</div>
          <select v-model="form.priority" class="df-input df-select">
            <option value="">Priority</option>
            <option v-for="p in DEAL_PRIORITIES" :key="p" :value="p">{{ p }}</option>
          </select>
        </div>
      </div>

      <!-- Product (half width) -->
      <div class="df-grid-half">
        <div class="df-field">
          <div class="df-label">Product <span class="df-req">*</span></div>
          <input v-model="form.product" class="df-input" type="text" placeholder="Marketplace" />
          <span v-if="errors.product" class="df-err">{{ errors.product }}</span>
        </div>
      </div>

      <!-- Notes -->
      <div class="df-field" style="margin-top:8px;">
        <div class="df-label">Notes</div>
        <textarea v-model="form.notes" class="df-input df-textarea" rows="4" placeholder="Add notes about this deal..."></textarea>
      </div>
    </div>

    <!-- ── Footer ── -->
    <div class="df-footer a4">
      <button class="btn ghost" type="button" @click="cancel">Cancel</button>
      <button class="btn pri" type="button" @click="submit">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
        {{ isEdit ? 'Update' : 'Save' }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { dealsStore } from '../store/deals'
import { leadsStore } from '../store/leads'
import { agents } from '../data/leadsMock'
import { DEAL_STATUSES, DEAL_PRIORITIES, DEAL_PRODUCTS } from '../data/dealsMock'

const router = useRouter()
const route = useRoute()

const isEdit = computed(() => !!route.params.id && route.path.includes('/edit'))
const existing = computed(() => isEdit.value ? dealsStore.getById(route.params.id) : null)

const leads = computed(() => leadsStore.items)

function agentById(id) { return agents.find(a => a.id === id) }
function agentColor(id) { return agentById(id)?.color || '#134F88' }
function agentInitials(id) { return agentById(id)?.initials || '?' }

const defaultForm = () => ({
  title: '',
  agentId: agents[0]?.id || null,
  status: 'OPEN',
  lead: '',
  budget: null,
  priority: '',
  product: '',
  notes: '',
})

const form = reactive(existing.value ? { ...defaultForm(), ...existing.value } : defaultForm())
const errors = reactive({ title: '', agentId: '', status: '', lead: '', budget: '', product: '' })

function validate() {
  errors.title   = form.title.trim()         ? '' : 'Title is required'
  errors.agentId = form.agentId              ? '' : 'Agent is required'
  errors.status  = form.status               ? '' : 'Status is required'
  errors.lead    = form.lead                 ? '' : 'Lead is required'
  errors.budget  = form.budget !== null && form.budget !== undefined && form.budget !== '' ? '' : 'Budget is required'
  errors.product = form.product.trim()       ? '' : 'Product is required'
  return !errors.title && !errors.agentId && !errors.status && !errors.lead && !errors.budget && !errors.product
}

function submit() {
  if (!validate()) return
  if (isEdit.value) {
    dealsStore.update(Number(route.params.id), { ...form })
  } else {
    dealsStore.add({ ...form })
  }
  router.push('/deals')
}

function cancel() { router.push('/deals') }
</script>

<style scoped>
.df-wrap { max-width: 960px; padding-bottom: 60px; }

.df-section {
  background: var(--card); border: 1px solid var(--border); border-radius: 14px;
  padding: 24px 28px; margin-bottom: 18px;
  box-shadow: 0 1px 4px rgba(0,0,0,.04);
}
.df-section-title {
  font-family: var(--font-display); font-size: 18px; font-weight: 700;
  color: var(--blue-mid); margin-bottom: 14px;
}
.df-divider { border: none; border-top: 1px solid var(--border); margin-bottom: 22px; }

.df-grid3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px 24px; margin-bottom: 20px; }
.df-grid-half { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 24px; margin-bottom: 20px; }
@media (max-width: 860px) { .df-grid3 { grid-template-columns: 1fr 1fr; } }
@media (max-width: 600px) { .df-grid3, .df-grid-half { grid-template-columns: 1fr; } }

.df-field { display: flex; flex-direction: column; gap: 6px; }
.df-label { font-size: 13px; font-weight: 600; color: var(--text2); }
.df-req { color: #e53935; }
.df-err { font-size: 11.5px; color: #CF1020; margin-top: 1px; }

.df-input {
  height: 44px; border-radius: 10px; border: 1px solid var(--border);
  background: #fff; padding: 0 13px; font-size: 14px; color: var(--text1);
  outline: none; font-family: var(--font-body); width: 100%; box-sizing: border-box;
  transition: border-color .18s, box-shadow .18s;
}
.df-input:focus { border-color: rgba(19,79,136,.45); box-shadow: 0 0 0 3px rgba(19,79,136,.1); }
.df-select {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23888' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
  background-repeat: no-repeat; background-position: right 12px center;
  background-color: #fff; padding-right: 36px; cursor: pointer;
}
.df-textarea { height: auto; padding: 12px 13px; resize: vertical; min-height: 100px; }

/* Agent selector with avatar */
.df-agent-wrap { display: flex; align-items: center; gap: 8px; border: 1px solid var(--border); border-radius: 10px; background: #fff; padding: 0 8px 0 6px; height: 44px; box-sizing: border-box; transition: border-color .18s, box-shadow .18s; }
.df-agent-wrap:focus-within { border-color: rgba(19,79,136,.45); box-shadow: 0 0 0 3px rgba(19,79,136,.1); }
.df-agent-preview { flex-shrink: 0; }
.df-avatar { width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700; color: #fff; }
.df-agent-wrap .df-input { border: none; box-shadow: none; padding-left: 4px; flex: 1; height: 42px; }
.df-agent-wrap .df-input:focus { box-shadow: none; border-color: transparent; }

/* Budget prefix */
.df-prefix-wrap { position: relative; display: flex; align-items: center; }
.df-prefix { position: absolute; left: 13px; font-size: 13px; font-weight: 700; color: var(--text3); pointer-events: none; z-index: 1; }
.df-input-prefixed { padding-left: 50px; }

/* Footer */
.df-footer { display: flex; justify-content: flex-end; gap: 10px; align-items: center; padding-top: 8px; }
</style>
