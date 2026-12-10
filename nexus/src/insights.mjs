import { all,one,integer,decodeEvent,today,offsetDate,str,requireThat } from './core.mjs';
import { listCaps,listDemands } from './exchange.mjs';

export function overview(db,a) {
  const caps=listCaps(db,a);
  const requests=listDemands(db,a);
  const condition=a.role==='merchant'?'r.buyer_id=?':'l.vendor_id=?';
  const outcomes=one(db,'SELECT COALESCE(SUM(l.received*l.price),0) AS received_value,SUM(CASE WHEN r.baseline IS NOT NULL AND l.received>0 THEN (r.baseline-l.price)*l.received END) AS savings,COALESCE(SUM(l.received),0) AS units_received FROM legs l JOIN rfqs r ON r.id=l.rfq_id WHERE '+condition,a.org_id);
  if(a.role==='vendor')delete outcomes.savings;
  const delivery=one(db,"SELECT COALESCE(SUM(m.qty),0) AS observed,COALESCE(SUM(CASE WHEN substr(m.occurred_at,1,10)<=l.promise THEN m.qty ELSE 0 END),0) AS on_time FROM movements m JOIN legs l ON l.id=m.leg_id JOIN rfqs r ON r.id=l.rfq_id WHERE m.type='receive' AND "+condition,a.org_id);
  const lanes=all(db,'SELECT o.name AS vendor,o.name_ar AS vendor_ar,c.city AS origin,r.destination,COUNT(DISTINCT r.id) AS exchanges,SUM(l.qty*l.price) AS awarded_value,SUM(l.received*l.price) AS received_value FROM legs l JOIN rfqs r ON r.id=l.rfq_id JOIN orgs o ON o.id=l.vendor_id JOIN capabilities c ON c.id=l.cap_id WHERE '+condition+' GROUP BY l.vendor_id,c.city,r.destination ORDER BY awarded_value DESC LIMIT 8',a.org_id);
  const signals=all(db,'SELECT seq,stream,type,at,payload FROM proofs WHERE org_id=? ORDER BY seq DESC LIMIT 8',a.org_id).map(e=>({...e,payload:JSON.parse(e.payload)}));
  const vendors=new Set(caps.filter(c=>c.fresh&&c.available>0).map(c=>c.vendor_id)).size;
  const exposures=requests.filter(r=>['awarded','in_progress'].includes(r.state));
  const due=exposures.filter(r=>r.need_by<=offsetDate(2)).length;
  const freshCaps=caps.filter(c=>a.role==='merchant'||c.owned);
  return {role:a.role,requests:requests.slice(0,8),lanes,signals,outcomes,delivery,
    counts:{open:requests.filter(r=>r.state==='open').length,fulfilling:exposures.length,vendors,capabilities:freshCaps.length,due,stale:freshCaps.filter(c=>!c.fresh).length}};
}
function latinDigits(text) {
  return text.replace(/[٠-٩]/g,c=>String(c.charCodeAt(0)-1632)).replace(/[۰-۹]/g,c=>String(c.charCodeAt(0)-1776)).replace(/[٬,](?=[0-9]{3}\b)/g,'').replace(/٫/g,'.');
}
const cities=[['Riyadh','الرياض'],['Jeddah','جدة'],['Dammam','الدمام'],['Khobar','الخبر'],['Abha','أبها'],['Medina','المدينة'],['Makkah','مكة'],['Jubail','الجبيل']];
export async function draftIntent(db,a,input,config) {
  const text=str(input,'request text',1600), normalized=latinDigits(text);
  const caps=listCaps(db,a).filter(c=>c.fresh && c.available>0);
  const matches=[...new Map(caps.map(c=>[c.sku+'|'+c.unit,c])).values()];
  const lower=normalized.toLowerCase();
  const match=matches.find(c=>lower.includes(c.sku.toLowerCase())||lower.includes(c.label.toLowerCase())||(c.label_ar&&lower.includes(c.label_ar)));
  const unitMatch=normalized.match(/(?:^|\s)(\d{1,7})\s*(?:units?|pieces?|crates?|boxes|kg|hours?|ea\b|وحدة|قطعة|صندوق|كجم|كيلو|ساعة)/i)??normalized.match(/(?:qty|quantity|كمية|عدد)\s*[:=]?\s*(\d{1,7})/i);
  const budget=normalized.match(/(?:budget|limit|at most|ميزانية|ميزانية قدرها|بميزانية|بحد أقصى)\s*(?:of|is|قدرها)?\s*(?:SAR|ر\.س)?\s*([0-9]+(?:\.[0-9]{1,2})?)/i);
  const dateMatch=normalized.match(/\b(20\d\d-\d\d-\d\d)\b/);
  const relative=normalized.match(/(?:in|within|خلال)\s*(\d{1,3})\s*(?:days?|أيام|ايام|يوم)/i);
  const place=cities.find(pair=>pair.some(s=>lower.includes(s.toLowerCase())));
  const result={sku:match?.sku??null,unit:match?.unit??null,qty:unitMatch?Number(unitMatch[1]):null,destination:place?.[0]??null,need_by:dateMatch?.[1]??(relative?offsetDate(Number(relative[1])):null),budget:budget?Math.round(Number(budget[1])*100):null};
  let engine='local', warning=null;
  if(config.modelUrl&&config.modelName) {
    try {
      const response=await fetch(config.modelUrl.replace(/\/$/,'')+'/chat/completions',{method:'POST',redirect:'error',signal:AbortSignal.timeout(8000),headers:{'Content-Type':'application/json',...(config.modelKey?{Authorization:'Bearer '+config.modelKey}:{})},body:JSON.stringify({model:config.modelName,temperature:0,max_tokens:300,messages:[{role:'system',content:'Extract RFQ fields explicitly present in the user text only. Return a single JSON object with sku, unit, qty, destination, need_by (YYYY-MM-DD), budget (integer SAR halalas). Set unknown fields to null. Today is '+today()+'. Use only these known SKU / units: '+JSON.stringify(matches.slice(0,100).map(c=>[c.sku,c.unit]))},{role:'user',content:text}]})});
      if(!response.ok)throw Error('inference unavailable');
      const output=await response.json(), body=JSON.parse(output.choices[0].message.content.replace(/^.*?\{|\}[^}]*$/gs,m=>m.includes('{')?'{':'}'));
      const modelCap=matches.find(c=>c.sku===body.sku&&c.unit===body.unit);
      if(!result.sku&&modelCap){result.sku=modelCap.sku;result.unit=modelCap.unit;}
      if(!result.qty&&Number.isSafeInteger(body.qty)&&body.qty>0&&body.qty<=1000000)result.qty=body.qty;
      if(!result.budget&&Number.isSafeInteger(body.budget)&&body.budget>0&&body.budget<=100000000000000)result.budget=body.budget;
      if(!result.destination&&typeof body.destination==='string'&&body.destination.trim().length<=120)result.destination=body.destination.trim();
      if(!result.need_by&&typeof body.need_by==='string'&&/^\d{4}-\d\d-\d\d$/.test(body.need_by))result.need_by=body.need_by;
      engine='vllm';
    } catch {warning='model_unavailable';}
  }
  if(result.need_by && (!Number.isFinite(Date.parse(result.need_by))||new Date(result.need_by).toISOString().slice(0,10)!==result.need_by||result.need_by<today()))result.need_by=null;
  if(result.qty!==null&&(result.qty<1||result.qty>1000000))result.qty=null;
  if(result.budget!==null&&(!Number.isSafeInteger(result.budget)||result.budget<1||result.budget>100000000000000))result.budget=null;
  return {draft:result,engine,warning,missing:Object.keys(result).filter(k=>result[k]===null)};
}

