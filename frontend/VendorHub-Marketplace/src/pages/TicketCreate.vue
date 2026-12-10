<template>
  <div>
    <div class="grad-bar a1"></div>

    <!-- Breadcrumb -->
    <div class="breadcrumb a1">
      <button class="bc-back" @click="$router.push('/tickets')" type="button">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Tickets
      </button>
      <span class="bc-sep">/</span>
      <span class="bc-current">{{ isEdit ? 'Edit Ticket' : 'Create Ticket' }}</span>
    </div>

    <div class="ph a1">
      <div>
        <div class="ph-title">{{ isEdit ? 'Edit Ticket' : 'Ticket Details' }}</div>
        <div class="ph-sub">{{ isEdit ? 'Update the ticket information below' : 'Fill in the details to create a new support ticket' }}</div>
      </div>
    </div>

    <form class="tkt-form a2" @submit.prevent="handleSubmit">
      <!-- Requester Type -->
      <div class="form-section">
        <div class="fs-header">
          <div class="fs-number">1</div>
          <div>
            <div class="fs-title">Requester Information</div>
            <div class="fs-sub">Who is submitting this ticket?</div>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Requester <span class="req-star">*</span></label>
            <div class="radio-group">
              <label v-for="t in ['Tenant', 'Employee', 'Lead']" :key="t" class="radio-opt" :class="{ active: form.requesterType === t }">
                <input type="radio" :value="t" v-model="form.requesterType" />
                <span class="radio-circle"></span>
                {{ t }}
              </label>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Requester Name <span class="req-star">*</span></label>
            <div class="input-with-avatar">
              <div class="ia-avatar" :class="avatarClass(form.requesterName)">{{ avatarLetters(form.requesterName) }}</div>
              <select v-model="form.requesterName" class="form-select" :required="true">
                <option value="">Select requester…</option>
                <option v-for="n in requesterNames" :key="n" :value="n">{{ n }}</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- Ticket Meta -->
      <div class="form-section">
        <div class="fs-header">
          <div class="fs-number">2</div>
          <div>
            <div class="fs-title">Ticket Configuration</div>
            <div class="fs-sub">Set agent, priority, type and channel</div>
          </div>
        </div>
        <div class="form-row four-col">
          <div class="form-group">
            <label class="form-label">Agent <span class="req-star">*</span></label>
            <div class="input-with-add">
              <select v-model="form.agent" class="form-select">
                <option value="">Select agent…</option>
                <option v-for="a in agents" :key="a" :value="a">{{ a }}</option>
              </select>
              <button type="button" class="add-btn" @click="addNew('agent')">Add</button>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Priority</label>
            <select v-model="form.priority" class="form-select">
              <option v-for="p in priorities" :key="p" :value="p">{{ p }}</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Type</label>
            <div class="input-with-add">
              <select v-model="form.type" class="form-select">
                <option value="">Select type…</option>
                <option v-for="t in ticketTypes" :key="t" :value="t">{{ t }}</option>
              </select>
              <button type="button" class="add-btn" @click="addNew('type')">Add</button>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Channel Name</label>
            <div class="input-with-add">
              <select v-model="form.channelName" class="form-select">
                <option value="">Select channel…</option>
                <option v-for="c in channelNames" :key="c" :value="c">{{ c }}</option>
              </select>
              <button type="button" class="add-btn" @click="addNew('channel')">Add</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Service & Tags -->
      <div class="form-section">
        <div class="fs-header">
          <div class="fs-number">3</div>
          <div>
            <div class="fs-title">Service & Classification</div>
            <div class="fs-sub">Service category and tags for easy filtering</div>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Service</label>
            <select v-model="form.service" class="form-select">
              <option value="">Select service…</option>
              <option v-for="s in services" :key="s" :value="s">{{ s }}</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Tags</label>
            <div class="tags-input-wrap">
              <div class="tags-display">
                <span v-for="tag in form.tags" :key="tag" class="form-tag">
                  {{ tag }}
                  <button type="button" @click="removeTag(tag)" class="tag-remove">×</button>
                </span>
                <input
                  v-model="tagInput"
                  class="tags-text-input"
                  placeholder="Type and press Enter…"
                  @keydown.enter.prevent="addTag"
                  @keydown.comma.prevent="addTag"
                />
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Subject & Description -->
      <div class="form-section">
        <div class="fs-header">
          <div class="fs-number">4</div>
          <div>
            <div class="fs-title">Ticket Content</div>
            <div class="fs-sub">Subject and detailed description</div>
          </div>
        </div>

        <div class="form-group full-width">
          <label class="form-label">Ticket Subject <span class="req-star">*</span></label>
          <input
            v-model="form.subject"
            type="text"
            class="form-input"
            placeholder="Brief summary of the issue…"
            required
          />
        </div>

        <div class="form-group full-width" style="margin-top:16px;">
          <label class="form-label">Description <span class="req-star">*</span></label>
          <div class="rich-editor-wrap">
            <div class="rich-toolbar">
              <button type="button" class="rt-btn" title="Bold" @click="execCmd('bold')"><strong>B</strong></button>
              <button type="button" class="rt-btn" title="Italic" @click="execCmd('italic')"><em>I</em></button>
              <button type="button" class="rt-btn" title="Underline" @click="execCmd('underline')"><u>U</u></button>
              <div class="rt-divider"></div>
              <button type="button" class="rt-btn" title="Ordered List" @click="execCmd('insertOrderedList')">1.</button>
              <button type="button" class="rt-btn" title="Unordered List" @click="execCmd('insertUnorderedList')">•</button>
              <div class="rt-divider"></div>
              <button type="button" class="rt-btn emoji-btn" @click="insertEmoji">☺</button>
            </div>
            <div
              ref="editorEl"
              class="rich-content"
              contenteditable="true"
              @input="form.description = $event.target.innerHTML"
              :data-placeholder="'Describe the issue in detail…'"
            ></div>
          </div>
          <div class="upload-area">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" style="width:16px;height:16px;stroke:#134F88;"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
            <label class="upload-label" style="cursor:pointer;">
              Upload File
              <input type="file" style="display:none;" @change="handleFile" multiple />
            </label>
            <div v-if="uploadedFiles.length" class="uploaded-list">
              <span v-for="f in uploadedFiles" :key="f.name" class="uploaded-file">
                📎 {{ f.name }}
                <button type="button" @click="removeFile(f.name)" class="tag-remove">×</button>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="form-actions">
        <button type="button" class="btn ghost" @click="$router.push('/tickets')">Cancel</button>
        <button type="submit" class="btn pri" :disabled="saving">
          <svg v-if="saving" viewBox="0 0 24 24" fill="none" stroke-width="2" style="width:14px;height:14px;stroke:currentColor;margin-right:6px;animation:spin .8s linear infinite;"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
          <svg v-else viewBox="0 0 24 24" fill="none" stroke-width="2" style="width:14px;height:14px;stroke:currentColor;margin-right:6px;"><polyline points="20 6 9 17 4 12"/></svg>
          {{ saving ? 'Saving…' : (isEdit ? 'Update Ticket' : 'Save Ticket') }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useTickets } from '../store/tickets.js'
