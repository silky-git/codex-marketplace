import { Icon } from './icons.mjs';
const {reactive,computed,createApp}=Vue;
const s=reactive({
 lang:localStorage.getItem('nexus-lang')==='ar'?'ar':'en',boot:true,me:null,env:{},view:'overview',menu:false,busy:false,loading:false,alert:'',notice:'',authTab:'login',auth:{email:'',password:'',code:''},demoRole:'merchant',
 summary:null,caps:[],rfqs:[],orders:[],intel:null,detail:null,proof:null,tab:'decision',search:'',filter:'all',kind:'all',own:false,
 form:{},modal:'',action:{},intent:'',draftEngine:'',scopeError:'',expanded:'',sectionId:'',lastUpdated:null,capKey:null
});
const t=(en,ar)=>s.lang==='ar'?ar:en;
const bilingual=(x,k='name')=>x?(s.lang==='ar'&&x[k+'_ar']?x[k+'_ar']:x[k])??'':'';
const n=x=>new Intl.NumberFormat(s.lang==='ar'?'ar-SA':'en-GB',{maximumFractionDigits:2}).format(x??0);
const amount=x=>x===null||x===undefined?'—':new Intl.NumberFormat(s.lang==='ar'?'ar-SA':'en-GB',{style:'currency',currency:'SAR',currencyDisplay:'code',minimumFractionDigits:Number(x)%100?2:0,maximumFractionDigits:2}).format(x/100);
const d=x=>x?new Intl.DateTimeFormat(s.lang==='ar'?'ar-SA-u-ca-gregory':'en-GB',{day:'numeric',month:'short',year:'numeric',timeZone:'UTC'}).format(new Date(x)):'—';
const dateIn=days=>new Date(Date.now()+days*86400000).toISOString().slice(0,10);
const states={open:['Open','مفتوح'],awarded:['Awarded','تمت الترسية'],in_progress:['In fulfillment','قيد التنفيذ'],completed:['Completed','مكتمل'],short_closed:['Closed short','مغلق بنقص'],cancelled:['Cancelled','ملغى'],firm:['Firm offer','عرض ملزم'],counter:['Counteroffer','عرض مضاد'],withdrawn:['Withdrawn','مسحوب'],stock:['In stock','مخزون'],production:['Production capacity','طاقة إنتاجية'],service:['Service capacity','طاقة خدمية'],ea:['units','وحدة'],kg:['kg','كجم'],hr:['hours','ساعة'],m:['m','متر'],box:['boxes','صندوق'],ton:['tonnes','طن']};
const state=k=>states[k]?t(...states[k]):k;
const eventTypes={'capability.published':['Capacity published','نشر القدرة'],'rfq.not_selected':['RFQ awarded elsewhere','ترسية الطلب على مورد آخر'],'rfq.opened':['RFQ opened','فتح طلب التسعير'],'rfq.invited':['Supplier invited','دعوة مورّد'],'quote.firm':['Firm offer received','ورود عرض ملزم'],'quote.counter':['Counteroffer submitted','إرسال عرض مضاد'],'quote.withdrawn':['Offer withdrawn','سحب العرض'],'order.awarded':['Order allocated','تخصيص أمر شراء'],'decision.approved':['Allocation approved','اعتماد التخصيص'],'order.dispatched':['Goods dispatched','إرسال الشحنة'],'order.received':['Receipt recorded','تسجيل الاستلام'],'order.short_closed':['Unshipped quantity released','تحرير الكمية غير المشحونة'],'rfq.closed':['RFQ reconciled','تسوية طلب التسعير'],'rfq.cancelled':['RFQ cancelled','إلغاء طلب التسعير']};
const eventName=k=>eventTypes[k]?t(...eventTypes[k]):k;
const reasons={over_budget:['The lowest compliant price exceeds the approved budget.','أقل تكلفة مطابقة تتجاوز الميزانية المعتمدة.'],insufficient_offers:['Current offers cannot fill this request under its supplier limit and minimum quantities.','العروض الحالية لا تغطي الطلب ضمن حد الموردين والحد الأدنى للكميات.'],request_expired:['The requested delivery date has passed.','تجاوز الطلب تاريخ التسليم.'],quote_expired:['Quote expired','انتهت صلاحية العرض'],stale_capacity:['Capacity signal expired','انتهت صلاحية بيانات القدرة'],awaiting_vendor:['Awaiting a vendor reply','بانتظار رد المورد'],outside_window:['Outside delivery window','خارج فترة التسليم'],below_minimum:['Below minimum available quantity','أقل من الحد الأدنى المتاح'],withdrawn:['Offer withdrawn','مسحوب']};
const reason=k=>reasons[k]?t(...reasons[k]):k;
const titles={overview:['Network overview','نظرة عامة'],network:['Capability network','شبكة القدرات'],requests:['Requests for quotation','طلبات التسعير'],fulfillment:['Fulfillment','التنفيذ والتسليم'],intelligence:['Network intelligence','تحليلات الشبكة'],new:['Create a request','إنشاء طلب تسعير'],cap:['Publish capacity','نشر قدرة'],request:['Exchange detail','تفاصيل العملية']};
const title=v=>titles[v]?t(...titles[v]):'Silky Nexus';
const routeFromHash=()=>decodeURIComponent(location.hash.replace(/^#\/?/,'')).split('/');
function go(path) { s.menu=false;location.hash='/'+path; }
function setLang(){s.lang=s.lang==='en'?'ar':'en';localStorage.setItem('nexus-lang',s.lang);langAttrs();}
function langAttrs(){document.documentElement.lang=s.lang;document.documentElement.dir=s.lang==='ar'?'rtl':'ltr';}
const locales={ROLE:['Account role cannot perform this action','هذا الإجراء غير متاح لدور الحساب'],PLAN_CHANGED:['The plan changed. Review the new allocation.','تغيرت الخطة، راجع التخصيص الجديد.'],VERSION:['A newer revision is available. Refresh and review.','هناك إصدار أحدث، حدّث البيانات وراجعها.'],NO_MATCH:['No available supplier matches the SKU, unit and delivery date.','لا يوجد مورد متاح يطابق الصنف والوحدة وتاريخ التسليم.'],POLICY:['Allocation does not meet policy.','التخصيص لا يطابق السياسة.'],LOGIN:['Check your email and password.','تحقق من البريد وكلمة المرور.'],RESERVED:['On-hand supply is below current reservations.','الكمية الفعلية أقل من الحجوزات الحالية.'],DUPLICATE_EVIDENCE:['This evidence reference was already recorded.','تم تسجيل مرجع الإثبات مسبقاً.']};
async function api(path,body,session=false) {
  const key='nexus-pending:'+path;
  let replay;
  if(body!==undefined&&!session) {
    const encoded=JSON.stringify(body),saved=JSON.parse(sessionStorage.getItem(key)||'null');
    replay=saved?.body===encoded?saved:{body:encoded,id:crypto.randomUUID()};sessionStorage.setItem(key,JSON.stringify(replay));
  }
  const res=await fetch('/api/v1'+path,{credentials:'same-origin',headers:body===undefined?{}:{'Content-Type':'application/json','X-Nexus-Request':'1',...(replay?{'Idempotency-Key':replay.id}:{})},...(body===undefined?{}:{method:'POST',body:JSON.stringify(body)})});
  const data=await res.json();
  if(replay&&res.status<500)sessionStorage.removeItem(key);
  if(!res.ok){const error=new Error(locales[data.error?.code]?t(...locales[data.error.code]):data.error?.message??t('Network request failed','فشل الاتصال'));error.status=res.status;error.code=data.error?.code;throw error;}
  return data;
}
async function perform(fn) {if(s.busy)return;s.busy=true;s.alert='';s.notice='';try{await fn();}catch(e){s.alert=e.message;if(e.status===401&&s.me){s.me=null;s.detail=null;}if(['PLAN_CHANGED','VERSION'].includes(e.code)&&s.me)await refresh().catch(()=>{});}finally{s.busy=false;}}
const asMinor=value=>value===''||value===null||value===undefined?null:Math.round(Number(value)*100);
const asMajor=value=>value===null||value===undefined?'':String(value/100);
let fetchVersion=0;
async function refresh() {
  const v=++fetchVersion;if(!s.me)return;
  s.loading=true;
  try {
    const [summary,caps,rfqs,orders,intel]=await Promise.all([api('/overview'),api('/capabilities'),api('/rfqs'),api('/orders'),api('/intelligence')]);
    if(v!==fetchVersion)return;
    s.summary=summary;s.caps=caps.items;s.rfqs=rfqs.items;s.orders=orders.items;s.intel=intel;s.lastUpdated=new Date();
    if(s.view==='request'&&s.sectionId) await loadDetail(s.sectionId);
  }finally{if(v===fetchVersion)s.loading=false;}
}
async function loadDetail(id) {
  const [detail,proof]=await Promise.all([api('/rfqs/'+id),api('/rfqs/'+id+'/proof')]);
  if(s.view==='request'&&s.sectionId===id){s.detail=detail;s.proof=proof;}
}
function capForm(c) {return c?{...c,price_sar:asMajor(c.price),floor_sar:asMajor(c.auto_floor),auto_quote:Boolean(c.auto_quote)}:{label:'',label_ar:'',sku:'',unit:'ea',kind:'stock',city:s.me.city,on_hand:0,minimum:1,price_sar:'',floor_sar:'',lead_days:2,fresh_until:dateIn(14),auto_quote:false};}
function demandForm(){return {title:'',sku:'',unit:'ea',qty:'',destination:s.me.city,need_by:dateIn(7),budget_sar:'',baseline_sar:'',max_vendors:2,autonomous:false,selection:'',vendor_ids:[]};}
async function route(){
  if(!s.me)return;
  const [v,id,tab]=routeFromHash();s.view=titles[v]?v:'overview';s.sectionId=id||'';s.modal='';s.action={};s.menu=false;s.search='';s.filter='all';s.kind='all';s.own=false;s.alert='';s.notice='';
  if(s.view==='request'){s.detail=null;s.proof=null;s.tab=['decision','quotes','orders','proof'].includes(tab)?tab:s.me.role==='vendor'?'quotes':'decision';try{await loadDetail(id);}catch(e){s.alert=e.message;}}
  if(s.view==='new'){s.form=demandForm();const picked=s.caps.find(c=>c.id===id);if(picked){s.form.selection=picked.sku+'|'+picked.unit;selectSku();}s.intent='';s.draftEngine='';}
  if(s.view==='cap'){const c=id?s.caps.find(c=>c.id===id&&c.owned):null;s.capKey=id||null;s.form=capForm(c);}
  window.scrollTo(0,0);
}
async function enter(){s.me=await api('/me');await refresh();await route();}
async function init() {
  langAttrs();
  try {s.env=await api('/config');try{s.me=await api('/me');}catch(e){if(e.status!==401)throw e;}
    if(!s.me&&s.env.demo&&!sessionStorage.getItem('nexus-logged-out')){await api('/session/demo',{profile:'merchant'},true);s.me=await api('/me');}
    if(s.me){if(s.env.demo)s.demoRole=s.me.role==='merchant'?'merchant':({ 'Najd Packaging':'vendor','Gulf Materials':'alternate','Hijaz Works':'manufacturer'}[s.me.org_name]||'vendor');await refresh();await route();}
  }catch(e){s.alert=e.message;}finally{s.boot=false;}
}
function switchDemo(profile) {return perform(async()=>{await api('/session/demo',{profile},true);sessionStorage.removeItem('nexus-logged-out');s.demoRole=profile;s.me=await api('/me');s.view='overview';s.detail=null;s.proof=null;go('overview');await refresh();await route();});}
function login(){return perform(async()=>{await api('/session/'+(s.authTab==='login'?'login':'activate'),s.authTab==='login'?{email:s.auth.email,password:s.auth.password}:{code:s.auth.code,password:s.auth.password},true);s.auth={email:'',password:'',code:''};await enter();});}
function logout(){return perform(async()=>{await api('/session/logout',{},true);sessionStorage.setItem('nexus-logged-out','1');sessionStorage.removeItem('nexus-pending:/rfqs');s.me=null;s.summary=null;s.detail=null;s.proof=null;s.caps=[];s.rfqs=[];s.orders=[];s.intel=null;go('overview');});}
function selectSku(){s.form.vendor_ids=[];const cap=s.caps.find(c=>c.sku+'|'+c.unit===s.form.selection);if(cap){s.form.sku=cap.sku;s.form.unit=cap.unit;if(!s.form.title)s.form.title=bilingual(cap,'label');}}
function draft(){return perform(async()=>{const r=await api('/intent/draft',{text:s.intent});for(const [k,v] of Object.entries(r.draft))if(v!==null){if(k==='budget')s.form.budget_sar=asMajor(v);else s.form[k]=v;}s.form.selection=s.form.sku+'|'+s.form.unit;selectSku();s.draftEngine=r.engine;s.notice=r.warning?t('Model unavailable. Local extraction filled the fields it recognized.','النموذج غير متاح. تم ملء الحقول المعروفة محلياً.'):t('Draft filled. Review the terms before publishing.','تمت تعبئة المسودة. راجع الشروط قبل النشر.');});}
function submitRequest(){return perform(async()=>{const f=s.form;const r=await api('/rfqs',{title:f.title,sku:f.sku,unit:f.unit,qty:Number(f.qty),destination:f.destination,need_by:f.need_by,budget:asMinor(f.budget_sar),baseline:asMinor(f.baseline_sar),max_vendors:Number(f.max_vendors),...(f.vendor_ids.length?{vendor_ids:[...f.vendor_ids]}:{}),autonomous:f.autonomous});await refresh();go('request/'+r.id);});}
function saveCap(){return perform(async()=>{const f=s.form;await api('/capabilities',{sku:f.sku,unit:f.unit,label:f.label,label_ar:f.label_ar,kind:f.kind,city:f.city,on_hand:Number(f.on_hand),price:asMinor(f.price_sar),minimum:Number(f.minimum),lead_days:Number(f.lead_days),auto_quote:f.auto_quote,auto_floor:f.auto_quote?asMinor(f.floor_sar):null,fresh_until:f.fresh_until,...(s.capKey?{expected_version:f.version}:{})});await refresh();go('network');});}
function showModal(type,item={}) {
  s.alert='';s.modal=type;const r=s.detail?.request;
  if(['quote','counter','withdraw'].includes(type)){
    const vendor=item.vendor_id??s.me.org_id,last=s.detail.quotes.find(q=>q.vendor_id===vendor),cap=s.caps.find(c=>c.vendor_id===vendor&&c.sku===r.sku&&c.unit===r.unit);
    s.action={vendor_id:vendor,expected_revision:last?.revision??0,qty:last?.qty??Math.min(r.qty,cap?.available??r.qty),min_qty:last?.min_qty??cap?.minimum??1,price_sar:asMajor(last?.price??cap?.price),promise:last?.promise??dateIn(cap?.lead_days??1),validity:last?.validity??dateIn(3),note:''};
  }else if(['dispatch','receive','short'].includes(type)){
    const max=type==='receive'?item.shipped-item.received:item.qty-item.shipped-item.short_qty;s.action={id:item.id,qty:max,max,ref:''};
  }else if(type==='award')s.action={fingerprint:s.detail.decision.fingerprint,plan:s.detail.decision.plan};else s.action={reason:''};
}
function commitModal(){return perform(async()=>{const what=s.modal,a=s.action,r=s.detail.request;let path='/rfqs/'+r.id+'/'+what,body={};
  if(what==='award') body={fingerprint:a.fingerprint};
  if(what==='cancel')body={reason:a.reason};
  if(what==='withdraw')body={expected_revision:a.expected_revision,note:a.note};
  if(what==='quote'||what==='counter')body={vendor_id:a.vendor_id,expected_revision:a.expected_revision,qty:Number(a.qty),min_qty:Number(a.min_qty),price:asMinor(a.price_sar),promise:a.promise,validity:a.validity,note:a.note};
  if(['dispatch','receive','short'].includes(what)){path='/orders/'+a.id+'/'+what;body={qty:Number(a.qty),ref:a.ref};}
  await api(path,body);s.modal='';await refresh();if(what==='award')s.tab='orders';s.notice=t('Recorded in the decision trace.','تم التسجيل في سجل القرار.');});}
function exportProof(){if(!s.proof)return;const url=URL.createObjectURL(new Blob([JSON.stringify(s.proof,null,2)],{type:'application/json'}));const a=document.createElement('a');a.href=url;a.download=s.detail.request.ref+'-proof.json';a.click();setTimeout(()=>URL.revokeObjectURL(url),300);}
const searchMatches=(record,keys)=>keys.some(k=>String(record[k]??'').toLowerCase().includes(s.search.trim().toLowerCase()));
const merchant=computed(()=>s.me?.role==='merchant');
const nav=computed(()=>[['overview','overview'],['network','network'],['requests','requests'],['fulfillment','orders'],['intelligence','intel']].map(([id,icon])=>({id,icon,name:id==='requests'?t('RFQs','طلبات التسعير'):title(id)})));
const navGroups=computed(()=>[
  {id:'network',name:t('Network','الشبكة'),items:nav.value.slice(0,2)},
  {id:'operations',name:t('Operations','العمليات'),items:nav.value.slice(2,4)},
  {id:'intelligence',name:t('Intelligence','الذكاء'),items:nav.value.slice(4)}
]);
const catalog=computed(()=>s.caps.filter(c=>(!s.own||c.owned)&&(s.kind==='all'||c.kind===s.kind)&&searchMatches(c,['sku','label','label_ar','vendor_name','vendor_name_ar','city'])));
const requests=computed(()=>s.rfqs.filter(r=>(s.filter==='all'||s.filter===r.state)&&searchMatches(r,['ref','title','sku','destination'])));
const orderState=l=>l.received+l.short_qty===l.qty?(l.short_qty?'short_closed':'completed'):l.shipped>0?'in_progress':'awarded';
const ordered=computed(()=>s.orders.filter(l=>(s.filter==='all'||s.filter===orderState(l))&&searchMatches(l,['ref','sku','vendor_name','buyer_name','destination','title'])));
const latest=computed(()=>s.detail?.vendors.map(v=>({vendor:v,bid:s.detail.quotes.find(q=>q.vendor_id===v.vendor_id)}))??[]);
const products=computed(()=>[...new Map(s.caps.filter(c=>c.fresh&&c.available>0).map(c=>[c.sku+'|'+c.unit,c])).values()]);
const peers=computed(()=>{const list=merchant.value?s.caps.filter(c=>c.fresh&&c.available>0):s.caps.filter(c=>c.owned&&c.fresh&&c.available>0);return [...new Map(list.map(c=>[merchant.value?c.vendor_id:c.sku,{name:merchant.value?bilingual(c,'vendor_name'):c.sku,sub:merchant.value?city(c.city):state(c.kind)}])).values()].slice(0,3);});
function city(value){const map={Riyadh:'الرياض',Jeddah:'جدة',Dammam:'الدمام',Abha:'أبها',Jubail:'الجبيل',Khobar:'الخبر',Makkah:'مكة',Medina:'المدينة'};return s.lang==='ar'?map[value]??value:value;}
const metrics=computed(()=>{const v=s.summary;if(!v)return [];return [
 {label:t('Open RFQs','طلبات التسعير المفتوحة'),value:n(v.counts.open),icon:'requests',dest:'requests'},
 {label:merchant.value?t('Active suppliers','الموردون النشطون'):t('Published capabilities','القدرات المنشورة'),value:n(merchant.value?v.counts.vendors:v.counts.capabilities),icon:'network',dest:'network'},
 {label:t('Due within two days','مستحق خلال يومين'),value:n(v.counts.due),icon:'clock',dest:'fulfillment'},
 {label:t('In fulfillment','قيد التنفيذ'),value:n(v.counts.fulfilling),icon:'orders',dest:'fulfillment'},
 {label:merchant.value?t('Verified savings','الوفر المثبت'):t('Received value','قيمة المستلم'),value:amount(merchant.value?v.outcomes.savings:v.outcomes.received_value),icon:'coins',dest:'intelligence'}
];});
const common={s,t,n,d,amount,state,eventName,reason,title,bilingual,city,nav,navGroups,merchant,catalog,requests,ordered,orderState,latest,products,peers,metrics,dateIn,go,setLang,switchDemo,login,logout,selectSku,draft,submitRequest,saveCap,showModal,commitModal,exportProof,refresh:()=>perform(refresh),act:()=>go(merchant.value?'new':'cap'),details:(id,tab='')=>go('request/'+id+(tab?'/'+tab:'')),proofEvent:e=>JSON.stringify(e.payload,null,2)};
let focusBefore;
Vue.watch(()=>s.modal,async open=>{
  if(open){focusBefore=document.activeElement;await Vue.nextTick();document.querySelector('.dialog input,.dialog button')?.focus();}
  else{await Vue.nextTick();if(focusBefore?.isConnected)focusBefore.focus();}
});
document.addEventListener('keydown',e=>{if(e.key!=='Tab'||!s.modal)return;const fields=[...document.querySelectorAll('.dialog input:not(:disabled),.dialog button:not(:disabled)')];const first=fields[0],last=fields.at(-1);if(e.shiftKey&&document.activeElement===first){e.preventDefault();last?.focus();}if(!e.shiftKey&&document.activeElement===last){e.preventDefault();first?.focus();}});
const app=createApp({setup:()=>common,render:window.NexusViews.root});
for(const [name,render] of Object.entries(window.NexusViews))if(name!=='root')app.component(name,{setup:()=>common,render});
app.component('NIcon',Icon);app.mount('#app');
window.addEventListener('hashchange',route);
window.addEventListener('keydown',e=>{if(e.key==='Escape'&&!s.busy){s.modal='';s.menu=false;}});
init();

