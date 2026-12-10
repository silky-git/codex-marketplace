<template>
  <div>
    <div class="grad-bar a1"></div>
    <div class="ph a1">
      <div>
        <div class="ph-title">Lead Form Builder</div>
        <div class="ph-sub">Customize your lead capture form fields</div>
      </div>
      <div style="display:flex;gap:8px;">
        <button class="btn ghost" @click="$router.push('/leads')">← Back</button>
        <button class="btn pri" @click="copyCode">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          Copy iframe
        </button>
      </div>
    </div>

    <div class="lfb-layout a2">
      <!-- Left: Field editor -->
      <div class="lfb-editor">
        <div class="card">
          <div class="card-hd">
            <div class="card-t">Form Fields</div>
            <button class="btn ghost" style="font-size:12px;padding:5px 12px;" @click="addField">+ Add Field</button>
          </div>

          <table style="width:100%;border-collapse:collapse;">
            <thead>
              <tr>
                <th style="width:30px;"></th>
                <th>Field</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(field, idx) in fields" :key="field.id" class="lfb-row" draggable="true"
                @dragstart="dragStart(idx)" @dragover.prevent="dragOver(idx)" @drop="drop(idx)">
                <td>
                  <div class="lfb-drag-handle">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="9" y1="6" x2="15" y2="6"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="18" x2="15" y2="18"/></svg>
                  </div>
                </td>
                <td>
                  <input v-if="editingField === field.id" v-model="field.label" class="lfb-name-input" @blur="editingField=null" @keyup.enter="editingField=null" />
                  <span v-else class="lfb-field-name" @dblclick="editingField=field.id">{{ field.label }}</span>
                </td>
                <td>
                  <div style="display:flex;align-items:center;gap:8px;">
                    <button class="lfb-toggle" :class="{on: field.required}" @click="field.required = !field.required" :title="field.required ? 'Required' : 'Optional'">
                      <div class="lfb-toggle-knob"></div>
                    </button>
                    <span style="font-size:11px;color:var(--text3);">{{ field.required ? 'Required' : '--' }}</span>
                    <button class="icon-btn" style="margin-left:auto;" @click="removeField(field.id)" title="Remove">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- iFrame code snippet -->
        <div class="card" style="margin-top:16px;">
          <div class="card-hd"><div class="card-t">Iframe Code Snippet</div></div>
          <div class="lfb-code-block">
            <code>{{ iframeCode }}</code>
          </div>
          <button class="btn ghost" style="margin-top:10px;font-size:12px;" @click="copyCode">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
            Copy Snippet
          </button>
          <transition name="toast">
            <span v-if="copied" class="lfb-copied">✓ Copied!</span>
          </transition>
        </div>
      </div>

      <!-- Right: Live preview -->
      <div class="lfb-preview">
        <div class="card">
          <div class="card-hd"><div class="card-t">Preview</div></div>
          <div class="lfb-preview-form">
            <div class="lfb-pf-title">Lead Details</div>
            <div v-for="field in fields" :key="field.id" class="lfb-pf-field">
              <div class="lfb-pf-label">{{ field.label }} <span v-if="field.required" style="color:#e53935;">*</span></div>
              <input class="lfb-pf-input" :type="field.inputType || 'text'" :placeholder="field.label" disabled />
            </div>
            <div class="lfb-pf-actions">
              <button class="lfb-pf-reset" type="button">Reset</button>
              <button class="lfb-pf-save" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
                Save
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const editingField = ref(null)
const copied = ref(false)
let dragIdx = null

const fields = ref([
  { id: 1, label: 'Name',   required: false, inputType: 'text' },
  { id: 2, label: 'Email',  required: false, inputType: 'email' },
  { id: 3, label: 'Mobile', required: true,  inputType: 'tel' },
])

let nextFieldId = 4
function addField() {
  fields.value.push({ id: nextFieldId++, label: 'New Field', required: false, inputType: 'text' })
}
function removeField(id) {
  fields.value = fields.value.filter(f => f.id !== id)
}

