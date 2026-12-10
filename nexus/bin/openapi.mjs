import { writeFileSync } from 'node:fs';
const string={type:'string'},ints={type:'integer'},bool={type:'boolean'},date={type:'string',format:'date'},obj={type:'object',additionalProperties:true};
const minor={type:'integer',minimum:1,maximum:100000000,description:'SAR halalas per whole trading unit, delivered price excluding tax.'};
const quantity={type:'integer',minimum:1,maximum:1000000};
const unit={type:'string',enum:['ea','kg','m','hr','box','ton']};
const object=(properties,required=[])=>({type:'object',properties,required});
const nullable=x=>({anyOf:[x,{type:'null'}]});
const ref=n=>({'$ref':'#/components/schemas/'+n});
const schemas={
 Error:object({error:object({code:string,message:string},['code','message'])},['error']),
 Capability:object({sku:{type:'string',pattern:'^[A-Za-z0-9][A-Za-z0-9._-]*$'},unit,label:string,label_ar:string,kind:{enum:['stock','production','service']},city:string,on_hand:{type:'integer',minimum:0,maximum:10000000},minimum:quantity,price:minor,lead_days:{type:'integer',minimum:0,maximum:365},fresh_until:date,auto_quote:bool,auto_floor:nullable(minor),expected_version:ints,source_revision:{type:'integer',minimum:1}},['sku','unit','label','kind','city','on_hand','price','lead_days','fresh_until']),
 RFQ:object({title:string,sku:string,unit,qty:quantity,destination:string,need_by:date,budget:{type:'integer',minimum:1,maximum:100000000000000,description:'Total budget in halalas'},baseline:nullable(minor),max_vendors:{type:'integer',minimum:1,maximum:4},autonomous:bool,source_ref:string,vendor_ids:{type:'array',maxItems:12,uniqueItems:true,items:string}},['title','sku','unit','qty','destination','need_by','budget']),
 Quote:object({qty:quantity,min_qty:quantity,price:minor,promise:date,validity:date,note:string,expected_revision:{type:'integer',minimum:0}},['qty','price','promise','validity']),
 Movement:object({qty:quantity,ref:{type:'string',maxLength:150}},['qty','ref']),
 Event:object({seq:ints,org_id:string,stream:string,type:string,at:{type:'string',format:'date-time'},actor:string,payload:obj,previous:string,digest:string},['seq','org_id','stream','type','at','actor','payload','previous','digest']),
 Proof:object({format:{const:'silky.nexus.proof.v1'},stream:string,org_id:string,head:string,verified:bool,events:{type:'array',items:ref('Event')}},['format','stream','org_id','head','verified','events']),
 Order:object({id:string,rfq_id:string,vendor_id:string,cap_id:string,quote_id:string,qty:quantity,price:minor,promise:date,shipped:ints,received:ints,short_qty:ints},['id','rfq_id','vendor_id','qty','price']),
 RFQDetail:object({request:obj,vendors:{type:'array',items:obj},quotes:{type:'array',items:obj},orders:{type:'array',items:ref('Order')},movements:{type:'array',items:obj},decision:nullable(obj),outcome:object({received:ints,value:ints,savings:nullable(ints)})},['request','vendors','quotes','orders','movements','decision','outcome']),
 MutationResult:object({id:string,ref:string,state:string,version:ints,revision:ints,orders:{type:'array',items:string}},['id'])
};
const paths={};
function add(method,path,summary,{body,query=[],output=obj,anonymous=false,idempotent=false,description=''}={}){
 const params=[...path.matchAll(/\{(.*?)\}/g)].map(m=>({in:'path',name:m[1],required:true,schema:string}));
 params.push(...query.map(name=>({in:'query',name,schema:{type:'integer',minimum:0}})));
 if(idempotent)params.push({in:'header',name:'Idempotency-Key',schema:{type:'string',minLength:8,maxLength:128},description:'Required for service-key mutations. Supply the same key on retry.'});
 if(method==='post'&&path!=='/session/launch')params.push({in:'header',name:'X-Nexus-Request',schema:{type:'string',const:'1'},description:'Required for same-origin browser requests using cookies.'});
 const rb=body?{requestBody:{required:true,content:{'application/json':{schema:body}}}}:{};
 const success={'200':{description:'Success',content:{'application/json':{schema:output}}}};
 const errors=Object.fromEntries([400,401,403,404,409,413,415,422,429].map(n=>[n,{description:'Request error',content:{'application/json':{schema:ref('Error')}}}]));
 (paths[path]??={})[method]={summary,description,parameters:params,security:anonymous?[]:[{ScopedServiceKey:[]},{BrowserSession:[]}],...rb,responses:{...success,...errors}};
}
const root='/api/v1';
const get=(p,s,o)=>add('get',root+p,s,o);
const post=(p,s,body,extra)=>add('post',root+p,s,{body,...extra});
const items=type=>object({items:{type:'array',items:type}},['items']);
get('/config','Deployment configuration',{anonymous:true});get('/me','Current organization and role');
get('/overview','Organization dashboard');get('/intelligence','Observed supplier reliability and 28-day receipt series');
get('/capabilities','Discover published capability signals',{output:items(obj)});get('/rfqs','List RFQs visible to the caller',{output:items(obj)});get('/orders','List visible order allocations',{output:items(ref('Order'))});
get('/rfqs/{id}','Terms, decision, orders and measured results',{output:ref('RFQDetail')});get('/rfqs/{id}/proof','Download organization-specific proof chain',{output:ref('Proof')});
get('/events','Tenant-scoped ascending event cursor',{query:['after','limit'],output:object({events:{type:'array',items:ref('Event')},next_cursor:ints},['events','next_cursor'])});
const mutate={idempotent:true,output:ref('MutationResult')};
post('/capabilities','Publish or revise a capability',ref('Capability'),{...mutate,description:'Vendor, supply scope. Update with expected_version or increasing external source_revision. Negotiation floor is visible only to the publishing organization.'});
post('/rfqs','Open RFQ and invite matching suppliers',ref('RFQ'),{...mutate,description:'Merchant, trade scope. At most 12 matching vendor signals enter one RFQ.'});
post('/rfqs/{id}/quote','Submit or revise a firm offer',ref('Quote'),mutate);
post('/rfqs/{id}/counter','Counter one vendor offer',{allOf:[ref('Quote'),object({vendor_id:string},['vendor_id'])]},mutate);
post('/rfqs/{id}/withdraw','Withdraw active terms',object({expected_revision:ints,note:string},['expected_revision']),mutate);
post('/rfqs/{id}/award','Approve the displayed plan',object({fingerprint:string},['fingerprint']),mutate);
post('/rfqs/{id}/cancel','Cancel an open RFQ',object({reason:string},['reason']),mutate);
for(const k of ['dispatch','receive','short'])post('/orders/{id}/'+k,'Record '+k+' against an order',ref('Movement'),mutate);
post('/intent/draft','Extract a reviewable buying instruction',object({text:string},['text']));
post('/launch-tickets','Issue a single-use marketplace launch ticket',object({email:string},['email']),{description:'Backchannel only. The sso-scoped key is bound to the receiving organization.',output:object({ticket:string,expires_in:ints,form_action:string},['ticket','expires_in','form_action'])});
post('/session/login','Sign in',object({email:string,password:string},['email','password']),{anonymous:true});
post('/session/activate','Redeem a private onboarding invitation',object({code:string,password:string},['code','password']),{anonymous:true});
post('/session/logout','End the browser session',obj,{anonymous:true});
post('/session/demo','Select an isolated local sample company',object({profile:{enum:['merchant','vendor','alternate','manufacturer']}},['profile']),{anonymous:true});
for(const k of ['live','ready'])add('get','/health/'+k,'Service '+k,{anonymous:true});
paths['/session/launch']={post:{summary:'Consume single-use launch ticket from allowlisted marketplace origin',security:[],requestBody:{required:true,content:{'application/x-www-form-urlencoded':{schema:object({ticket:string},['ticket'])}}},responses:{'303':{description:'New organization-scoped session, redirect to /'},'401':{description:'Ticket expired or already used'},'403':{description:'Untrusted origin'}}}};
const doc={openapi:'3.1.0',info:{title:'Silky Nexus API',version:'1.0.0',description:'Versioned cross-enterprise RFQs, capability signals, fulfillment and economic proof.'},servers:[{url:'/'}],paths,components:{securitySchemes:{ScopedServiceKey:{type:'http',scheme:'bearer'},BrowserSession:{type:'apiKey',in:'cookie',name:'__Host-nexus',description:'Local HTTP uses nexus_session.'}},schemas}};
writeFileSync(new URL('../public/openapi.json',import.meta.url),JSON.stringify(doc,null,2)+'\n');
console.log('Built OpenAPI for '+Object.keys(paths).length+' paths');

