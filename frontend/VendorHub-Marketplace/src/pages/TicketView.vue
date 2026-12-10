<template>
  <div v-if="ticket" class="ticket-view-layout">
    <!-- Left: Conversation -->
    <div class="tv-main">
      <!-- Top bar -->
      <div class="tv-topbar a1">
        <div class="tv-actions-left">
          <button class="tv-btn" @click="$router.push('/tickets')" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><polyline points="15 18 9 12 15 6"/></svg>
            Back
          </button>
          <button class="tv-btn" type="button" @click="showReply = true">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><polyline points="9 14 4 9 9 4"/><path d="M20 20v-7a4 4 0 0 0-4-4H4"/></svg>
            Reply
          </button>
          <button class="tv-btn" type="button" @click="confirmClose">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11 14 15 10"/></svg>
            Close
          </button>
          <button class="tv-btn danger" type="button" @click="confirmDelete">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M9 6V4h6v2"/></svg>
            Delete
          </button>
        </div>
      </div>

      <!-- Subject & Status -->
      <div class="tv-subject-bar a1">
        <div>
          <h1 class="tv-subject">{{ ticket.subject }}</h1>
          <div class="tv-meta">
            <span class="tv-id">#{{ ticket.id }}</span>
            <span class="tv-dot">·</span>
            <span>Requested On <strong>{{ formatDate(ticket.requestedOn) }}</strong></span>
            <span class="tv-dot">·</span>
            <span>Deadline <strong>{{ ticket.deadline }}</strong></span>
          </div>
        </div>
        <div class="tv-status-wrap">
          <span class="status-badge-lg" :class="statusClass(ticket.status)">
            <span class="status-dot-lg"></span>
            {{ ticket.status }}
          </span>
        </div>
      </div>

      <!-- Conversation Thread -->
      <div class="tv-thread a2">
        <div
          v-for="reply in ticket.replies"
          :key="reply.id"
          class="thread-item"
          :class="{ 'is-me': reply.isMe }"
        >
          <div class="thread-avatar" :class="avatarClass(reply.author)">{{ avatarLetters(reply.author) }}</div>
          <div class="thread-bubble">
            <div class="thread-header">
              <span class="thread-author">{{ reply.author }}</span>
              <span class="thread-role">{{ reply.role }}</span>
              <span class="thread-time">{{ formatDate(reply.date) }}</span>
            </div>
            <div class="thread-body" v-html="reply.body"></div>
          </div>
        </div>

        <div v-if="ticket.replies.length === 0" class="no-replies">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2"><path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/></svg>
          <p>No replies yet</p>
          <span>Be the first to respond to this ticket</span>
          <button class="btn pri" style="margin-top:12px;" @click="showReply = true" type="button">Reply Now</button>
        </div>
      </div>

      <!-- Reply Box -->
      <div v-if="showReply" class="tv-reply-box a2">
        <div class="reply-to-line">
          <span class="rt-label">To:</span>
          <span class="rt-name">{{ ticket.requester.name }}</span>
        </div>
        <div class="rich-editor-wrap">
          <div class="rich-toolbar">
            <button type="button" class="rt-btn" @click="execCmd('bold')"><strong>B</strong></button>
            <button type="button" class="rt-btn" @click="execCmd('italic')"><em>I</em></button>
            <button type="button" class="rt-btn" @click="execCmd('underline')"><u>U</u></button>
            <div class="rt-divider"></div>
            <button type="button" class="rt-btn" @click="execCmd('insertOrderedList')">1.</button>
            <button type="button" class="rt-btn" @click="execCmd('insertUnorderedList')">•</button>
            <div class="rt-divider"></div>
            <button type="button" class="rt-btn emoji-btn" @click="insertEmoji">☺</button>
          </div>
          <div
            ref="replyEditor"
            class="rich-content"
            contenteditable="true"
            data-placeholder="Write your reply here…"
          ></div>
        </div>
        <div class="upload-area">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" style="width:16px;height:16px;stroke:#134F88;"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
          <label class="upload-label" style="cursor:pointer;">
            Upload File
            <input type="file" style="display:none;" multiple />
          </label>
        </div>
        <div class="reply-actions">
          <div class="reply-actions-left">
            <button class="btn pri split-btn" @click="submitReply" type="button">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" style="width:14px;height:14px;stroke:currentColor;"><polyline points="9 14 4 9 9 4"/><path d="M20 20v-7a4 4 0 0 0-4-4H4"/></svg>
              Submit
            </button>
            <div class="template-btn-wrap">
              <button class="btn ghost split-icon" type="button" @click="showTemplates = !showTemplates">
                ⚡ Apply Template
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" style="width:12px;height:12px;stroke:currentColor;"><polyline points="6 9 12 15 18 9"/></svg>
              </button>
              <div v-if="showTemplates" class="template-menu">
                <button v-for="tmpl in templates" :key="tmpl.label" @click="applyTemplate(tmpl)" type="button">
                  {{ tmpl.label }}
                </button>
              </div>
            </div>
          </div>
          <button class="btn ghost" type="button" @click="cancelReply">Cancel</button>
        </div>
      </div>
    </div>

    <!-- Right: Details & Contact -->
    <div class="tv-sidebar a3">
      <!-- Tabs -->
      <div class="tvs-tabs">
        <button class="tvs-tab" :class="{ active: sideTab === 'details' }" @click="sideTab = 'details'" type="button">Details</button>
        <button class="tvs-tab" :class="{ active: sideTab === 'contact' }" @click="sideTab = 'contact'" type="button">Contact</button>
      </div>

      <!-- Details Tab -->
      <div v-if="sideTab === 'details'" class="tvs-content">
        <!-- Agent -->
        <div class="tvs-field">
          <div class="tvs-label">Agent</div>
          <div class="input-with-add">
            <select v-model="localTicket.agent" class="tvs-select" @change="saveField('agent', localTicket.agent)">
              <option value="">-- Unassigned --</option>
              <option v-for="a in agents" :key="a" :value="a">{{ a }}</option>
            </select>
            <button class="add-btn" type="button">Add</button>
          </div>
        </div>
        <!-- Priority -->
        <div class="tvs-field">
          <div class="tvs-label">Priority</div>
          <select v-model="localTicket.priority" class="tvs-select" @change="saveField('priority', localTicket.priority)">
            <option v-for="p in priorities" :key="p" :value="p">{{ p }}</option>
          </select>
        </div>
        <!-- Type -->
        <div class="tvs-field">
          <div class="tvs-label">Type</div>
          <div class="input-with-add">
            <select v-model="localTicket.type" class="tvs-select" @change="saveField('type', localTicket.type)">
              <option value="">--</option>
              <option v-for="t in ticketTypes" :key="t" :value="t">{{ t }}</option>
            </select>
            <button class="add-btn" type="button">Add</button>
          </div>
        </div>
        <!-- Channel -->
        <div class="tvs-field">
          <div class="tvs-label">Channel Name</div>
          <div class="input-with-add">
            <select v-model="localTicket.channelName" class="tvs-select" @change="saveField('channelName', localTicket.channelName)">
              <option value="">--</option>
              <option v-for="c in channelNames" :key="c" :value="c">{{ c }}</option>
            </select>
            <button class="add-btn" type="button">Add</button>
          </div>
        </div>
        <!-- Status -->
        <div class="tvs-field">
          <div class="tvs-label">Status</div>
          <select v-model="localTicket.status" class="tvs-select" @change="saveField('status', localTicket.status)">
            <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
          </select>
        </div>
        <!-- Tags -->
        <div class="tvs-field">
          <div class="tvs-label">Tags</div>
          <div class="tvs-tags">
            <span v-for="tag in ticket.tags" :key="tag" class="tvs-tag">
              {{ tag }}
              <button type="button" @click="removeTag(tag)" class="tag-remove">×</button>
            </span>
            <input
              v-model="tagInput"
              class="tvs-tag-input"
              placeholder="Add tag…"
              @keydown.enter.prevent="addTag"
            />
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="tvs-actions">
          <button class="btn pri full" @click="$router.push('/tickets/'+ticket.id+'/edit')" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" style="width:14px;height:14px;stroke:currentColor;margin-right:6px;"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
            Edit Ticket
          </button>
        </div>
      </div>

      <!-- Contact Tab -->
      <div v-if="sideTab === 'contact'" class="tvs-content">
        <!-- Contact Card -->
        <div class="contact-card">
          <div class="cc-avatar" :class="avatarClass(ticket.requester.name)">{{ avatarLetters(ticket.requester.name) }}</div>
          <div class="cc-info">
            <div class="cc-name">{{ ticket.requester.name }}</div>
            <div class="cc-flag">🇸🇦 {{ ticket.requester.country || 'Saudi Arabia' }}</div>
          </div>
        </div>

        <!-- Ticket Donut Chart -->
        <div class="tvs-chart-section">
          <div class="tvs-label" style="margin-bottom:12px;">Tickets</div>
          <div class="donut-wrap">
            <svg class="donut-svg" viewBox="0 0 100 100">
              <circle cx="50" cy="50" r="40" fill="none" stroke="#F2F4FB" stroke-width="16"/>
              <circle v-for="seg in donutSegments" :key="seg.color"
                cx="50" cy="50" r="40" fill="none"
                :stroke="seg.color" stroke-width="16"
                :stroke-dasharray="seg.dash"
                :stroke-dashoffset="seg.offset"
                stroke-linecap="round"
                transform="rotate(-90 50 50)"
              />
              <text x="50" y="54" text-anchor="middle" font-size="14" font-weight="700" fill="#0F1423">{{ allTicketsForContact.length }}</text>
            </svg>
            <div class="donut-legend">
              <div v-for="item in donutItems" :key="item.label" class="donut-li">
                <span class="donut-dot" :style="{ background: item.color }"></span>
                {{ item.label }}
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Tickets -->
        <div class="tvs-label" style="margin:20px 0 10px;">Recent Tickets</div>
        <div class="recent-tickets">
          <div v-for="t in recentTickets" :key="t.id" class="rt-item" @click="$router.push('/tickets/'+t.id)">
            <div class="rt-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5"><path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/></svg>
            </div>
            <div class="rt-info">
              <div class="rt-subject">{{ t.subject }}</div>
              <div class="rt-meta">
                <span class="rt-id">#{{ t.id }}</span>
                <span class="rt-status-dot" :class="'dot-' + t.status.toLowerCase()"></span>
                <span class="rt-status-text">{{ t.status }}</span>
                <span class="rt-time">{{ formatDate(t.requestedOn) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Modal -->
    <div v-if="showDeleteModal" class="modal-backdrop" @click.self="showDeleteModal = false">
      <div class="modal-box">
        <div class="modal-icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" class="modal-icon"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <h3 class="modal-title">Are you sure?</h3>
        <p class="modal-sub">You will not be able to recover the deleted record!</p>
        <div class="modal-actions">
          <button class="btn-delete" @click="doDelete" type="button">Yes, Delete It!</button>
          <button class="btn-cancel" @click="showDeleteModal = false" type="button">Cancel</button>
        </div>
      </div>
    </div>
  </div>

  <div v-else class="not-found">
    <p>Ticket not found.</p>
    <button class="btn pri" @click="$router.push('/tickets')" type="button">Back to Tickets</button>
  </div>
</template>

<script setup>
import { ref, computed, reactive, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useTickets } from '../store/tickets.js'
import { agents, priorities, ticketTypes, channelNames, statuses } from '../data/ticketsMock.js'

const router = useRouter()
const route = useRoute()
const { tickets, getById, updateTicket, deleteTicket, addReply } = useTickets()

const ticket = computed(() => getById(route.params.id))
const localTicket = reactive({})
const sideTab = ref('details')
const showReply = ref(false)
const showDeleteModal = ref(false)
const showTemplates = ref(false)
const replyEditor = ref(null)
const tagInput = ref('')

watch(ticket, (t) => {
  if (t) Object.assign(localTicket, { agent: t.agent || '', priority: t.priority, type: t.type || '', channelName: t.channelName || '', status: t.status })
}, { immediate: true })

const templates = [
  { label: '👋 Initial Response', body: 'Thank you for reaching out! We have received your ticket and will be in touch shortly.' },
  { label: '⏳ Under Investigation', body: 'We are currently investigating your issue and will provide an update within 24 hours.' },
  { label: '✅ Resolution', body: 'We are happy to inform you that your issue has been resolved. Please let us know if you need further assistance.' },
]

const allTicketsForContact = computed(() =>
  ticket.value ? tickets.value.filter(t => t.requester.name === ticket.value.requester.name) : []
)

const recentTickets = computed(() => allTicketsForContact.value.slice(0, 3))

const donutItems = [
  { label: 'Open', color: '#CF1020' },
  { label: 'Pending', color: '#D97706' },
  { label: 'Resolved', color: '#0DB889' },
  { label: 'Closed', color: '#9BA5BC' },
]

const donutSegments = computed(() => {
  const circ = 2 * Math.PI * 40
  const all = allTicketsForContact.value
  const total = all.length || 1
  const counts = donutItems.map(i => all.filter(t => t.status === i.label).length)
  let offset = 0
  return donutItems.map((item, idx) => {
    const pct = counts[idx] / total
    const dash = `${pct * circ} ${circ}`
    const seg = { color: item.color, dash, offset: -offset * circ }
    offset += pct
    return seg
  })
})

function saveField(field, val) { updateTicket(ticket.value.id, { [field]: val || null }) }
function addTag() {
  const t = tagInput.value.trim()
  if (t && ticket.value && !ticket.value.tags.includes(t)) {
    updateTicket(ticket.value.id, { tags: [...ticket.value.tags, t] })
  }
  tagInput.value = ''
}
function removeTag(tag) {
  if (ticket.value) updateTicket(ticket.value.id, { tags: ticket.value.tags.filter(t => t !== tag) })
}

function execCmd(cmd) { document.execCommand(cmd, false, null) }
function insertEmoji() { document.execCommand('insertText', false, '😊') }

function submitReply() {
  const body = replyEditor.value?.innerHTML?.trim()
  if (!body || body === '') return
  addReply(ticket.value.id, { body })
  if (replyEditor.value) replyEditor.value.innerHTML = ''
  showReply.value = false
}

function cancelReply() {
  if (replyEditor.value) replyEditor.value.innerHTML = ''
  showReply.value = false
}

function applyTemplate(tmpl) {
  if (replyEditor.value) replyEditor.value.innerHTML = tmpl.body
  showTemplates.value = false
  showReply.value = true
}

function confirmClose() { saveField('status', 'Closed') }
function confirmDelete() { showDeleteModal.value = true }
function doDelete() { deleteTicket(ticket.value.id); router.push('/tickets') }

function formatDate(d) {
  if (!d) return '—'
  const dt = new Date(d)
  return dt.toLocaleDateString('en-GB', { day: '2-digit', month: '2-digit', year: 'numeric' }) + ' ' +
    dt.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' })
}
function avatarLetters(name) { return name ? name.split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2) : '?' }
function avatarClass(name) {
  if (!name) return 'av-admin'
  if (name === 'Admin') return 'av-admin'
  return ['av-blue', 'av-teal', 'av-mint', 'av-purple'][name.charCodeAt(0) % 4]
}
function statusClass(s) { return { Open: 'stlg-open', Pending: 'stlg-pending', Resolved: 'stlg-resolved', Closed: 'stlg-closed' }[s] || '' }
</script>

<style scoped>
.ticket-view-layout { display:grid; grid-template-columns:1fr 340px; gap:16px; min-height:calc(100vh - 160px); }
@media(max-width:1100px){ .ticket-view-layout{grid-template-columns:1fr;} }

/* Left */
.tv-main { display:flex; flex-direction:column; gap:14px; }

.tv-topbar {
  display:flex; align-items:center; justify-content:space-between;
  background:var(--card); border:1px solid var(--border); border-radius:var(--r);
  padding:12px 20px; box-shadow:var(--shadow-sm);
}
.tv-actions-left { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
.tv-btn {
  display:flex; align-items:center; gap:6px;
  padding:8px 14px; border-radius:9px; font-size:13px; font-weight:600;
  background:var(--bg); border:1.5px solid var(--border); color:var(--text2); cursor:pointer; transition:all .15s;
}
.tv-btn svg { width:15px; height:15px; stroke:currentColor; flex-shrink:0; }
.tv-btn:hover { background:var(--card); color:var(--text1); border-color:#134F88; }
.tv-btn.danger { color:var(--red); }
.tv-btn.danger:hover { background:#FFF0F1; border-color:var(--red); }

.tv-subject-bar {
  background:var(--card); border:1px solid var(--border); border-radius:var(--r);
  padding:20px 24px; display:flex; align-items:flex-start; justify-content:space-between;
  gap:16px; box-shadow:var(--shadow-sm);
}
.tv-subject { font-family:var(--font-display); font-size:20px; font-weight:700; color:var(--text1); margin-bottom:8px; }
.tv-meta { display:flex; align-items:center; gap:8px; font-size:12px; color:var(--text2); flex-wrap:wrap; }
.tv-id { font-family:var(--font-mono); font-weight:700; color:#134F88; }
.tv-dot { color:var(--text3); }

.status-badge-lg {
  display:flex; align-items:center; gap:7px; padding:7px 14px; border-radius:20px;
  font-size:13px; font-weight:700; white-space:nowrap;
}
.stlg-open { background:#FFF0F1; color:#CF1020; }
.stlg-open .status-dot-lg { background:#CF1020; }
.stlg-pending { background:#FFF8ED; color:#D97706; }
.stlg-pending .status-dot-lg { background:#D97706; }
.stlg-resolved { background:#EDFAF5; color:#0DB889; }
.stlg-resolved .status-dot-lg { background:#0DB889; }
.stlg-closed { background:#F2F4FB; color:var(--text2); }
.stlg-closed .status-dot-lg { background:var(--text3); }
.status-dot-lg { width:8px; height:8px; border-radius:50%; flex-shrink:0; }

/* Thread */
.tv-thread {
  background:var(--card); border:1px solid var(--border); border-radius:var(--r);
  padding:24px; display:flex; flex-direction:column; gap:20px; min-height:200px;
  box-shadow:var(--shadow-sm);
}
.thread-item { display:flex; gap:12px; align-items:flex-start; }
.thread-item.is-me { flex-direction:row-reverse; }
.thread-avatar {
  width:36px; height:36px; border-radius:50%; flex-shrink:0;
  display:flex; align-items:center; justify-content:center; font-weight:700; font-size:12px; color:#fff;
}
.av-blue{background:linear-gradient(135deg,#134F88,#2279C7);}
.av-teal{background:linear-gradient(135deg,#49B8BF,#0980A8);}
.av-mint{background:linear-gradient(135deg,#11E3AB,#0DB889);}
.av-purple{background:linear-gradient(135deg,#7C3AED,#9333EA);}
.av-admin{background:linear-gradient(135deg,#134F88,#1A6BAD);}

.thread-bubble {
  background:var(--bg); border:1px solid var(--border); border-radius:12px;
  padding:14px 16px; max-width:85%; flex:1;
}
.thread-item.is-me .thread-bubble { background:#EBEEff; border-color:#d0d9ff; }
.thread-header { display:flex; align-items:center; gap:8px; margin-bottom:8px; flex-wrap:wrap; }
.thread-author { font-weight:700; font-size:13px; color:var(--text1); }
.thread-role { font-size:11px; color:var(--text3); background:var(--card); padding:2px 7px; border-radius:4px; }
.thread-time { font-family:var(--font-mono); font-size:11px; color:var(--text3); margin-left:auto; }
.thread-body { font-size:13px; color:var(--text1); line-height:1.6; }

.no-replies {
  display:flex; flex-direction:column; align-items:center; gap:8px;
  color:var(--text3); padding:40px 20px; text-align:center;
}
.no-replies svg { width:48px; height:48px; stroke:var(--text3); }
.no-replies p { font-weight:600; color:var(--text2); }
.no-replies span { font-size:12px; }

/* Reply Box */
.tv-reply-box {
  background:var(--card); border:1px solid var(--border); border-radius:var(--r);
  padding:20px; box-shadow:var(--shadow-sm);
}
.reply-to-line { display:flex; align-items:center; gap:8px; margin-bottom:14px; padding-bottom:12px; border-bottom:1px solid var(--border); }
.rt-label { font-size:12px; font-weight:700; color:var(--text3); text-transform:uppercase; letter-spacing:.08em; }
.rt-name { font-size:13px; font-weight:600; color:var(--text1); }

.rich-editor-wrap { border:1.5px solid var(--border); border-radius:10px; overflow:hidden; }
.rich-editor-wrap:focus-within { border-color:#134F88; box-shadow:0 0 0 3px rgba(19,79,136,.08); }
.rich-toolbar { display:flex; align-items:center; gap:2px; padding:8px 12px; background:var(--bg); border-bottom:1px solid var(--border); }
.rt-btn { width:30px; height:30px; border-radius:6px; background:none; border:none; cursor:pointer; font-size:13px; color:var(--text2); display:flex; align-items:center; justify-content:center; transition:all .12s; }
.rt-btn:hover { background:var(--card); color:var(--text1); }
.rt-divider { width:1px; height:18px; background:var(--border); margin:0 4px; }
.emoji-btn { font-size:16px; }
.rich-content { padding:14px; min-height:100px; outline:none; font-size:13px; color:var(--text1); font-family:var(--font-body); line-height:1.6; }
.rich-content:empty::before { content:attr(data-placeholder); color:var(--text3); }

.upload-area { display:flex; align-items:center; gap:8px; margin-top:12px; padding:8px 12px; border:1.5px dashed var(--border); border-radius:10px; background:var(--bg); }
.upload-label { font-size:13px; font-weight:600; color:#134F88; cursor:pointer; }

.reply-actions { display:flex; align-items:center; justify-content:space-between; margin-top:14px; gap:10px; }
.reply-actions-left { display:flex; align-items:center; gap:8px; }
.split-btn { border-radius:10px 0 0 10px !important; }
.split-icon { border-radius:0 10px 10px 0 !important; border-left:none !important; display:flex; align-items:center; gap:6px; font-size:12px; }
.template-btn-wrap { position:relative; }
.template-menu {
  position:absolute; bottom:100%; left:0; margin-bottom:6px;
  background:var(--card); border:1px solid var(--border); border-radius:10px;
  box-shadow:0 8px 24px rgba(2,29,165,.12); z-index:100; min-width:200px; overflow:hidden;
}
.template-menu button { display:block; width:100%; padding:10px 14px; font-size:13px; color:var(--text1); background:none; border:none; cursor:pointer; text-align:left; transition:background .12s; }
.template-menu button:hover { background:var(--bg); }

/* Right Sidebar */
.tv-sidebar {
  background:var(--card); border:1px solid var(--border); border-radius:var(--r);
  box-shadow:var(--shadow-sm); overflow:hidden; align-self:start;
  position:sticky; top:calc(var(--hh) + 20px);
}
.tvs-tabs { display:flex; border-bottom:1px solid var(--border); }
.tvs-tab {
  flex:1; padding:14px; font-size:13px; font-weight:600; color:var(--text2);
  background:none; border:none; cursor:pointer; transition:all .15s;
  border-bottom:2px solid transparent; margin-bottom:-1px;
}
.tvs-tab.active { color:#134F88; border-bottom-color:#134F88; }
.tvs-content { padding:18px; display:flex; flex-direction:column; gap:14px; }

.tvs-label { font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--text3); }
.tvs-field { display:flex; flex-direction:column; gap:6px; }
.tvs-select {
  padding:8px 12px; border:1.5px solid var(--border); border-radius:9px;
  font-size:13px; color:var(--text1); background:var(--card); font-family:var(--font-body); width:100%;
}
.tvs-select:focus { outline:none; border-color:#134F88; }
.input-with-add { display:flex; gap:6px; }
.input-with-add .tvs-select { flex:1; }
.add-btn { padding:8px 12px; border-radius:9px; background:#EBEEff; color:#134F88; border:1.5px solid #d0d9ff; font-size:12px; font-weight:700; cursor:pointer; white-space:nowrap; transition:all .12s; }
.add-btn:hover { background:#134F88; color:#fff; }

.tvs-tags { display:flex; flex-wrap:wrap; gap:5px; padding:7px 10px; border:1.5px solid var(--border); border-radius:9px; min-height:38px; }
.tvs-tag { display:flex; align-items:center; gap:4px; background:#EBEEff; color:#134F88; border-radius:5px; padding:2px 9px; font-size:11px; font-weight:600; }
.tag-remove { background:none; border:none; cursor:pointer; color:inherit; font-size:14px; opacity:.6; padding:0; }
.tag-remove:hover { opacity:1; }
.tvs-tag-input { border:none; outline:none; font-size:12px; color:var(--text1); background:transparent; flex:1; min-width:80px; font-family:var(--font-body); }

.tvs-actions { margin-top:4px; }
.btn.full { width:100%; justify-content:center; }

/* Contact Tab */
.contact-card { display:flex; align-items:center; gap:12px; padding:14px; background:var(--bg); border-radius:10px; }
.cc-avatar { width:42px; height:42px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:14px; color:#fff; flex-shrink:0; }
.cc-name { font-size:14px; font-weight:700; color:var(--text1); }
.cc-flag { font-size:12px; color:var(--text2); margin-top:2px; }

/* Donut */
.donut-wrap { display:flex; align-items:center; gap:16px; }
.donut-svg { width:80px; height:80px; flex-shrink:0; }
.donut-legend { display:flex; flex-direction:column; gap:6px; }
.donut-li { display:flex; align-items:center; gap:7px; font-size:12px; color:var(--text2); }
.donut-dot { width:10px; height:10px; border-radius:50%; flex-shrink:0; }

/* Recent tickets */
.recent-tickets { display:flex; flex-direction:column; gap:8px; }
.rt-item {
  display:flex; align-items:center; gap:10px; padding:10px 12px;
  background:var(--bg); border-radius:9px; cursor:pointer; transition:background .12s;
}
.rt-item:hover { background:#EBEEff; }
.rt-icon { width:30px; height:30px; border-radius:8px; background:#134F88; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.rt-icon svg { width:15px; height:15px; stroke:#fff; }
.rt-info { flex:1; min-width:0; }
.rt-subject { font-size:12px; font-weight:600; color:var(--text1); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.rt-meta { display:flex; align-items:center; gap:5px; margin-top:2px; flex-wrap:wrap; }
.rt-id { font-family:var(--font-mono); font-size:10px; color:#134F88; font-weight:700; }
.rt-status-dot { width:6px; height:6px; border-radius:50%; }
.dot-open{background:#CF1020;} .dot-pending{background:#D97706;} .dot-resolved{background:#0DB889;} .dot-closed{background:var(--text3);}
.rt-status-text { font-size:10px; color:var(--text2); font-weight:600; }
.rt-time { font-family:var(--font-mono); font-size:10px; color:var(--text3); margin-left:auto; }

/* Not found */
.not-found { display:flex; flex-direction:column; align-items:center; gap:16px; padding:60px 20px; color:var(--text2); }

/* Modal */
.modal-backdrop { position:fixed; inset:0; background:rgba(2,29,165,.18); backdrop-filter:blur(4px); display:flex; align-items:center; justify-content:center; z-index:1000; }
.modal-box { background:var(--card); border-radius:18px; padding:40px 36px; text-align:center; width:100%; max-width:420px; box-shadow:0 24px 64px rgba(2,29,165,.2); animation:fadeUp .25s cubic-bezier(.22,1,.36,1); }
.modal-icon-wrap { display:flex; justify-content:center; margin-bottom:16px; }
.modal-icon { width:60px; height:60px; stroke:#D97706; }
.modal-title { font-family:var(--font-display); font-size:20px; font-weight:700; color:var(--text1); margin-bottom:8px; }
.modal-sub { font-size:13px; color:var(--text2); margin-bottom:28px; }
.modal-actions { display:flex; gap:10px; justify-content:center; }
.btn-delete { padding:10px 24px; border-radius:10px; background:#134F88; color:#fff; font-size:14px; font-weight:700; border:none; cursor:pointer; }
.btn-cancel { padding:10px 24px; border-radius:10px; background:var(--bg); color:var(--text2); font-size:14px; font-weight:600; border:1px solid var(--border); cursor:pointer; }
</style>
