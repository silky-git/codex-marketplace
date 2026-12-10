<template>
<div>
  <div class="ph a1">
    <div>
      <div class="breadcrumb"><span>{{ t('nav.main') }}</span><span class="sep">›</span><span>{{ t('nav.dashboard') }}</span></div>
      <h1 class="ph-title">{{ t('dashboard.title') }}</h1>
      <p class="ph-sub">{{ t('dashboard.subtitle') }} — {{ today }}</p>
    </div>
    <div style="display:flex;gap:10px">
      <button class="btn btn-secondary btn-sm" @click="toast.success('Report exported!')">
        <svg viewBox="0 0 24 24" fill="none"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>Export
      </button>
      <button class="btn btn-primary btn-sm" @click="toast.success('New order created!')">
        <svg viewBox="0 0 24 24" fill="none"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>New Order
      </button>
    </div>
  </div>

  <!-- Alert -->
  <div class="a2" style="background:var(--c-danger-bg);border:1px solid color-mix(in srgb,var(--c-danger) 30%,transparent);border-radius:10px;padding:10px 14px;display:flex;align-items:center;gap:10px;margin-bottom:14px;font-size:13px;color:var(--c-danger);font-weight:500">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" style="width:14px;height:14px;stroke:currentColor;flex-shrink:0"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
    3 orders require approval — Net 30 credit limit reached for Al-Najd Trading
    <button class="btn btn-sm" style="margin-left:auto;background:rgba(207,16,32,.12);color:var(--c-danger);border-color:transparent;padding:3px 10px" @click="$router.push('/admin/orders')">View Orders</button>
  </div>

  <!-- KPIs -->
  <div class="kpi4 a2">
    <div v-for="kpi in kpis" :key="kpi.label" class="kpi" @click="$router.push(kpi.route)">
      <div class="kpi-top">
        <div class="kpi-ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" v-html="kpi.icon"></svg></div>
        <span class="badge" :class="kpi.trend>0?'up':'dn'">{{ Math.abs(kpi.trend) }}%</span>
      </div>
      <div class="kpi-lbl">{{ kpi.label }}</div>
      <div class="kpi-v">{{ kpi.value }}</div>
      <div class="kpi-sub" style="display:flex;align-items:center;gap:6px;margin-top:6px">
        <SparkLine :data="kpi.spark" :color="kpi.sparkColor" :width="60" :height="22"/>
        <span>vs last month</span>
      </div>
    </div>
  </div>

  <!-- Charts row -->
  <div class="g21 a3">
    <div class="card">
      <div class="card-hd">
        <div><div class="card-t">{{ t('dashboard.revenue_trend') }}</div><div class="card-s">Last 12 months</div></div>
        <div style="display:flex;gap:10px;align-items:center">
          <div class="leg"><div class="li"><div class="ld" style="background:var(--c-chart1)"></div>2026</div><div class="li"><div class="ld" style="background:var(--c-chart2)"></div>2025</div></div>
          <div class="select"><span>Monthly</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></div>
        </div>
      </div>
      <LineChart :data="revData" :data2="revData2" :labels="months" :width="540" :height="190" :rtl="isRtl"/>
    </div>
    <div class="card">
      <div class="card-hd"><div><div class="card-t">{{ t('dashboard.order_status') }}</div><div class="card-s">Current period</div></div></div>
      <div class="donut-area" style="margin:8px 0">
        <DonutChart :data="[512,356,284,132]" :size="148" :thickness="26"/>
        <div class="donut-ctr"><div class="donut-pct">1,284</div><div class="donut-sub">Orders</div></div>
      </div>
      <div class="cat-list" style="margin-top:10px">
        <div v-for="s in statuses" :key="s.label" class="cat-row">
          <div class="cat-dot" :style="{background:s.color}"></div>
          <span class="cat-name">{{ s.label }}</span>
          <div class="cat-bar-wrap"><div class="cat-bar-fill" :style="{width:s.pct+'%',background:s.color}"></div></div>
          <span class="cat-qty">{{ s.val }}</span><span class="cat-pct">{{ s.pct }}%</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Tables row -->
  <div class="g21 a4">
    <div class="card">
      <div class="card-hd"><div><div class="card-t">{{ t('dashboard.top_products') }}</div><div class="card-s">By B2B revenue</div></div><router-link to="/admin/catalog" class="btn btn-ghost btn-sm">View All</router-link></div>
      <div class="tbl-wrap"><table>
        <thead><tr><th>Product</th><th style="text-align:end">Orders</th><th style="text-align:end">Revenue</th><th style="text-align:end">Trend</th></tr></thead>
        <tbody>
          <tr v-for="p in topProds" :key="p.id" @click="$router.push('/admin/catalog/'+p.id)" style="cursor:pointer">
            <td><div class="pc"><div class="pic" :style="{background:p.bg,fontSize:'18px'}">{{p.e}}</div><div><div class="pnm">{{p.name}}</div><div class="psk">{{p.sku}}</div></div></div></td>
            <td style="text-align:end;font-family:var(--font-mono)">{{p.orders}}</td>
            <td style="text-align:end;font-family:var(--font-mono);font-weight:600">{{p.rev}}</td>
            <td style="text-align:end"><span :class="['tg',p.up?'tg-up':'tg-dn']">{{p.ch}}</span></td>
          </tr>
        </tbody>
      </table></div>
    </div>
    <div class="card">
      <div class="card-hd"><div><div class="card-t">{{ t('dashboard.recent_orders') }}</div><div class="card-s">Last 24 hours</div></div><router-link to="/admin/orders" class="btn btn-ghost btn-sm">View All</router-link></div>
      <div style="display:flex;flex-direction:column;gap:8px">
        <div v-for="o in recentOrds" :key="o.id" @click="$router.push('/admin/orders/'+o.id)" style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border-radius:10px;cursor:pointer;border:1px solid transparent;transition:all .15s" @mouseenter="$event.currentTarget.style.background='var(--c-primary-light)'" @mouseleave="$event.currentTarget.style.background=''">
          <div class="pc">
            <div class="sb-av" style="width:32px;height:32px;font-size:11px">{{o.init}}</div>
            <div><div style="font-size:13px;font-weight:600;color:var(--c-text1)">#{{o.id}}</div><div style="font-size:11px;color:var(--c-text3)">{{o.co}}</div></div>
          </div>
          <div style="text-align:end"><div style="font-family:var(--font-mono);font-size:13px;font-weight:600">{{o.amt}}</div><span class="st" :class="o.st">{{o.st}}</span></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bar chart row -->
  <div class="g21 a5">
    <div class="card">
      <div class="card-hd"><div><div class="card-t">Revenue by Buyer</div><div class="card-s">Top 8 this quarter</div></div></div>
      <BarChart :data="[1200,842,580,390,295,218,145,98]" :labels="['Al-Najd','Gulf Ind','Riyadh','Modern','Eastern','Saudi G','Arabian','Gulf M']" :width="540" :height="190" :rtl="isRtl"/>
    </div>
    <div class="card">
      <div class="card-hd"><div><div class="card-t">{{ t('dashboard.top_buyers') }}</div><div class="card-s">By total spend</div></div><router-link to="/admin/buyers" class="btn btn-ghost btn-sm">View All</router-link></div>
      <div style="display:flex;flex-direction:column;gap:8px">
        <div v-for="b in topBuyers" :key="b.id" @click="$router.push('/admin/buyers/'+b.id)" style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;cursor:pointer;transition:background .12s" @mouseenter="$event.currentTarget.style.background='var(--c-primary-light)'" @mouseleave="$event.currentTarget.style.background=''">
          <div class="sb-av" style="width:36px;height:36px;font-size:12px;flex-shrink:0">{{b.i}}</div>
          <div style="flex:1"><div style="font-size:13px;font-weight:600">{{b.name}}</div><div style="font-size:11px;color:var(--c-text3)">{{b.orders}} orders</div></div>
          <div style="text-align:end"><div style="font-family:var(--font-mono);font-size:13px;font-weight:600">{{b.spend}}</div><span class="tag" :class="b.tier==='VIP'?'tag-blue':'tag-green'">{{b.tier}}</span></div>
        </div>
      </div>
    </div>
  </div>
