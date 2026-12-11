import { all, canonical, sha, today } from './core.mjs';

export const policyVersion = 'nexus-allocation/1.0';
export function eligibleOffers(db, r) {
  const rows = all(db,
    'SELECT q.*,c.on_hand-c.reserved AS available,c.fresh_until,o.name AS vendor_name FROM quotes q JOIN capabilities c ON c.id=q.cap_id JOIN orgs o ON o.id=q.vendor_id WHERE q.rfq_id=? AND q.revision=(SELECT MAX(x.revision) FROM quotes x WHERE x.rfq_id=q.rfq_id AND x.vendor_id=q.vendor_id) ORDER BY q.price,q.promise,q.vendor_id',r.id);
  return rows.map(q => {
    const capacity=Math.min(q.qty,q.available,r.qty);
    let reason=null;
    if(q.kind!=='firm') reason=q.kind==='withdrawn'?'withdrawn':'awaiting_vendor';
    else if(q.validity<today()) reason='quote_expired';
    else if(q.fresh_until<today()) reason='stale_capacity';
    else if(q.promise<today()||q.promise>r.need_by) reason='outside_window';
    else if(capacity<q.min_qty) reason='below_minimum';
    return {quote_id:q.id, vendor_id:q.vendor_id,vendor_name:q.vendor_name,cap_id:q.cap_id,price:q.price,minimum:q.min_qty,capacity,promise:q.promise,validity:q.validity,reason};
  });
}
// For a fixed vendor subset every minimum must be filled. Remaining units go
// to the cheapest available offer. Enumerating all admitted subsets gives an
// exact solution for all-in linear unit prices, indivisible whole units and MOQs.
export function allocate(offers, demand, maximum) {
  let best=null;
  const eligible=offers.filter(o=>!o.reason).sort((a,b)=>a.price-b.price||a.promise.localeCompare(b.promise)||a.vendor_id.localeCompare(b.vendor_id));
  function evaluate(picked) {
    const minimum=picked.reduce((n,o)=>n+o.minimum,0);
    const capacity=picked.reduce((n,o)=>n+o.capacity,0);
    if(minimum>demand||capacity<demand) return;
    let remaining=demand-minimum;
    const lines=picked.map(o=>{
      const extra=Math.min(remaining,o.capacity-o.minimum); remaining-=extra;
      return {vendor_id:o.vendor_id,vendor_name:o.vendor_name,cap_id:o.cap_id,quote_id:o.quote_id,qty:o.minimum+extra,price:o.price,promise:o.promise};
    });
    const total=lines.reduce((n,q)=>n+q.qty*q.price,0);
    const finish=lines.reduce((s,q)=>q.promise>s?q.promise:s,'');
    const tie=lines.map(l=>l.vendor_id).sort().join(',');
    if(!best||total<best.total||(total===best.total&&(lines.length<best.lines.length||(lines.length===best.lines.length&&(finish<best.finish||(finish===best.finish&&tie<best.tie)))))) best={total,finish,lines,tie};
  }
  function visit(start,picked) {
    if(picked.length) evaluate(picked);
    if(picked.length===maximum) return;
    for(let i=start;i<eligible.length;i++) visit(i+1,[...picked,eligible[i]]);
  }
  visit(0,[]);
  if(!best) return null;
  const {tie,...plan}=best;return plan;
}
export function planFor(db,r) {
  const offers=eligibleOffers(db,r);
  const plan=allocate(offers,r.qty,r.max_vendors);
  const policy={version:policyVersion,budget:r.budget,max_vendors:r.max_vendors,need_by:r.need_by,qty:r.qty,sku:r.sku,unit:r.unit};
  let reason=plan?(plan.total>r.budget?'over_budget':null):'insufficient_offers';
  if(r.need_by<today()) reason='request_expired';
  if(r.state!=='open') reason='request_closed';
  const fingerprint=sha(canonical({rfq:r.id,policy,plan}));
  return {policy,offers,plan,reason,actionable:reason===null,fingerprint};
}

