import { ref, watch } from 'vue'

function safeGet(key){
  try { return localStorage.getItem(key) } catch { return null }
}

function safeSet(key, value){
  try { localStorage.setItem(key, value) } catch { /* ignore */ }
}

export const lang = ref(safeGet('silky_lang') || 'en')

export function setLang(next){
  lang.value = next
}

export function toggleLang(){
  lang.value = (lang.value === 'en') ? 'ar' : 'en'
}

function applyLang(){
  const html = document.documentElement
  html.lang = lang.value
  html.dir = (lang.value === 'ar') ? 'rtl' : 'ltr'
  safeSet('silky_lang', lang.value)
}

watch(lang, applyLang, { immediate: true })
