<template>
  <div v-if="proposal" class="pd-wrap">
    <!-- Back bar -->
    <div class="pd-nav a1">
      <button class="btn ghost" @click="$router.push('/proposals')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        Proposals
      </button>
      <div style="display:flex;gap:8px;position:relative;">
        <button class="btn ghost" @click="$router.push('/proposals/'+proposal.id+'/edit')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
          Edit
        </button>
        <div style="position:relative;">
          <button class="btn pri" @click="actionOpen = !actionOpen">
            Action
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div v-if="actionOpen" class="pd-action-menu">
            <button @click="copyLink">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
              Public Link
            </button>
            <button @click="download">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="8 17 12 21 16 17"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.88 18.09A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.29"/></svg>
              Download
            </button>
          </div>
        </div>
        <button class="btn ghost" @click="$router.push('/proposals')">Cancel</button>
      </div>
    </div>

    <!-- ── Proposal document ── -->
    <div class="pd-doc a2">
      <!-- Header -->
      <div class="pd-doc-header">
        <div class="pd-company-block">
          <div class="pd-logo">
            <svg width="32" height="32" viewBox="0 0 40 40" fill="none"><path d="M8 8h24v24H8z" fill="#134F88" rx="4"/><path d="M14 14l12 12M14 26l12-12" stroke="#11E3AB" stroke-width="3"/></svg>
          </div>
          <div class="pd-company-info">
            <div class="pd-company-name">Silky Systems</div>
            <div class="pd-company-addr">King Abdullah Rd, Al Hamra, Riyadh 13217</div>
            <div class="pd-company-phone">+966920035122</div>
          </div>
        </div>
        <div class="pd-title-block">
          <div class="pd-doc-title">PROPOSAL</div>
          <div class="pd-doc-meta">
            <div class="pd-meta-row"><span>Proposal</span><span>#{{ proposal.id }}</span></div>
            <div class="pd-meta-row"><span>Valid Till</span><span>{{ proposal.validTill }}</span></div>
          </div>
        </div>
      </div>

      <!-- Billed to + status -->
      <div class="pd-billing">
        <div>
          <div class="pd-billing-label">Billed To</div>
          <div class="pd-billing-name">{{ proposal.name }}</div>
        </div>
        <div class="pd-status-badge" :class="statusClass(proposal.status)">{{ proposal.status.toUpperCase() }}</div>
      </div>

      <!-- Items table -->
      <div class="pd-items">
        <table class="pd-items-table">
          <thead>
            <tr>
              <th>Description</th>
              <th>Unit Name</th>
              <th class="text-right">Qty/Hrs</th>
              <th class="text-right">Unit Price (SAR)</th>
              <th class="text-right">Amount (SAR)</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in proposal.items" :key="item.id">
              <td>{{ item.description }}</td>
              <td>{{ item.unitName }}</td>
              <td class="text-right">{{ item.qty }}</td>
              <td class="text-right">{{ item.unitPrice.toFixed(2) }}</td>
              <td class="text-right">{{ (item.qty * item.unitPrice).toFixed(2) }}</td>
            </tr>
          </tbody>
        </table>

        <!-- Totals summary -->
        <div class="pd-totals">
          <div class="pd-total-row">
            <span>Sub Total</span>
            <span>{{ subTotal.toFixed(2) }}</span>
          </div>
          <div class="pd-total-row" v-if="vatTotal > 0">
            <span>VAT: {{ mainTaxRate }}%</span>
            <span>{{ vatTotal.toFixed(2) }}</span>
          </div>
          <div class="pd-total-row pd-grand">
            <span>Total</span>
            <span>{{ grandTotal.toFixed(2) }}</span>
          </div>
        </div>
      </div>

      <!-- Note + Terms -->
      <div class="pd-note-terms">
        <div>
          <div class="pd-note-label">Note</div>
          <div class="pd-note-text">{{ proposal.note || '--' }}</div>
        </div>
        <div class="pd-terms">
          <div class="pd-terms-label">Terms and Conditions</div>
          <div class="pd-terms-text">{{ proposal.termsAndConditions }}</div>
        </div>
      </div>

      <!-- Signature -->
      <div v-if="proposal.requireSignature || proposal.signature" class="pd-signature-block">
        <div class="pd-sig-label">Signature</div>
        <div class="pd-sig-area">
          <svg width="100" height="50" viewBox="0 0 100 50" fill="none">
            <path d="M10 35 C20 15, 40 45, 55 20 C65 5, 80 35, 90 25" stroke="#333" stroke-width="2" fill="none" stroke-linecap="round"/>
          </svg>
        </div>
        <div class="pd-sig-name">{{ proposal.signature }}</div>
      </div>
    </div>

    <!-- Toast -->
    <transition name="pd-toast-anim">
      <div v-if="toast" class="pd-toast">{{ toast }}</div>
    </transition>
  </div>
  <div v-else class="ph a1">
    <div class="ph-title">Proposal not found</div>
    <button class="btn ghost" @click="$router.push('/proposals')">← Back</button>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { proposalsStore } from '../store/proposals'

const route = useRoute()
const router = useRouter()
const proposal = computed(() => proposalsStore.getById(route.params.id))
const actionOpen = ref(false)
const toast = ref('')

function statusClass(s) {
  if (s === 'Accepted') return 'pd-accepted'
  if (s === 'Waiting') return 'pd-waiting'
  if (s === 'Rejected') return 'pd-rejected'
  return 'pd-draft'
}

const subTotal = computed(() => proposal.value?.items.reduce((s, i) => s + i.qty * i.unitPrice, 0) || 0)
const vatTotal = computed(() => proposal.value?.items.reduce((s, i) => s + i.qty * i.unitPrice * i.taxRate / 100, 0) || 0)
const grandTotal = computed(() => subTotal.value + vatTotal.value)
const mainTaxRate = computed(() => proposal.value?.items.find(i => i.taxRate > 0)?.taxRate || 15)

