import http from 'node:http';
import { DatabaseSync } from 'node:sqlite';
import { resolve,dirname } from 'node:path';
import { mkdirSync } from 'node:fs';
import { pathToFileURL } from 'node:url';
import { timingSafeEqual } from 'node:crypto';
import { signature } from './bridge.mjs';
import { sha,canonical } from '../src/core.mjs';

export function receiverStore(path) {
  if(path!==':memory:')mkdirSync(dirname(resolve(path)),{recursive:true,mode:0o700});
  const db=new DatabaseSync(path);
  db.exec('PRAGMA journal_mode=WAL; PRAGMA foreign_keys=ON; PRAGMA busy_timeout=5000; CREATE TABLE IF NOT EXISTS inbox(org TEXT,seq INTEGER,digest TEXT NOT NULL,PRIMARY KEY(org,seq)); CREATE TABLE IF NOT EXISTS orders(id TEXT PRIMARY KEY,rfq_id TEXT NOT NULL,sku TEXT NOT NULL,unit TEXT NOT NULL,qty INTEGER NOT NULL,price INTEGER NOT NULL,shipped INTEGER NOT NULL DEFAULT 0,received INTEGER NOT NULL DEFAULT 0,released INTEGER NOT NULL DEFAULT 0); CREATE TABLE IF NOT EXISTS movements(org TEXT,seq INTEGER,order_id TEXT NOT NULL REFERENCES orders,evidence TEXT NOT NULL,qty INTEGER NOT NULL,kind TEXT NOT NULL,PRIMARY KEY(org,seq))');
  return db;
}
export function applyEnvelope(db,event,org) {
  const {seq,digest,...entry}=event,p=entry.payload;
  if(entry.org_id!==org||!Number.isSafeInteger(seq)||seq<1||sha(canonical(entry))!==digest)throw Error('Invalid delivery envelope');
  db.exec('BEGIN IMMEDIATE');
  try{
    const old=db.prepare('SELECT digest FROM inbox WHERE org=? AND seq=?').get(org,seq);
    if(old&&old.digest!==digest)throw Error('Event identity conflict');
    if(!old) {
      if(!Number.isSafeInteger(p.qty)||p.qty<1)throw Error('Invalid quantity');
      if(entry.type==='order.awarded')db.prepare('INSERT INTO orders(id,rfq_id,sku,unit,qty,price) VALUES(?,?,?,?,?,?)').run(p.order_id,p.rfq_id,p.sku,p.unit,p.qty,p.price);
      else {
        const l=db.prepare('SELECT * FROM orders WHERE id=?').get(p.order_id);
        if(!l)throw Error('Order dependency is missing');
        const remaining=l.qty-l.shipped-l.released;
        if(entry.type==='order.dispatched'&&p.qty<=remaining)db.prepare('UPDATE orders SET shipped=shipped+? WHERE id=?').run(p.qty,l.id);
        else if(entry.type==='order.received'&&p.qty<=l.shipped-l.received)db.prepare('UPDATE orders SET received=received+? WHERE id=?').run(p.qty,l.id);
        else if(entry.type==='order.short_closed'&&p.qty<=remaining)db.prepare('UPDATE orders SET released=released+? WHERE id=?').run(p.qty,l.id);
        else throw Error('Unknown movement or inconsistent quantity');
        db.prepare('INSERT INTO movements VALUES(?,?,?,?,?,?)').run(org,seq,l.id,p.evidence,p.qty,entry.type);
      }
      db.prepare('INSERT INTO inbox VALUES(?,?,?)').run(org,seq,digest);
    }
    db.exec('COMMIT');return {accepted:true,digest};
  }catch(e){db.exec('ROLLBACK');throw e;}
}
export function receiverServer(db,org,secret) {
  if(!org||!secret||secret.length<32)throw Error('Set the expected organization ID and a 32-character signing secret');
  return http.createServer(async(req,res)=>{
    let status=200,output;
    try{
      if(req.method!=='POST'||req.url!=='/events'){res.writeHead(404);return res.end();}
      const chunks=[];let size=0;
      for await(const b of req){size+=b.length;if(size>65536)throw Error('Body too large');chunks.push(b);}
      const raw=Buffer.concat(chunks).toString('utf8'),stamp=req.headers['x-nexus-time']??'',mac=req.headers['x-nexus-signature']??'';
      if(!/^\d{10}$/.test(stamp)||Math.abs(Date.now()/1000-Number(stamp))>300||!/^[a-f0-9]{64}$/.test(mac)||!timingSafeEqual(Buffer.from(signature(secret,stamp,raw)),Buffer.from(mac))){res.writeHead(401);return res.end();}
      output=applyEnvelope(db,JSON.parse(raw),org);
    }catch{status=409;output={accepted:false};}
    res.writeHead(status,{'Content-Type':'application/json'});res.end(JSON.stringify(output));
  });
}
if(process.argv[1]&&import.meta.url===pathToFileURL(process.argv[1]).href){
  const db=receiverStore(process.env.NEXUS_RECEIVER_DB??'var/receiver.sqlite');
  const server=receiverServer(db,process.env.NEXUS_RECEIVER_ORG,process.env.NEXUS_SINK_SECRET);
  server.listen(Number(process.env.RECEIVER_PORT??8091),'127.0.0.1',()=>console.log('Fulfillment receiver is listening on loopback'));
}

