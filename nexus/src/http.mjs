import http from 'node:http';
import { createReadStream,existsSync,statSync,readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { resolve,extname,sep } from 'node:path';
import { id,now,one,all,run,str,integer,requireThat,DomainError,transaction,actorFor,actorName,passwordHash,passwordMatches,token,sha,canonical,ensureRole } from './core.mjs';
import { listCaps,publish,listDemands,openDemand,detail,negotiate,approve,cancel,move,proof,feed } from './exchange.mjs';
import { listOrders,intelligence } from './intelligence.mjs';
import { overview,draftIntent } from './insights.mjs';

const publicRoot=fileURLToPath(new URL('../public',import.meta.url));
const mime={'.html':'text/html; charset=utf-8','.css':'text/css; charset=utf-8','.js':'text/javascript; charset=utf-8','.mjs':'text/javascript; charset=utf-8','.json':'application/json','.png':'image/png','.ttf':'font/ttf','.txt':'text/plain; charset=utf-8'};
const dummyHash=passwordHash('nexus-absent-user-sentinel');
export function createServer(db,cfg) {
  const cookieName=cfg.secure?'__Host-nexus':'nexus_session';
  const setCookie=(res,raw,seconds=28800)=>res.setHeader('Set-Cookie',cookieName+'='+raw+'; Path=/; HttpOnly; SameSite=Lax; Max-Age='+seconds+(cfg.secure?'; Secure':''));
  const session=(res,org,uid)=>setCookie(res,token(db,'session',org,uid,28800));
  function json(res,body,status=200) {
    res.writeHead(status,{'Content-Type':'application/json; charset=utf-8','Cache-Control':'no-store'});res.end(JSON.stringify(body));
  }
  async function readBody(req,form=false) {
    const type=String(req.headers['content-type']??'').split(';')[0].toLowerCase();
    requireThat(type===(form?'application/x-www-form-urlencoded':'application/json'),415,'CONTENT_TYPE','Unsupported request format');
    let size=0;const chunks=[];
    for await(const bytes of req) {size+=bytes.length;requireThat(size<=65536,413,'SIZE','Request body is too large');chunks.push(bytes);}
    const raw=Buffer.concat(chunks).toString('utf8');
    try{
      const b=form?Object.fromEntries(new URLSearchParams(raw)):JSON.parse(raw);
      requireThat(b&&typeof b==='object'&&!Array.isArray(b),422,'INPUT','Send a JSON object');return b;
    }catch(e){if(e instanceof DomainError)throw e;throw new DomainError(400,'JSON','Malformed request body');}
  }
  function rate(key,max,millis) {
    const limit=one(db,'SELECT * FROM login_limits WHERE key=?',key),current=Date.now();
    requireThat(!limit||limit.expires<=current||limit.attempts<max,429,'RATE','Too many attempts. Try again later.');
    if(!limit||limit.expires<=current)run(db,'INSERT INTO login_limits VALUES(?,1,?) ON CONFLICT(key) DO UPDATE SET attempts=1,expires=excluded.expires',key,current+millis);
    else run(db,'UPDATE login_limits SET attempts=attempts+1 WHERE key=?',key);
  }
  function authorize(a,scope) {
    requireThat(a,401,'AUTH','Sign in to the network');
    if(a.kind==='api')requireThat(a.scopes.split(',').includes(scope),403,'SCOPE','Service key scope is insufficient');
  }
  function mutation(a,req,path,b,fn) {
    const key=req.headers['idempotency-key'];
    if(a.kind==='api'||key!==undefined)str(key,'Idempotency-Key',128,8);
    return transaction(db,()=>{
      const owner=a.org_id+'/'+(a.kind==='api'?'integration':actorName(a)),fp=sha(canonical({path,b}));
      if(key){const old=one(db,'SELECT * FROM replays WHERE owner=? AND key=?',owner,key);if(old){requireThat(old.fingerprint===fp,409,'IDEMPOTENCY','Idempotency key was used for another request');return JSON.parse(old.response);}}
      const out=fn();
      if(key)run(db,'INSERT INTO replays VALUES(?,?,?,?)',owner,key,fp,JSON.stringify(out));
      return out;
    });
  }
  async function handle(req,res) {
    res.setHeader('X-Content-Type-Options','nosniff');res.setHeader('Referrer-Policy','no-referrer');
    res.setHeader('Content-Security-Policy',"default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; object-src 'none'; frame-ancestors 'none'; form-action 'self'; base-uri 'none'");
    res.setHeader('X-Frame-Options','DENY');
    if(cfg.secure)res.setHeader('Strict-Transport-Security','max-age=31536000');
    const {pathname:path,searchParams}=new URL(req.url,'http://nexus.internal');
    const method=req.method,get=method==='GET';
    if(get&&path==='/health/live')return json(res,{status:'up'});
    if(get&&path==='/health/ready'){one(db,'SELECT 1 FROM orgs LIMIT 1');return json(res,{status:'ready',schema:1});}
    if(get&&path==='/api/v1/config')return json(res,{demo:Boolean(cfg.demo),model:Boolean(cfg.modelUrl&&cfg.modelName),version:'1.0.0'});
    if(!path.startsWith('/api/')&&path!=='/session/launch') {
      requireThat(get||method==='HEAD',405,'METHOD','Method unavailable');
      const file=resolve(publicRoot,'.'+(path==='/'?'/index.html':decodeURIComponent(path)));
      requireThat(file.startsWith(publicRoot+sep)&&existsSync(file)&&statSync(file).isFile()&&mime[extname(file)],404,'NOT_FOUND','File unavailable');
      res.writeHead(200,{'Content-Type':mime[extname(file)],'Content-Length':statSync(file).size,'Cache-Control':file.includes('/assets/')||file.includes('/vendor/')?'public, max-age=86400':'no-cache'});
      if(method==='HEAD')return res.end();
      const stream=createReadStream(file);stream.on('error',()=>res.destroy());stream.pipe(res);return;
    }
    const cookie=(req.headers.cookie??'').split(';').map(s=>s.trim()).find(s=>s.startsWith(cookieName+'='))?.slice(cookieName.length+1);
    const bearer=req.headers.authorization?.match(/^Bearer ([A-Za-z0-9_-]+)$/)?.[1];
    const a=bearer?actorFor(db,bearer,'api'):actorFor(db,cookie,'session');
    if(path==='/session/launch'&&method==='POST') {
      requireThat([cfg.origin,...(cfg.launchOrigins??[])].includes(req.headers.origin),403,'ORIGIN','Untrusted marketplace launch origin');
      const b=await readBody(req,true);
      transaction(db,()=>{const ticket=actorFor(db,b.ticket,'launch');requireThat(ticket,401,'TICKET','Launch ticket expired or already consumed');run(db,'DELETE FROM credentials WHERE digest=?',ticket.digest);session(res,ticket.org_id,ticket.user_id);});
      res.writeHead(303,{Location:'/','Cache-Control':'no-store'});return res.end();
    }
    if(!get) {
      requireThat(method==='POST',405,'METHOD','Method unavailable');
      if(req.headers.origin)requireThat(req.headers.origin===cfg.origin,403,'ORIGIN','Origin is unavailable for this deployment');
      if(!bearer)requireThat(req.headers['x-nexus-request']==='1',403,'ORIGIN','Missing same-origin request marker');
    }
    const b=get?{}:await readBody(req);
    if(!get&&path==='/api/v1/session/demo') {
      requireThat(cfg.demo,404,'NOT_FOUND','Local walkthrough is disabled');
      const tag={merchant:'madar',vendor:'najd',alternate:'gulf',manufacturer:'hijaz'}[b.profile];
      const user=one(db,'SELECT u.* FROM users u JOIN orgs o ON o.id=u.org_id WHERE o.external_ref=?',tag??'');
      requireThat(user,422,'PROFILE','Choose a sample role');session(res,user.org_id,user.id);return json(res,{ok:true});
    }
    if(!get&&path==='/api/v1/session/login') {
      const email=str(b.email,'email',180).toLowerCase(),pw=str(b.password,'password',256);
      rate('email:'+sha(email),12,900000);
      const user=one(db,'SELECT * FROM users WHERE email=? AND active=1',email);
      const valid=passwordMatches(pw,user?.password_hash??dummyHash);
      requireThat(user?.password_hash && valid,401,'LOGIN','The sign-in details are invalid');
      run(db,'DELETE FROM login_limits WHERE key=?','email:'+sha(email));session(res,user.org_id,user.id);return json(res,{ok:true});
    }
    if(!get&&path==='/api/v1/session/activate') {
      const pw=str(b.password,'password',128,12);
      return json(res,transaction(db,()=>{const invited=actorFor(db,b.code,'invite');requireThat(invited,401,'INVITE','Invitation expired or was already used');
        run(db,'UPDATE users SET password_hash=? WHERE id=?',passwordHash(pw),invited.user_id);
        run(db,"DELETE FROM credentials WHERE user_id=? AND kind IN ('invite','session','launch')",invited.user_id);session(res,invited.org_id,invited.user_id);return {ok:true};}));
    }
    if(!get&&path==='/api/v1/session/logout'){if(cookie)run(db,"DELETE FROM credentials WHERE digest=? AND kind='session'",sha(cookie));setCookie(res,'',0);return json(res,{ok:true});}
    requireThat(a,401,'AUTH','Sign in to the network');
    const p=path.replace(/^\/api\/v1/,'');
    if(get&&p==='/me'){return json(res,{org_id:a.org_id,org_name:a.org_name,org_name_ar:a.org_name_ar,role:a.role,city:a.city,name:a.user_name??a.label});}
    if(!get&&p==='/launch-tickets') {
      requireThat(a.kind==='api',403,'SCOPE','A trusted marketplace service identity is required');authorize(a,'sso');
      const email=str(b.email,'email',180).toLowerCase();
      const u=one(db,'SELECT id FROM users WHERE org_id=? AND email=? AND active=1',a.org_id,email);
      requireThat(u,404,'NOT_FOUND','Mapped account is unavailable');
      return json(res,{ticket:token(db,'launch',a.org_id,u.id,60),expires_in:60,form_action:cfg.origin+'/session/launch'});
    }
    if(get&&p==='/events') {
      authorize(a,'events');const after=integer(Number(searchParams.get('after')??0),'cursor',0,Number.MAX_SAFE_INTEGER);
      const limit=integer(Number(searchParams.get('limit')??100),'limit',1,500);
      const events=feed(db,a,after,limit);return json(res,{events,next_cursor:events.at(-1)?.seq??after});
    }
    if(get&&p==='/overview'){authorize(a,'read');return json(res,overview(db,a));}
    if(get&&p==='/orders'){authorize(a,'read');return json(res,{items:listOrders(db,a)});}
    if(get&&p==='/intelligence'){authorize(a,'read');return json(res,intelligence(db,a));}
    if(get&&p==='/capabilities'){authorize(a,'read');return json(res,{items:listCaps(db,a)});}
    if(get&&p==='/rfqs'){authorize(a,'read');return json(res,{items:listDemands(db,a)});}
    if(!get&&p==='/intent/draft'){authorize(a,'read');ensureRole(a,'merchant');rate('intent:'+a.org_id,60,60000);return json(res,await draftIntent(db,a,b.text,cfg));}
    const item=p.match(/^\/rfqs\/(rfq_[a-f0-9]{32})(?:\/(proof|quote|counter|withdraw|award|cancel))?$/);
    if(get&&item&&(!item[2]||item[2]==='proof')){authorize(a,'read');return json(res,item[2]?proof(db,a,item[1]):detail(db,a,item[1]));}
    if(!get) {
      let scope,handler;
      if(p==='/capabilities'){scope='supply';handler=()=>publish(db,a,b);}
      else if(p==='/rfqs'){scope='trade';handler=()=>openDemand(db,a,b);}
      else if(item) {
        const action=item[2],key=item[1];
        if(['quote','counter','withdraw'].includes(action)){scope='trade';handler=()=>negotiate(db,a,key,b,{quote:'firm',counter:'counter',withdraw:'withdrawn'}[action]);}
        if(action==='award'){scope='trade';handler=()=>approve(db,a,key,b);}
        if(action==='cancel'){scope='trade';handler=()=>cancel(db,a,key,b);}
      } else {
        const order=p.match(/^\/orders\/(order_[a-f0-9]{32})\/(dispatch|receive|short)$/);
        if(order){scope='fulfill';handler=()=>move(db,a,order[1],b,order[2]);}
      }
      if(handler){authorize(a,scope);return json(res,mutation(a,req,p,b,handler));}
    }
    throw new DomainError(404,'NOT_FOUND','Route unavailable');
  }
  const server=http.createServer((req,res)=>handle(req,res).catch(e=>{
    if(!res.headersSent){if(!(e instanceof DomainError))console.error('Request processing failed:',e.code??e.name);
      json(res,{error:{code:e.code&&e instanceof DomainError?e.code:'INTERNAL',message:e instanceof DomainError?e.message:'Unexpected server error'}},e.status??500);}
    else res.end();
  }));
  server.headersTimeout=15000;server.requestTimeout=30000;server.keepAliveTimeout=5000;
  return server;
}

