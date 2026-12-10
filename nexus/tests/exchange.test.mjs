import test from 'node:test';
import assert from 'node:assert/strict';
import { fixture } from './fixtures.mjs';
import { one,all,run,offsetDate,connect,registerOrg,addUser,transaction } from '../src/core.mjs';
import { publish,listCaps,detail,openDemand,negotiate,approve,move,cancel,proof,feed } from '../src/exchange.mjs';
import { allocate } from '../src/planner.mjs';
import { intelligence, listOrders } from '../src/intelligence.mjs';
import { overview,draftIntent } from '../src/insights.mjs';
import { verifyProof } from '../bin/verify-proof.mjs';

const request=(x,patch={})=>x.tx(()=>openDemand(x.db,x.buyer,{title:'Restock',sku:'CRATE-60',unit:'ea',qty:900,need_by:offsetDate(8),destination:'Jeddah',budget:2000000,baseline:2450,max_vendors:2,...patch}));
const plan=(x,r=x.req)=>detail(x.db,x.buyer,r.id).decision;
const award=(x,r=x.req)=>x.tx(()=>approve(x.db,x.buyer,r.id,{fingerprint:plan(x,r).fingerprint}));
const getcap=(x,v)=>listCaps(x.db,v).find(c=>c.owned&&c.sku==='CRATE-60');
const change=(x,v,props)=>{const c=getcap(x,v);return x.tx(()=>publish(x.db,v,{...c,source_revision:undefined,auto_quote:!!c.auto_quote,expected_version:c.version,...props}));};
function check(name,fn){test(name,async()=>{const x=fixture();try{await fn(x);}finally{x.db.close();}});}
check('exact split fills 900 units at SAR 17,322',x=>{const p=plan(x);assert.equal(p.plan.total,1732200);assert.deepEqual(p.plan.lines.map(l=>l.qty),[620,280]);assert.ok(p.actionable);});
check('single-supplier policy selects one feasible firm bid',x=>{const r=request(x,{max_vendors:1});assert.deepEqual(plan(x,r).plan.lines.map(x=>x.qty),[900]);assert.equal(plan(x,r).plan.total,1881000);});
check('price above approved budget blocks commitment',x=>{const r=request(x,{budget:1500000});assert.equal(plan(x,r).reason,'over_budget');assert.throws(()=>award(x,r),{code:'POLICY'});});
check('preauthorized policy commits matching firm offers atomically',x=>{const r=request(x,{autonomous:true});assert.equal(r.state,'awarded');assert.equal(detail(x.db,x.buyer,r.id).orders.length,2);assert.equal(proof(x.db,x.buyer,r.id).events.at(-1).payload.approval,'policy');});
check('separate baseline is applied to confirmed receipts only, including negative variance',x=>{
 const r=request(x,{qty:10,baseline:1500});const a=award(x,r).orders[0];
 assert.equal(detail(x.db,x.buyer,r.id).outcome.savings,null);
 x.tx(()=>move(x.db,x.najd,a,{qty:8,ref:'dispatch-1'},'dispatch'));
 assert.equal(detail(x.db,x.buyer,r.id).outcome.savings,null);
 x.tx(()=>move(x.db,x.buyer,a,{qty:3,ref:'receipt-1'},'receive'));
 assert.deepEqual(detail(x.db,x.buyer,r.id).outcome,{received:3,value:5550,savings:-1050});
});
check('manual negotiation freezes the preceding offer until the vendor responds',x=>{
 const last=detail(x.db,x.gulf,x.req.id).quotes[0];const b={...last,price:1900,vendor_id:x.gulf.org_id,expected_revision:last.revision};
 const answer=x.tx(()=>negotiate(x.db,x.buyer,x.req.id,b,'counter'));assert.equal(answer.automatic_reply,null);
 assert.equal(plan(x).offers.find(o=>o.vendor_id===x.gulf.org_id).reason,'awaiting_vendor');
 x.tx(()=>negotiate(x.db,x.gulf,x.req.id,{...b,expected_revision:answer.revision},'firm'));
 assert.equal(plan(x).offers.find(o=>o.vendor_id===x.gulf.org_id).price,1900);
});
check('vendor-authorized negotiation never offers below the private floor',x=>{
 const c=getcap(x,x.najd),last=detail(x.db,x.najd,x.req.id).quotes[0];
 const ans=x.tx(()=>negotiate(x.db,x.buyer,x.req.id,{...last,expected_revision:last.revision,price:500,vendor_id:x.najd.org_id},'counter'));
 assert.ok(ans.automatic_reply);const q=detail(x.db,x.najd,x.req.id).quotes[0];assert.equal(q.price,c.auto_floor);assert.equal(q.kind,'firm');assert.equal(q.revision,3);
 assert.ok(!('auto_floor' in listCaps(x.db,x.buyer)[0]));
});
check('optimistic quote revision rejects stale edits',x=>{
 const b=detail(x.db,x.gulf,x.req.id).quotes[0];
 assert.throws(()=>x.tx(()=>negotiate(x.db,x.gulf,x.req.id,{...b,expected_revision:0},'firm')),{code:'VERSION'});
});
check('vendor can withdraw without allowing a stale bid to be awarded',x=>{
 const last=detail(x.db,x.gulf,x.req.id).quotes[0];x.tx(()=>negotiate(x.db,x.gulf,x.req.id,{expected_revision:last.revision},'withdrawn'));
 assert.equal(plan(x).offers.find(o=>o.vendor_id===x.gulf.org_id).reason,'withdrawn');
});
check('expired capacity, expired quote and late arrival are excluded',x=>{
 run(x.db,'UPDATE capabilities SET fresh_until=? WHERE vendor_id=?',offsetDate(-1),x.gulf.org_id);
 run(x.db,'UPDATE quotes SET validity=? WHERE rfq_id=? AND vendor_id=?',offsetDate(-1),x.req.id,x.najd.org_id);
 run(x.db,'UPDATE quotes SET promise=? WHERE rfq_id=? AND vendor_id=?',offsetDate(30),x.req.id,x.hijaz.org_id);
 assert.deepEqual(new Set(plan(x).offers.map(q=>q.reason)),new Set(['stale_capacity','quote_expired','outside_window']));
 assert.equal(plan(x).actionable,false);
});
check('changing allocations invalidates merchant approval fingerprint',x=>{
 const before=plan(x).fingerprint;change(x,x.najd,{on_hand:300});
 assert.throws(()=>x.tx(()=>approve(x.db,x.buyer,x.req.id,{fingerprint:before})),{code:'PLAN_CHANGED'});assert.equal(detail(x.db,x.buyer,x.req.id).orders.length,0);
});
check('absolute source signals are ordered and cannot erase reservations',x=>{
 change(x,x.najd,{on_hand:720,source_revision:9});
 assert.throws(()=>change(x,x.najd,{on_hand:999,source_revision:8}),{code:'STALE_REVISION'});
 award(x);assert.throws(()=>change(x,x.najd,{on_hand:0,source_revision:10}),{code:'RESERVED'});
});
check('capacity update rechecks an active automatic award',x=>{
 change(x,x.najd,{on_hand:10});change(x,x.gulf,{on_hand:100});
 const r=request(x,{qty:150,autonomous:true,budget:300000,vendor_ids:[x.najd.org_id,x.gulf.org_id]});
 assert.equal(r.state,'open');
 // Existing firm quotes cap the amount. A vendor must also authorize a larger quote.
 change(x,x.najd,{on_hand:200});
 const last=detail(x.db,x.najd,r.id).quotes[0];
 x.tx(()=>negotiate(x.db,x.najd,r.id,{...last,qty:150,expected_revision:last.revision},'firm'));
 assert.equal(detail(x.db,x.buyer,r.id).request.state,'awarded');
});
check('private terms, buyer budget and competitor proof streams stay isolated',x=>{
 const d=detail(x.db,x.najd,x.req.id);assert.equal(d.vendors.length,1);assert.ok(d.quotes.every(q=>q.vendor_id===x.najd.org_id));assert.ok(!('budget' in d.request));assert.equal(d.decision,null);
 const p=proof(x.db,x.najd,x.req.id);assert.ok(!JSON.stringify(p).includes(x.gulf.org_id));assert.ok(!JSON.stringify(p).includes('baseline'));
 const org=registerOrg(x.db,'Other company','merchant','Riyadh');assert.throws(()=>detail(x.db,{role:'merchant',org_id:org},x.req.id),{code:'NOT_FOUND'});
});
check('a vendor cannot approve, receive, or dispatch for another vendor',x=>{
 assert.throws(()=>approve(x.db,x.gulf,x.req.id,{}),{code:'ROLE'});
 const [leg]=award(x).orders;
 assert.throws(()=>move(x.db,x.gulf,leg,{qty:1,ref:'no'},'dispatch'),{code:'NOT_FOUND'});
 assert.throws(()=>move(x.db,x.najd,leg,{qty:1,ref:'no'},'receive'),{code:'ROLE'});
});
check('partial dispatch, receipt, short close reconcile inventory and proof',x=>{
 const r=request(x,{qty:10}),[order]=award(x,r).orders,c=getcap(x,x.najd);assert.equal(c.reserved,10);
 assert.throws(()=>x.tx(()=>move(x.db,x.buyer,order,{qty:1,ref:'empty'},'receive')),{code:'QUANTITY'});
 x.tx(()=>move(x.db,x.najd,order,{qty:7,ref:'DSP-1'},'dispatch'));
 x.tx(()=>move(x.db,x.buyer,order,{qty:4,ref:'GRN-1'},'receive'));
 assert.throws(()=>x.tx(()=>move(x.db,x.buyer,order,{qty:2,ref:'GRN-1'},'receive')),{code:'DUPLICATE_EVIDENCE'});
 x.tx(()=>move(x.db,x.buyer,order,{qty:3,ref:'SHORT-1'},'short'));
 const end=x.tx(()=>move(x.db,x.buyer,order,{qty:3,ref:'GRN-2'},'receive'));
 assert.equal(end.state,'short_closed');assert.equal(getcap(x,x.najd).reserved,0);assert.equal(getcap(x,x.najd).on_hand,c.on_hand-7);assert.equal(detail(x.db,x.buyer,r.id).outcome.received,7);
});
check('explicit vendor list, minimums and units prevent unintended matches',x=>{
 assert.throws(()=>request(x,{unit:'kg'}),{code:'NO_MATCH'});
 assert.throws(()=>request(x,{vendor_ids:[x.buyer.org_id]}),{code:'SUPPLY'});
 assert.throws(()=>request(x,{qty:0}),{code:'INPUT'});
 assert.throws(()=>request(x,{need_by:'2027-02-31'}),{code:'DATE'});
 const r=request(x,{vendor_ids:[x.hijaz.org_id]});assert.equal(detail(x.db,x.buyer,r.id).vendors.length,1);
});
check('cancellation records the reason and closes the workflow',x=>{
 x.tx(()=>cancel(x.db,x.buyer,x.req.id,{reason:'Forecast changed'}));assert.equal(proof(x.db,x.gulf,x.req.id).events.at(-1).payload.reason,'Forecast changed');
 assert.throws(()=>approve(x.db,x.buyer,x.req.id,{fingerprint:'invalid'}),{code:'STATE'});
});
check('proof chain checks order, payload, expected head and ownership',x=>{
 const p=proof(x.db,x.buyer,x.req.id);assert.equal(verifyProof(p,p.head),true);assert.equal(verifyProof(p,'0'.repeat(64)),false);
 const changed=structuredClone(p);changed.events[0].payload.qty=123456;assert.equal(verifyProof(changed),false);assert.equal(verifyProof({...p,events:p.events.slice(1)}),false);
 assert.equal(verifyProof({...p,org_id:x.gulf.org_id}),false);
});
check('event cursor is strictly increasing and tenant scoped',x=>{const a=feed(x.db,x.buyer,0,2);const b=feed(x.db,x.buyer,a[1].seq,50);assert.ok(b.length);assert.ok(b.every(e=>e.seq>a[1].seq&&e.org_id===x.buyer.org_id));});
check('forecast requires actual receipts on three distinct dates per SKU and unit',x=>{
 let v=intelligence(x.db,x.buyer);assert.equal(v.forecast.find(s=>s.sku==='PALLET-12').forecast_7d,null);
 const r=request(x,{sku:'PALLET-12',qty:8,max_vendors:1,baseline:5200});const [order]=award(x,r).orders;
 x.tx(()=>move(x.db,x.gulf,order,{qty:8,ref:'s'},'dispatch'));
 for(const [idx,qty] of [4,3,1].entries()){x.tx(()=>move(x.db,x.buyer,order,{qty,ref:'r'+idx},'receive'));run(x.db,"UPDATE movements SET occurred_at=? WHERE leg_id=? AND ref=?",offsetDate(-idx)+'T01:00:00Z',order,'r'+idx);}
 v=intelligence(x.db,x.buyer);const f=v.forecast.find(q=>q.sku==='PALLET-12');assert.equal(f.observed,88);assert.equal(f.forecast_7d,22);assert.equal(f.observation_days,3);
});
check('English and Arabic purchasing instructions produce editable drafts without writes',async x=>{
 const count=one(x.db,'SELECT COUNT(*) AS n FROM rfqs').n;
 for(const text of ['900 units CRATE-60 to Jeddah in 7 days, budget SAR 20,000','عدد ٩٠٠ وحدة CRATE-60 إلى جدة خلال ٧ أيام بميزانية ٢٠٠٠٠']){
  const v=await draftIntent(x.db,x.buyer,text,{});assert.deepEqual(v.draft,{sku:'CRATE-60',unit:'ea',qty:900,destination:'Jeddah',need_by:offsetDate(7),budget:2000000});}
 assert.equal(one(x.db,'SELECT COUNT(*) AS n FROM rfqs').n,count);
});
check('overview joins completed trade rather than counting unreceived awards',x=>{assert.equal(overview(x.db,x.buyer).outcomes.received_value,352000);assert.equal(overview(x.db,x.buyer).outcomes.savings,56000);assert.equal(listOrders(x.db,x.najd).length,1);});
test('planner agrees with exhaustive integer allocations in 180 seeded markets',()=>{
 let seed=7411;const rand=n=>((seed=(Math.imul(seed,1664525)+1013904223)>>>0)%n);
 for(let fixture=0;fixture<180;fixture++){
  const n=2+rand(4),qty=1+rand(14),max=1+rand(4),offers=Array.from({length:n},(_,i)=>{const cap=1+rand(7);return {vendor_id:String(i),price:1+rand(20),capacity:cap,minimum:1+rand(cap),promise:'2027-01-01'};});
  let cheapest=Infinity;
  function brute(i,left,used,cost){if(!left){cheapest=Math.min(cheapest,cost);return;}if(i===n||used===max)return;brute(i+1,left,used,cost);const o=offers[i];for(let q=o.minimum;q<=Math.min(o.capacity,left);q++)brute(i+1,left-q,used+1,cost+q*o.price);}
  brute(0,qty,0,0);assert.equal(allocate(offers,qty,max)?.total??Infinity,cheapest,'market '+fixture);
 }
});

