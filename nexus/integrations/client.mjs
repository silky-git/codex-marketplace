export function endpoint(value) {
  const url=new URL(value);
  if(url.username||url.password||url.hash||url.search||!(url.protocol==='https:'||(url.protocol==='http:'&&['127.0.0.1','localhost','[::1]'].includes(url.hostname))))throw Error('Use HTTPS or a loopback HTTP endpoint without embedded credentials');
  return url.href.replace(/\/$/,'');
}
export class NexusClient {
  constructor(base,key){this.base=endpoint(base);if(!key)throw Error('A scoped Nexus key is required');this.key=key;}
  async request(path,body,key) {
    if(!path.startsWith('/')||path.startsWith('//'))throw Error('Expected a relative Nexus API route');
    const res=await fetch(this.base+'/api/v1'+path,{method:body===undefined?'GET':'POST',redirect:'error',signal:AbortSignal.timeout(12000),headers:{Authorization:'Bearer '+this.key,...(body===undefined?{}:{'Content-Type':'application/json'}),...(key?{'Idempotency-Key':key}:{})},...(body===undefined?{}:{body:JSON.stringify(body)})});
    const json=await res.json();
    if(!res.ok){const e=new Error('Nexus '+res.status+' '+(json.error?.code??'ERROR')+' '+(json.error?.message??''));e.status=res.status;throw e;}return json;
  }
  whoami(){return this.request('/me');}
  events(cursor=0){return this.request('/events?after='+Number(cursor)+'&limit=100');}
  launch(email){return this.request('/launch-tickets',{email});}
  ingest(message) {
    if(!message||typeof message.id!=='string'||message.id.length<8||message.id.length>128)throw Error('Set a stable source event ID of 8 to 128 characters');
    const paths={'capability.snapshot':'/capabilities','rfq.opened':'/rfqs'};
    let path=Object.hasOwn(paths,message.type)?paths[message.type]:null;
    const rfqActions={'quote.firm':'quote','quote.counter':'counter','quote.withdrawn':'withdraw','decision.approve':'award','rfq.cancel':'cancel'};
    const moves={'order.dispatch':'dispatch','order.receive':'receive','order.short':'short'};
    if(Object.hasOwn(rfqActions,message.type)&&/^rfq_[a-f0-9]{32}$/.test(message.target))path='/rfqs/'+message.target+'/'+rfqActions[message.type];
    if(Object.hasOwn(moves,message.type)&&/^order_[a-f0-9]{32}$/.test(message.target))path='/orders/'+message.target+'/'+moves[message.type];
    if(typeof path!=='string'||!path.startsWith('/')||!message.data||Array.isArray(message.data))throw Error('Unknown source event or target');
    if(message.type==='capability.snapshot'&&!Number.isSafeInteger(message.data.source_revision))throw Error('A stock snapshot requires an increasing source_revision');
    return this.request(path,message.data,message.id);
  }
}

