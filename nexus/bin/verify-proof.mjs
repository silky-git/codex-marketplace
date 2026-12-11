import { readFileSync } from 'node:fs';
import { pathToFileURL } from 'node:url';
import { verifyChain } from '../src/core.mjs';
export function verifyProof(doc, expectedHead) {
  if(doc?.format!=='silky.nexus.proof.v1'||!Array.isArray(doc.events)||doc.events.length<1)return false;
  if(expectedHead && expectedHead!==doc.head)return false;
  if(!doc.events.every((e,i)=>e.org_id===doc.org_id&&e.stream===doc.stream&&Number.isSafeInteger(e.seq)&&(i===0||e.seq>doc.events[i-1].seq)))return false;
  return verifyChain(doc.events,doc.head);
}
if(process.argv[1] && import.meta.url===pathToFileURL(process.argv[1]).href) {
  try {const result=verifyProof(JSON.parse(readFileSync(process.argv[2],'utf8')),process.argv[3]);console.log(result?'Verified':'Verification failed');if(!result)process.exitCode=1;}
  catch { console.error('Usage: npm run verify-proof -- export.json [independently-saved-head]');process.exitCode=1; }
}

