import { DatabaseSync } from 'node:sqlite';
import { createHash, randomBytes, randomUUID, scryptSync, timingSafeEqual } from 'node:crypto';
import { mkdirSync, readFileSync } from 'node:fs';
import { dirname } from 'node:path';

export class DomainError extends Error {
  constructor(status, code, message) { super(message); this.status = status; this.code = code; }
}
export function requireThat(condition, status, code, message) {
  if (!condition) throw new DomainError(status, code, message);
}
export function connect(path) {
  if (path !== ':memory:') mkdirSync(dirname(path), { recursive: true, mode: 0o700 });
  const db = new DatabaseSync(path);
  db.exec('PRAGMA journal_mode=WAL; PRAGMA foreign_keys=ON; PRAGMA busy_timeout=5000; PRAGMA synchronous=FULL;');
  transaction(db, () => {
    const {user_version: version} = db.prepare('PRAGMA user_version').get();
    if (!version) db.exec(readFileSync(new URL('./schema.sql', import.meta.url), 'utf8'));
    else requireThat(version === 1, 500, 'SCHEMA', 'Unsupported database version');
  });
  return db;
}
export function transaction(db, work) {
  db.exec('BEGIN IMMEDIATE');
  try { const value = work(); db.exec('COMMIT'); return value; }
  catch (e) { db.exec('ROLLBACK'); throw e; }
}
export const id = prefix => prefix + '_' + randomUUID().replaceAll('-', '');
export const now = () => new Date().toISOString();
export const today = () => now().slice(0, 10);
export const offsetDate = (n, base = today()) => new Date(Date.parse(base) + n * 86400000).toISOString().slice(0, 10);
export const secret = () => randomBytes(32).toString('base64url');
export const sha = value => createHash('sha256').update(value).digest('hex');
export function canonical(value) {
  if (Array.isArray(value)) return '[' + value.map(canonical).join(',') + ']';
  if (value && typeof value === 'object') return '{' + Object.keys(value).sort().map(k => JSON.stringify(k) + ':' + canonical(value[k])).join(',') + '}';
  return JSON.stringify(value);
}
export function str(value, field, max = 120, min = 1) {
  requireThat(typeof value === 'string' && value.trim().length >= min && value.trim().length <= max && !/[\u0000-\u001f]/.test(value.trim()), 422, 'INPUT', 'Invalid ' + field);
  return value.trim();
}
export function integer(value, field, min, max) {
  requireThat(Number.isSafeInteger(value) && value >= min && value <= max, 422, 'INPUT', 'Invalid ' + field);
  return value;
}
export function date(value, field, minimum = today()) {
  const time = typeof value === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(value) ? Date.parse(value) : NaN;
  requireThat(Number.isFinite(time) && new Date(time).toISOString().slice(0,10) === value && value >= minimum && value <= '2099-12-31', 422, 'DATE', 'Invalid ' + field);
  return value;
}
export function choice(value, field, values) { requireThat(values.includes(value),422,'INPUT','Invalid '+field); return value; }
export function flag(value, field) { return Number(choice(value, field, [true,false,0,1])); }
export const skuOf = value => {
  const sku = str(value, 'SKU', 50).toUpperCase();
  requireThat(/^[A-Z0-9][A-Z0-9._-]*$/.test(sku),422,'INPUT','Use a canonical SKU');
  return sku;
};
export const quantity = v => integer(v, 'quantity', 1, 1000000);
export const price = v => integer(v, 'unit price in halalas', 1, 100000000);
export const uom = v => choice(v,'unit',['ea','kg','m','hr','box','ton']);
export const one = (db,sql,...args) => db.prepare(sql).get(...args);
export const all = (db,sql,...args) => db.prepare(sql).all(...args);
export const run = (db,sql,...args) => db.prepare(sql).run(...args);
export function ensureRole(actor, role) { requireThat(actor.role === role, 403, 'ROLE', 'This action requires a '+role+' account'); }
export function emit(db, audience, stream, type, actor, payload) {
  const previous = one(db,'SELECT digest FROM proofs WHERE org_id=? AND stream=? ORDER BY seq DESC LIMIT 1',audience,stream)?.digest ?? '0'.repeat(64);
  const event = {org_id:audience, stream, type, actor, at:now(), payload, previous};
  const digest = sha(canonical(event));
  run(db,'INSERT INTO proofs(org_id,stream,type,at,actor,payload,previous,digest) VALUES(?,?,?,?,?,?,?,?)',audience,stream,type,event.at,actor,canonical(payload),previous,digest);
  return digest;
}
export function decodeEvent(row) { return {...row, payload:JSON.parse(row.payload)}; }
export function verifyChain(events, head) {
  let previous = '0'.repeat(64);
  for (const {seq, digest, ...event} of events) {
    if (event.previous !== previous || sha(canonical(event)) !== digest) return false;
    previous = digest;
  }
  return previous === head;
}
export function passwordHash(value, salt=randomBytes(16).toString('hex')) {
  const digest = scryptSync(value,salt,64,{N:32768,r:8,p:1,maxmem:64*1024*1024});
  return salt + '.' + digest.toString('hex');
}
export function passwordMatches(value, stored) {
  if (!stored) return false;
  const actual = passwordHash(value,stored.split('.')[0]);
  return actual.length === stored.length && timingSafeEqual(Buffer.from(actual),Buffer.from(stored));
}
export function token(db, kind, org, user=null, seconds=null, scopes='', label='') {
  const raw = secret();
  run(db,'INSERT INTO credentials(digest,kind,org_id,user_id,expires,scopes,label) VALUES(?,?,?,?,?,?,?)',sha(raw),kind,org,user,seconds ? Date.now()+seconds*1000 : null,scopes,label);
  return raw;
}
export function actorFor(db, raw, kind) {
  if (!raw || raw.length > 256) return null;
  return one(db,'SELECT o.id AS org_id,o.role,o.name AS org_name,o.name_ar AS org_name_ar,o.city,c.user_id,c.kind,c.scopes,c.digest,c.label,u.name AS user_name,u.email FROM credentials c JOIN orgs o ON o.id=c.org_id LEFT JOIN users u ON u.id=c.user_id WHERE c.digest=? AND c.kind=? AND (c.expires IS NULL OR c.expires>?) AND (u.active IS NULL OR u.active=1)',sha(raw),kind,Date.now());
}
export const actorName = a => a.user_id ?? ('service:'+a.digest.slice(0,16));
export function registerOrg(db, name, role, city, nameAr='', external=null) {
  choice(role,'role',['vendor','merchant']);
  const org=id('org');
  run(db,'INSERT INTO orgs VALUES(?,?,?,?,?,?)',org,str(name,'company'),str(nameAr,'Arabic company name',120,0),role,str(city,'city'),external);
  return org;
}
export function addUser(db, org, email, name) {
  const mail = str(email,'email',180).toLowerCase();
  requireThat(/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail),422,'EMAIL','Enter a valid email');
  const uid=id('user');
  run(db,'INSERT INTO users(id,org_id,email,name) VALUES(?,?,?,?)',uid,org,mail,str(name,'name'));
  return uid;
}

