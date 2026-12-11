import { resolve } from 'node:path';
export function config(env=process.env) {
  const production=env.NODE_ENV==='production',host=env.NEXUS_HOST??'127.0.0.1',port=Number(env.PORT??8080);
  const origin=env.NEXUS_ORIGIN??('http://127.0.0.1:'+port);
  const url=new URL(origin);
  if(url.origin!==origin||!['http:','https:'].includes(url.protocol))throw Error('NEXUS_ORIGIN must be a canonical HTTP(S) origin');
  if(production && url.protocol!=='https:')throw Error('Production requires an HTTPS NEXUS_ORIGIN');
  const demo=env.NEXUS_DEMO==='1';
  if(demo && (production||!['127.0.0.1','::1','localhost'].includes(host)))throw Error('Sample role access is restricted to a loopback walkthrough');
  if(demo && !env.NEXUS_DEMO_RUN)throw Error('Start the isolated walkthrough with npm run demo');
  const launchOrigins=(env.NEXUS_LAUNCH_ORIGINS??'').split(',').filter(Boolean).map(x=>{const o=new URL(x.trim());if(o.origin!==x.trim()||o.protocol!=='https:')throw Error('Launch origins must be canonical HTTPS origins');return o.origin;});
  return {production,launchOrigins,secure:url.protocol==='https:',origin,host,port,demo,db:resolve(env.NEXUS_DB??'var/nexus.sqlite'),modelUrl:env.VLLM_BASE_URL,modelName:env.VLLM_MODEL,modelKey:env.VLLM_API_KEY};
}

