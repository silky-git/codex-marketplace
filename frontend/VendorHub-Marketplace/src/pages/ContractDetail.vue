<template>
  <div v-if="contract" class="cd-wrap">
    <div class="grad-bar a1"></div>

    <!-- Back + Action bar -->
    <div class="cd-nav a1">
      <button class="btn ghost" @click="$router.push('/contracts')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        Contracts
      </button>
    </div>

    <!-- ── Tabs ── -->
    <div class="cd-tabs a2">
      <button v-for="tab in tabs" :key="tab" class="cd-tab" :class="{ active: activeTab === tab }" @click="activeTab = tab">{{ tab }}</button>
    </div>

    <!-- ══ SUMMARY ══ -->
    <div v-if="activeTab === 'Summary'" class="cd-panel a3">
      <div class="cd-doc">
        <!-- Header: Company + CONTRACT title -->
        <div class="cd-doc-header">
          <div class="cd-company-block">
            <div class="cd-logo-box">
              <svg width="32" height="32" viewBox="0 0 40 40" fill="none"><rect width="40" height="40" rx="6" fill="#134F88"/><path d="M8 8l12 12L8 32" stroke="#11E3AB" stroke-width="4" stroke-linecap="round"/><path d="M20 8l12 12-12 12" stroke="#11E3AB" stroke-width="4" stroke-linecap="round"/></svg>
            </div>
            <div class="cd-company-info">
              <div class="cd-company-name">Silky Systems</div>
              <div class="cd-company-addr">King Abdullah Rd, Al Hamra, Riyadh 13217</div>
              <div class="cd-company-phone">+966920035122</div>
            </div>
          </div>
          <div class="cd-doc-title-block">
            <div class="cd-doc-title">CONTRACT</div>
            <div class="cd-meta-table">
              <div class="cd-meta-row"><span>Contract Number</span><span>#{{ contract.id }}</span></div>
              <div class="cd-meta-row"><span>Start Date</span><span>{{ contract.startDate }}</span></div>
              <div class="cd-meta-row"><span>End Date</span><span>{{ contract.endDate }}</span></div>
              <div class="cd-meta-row"><span>Contract Type</span><span>{{ contract.contractType }}</span></div>
            </div>
          </div>
        </div>

        <!-- Tenant -->
        <div class="cd-tenant-block">
          <div class="cd-tenant-label">Tenant</div>
          <div class="cd-tenant-name">{{ contract.tenantName }}</div>
          <div class="cd-tenant-company" v-if="contract.tenantCompany">{{ contract.tenantCompany }}</div>
        </div>

        <!-- Subject -->
        <div class="cd-field-block">
          <div class="cd-field-title">Subject</div>
          <div class="cd-field-value">{{ contract.subject }}</div>
        </div>

        <!-- Description -->
        <div class="cd-field-block">
          <div class="cd-field-title">Description</div>
          <div class="cd-field-value" style="color:var(--text2);line-height:1.6;">{{ contract.description || '' }}</div>
        </div>

        <!-- Contract value -->
        <div class="cd-divider"></div>
        <div class="cd-value-row">
          Contract Value: <span>SAR{{ Number(contract.contractValue).toLocaleString() }}.00</span>
        </div>

        <!-- Actions -->
        <div class="cd-doc-actions">
          <div style="position:relative;">
            <div class="cd-action-group">
              <button class="btn ghost" @click="actionOpen = !actionOpen">
                Action
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
              </button>
            </div>
            <div v-if="actionOpen" class="cd-action-menu">
              <button @click="$router.push('/contracts/'+contract.id+'/edit')">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit
              </button>
              <button @click="copyPublicLink">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>Public Link
              </button>
              <button @click="downloadPDF">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="8 17 12 21 16 17"/><line x1="12" y1="3" x2="12" y2="21"/></svg>Download
              </button>
            </div>
          </div>
          <button class="btn ghost" @click="$router.push('/contracts')">Cancel</button>
        </div>
      </div>
    </div>

    <!-- ══ DISCUSSION ══ -->
    <div v-if="activeTab === 'Discussion'" class="cd-panel a3">
      <div class="cd-section-title">Discussion</div>
      <div class="cd-discussion-compose">
        <div class="cd-compose-avatar">
          <svg width="28" height="28" viewBox="0 0 40 40" fill="none"><rect width="40" height="40" rx="4" fill="#134F88"/><path d="M8 8l12 12L8 32" stroke="#11E3AB" stroke-width="5" stroke-linecap="round"/><path d="M20 8l12 12-12 12" stroke="#11E3AB" stroke-width="5" stroke-linecap="round"/></svg>
        </div>
        <div class="cd-compose-body">
          <div class="cd-editor-toolbar">
            <select class="cd-toolbar-sel"><option>Normal</option><option>Heading 1</option></select>
            <div class="cd-sep"></div>
            <button type="button"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/></svg></button>
            <button type="button"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><path d="M6 4h8a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/><path d="M6 12h9a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/></svg></button>
            <button type="button"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="19" y1="4" x2="10" y2="4"/><line x1="14" y1="20" x2="5" y2="20"/><line x1="15" y1="4" x2="9" y2="20"/></svg></button>
            <button type="button"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M6 3v7a6 6 0 0 0 12 0V3"/><line x1="4" y1="21" x2="20" y2="21"/></svg></button>
          </div>
          <textarea v-model="newComment" class="cd-compose-area" rows="3" placeholder="Write a comment…"></textarea>
          <span class="cd-emoji-btn">🙂</span>
        </div>
      </div>
      <div class="cd-compose-actions">
        <button class="btn ghost" @click="newComment = ''">Cancel</button>
        <button class="cd-submit-btn" @click="submitComment">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          Submit
        </button>
      </div>

      <!-- Comments list -->
      <div class="cd-comments">
        <div v-for="c in contract.comments" :key="c.id" class="cd-comment">
          <div class="cd-comment-avatar">
            <svg width="28" height="28" viewBox="0 0 40 40" fill="none"><rect width="40" height="40" rx="4" fill="#134F88"/><path d="M8 8l12 12L8 32" stroke="#11E3AB" stroke-width="5" stroke-linecap="round"/><path d="M20 8l12 12-12 12" stroke="#11E3AB" stroke-width="5" stroke-linecap="round"/></svg>
          </div>
          <div class="cd-comment-body">
            <div class="cd-comment-header">
              <span class="cd-comment-author">{{ c.author }}</span>
              <span class="cd-comment-time">{{ timeAgo(c.time) }}</span>
            </div>
            <div class="cd-comment-text">{{ c.text }}</div>
          </div>
          <button class="cd-comment-dots" @click="removeComment(c.id)">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="5" cy="12" r="1" fill="currentColor"/><circle cx="12" cy="12" r="1" fill="currentColor"/><circle cx="19" cy="12" r="1" fill="currentColor"/></svg>
          </button>
        </div>
      </div>
    </div>

    <!-- ══ CONTRACT FILES ══ -->
    <div v-if="activeTab === 'Contract Files'" class="cd-panel a3">
      <div class="cd-section-title">Files</div>
      <button class="cd-add-files-btn" @click="fileInput?.click()">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>
        Add Files
      </button>
      <input ref="fileInput" type="file" multiple style="display:none" @change="handleFiles" />

      <div class="cd-files-grid">
        <div v-for="f in contract.files" :key="f.id" class="cd-file-card">
          <div class="cd-file-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          </div>
          <div class="cd-file-info">
            <div class="cd-file-name">{{ f.name }}</div>
            <div class="cd-file-time">{{ timeAgo(f.time) }}</div>
          </div>
          <button class="cd-file-rm" @click="removeFile(f.id)" title="Remove">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/></svg>
          </button>
        </div>
      </div>
      <div v-if="!contract.files.length" class="cd-empty">No files attached yet.</div>
    </div>

    <!-- ══ CONTRACT RENEWAL HISTORY ══ -->
    <div v-if="activeTab === 'Contract Renewal History'" class="cd-panel a3">
      <div class="cd-section-title">Contract Renewal History</div>
      <div class="cd-renewal-form">
        <div class="cd-ren-grid">
          <div class="cd-field">
            <div class="cd-ren-label">Start Date <span style="color:#e53935;">*</span></div>
            <input v-model="renewal.startDate" class="cd-ren-input" type="text" placeholder="DD-MM-YYYY" />
          </div>
          <div class="cd-field">
            <div class="cd-ren-label">End Date</div>
            <input v-model="renewal.endDate" class="cd-ren-input" type="text" placeholder="DD-MM-YYYY" />
          </div>
          <div class="cd-field">
            <div class="cd-ren-label" style="display:flex;align-items:center;gap:4px;">
              Contract Value <span style="color:#e53935;">*</span>
              <span class="cf-help" title="Value">?</span>
            </div>
            <div style="display:flex;align-items:center;gap:4px;">
              <input v-model.number="renewal.value" class="cd-ren-input" type="number" min="0" style="flex:1;" />
              <span style="font-size:12px;color:var(--text3);font-weight:600;">SAR</span>
            </div>
          </div>
        </div>
        <div class="cd-ren-actions">
          <button class="btn ghost" @click="clearRenewal">Cancel</button>
          <button class="cd-submit-btn" @click="submitRenewal">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            Submit
          </button>
        </div>
      </div>

      <!-- Renewals list -->
      <div v-if="!contract.renewals.length" class="cd-no-record">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--blue-mid)" stroke-width="1.5"><path d="M23 4v6h-6"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
        <div>- No record found. -</div>
      </div>
      <div v-else class="cd-renewals-list">
        <div v-for="r in contract.renewals" :key="r.id" class="cd-renewal-row">
          <span>{{ r.startDate }}</span>
          <span>{{ r.endDate }}</span>
          <span style="font-weight:700;">SAR {{ r.value?.toLocaleString() }}</span>
        </div>
      </div>
    </div>

    <!-- Toast -->
    <transition name="ct-toast-anim">
      <div v-if="toast" class="ct-toast">{{ toast }}</div>
    </transition>
  </div>
  <div v-else class="ph a1">
    <div class="ph-title">Contract not found</div>
    <button class="btn ghost" @click="$router.push('/contracts')">← Back</button>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { contractsStore } from '../store/contracts'

