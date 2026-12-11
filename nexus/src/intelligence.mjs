import { all,one,today,offsetDate } from './core.mjs';
import { listCaps } from './exchange.mjs';

export function listOrders(db,a) {
  return all(db,'SELECT l.*,r.ref,r.title,r.sku,r.unit,r.destination,r.need_by,r.state,o.name AS vendor_name,o.name_ar AS vendor_name_ar,b.name AS buyer_name,b.name_ar AS buyer_name_ar FROM legs l JOIN rfqs r ON r.id=l.rfq_id JOIN orgs o ON o.id=l.vendor_id JOIN orgs b ON b.id=r.buyer_id WHERE r.buyer_id=? OR l.vendor_id=? ORDER BY r.created_at DESC,r.ref,o.name',a.org_id,a.org_id);
}
// A separate unit series is essential: kilograms cannot be added to crates.
export function intelligence(db,a) {
  const owner=a.role==='merchant'?'r.buyer_id=?':'l.vendor_id=?';
  const caps=listCaps(db,a).filter(c=>a.role==='merchant'||c.owned);
  const rows=all(db,"SELECT r.sku,r.unit,substr(m.occurred_at,1,10) AS day,SUM(m.qty) AS qty FROM movements m JOIN legs l ON l.id=m.leg_id JOIN rfqs r ON r.id=l.rfq_id WHERE "+owner+" AND m.type='receive' AND substr(m.occurred_at,1,10)>=? GROUP BY r.sku,r.unit,day",a.org_id,offsetDate(-27));
  const keys=[...new Set([...caps,...rows].map(x=>x.sku+'|'+x.unit))];
  const forecast=keys.map(key=>{
    const [sku,unit]=key.split('|'),signals=caps.filter(c=>c.sku===sku&&c.unit===unit),series=rows.filter(r=>r.sku===sku&&r.unit===unit);
    const observed=series.reduce((sum,s)=>sum+s.qty,0),eligible=series.length>=3;
    const available=signals.filter(c=>c.fresh).reduce((sum,c)=>sum+c.available,0);
    return {sku,unit,label:signals[0]?.label??sku,label_ar:signals[0]?.label_ar??'',available,observed,observation_days:series.length,forecast_7d:eligible?Math.round(observed/4):null,coverage_days:eligible&&observed>0?Math.round(available/(observed/28)):null};
  });
  const reliability=all(db,"SELECT o.name,o.name_ar,COUNT(DISTINCT l.id) AS orders,SUM(m.qty) AS received,SUM(CASE WHEN substr(m.occurred_at,1,10)<=l.promise THEN m.qty ELSE 0 END) AS on_time,r.unit FROM movements m JOIN legs l ON l.id=m.leg_id JOIN rfqs r ON r.id=l.rfq_id JOIN orgs o ON o.id=l.vendor_id WHERE "+owner+" AND m.type='receive' GROUP BY o.id,r.unit ORDER BY orders DESC,o.name",a.org_id);
  return {as_of:today(),window_days:28,forecast,reliability};
}

