import { mkdtempSync } from 'node:fs';
import { join } from 'node:path';
import { tmpdir } from 'node:os';
import { connect } from '../src/core.mjs';
import { config } from '../src/config.mjs';
import { seedDemo } from '../src/demo.mjs';
import { start } from './start.mjs';
const cfg=config({...process.env,NEXUS_HOST:'127.0.0.1',NEXUS_DEMO:'1',NEXUS_DEMO_RUN:'1',NEXUS_DB:join(mkdtempSync(join(tmpdir(),'silky-nexus-')),'walkthrough.sqlite')});
const db=connect(cfg.db);seedDemo(db);db.close();start(cfg);

