<template>
  <div class="lf-wrap">
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div>
        <div class="ph-title">{{ isEdit ? 'Edit Lead' : 'Add Lead' }}</div>
        <div class="ph-sub">{{ isEdit ? 'Update lead information' : 'Create a new lead record' }}</div>
      </div>
    </div>

    <!-- ── Lead Details ── -->
    <div class="lf-section a2">
      <div class="lf-section-title">Lead Details</div>
      <div class="lf-divider"></div>

      <!-- Row 1: Lead Type (full width on its own) -->
      <div class="lf-row-1">
        <div class="lf-field">
          <div class="lf-label">Lead Type</div>
          <select v-model="form.type" class="lf-input lf-select">
            <option v-for="t in LEAD_TYPES" :key="t" :value="t">{{ t }}</option>
          </select>
        </div>
      </div>

      <!-- Row 2: Name · Email · Mobile -->
      <div class="lf-grid3">
        <div class="lf-field">
          <div class="lf-label">Lead Name <span class="lf-req">*</span></div>
          <input v-model="form.name" class="lf-input" type="text" placeholder="e.g. John Doe" />
          <span v-if="errors.name" class="lf-err">{{ errors.name }}</span>
        </div>
        <div class="lf-field">
          <div class="lf-label">Lead Email</div>
          <input v-model="form.email" class="lf-input" type="email" placeholder="e.g. johndoe@example.com" />
        </div>
        <div class="lf-field">
          <div class="lf-label">Mobile</div>
          <input v-model="form.mobile" class="lf-input" type="tel" placeholder="e.g. 987654321" />
        </div>
      </div>

      <!-- Row 3: Agents · Lead Source · Lead Category -->
      <div class="lf-grid3">
        <div class="lf-field">
          <div class="lf-label">Choose Agents <span class="lf-req">*</span></div>
          <div class="lf-agent-row">
            <div class="lf-agent-sel-wrap">
              <div class="lf-avatar" :style="{ background: agentColor(form.agentId) }">{{ agentInitials(form.agentId) }}</div>
              <select v-model="form.agentId" class="lf-input lf-select lf-select-agent">
                <option v-for="a in agents" :key="a.id" :value="a.id">{{ a.name }}</option>
              </select>
            </div>
            <button class="lf-add-btn" type="button">Add</button>
          </div>
        </div>
        <div class="lf-field">
          <div class="lf-label">Lead Source <span class="lf-req">*</span></div>
          <div style="display:flex;gap:6px;">
            <select v-model="form.leadSource" class="lf-input lf-select" style="flex:1;">
              <option v-for="s in LEAD_SOURCES" :key="s" :value="s">{{ s }}</option>
            </select>
            <button class="lf-add-btn" type="button">Add</button>
          </div>
          <span v-if="errors.leadSource" class="lf-err">{{ errors.leadSource }}</span>
        </div>
        <div class="lf-field">
          <div class="lf-label">Lead Category <span class="lf-req">*</span></div>
          <div style="display:flex;gap:6px;">
            <select v-model="form.leadCategory" class="lf-input lf-select" style="flex:1;">
              <option v-for="c in LEAD_CATEGORIES" :key="c" :value="c">{{ c }}</option>
            </select>
            <button class="lf-add-btn" type="button">Add</button>
          </div>
          <span v-if="errors.leadCategory" class="lf-err">{{ errors.leadCategory }}</span>
        </div>
      </div>

      <!-- Row 4: Lead Value · Allow Follow Up · Status -->
      <div class="lf-grid3">
        <div class="lf-field">
          <div class="lf-label">Lead Value</div>
          <input v-model.number="form.leadValue" class="lf-input" type="number" placeholder="0" />
        </div>
        <div class="lf-field">
          <div class="lf-label">Allow Follow Up</div>
          <select v-model="form.allowFollowUp" class="lf-input lf-select">
            <option value="Yes">Yes</option>
            <option value="No">No</option>
          </select>
        </div>
        <div class="lf-field">
          <div class="lf-label">Status</div>
          <select v-model="form.status" class="lf-input lf-select">
            <option v-for="s in STATUSES" :key="s" :value="s">{{ s }}</option>
          </select>
        </div>
      </div>

      <!-- Row 5: Lead Owner -->
      <div class="lf-grid3">
        <div class="lf-field">
          <div class="lf-label">Lead Owner</div>
          <div class="lf-agent-row">
            <div class="lf-agent-sel-wrap">
              <div class="lf-avatar" v-if="form.ownerId" :style="{ background: agentColor(form.ownerId) }">{{ agentInitials(form.ownerId) }}</div>
              <select v-model="form.ownerId" class="lf-input lf-select lf-select-agent">
                <option :value="null">--</option>
                <option v-for="a in agents" :key="a.id" :value="a.id">{{ a.name }}</option>
              </select>
            </div>
            <button class="lf-add-btn" type="button">Add</button>
          </div>
        </div>
      </div>

      <!-- Note -->
      <div class="lf-field" style="margin-top:16px;">
        <div class="lf-label">Note</div>
        <div class="lf-note-editor">
          <div class="lf-note-toolbar">
            <select class="lf-note-style"><option>Normal</option><option>Heading 1</option><option>Heading 2</option></select>
            <div class="lf-note-sep"></div>
            <button type="button" title="Bullet list"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="9" y1="6" x2="20" y2="6"/><line x1="9" y1="12" x2="20" y2="12"/><line x1="9" y1="18" x2="20" y2="18"/><circle cx="4" cy="6" r="1" fill="currentColor"/><circle cx="4" cy="12" r="1" fill="currentColor"/><circle cx="4" cy="18" r="1" fill="currentColor"/></svg></button>
            <button type="button" title="Ordered list"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/><path d="M4 6h1v4"/><path d="M4 10h2"/><path d="M6 18H4c0-1 2-2 2-3s-1-1.5-2-1"/></svg></button>
            <div class="lf-note-sep"></div>
            <button type="button" title="Bold"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><path d="M6 4h8a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/><path d="M6 12h9a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/></svg></button>
            <button type="button" title="Italic"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="19" y1="4" x2="10" y2="4"/><line x1="14" y1="20" x2="5" y2="20"/><line x1="15" y1="4" x2="9" y2="20"/></svg></button>
            <button type="button" title="Underline"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M6 3v7a6 6 0 0 0 12 0V3"/><line x1="4" y1="21" x2="20" y2="21"/></svg></button>
            <button type="button" title="Strikethrough"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M17.3 12H6.7"/><path d="M12 6C8.7 6 7 7.8 7 10c0 3.3 5 4 5 4"/><path d="M12 18c3.3 0 5-1.8 5-4"/></svg></button>
          </div>
          <textarea v-model="form.note" class="lf-note-area" rows="4" placeholder="Add notes about this lead..."></textarea>
        </div>
      </div>
    </div>

    <!-- ── Company Details ── -->
    <div class="lf-section a3">
      <button class="lf-collapsible-header" type="button" @click="companyOpen = !companyOpen">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" :style="{ transform: companyOpen ? 'rotate(0deg)' : 'rotate(-90deg)', transition: 'transform .2s' }"><polyline points="6 9 12 15 18 9"/></svg>
        Company Details
      </button>

      <transition name="collapse">
        <div v-if="companyOpen">
          <div class="lf-divider"></div>
          <div class="lf-grid4">
            <div class="lf-field">
              <div class="lf-label">Company Name <span class="lf-req">*</span></div>
              <input v-model="form.company" class="lf-input" type="text" placeholder="Company Name" />
            </div>
            <div class="lf-field">
              <div class="lf-label">Website <span class="lf-req">*</span></div>
              <input v-model="form.website" class="lf-input" type="url" placeholder="https://example.com" />
            </div>
            <div class="lf-field">
              <div class="lf-label">Office Phone Number</div>
              <input v-model="form.officePhone" class="lf-input" type="tel" placeholder="Office phone" />
            </div>
            <div class="lf-field">
              <div class="lf-label">Country</div>
              <select v-model="form.country" class="lf-input lf-select">
                <option value="">--</option>
                <option v-for="c in COUNTRIES" :key="c" :value="c">{{ c }}</option>
              </select>
            </div>
            <div class="lf-field">
              <div class="lf-label">State</div>
              <input v-model="form.state" class="lf-input" type="text" placeholder="State" />
            </div>
            <div class="lf-field">
              <div class="lf-label">City</div>
              <input v-model="form.city" class="lf-input" type="text" placeholder="City" />
            </div>
            <div class="lf-field">
              <div class="lf-label">Postal code</div>
              <input v-model="form.postalCode" class="lf-input" type="text" placeholder="Postal code" />
            </div>
          </div>
          <div class="lf-field" style="margin-top:2px;">
            <div class="lf-label">Address</div>
            <textarea v-model="form.address" class="lf-input lf-textarea" rows="3" placeholder="e.g. Rocket Road"></textarea>
          </div>
          <div class="lf-field" style="margin-top:14px;max-width:380px;">
            <div class="lf-label">Lead Custom Fields Group</div>
            <select class="lf-input lf-select">
              <option value="">--</option>
            </select>
          </div>
        </div>
      </transition>
    </div>

    <!-- ── Footer ── -->
    <div class="lf-footer a4">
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
import { leadsStore } from '../store/leads'
import { agents, STATUSES, LEAD_SOURCES, LEAD_CATEGORIES, LEAD_TYPES, COUNTRIES, SALUTATIONS } from '../data/leadsMock'

