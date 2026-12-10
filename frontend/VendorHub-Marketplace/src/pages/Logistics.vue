<template>
  <div>
    <div class="grad-bar a1"></div>
    <div class="card a2">
      <div class="card-hd">
        <div>
          <div class="card-t">{{ tr('logistics') }}</div>
          <div class="card-s">{{ tr('comingSoon') }}</div>
        </div>
      </div>
      <div style="color:var(--text2);line-height:1.6;">
        Placeholder for Fleet, Delivery, and Warehouse KPIs.
      </div>
    </div>
  </div>
</template>

<script setup>
import { t } from '../i18n'
import { lang } from '../store/lang'
function tr(k){ return t(lang.value, k) }
</script>
