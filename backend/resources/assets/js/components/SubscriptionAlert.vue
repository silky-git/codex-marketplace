<template>
    <div v-if="remainingDaysMessage" class="w-full p-1 bg-red-100 border border-red-400 text-red-700 rounded-lg">
      <div class="flex">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-700 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1 4v-4m-1 4h.01m-.011-4V9h-.01m.011 1V9m7-2.382V4a2 2 0 00-2-2H8a2 2 0 00-2 2v2.618a2 2 0 00.553 1.528l4.447 4.473v1.382h2v-1.382l4.447-4.473A2 2 0 0017 6.618zM5 12h14" />
        </svg>
        <div>
          <h4 class="font-semibold">Subscription Expiry Warning</h4>
          <p v-html="remainingDaysMessage"></p>
          <p><strong>Please contact Silky Systems</strong> for more information.</p>
        </div>
      </div>
      <br>
    </div>
  </template>

<script>
  export default {
    props: {
      days: {
        type: Number,
        required: true,
      },
    },
    computed: {
      remainingDaysMessage() {
        if (this.days > 0 && this.days <= 30) {
          return `All tenants' subscriptions will end in <strong> ${this.days} days</strong>. Please renew to avoid service interruption.`;
        } else if (this.days <= 0) {
          return "Your subscription has expired.";
        }
        return null; // If no warning needed, return null
      }
    }
  }
</script>

<style scoped>
  /* Add any custom styling if needed */
</style>
  