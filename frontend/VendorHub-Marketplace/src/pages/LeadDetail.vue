<template>
  <div v-if="lead">
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div style="display:flex;align-items:center;gap:10px;">
        <button class="btn ghost" type="button" @click="$router.push('/leads')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
          Leads
        </button>
        <span style="color:var(--text3);">/</span>
        <div class="ph-title">{{ lead.name }}</div>
      </div>
      <div style="display:flex;gap:8px;">
        <button class="btn ghost" type="button" @click="$router.push('/leads/'+lead.id+'/edit')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
          Edit
        </button>
        <button class="btn danger" type="button" @click="confirmDelete">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/></svg>
          Delete
        </button>
      </div>
    </div>

    <div class="ld-detail-grid a2">
      <!-- Left: Lead info -->
      <div>
        <!-- Lead Details card -->
        <div class="card" style="margin-bottom:16px;">
          <div class="card-hd">
            <div class="card-t">Lead Details</div>
            <span class="ld-status-pill" :class="statusClass(lead.status)">{{ lead.status }}</span>
          </div>

          <div class="ld-detail-row">
            <span class="ld-dr-label">Lead ID</span>
            <span class="ld-dr-val" style="font-family:var(--font-mono);">#{{ lead.id }}</span>
          </div>
          <div class="ld-detail-row">
            <span class="ld-dr-label">Type</span>
            <span class="ld-dr-val">{{ lead.type }}</span>
          </div>
          <div class="ld-detail-row">
            <span class="ld-dr-label">Name</span>
            <span class="ld-dr-val">{{ lead.salutation }} {{ lead.name }}</span>
          </div>
          <div class="ld-detail-row">
            <span class="ld-dr-label">Email</span>
            <span class="ld-dr-val">{{ lead.email || '--' }}</span>
          </div>
          <div class="ld-detail-row">
            <span class="ld-dr-label">Mobile</span>
            <span class="ld-dr-val">{{ lead.mobile || '--' }}</span>
          </div>
          <div class="ld-detail-row">
            <span class="ld-dr-label">Lead Source</span>
            <span class="ld-dr-val">{{ lead.leadSource }}</span>
          </div>
          <div class="ld-detail-row">
            <span class="ld-dr-label">Lead Category</span>
            <span class="ld-dr-val">{{ lead.leadCategory }}</span>
          </div>
          <div class="ld-detail-row">
            <span class="ld-dr-label">Lead Value</span>
            <span class="ld-dr-val" style="font-weight:700;color:var(--blue-mid);">SAR {{ lead.leadValue?.toLocaleString() || '0' }}</span>
          </div>
          <div class="ld-detail-row">
            <span class="ld-dr-label">Allow Follow Up</span>
            <span class="ld-dr-val">{{ lead.allowFollowUp }}</span>
          </div>
          <div class="ld-detail-row">
            <span class="ld-dr-label">Created</span>
            <span class="ld-dr-val" style="font-size:12px;">{{ lead.created }}</span>
          </div>

          <div v-if="lead.note" style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);">
            <div class="ld-dr-label" style="margin-bottom:6px;">Note</div>
            <div style="font-size:13px;color:var(--text2);line-height:1.6;">{{ lead.note }}</div>
          </div>
        </div>

        <!-- Company Details card -->
        <div class="card" v-if="lead.company || lead.website">
          <div class="card-hd"><div class="card-t">Company Details</div></div>
          <div class="ld-detail-row"><span class="ld-dr-label">Company</span><span class="ld-dr-val">{{ lead.company || '--' }}</span></div>
          <div class="ld-detail-row"><span class="ld-dr-label">Website</span><a :href="lead.website" target="_blank" class="ld-link">{{ lead.website || '--' }}</a></div>
          <div class="ld-detail-row"><span class="ld-dr-label">Office Phone</span><span class="ld-dr-val">{{ lead.officePhone || '--' }}</span></div>
          <div class="ld-detail-row"><span class="ld-dr-label">Country</span><span class="ld-dr-val">{{ lead.country || '--' }}</span></div>
          <div class="ld-detail-row"><span class="ld-dr-label">City</span><span class="ld-dr-val">{{ lead.city || '--' }}</span></div>
          <div class="ld-detail-row"><span class="ld-dr-label">State</span><span class="ld-dr-val">{{ lead.state || '--' }}</span></div>
          <div class="ld-detail-row"><span class="ld-dr-label">Postal Code</span><span class="ld-dr-val">{{ lead.postalCode || '--' }}</span></div>
          <div class="ld-detail-row"><span class="ld-dr-label">Address</span><span class="ld-dr-val">{{ lead.address || '--' }}</span></div>
        </div>
      </div>

      <!-- Right: Agent + Activity -->
      <div>
        <div class="card" style="margin-bottom:16px;">
          <div class="card-hd"><div class="card-t">Assigned To</div></div>
          <div style="display:flex;align-items:center;gap:12px;padding:4px 0;">
            <div class="ld-avatar-lg" :style="{ background: agentColor(lead.agentId) }">{{ agentInitials(lead.agentId) }}</div>
            <div>
              <div style="font-weight:700;font-size:13.5px;">{{ agentName(lead.agentId) }}</div>
              <div style="font-size:12px;color:var(--text3);">Lead Agent</div>
            </div>
          </div>
          <div v-if="lead.ownerId" style="margin-top:12px;padding-top:12px;border-top:1px solid var(--border);">
            <div style="font-size:11px;color:var(--text3);font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;">Lead Owner</div>
            <div style="display:flex;align-items:center;gap:10px;">
              <div class="ld-avatar-lg" :style="{ background: agentColor(lead.ownerId) }">{{ agentInitials(lead.ownerId) }}</div>
              <div style="font-weight:600;font-size:13px;">{{ agentName(lead.ownerId) }}</div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-hd">
            <div class="card-t">Activity Timeline</div>
            <button class="btn ghost" style="font-size:12px;padding:5px 10px;" type="button">+ Add Activity</button>
          </div>
          <div v-for="ev in activities" :key="ev.id" class="ld-activity-row">
            <div class="ld-act-dot" :class="ev.type"></div>
            <div style="flex:1;">
              <div style="font-size:13px;font-weight:500;color:var(--text1);">{{ ev.text }}</div>
              <div style="font-size:11px;color:var(--text3);margin-top:2px;">{{ ev.time }}</div>
            </div>
          </div>
          <div v-if="activities.length === 0" style="text-align:center;padding:20px 0;font-size:13px;color:var(--text3);">No activities yet</div>
        </div>
      </div>
    </div>
  </div>
  <div v-else class="ph a1">
    <div class="ph-title">Lead not found</div>
    <button class="btn ghost" @click="$router.push('/leads')">← Back to Leads</button>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { leadsStore } from '../store/leads'
