<template>
  <div>
    <div class="grad-bar a1"></div>
    <div class="card a2">
      <div class="card-hd">
        <div>
          <div class="card-t">{{ tr('accounting') }}</div>
          <div class="card-s">Summary dashboard placeholder</div>
        </div>
      </div>

      <div class="g2" style="margin-bottom:0;">
        <div class="card" style="padding:16px;">
          <div class="card-t" style="font-size:13px;margin-bottom:6px;">AR Aging</div>
          <div style="color:var(--text3);">Wire to your accounting service</div>
        </div>
        <div class="card" style="padding:16px;">
          <div class="card-t" style="font-size:13px;margin-bottom:6px;">AP Aging</div>
          <div style="color:var(--text3);">Wire to your accounting service</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { t } from '../i18n'
import { lang } from '../store/lang'
function tr(k){ return t(lang.value, k) }
</script>
