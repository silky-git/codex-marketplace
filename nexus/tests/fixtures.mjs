import { connect,all,one,token,actorFor,transaction } from '../src/core.mjs';
import { seedDemo } from '../src/demo.mjs';
import { createServer } from '../src/http.mjs';
export function fixture(path=':memory:') {
 const db=connect(path);seedDemo(db);
 const users=all(db,'SELECT u.id AS user_id,o.id AS org_id,o.role,o.external_ref FROM users u JOIN orgs o ON o.id=u.org_id');
 const [buyer,najd,gulf,hijaz]=['madar','najd','gulf','hijaz'].map(tag=>users.find(u=>u.external_ref===tag));
 const req=one(db,"SELECT * FROM rfqs WHERE sku='CRATE-60'");
 const tx=fn=>transaction(db,fn);
 return {db,buyer,najd,gulf,hijaz,req,tx};
}
export async function serve(db,patch={}) {
 const cfg={demo:false,secure:false,origin:'http://127.0.0.1',...patch};
 const server=createServer(db,cfg);await new Promise((r,j)=>{server.once('error',j);server.listen(0,'127.0.0.1',r);});cfg.origin='http://127.0.0.1:'+server.address().port;
 return {base:cfg.origin,cfg,server,stop:()=>new Promise(r=>{server.close(r);server.closeAllConnections();})};
}
export const key=(db,a,scopes='read,supply,trade,fulfill,events')=>token(db,'api',a.org_id,null,null,scopes,'test');

