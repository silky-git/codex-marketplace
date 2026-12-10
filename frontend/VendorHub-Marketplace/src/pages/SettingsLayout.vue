<template>
  <div>
    <div class="grad-bar a1"></div>

    <div class="ph a1">
      <div>
        <div class="ph-title">{{ tr('settings') }}</div>
        <div class="ph-sub">Admin controls · security, compliance, and defaults</div>
      </div>
    </div>

    <div class="tabs a2">
      <RouterLink class="tab" :class="{ act: $route.path.startsWith('/settings/general') }" to="/settings/general">
        {{ tr('generalSettings') }}
      </RouterLink>
      <RouterLink class="tab" :class="{ act: $route.path.startsWith('/settings/zatca') }" to="/settings/zatca">
        {{ tr('zatca') }}
      </RouterLink>
    </div>

    <RouterView />
  </div>
</template>

<script setup>
import { t } from '../i18n'
import { lang } from '../store/lang'
function tr(k){ return t(lang.value, k) }
</script>