import { agents, services, ticketTypes, channelNames, priorities } from '../data/ticketsMock.js'

const router = useRouter()
const route = useRoute()
const { getById, createTicket, updateTicket } = useTickets()

const isEdit = route.path.includes('/edit')
const ticketId = route.params.id
const editorEl = ref(null)

const requesterNames = ['Ahmed Alsaddat', 'Abdul Azeez Al Fariz', 'Mohammed Mubarkoot', 'Ahmed', 'Admin', 'm.samir@silkysys.com', 'Finance Team']

const form = ref({
  requesterType: 'Tenant',
  requesterName: '',
  agent: '',
  priority: 'Low',
  type: '',
  channelName: '',
  service: '',
  tags: [],
  subject: '',
  description: '',
})

const tagInput = ref('')
const uploadedFiles = ref([])
const saving = ref(false)

onMounted(() => {
  if (isEdit && ticketId) {
    const t = getById(ticketId)
    if (t) {
      form.value = {
        requesterType: t.requester.type,
        requesterName: t.requester.name,
        agent: t.agent || '',
        priority: t.priority,
        type: t.type || '',
        channelName: t.channelName || '',
        service: t.service || '',
        tags: [...t.tags],
        subject: t.subject,
        description: t.description,
      }
      if (editorEl.value) editorEl.value.innerHTML = t.description || ''
    }
  }
})

