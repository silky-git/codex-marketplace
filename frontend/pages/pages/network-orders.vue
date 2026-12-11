<template>
  <section class="ss-rfq-panel"><h1>{{ $t('workspace.networkOrders') }}</h1>
    <p v-if="loading" role="status">{{ $t('workspace.loadingOrders') }}</p>
    <div v-else-if="failed" role="alert">{{ $t('workspace.orderError') }} <button class="ss-secondary" @click="load">{{ $t('workspace.retry') }}</button></div>
    <div v-else class="table-wrapper"><table><thead><tr>
      <th v-for="key in columns" :key="key">{{ $t('workspace.'+key) }}</th>
    </tr></thead><tbody><tr v-if="!orders.length"><td :colspan="columns.length">{{ $t('workspace.noOrders') }}</td></tr>
      <tr v-for="order in orders" :key="order.order_id">
        <td>{{ order.rfq_ref }}</td><td>{{ order.sku }}</td><td>{{ order.unit }}</td>
        <td>{{ order.quantity }}</td><td>{{ order.dispatched }}</td><td>{{ order.received }}</td><td>{{ order.released }}</td>
      </tr></tbody></table></div>
    <Pagination v-if="total>25" :total="total" :per-page="25" />
  </section>
</template>
<script>
import Pagination from '~/components/elements/Pagination.vue';
export default {
  components:{Pagination},
  data:()=>({ orders:[], total:0, loading:true, failed:false, revision:0, columns:['rfqRef','sku','unit','ordered','dispatched','received','released'] }),
  watch:{ '$route.query.page':'load' },
  mounted(){this.load();},
  methods:{
    async load(){
      const revision=++this.revision;
      this.loading=true; this.failed=false;
      try {
        const result=await this.$store.dispatch('nexus/orders',Number(this.$route.query.page)||1);
        if(revision===this.revision){this.orders=result.data; this.total=result.meta.total;}
      } catch(error){if(revision===this.revision)this.failed=true;}
      finally{if(revision===this.revision)this.loading=false;}
    }
  }
};
</script>
<style scoped>th,td{padding:8px 12px;text-align:start;white-space:nowrap}</style>
