<template>
  <div>
    <div class="grad-bar a1"></div>
    <div class="card a2">
      <div class="card-hd">
        <div>
          <div class="card-t">{{ tr('settings') }}</div>
          <div class="card-s">App configuration shell</div>
        </div>
      </div>

      <div class="g2" style="margin-bottom:0;">
        <div class="card" style="padding:16px;">
          <div class="card-t" style="font-size:13px;margin-bottom:6px;">Language</div>
          <div style="color:var(--text2);">Use the topbar EN/AR toggle. It persists via localStorage.</div>
        </div>
        <div class="card" style="padding:16px;">
          <div class="card-t" style="font-size:13px;margin-bottom:6px;">RTL</div>
          <div style="color:var(--text2);">When language is Arabic, the app sets dir=rtl and mirrors the layout.</div>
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