const route = useRoute()
const router = useRouter()
const contract = computed(() => contractsStore.getById(route.params.id))
const tabs = ['Summary', 'Discussion', 'Contract Files', 'Contract Renewal History']
const activeTab = ref('Summary')
const actionOpen = ref(false)
const newComment = ref('')
const fileInput = ref(null)
const toast = ref('')
const renewal = reactive({ startDate: '', endDate: '', value: null })

function timeAgo(time) {
  const d = new Date(time), now = new Date()
  const diff = Math.floor((now - d) / 1000)
  if (diff < 60) return diff + ' second' + (diff !== 1 ? 's' : '') + ' ago'
  if (diff < 3600) return Math.floor(diff / 60) + ' minute' + (Math.floor(diff / 60) !== 1 ? 's' : '') + ' ago'
  if (diff < 86400) return Math.floor(diff / 3600) + ' hour' + (Math.floor(diff / 3600) !== 1 ? 's' : '') + ' ago'
  return d.toLocaleDateString()
}

function submitComment() {
  if (!newComment.value.trim()) return
  contractsStore.addComment(contract.value.id, newComment.value.trim())
  newComment.value = ''
}
function removeComment(cid) { contractsStore.removeComment(contract.value.id, cid) }

function handleFiles(e) {
  Array.from(e.target.files).forEach(f => contractsStore.addFile(contract.value.id, f))
  e.target.value = ''
}
function removeFile(fid) { contractsStore.removeFile(contract.value.id, fid) }

