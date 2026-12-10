<template>
  <div>
    <div class="grad-bar a1"></div>
    <div class="card a2">
      <div class="card-hd">
        <div>
          <div class="card-t">{{ tr('inventory') }}</div>
          <div class="card-s">{{ tr('comingSoon') }}</div>
        </div>
        <RouterLink class="sel" to="/pos">{{ tr('back') }}</RouterLink>
      </div>

      <div style="color:var(--text2);line-height:1.6;">
        This route is included so your frontend team has a complete Vue routing structure.
        Replace this page with your real Inventory list and SKU detail flows.
      </div>
    </div>
  </div>
</template>

<script setup>
import { t } from '../i18n'
import { lang } from '../store/lang'
function tr(k){ return t(lang.value, k) }
</script>
