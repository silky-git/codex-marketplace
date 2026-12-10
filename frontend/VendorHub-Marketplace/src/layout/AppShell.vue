<template>
  <div>
    <Topbar
      :lang="lang"
      :user="user"
      :period="period"
      :sidebar-open="sidebarOpen"
      @toggle-lang="toggleLang"
      @toggle-sidebar="sidebarOpen = !sidebarOpen"
      @open-command="openCommand"
    />
    <div class="layout">
      <Sidebar :lang="lang" :sidebar-open="sidebarOpen" @navigate="sidebarOpen = false" />
      <main class="main">
        <slot />
      </main>
    </div>

    <CommandPalette
      v-if="cmdOpen"
      :lang="lang"
      :items="commandItems"
      @close="cmdOpen = false"
    />
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'
import Topbar from '../components/Topbar.vue'
import Sidebar from '../components/Sidebar.vue'
import CommandPalette from '../components/CommandPalette.vue'
import { routes } from '../router'
import { t } from '../i18n'
import { lang, toggleLang } from '../store/lang'

const router = useRouter()

const user = { name: 'Ahamed Rihamh', initials: 'AR', role: 'POS Manager · Silky' }
const period = 'Jan 19 – Feb 15, 2026'

const sidebarOpen = ref(false)
const cmdOpen = ref(false)

const commandItems = computed(() => {
  const flat = []

  function addRoute(r, parentPath = ''){
    if (!r) return
    if (r.redirect) return
    const fullPath = (parentPath && r.path && !r.path.startsWith('/')) ? `${parentPath.replace(/\/$/, '')}/${r.path}` : r.path

    if (r.component && fullPath){
      flat.push({
        title: t(lang.value, r.meta?.titleKey || 'goTo'),
        subtitle: fullPath,
        to: fullPath,
        kbd: shortcutFor(fullPath)
      })
    }

    if (Array.isArray(r.children)){
      r.children.forEach(ch => addRoute(ch, fullPath))
    }
  }

  function shortcutFor(path){
    const map = {
      '/dashboard': 'G D',
      '/products': 'G P',
      '/warehouses': 'G W',
      '/quotations': 'G Q',
      '/sales-orders': 'G S',
      '/invoices': 'G I',
      '/credit-notes': 'G C',
      '/customers': 'G U',
      '/purchase-orders': 'G O',
      '/fulfillment': 'G F',
      '/tickets': 'G T',
      '/settings': 'G ,',
      '/settings/general': 'G , G',
      '/settings/zatca': 'G , Z',
    }
    return map[path] || ''
  }

  routes.forEach(r => addRoute(r))
  return flat
})

function openCommand(){
  cmdOpen.value = true
}

</script>
