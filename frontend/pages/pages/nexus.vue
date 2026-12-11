<template>
  <section class="ss-launch"><img src="/silky/mark.png" alt="" width="42" height="42"><h1>Silky Nexus</h1>
    <p>{{ $t('workspace.launchDesc') }}</p><p v-if="error" role="alert">{{ error }}</p>
    <button class="ss-primary" :disabled="busy" @click="launch">{{ $t(busy ? 'workspace.opening' : 'workspace.launch') }}</button>
    <form v-if="ticket" ref="launchForm" method="post" :action="ticket.form_action"><input type="hidden" name="ticket" :value="ticket.ticket"></form>
  </section>
</template>
<script>
export default {
  data: () => ({ busy:false, error:'', ticket:null }),
  methods: {
    async launch() {
      if (this.busy) return;
      if (!this.$store.state.login.token) { localStorage.setItem('redirect_after_login',this.$route.fullPath); return this.$router.push(this.localePath('/pages/login')); }
      this.busy = true; this.error = '';
      try {
        this.ticket = await this.$store.dispatch('nexus/launch');
        await this.$nextTick(); this.$refs.launchForm.submit();
      } catch (e) { this.busy = false; this.error = this.$t(e.response && e.response.status === 403 ? 'workspace.access' : 'workspace.unavailable'); }
    }
  }
};
</script>