const router = useRouter()
const route = useRoute()

const isEdit = computed(() => !!route.params.id && route.path.includes('/edit'))
const existingLead = computed(() => isEdit.value ? leadsStore.getById(route.params.id) : null)

const companyOpen = ref(true)

const defaultForm = () => ({
  type: 'Company', salutation: '--', name: '', email: '', mobile: '',
  agentId: agents[0]?.id, leadSource: 'Email', leadCategory: 'ERP', leadValue: 0,
  allowFollowUp: 'Yes', status: 'New Lead', ownerId: null, note: '',
  company: '', website: '', officePhone: '', country: '', state: '', city: '',
  postalCode: '', address: '', affiliate: '',
})

const form = reactive(existingLead.value ? { ...defaultForm(), ...existingLead.value } : defaultForm())
const errors = reactive({ name: '', leadSource: '', leadCategory: '' })

function agentById(id) { return agents.find(a => a.id === id) }
function agentColor(id) { return agentById(id)?.color || '#134F88' }
function agentInitials(id) { return agentById(id)?.initials || '?' }

function validate() {
  errors.name = form.name.trim() ? '' : 'Lead name is required'
  errors.leadSource = form.leadSource ? '' : 'Lead source is required'
  errors.leadCategory = form.leadCategory ? '' : 'Lead category is required'
  return !errors.name && !errors.leadSource && !errors.leadCategory
}