function showToast(msg) { toast.value = msg; setTimeout(() => toast.value = '', 2500) }
function copyLink() { navigator.clipboard?.writeText(window.location.href); showToast('Public link copied!'); actionOpen.value = false }
function download() { showToast('Downloading PDF...'); actionOpen.value = false }
</script>

<style scoped>
.pd-wrap { max-width:1000px;padding-bottom:40px; }
.pd-nav { display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:8px; }

/* Document */
.pd-doc { background:#fff;border:1px solid var(--border);border-radius:16px;padding:40px 48px;box-shadow:0 2px 12px rgba(0,0,0,.06); }

/* Header */
.pd-doc-header { display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:36px; }
.pd-company-block { display:flex;align-items:flex-start;gap:14px; }
.pd-logo { width:44px;height:44px;flex-shrink:0; }
.pd-company-name { font-family:var(--font-display);font-size:15px;font-weight:700;color:var(--text1); }
.pd-company-addr,.pd-company-phone { font-size:12.5px;color:var(--text2);margin-top:2px; }
.pd-title-block { text-align:right; }
.pd-doc-title { font-family:var(--font-display);font-size:28px;font-weight:900;color:var(--text1);letter-spacing:.04em;margin-bottom:14px; }
.pd-doc-meta { border:1px solid var(--border);border-radius:8px;overflow:hidden; }
.pd-meta-row { display:flex;gap:24px;justify-content:space-between;padding:7px 14px;border-bottom:1px solid #F2F4FB;font-size:12.5px; }
.pd-meta-row:last-child { border-bottom:none; }
.pd-meta-row span:first-child { color:var(--text3); }
.pd-meta-row span:last-child { font-weight:700;color:var(--text1); }

/* Billing */
.pd-billing { display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:28px; }
.pd-billing-label { font-size:11.5px;color:var(--text3);font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px; }
.pd-billing-name { font-size:15px;font-weight:700;color:var(--text1); }
.pd-status-badge { padding:6px 22px;border-radius:6px;font-size:13px;font-weight:800;letter-spacing:.08em;border:2px solid; }
.pd-accepted { color:#0AA96A;border-color:#0AA96A; }
.pd-waiting { color:#D4860A;border-color:#D4860A; }
.pd-rejected { color:#CF1020;border-color:#CF1020; }
.pd-draft { color:var(--text3);border-color:var(--border); }

/* Items table */
.pd-items { margin-bottom:28px; }
.pd-items-table { width:100%;border-collapse:collapse;margin-bottom:0; }
.pd-items-table th { background:#F7F9FC;font-size:11.5px;font-weight:700;color:var(--text2);padding:11px 14px;border:1px solid var(--border);text-align:start; }
.pd-items-table td { padding:11px 14px;border:1px solid var(--border);font-size:13px;color:var(--text1);vertical-align:middle; }
.text-right { text-align:right; }

/* Totals */
.pd-totals { display:flex;flex-direction:column;align-items:flex-end;margin-top:0; }
.pd-total-row { display:flex;gap:60px;justify-content:flex-end;padding:8px 14px;border-bottom:1px solid #F2F4FB;font-size:13px;min-width:320px; }
.pd-total-row span:first-child { color:var(--text3);text-align:right;min-width:120px; }
.pd-total-row span:last-child { font-family:var(--font-mono);font-weight:600;min-width:80px;text-align:right; }
.pd-grand { background:#F7F9FC; }
.pd-grand span { font-weight:800;font-size:14px;color:var(--text1) !important; }

/* Note + Terms */
.pd-note-terms { display:flex;justify-content:space-between;gap:32px;margin-bottom:32px;flex-wrap:wrap; }
.pd-note-label,.pd-terms-label { font-size:12px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px; }
.pd-note-text { font-size:13px;color:var(--text2); }
.pd-terms { text-align:right; }
.pd-terms-text { font-size:12.5px;color:var(--text2);font-style:italic; }

/* Signature */
.pd-signature-block { border-top:1px solid var(--border);padding-top:20px; }
.pd-sig-label { font-size:12px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.06em;margin-bottom:10px; }
.pd-sig-area { width:120px;height:60px;border-bottom:1px solid var(--text3); }
.pd-sig-name { font-size:12px;color:var(--text2);margin-top:4px; }

/* Action menu */
.pd-action-menu { position:absolute;right:0;top:42px;background:#fff;border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 28px rgba(0,0,0,.13);z-index:200;min-width:170px;padding:6px; }
.pd-action-menu button { display:flex;align-items:center;gap:8px;width:100%;padding:8px 12px;border:none;background:transparent;font-size:13px;color:var(--text1);cursor:pointer;border-radius:8px;text-align:start;font-family:var(--font-body);transition:background .15s; }
.pd-action-menu button:hover { background:#F2F4FB; }
.pd-action-menu button svg { width:13px;height:13px;stroke:currentColor;flex-shrink:0; }

/* Toast */
.pd-toast { position:fixed;bottom:28px;right:28px;background:#fff;border:1px solid var(--border);border-radius:12px;padding:13px 20px;font-size:13px;font-weight:600;color:var(--text1);box-shadow:0 8px 24px rgba(0,0,0,.12);z-index:999; }
.pd-toast-anim-enter-active,.pd-toast-anim-leave-active{transition:all .3s cubic-bezier(.22,1,.36,1);}
.pd-toast-anim-enter-from,.pd-toast-anim-leave-to{opacity:0;transform:translateY(12px);}
</style>