</div>
</template>
<script setup>
import { useI18n } from '../../../composables/useI18n'
import { useToast } from '../../../composables/useToast'
import LineChart  from '../../../components/charts/LineChart.vue'
import BarChart   from '../../../components/charts/BarChart.vue'
import DonutChart from '../../../components/charts/DonutChart.vue'
import SparkLine  from '../../../components/charts/SparkLine.vue'
const { t, isRtl } = useI18n()
const toast = useToast()
const today = new Date().toLocaleDateString('en-US',{weekday:'long',year:'numeric',month:'long',day:'numeric'})
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
const revData  = [320,380,350,420,460,500,480,560,520,610,580,680]
const revData2 = [280,300,310,350,380,400,420,430,450,480,500,520]
const kpis = [
  {label:'Total Revenue', value:'SAR 4.82M', trend:18.4, route:'/admin/analytics', spark:[40,45,42,55,52,60,58,70,68,72,80,85], sparkColor:'var(--c-chart1)', icon:'<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>'},
  {label:'Total Orders',  value:'1,284',    trend:12.1, route:'/admin/orders',    spark:[30,35,33,45,44,50,52,58,60,65,68,72], sparkColor:'var(--c-chart2)', icon:'<path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/>'},
  {label:'Active Buyers', value:'247',      trend:8.7,  route:'/admin/buyers',   spark:[20,22,21,25,24,28,30,32,31,35,38,40], sparkColor:'var(--c-chart3)', icon:'<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>'},
  {label:'Avg Order Value',value:'SAR 3,754',trend:-2.3, route:'/admin/analytics', spark:[60,55,58,50,52,48,52,50,54,52,48,45], sparkColor:'var(--c-chart5)', icon:'<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>'},
]
const statuses=[
  {label:'Fulfilled',  val:512,pct:40,color:'var(--c-success)'},
  {label:'Processing', val:356,pct:28,color:'var(--c-primary-mid)'},
  {label:'Pending',    val:284,pct:22,color:'var(--c-warning)'},
  {label:'Cancelled',  val:132,pct:10,color:'var(--c-danger)'},
]
const topProds=[
  {id:1,name:'Industrial Valves 4"',  sku:'SKU-10234',e:'🔧',bg:'#EBEEff',orders:142,rev:'SAR 842K',ch:'+18%',up:true},
  {id:2,name:'Safety Gloves Pro XL',  sku:'SKU-20891',e:'🧤',bg:'#E3FDF5',orders:98, rev:'SAR 421K',ch:'+12%',up:true},
  {id:3,name:'LED Work Lights 100W',  sku:'SKU-50238',e:'💡',bg:'#EAF7F8',orders:65, rev:'SAR 218K',ch:'+22%',up:true},
  {id:4,name:'Chemical Drums 200L',   sku:'SKU-40567',e:'🛢️',bg:'#FFF8F2',orders:44, rev:'SAR 295K',ch:'-3%', up:false},
]
const recentOrds=[
  {id:'90021',init:'AN',co:'Al-Najd Trading',  amt:'SAR 84,200', st:'processing'},
  {id:'90020',init:'GI',co:'Gulf Industrial',   amt:'SAR 42,000', st:'active'},
  {id:'90019',init:'RS',co:'Riyadh Supplies',   amt:'SAR 18,400', st:'active'},
  {id:'90018',init:'MT',co:'Modern Tech Est.',  amt:'SAR 7,250',  st:'pending'},
  {id:'90017',init:'EB',co:'Eastern Bulk Trd.', amt:'SAR 120,000',st:'processing'},
]
const topBuyers=[
  {id:1,i:'AN',name:'Al-Najd Trading',  orders:142,spend:'SAR 1.2M',tier:'VIP'},
  {id:2,i:'GI',name:'Gulf Industrial',  orders:98, spend:'SAR 842K',tier:'VIP'},
  {id:3,i:'RS',name:'Riyadh Supplies',  orders:74, spend:'SAR 580K',tier:'Gold'},
  {id:4,i:'MT',name:'Modern Tech Est.', orders:58, spend:'SAR 390K',tier:'Gold'},
  {id:5,i:'EB',name:'Eastern Bulk Trd.',orders:44, spend:'SAR 295K',tier:'Gold'},
]
</script>
<style scoped>
.tg{display:inline-flex;padding:2px 7px;border-radius:12px;font-size:10px;font-weight:700}
.tg-up{background:var(--c-success-bg);color:var(--c-success)}
.tg-dn{background:var(--c-danger-bg);color:var(--c-danger)}
</style>