function addTag() {
  const t = tagInput.value.trim().replace(/,$/, '')
  if (t && !form.value.tags.includes(t)) form.value.tags.push(t)
  tagInput.value = ''
}
function removeTag(t) { form.value.tags = form.value.tags.filter(x => x !== t) }
function execCmd(cmd) { document.execCommand(cmd, false, null) }
function insertEmoji() { document.execCommand('insertText', false, '😊') }
function handleFile(e) { for (const f of e.target.files) if (!uploadedFiles.value.find(x => x.name === f.name)) uploadedFiles.value.push(f) }
function removeFile(name) { uploadedFiles.value = uploadedFiles.value.filter(f => f.name !== name) }
function addNew(type) { /* Could open a modal for adding new options */ alert(`Add new ${type} coming soon`) }

async function handleSubmit() {
  if (!form.value.requesterName || !form.value.subject) return
  saving.value = true
  await new Promise(r => setTimeout(r, 600))
  const data = {
    requester: { name: form.value.requesterName, type: form.value.requesterType, avatar: null },
    agent: form.value.agent || null,
    priority: form.value.priority,
    status: 'Open',
    type: form.value.type || null,
    channelName: form.value.channelName || null,
    service: form.value.service || null,
    tags: form.value.tags,
    subject: form.value.subject,
    description: editorEl.value?.innerHTML || form.value.description,
    deadline: new Date(Date.now() + 86400000).toISOString().split('T')[0],
  }
  if (isEdit) {
    updateTicket(ticketId, data)
    router.push('/tickets/' + ticketId)
  } else {
    const t = createTicket(data)
    router.push('/tickets/' + t.id)
  }
}

function avatarLetters(name) { return name ? name.split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2) : '?' }
function avatarClass(name) {
  if (!name) return 'av-blue'
  return ['av-blue', 'av-teal', 'av-mint', 'av-purple'][name.charCodeAt(0) % 4]
}
</script>