import { agents } from '../data/leadsMock'

const route = useRoute()
const router = useRouter()
const lead = computed(() => leadsStore.getById(route.params.id))

function agentById(id) { return agents.find(a => a.id === id) }
function agentColor(id) { return agentById(id)?.color || '#134F88' }
function agentInitials(id) { return agentById(id)?.initials || '?' }
function agentName(id) { return agentById(id)?.name || '--' }

function statusClass(s) {
  const m = { 'New Lead':'st-new','Prospect':'st-prospect','Presentation':'st-pres','Proposal':'st-proposal','Closed Win':'st-won','Closed Lost':'st-lost','On Hold':'st-hold','Pending':'st-pending' }
  return m[s] || ''
}

const activities = ref([
  { id:1, type:'info', text:'Lead created', time: lead.value?.created || 'Recently' },
])

function confirmDelete() {
  if (confirm('Delete this lead?')) {
    leadsStore.remove(lead.value.id)
    router.push('/leads')
  }
}
</script>

<style scoped>
.ld-detail-grid { display:grid;grid-template-columns:1fr 320px;gap:16px;align-items:start; }
@media(max-width:900px){.ld-detail-grid{grid-template-columns:1fr;}}

.ld-detail-row { display:flex;align-items:baseline;justify-content:space-between;padding:9px 0;border-bottom:1px solid #F2F4FB; }
.ld-detail-row:last-child { border-bottom:none; }
.ld-dr-label { font-size:12px;color:var(--text3);font-weight:600;min-width:120px; }
.ld-dr-val { font-size:13.5px;color:var(--text1);text-align:end; }
.ld-link { color:var(--blue-mid);font-size:13.5px;text-decoration:none; }
.ld-link:hover { text-decoration:underline; }

.ld-status-pill { padding:4px 12px;border-radius:20px;font-size:11.5px;font-weight:700; }
.st-new { background:#EFF6FF;color:#1D4ED8; }
.st-prospect { background:#ECFDF5;color:#0AA96A; }
.st-pres { background:#EFF6FF;color:#0369A1; }
.st-proposal { background:#F3E8FF;color:#7C3AED; }
.st-won { background:#ECFDF5;color:#0AA96A; }
.st-lost { background:#FEE8EA;color:#CF1020; }
.st-hold { background:#FEF3C7;color:#B45309; }
.st-pending { background:#F2F4FB;color:var(--text2); }

.ld-avatar-lg { width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;flex-shrink:0; }

.ld-activity-row { display:flex;align-items:flex-start;gap:12px;padding:10px 0;border-bottom:1px solid #F2F4FB; }
.ld-activity-row:last-child { border-bottom:none; }
.ld-act-dot { width:9px;height:9px;border-radius:50%;margin-top:4px;flex-shrink:0;background:var(--blue-mid); }
.ld-act-dot.success { background:#0AA96A; }
.ld-act-dot.warning { background:#F59E0B; }
</style>