function submit() {
  if (!validate()) return
  if (isEdit.value) {
    leadsStore.update(Number(route.params.id), { ...form })
  } else {
    leadsStore.add({ ...form })
  }
  router.push('/leads')
}

function cancel() { router.push('/leads') }
</script>

<style scoped>
.lf-wrap { max-width: 1200px; padding-bottom: 60px; }

.lf-section {
  background: var(--card); border: 1px solid var(--border); border-radius: 14px;
  padding: 24px 28px; margin-bottom: 20px;
  box-shadow: 0 1px 4px rgba(0,0,0,.04);
}
.lf-section-title {
  font-family: var(--font-display); font-size: 17px; font-weight: 700;
  color: var(--blue-mid); margin-bottom: 16px;
}
.lf-collapsible-header {
  display: flex; align-items: center; gap: 8px; background: none; border: none;
  font-family: var(--font-display); font-size: 17px; font-weight: 700;
  color: var(--blue-mid); cursor: pointer; padding: 0; margin-bottom: 4px;
}
.lf-divider { border: none; border-top: 1px solid var(--border); margin-bottom: 20px; }

.lf-row-1 { max-width: 380px; margin-bottom: 18px; }
.lf-grid3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px 20px; margin-bottom: 16px; }
.lf-grid4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px 20px; margin-bottom: 16px; }
@media (max-width: 900px) { .lf-grid3 { grid-template-columns: 1fr 1fr; } .lf-grid4 { grid-template-columns: 1fr 1fr; } }
@media (max-width: 600px) { .lf-grid3, .lf-grid4 { grid-template-columns: 1fr; } }