function submitRenewal() {
  if (!renewal.startDate || !renewal.value) { showToast('Start Date and Contract Value are required'); return }
  contractsStore.addRenewal(contract.value.id, { ...renewal })
  clearRenewal()
}
function clearRenewal() { renewal.startDate = ''; renewal.endDate = ''; renewal.value = null }

function copyPublicLink() { navigator.clipboard?.writeText(window.location.href); showToast('Link copied!'); actionOpen.value = false }
function downloadPDF() { showToast('Downloading PDF…'); actionOpen.value = false }
function showToast(msg) { toast.value = msg; setTimeout(() => toast.value = '', 2500) }
</script>

<style scoped>
.cd-wrap{max-width:1100px;padding-bottom:40px;}
.cd-nav{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;}

/* Tabs */
.cd-tabs{display:flex;align-items:center;border-bottom:2px solid var(--border);margin-bottom:0;gap:0;}
.cd-tab{padding:12px 22px;border:none;background:transparent;font-size:13.5px;font-weight:500;color:var(--text3);cursor:pointer;transition:all .18s;border-bottom:2px solid transparent;margin-bottom:-2px;font-family:var(--font-body);}
.cd-tab:hover{color:var(--text2);}
.cd-tab.active{color:var(--blue-mid);font-weight:700;border-bottom-color:var(--blue-mid);}

.cd-panel{background:var(--card);border:1px solid var(--border);border-top:none;border-radius:0 0 14px 14px;padding:28px 32px;box-shadow:0 1px 4px rgba(0,0,0,.04);}
.cd-section-title{font-family:var(--font-display);font-size:17px;font-weight:700;color:var(--blue-mid);margin-bottom:20px;}

