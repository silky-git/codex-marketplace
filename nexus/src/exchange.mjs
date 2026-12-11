import { one,all,run,id,now,today,offsetDate,requireThat,str,integer,quantity,price,choice,flag,date,skuOf,uom,ensureRole,emit,actorName,decodeEvent,verifyChain } from './core.mjs';
import { planFor,policyVersion } from './planner.mjs';

const visibleOrMissing = value => {requireThat(value,404,'NOT_FOUND','Record unavailable');return value;};
export function demandFor(db,a,key) {
  return visibleOrMissing(one(db,'SELECT r.* FROM rfqs r WHERE r.id=? AND (r.buyer_id=? OR EXISTS(SELECT 1 FROM invitations i WHERE i.rfq_id=r.id AND i.vendor_id=?))',key,a.org_id,a.org_id));
}
export function listCaps(db,a) {
  const rows=all(db,'SELECT c.*,o.name AS vendor_name,o.name_ar AS vendor_name_ar,c.on_hand-c.reserved AS available FROM capabilities c JOIN orgs o ON o.id=c.vendor_id ORDER BY c.sku,c.price,o.name');
  return rows.map(({source_revision,on_hand,reserved,auto_quote,auto_floor,...r})=>({...r,owned:r.vendor_id===a.org_id,...(r.vendor_id===a.org_id?{source_revision,on_hand,reserved,auto_quote,auto_floor}:{}),fresh:r.fresh_until>=today()}));
}
export function publish(db,a,b) {
  ensureRole(a,'vendor');
  const sku=skuOf(b.sku), unit=uom(b.unit), old=one(db,'SELECT * FROM capabilities WHERE vendor_id=? AND sku=? AND unit=?',a.org_id,sku,unit);
  const revision=b.source_revision===undefined ? null : integer(b.source_revision,'source revision',1,Number.MAX_SAFE_INTEGER);
  if(old) {
    if(revision!==null) requireThat(revision>old.source_revision,409,'STALE_REVISION','A newer source revision was already accepted');
    else requireThat(b.expected_version===old.version,409,'VERSION','Reload the latest capability before editing');
  }
  const stock=integer(b.on_hand,'on-hand quantity',0,10000000);
  requireThat(stock>=(old?.reserved??0),409,'RESERVED','On-hand supply is below committed reservations');
  const floor=b.auto_floor===null||b.auto_floor===undefined?null:price(b.auto_floor);
  requireThat(floor===null||((b.auto_quote===true||b.auto_quote===1)&&floor<=price(b.price)),422,'FLOOR','A negotiation floor requires automatic quoting and cannot exceed the published rate');
  const fields=[str(b.label,'product name'),str(b.label_ar??'','Arabic name',120,0),choice(b.kind,'kind',['stock','production','service']),str(b.city,'origin'),stock,price(b.price),quantity(b.minimum??1),integer(b.lead_days,'lead days',0,365),flag(b.auto_quote??false,'automatic quotes'),date(b.fresh_until,'freshness date'),revision??old?.source_revision??0,floor,now()];
  const capId=old?.id??id('cap');
  if(old) run(db,'UPDATE capabilities SET label=?,label_ar=?,kind=?,city=?,on_hand=?,price=?,minimum=?,lead_days=?,auto_quote=?,fresh_until=?,source_revision=?,auto_floor=?,updated_at=?,version=version+1 WHERE id=?',...fields,capId);
  else run(db,'INSERT INTO capabilities(label,label_ar,kind,city,on_hand,price,minimum,lead_days,auto_quote,fresh_until,source_revision,auto_floor,updated_at,id,vendor_id,sku,unit) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',...fields,capId,a.org_id,sku,unit);
  emit(db,a.org_id,capId,'capability.published',actorName(a),{cap_id:capId,vendor_id:a.org_id,sku,unit,on_hand:stock,available:stock-(old?.reserved??0),version:(old?.version??0)+1});
  if(old){
    const affected=all(db,"SELECT r.* FROM rfqs r JOIN invitations i ON i.rfq_id=r.id WHERE i.cap_id=? AND r.state='open' AND r.need_by>=? ORDER BY r.created_at,r.id",capId,today());
    for(const r of affected)maybeAward(db,r);
  }
  return {id:capId,version:(old?.version??0)+1};
}
function publishQuote(db,r,vendor,cap,b,kind,actor) {
  const current=one(db,'SELECT * FROM quotes WHERE rfq_id=? AND vendor_id=? ORDER BY revision DESC LIMIT 1',r.id,vendor);
  requireThat((b.expected_revision??0)===(current?.revision??0),409,'VERSION','The negotiation has changed. Refresh the terms.');
  const revision=(current?.revision??0)+1;
  const qty=quantity(b.qty),minimum=quantity(b.min_qty??1);
  requireThat(minimum<=qty&&qty<=r.qty,422,'QUANTITY','Quote quantity must fit the request');
  if(kind==='firm') requireThat(qty<=cap.on_hand-cap.reserved&&cap.fresh_until>=today(),409,'SUPPLY','Refresh available capacity before quoting');
  const until=date(b.validity,'validity'),promise=date(b.promise,'delivery date');
  const row={id:id('bid'),rfq_id:r.id,vendor_id:vendor,cap_id:cap.id,revision,kind,qty,min_qty:minimum,price:price(b.price),promise,validity:until,note:str(b.note??'','note',500,0),created_at:now()};
  run(db,'INSERT INTO quotes VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)',...Object.values(row));
  const payload={...row,sku:r.sku,unit:r.unit,ref:r.ref};
  for(const org of [r.buyer_id,vendor]) emit(db,org,r.id,'quote.'+kind,actor,payload);
  return row;
}
export function openDemand(db,a,b) {
  ensureRole(a,'merchant');
  const sku=skuOf(b.sku),unit=uom(b.unit),qty=quantity(b.qty),need=date(b.need_by,'needed by');
  const budget=integer(b.budget,'total budget in halalas',1,100000000000000);
  const baseline=b.baseline===null||b.baseline===undefined ? null : price(b.baseline);
  const max=integer(b.max_vendors??1,'maximum suppliers',1,4);
  const source=b.source_ref?str(b.source_ref,'source reference'):null;
  if(source)requireThat(!one(db,'SELECT 1 FROM rfqs WHERE buyer_id=? AND source_ref=?',a.org_id,source),409,'SOURCE_EXISTS','This external RFQ was already imported');
  let caps=all(db,'SELECT * FROM capabilities WHERE sku=? AND unit=? AND fresh_until>=? AND on_hand-reserved>=minimum AND minimum<=? ORDER BY price,lead_days,vendor_id',sku,unit,today(),qty);
  if(b.vendor_ids!==undefined) {
    requireThat(Array.isArray(b.vendor_ids)&&b.vendor_ids.length>0&&b.vendor_ids.length<=12&&new Set(b.vendor_ids).size===b.vendor_ids.length,422,'VENDORS','Select one to twelve distinct suppliers');
    caps=caps.filter(c=>b.vendor_ids.includes(c.vendor_id));
    requireThat(caps.length===b.vendor_ids.length,409,'SUPPLY','One of the selected suppliers is unavailable for this SKU and unit');
  }
  caps=caps.filter(c=>offsetDate(c.lead_days)<=need||b.vendor_ids!==undefined).slice(0,12);
  requireThat(caps.length>0,409,'NO_MATCH','No fresh matching supply. Publish capacity or select another delivery date.');
  const key=id('rfq'),ref='NX-'+key.slice(4,14).toUpperCase();
  const autonomous=flag(b.autonomous??false,'automatic award');
  const title=str(b.title,'request title'),destination=str(b.destination,'destination');
  run(db,'INSERT INTO rfqs(id,ref,buyer_id,sku,unit,qty,title,destination,need_by,budget,baseline,max_vendors,autonomous,state,source_ref,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',key,ref,a.org_id,sku,unit,qty,title,destination,need,budget,baseline,max,autonomous,'open',source,now());
  const r=demandFor(db,a,key);
  const shared={rfq_id:key,ref,sku,unit,qty,title,destination,need_by:need,buyer_id:a.org_id};
  emit(db,a.org_id,key,'rfq.opened',actorName(a),{...shared,budget,baseline,max_vendors:max,autonomous,source_ref:source,policy_version:policyVersion,invited:caps.map(c=>c.vendor_id)});
  for(const c of caps) {
    run(db,'INSERT INTO invitations VALUES(?,?,?)',key,c.vendor_id,c.id);
    emit(db,c.vendor_id,key,'rfq.invited',actorName(a),shared);
    if(c.auto_quote && offsetDate(c.lead_days)<=need) publishQuote(db,r,c.vendor_id,c,{qty:Math.min(qty,c.on_hand-c.reserved),min_qty:c.minimum,price:c.price,promise:offsetDate(c.lead_days),validity:c.fresh_until},'firm','policy:vendor-rate-card');
  }
  maybeAward(db,r);
  return {id:key,ref,state:one(db,'SELECT state FROM rfqs WHERE id=?',key).state};
}
function open(r) { requireThat(r.state==='open'&&r.need_by>=today(),409,'STATE','This request is closed or past its deadline'); }
export function negotiate(db,a,key,b,kind) {
  const r=demandFor(db,a,key); open(r);
  ensureRole(a,kind==='counter'?'merchant':'vendor');
  const vendor=kind==='counter'?str(b.vendor_id,'vendor'):a.org_id;
  const c=visibleOrMissing(one(db,'SELECT c.* FROM invitations i JOIN capabilities c ON c.id=i.cap_id WHERE i.rfq_id=? AND i.vendor_id=?',key,vendor));
  const last=one(db,'SELECT * FROM quotes WHERE rfq_id=? AND vendor_id=? ORDER BY revision DESC LIMIT 1',key,vendor);
  if(kind==='counter') requireThat(last?.kind==='firm',409,'NEGOTIATION','A firm offer is required for a counteroffer');
  if(kind==='withdrawn') {
    requireThat(last && last.kind!=='withdrawn' && b.expected_revision===last.revision,409,'VERSION','No current offer to withdraw');
    const row={...last,id:id('bid'),revision:last.revision+1,kind,note:str(b.note??'','note',500,0),created_at:now()};
    run(db,'INSERT INTO quotes VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)',row.id,key,vendor,c.id,row.revision,kind,row.qty,row.min_qty,row.price,row.promise,row.validity,row.note,row.created_at);
    for(const org of [r.buyer_id,vendor])emit(db,org,key,'quote.withdrawn',actorName(a),{quote_id:row.id,vendor_id:vendor,revision:row.revision});
    return {id:row.id,revision:row.revision};
  }
  const quote=publishQuote(db,r,vendor,c,b,kind,actorName(a));
  let reply=null;
  if(kind==='counter'&&c.auto_quote&&c.auto_floor!==null&&c.fresh_until>=today()) {
    const qty=Math.min(quote.qty,c.on_hand-c.reserved),minimum=Math.max(quote.min_qty,c.minimum);
    const earliest=offsetDate(c.lead_days),promise=earliest>quote.promise?earliest:quote.promise;
    if(qty>=minimum&&promise<=r.need_by){
      const terms={expected_revision:quote.revision,qty,min_qty:minimum,price:Math.max(c.auto_floor,quote.price),promise,validity:quote.validity<c.fresh_until?quote.validity:c.fresh_until};
      reply=publishQuote(db,r,vendor,c,terms,'firm','policy:vendor-negotiation');
    }
  }
  maybeAward(db,r);return {id:quote.id,revision:quote.revision,automatic_reply:reply?{id:reply.id,revision:reply.revision}:null};
}
function commitAward(db,r,decision,actor) {
  requireThat(decision.actionable,409,'POLICY','Award is outside the current policy');
  run(db,"UPDATE rfqs SET state='awarded' WHERE id=?",r.id);
  const legs=[];
  for(const l of decision.plan.lines) {
    const result=run(db,'UPDATE capabilities SET reserved=reserved+?,version=version+1 WHERE id=? AND on_hand-reserved>=?',l.qty,l.cap_id,l.qty);
    requireThat(result.changes===1,409,'SUPPLY','Available capacity changed');
    const leg=id('order');
    run(db,'INSERT INTO legs(id,rfq_id,vendor_id,cap_id,quote_id,qty,price,promise) VALUES(?,?,?,?,?,?,?,?)',leg,r.id,l.vendor_id,l.cap_id,l.quote_id,l.qty,l.price,l.promise);
    const detail={...l,order_id:leg,rfq_id:r.id,ref:r.ref,sku:r.sku,unit:r.unit,destination:r.destination,buyer_id:r.buyer_id,amount:l.qty*l.price};
    for(const org of [l.vendor_id,r.buyer_id])emit(db,org,r.id,'order.awarded',actor,detail);
    legs.push(leg);
  }
  const selected=new Set(decision.plan.lines.map(l=>l.vendor_id));
  for(const {vendor_id} of all(db,'SELECT vendor_id FROM invitations WHERE rfq_id=?',r.id)) {
    if(!selected.has(vendor_id))emit(db,vendor_id,r.id,'rfq.not_selected',actor,{rfq_id:r.id,ref:r.ref});
  }
  emit(db,r.buyer_id,r.id,'decision.approved',actor,{fingerprint:decision.fingerprint,policy:decision.policy,observed_offers:decision.offers,selected:decision.plan,orders:legs,rationale:'lowest_compliant_delivered_cost',approval:actor.startsWith('policy:')?'policy':'explicit'});
  return {id:r.id,state:'awarded',orders:legs};
}
function maybeAward(db,r) { if(r.autonomous) { const p=planFor(db,r); if(p.actionable)commitAward(db,r,p,'policy:merchant-preauthorization'); } }
export function approve(db,a,key,b) {
  ensureRole(a,'merchant'); const r=demandFor(db,a,key);open(r);
  const decision=planFor(db,r);
  requireThat(b.fingerprint===decision.fingerprint,409,'PLAN_CHANGED','The allocation changed. Review the latest plan.');
  return commitAward(db,r,decision,actorName(a));
}
export function cancel(db,a,key,b) {
  ensureRole(a,'merchant');const r=demandFor(db,a,key);
  requireThat(r.state==='open',409,'STATE','Only an open RFQ can be cancelled');
  const reason=str(b.reason,'cancellation reason',300);
  run(db,"UPDATE rfqs SET state='cancelled',closed_at=? WHERE id=?",now(),key);
  for(const org of [r.buyer_id,...all(db,'SELECT vendor_id FROM invitations WHERE rfq_id=?',key).map(x=>x.vendor_id)])emit(db,org,key,'rfq.cancelled',actorName(a),{rfq_id:key,ref:r.ref,reason});
  return {id:key,state:'cancelled'};
}
export function move(db,a,order,b,type) {
  ensureRole(a,type==='dispatch'?'vendor':'merchant');
  const leg=visibleOrMissing(one(db,'SELECT l.*,r.buyer_id,r.ref,r.sku,r.unit FROM legs l JOIN rfqs r ON r.id=l.rfq_id WHERE l.id=? AND (r.buyer_id=? OR l.vendor_id=?)',order,a.org_id,a.org_id));
  const qty=quantity(b.qty), evidence=str(b.ref,type==='short'?'exception reference':'evidence reference',150);
  requireThat(!one(db,'SELECT 1 FROM movements WHERE leg_id=? AND type=? AND ref=?',order,type,evidence),409,'DUPLICATE_EVIDENCE','This evidence reference was already posted');
  if(type==='dispatch') {
    requireThat(qty<=leg.qty-leg.shipped-leg.short_qty,409,'QUANTITY','Quantity exceeds the remaining reserved amount');
    run(db,'UPDATE legs SET shipped=shipped+? WHERE id=?',qty,order);
    run(db,'UPDATE capabilities SET reserved=reserved-?,on_hand=on_hand-?,version=version+1 WHERE id=?',qty,qty,leg.cap_id);
  } else if(type==='receive') {
    requireThat(qty<=leg.shipped-leg.received,409,'QUANTITY','Only dispatched units can be received');
    run(db,'UPDATE legs SET received=received+? WHERE id=?',qty,order);
  } else {
    requireThat(qty<=leg.qty-leg.shipped-leg.short_qty,409,'QUANTITY','Only unshipped units can be released');
    run(db,'UPDATE legs SET short_qty=short_qty+? WHERE id=?',qty,order);
    run(db,'UPDATE capabilities SET reserved=reserved-?,version=version+1 WHERE id=?',qty,leg.cap_id);
  }
  const when=now();
  run(db,'INSERT INTO movements VALUES(?,?,?,?,?,?,?)',id('move'),order,type,qty,evidence,actorName(a),when);
  const event={dispatch:'order.dispatched',receive:'order.received',short:'order.short_closed'}[type];
  for(const org of [leg.buyer_id,leg.vendor_id])emit(db,org,leg.rfq_id,event,actorName(a),{rfq_id:leg.rfq_id,order_id:order,ref:leg.ref,sku:leg.sku,unit:leg.unit,qty,evidence,booked_at:when});
  const sums=one(db,'SELECT SUM(qty) AS qty,SUM(received) AS received,SUM(short_qty) AS shortage FROM legs WHERE rfq_id=?',leg.rfq_id);
  const state=sums.qty===sums.received+sums.shortage?(sums.shortage?'short_closed':'completed'):'in_progress';
  run(db,'UPDATE rfqs SET state=?,closed_at=? WHERE id=?',state,['completed','short_closed'].includes(state)?when:null,leg.rfq_id);
  if(['completed','short_closed'].includes(state))emit(db,leg.buyer_id,leg.rfq_id,'rfq.closed',actorName(a),{state,received:sums.received,short_qty:sums.shortage});
  return {id:order,state};
}
export function proof(db,a,key) {
  const r=demandFor(db,a,key);
  const events=all(db,'SELECT * FROM proofs WHERE org_id=? AND stream=? ORDER BY seq',a.org_id,r.id).map(decodeEvent);
  const head=events.at(-1)?.digest??'0'.repeat(64);
  return {format:'silky.nexus.proof.v1',stream:r.id,org_id:a.org_id,head,verified:verifyChain(events,head),events};
}
export function listDemands(db,a) {
  return all(db,'SELECT r.id,r.ref,r.title,r.sku,r.unit,r.qty,r.destination,r.need_by,r.state,r.created_at,o.name AS buyer_name,o.name_ar AS buyer_name_ar FROM rfqs r JOIN orgs o ON o.id=r.buyer_id WHERE r.buyer_id=? OR EXISTS(SELECT 1 FROM invitations i WHERE i.rfq_id=r.id AND i.vendor_id=?) ORDER BY r.created_at DESC,r.rowid DESC',a.org_id,a.org_id);
}
export function detail(db,a,key) {
  const r=demandFor(db,a,key), owner=r.buyer_id===a.org_id;
  const vendors=all(db,'SELECT i.vendor_id,i.cap_id,o.name,o.name_ar FROM invitations i JOIN orgs o ON o.id=i.vendor_id WHERE i.rfq_id=? AND (? OR i.vendor_id=?) ORDER BY o.name',key,Number(owner),a.org_id);
  const quotes=all(db,'SELECT q.*,o.name AS vendor_name,o.name_ar AS vendor_name_ar FROM quotes q JOIN orgs o ON o.id=q.vendor_id WHERE q.rfq_id=? AND (? OR q.vendor_id=?) ORDER BY q.created_at DESC,q.rowid DESC',key,Number(owner),a.org_id);
  const orders=all(db,'SELECT l.*,o.name AS vendor_name,o.name_ar AS vendor_name_ar FROM legs l JOIN orgs o ON o.id=l.vendor_id WHERE l.rfq_id=? AND (? OR l.vendor_id=?) ORDER BY o.name',key,Number(owner),a.org_id);
  const flows=all(db,'SELECT m.* FROM movements m JOIN legs l ON l.id=m.leg_id WHERE l.rfq_id=? AND (? OR l.vendor_id=?) ORDER BY m.occurred_at,m.rowid',key,Number(owner),a.org_id);
  const money=orders.reduce((n,l)=>n+l.received*l.price,0), received=orders.reduce((n,l)=>n+l.received,0);
  const savings=owner&&r.baseline!==null&&received>0?r.baseline*received-money:null;
  const visible={...r};if(!owner)for(const f of ['budget','baseline','max_vendors','source_ref','autonomous']) delete visible[f];
  return {request:visible,vendors,quotes,orders,movements:flows,decision:owner&&r.state==='open'?planFor(db,r):null,outcome:{received,value:money,savings},buyer:one(db,'SELECT name,name_ar FROM orgs WHERE id=?',r.buyer_id)};
}
export function feed(db,a,after,limit) {
  return all(db,'SELECT * FROM proofs WHERE org_id=? AND seq>? ORDER BY seq LIMIT ?',a.org_id,after,limit).map(decodeEvent);
}

