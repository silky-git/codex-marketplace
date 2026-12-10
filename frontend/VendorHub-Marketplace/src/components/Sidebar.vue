<template>
  <aside class="sidebar" :class="{ open: sidebarOpen }">
    <div class="sb-section">
      <div class="sb-lbl">{{ tr('dashboard') }}</div>

      <RouterLink class="ni" :class="{ act: $route.path === '/dashboard' }" to="/dashboard" @click="$emit('navigate')">
        <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
        <span>{{ tr('dashboard') }}</span>
      </RouterLink>

      <RouterLink class="ni" :class="{ act: $route.path.startsWith('/products') }" to="/products" @click="$emit('navigate')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/></svg>
        <span>{{ tr('products') }}</span>
      </RouterLink>

      <RouterLink class="ni" :class="{ act: $route.path === '/warehouses' }" to="/warehouses" @click="$emit('navigate')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M7 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/><path d="M7 13h4"/></svg>
        <span>{{ tr('warehouses') }}</span>
      </RouterLink>
    </div>

    <div class="sb-divider"></div>

    <div class="sb-section">
      <div class="sb-lbl">{{ tr('sales') }}</div>

      <RouterLink class="ni" :class="{ act: $route.path === '/quotations' }" to="/quotations" @click="$emit('navigate')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h6"/></svg>
        <span>{{ tr('quotations') }}</span>
      </RouterLink>

      <RouterLink class="ni" :class="{ act: $route.path === '/sales-orders' }" to="/sales-orders" @click="$emit('navigate')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M21 8v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8"/><path d="M7 3h10a2 2 0 0 1 2 2v3H5V5a2 2 0 0 1 2-2z"/><path d="M8 13h8"/></svg>
        <span>{{ tr('salesOrders') }}</span>
      </RouterLink>

      <RouterLink class="ni" :class="{ act: $route.path === '/invoices' }" to="/invoices" @click="$emit('navigate')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M6 2h12v20l-3-2-3 2-3-2-3 2V2z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
        <span>{{ tr('invoices') }}</span>
      </RouterLink>

      <RouterLink class="ni" :class="{ act: $route.path === '/credit-notes' }" to="/credit-notes" @click="$emit('navigate')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M3 12h18"/><path d="M3 6h18"/><path d="M3 18h18"/><path d="M8 12l2-2 2 2"/></svg>
        <span>{{ tr('creditNotes') }}</span>
      </RouterLink>

      <RouterLink class="ni" :class="{ act: $route.path === '/customers' }" to="/customers" @click="$emit('navigate')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <span>{{ tr('customers') }}</span>
      </RouterLink>
    </div>

    <div class="sb-divider"></div>

    <div class="sb-section">
      <div class="sb-lbl">{{ tr('procurement') }}</div>

      <RouterLink class="ni" :class="{ act: $route.path === '/purchase-orders' }" to="/purchase-orders" @click="$emit('navigate')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M9 6h11"/><path d="M9 12h11"/><path d="M9 18h11"/><path d="M4 6h.01"/><path d="M4 12h.01"/><path d="M4 18h.01"/></svg>
        <span>{{ tr('purchaseOrders') }}</span>
      </RouterLink>

      <RouterLink class="ni" :class="{ act: $route.path === '/fulfillment' }" to="/fulfillment" @click="$emit('navigate')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M3 7h18"/><path d="M6 7v14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7"/><path d="M9 11h6"/><path d="M9 15h6"/></svg>
        <span>{{ tr('fulfillment') }}</span>
      </RouterLink>
    </div>

    <div class="sb-divider"></div>

    <div class="sb-section">
      <div class="sb-lbl">{{ tr('support') }}</div>

      <RouterLink class="ni" :class="{ act: $route.path === '/tickets' }" to="/tickets" @click="$emit('navigate')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/><path d="M8 8h8"/><path d="M8 12h6"/></svg>
        <span>{{ tr('tickets') }}</span>
      </RouterLink>
    </div>

    <div class="sb-divider"></div>

    <div class="sb-section">
      <div class="sb-lbl">{{ tr('settings') }}</div>

      <RouterLink class="ni" :class="{ act: $route.path.startsWith('/settings') }" to="/settings/general" @click="$emit('navigate')">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
        <span>{{ tr('settings') }}</span>
      </RouterLink>

      <div class="sub">
        <RouterLink class="ni" :class="{ 'sub-act': $route.path.startsWith('/settings/general') }" to="/settings/general" @click="$emit('navigate')">
          <span>{{ tr('generalSettings') }}</span>
        </RouterLink>
        <RouterLink class="ni" :class="{ 'sub-act': $route.path.startsWith('/settings/zatca') }" to="/settings/zatca" @click="$emit('navigate')">
          <span>{{ tr('zatca') }}</span>
        </RouterLink>
      </div>
    </div>

    <div class="sb-foot">
      <div class="sb-user" role="button" tabindex="0">
        <div class="sb-av">AR</div>
        <div>
          <div class="sb-uname">Ahamed Rihamh</div>
          <div class="sb-urole">POS Manager · Silky</div>
        </div>
        <div class="online-dot" aria-hidden="true"></div>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { t } from '../i18n'

const props = defineProps({
  lang: { type: String, required: true },
  sidebarOpen: { type: Boolean, default: false }
})
function tr(key){ return t(props.lang, key) }
</script>
