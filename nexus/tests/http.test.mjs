import test from 'node:test';
import assert from 'node:assert/strict';
import http from 'node:http';
import { mkdtempSync,rmSync } from 'node:fs';
import { join } from 'node:path';
import { tmpdir } from 'node:os';
import { backup } from 'node:sqlite';
import { fixture,serve,key } from './fixtures.mjs';
import { connect,one,run,token,sha,offsetDate,registerOrg,addUser,transaction } from '../src/core.mjs';
import { config } from '../src/config.mjs';
import { detail } from '../src/exchange.mjs';
import { draftIntent } from '../src/insights.mjs';
const auth=(key,extra={})=>({Authorization:'Bearer '+key,...extra});
async function ask(base,path,{headers={},body,form,redirect}={}) {
 const r=await fetch(base+path,{method:body===undefined&&form===undefined?'GET':'POST',headers:{...(body!==undefined?{'Content-Type':'application/json'}:{}),...(form!==undefined?{'Content-Type':'application/x-www-form-urlencoded'}:{}),...headers},...(body!==undefined?{body:JSON.stringify(body)}:form!==undefined?{body:form}:{}),redirect:redirect??'manual'});
 const text=await r.text();return {r,data:r.headers.get('content-type')?.includes('application/json')?JSON.parse(text):text};
}
function check(name,fn){test(name,async()=>{const x=fixture();const h=await serve(x.db,{launchOrigins:['https://market.example.test']});try{await fn({...x,...h});}finally{await h.stop();x.db.close();}});}
const local={'X-Nexus-Request':'1'};
const rfqBody=q=>({title:'HTTP order',sku:'CRATE-60',unit:'ea',qty:q,budget:2000000,max_vendors:1,destination:'Riyadh',need_by:offsetDate(7)});
check('fresh deployment rejects anonymous API access and walkthrough routes',async x=>{
 assert.equal((await ask(x.base,'/api/v1/overview')).r.status,401);assert.equal((await ask(x.base,'/api/v1/session/demo',{headers:local,body:{profile:'merchant'}})).r.status,404);
 assert.equal((await ask(x.base,'/health/ready')).data.schema,1);
 const html=await ask(x.base,'/');assert.ok(html.r.headers.get('Content-Security-Policy').includes("script-src 'self'"));assert.match(html.data,/Silky Nexus/);
 assert.equal((await ask(x.base,'/openapi.json')).data.openapi,'3.1.0');
});
check('same payload can be retried after key rotation without creating another RFQ',async x=>{
 const path='/api/v1/rfqs',body=rfqBody(5),idkey='market-inbound-391';
 const k=key(x.db,x.buyer,'trade'),k2=key(x.db,x.buyer,'trade');
 const one=await ask(x.base,path,{body,headers:auth(k,{'Idempotency-Key':idkey})});
 const two=await ask(x.base,path,{body,headers:auth(k2,{'Idempotency-Key':idkey})});
 assert.equal(one.r.status,200);assert.deepEqual(two.data,one.data);
 const collision=await ask(x.base,path,{body:{...body,qty:6},headers:auth(k,{'Idempotency-Key':idkey})});assert.equal(collision.data.error.code,'IDEMPOTENCY');
});
check('service scope, required idempotency and key revocation are enforced',async x=>{
 const read=key(x.db,x.buyer,'read');const write=key(x.db,x.buyer,'trade');
 assert.equal((await ask(x.base,'/api/v1/rfqs',{headers:auth(read),body:rfqBody(7)})).r.status,403);
 assert.equal((await ask(x.base,'/api/v1/rfqs',{headers:auth(write),body:rfqBody(7)})).r.status,422);
 run(x.db,'DELETE FROM credentials WHERE digest=?',sha(read));
 assert.equal((await ask(x.base,'/api/v1/me',{headers:auth(read)})).r.status,401);
});
check('two concurrent award attempts cannot double-reserve or double-create an order',async x=>{
 const headers=auth(key(x.db,x.buyer,'trade'));
 const fingerprint=detail(x.db,x.buyer,x.req.id).decision.fingerprint;
 const attempts=await Promise.all(['award-attempt-a','award-attempt-b'].map(k=>ask(x.base,'/api/v1/rfqs/'+x.req.id+'/award',{headers:{...headers,'Idempotency-Key':k},body:{fingerprint}})));
 assert.deepEqual(attempts.map(a=>a.r.status).sort(),[200,409]);assert.equal(one(x.db,'SELECT SUM(qty) AS n FROM legs WHERE rfq_id=?',x.req.id).n,900);
});
check('two separate RFQs competing for the same supply never oversell',async x=>{
 const h=auth(key(x.db,x.buyer,'trade,read'));
 const body={...rfqBody(620),vendor_ids:[x.najd.org_id]};
 const ids=[];for(const id of ['source-a000','source-b000'])ids.push((await ask(x.base,'/api/v1/rfqs',{headers:{...h,'Idempotency-Key':id},body})).data.id);
 const printed=ids.map(id=>detail(x.db,x.buyer,id).decision.fingerprint);
 const results=await Promise.all(ids.map((id,i)=>ask(x.base,'/api/v1/rfqs/'+id+'/award',{headers:{...h,'Idempotency-Key':'compete-0'+i},body:{fingerprint:printed[i]}})));
 assert.deepEqual(results.map(r=>r.r.status).sort(),[200,409]);const c=one(x.db,"SELECT reserved,on_hand FROM capabilities WHERE vendor_id=? AND sku='CRATE-60'",x.najd.org_id);assert.equal(c.reserved,620);assert.ok(c.reserved<=c.on_hand);
});
check('bad browser origins and missing same-origin marker are denied',async x=>{
 const s=token(x.db,'session',x.buyer.org_id,x.buyer.user_id,100),cookie='nexus_session='+s;
 for(const headers of [{cookie},{cookie,...local,origin:'https://untrusted.example'}]){
  assert.equal((await ask(x.base,'/api/v1/rfqs',{headers,body:rfqBody(1)})).r.status,403);
 }
});
check('invitation activation, sign-in and logout use the same normal UI entry points',async x=>{
 const code=token(x.db,'invite',x.buyer.org_id,x.buyer.user_id,60);
 const fail=await ask(x.base,'/api/v1/session/activate',{headers:local,body:{code,password:'short'}});assert.equal(fail.r.status,422);
 const b={code,password:'unique-local-testing-secret'};
 const activated=await ask(x.base,'/api/v1/session/activate',{headers:local,body:b});
 assert.equal(activated.r.status,200);assert.match(activated.r.headers.get('set-cookie'),/HttpOnly/);
 assert.equal((await ask(x.base,'/api/v1/session/activate',{headers:local,body:b})).r.status,401);
 const signed=await ask(x.base,'/api/v1/session/login',{headers:local,body:{email:'madar@example.test',password:b.password}});
 const cookie=signed.r.headers.get('set-cookie').split(';')[0];assert.equal((await ask(x.base,'/api/v1/me',{headers:{cookie}})).data.org_id,x.buyer.org_id);
 await ask(x.base,'/api/v1/session/logout',{headers:{cookie,...local},body:{}});assert.equal((await ask(x.base,'/api/v1/me',{headers:{cookie}})).r.status,401);
});
check('SSO requires organization mapping, allowed origin and a single-use ticket',async x=>{
 const k=key(x.db,x.buyer,'sso'),headers=auth(k);
 const bad=await ask(x.base,'/api/v1/launch-tickets',{headers,body:{email:'gulf@example.test'}});assert.equal(bad.r.status,404);
 const good=await ask(x.base,'/api/v1/launch-tickets',{headers,body:{email:'madar@example.test'}});
 assert.equal(good.r.status,200);const form=new URLSearchParams({ticket:good.data.ticket});
 assert.equal((await ask(x.base,'/session/launch',{form,headers:{origin:'https://wrong.example'}})).r.status,403);
 const used=await ask(x.base,'/session/launch',{form,headers:{origin:'https://market.example.test'}});
 assert.equal(used.r.status,303);assert.equal(used.r.headers.get('location'),'/');
 assert.equal((await ask(x.base,'/session/launch',{form,headers:{origin:'https://market.example.test'}})).r.status,401);
 const cookie=used.r.headers.get('set-cookie').split(';')[0];assert.equal((await ask(x.base,'/api/v1/me',{headers:{cookie}})).data.role,'merchant');
});
check('service keys scoped to analytics cannot mint marketplace launch tickets',async x=>{
 assert.equal((await ask(x.base,'/api/v1/launch-tickets',{headers:auth(key(x.db,x.buyer,'read')),body:{email:'madar@example.test'}})).r.status,403);
});
check('vendor cannot read competing quote history through HTTP',async x=>{
 const a=await ask(x.base,'/api/v1/rfqs/'+x.req.id,{headers:auth(key(x.db,x.najd,'read'))});
 assert.ok(a.data.quotes.every(q=>q.vendor_id===x.najd.org_id));assert.ok(!('budget' in a.data.request));assert.equal(a.data.decision,null);
});
check('invalid and oversized HTTP bodies yield structured errors',async x=>{
 const r=await fetch(x.base+'/api/v1/session/login',{method:'POST',headers:{...local,'Content-Type':'application/json'},body:'{'});
 assert.equal(r.status,400);assert.equal((await r.json()).error.code,'JSON');
 assert.equal((await ask(x.base,'/api/v1/session/login',{headers:local,body:{padding:'a'.repeat(70000)}})).r.status,413);
});
test('production config rejects demo or plaintext public service and validates SSO origins',()=>{
 assert.throws(()=>config({NODE_ENV:'production',NEXUS_ORIGIN:'http://nexus.example'}));
 assert.throws(()=>config({NODE_ENV:'production',NEXUS_ORIGIN:'https://nexus.example',NEXUS_DEMO:'1'}));
 assert.throws(()=>config({NEXUS_LAUNCH_ORIGINS:'https://nexus.example/login'}));
 assert.equal(config({NODE_ENV:'production',NEXUS_ORIGIN:'https://nexus.example'}).secure,true);
});
test('model adapter accepts schema-limited drafts and recovers from malformed responses',async()=>{
 const x=fixture();let malformed=false;
 const model=http.createServer(async(req,res)=>{let body='';for await(const seg of req)body+=seg;assert.equal(req.url,'/v1/chat/completions');const q=JSON.parse(body);assert.equal(q.model,'test-model');res.setHeader('Content-Type','application/json');res.end(JSON.stringify({choices:[{message:{content:malformed?'broken text':JSON.stringify({sku:'CRATE-60',unit:'ea',qty:40,destination:'Khobar',need_by:offsetDate(1),budget:100000})}}]}));});
 await new Promise(r=>model.listen(0,'127.0.0.1',r));const cfg={modelUrl:'http://127.0.0.1:'+model.address().port+'/v1',modelName:'test-model'};
 try{const a=await draftIntent(x.db,x.buyer,'Draft a purchase',cfg);assert.equal(a.engine,'vllm');assert.equal(a.draft.qty,40);malformed=true;
 const b=await draftIntent(x.db,x.buyer,'10 units CRATE-60',cfg);assert.equal(b.engine,'local');assert.equal(b.warning,'model_unavailable');assert.equal(b.draft.qty,10);}
 finally{await new Promise(r=>{model.close(r);model.closeAllConnections();});x.db.close();}
});
test('SQLite online backup restarts with committed trades and hash chain intact',async()=>{
 const dir=mkdtempSync(join(tmpdir(),'nexus-test-'));let x,restored;
 try{x=fixture(join(dir,'original.sqlite'));await backup(x.db,join(dir,'copy.sqlite'));const head=one(x.db,'SELECT digest FROM proofs ORDER BY seq DESC LIMIT 1').digest;x.db.close();x=null;restored=connect(join(dir,'copy.sqlite'));assert.equal(one(restored,'SELECT digest FROM proofs ORDER BY seq DESC LIMIT 1').digest,head);assert.equal(one(restored,'PRAGMA integrity_check').integrity_check,'ok');}
 finally{if(x)x.db.close();restored?.close();rmSync(dir,{recursive:true,force:true});}
});

