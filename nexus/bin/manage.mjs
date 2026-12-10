import { existsSync,chmodSync } from 'node:fs';
import { resolve } from 'node:path';
import { backup } from 'node:sqlite';
import { connect,registerOrg,addUser,one,all,run,token,transaction,sha,requireThat,str,choice } from '../src/core.mjs';
const [cmd,...args]=process.argv.slice(2);
const db=connect(resolve(process.env.NEXUS_DB??'var/nexus.sqlite'));
function needOrg(oid) {requireThat(one(db,'SELECT id FROM orgs WHERE id=?',oid??''),400,'ORG','Unknown organization');}
try {
  if(cmd==='init-org') {
    const [role,name,email,city,...arabic]=args;
    const result=transaction(db,()=>{
      const oid=registerOrg(db,name,role,city,arabic.join(' '));const uid=addUser(db,oid,email,name);
      return {org_id:oid,invitation:token(db,'invite',oid,uid,86400),expires_in:86400};
    });console.log(JSON.stringify(result));
  } else if(cmd==='invite'||cmd==='reset') {
    const [oid,email,name]=args;needOrg(oid);
    console.log(JSON.stringify(transaction(db,()=>{
      let uid;
      if(cmd==='reset'){uid=one(db,'SELECT id FROM users WHERE org_id=? AND email=?',oid,email)?.id;requireThat(uid,400,'USER','Unknown user');run(db,"DELETE FROM credentials WHERE user_id=? AND kind IN ('invite','session','launch')",uid);run(db,'UPDATE users SET password_hash=NULL WHERE id=?',uid);}
      else uid=addUser(db,oid,email,name);
      return {invitation:token(db,'invite',oid,uid,86400),expires_in:86400};
    })));
  } else if(cmd==='key'){
    const [oid,label,scopes]=args;needOrg(oid);str(label,'label');
    const valid=scopes?.split(',')??[];requireThat(valid.length>0,422,'SCOPES','Specify scopes');valid.forEach(s=>choice(s,'scope',['read','supply','trade','fulfill','events','sso']));
    const raw=token(db,'api',oid,null,null,valid.join(','),label);console.log(JSON.stringify({key_id:sha(raw),secret:raw,scopes:valid}));
  } else if(cmd==='revoke-key') {
    const [key]=args;requireThat(run(db,"DELETE FROM credentials WHERE kind='api' AND digest=?",key??'').changes===1,400,'KEY','Unknown key');console.log('Revoked');
  } else if(cmd==='orgs') {console.table(all(db,'SELECT id,name,role,city FROM orgs ORDER BY name'));}
  else if(cmd==='backup') {
    const path=resolve(str(args[0],'backup path'));requireThat(!existsSync(path),400,'EXISTS','Use a fresh backup path');
    await backup(db,path);chmodSync(path,0o600);console.log('Backup created');
  } else {
    console.error('Commands: init-org ROLE COMPANY EMAIL CITY [ARABIC_NAME] | invite ORG EMAIL NAME | reset ORG EMAIL | key ORG LABEL SCOPES | revoke-key KEY_ID | orgs | backup NEW_PATH');
    process.exitCode=2;
  }
} catch(e){console.error(e.message);process.exitCode=1;} finally{db.close();}

