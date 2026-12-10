import test from 'node:test';
import assert from 'node:assert/strict';
import { once } from 'node:events';
import { canonical, sha } from '../src/core.mjs';
import { bridgeStore, deliverOnce, signature } from '../integrations/bridge.mjs';
import { applyEnvelope, receiverServer, receiverStore } from '../integrations/receiver.mjs';

const org = 'organization-a';
const secret = 'integration-test-only-signed-events';
function entry(seq, type, payload) {
  const record = { org_id:org, type, stream:'RFQ-1', at:'2026-01-01T09:00:00Z', payload };
  return { seq, ...record, digest:sha(canonical(record)) };
}
const award = entry(1,'order.awarded',{order_id:'PO-1',rfq_id:'RFQ-1',sku:'crate',unit:'unit',qty:10,price:400});
const dispatch = entry(2,'order.dispatched',{order_id:'PO-1',qty:6,evidence:'dispatch-1'});
const receipt = entry(3,'order.received',{order_id:'PO-1',qty:5,evidence:'receipt-1'});
const short = entry(4,'order.short_closed',{order_id:'PO-1',qty:4,evidence:'closure-1'});

test('signed fulfillment transfer retries acknowledgements without duplicating an order or receipt', async t => {
  const store = receiverStore(':memory:');
  const offsets = bridgeStore(':memory:');
  const listener = receiverServer(store,org,secret);
  listener.listen(0,'127.0.0.1'); await once(listener,'listening');
  t.after(async()=>{ await new Promise(resolve=>listener.close(resolve)); offsets.close(); store.close(); });
  const url = 'http://127.0.0.1:'+listener.address().port+'/events';
  const config = { sink:url, signingSecret:secret };
  const api = {base:'https://nexus.example.test', events:async after=>({events:[award,dispatch,receipt,short].filter(e=>e.seq>after)})};
  await assert.rejects(deliverOnce(api,offsets,{...config,signingSecret:'another-secret-for-this-negative-case'},org),/401/);
  assert.equal(offsets.prepare('SELECT COUNT(*) AS n FROM cursors').get().n,0);
  applyEnvelope(store, award, org); // Simulate a successful commit followed by a lost acknowledgement.
  assert.equal((await deliverOnce(api,offsets,config,org)).delivered,4);
  assert.deepEqual({...store.prepare('SELECT qty,shipped,received,released FROM orders').get()},{qty:10,shipped:6,received:5,released:4});
  assert.equal((await deliverOnce(api,offsets,config,org)).delivered,0);
});

test('receiver rejects stale signatures, different organizations and inconsistent movements',async t=>{
  const store = receiverStore(':memory:');
  const listener = receiverServer(store,org,secret);
  listener.listen(0,'127.0.0.1'); await once(listener,'listening');
  t.after(async()=>{ await new Promise(resolve=>listener.close(resolve));store.close(); });
  const raw = JSON.stringify(award); const stamp = '1000000000';
  const response = await fetch('http://127.0.0.1:'+listener.address().port+'/events',{method:'POST',body:raw,headers:{'X-Nexus-Time':stamp,'X-Nexus-Signature':signature(secret,stamp,raw)}});
  assert.equal(response.status,401);
  assert.throws(()=>applyEnvelope(store,award,'different-organization'));
  applyEnvelope(store,award,org);
  assert.throws(()=>applyEnvelope(store,receipt,org));
  assert.equal(store.prepare('SELECT COUNT(*) AS n FROM inbox').get().n,1);
});
