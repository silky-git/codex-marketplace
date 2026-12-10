import { connect,run } from '../src/core.mjs';
import { config } from '../src/config.mjs';
import { createServer } from '../src/http.mjs';
export function start(cfg=config()) {
  const db=connect(cfg.db);
  const clean=()=>{run(db,'DELETE FROM credentials WHERE expires IS NOT NULL AND expires<=?',Date.now());run(db,'DELETE FROM login_limits WHERE expires<=?',Date.now());};
  clean();const timer=setInterval(clean,30*60*1000);timer.unref();
  const server=createServer(db,cfg);
  server.listen(cfg.port,cfg.host,()=>console.log('Silky Nexus is listening at '+cfg.origin));
  const close=()=>server.close(()=>{clearInterval(timer);db.close();});
  process.once('SIGINT',close);process.once('SIGTERM',close);return server;
}
if(process.argv[1] && import.meta.url===(await import('node:url')).pathToFileURL(process.argv[1]).href)start();