<style scoped>
@keyframes spin { to { transform: rotate(360deg); } }
.breadcrumb { display:flex;align-items:center;gap:8px;margin-bottom:16px; }
.bc-back { display:flex;align-items:center;gap:5px;background:none;border:none;cursor:pointer;font-size:13px;font-weight:600;color:#134F88;padding:0; }
.bc-back svg { width:16px;height:16px;stroke:#134F88;stroke-width:2; }
.bc-sep { color:var(--text3); }
.bc-current { font-size:13px;color:var(--text2); }

.tkt-form { display:flex;flex-direction:column;gap:16px; }

.form-section {
  background:var(--card);border:1px solid var(--border);border-radius:var(--r);
  padding:28px;box-shadow:var(--shadow-sm);
}
.fs-header { display:flex;align-items:flex-start;gap:14px;margin-bottom:24px; }
.fs-number {
  width:28px;height:28px;border-radius:50%;background:#134F88;color:#fff;
  display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;margin-top:2px;
}
.fs-title { font-family:var(--font-display);font-size:15px;font-weight:700;color:var(--text1); }
.fs-sub { font-size:12px;color:var(--text3);margin-top:2px; }

.form-row { display:grid;grid-template-columns:1fr 1fr;gap:20px; }
.form-row.four-col { grid-template-columns:repeat(4,1fr); }
@media(max-width:900px){ .form-row.four-col{grid-template-columns:repeat(2,1fr);} }
@media(max-width:600px){ .form-row,.form-row.four-col{grid-template-columns:1fr;} }

.form-group { display:flex;flex-direction:column;gap:7px; }
.form-group.full-width { grid-column:1/-1; }
.form-label { font-size:12px;font-weight:600;color:var(--text2);letter-spacing:.01em; }
.req-star { color:var(--red); }

.form-input, .form-select {
  padding:10px 14px;border:1.5px solid var(--border);border-radius:10px;
  font-size:13px;color:var(--text1);background:var(--card);font-family:var(--font-body);
  width:100%;transition:border-color .15s;outline:none;
}
.form-input:focus, .form-select:focus { border-color:#134F88;box-shadow:0 0 0 3px rgba(19,79,136,.08); }

.radio-group { display:flex;gap:10px;flex-wrap:wrap; }
.radio-opt {
  display:flex;align-items:center;gap:7px;padding:8px 16px;
  border:1.5px solid var(--border);border-radius:10px;cursor:pointer;
  font-size:13px;font-weight:500;color:var(--text2);transition:all .15s;user-select:none;
}
.radio-opt input { display:none; }
.radio-circle {
  width:15px;height:15px;border-radius:50%;border:2px solid var(--border);
  background:transparent;flex-shrink:0;transition:all .15s;
}
.radio-opt.active { border-color:#134F88;background:#EBEEff;color:#134F88; }
.radio-opt.active .radio-circle { border-color:#134F88;background:#134F88;box-shadow:0 0 0 2px rgba(19,79,136,.2); }

.input-with-avatar { display:flex;align-items:center;gap:10px; }
.ia-avatar {
  width:34px;height:34px;border-radius:50%;flex-shrink:0;
  display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:#fff;
}
.av-blue{background:linear-gradient(135deg,#134F88,#2279C7);}
.av-teal{background:linear-gradient(135deg,#49B8BF,#0980A8);}
.av-mint{background:linear-gradient(135deg,#11E3AB,#0DB889);}
.av-purple{background:linear-gradient(135deg,#7C3AED,#9333EA);}
.input-with-avatar .form-select { flex:1; }

.input-with-add { display:flex;gap:8px;align-items:center; }
.input-with-add .form-select { flex:1; }
.add-btn {
  padding:10px 14px;border-radius:10px;background:#EBEEff;color:#134F88;
  border:1.5px solid #d0d9ff;font-size:12px;font-weight:700;cursor:pointer;
  white-space:nowrap;transition:all .12s;flex-shrink:0;
}
.add-btn:hover { background:#134F88;color:#fff; }

.tags-input-wrap {
  border:1.5px solid var(--border);border-radius:10px;padding:8px 12px;
  background:var(--card);min-height:44px;cursor:text;transition:border-color .15s;
}
.tags-input-wrap:focus-within { border-color:#134F88;box-shadow:0 0 0 3px rgba(19,79,136,.08); }
.tags-display { display:flex;flex-wrap:wrap;gap:6px;align-items:center; }
.form-tag {
  display:flex;align-items:center;gap:5px;background:#EBEEff;color:#134F88;
  border-radius:6px;padding:3px 10px;font-size:12px;font-weight:600;
}
.tag-remove { background:none;border:none;cursor:pointer;color:inherit;font-size:15px;line-height:1;padding:0;opacity:.6; }
.tag-remove:hover { opacity:1; }
.tags-text-input { border:none;outline:none;font-size:13px;color:var(--text1);flex:1;min-width:120px;background:transparent;font-family:var(--font-body); }

.rich-editor-wrap { border:1.5px solid var(--border);border-radius:10px;overflow:hidden;transition:border-color .15s; }
.rich-editor-wrap:focus-within { border-color:#134F88;box-shadow:0 0 0 3px rgba(19,79,136,.08); }
.rich-toolbar {
  display:flex;align-items:center;gap:2px;padding:8px 12px;
  background:var(--bg);border-bottom:1px solid var(--border);
}
.rt-btn {
  width:30px;height:30px;border-radius:6px;background:none;border:none;cursor:pointer;
  font-size:13px;color:var(--text2);display:flex;align-items:center;justify-content:center;transition:all .12s;
}
.rt-btn:hover { background:var(--card);color:var(--text1); }
.rt-divider { width:1px;height:18px;background:var(--border);margin:0 4px; }
.emoji-btn { font-size:16px; }
.rich-content {
  padding:14px;min-height:120px;outline:none;font-size:13px;color:var(--text1);
  font-family:var(--font-body);line-height:1.6;
}
.rich-content:empty::before { content:attr(data-placeholder);color:var(--text3); }

.upload-area {
  display:flex;align-items:center;gap:8px;margin-top:12px;padding:10px 14px;
  border:1.5px dashed var(--border);border-radius:10px;background:var(--bg);flex-wrap:wrap;
}
.upload-label { font-size:13px;font-weight:600;color:#134F88;cursor:pointer; }
.upload-label:hover { text-decoration:underline; }
.uploaded-list { display:flex;gap:6px;flex-wrap:wrap; }
.uploaded-file {
  display:flex;align-items:center;gap:5px;background:var(--card);border:1px solid var(--border);
  border-radius:6px;padding:3px 10px;font-size:12px;color:var(--text2);
}

.form-actions {
  display:flex;justify-content:flex-end;gap:10px;align-items:center;
  padding:20px 28px;background:var(--card);border:1px solid var(--border);border-radius:var(--r);
  box-shadow:var(--shadow-sm);
}
</style>