/* Summary doc */
.cd-doc-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:32px;}
.cd-company-block{display:flex;align-items:flex-start;gap:12px;}
.cd-logo-box{width:44px;height:44px;flex-shrink:0;}
.cd-company-name{font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--text1);}
.cd-company-addr,.cd-company-phone{font-size:12.5px;color:var(--text2);margin-top:2px;}
.cd-doc-title-block{text-align:right;}
.cd-doc-title{font-family:var(--font-display);font-size:26px;font-weight:900;color:var(--text1);letter-spacing:.06em;margin-bottom:12px;}
.cd-meta-table{border:1px solid var(--border);border-radius:8px;overflow:hidden;min-width:240px;}
.cd-meta-row{display:flex;justify-content:space-between;gap:24px;padding:7px 14px;border-bottom:1px solid #F2F4FB;font-size:12.5px;}
.cd-meta-row:last-child{border-bottom:none;}
.cd-meta-row span:first-child{color:var(--text3);}
.cd-meta-row span:last-child{font-weight:700;color:var(--text1);}
.cd-tenant-block{margin-bottom:20px;}
.cd-tenant-label{font-size:12px;color:var(--text3);margin-bottom:4px;}
.cd-tenant-name{font-size:14px;font-weight:600;color:var(--text1);}
.cd-tenant-company{font-size:13px;color:var(--text2);margin-top:2px;}
.cd-field-block{margin-bottom:16px;}
.cd-field-title{font-size:14px;font-weight:700;color:var(--text1);margin-bottom:6px;}
.cd-field-value{font-size:13.5px;color:var(--text1);}
.cd-divider{border:none;border-top:1px solid var(--border);margin:20px 0;}
.cd-value-row{font-size:16px;color:var(--blue-mid);font-weight:700;text-align:right;margin-bottom:20px;}
.cd-value-row span{font-size:18px;}
.cd-doc-actions{display:flex;align-items:center;gap:10px;}
.cd-action-group{display:flex;align-items:center;}
.cd-action-menu{position:absolute;top:42px;left:0;background:#fff;border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 28px rgba(0,0,0,.13);z-index:200;min-width:160px;padding:6px;}
.cd-action-menu button{display:flex;align-items:center;gap:8px;width:100%;padding:8px 12px;border:none;background:transparent;font-size:13px;color:var(--text1);cursor:pointer;border-radius:8px;font-family:var(--font-body);transition:background .15s;}
.cd-action-menu button:hover{background:#F2F4FB;}
.cd-action-menu button svg{width:13px;height:13px;stroke:currentColor;flex-shrink:0;}

/* Discussion */
.cd-discussion-compose{display:flex;gap:12px;margin-bottom:12px;}
.cd-compose-avatar{width:44px;height:44px;border-radius:6px;overflow:hidden;flex-shrink:0;}
.cd-compose-body{flex:1;border:1px solid var(--border);border-radius:10px;overflow:hidden;position:relative;}
.cd-editor-toolbar{display:flex;align-items:center;gap:3px;padding:7px 10px;border-bottom:1px solid var(--border);background:#FAFBFF;flex-wrap:wrap;}
.cd-editor-toolbar button{width:26px;height:26px;border-radius:6px;border:none;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .15s;}
.cd-editor-toolbar button:hover{background:#F2F4FB;}
.cd-editor-toolbar button svg{width:13px;height:13px;stroke:var(--text2);}
.cd-toolbar-sel{height:26px;border:1px solid var(--border);border-radius:6px;background:#fff;font-size:12px;font-family:var(--font-body);padding:0 6px;color:var(--text2);outline:none;cursor:pointer;}
.cd-sep{width:1px;height:18px;background:var(--border);margin:0 2px;}
.cd-compose-area{width:100%;border:none;outline:none;padding:12px;font-size:13.5px;font-family:var(--font-body);color:var(--text1);resize:vertical;min-height:80px;box-sizing:border-box;}
.cd-emoji-btn{position:absolute;bottom:8px;right:8px;font-size:18px;cursor:pointer;}
.cd-compose-actions{display:flex;justify-content:flex-end;gap:8px;margin-bottom:24px;}
.cd-submit-btn{display:flex;align-items:center;gap:6px;padding:9px 20px;border-radius:9px;border:none;background:linear-gradient(135deg,#11E3AB,#0DB889);color:#fff;font-size:13.5px;font-weight:700;cursor:pointer;font-family:var(--font-body);}
.cd-submit-btn svg{width:13px;height:13px;stroke:#fff;}
.cd-submit-btn:hover{filter:brightness(1.08);}
.cd-comments{display:flex;flex-direction:column;gap:20px;}
.cd-comment{display:flex;gap:12px;align-items:flex-start;}
.cd-comment-avatar{width:44px;height:44px;border-radius:6px;overflow:hidden;flex-shrink:0;}
.cd-comment-body{flex:1;border:1px solid var(--border);border-radius:10px;padding:12px 14px;}
.cd-comment-header{display:flex;align-items:center;gap:10px;margin-bottom:6px;}
.cd-comment-author{font-weight:700;font-size:13.5px;color:var(--text1);}
.cd-comment-time{font-size:12px;color:var(--blue-mid);}
.cd-comment-text{font-size:13.5px;color:var(--text2);line-height:1.5;}
.cd-comment-dots{width:28px;height:28px;border-radius:6px;border:none;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--blue-mid);}
.cd-comment-dots svg{width:16px;height:16px;stroke:currentColor;}

/* Files */
.cd-add-files-btn{display:flex;align-items:center;gap:6px;padding:6px 14px;border:1px solid transparent;background:transparent;font-size:13px;font-weight:600;color:var(--blue-mid);cursor:pointer;font-family:var(--font-body);border-radius:8px;margin-bottom:20px;}
.cd-add-files-btn:hover{background:var(--blue-light);}
.cd-add-files-btn svg{width:14px;height:14px;stroke:var(--blue-mid);}
.cd-files-grid{display:flex;flex-wrap:wrap;gap:12px;}
.cd-file-card{display:flex;align-items:center;gap:10px;border:1px solid var(--border);border-radius:10px;padding:10px 14px;width:220px;background:#FAFBFF;position:relative;}
.cd-file-icon{width:36px;height:36px;border-radius:8px;background:var(--blue-mid);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.cd-file-icon svg{width:18px;height:18px;}
.cd-file-name{font-size:12.5px;font-weight:600;color:var(--text1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:120px;}
.cd-file-time{font-size:11px;color:var(--blue-mid);margin-top:2px;}
.cd-file-rm{position:absolute;top:6px;right:6px;width:20px;height:20px;border-radius:4px;border:none;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text3);opacity:0;transition:opacity .15s;}
.cd-file-card:hover .cd-file-rm{opacity:1;}
.cd-file-rm svg{width:12px;height:12px;stroke:currentColor;}
.cd-empty{text-align:center;padding:32px;color:var(--text3);font-size:13px;}

/* Renewal */
.cd-renewal-form{background:#F7F9FC;border:1px solid var(--border);border-radius:12px;padding:20px 24px;margin-bottom:20px;}
.cd-ren-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px 20px;margin-bottom:16px;}
@media(max-width:700px){.cd-ren-grid{grid-template-columns:1fr;}}
.cd-field{display:flex;flex-direction:column;gap:5px;}
.cd-ren-label{font-size:12.5px;font-weight:600;color:var(--text2);display:flex;align-items:center;gap:4px;}
.cf-help{width:16px;height:16px;border-radius:50%;background:#E5E7EB;display:inline-flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:var(--text3);cursor:help;}
.cd-ren-input{height:40px;border-radius:9px;border:1px solid var(--border);background:#fff;padding:0 12px;font-size:13.5px;color:var(--text1);outline:none;font-family:var(--font-body);width:100%;box-sizing:border-box;transition:border-color .18s;}
.cd-ren-input:focus{border-color:rgba(19,79,136,.45);box-shadow:0 0 0 3px rgba(19,79,136,.1);}
.cd-ren-actions{display:flex;justify-content:flex-end;gap:8px;}
.cd-no-record{display:flex;flex-direction:column;align-items:center;gap:10px;padding:32px 0;color:var(--text3);font-size:13.5px;}
.cd-renewals-list{border:1px solid var(--border);border-radius:10px;overflow:hidden;}
.cd-renewal-row{display:flex;gap:40px;padding:12px 16px;border-bottom:1px solid #F2F4FB;font-size:13px;color:var(--text1);}
.cd-renewal-row:last-child{border-bottom:none;}

/* Toast */
.ct-toast{position:fixed;bottom:28px;right:28px;background:#fff;border:1px solid var(--border);border-radius:12px;padding:13px 20px;font-size:13px;font-weight:600;color:var(--text1);box-shadow:0 8px 24px rgba(0,0,0,.12);z-index:999;}
.ct-toast-anim-enter-active,.ct-toast-anim-leave-active{transition:all .3s cubic-bezier(.22,1,.36,1);}
.ct-toast-anim-enter-from,.ct-toast-anim-leave-to{opacity:0;transform:translateY(12px);}
</style>
