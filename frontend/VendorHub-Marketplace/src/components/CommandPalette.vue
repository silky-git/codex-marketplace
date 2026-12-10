<template>
  <div class="modal-backdrop" @click.self="$emit('close')" role="dialog" aria-modal="true">
    <div class="modal">
      <div class="modal-hd">
        <input
          ref="inp"
          v-model="q"
          :placeholder="tr('commandPalette') + ' (Ctrl+K)'"
          @keydown.esc.prevent="$emit('close')"
        />
      </div>
      <div class="modal-body">
        <div
          v-for="it in filtered"
          :key="it.to"
          class="cmd-item"
          role="button"
          tabindex="0"
          @click="go(it.to)"
          @keydown.enter.prevent="go(it.to)"
        >
          <div>
            <div class="cmd-title">{{ it.title }}</div>
            <div class="cmd-sub">{{ it.subtitle }}</div>
          </div>
          <div class="cmd-kbd" v-if="it.kbd">{{ it.kbd }}</div>
        </div>

        <div v-if="filtered.length === 0" class="cmd-item" style="justify-content:center;color:var(--text3);">
          No results
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, nextTick, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { t } from '../i18n'

const props = defineProps({
  lang: { type: String, required: true },
  items: { type: Array, required: true }
})

const router = useRouter()
const q = ref('')
const inp = ref(null)

function tr(key){ return t(props.lang, key) }

const filtered = computed(() => {
  const s = q.value.trim().toLowerCase()
  if (!s) return props.items
  return props.items.filter(it =>
    (it.title || '').toLowerCase().includes(s) ||
    (it.subtitle || '').toLowerCase().includes(s)
  )
})

function go(to){
  router.push(to)
}

onMounted(async () => {
  await nextTick()
  inp.value?.focus()
})
</script>
