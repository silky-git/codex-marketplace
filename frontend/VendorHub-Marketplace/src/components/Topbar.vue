<template>
  <div class="topbar">
    <div class="tb-logo-area">
      <button class="tb-btn hamburger" @click="$emit('toggle-sidebar')" aria-label="Toggle sidebar">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>

      <div class="s-logo" aria-hidden="true">
        <svg viewBox="0 0 38 38" fill="none">
          <path d="M23 4L28 4L28 11L14 19L10 19L10 12Z" fill="white" opacity=".95"/>
          <path d="M23 4L28 4L19 11L15 11Z" fill="white" opacity=".65"/>
          <path d="M28 11L28 19L10 19L10 13L23 13Z" fill="white" opacity=".82"/>
          <path d="M10 19L28 19L28 26L15 34L10 34Z" fill="#11E3AB"/>
          <path d="M10 19L28 19L19 26L15 26Z" fill="#0CC99A" opacity=".65"/>
          <path d="M10 27L19 25L28 25L28 34L15 34Z" fill="#11E3AB" opacity=".82"/>
        </svg>
      </div>
      <div class="tb-brand">Silky <span>Systems</span></div>
    </div>

    <div class="tb-middle">
      <span class="tb-greeting">{{ tr('goodMorning') }}</span>
      <span class="tb-name">{{ user.name }}</span>
    </div>

    <div style="display:flex;align-items:center;gap:10px;padding-right:4px;">
      <div class="tb-search" role="search" @click="$emit('open-command')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
        <input :placeholder="tr('search')" aria-label="Search" readonly />
      </div>

      <div class="tb-actions">
        <button class="tb-btn" aria-label="Notifications">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
          <div class="pip" aria-hidden="true"></div>
        </button>

        <div class="tb-date" title="Period">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          {{ period }}
        </div>

        <button class="lang-btn" @click="$emit('toggle-lang')" aria-label="Toggle language">
          {{ lang.toUpperCase() }}
        </button>

        <div class="tb-av" :title="user.name">{{ user.initials }}</div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { t } from '../i18n'

const props = defineProps({
  user: { type: Object, required: true },
  period: { type: String, required: true },
  lang: { type: String, required: true },
  sidebarOpen: { type: Boolean, default: false }
})

function tr(key){
  return t(props.lang, key)
}
</script>
