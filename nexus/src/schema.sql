CREATE TABLE orgs (
 id TEXT PRIMARY KEY, name TEXT NOT NULL, name_ar TEXT NOT NULL DEFAULT '', role TEXT NOT NULL CHECK(role IN ('merchant','vendor')), city TEXT NOT NULL, external_ref TEXT UNIQUE
);
CREATE TABLE users (
 id TEXT PRIMARY KEY, org_id TEXT NOT NULL REFERENCES orgs, email TEXT NOT NULL COLLATE NOCASE UNIQUE, name TEXT NOT NULL, password_hash TEXT, active INTEGER NOT NULL DEFAULT 1
);
CREATE TABLE credentials (
 digest TEXT PRIMARY KEY, kind TEXT NOT NULL, org_id TEXT NOT NULL REFERENCES orgs, user_id TEXT REFERENCES users, scopes TEXT NOT NULL DEFAULT '', expires INTEGER, label TEXT NOT NULL DEFAULT ''
);
CREATE INDEX credentials_expiry ON credentials(expires);
CREATE TABLE login_limits (key TEXT PRIMARY KEY, attempts INTEGER NOT NULL, expires INTEGER NOT NULL);
CREATE TABLE capabilities (
 id TEXT PRIMARY KEY, vendor_id TEXT NOT NULL REFERENCES orgs, sku TEXT NOT NULL, unit TEXT NOT NULL, label TEXT NOT NULL, label_ar TEXT NOT NULL,
 kind TEXT NOT NULL, city TEXT NOT NULL, on_hand INTEGER NOT NULL CHECK(on_hand >= reserved), reserved INTEGER NOT NULL DEFAULT 0 CHECK(reserved >= 0),
 price INTEGER NOT NULL, minimum INTEGER NOT NULL, lead_days INTEGER NOT NULL, auto_quote INTEGER NOT NULL, fresh_until TEXT NOT NULL,
 version INTEGER NOT NULL DEFAULT 1, source_revision INTEGER NOT NULL DEFAULT 0, auto_floor INTEGER, updated_at TEXT NOT NULL, UNIQUE(vendor_id,sku,unit)
);
CREATE TABLE rfqs (
 id TEXT PRIMARY KEY, ref TEXT NOT NULL UNIQUE, buyer_id TEXT NOT NULL REFERENCES orgs, sku TEXT NOT NULL, unit TEXT NOT NULL, qty INTEGER NOT NULL,
 title TEXT NOT NULL, destination TEXT NOT NULL, need_by TEXT NOT NULL, budget INTEGER NOT NULL, baseline INTEGER, max_vendors INTEGER NOT NULL,
 autonomous INTEGER NOT NULL, state TEXT NOT NULL, source_ref TEXT, created_at TEXT NOT NULL, closed_at TEXT, UNIQUE(buyer_id,source_ref)
);
CREATE TABLE invitations (
 rfq_id TEXT NOT NULL REFERENCES rfqs, vendor_id TEXT NOT NULL REFERENCES orgs, cap_id TEXT NOT NULL REFERENCES capabilities, PRIMARY KEY(rfq_id,vendor_id)
);
CREATE TABLE quotes (
 id TEXT PRIMARY KEY, rfq_id TEXT NOT NULL REFERENCES rfqs, vendor_id TEXT NOT NULL REFERENCES orgs, cap_id TEXT NOT NULL REFERENCES capabilities,
 revision INTEGER NOT NULL, kind TEXT NOT NULL, qty INTEGER NOT NULL, min_qty INTEGER NOT NULL, price INTEGER NOT NULL,
 promise TEXT NOT NULL, validity TEXT NOT NULL, note TEXT NOT NULL, created_at TEXT NOT NULL, UNIQUE(rfq_id,vendor_id,revision)
);
CREATE TABLE legs (
 id TEXT PRIMARY KEY, rfq_id TEXT NOT NULL REFERENCES rfqs, vendor_id TEXT NOT NULL REFERENCES orgs, cap_id TEXT NOT NULL REFERENCES capabilities,
 quote_id TEXT NOT NULL REFERENCES quotes, qty INTEGER NOT NULL, price INTEGER NOT NULL, promise TEXT NOT NULL,
 shipped INTEGER NOT NULL DEFAULT 0, received INTEGER NOT NULL DEFAULT 0, short_qty INTEGER NOT NULL DEFAULT 0,
 CHECK(qty>=shipped+short_qty AND shipped>=received AND received>=0 AND short_qty>=0), UNIQUE(rfq_id,vendor_id)
);
CREATE TABLE movements (
 id TEXT PRIMARY KEY, leg_id TEXT NOT NULL REFERENCES legs, type TEXT NOT NULL, qty INTEGER NOT NULL,
 ref TEXT NOT NULL, actor TEXT NOT NULL, occurred_at TEXT NOT NULL, UNIQUE(leg_id,type,ref)
);
CREATE TABLE proofs (
 seq INTEGER PRIMARY KEY AUTOINCREMENT, org_id TEXT NOT NULL REFERENCES orgs, stream TEXT NOT NULL, type TEXT NOT NULL, at TEXT NOT NULL,
 actor TEXT NOT NULL, payload TEXT NOT NULL, previous TEXT NOT NULL, digest TEXT NOT NULL
);
CREATE INDEX proof_stream ON proofs(org_id,stream,seq);
CREATE INDEX proof_feed ON proofs(org_id,seq);
CREATE INDEX invitation_vendor ON invitations(vendor_id,rfq_id);
CREATE INDEX quote_rfq ON quotes(rfq_id,vendor_id,revision);
CREATE INDEX leg_vendor ON legs(vendor_id,rfq_id);
CREATE INDEX rfq_owner ON rfqs(buyer_id,created_at);
CREATE TABLE replays (owner TEXT NOT NULL, key TEXT NOT NULL, fingerprint TEXT NOT NULL, response TEXT NOT NULL, PRIMARY KEY(owner,key));
PRAGMA user_version=1;