function dragStart(idx) { dragIdx = idx }
function dragOver(idx) { }
function drop(idx) {
  if (dragIdx === null || dragIdx === idx) return
  const arr = [...fields.value]
  const [moved] = arr.splice(dragIdx, 1)
  arr.splice(idx, 0, moved)
  fields.value = arr
  dragIdx = null
}

const iframeCode = computed(() => `<iframe src="https://crm.silkysystems.com/eyJpdiI6IlNNTJlWTIJQVUJMSUMg..." width="100%" frameborder="0"></iframe>`)

function copyCode() {
  navigator.clipboard?.writeText(iframeCode.value).catch(() => {})
  copied.value = true
  setTimeout(() => { copied.value = false }, 2000)
}
</script>

<style scoped>
.lfb-layout { display:grid;grid-template-columns:1fr 340px;gap:16px;align-items:start; }
@media(max-width:900px){.lfb-layout{grid-template-columns:1fr;}}

.lfb-row { border-bottom:1px solid #F2F4FB;transition:background .15s; }
.lfb-row:hover { background:#FAFBFF; }
.lfb-drag-handle { width:24px;height:24px;display:flex;align-items:center;justify-content:center;cursor:grab;color:var(--text3); }
.lfb-drag-handle svg { width:14px;height:14px;stroke:currentColor; }
.lfb-drag-handle:active { cursor:grabbing; }
.lfb-field-name { font-size:13.5px;color:var(--text1);cursor:pointer;padding:2px 4px;border-radius:4px; }
.lfb-field-name:hover { background:#F2F4FB; }
.lfb-name-input { border:1px solid rgba(19,79,136,.4);border-radius:6px;padding:3px 8px;font-size:13.5px;font-family:var(--font-body);outline:none;color:var(--text1);width:160px; }

.lfb-toggle { width:38px;height:22px;border-radius:11px;background:#E0E4F0;border:none;cursor:pointer;position:relative;transition:background .2s;flex-shrink:0; }
.lfb-toggle.on { background:var(--blue-mid); }
.lfb-toggle-knob { width:16px;height:16px;border-radius:50%;background:#fff;position:absolute;top:3px;left:3px;transition:left .2s;box-shadow:0 1px 3px rgba(0,0,0,.2); }
.lfb-toggle.on .lfb-toggle-knob { left:19px; }

.lfb-code-block { background:#F7F9FC;border:1px solid var(--border);border-radius:8px;padding:12px 14px;font-size:11.5px;word-break:break-all;line-height:1.6; }
.lfb-code-block code { color:#CF1020;font-family:var(--font-mono); }
.lfb-copied { margin-left:10px;font-size:12px;color:#0AA96A;font-weight:700; }

/* Preview */
.lfb-preview-form { border:1px solid var(--border);border-radius:12px;padding:20px;background:#F7F9FC; }
.lfb-pf-title { font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--blue-mid);text-align:center;margin-bottom:16px; }
.lfb-pf-field { margin-bottom:12px; }
.lfb-pf-label { font-size:11.5px;font-weight:600;color:var(--text2);margin-bottom:4px; }
.lfb-pf-input { width:100%;height:34px;border-radius:8px;border:1px solid var(--border);background:#fff;padding:0 10px;font-size:13px;font-family:var(--font-body);box-sizing:border-box;color:var(--text3); }
.lfb-pf-actions { display:flex;justify-content:flex-end;gap:8px;margin-top:14px;border-top:1px solid var(--border);padding-top:12px; }
.lfb-pf-reset { padding:7px 16px;border-radius:8px;border:1px solid var(--border);background:#fff;font-size:12.5px;font-weight:500;cursor:pointer;font-family:var(--font-body); }
.lfb-pf-save { display:flex;align-items:center;gap:5px;padding:7px 16px;border-radius:8px;border:none;background:linear-gradient(135deg,#134F88,#1A6BAD);color:#fff;font-size:12.5px;font-weight:700;cursor:pointer;font-family:var(--font-body); }
.lfb-pf-save svg { width:12px;height:12px;stroke:#fff; }

.toast-enter-active,.toast-leave-active{transition:all .3s;}
.toast-enter-from,.toast-leave-to{opacity:0;}
</style>