.lf-field { display: flex; flex-direction: column; gap: 5px; }
.lf-label { font-size: 12.5px; font-weight: 600; color: var(--text2); }
.lf-req { color: #e53935; }
.lf-err { font-size: 11px; color: #CF1020; margin-top: 2px; }

.lf-input {
  height: 40px; border-radius: 9px; border: 1px solid var(--border);
  background: #fff; padding: 0 12px; font-size: 13.5px; color: var(--text1);
  outline: none; font-family: var(--font-body); width: 100%; box-sizing: border-box;
  transition: border-color .18s, box-shadow .18s;
}
.lf-input:focus { border-color: rgba(19,79,136,.45); box-shadow: 0 0 0 3px rgba(19,79,136,.1); }
.lf-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 24 24' fill='none' stroke='%23888' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; background-color: #fff; padding-right: 30px; cursor: pointer; }
.lf-textarea { height: auto; padding: 10px 12px; resize: vertical; min-height: 80px; }

.lf-agent-row { display: flex; align-items: center; gap: 6px; }
.lf-agent-sel-wrap { display: flex; align-items: center; gap: 6px; flex: 1; border: 1px solid var(--border); border-radius: 9px; padding: 0 8px 0 6px; background: #fff; height: 40px; }
.lf-agent-sel-wrap .lf-input { border: none; box-shadow: none; padding-left: 0; flex: 1; }
.lf-select-agent { border: none !important; box-shadow: none !important; height: 38px; }
.lf-avatar { width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 9px; font-weight: 700; color: #fff; flex-shrink: 0; }
.lf-add-btn { height: 40px; padding: 0 14px; border-radius: 9px; border: 1px solid var(--border); background: #fff; font-size: 13px; font-weight: 600; color: var(--text2); cursor: pointer; white-space: nowrap; transition: all .15s; font-family: var(--font-body); }
.lf-add-btn:hover { background: #F2F4FB; }

/* Note editor */
.lf-note-editor { border: 1px solid var(--border); border-radius: 10px; overflow: hidden; }
.lf-note-toolbar { display: flex; align-items: center; gap: 4px; padding: 8px 10px; border-bottom: 1px solid var(--border); background: #FAFBFF; flex-wrap: wrap; }
.lf-note-toolbar button { width: 26px; height: 26px; border-radius: 6px; border: none; background: transparent; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--text2); transition: background .15s; }
.lf-note-toolbar button:hover { background: #F2F4FB; }
.lf-note-toolbar button svg { width: 13px; height: 13px; stroke: currentColor; }
.lf-note-style { height: 26px; border: 1px solid var(--border); border-radius: 6px; background: #fff; font-size: 12px; font-family: var(--font-body); padding: 0 6px; color: var(--text2); outline: none; cursor: pointer; }
.lf-note-sep { width: 1px; height: 18px; background: var(--border); margin: 0 2px; }
.lf-note-area { width: 100%; border: none; outline: none; padding: 12px; font-size: 13.5px; font-family: var(--font-body); color: var(--text1); resize: vertical; min-height: 90px; box-sizing: border-box; }

/* Footer */
.lf-footer { display: flex; justify-content: flex-end; gap: 10px; padding-top: 8px; }

/* Collapse animation */
.collapse-enter-active, .collapse-leave-active { transition: all .25s; overflow: hidden; }
.collapse-enter-from, .collapse-leave-to { opacity: 0; max-height: 0; }
.collapse-enter-to, .collapse-leave-from { opacity: 1; max-height: 1000px; }
</style>
