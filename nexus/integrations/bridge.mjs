import { createHmac } from 'node:crypto';
import { createInterface } from 'node:readline';
import { DatabaseSync } from 'node:sqlite';
import { mkdirSync } from 'node:fs';
import { resolve,dirname } from 'node:path';
import { pathToFileURL } from 'node:url';
import { NexusClient,endpoint } from './client.mjs';
const orderTypes=new Set(['order.awarded','order.dispatched','order.received','order.short_closed']);
export const signature=(secret,stamp,raw)=>createHmac('sha256',secret).update(stamp+'.'+raw).digest('hex');
export function bridgeStore(path) {
  if(path!==':memory:')mkdirSync(dirname(resolve(path)),{recursive:true,mode:0o700});
  const db=new DatabaseSync(path);
  db.exec('PRAGMA busy_timeout=5000; PRAGMA journal_mode=WAL; CREATE TABLE IF NOT EXISTS cursors (target TEXT PRIMARY KEY, position INTEGER NOT NULL)');return db;
}
export async function deliverOnce(client,db,{sink,signingSecret},orgId) {
  const target=endpoint(sink),stream=client.base+'|'+orgId+'|'+target;
  if(typeof signingSecret!=='string'||signingSecret.length<32)throw Error('Set a signing secret of at least 32 characters');
  let cursor=db.prepare('SELECT position FROM cursors WHERE target=?').get(stream)?.position??0;
  const page=await client.events(cursor);let delivered=0;
  for(const event of page.events){
    if(event.org_id!==orgId||event.seq<=cursor)throw Error('Unexpected audience or event order');
    if(orderTypes.has(event.type)){
      const raw=JSON.stringify(event),stamp=String(Math.floor(Date.now()/1000));
      const r=await fetch(target,{method:'POST',redirect:'error',signal:AbortSignal.timeout(10000),headers:{'Content-Type':'application/json','Idempotency-Key':orgId+':'+event.seq,'X-Nexus-Time':stamp,'X-Nexus-Signature':signature(signingSecret,stamp,raw)},body:raw});
      if(!r.ok)throw Error('Fulfillment receiver returned HTTP '+r.status);
      const ack=await r.json();
      if(ack.accepted!==true||ack.digest!==event.digest)throw Error('Receiver did not acknowledge this event digest');
      delivered++;
    }
    db.prepare('INSERT INTO cursors VALUES(?,?) ON CONFLICT(target) DO UPDATE SET position=MAX(position,excluded.position)').run(stream,event.seq);
    cursor=event.seq;
  }
  return {inspected:page.events.length,delivered,cursor};
}
async function main() {
  const client=new NexusClient(process.env.NEXUS_URL,process.env.NEXUS_KEY),mode=process.argv[2];
  if(mode==='import') {
    for await(const line of createInterface({input:process.stdin,crlfDelay:Infinity}))if(line.trim())console.log(JSON.stringify(await client.ingest(JSON.parse(line))));
    return;
  }
  if(!['once','watch'].includes(mode))throw Error('Use import, once or watch');
  const cfg={sink:process.env.NEXUS_EVENT_SINK,signingSecret:process.env.NEXUS_SINK_SECRET},org=(await client.whoami()).org_id;
  const store=bridgeStore(process.env.NEXUS_BRIDGE_DB??'var/bridge.sqlite');
  let stopped=false,delay=1000;const stop=()=>{stopped=true;};process.once('SIGTERM',stop);process.once('SIGINT',stop);
  try{
    do{
      try{const r=await deliverOnce(client,store,cfg,org);if(r.inspected||mode==='once')console.log(JSON.stringify(r));delay=r.inspected===100?0:2000;}
      catch(e){if(mode==='once')throw e;console.error(e.message);delay=Math.min(Math.max(2000,delay*2),60000);}
      if(mode==='watch'&&!stopped)await new Promise(r=>setTimeout(r,delay));
    }while(mode==='watch'&&!stopped);
  }finally{store.close();}
}
if(process.argv[1]&&import.meta.url===pathToFileURL(process.argv[1]).href)main().catch(e=>{console.error(e.message);process.exitCode=1;});

